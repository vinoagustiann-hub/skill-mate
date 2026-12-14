<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\LearningRequest;
use App\Models\MentoringSession;
use App\Models\SessionReview;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;
use Yajra\DataTables\Facades\DataTables;

class MonitoringController extends Controller
{
    public function learningRequests(): View
    {
        return view('admin.learning-requests.index');
    }

    public function learningRequestsData(Request $request): JsonResponse
    {
        $requests = LearningRequest::with([
            'requester',
            'userSkill.skill',
            'mentoringSession',
        ])->select('learning_requests.*');

        if ($request->filled('status')) {
            $requests->where('status', $request->status);
        }

        $statuses = [
            'pending' => 'Menunggu',
            'accepted' => 'Diterima',
            'rejected' => 'Ditolak',
            'cancelled' => 'Dibatalkan',
        ];

        return DataTables::eloquent($requests)
            ->addIndexColumn()
            ->addColumn('student_name', fn (LearningRequest $item): string => $item->requester->name ?? '-')
            ->addColumn('skill_name', fn (LearningRequest $item): string => $item->userSkill->skill->name ?? '-')
            ->addColumn('status_label', fn (LearningRequest $item): string => $statuses[$item->status] ?? $item->status)
            ->addColumn('action', fn (LearningRequest $item): string => view('admin.partials.datatable-actions', [
                'showUrl' => route('admin.learning-requests.show', $item->id),
            ])->render())
            ->editColumn('created_at', fn (LearningRequest $item): string => $item->created_at?->format('d-m-Y') ?? '-')
            ->rawColumns(['action'])
            ->toJson();
    }

    public function showLearningRequest(int|string $id): View
    {
        $learningRequest = LearningRequest::with([
            'requester',
            'userSkill.skill',
            'mentoringSession',
        ])->findOrFail($id);

        return view('admin.learning-requests.show', compact('learningRequest'));
    }

    public function sessions(): View
    {
        return view('admin.sessions.index');
    }

    public function sessionsData(Request $request): JsonResponse
    {
        $sessions = MentoringSession::with([
            'userSkill.user',
            'userSkill.skill',
        ])
            ->withCount('participants')
            ->select('mentoring_sessions.*');

        // Filter berdasarkan status
        if ($request->filled('status')) {
            $sessions->where('status', $request->status);
        }

        // Filter berdasarkan tanggal awal
        if ($request->filled('date_from')) {
            $sessions->whereDate('starts_at', $request->date_from);
        }

        $statuses = [
            'upcoming' => ['Akan Datang', 'upcoming'],
            'ongoing' => ['Berlangsung', 'ongoing'],
            'completed' => ['Selesai', 'completed'],
            'cancelled' => ['Dibatalkan', 'cancelled'],
        ];

        return DataTables::eloquent($sessions)
            ->addIndexColumn()

            ->addColumn('title', fn (MentoringSession $session): string =>
                e($session->title ?? '-')
            )

            ->addColumn('mentor', fn (MentoringSession $session): string =>
                e($session->userSkill->user->name ?? '-')
            )

            ->addColumn('skill', fn (MentoringSession $session): string =>
                e($session->userSkill->skill->name ?? '-')
            )

            ->addColumn('schedule', fn (MentoringSession $session): string =>
                $session->starts_at?->format('d M Y H:i') ?? '-'
            )

            ->addColumn('participants', fn (MentoringSession $session): string =>
                $session->participants_count . ' / ' . $session->quota
            )

            ->addColumn('status_label', function (MentoringSession $session) use ($statuses): string {
                $status = $statuses[$session->status] ?? ['Tidak diketahui', 'upcoming'];

                return '<span class="status ' . $status[1] . '">' . $status[0] . '</span>';
            })

            ->addColumn('action', fn (MentoringSession $session): string =>
                view('admin.partials.datatable-actions', [
                    'showUrl' => route('admin.sessions.show', $session->id),
                ])->render()
            )

            // Pencarian nama sesi
            ->filterColumn('title', function ($query, string $keyword): void {
                $query->where('mentoring_sessions.title', 'like', "%{$keyword}%");
            })

            // Pencarian nama mentor
            ->filterColumn('mentor', function ($query, string $keyword): void {
                $query->whereHas('userSkill.user', function ($q) use ($keyword): void {
                    $q->where('name', 'like', "%{$keyword}%");
                });
            })

            // Pencarian nama skill
            ->filterColumn('skill', function ($query, string $keyword): void {
                $query->whereHas('userSkill.skill', function ($q) use ($keyword): void {
                    $q->where('name', 'like', "%{$keyword}%");
                });
            })

            ->rawColumns(['status_label', 'action'])
            ->toJson();
    }

    public function showSession(int|string $id): View
    {
        $session = MentoringSession::with([
            'userSkill.user',
            'userSkill.skill',
            'creator',
            'participants.student',
            'reviews.reviewer',
        ])->findOrFail($id);

        return view('admin.sessions.show', compact('session'));
    }

    public function reviews(): View
    {
        return view('admin.reviews.index');
    }

    public function reviewsData(): JsonResponse
    {
        $reviews = SessionReview::with([
            'reviewer',
            'mentoringSession',
            'mentoringSession.userSkill.user',
            'mentoringSession.userSkill.skill',
        ])->select('session_reviews.*');

        return DataTables::eloquent($reviews)
            ->addIndexColumn()
            ->addColumn('student', function (SessionReview $review): string {
                return '<strong>'.e($review->reviewer->name ?? '-').'</strong>'
                    .'<small>'.e($review->reviewer->email ?? '-').'</small>';
            })
            ->addColumn('session', fn (SessionReview $review): string => e($review->mentoringSession->title ?? '-'))
            ->addColumn('mentor', fn (SessionReview $review): string => e($review->mentoringSession->userSkill->user->name ?? '-'))
            ->addColumn('rating', fn (SessionReview $review): string => '<strong>'.$review->rating.' / 5</strong>')
            ->addColumn('comment', fn (SessionReview $review): string => e($review->comment ?: '-'))
            ->addColumn('submitted_at', fn (SessionReview $review): string => $review->created_at?->format('d M Y') ?? '-')
            ->addColumn('action', fn (SessionReview $review): string => view('admin.partials.datatable-actions', [
                'showUrl' => route('admin.reviews.show', $review->id),
            ])->render())
            ->filterColumn('student', function ($query, string $keyword): void {
                $query->whereHas('reviewer', function ($q) use ($keyword): void {
                    $q->where('name', 'like', "%{$keyword}%")
                        ->orWhere('email', 'like', "%{$keyword}%");
                });
            })
            ->filterColumn('session', function ($query, string $keyword): void {
                $query->whereHas('mentoringSession', function ($q) use ($keyword): void {
                    $q->where('title', 'like', "%{$keyword}%");
                });
            })
            ->filterColumn('mentor', function ($query, string $keyword): void {
                $query->whereHas('mentoringSession.userSkill.user', function ($q) use ($keyword): void {
                    $q->where('name', 'like', "%{$keyword}%");
                });
            })
            ->rawColumns(['student', 'rating', 'action'])
            ->toJson();
    }

    public function showReview(int|string $id): View
    {
        $review = SessionReview::with([
            'reviewer',
            'mentoringSession',
            'mentoringSession.userSkill.user',
            'mentoringSession.userSkill.skill',
        ])->findOrFail($id);

        return view('admin.reviews.show', compact('review'));
    }
}
