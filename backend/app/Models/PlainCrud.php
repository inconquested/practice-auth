<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class PlainCrud extends Model
{
    public $primaryKey = 'plain_id';
    protected $fillable = [
        'title',
        'description',
        'qty',
        'qlty',
    ];
}
