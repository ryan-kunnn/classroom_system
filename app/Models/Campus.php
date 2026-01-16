<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Campus extends Model
{
    use HasFactory;

        protected $primaryKey = 'campus_id';

    // If you want to use campus_id as the route key (like Course probably does)
    public function getRouteKeyName()
    {
        return 'campus_id';
    }

    protected $fillable = [
        'campus_id', // This is your custom identifier
        'campus_name',
        'campus_location',
    ];

    // Disable auto-incrementing if campus_id is your primary key
    public $incrementing = false;

    // Specify the key type if it's not integer
    protected $keyType = 'string';

    // Your relationships...
    public function rooms()
    {
        return $this->hasMany(Room::class, 'campus_id', 'campus_id');
    }

}