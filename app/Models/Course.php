<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Course extends Model
{
    use HasFactory;

    protected $fillable = ['code', 'name'];

    public function userSkills()
    {
        return $this->hasMany(UserSkill::class);
    }

    public function mentorSessions()
    {
        return $this->hasMany(MentorSession::class);
    }
}
