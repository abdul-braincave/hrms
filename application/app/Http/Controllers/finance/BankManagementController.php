<?php

namespace App\Http\Controllers\finance;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
class BankManagementController extends Controller
{
    /**
     * The constructor applies middleware.
     */
    public function __construct()
    {
        // Ensure the user is authenticated
        $this->middleware('auth');

        // Apply custom middleware to the 'index' method only
        $this->middleware('BankAccountPermissionMiddleware')->only(['index']);

        // Optionally, apply middleware to destroy or other methods as needed
        // $this->middleware('bankAccountsMiddlewareDestroy')->only(['destroy']);
    }
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
   public function index()
    {
        // Fetch all active bank accounts from the database
        $accounts = DB::table('bank_accounts')
            // ->where('is_active', true)  // Optionally filter for active accounts
            ->get();

        // Pass the data to the view
        return view('admin.finance.bank.index', compact('accounts'));
    }

    /**
     * Show the form for creating a new resource.
    *
    * @return \Illuminate\Http\Response
    */
    public function create()
    {

        return view('admin.finance.bank.create');
    }

    /**
     * Store a newly created resource in storage.
    *
    * @param  \Illuminate\Http\Request  $request
    * @return \Illuminate\Http\Response
    */
      public function store(Request $request)
    {
        // Validate incoming data
        $request->validate([
            'account_holder_name' => 'required|string|max:255',
            'bank_name' => 'required|string|max:255',
            'account_number' => 'required|string|max:255|unique:bank_accounts',
            'ifsc_code' => 'required|string|max:20',
            'branch_name' => 'required|string|max:255',
            'account_type' => 'required|string',
            'currency' => 'required|string',
            'closing_balance' => 'required|numeric',
            'opening_date' => 'required|date',
            'nominee_name' => 'nullable|string|max:255',
            'contact_phone' => 'nullable|string|max:15',
        ]);

        // Store the bank account in the database
          // Insert data into the bank_accounts table using DB facade
        DB::table('bank_accounts')->insert([
            'account_holder_name' => $request->account_holder_name,
            'bank_name' => $request->bank_name,
            'account_number' => $request->account_number,
            'ifsc_code' => $request->ifsc_code,
            'branch_name' => $request->branch_name,
            'account_type' => $request->account_type,
            'currency' => $request->currency,
            'closing_balance' => $request->closing_balance,
            'opening_date' => $request->opening_date,
            'nominee_name' => $request->nominee_name,
            'contact_phone' => $request->contact_phone,
            'created_at' => now(),  // Optional: If you want to set the timestamps manually
            'updated_at' => now(),  // Optional: If you want to set the timestamps manually
        ]);
        // Redirect the user back with a success message
        return redirect()->route('finance.bank.index')->with('success', 'Bank account created successfully!');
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
     * Show the form for editing the specified resource.
    *
    * @param  int  $id
    * @return \Illuminate\Http\Response
    */
    public function edit($id)
    {
        // Fetch the bank account data from the database using the DB facade
        $account = DB::table('bank_accounts')->where('id', $id)->first();

        // Check if the account exists
        if (!$account) {
            // If the account doesn't exist, redirect back with an error
            return redirect()->route('finance.bank.index')->with('error', 'Bank account not found.');
        }

        // Pass the account data to the view
        return view('admin.finance.bank.edit', compact('account'));
    }





    public function update(Request $request, $id)
    {
        // Validate the incoming data
        $request->validate([
            'account_holder_name' => 'required|string|max:255',
            'bank_name' => 'required|string|max:255',
            'account_number' => 'required|string|max:255|unique:bank_accounts,account_number,' . $id,
            'ifsc_code' => 'required|string|max:20',
            'branch_name' => 'required|string|max:255',
            'account_type' => 'required|string',
            'currency' => 'required|string',
            'closing_balance' => 'required|numeric',
            'opening_date' => 'required|date',
            'nominee_name' => 'nullable|string|max:255',
            'contact_phone' => 'nullable|string|max:15',
        ]);

        // Update the bank account in the database using DB facade
        $updated = DB::table('bank_accounts')
            ->where('id', $id)
            ->update([
                'account_holder_name' => $request->account_holder_name,
                'bank_name' => $request->bank_name,
                'account_number' => $request->account_number,
                'ifsc_code' => $request->ifsc_code,
                'branch_name' => $request->branch_name,
                'account_type' => $request->account_type,
                'currency' => $request->currency,
                'closing_balance' => $request->closing_balance,
                'opening_date' => $request->opening_date,
                'nominee_name' => $request->nominee_name,
                'contact_phone' => $request->contact_phone,
                'updated_at' => now(), // Manually set the update timestamp
            ]);

        // If the update was successful, redirect with a success message
        if ($updated) {
            return redirect()->route('finance.bank.index')->with('success', 'Bank account updated successfully!');
        }

        // If the update failed, redirect with an error message
        return back()->with('error', 'Failed to update the bank account. Please try again.');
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
  public function toggleStatus(Request $request, $id)
    {
        // Validate that is_active is sent and is a boolean value
        $request->validate([
            'is_active' => 'required',
        ]);
      if($request->is_active){

        $is_active =1;
      }else{
        $is_active=0;
      }
        // Update the bank account status in the database using the DB facade
        $updated = DB::table('bank_accounts')
            ->where('id', $id)
            ->update([
                'is_active' => $is_active,  // Update the is_active status
                'updated_at' => now(),  // Set the updated_at timestamp
            ]);

        // Return a response
        if ($updated) {
            return response()->json(['message' => 'Status updated successfully.']);
        }

        // Return an error response if the update failed
        return response()->json(['message' => 'Failed to update status.'], 500);
    }
}
