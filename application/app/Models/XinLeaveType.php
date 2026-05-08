<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class XinLeaveType extends Model
{
    use HasFactory;
    protected $table = 'xin_leave_type';
    protected $primaryKey = 'leave_type_id';
}
