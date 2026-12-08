<?php

namespace App\Http\Controllers\Student;

use App\Http\Controllers\Controller;
use App\Models\Skill;
use App\Models\UserSkill;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Validation\Rule;

class MySkillController extends Controller
{
    public function index()
    {
        $userSkills = UserSkill::with('skill')
            ->where('user_id', Auth::id())
            ->latest()
            ->get();

        return view('student.my-skills.index', compact('userSkills'));
    }

    public function create()
    {
        $skills = Skill::orderBy('name')->get();

        return view('student.my-skills.create', compact('skills'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'skill_id' => [
                'required',
                'exists:skills,id',
                Rule::unique('user_skills', 'skill_id')
                    ->where('user_id', Auth::id()),
            ],
            'description' => 'required|string|max:1000',
            'proficiency' => 'required|in:beginner,intermediate,advanced',
        ], [
            'skill_id.unique' => 'Kamu sudah menambahkan keahlian tersebut.',
        ]);

        UserSkill::create([
            'user_id' => Auth::id(),
            'skill_id' => $validated['skill_id'],
            'description' => $validated['description'],
            'proficiency' => $validated['proficiency'],
            'status' => 'active',
        ]);

        return redirect()
            ->route('student.my-skills.index')
            ->with('success', 'Keahlian berhasil ditambahkan.');
    }

    public function toggleStatus($id)
    {
        $userSkill = UserSkill::where('user_id', Auth::id())
            ->findOrFail($id);

        $userSkill->update([
            'status' => $userSkill->status === 'active'
                ? 'inactive'
                : 'active',
        ]);

        return redirect()
            ->route('student.my-skills.index')
            ->with('success', 'Status keahlian berhasil diperbarui.');
    }
}
