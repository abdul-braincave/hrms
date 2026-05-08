<?php

namespace App\Http\Controllers\company;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Xin_company;
class CompanyController extends Controller
{
    public function list(){
        $data = Xin_company::select('company_id','name','trading_name')->latest()->get();
        return response()->json($data);
    }
}
