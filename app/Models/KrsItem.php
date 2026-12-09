<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class KrsItem extends Model
{
    protected $table = 'krs_items';
    protected $guarded = ['id'];

    public function krs()
    {
        return $this->belongsTo(Krs::class, 'krs_id');
    }

    public function schedule()
    {
        return $this->belongsTo(Schedule::class, 'schedule_id');
    }

    public function course()
    {
        return $this->belongsTo(Course::class, 'course_id');
    }
}
