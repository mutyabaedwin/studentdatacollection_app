<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class student extends Model
{
    protected $fillable = [
        'name',
        'email',
        'student_number',
    ];

    // Additional model methods and relationships can be defined here
}
