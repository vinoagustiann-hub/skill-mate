<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\MentoringSession;
use Yajra\DataTables\Facades\DataTables;

class MentoringSessionController extends Controller
{
    public function index()
    {
        return view('admin.sessions.index');
    }

    public function data()
    {
        $sessions = MentoringSession::with([
            'userSkill.user',
            'userSkill.skill',
        ])->withCount('participants')
        ->select('mentoring_sessions.*');

        if (request()->filled('status')) {
            $sessions->where('status', request('status'));
        }

        return DataTables::eloquent($sessions)
            ->addIndexColumn()

            ->addColumn('title', function ($session) {
                return e($session->title ?? '-');
            })

            ->addColumn('mentor', function ($session) {
                return e($session->userSkill->user->name ?? '-');
            })

            ->addColumn('skill', function ($session) {
                return e($session->userSkill->skill->name ?? '-');
            })

            ->addColumn('schedule', function ($session) {
                if (!$session->starts_at) {
                    return '-';
                }

                return $session->starts_at->format('d M Y H:i');
            })

            ->addColumn('participants', function ($session) {
                return $session->participants_count . ' / ' . $session->quota;
            })

            ->addColumn('status_label', function ($session) {
                $statuses = [
                    'upcoming' => ['Akan Datang', 'upcoming'],
                    'ongoing' => ['Berlangsung', 'ongoing'],
                    'completed' => ['Selesai', 'completed'],
                    'cancelled' => ['Dibatalkan', 'cancelled'],
                ];

                $status = $statuses[$session->status]
                    ?? ['Tidak diketahui', 'upcoming'];

                return '<span class="status ' . $status[1] . '">'
                    . $status[0] .
                    '</span>';
            })

            ->addColumn('action', function ($session) {
                return '
                    <a href="' . route('admin.sessions.show', $session->id) . '"
                        class="btn-detail">
                        Detail
                    </a>
                ';
            })

            ->filterColumn('mentor', function ($query, $keyword) {
                $query->whereHas('userSkill.user', function ($q) use ($keyword) {
                    $q->where('name', 'like', "%{$keyword}%");
                });
            })

            ->filterColumn('skill', function ($query, $keyword) {
                $query->whereHas('userSkill.skill', function ($q) use ($keyword) {
                    $q->where('name', 'like', "%{$keyword}%");
                });
            })

            ->rawColumns(['status_label', 'action'])
            ->toJson();
    }

    public function show($id)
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
}
