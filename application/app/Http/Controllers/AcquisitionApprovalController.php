<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class AcquisitionApprovalController extends Controller
{
    public function index(){
        return view('pages.acquisition_approval.index');
    }

    public function payment(){
        return view('pages.payment_registration.index');
    }

    public function resource_tracking(){
        return view('pages.resource_tracking.index');
    }

    public function checklist(){
        return view('pages.legal_checklist.index');
    }
}
