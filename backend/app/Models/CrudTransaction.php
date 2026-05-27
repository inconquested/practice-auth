<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class CrudTransaction extends Model
{
    public $primaryKey = 'transaction_id';
    protected $fillable = [
        'title',
        'description',
        'qty',
        'qlty',
    ];

    public function children()
    {
        return $this->hasMany(TransactionChild::class,'transaction_id','transaction_id');
    }
}
