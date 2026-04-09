<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Survey extends Model
{
    protected $fillable = [
        'age',
        'date',
        'language',
        'level',
        'teacher_name',
        'q1',
        'q2',
        'q3',
        'q4'
    ];
}
