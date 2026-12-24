<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class MentorSession extends Model
{
    use HasFactory;

    protected $fillable = [
        'mentor_id',
        'course_id',
        'topic',
        'location',
        'session_date',
        'start_time',
        'end_time',
        'max_quota',
    ];

    public function mentor()
    {
        return $this->belongsTo(User::class, 'mentor_id');
    }

    public function course()
    {
        return $this->belongsTo(Course::class);
    }

    public function registrations()
    {
        return $this->hasMany(SessionRegistration::class, 'session_id');
    }

    public function remainingQuota(): int
    {
        $registeredCount = $this->registrations_count ?? $this->registrations()->count();

        return max(0, (int) $this->max_quota - (int) $registeredCount);
    }
}