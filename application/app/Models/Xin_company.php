<?php

namespace App\Models;
use App\Models\Quos;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Xin_company extends Model
{
    use HasFactory;
    protected $table = 'xin_companies';

    public function quos()
    {
        return $this->hasMany(Quos::class, 'company_id', 'company_id');
    }
}
