<?php

namespace App\Models;

use Illuminate\Foundation\Auth\User as Auth;
use Laravel\Sanctum\HasApiTokens;

class Admin extends Auth
{
    use HasApiTokens;
    public $primaryKey = 'admin_id';
    protected $fillable = [
        'name',
        'email',
        'additional_info',
        'password',
    ];
}
