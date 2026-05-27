<?php

namespace App\Models;

use Illuminate\Foundation\Auth\User as Auth;
use Laravel\Sanctum\HasApiTokens;

class Student extends Auth
{
    use HasApiTokens;
    public $primaryKey = 'student_id';
    protected $fillable = [
        'name',
        'email',
        'additional_info',
        'password',
    ];
}
