<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class QuotationShippingAdd extends Model
{
    use HasFactory;

    protected $table = 'quotation_shipping_add';

    protected $primaryKey = 'shipping_id';

    public $timestamps = true;

    protected $fillable = [
        'quotation_id',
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

    public function quotation()
    {
        return $this->belongsTo(Quotation::class, 'quotation_id');
    }
}
