<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\SessionReview;
use Yajra\DataTables\Facades\DataTables;

class SessionReviewController extends Controller
{
    public function index()
    {
        return view('admin.reviews.index');
    }

    public function data()
    {
        $reviews = SessionReview::with([
            'reviewer',
            'mentoringSession',
            'mentoringSession.userSkill.user',
            'mentoringSession.userSkill.skill',
        ])->select('session_reviews.*');

        return DataTables::eloquent($reviews)
            ->addIndexColumn()

            ->addColumn('student', function ($review) {
                return '
                    <strong>' . e($review->reviewer->name ?? '-') . '</strong>
                    <small>' . e($review->reviewer->email ?? '-') . '</small>
                ';
            })

            ->addColumn('session', function ($review) {
                return e($review->mentoringSession->title ?? '-');
            })

            ->addColumn('mentor', function ($review) {
                return e(
                    $review->mentoringSession->userSkill->user->name ?? '-'
                );
            })

            ->addColumn('rating', function ($review) {
                return '<strong>' . $review->rating . ' / 5</strong>';
            })

            ->addColumn('comment', function ($review) {
                return e($review->comment ?: '-');
            })

            ->addColumn('submitted_at', function ($review) {
                return $review->created_at
                    ? $review->created_at->format('d M Y')
                    : '-';
            })

            ->addColumn('action', function ($review) {
                return '
                    <a href="' . route('admin.reviews.show', $review->id) . '"
                        class="btn-detail">
                        Detail
                    </a>
                ';
            })

            ->filterColumn('student', function ($query, $keyword) {
                $query->whereHas('reviewer', function ($q) use ($keyword) {
                    $q->where('name', 'like', "%{$keyword}%")
                      ->orWhere('email', 'like', "%{$keyword}%");
                });
            })

            ->filterColumn('session', function ($query, $keyword) {
                $query->whereHas('mentoringSession', function ($q) use ($keyword) {
                    $q->where('title', 'like', "%{$keyword}%");
                });
            })

            ->filterColumn('mentor', function ($query, $keyword) {
                $query->whereHas('mentoringSession.userSkill.user', function ($q) use ($keyword) {
                    $q->where('name', 'like', "%{$keyword}%");
                });
            })

            ->rawColumns(['student', 'rating', 'action'])
            ->toJson();
    }

    public function show($id)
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
