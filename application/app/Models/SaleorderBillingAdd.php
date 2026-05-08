<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class SaleorderBillingAdd extends Model
{
    use HasFactory;

    protected $table = 'saleorder_billing_add';
    protected $primaryKey = 'billing_id';

    public $timestamps = false;

    protected $fillable = [
        'saleorder_id',
        'name',
        'email',
        'phone',
        'address',
        'city',
        'state',
        'pincode',
        'country',
        'default_b'
    ];


    public function saleorder()
    {
        return $this->belongsTo(Saleorder::class, 'saleorder_id');
    }

}
