<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class TransactionChild extends Model
{
    public $primaryKey = 'transaction_child_id';
    protected $fillable = ['key','value','transaction_id'];
    public function transaction()
    {
        return $this->belongsTo(CrudTransaction::class,'transaction_id','transaction_id');
    }
}
