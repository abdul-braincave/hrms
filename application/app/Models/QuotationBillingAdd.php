<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class QuotationBillingAdd extends Model
{
    use HasFactory;

    protected $table = 'quotation_billing_add';

    protected $primaryKey = 'billing_id';

    public $timestamps = false;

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
