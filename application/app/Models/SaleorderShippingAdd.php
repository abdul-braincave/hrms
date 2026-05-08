<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class SaleorderShippingAdd extends Model
{
    use HasFactory;

    protected $table = 'saleorder_shipping_add';
    protected $primaryKey = 'shipping_id';
    public $timestamps = true;

    protected $fillable = [
        'saleorder_id','name','email','phone','address','city','state','pincode','country','default_b'
    ];

    public function saleorder()
    {
        return $this->belongsTo(Saleorder::class, 'saleorder_id');
    }

}
