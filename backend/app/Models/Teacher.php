<?php

namespace App\Models;

use Illuminate\Foundation\Auth\User as Auth;
use Laravel\Sanctum\HasApiTokens;

class Teacher extends Auth
{
    use HasApiTokens;
    public $primaryKey = 'teacher_id';
    protected $fillable = [
        'name',
        'email',
        'additional_info',
        'password',
    ];
}
