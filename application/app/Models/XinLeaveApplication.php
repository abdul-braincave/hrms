<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class XinLeaveApplication extends Model
{
    use HasFactory;
    protected $primaryKey = 'leave_id';

    protected $fillable = [
        'company_id',
        'employee_id',
        'department_id',
        'leave_type_id',
        'from_date',
        'to_date',
        'applied_on',
        'reason',
        'remarks',
        'status',
        'is_half_day',
        'is_notify',
        'leave_attachment',
    ];
    public function leaveType()
    {
        return $this->belongsTo(XinLeaveType::class, 'leave_type_id');
    }

    public function employee()
    {
        return $this->belongsTo(User::class, 'employee_id');
    }

    public function manager()
    {
        return $this->belongsTo(User::class, 'manager_id');
    }
}
