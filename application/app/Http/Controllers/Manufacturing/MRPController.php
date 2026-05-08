<?php
// app/Http/Controllers/MRPController.php

namespace App\Http\Controllers\Manufacturing;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class MRPController extends Controller
{
    public function index()
    {
        return view('manufacturing.mrp.index');
    }

    public function create()
    {
        return view('manufacturing.mrp.create');
    }

    public function processOptions(Request $request)
{
    $options = $request->input('options', []);

    if (in_array('create', $options)) {
        return redirect()->route('mrp.create');
    }

    if (in_array('from_sales_order', $options)) {
        return redirect()->route('mrp.createFromSalesOrder');
    }

    return back()->with('error', 'Please select at least one option.');
}

}

