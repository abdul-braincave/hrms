<?php

namespace App\Http\Controllers\finance;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;
use Illuminate\Http\JsonResponse;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Gate;
use Log;
class TransactionController extends Controller
{
    // private static function _getDummyData()
    // {
    //     return [
    //         'accounts' => collect([
    //             (object)[
    //                 'id' => 1,
    //                 'bank_name' => 'State Bank of India',
    //                 'holder_name' => 'Ravi Kumar',
    //                 'account_number' => 'XXXXXX1234',
    //                 'is_active' => true,
    //             ],
    //             (object)[
    //                 'id' => 2,
    //                 'bank_name' => 'HDFC Bank',
    //                 'holder_name' => 'Priya Sharma',
    //                 'account_number' => 'XXXXXX5678',
    //                 'is_active' => true,
    //             ],
    //             (object)[
    //                 'id' => 3,
    //                 'bank_name' => 'ICICI Bank',
    //                 'holder_name' => 'Amit Singh',
    //                 'account_number' => 'XXXXXX9012',
    //                 'is_active' => true,
    //             ],
    //         ]),
    //         'transactions' => [
    //             "1" => [ // Corresponds to Account ID 1
    //                 'openingBalance' => 50000.00,
    //                 'transactions' => [
    //                     ['id' => 101, 'date' => '2025-09-01', 'particulars' => 'Salary Credit', 'debit' => 0, 'credit' => 75000.00],
    //                     ['id' => 102, 'date' => '2025-09-02', 'particulars' => 'Rent Payment - NEFT', 'debit' => 15000.00, 'credit' => 0],
    //                     ['id' => 103, 'date' => '2025-09-05', 'particulars' => 'Zomato Order', 'debit' => 750.00, 'credit' => 0],
    //                 ]
    //             ],
    //             "2" => [ // Corresponds to Account ID 2
    //                 'openingBalance' => 250000.00,
    //                 'transactions' => [
    //                     ['id' => 201, 'date' => '2025-09-03', 'particulars' => 'Vendor Payment - ABC Corp', 'debit' => 80000.00, 'credit' => 0],
    //                     ['id' => 202, 'date' => '2025-09-04', 'particulars' => 'Client Receipt - RTGS', 'debit' => 0, 'credit' => 150000.00],
    //                 ]
    //             ],
    //             "3" => [ // Corresponds to Account ID 3
    //                 'openingBalance' => 10000.00,
    //                 'transactions' => [
    //                     ['id' => 301, 'date' => '2025-09-05', 'particulars' => 'Amazon Purchase', 'debit' => 4500.00, 'credit' => 0],
    //                     ['id' => 302, 'date' => '2025-09-15', 'particulars' => 'Bill Payment Received', 'debit' => 0, 'credit' => 7500.00],
    //                     ['id' => 303, 'date' => '2025-09-21', 'particulars' => 'Movie Tickets', 'debit' => 950.00, 'credit' => 0]
    //                 ]
    //             ]
    //         ]
    //     ];
    // }
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    // public function index(Request $request)
    // {
    //     $data = self::_getDummyData();
    //     $accounts = $data['accounts'];
    //     if ($request->wantsJson()) {
    //         $validator = Validator::make($request->all(), [
    //             'bank_account_id' => 'required|integer',
    //             'start_date' => 'nullable|date',
    //             'end_date' => 'nullable|date|after_or_equal:start_date',
    //         ]);

    //         if ($validator->fails()) {
    //             return new JsonResponse(['errors' => $validator->errors()], 422);
    //         }

    //         $accountId = $request->input('bank_account_id');
    //         $allTransactions = $data['transactions'];

    //         // Find the selected account details
    //         $selectedAccount = $accounts->firstWhere('id', $accountId);
    //         // dd($selectedAccount);
    //         if (!$selectedAccount) {
    //             return new JsonResponse(['message' => 'Account not found.'], 404);
    //         }

    //         // Get transactions for the selected account
    //         $accountTransactions = $allTransactions[$accountId] ?? ['openingBalance' => 0, 'transactions' => []];

    //         // Here you would add the logic to filter transactions by the date range
    //         // For this dummy example, we will return all transactions for the account.

    //         $responseData = [
    //             'name' => "{$selectedAccount->bank_name} - {$selectedAccount->holder_name} ({$selectedAccount->account_number})",
    //             'openingBalance' => $accountTransactions['openingBalance'],
    //             'transactions' => $accountTransactions['transactions'],
    //         ];

    //         return new JsonResponse(['data' => $responseData]);
    //     }

    //     // Handle initial page load
    //     return view('admin.finance.transaction.index', [
    //         'accounts' => $accounts
    //     ]);
    // }
public function index(Request $request)
{
    if (!$request->wantsJson()) {
        $accounts = DB::table('bank_accounts')
            ->where('is_active', true)
            ->get();

        return view('admin.finance.transaction.index', compact('accounts'));
    }

    // Validate
    $validator = Validator::make($request->all(), [
        'bank_account_id' => 'required|integer',
        'start_date'      => 'required|date',
        'end_date'        => 'required|date|after_or_equal:start_date',
    ]);

    if ($validator->fails()) {
        return response()->json(['errors' => $validator->errors()], 422);
    }

    $accountId = $request->bank_account_id;
    $start     = $request->start_date;
    $end       = $request->end_date;

    // Find account
    $account = DB::table('bank_accounts')->where('id', $accountId)->first();
    if (!$account) {
        return response()->json(['message' => 'Account not found'], 404);
    }

    // Find last balance before date range
    $previousTransaction = DB::table('transactions')
        ->where('bank_account_id', $accountId)
        ->where('transaction_date', '<', $start)
        ->orderBy('transaction_date', 'desc')
        ->first();

    // Starting balance
  // Start with account’s closing balance OR 0
// $openingBalance = $account->closing_balance ?? 0;

// foreach ($previousTransaction as $pt) {
//     dd($previousTransaction);
//     if ($pt->type === 'Cr') {
//         $openingBalance += $pt->amount;
//     } elseif ($pt->type === 'Dr') {
//         $openingBalance -= $pt->amount;
//     }
// }
// Start with account’s closing balance OR 0
$openingBalance = $account->closing_balance ?? 0;

// Sum credits before start date
$openingCr = DB::table('transactions')
    ->where('bank_account_id', $accountId)
    ->where('transaction_date', '<', $start)
    ->where('type', 'Cr')
    ->sum('amount');

// Sum debits before start date
$openingDr = DB::table('transactions')
    ->where('bank_account_id', $accountId)
    ->where('transaction_date', '<', $start)
    ->where('type', 'Dr')
    ->sum('amount');

// Final opening balance
$openingBalance = $openingBalance + $openingCr - $openingDr;
    // Get all transactions in the range
    $transactions = DB::table('transactions')
        ->where('bank_account_id', $accountId)
        ->whereBetween('transaction_date', [$start, $end])
        ->orderBy('transaction_date', 'asc')
        ->get();

    // Format JSON exactly for your JavaScript
    $formatted = [];
    foreach ($transactions as $t) {
        $formatted[] = [
            'id'         => $t->id,
            'date'       => $t->transaction_date,
            'particulars'=> $t->description,
            'amount'     => $t->amount,   // <--- number
            'type'       => $t->type      // <--- 'Cr' or 'Dr'
        ];
    }

    // Return final JSON
    return response()->json([
        'data' => [
            'name'           => $account->bank_name . " - " . $account->account_holder_name,
            'openingBalance' => $openingBalance,
            'transactions'   => $formatted
        ]
    ]);
}
private static function _getDynamicData(Request $request)
{
    // Fetch active bank accounts from the database
    $accounts = DB::table('bank_accounts')->where('is_active', true)->get();

    // Prepare an array to hold transactions data
    $transactions = [];

    // Loop through each active bank account
    foreach ($accounts as $account) {
        // Fetch all transactions for the account
        $accountTransactions = DB::table('transactions')
            ->where('bank_account_id', $account->id)
            ->orderBy('transaction_date', 'asc')
            ->get();

        // Initialize opening balance from the account (use closing_balance if no transactions are found)
        $openingBalance = $account->closing_balance;

        // Initialize the balance
        $balance = $openingBalance;

        // Apply the selected date range filters
        $filteredTransactions = $accountTransactions->filter(function ($transaction) use ($request) {
            $startDate = $request->input('start_date');
            $endDate = $request->input('end_date');

            $transactionDate = $transaction->transaction_date;
            return ($startDate && $transactionDate >= $startDate) && ($endDate && $transactionDate <= $endDate);
        });

        // For transactions within the selected range, calculate the balance
        $accountTransactions = $filteredTransactions->map(function ($transaction) use (&$balance) {
            // Check the type and adjust the balance accordingly
            if ($transaction->type == 'Dr') {
                // Debit: Subtract the amount
                $balance -= $transaction->amount;
            } else if ($transaction->type == 'Cr') {
                // Credit: Add the amount
                $balance += $transaction->amount;
            }

            // Add the current balance to the transaction
            $transaction->balance = $balance;  // Store current balance in the transaction object
            return $transaction;
        });

        // Add to the transactions array for this account
        $transactions[$account->id] = [
            'openingBalance' => $openingBalance,
            'transactions' => $accountTransactions,
        ];
    }

    // Return the data as an array
    return [
        'accounts' => $accounts,
        'transactions' => $transactions,
    ];
}
/**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create()
    {
        // $accounts = BankAccount::where('is_active', true)->get();
        // $dummyData = self::_getDummyData();
        $accounts = DB::table('bank_accounts')->where('is_active',1)->get();

        return view('admin.finance.transaction.create', [
            'accounts' => $accounts
        ]);
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
//    public function store(Request $request)
// {
//     // dd($request->all());
//     // Validate request
//     $request->validate([
//         'transaction_date' => 'required|date',
//         'description' => 'required|string|max:255',
//         'details' => 'required|array|min:2',
//         'details.*.type' => 'required|in:Dr,Cr',
//         'details.*.account_id' => 'required|exists:bank_accounts,id',
//         'details.*.amount' => 'required|numeric|min:0.01'
//     ]);

//     DB::beginTransaction();

//     try {

//         $date = $request->transaction_date;
//         $desc = $request->description;

//         // Loop each row and insert
//         foreach ($request->details as $row) {

//             DB::table('transactions')->insert([
//                 'transaction_date' => $date,
//                 'description'      => $desc,
//                 'type'             => $row['type'],
//                 'bank_account_id'  => $row['account_id'],
//                 'amount'           => $row['amount'],
//                 'created_at'       => now(),
//                 'updated_at'       => now(),
//             ]);

//             // Update account balance
//             $account = DB::table('bank_accounts')
//                 ->where('id', $row['account_id'])
//                 ->first();

//             if ($row['type'] === 'Cr') {
//                 $newBalance = $account->closing_balance + $row['amount'];
//             } else {
//                 $newBalance = $account->closing_balance - $row['amount'];
//             }

//             DB::table('bank_accounts')
//                 ->where('id', $row['account_id'])
//                 ->update(['closing_balance' => $newBalance]);
//         }

//         DB::commit();

//         return redirect()
//             ->route('finance.transaction.index')
//             ->with('success', 'Transaction saved successfully!');

//     } catch (\Throwable $e) {

//         DB::rollBack();

//         return back()->with('error', 'Error: ' . $e->getMessage());
//     }
// }
public function store(Request $request)
{
    // Fix the malformed array coming from details[][field]
    $flat = $request->details;

    $rebuilt = [];
    $temp = [];

    foreach ($flat as $row) {

        // Each row contains only ONE key, so detect which one
        if (isset($row['type'])) {
            $temp['type'] = $row['type'];
        }

        if (isset($row['account_id'])) {
            $temp['account_id'] = $row['account_id'];
        }

        if (isset($row['amount'])) {
            $temp['amount'] = $row['amount'];
        }

        // When all 3 fields collected → push to final array
        if (count($temp) === 3) {
            $rebuilt[] = $temp;
            $temp = []; // reset for next one
        }
    }

    // Replace request->details with the cleaned array
    $request->merge(['details' => $rebuilt]);

    // VALIDATE AGAINST CLEAN DATA
    $request->validate([
        'transaction_date' => 'required|date',
        'description' => 'required|string|max:255',

        'details' => 'required|array|min:2',
        'details.*.type' => 'required|in:Dr,Cr',
        'details.*.account_id' => 'required|exists:bank_accounts,id',
        'details.*.amount' => 'required|numeric|min:0.01'
    ]);

    DB::beginTransaction();

    try {

        $date = $request->transaction_date;
        $desc = $request->description;

        foreach ($request->details as $row) {

            // Insert transaction
            DB::table('transactions')->insert([
                'transaction_date' => $date,
                'description'      => $desc,
                'type'             => $row['type'],
                'bank_account_id'  => $row['account_id'],
                'amount'           => $row['amount'],
                'created_at'       => now(),
                'updated_at'       => now(),
            ]);

            // Update bank balance
            $account = DB::table('bank_accounts')->where('id', $row['account_id'])->first();

            $newBalance = $row['type'] === 'Cr'
                        ? $account->closing_balance + $row['amount']
                        : $account->closing_balance - $row['amount'];

            // DB::table('bank_accounts')->where('id', $row['account_id'])
            //     ->update(['closing_balance' => $newBalance]);
        }

        DB::commit();

        return redirect()->route('finance.transaction.index')
            ->with('success', 'Transaction saved successfully!');

    } catch (\Throwable $e) {

        DB::rollBack();
        return back()->with('error', 'Error: ' . $e->getMessage());
    }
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
    // public function edit($id)
    // {
    //     // --- DATA SIMULATION ---
    //     // In a real application, you would query your database like this:
    //     // $transaction = Transaction::findOrFail($id);
    //     // $details = $transaction->details;
    //     // $accounts = BankAccount::where('is_active', true)->get();

    //     // For this demo, we'll manually create data for a specific ID.
    //     // Let's pretend the user is editing the transaction with ID=1.
    //     // $transaction = (object) [
    //     //     'id' => $id,
    //     //     'transaction_date' => '2025-09-22',
    //     //     'narration' => 'Purchase of office stationery and supplies',
    //     // ];

    //     // $details = collect([
    //     //     (object) ['type' => 'Dr', 'account_id' => 1, 'amount' => 7500.00],
    //     //     (object) ['type' => 'Cr', 'account_id' => 3, 'amount' => 7500.00],
    //     // ]);

    //     // $allDummyData = self::_getDummyData();
    //     // $accounts = $allDummyData['accounts']->where('is_active', true);
    //     $id = $id;
    //     $accounts = DB::table('bank_accounts')->get();
    //     $transaction= DB::table('transactions')->where('id',$id)->first();

    //     return view('admin.finance.transaction.edit', [
    //         'transaction' => $transaction,
    //         'details' => $details,
    //         'accounts' => $accounts,
    //     ]);
    // }
public function edit($id)
{
     if (!Gate::allows('permission', ['105.5.3.2'])) {
                Log::error('permission denied', [
                    'process' => '[permissions][tasks][index]',
                    'ref' => config('app.debug_ref'),
                    'function' => __FUNCTION__,
                    'file' => basename(__FILE__),
                    'line' => __LINE__,
                    'path' => __FILE__,
                ]);
                abort(403);
            }
    // Get the transaction by ID
    $transaction = DB::table('transactions')->where('id', $id)->first();

    if (!$transaction) {
        abort(404, 'Transaction not found');
    }

    // Get accounts list
    $accounts = DB::table('bank_accounts')->get();

    return view('admin.finance.transaction.edit', [
        'transaction' => $transaction,
        'accounts' => $accounts
    ]);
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
    $request->validate([
        'transaction_date' => 'required|date',
        'description' => 'required|string|max:255',
        'type' => 'required|in:Dr,Cr',
        'bank_account_id' => 'required|exists:bank_accounts,id',
        'amount' => 'required|numeric|min:0.01'
    ]);

    DB::table('transactions')->where('id', $id)->update([
        'transaction_date' => $request->transaction_date,
        'description'      => $request->description,
        'type'             => $request->type,
        'bank_account_id'  => $request->bank_account_id,
        'amount'           => $request->amount,
        'updated_at'       => now(),
    ]);

    return redirect()
        ->route('finance.transaction.index')
        ->with('success', 'Transaction updated successfully!');
}

    /**
     * Remove the specified resource from storage.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
  public function destroy($id)
{
     if (!Gate::allows('permission', ['105.5.3.3'])) {
                 return response()->json([
            'message' => 'You dont have the permission',
            // 'error' => $e->getMessage()
        ], 500);
            }
    try {

        // check if transaction exists
        $transaction = DB::table('transactions')->where('id', $id)->first();

        if (!$transaction) {
            return response()->json([
                'message' => 'Transaction not found'
            ], 404);
        }

        // delete main transaction
        DB::table('transactions')->where('id', $id)->delete();



        return response()->json([
            'message' => 'Transaction deleted successfully'
        ], 200);

    } catch (\Throwable $e) {
        return response()->json([
            'message' => 'Failed to delete transaction',
            'error' => $e->getMessage()
        ], 500);
    }
}
}
