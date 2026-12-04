<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Student extends Model
{
    protected $primaryKey = 'student';

    protected $fillable =[
        'fullname',
        'emai',
        'contact',
        'course',
    ];
}
