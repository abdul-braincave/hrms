<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class SaleorderPaymentSchedule extends Model
{
    use HasFactory;

    protected $table = 'saleorder_payment_schedules';

    protected $primaryKey = 'id';

    protected $fillable = [
        'saleorder_id',
        'quotation_id',
        'sr_no',
        'amount_percentage',
        'amount',
        'payment_date'
    ];
}
