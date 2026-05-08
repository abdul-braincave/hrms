<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Attendace_time extends Model
{
    use HasFactory;
    public $timestamps = false;
    protected $primaryKey = 'time_attendance_id';
    protected $table = 'xin_attendance_time'; // your CI table
    protected $fillable = [
        'employee_id',
        'attendance_date',
        'clock_in',
        'clock_out',
        'time_late',
        'total_work',
        'total_rest',
        'early_leaving',
        'overtime',
        'attendance_status',
        'clock_in_out'
    ];
}
