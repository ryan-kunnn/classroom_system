<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Subject extends Model
{
    use HasFactory;

    protected $primaryKey = 'subject_id';
    public $incrementing = false;
    protected $keyType = 'string';

    protected $fillable = [
        'subject_id',
        'subject_name',
        'course_id'
    ];

    // Subject belongs to a Course
    public function course()
    {
        return $this->belongsTo(Course::class, 'course_id', 'course_id');
    }

    // Subject has many Schedules
    public function schedules()
    {
        return $this->hasMany(Schedule::class, 'subject_id', 'subject_id');
    }
}
