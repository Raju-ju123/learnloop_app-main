<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class StudyMatch extends Model
{
    use HasFactory;

    protected $fillable = [
        'student_a_id',
        'student_b_id',
        'course_a_teaches_id',
        'course_b_teaches_id',
        'matched_day',
        'matched_time_slot',
        'status',
    ];

    public function studentA()
    {
        return $this->belongsTo(User::class, 'student_a_id');
    }

    public function studentB()
    {
        return $this->belongsTo(User::class, 'student_b_id');
    }

    public function courseATeaches()
    {
        return $this->belongsTo(Course::class, 'course_a_teaches_id');
    }

    public function courseBTeaches()
    {
        return $this->belongsTo(Course::class, 'course_b_teaches_id');
    }

    public function messages()
    {
        return $this->hasMany(MatchMessage::class, 'match_id')->oldest();
    }
}