<?php

namespace App\Models;

use App\Models\MentoringSession;
use App\Models\User;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class SessionReview extends Model
{
    protected $fillable = [
        'session_id',
        'reviewer_id',
        'rating',
        'comment',
    ];

    public function mentoringSession(): BelongsTo
    {
        return $this->belongsTo(MentoringSession::class, 'session_id');
    }

    public function reviewer(): BelongsTo
    {
        return $this->belongsTo(User::class, 'reviewer_id');
    }
}
