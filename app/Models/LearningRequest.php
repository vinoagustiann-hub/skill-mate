<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class LearningRequest extends Model
{
    protected $fillable = [
        'requester_id',
        'user_skill_id',
        'mentoring_session_id',
        'learning_objective',
        'preferred_at',
        'status',
    ];

    protected function casts(): array
    {
        return [
            'preferred_at' => 'datetime',
        ];
    }

    public function requester(): BelongsTo
    {
        return $this->belongsTo(User::class, 'requester_id');
    }

    public function userSkill(): BelongsTo
    {
        return $this->belongsTo(UserSkill::class);
    }

    public function mentoringSession(): BelongsTo
    {
        return $this->belongsTo(MentoringSession::class);
    }
}
