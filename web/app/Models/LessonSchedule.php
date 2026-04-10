<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class LessonSchedule extends Model
{
    protected $fillable = [
        'scheduling_config_id',
        'classroom_id',
        'subject_id',
        'teacher_id',
        'time_slot_id',
        'day_name',
        'color',
        'sort_order',
        'notes',
    ];

    public function classroom()
    {
        return $this->belongsTo(Classroom::class);
    }

    public function subject()
    {
        return $this->belongsTo(Subject::class);
    }

    public function teacher()
    {
        return $this->belongsTo(User::class, 'teacher_id');
    }

    public function timeSlot()
    {
        return $this->belongsTo(\App\Models\SchedulingTimeSlot::class); // Assuming this model will be created or exists
    }
}
