<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Course extends Model
{
    use HasFactory;

    protected $primaryKey = 'course_id';
    public $incrementing = false;
    protected $keyType = 'string';

    protected $fillable = [
        'course_id',
        'course_name'
    ];

    // Course has many Users
    public function users()
    {
        return $this->hasMany(User::class, 'course_id', 'course_id');
    }

    // Course has many Subjects
    public function subjects()
    {
        return $this->hasMany(Subject::class, 'course_id', 'course_id');
    }
}
