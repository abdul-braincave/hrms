<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Saleorder extends Model
{
    use HasFactory;

    protected $table = 'saleorder';
    protected $primaryKey = 'saleorder_id';

    public $timestamps = false;

    protected $fillable = [
        'saleorder_no',
        'saleorder_for',
        'quotation_id',
        'saleorder_amount',
        'product_name',
        'q_title',
        'pic_name',
        'pic_email',
        'pic_phone',
        'customer_id',
        'q_date',
        'q_expire_date',
        'project_s_add',
        'status',
        'term_condition',
        'term_condition_description',
        'q_notes',
        'paras',
        'scoop',
        'po_id'

    ];

    public function items()
    {
        return $this->hasMany(SaleOrderItem::class, 'saleorder_id', 'saleorder_id');
    }

    public function paymentSchedules()
    {
        return $this->hasMany(
            \App\Models\SaleorderPaymentSchedule::class,
            'saleorder_id',
            'saleorder_id'
        )->orderBy('sr_no');
    }


    public function billing()
    {
        return $this->hasOne(related: SaleorderBillingAdd::class, foreignKey: 'saleorder_id');
    }

    public function shipping()
    {
        return $this->hasOne(related: SaleorderShippingAdd::class, foreignKey: 'saleorder_id');
    }

    public function quotation()
    {
        return $this->belongsTo(Quotation::class, 'quotation_id', 'quotation_id');
    }

    public function invoices()
    {
        return $this->hasMany(
            Invoice::class,
            'saleorder_id',
            'saleorder_id'
        );
    }
}
