<?php

namespace App\Models;

use App\Models\UserSkill;
use App\Models\User;
use App\Models\SessionParticipant;
use App\Models\SessionReview;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class MentoringSession extends Model
{
    protected $fillable = [
        'user_skill_id',
        'created_by',
        'title',
        'description',
        'starts_at',
        'ends_at',
        'location',
        'meeting_type',
        'quota',
        'qr_token',
        'qr_expires_at',
        'checkin_opens_at',
        'checkin_closes_at',
        'status',
    ];

    protected function casts(): array
    {
        return [
            'starts_at' => 'datetime',
            'ends_at' => 'datetime',
            'qr_expires_at' => 'datetime',
            'checkin_opens_at' => 'datetime',
            'checkin_closes_at' => 'datetime',
        ];
    }

    public function userSkill(): BelongsTo
    {
        return $this->belongsTo(UserSkill::class);
    }

    public function creator(): BelongsTo
    {
        return $this->belongsTo(User::class, 'created_by');
    }

    public function participants(): HasMany
    {
        return $this->hasMany(SessionParticipant::class, 'session_id');
    }

    public function reviews(): HasMany
    {
        return $this->hasMany(SessionReview::class, 'session_id');
    }

    public function learningRequests(): HasMany
    {
        return $this->hasMany(LearningRequest::class, 'mentoring_session_id');
    }
}
