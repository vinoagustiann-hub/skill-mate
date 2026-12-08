<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\LearningRequest;
use Yajra\DataTables\Facades\DataTables;

class LearningRequestController extends Controller
{
    public function index()
    {
        return view('admin.learning-requests.index');
    }

    public function data()
    {
        $requests = LearningRequest::with([
            'requester',
            'userSkill.skill',
            'mentoringSession'
        ])->select('learning_requests.*');

        if (request()->filled('status')) {
    $requests->where('status', request('status'));
    }

        return DataTables::eloquent($requests)
            ->addIndexColumn()

            ->addColumn('student_name', function ($request) {
                return $request->requester->name ?? '-';
            })

            ->addColumn('skill_name', function ($request) {
                return $request->userSkill->skill->name ?? '-';
            })

            ->addColumn('status_label', function ($request) {
                $statuses = [
                    'pending' => 'Menunggu',
                    'accepted' => 'Diterima',
                    'rejected' => 'Ditolak',
                    'cancelled' => 'Dibatalkan',
                ];

                return $statuses[$request->status] ?? $request->status;
            })

            ->addColumn('action', function ($request) {
                return '
                    <a href="' . route('admin.learning-requests.show', $request->id) . '"
                        class="skill-action">
                        Detail
                    </a>
                ';
            })

            ->editColumn('created_at', function ($request) {
                return $request->created_at
                    ? $request->created_at->format('d-m-Y')
                    : '-';
            })

            ->rawColumns(['action'])
            ->toJson();
    }

    public function show($id)
    {
        $learningRequest = LearningRequest::with([
            'requester',
            'userSkill.skill',
            'mentoringSession'
        ])->findOrFail($id);

        return view(
            'admin.learning-requests.show',
            compact('learningRequest')
        );
    }
}
