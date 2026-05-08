<?php

namespace App\Http\Controllers\API;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Gate;

class PettyCashController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        //
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function store(Request $request)
    {
        //
    }

    /**
     * Display the specified resource.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function show($id)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function update(Request $request, $id)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function destroy($id)
    {
        //
    }

    public function accounts()
    {
        $accounts = DB::table('petty_cash_accounts')->get();
        return response()->json($accounts);
    }
    public function sites()
    {
        $sites = DB::table('petty_cash_sites')->get();
        return response()->json($sites);
    }
    public function categories()
    {
        $categories = DB::table('petty_cash_categories')->get();
        return response()->json($categories);
    }
    public function paymentMethods()
    {
        $paymentMethods = DB::table('xin_payment_method')->get();
        return response()->json($paymentMethods);
    }

    public function permissions()
    {
        $user = auth()->user();

        if (Gate::allows('permission', ['105.5.4.1'])) return response()->json(['permission' => true]);

        return response()->json(['permission' => false, 'message' => 'You do not have permission to access this module.']);
    }
}
