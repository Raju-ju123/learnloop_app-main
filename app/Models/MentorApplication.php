<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
class MentorApplication extends Model
{
    use HasFactory;
    protected $fillable = [
        'user_id',
        'mastered_courses_text',
        'teaching_course_name',
        'teaching_course_id',
        'grade_or_proof',
        'teaching_plan',
        'status',
        'admin_note',
    ];
    public function user()
    {
        return $this->belongsTo(User::class);
    }
    public function teachingCourse()
    {
        return $this->belongsTo(Course::class, 'teaching_course_id');
    }
}