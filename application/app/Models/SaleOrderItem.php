<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class SaleOrderItem extends Model
{
    use HasFactory;

    protected $table = 'saleorder_items';

    protected $primaryKey = 'id'; // change if different

    public $timestamps = false;

    protected $fillable = [
        'saleorder_id',
        'saleorder_number',
        'quotation_number',
        'product_id',
        'product_name',
        'product_description',
        'uom',
        'unit_price',
        'quantity',
        'total_price',
        'gst_percent',
        'gst_amount',
        'row_total'
    ];

    public function saleorder()
    {
        return $this->belongsTo(Saleorder::class, 'saleorder_id');
    }
}
