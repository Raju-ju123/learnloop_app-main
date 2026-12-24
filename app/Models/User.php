<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
class User extends Authenticatable
{
    use HasFactory, Notifiable;
    protected $fillable = [
        'name',
        'nim',
        'email',
        'semester',
        'age',
        'prodi',
        'keahlian',
        'password',
        'role',
        'is_verified_mentor',
    ];
    protected $hidden = [
        'password',
        'remember_token',
    ];
    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
            'is_verified_mentor' => 'boolean',
        ];
    }
    public function skills() { return $this->hasMany(UserSkill::class); }
    public function masteredSkills() { return $this->hasMany(UserSkill::class)->where('type', 'mastered'); }
    public function neededSkills() { return $this->hasMany(UserSkill::class)->where('type', 'needed'); }
    public function availabilities() { return $this->hasMany(Availability::class); }
    public function mentorSessions() { return $this->hasMany(MentorSession::class, 'mentor_id'); }
    public function sessionRegistrations() { return $this->hasMany(SessionRegistration::class, 'student_id'); }
}
