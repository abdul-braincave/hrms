<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class SafetyCheck extends Model
{
    use HasFactory;
    protected $table = 'safety_check';
    protected $fillable = [
        'name',
        'description',
        'image_path'
    ];

    protected $appends = ['image_url'];

    public function getImageUrlAttribute()
    {
        return $this->image_path
            ? asset('hrms/uploads/safety_img/' . $this->image_path)
            : null;
    }
}
