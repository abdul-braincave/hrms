<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ManufacturingOrder extends Model
{
    use HasFactory;
    protected $fillable = [
        'mo_no', 'status','com_status', 'name', 'qty', 'uom','company_id','date'

    ];
    protected $table='manufacturing_order';
}
