<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class PettyCashTransactionsEdit extends Model
{
    use HasFactory;

    // Specify the table name in case it's not automatically inferred
    protected $table = 'petty_cash_transactions_edit';

    // Primary key for this table
    protected $primaryKey = 'id'; // Assuming your primary key is 'id'

    // By default, Eloquent assumes `created_at` and `updated_at` columns exist.
    // If you don't have these columns in your table, set them to false.
    public $timestamps = true;

    // Specify which attributes should be mass assignable (set the attributes you want to fill)
    protected $fillable = [
        'petty_id',
        'transaction_type',
        'date',
        'category',
        'amount',
        'site',
        'location_id',
        'mode',
        'ac_type',
        'created_by',
        'related_bill',
        'remark',
        'status',
        'created_by',
        'created_at',
        'updated_at',
    ];


    public function pettyCashTransaction()
    {
        return $this->belongsTo(PettyCashTransactions::class, 'petty_id', 'petty_id');
    }

    // You can define other relationships like 'creator' here (if needed) to load associated data
    public function creator()
    {
        return $this->belongsTo(User::class, 'created_by');
    }

    // public function updater()
    // {
    //     return $this->belongsTo(User::class, 'updated_by');
    // }


    // You can also create custom methods to handle additional business logic
}
