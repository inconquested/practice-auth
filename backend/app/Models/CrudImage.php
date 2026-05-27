<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class CrudImage extends Model
{
    public $primaryKey = 'with_images_id';
    protected $fillable = [
        'title',
        'description',
        'qty',
        'image_url',
        'qlty',
    ];
}
