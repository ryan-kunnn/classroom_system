<?php

namespace App\Models;

use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class User extends Authenticatable
{
    use HasFactory;

    protected $primaryKey = 'id';
    public $incrementing = false;
    protected $keyType = 'string';

    protected $fillable = [
        'name',
        'email',
        'password',
        'user_role',
        'course_id',
    ];

    protected $hidden = [
        'password',
    ];

    // User belongs to a Course
    public function course()
    {
        return $this->belongsTo(Course::class, 'course_id', 'course_id');
    }

    // Check role helper
    public function isAdmin()
    {
        return $this->user_role === 'admin';
    }

    public function isStudent()
    {
        return $this->user_role === 'student';
    }
}
