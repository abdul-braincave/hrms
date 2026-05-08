<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class BillOfMaterial extends Model
{
    use HasFactory;
    protected $fillable = [
        'bom_id',
        'name',
        'version',
        'uom',
        'qty',
        'effective_from',
        'effective_to',
        'status'

    ];
    protected $table = 'bill_of_material';
}
