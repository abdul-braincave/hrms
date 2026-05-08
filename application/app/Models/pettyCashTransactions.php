<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class pettyCashTransactions extends Model
{
    use HasFactory;
    protected  $table = 'petty_cash_transactions';
    protected $fillable = [
        'transaction_type',
        'date',
        'category',
        'amount',
        'description',
        'created_by',
        'site',
        'location_id',
        'mode',
        'remark',
        'ac_type',
        'related_bill',
        'status',
        'edited'
    ];
    protected $casts = [
        'date' => 'date'
    ];

    public function creator()
    {
        return $this->belongsTo(\App\Models\xin_employees::class, 'created_by', 'user_id');
    }
// public function editp()
// {
//     return $this->hasOne('App\Models\PettyCashTransactionsEdit', 'id', 'petty_id');
// }
    public function updater()
    {
        return $this->belongsTo(\App\Models\xin_employees::class, 'updated_by', 'user_id');
    }
}
