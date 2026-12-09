<?php

namespace App\Models;

use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class User extends Authenticatable
{
    use Notifiable;

    protected $guarded = ['id'];

    protected $hidden = ['password', 'remember_token'];

    protected function casts(): array
    {
        return [
            'password' => 'hashed',
            'tanggal_lahir' => 'date',
        ];
    }

    public function studyProgram()
    {
        return $this->belongsTo(StudyProgram::class);
    }

    public function faculty()
    {
        return $this->belongsTo(Faculty::class);
    }

    public function dosenPa()
    {
        return $this->belongsTo(User::class, 'dosen_pa_id');
    }

    public function studentEducation()
    {
        return $this->hasOne(StudentEducation::class);
    }

    public function lecturerEducations()
    {
        return $this->hasMany(LecturerEducation::class);
    }

    public function krsList()
    {
        return $this->hasMany(Krs::class, 'student_id');
    }

    public function uktBills()
    {
        return $this->hasMany(UktBill::class, 'student_id');
    }

    public function schedulesTaught()
    {
        return $this->hasMany(Schedule::class, 'lecturer_id');
    }
}
