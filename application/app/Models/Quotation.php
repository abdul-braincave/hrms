<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Quotation extends Model
{
    use HasFactory;

    protected $table = 'quotation';
    protected $primaryKey = 'quotation_id';

    public function items()
    {
        return $this->hasMany(QuotationItem::class, 'quotation_id', 'quotation_id');
    }

    public function files()
    {
        return $this->hasMany(QuotationFile::class, 'quotation_id', 'quotation_id');
    }

    // public function billing()
    // {
    //     return $this->hasOne(related: QuotationBillingAdd::class, foreignKey: 'quotation_id');
    // }

    // public function shipping()
    // {
    //     return $this->hasOne(related: QuotationShippingAdd::class, foreignKey: 'quotation_id');
    // }
        public function billing()
        {
            return $this->hasOne(QuotationBillingAdd::class, 'quotation_id')
                        ->where('default_b', 1);
        }

        public function shipping()
        {
            return $this->hasOne(QuotationShippingAdd::class, 'quotation_id')
                        ->where('default_b', 1);
        }

    public function paymentSchedules()
    {
        return $this->hasMany(
            \App\Models\SaleorderPaymentSchedule::class,
            'saleorder_id',
            'saleorder_id'
        )->orderBy('sr_no');
    }

    public function invoices()
    {
        return $this->hasMany(Invoice::class, 'quotation_id', 'quotation_id');
    }

    public function saleOrders()
    {
        return $this->hasMany(Saleorder::class, 'quotation_id', 'quotation_id');
    }

    public function customer()
    {
        return $this->belongsTo(Client::class, 'customer_id');
    }
}
