<?php

namespace App\Http\Controllers\finance;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;
use Illuminate\Http\JsonResponse;
use Illuminate\Validation\Rule;

class CashRegisterController extends Controller
{
    /**
     * The ID for the main cash account.
     */
    const CASH_ACCOUNT_ID = 100;

    private static function _getDummyData()
    {
        return [
            // These are now general ledger accounts, not just banks.
            'ledgers' => collect([
                (object)['id' => self::CASH_ACCOUNT_ID, 'name' => 'Cash in Hand', 'is_active' => true],
                (object)['id' => 201, 'name' => 'Sales Account', 'is_active' => true],
                (object)['id' => 202, 'name' => 'Purchase Account', 'is_active' => true],
                (object)['id' => 301, 'name' => 'Rent Expense', 'is_active' => true],
                (object)['id' => 302, 'name' => 'Office Supplies', 'is_active' => true],
                (object)['id' => 401, 'name' => 'Capital Account', 'is_active' => true],
            ]),
            // These transactions now represent entries in the cash ledger.
            'transactions' => [
                'openingBalance' => 15000.00,
                'entries' => [
                    ['id' => 501, 'date' => '2025-09-01', 'particulars' => 'Cash Sales', 'debit' => 25000.00, 'credit' => 0],
                    ['id' => 502, 'date' => '2025-09-02', 'particulars' => 'Paid for Office Supplies', 'debit' => 0, 'credit' => 4500.00],
                    ['id' => 503, 'date' => '2025-09-05', 'particulars' => 'Paid Rent for the month', 'debit' => 0, 'credit' => 10000.00],
                    ['id' => 504, 'date' => '2025-09-10', 'particulars' => 'Cash received from sales', 'debit' => 12000.00, 'credit' => 0],
                    ['id' => 505, 'date' => '2025-09-15', 'particulars' => 'Cash withdrawn for personal use', 'debit' => 0, 'credit' => 5000.00],
                ]
            ]
        ];
    }

    /**
     * Display the cash register ledger.
     */
    public function index(Request $request)
    {
        $data = self::_getDummyData();

        if ($request->wantsJson()) {
            $cashTransactions = $data['transactions'];
            $responseData = [
                'name' => 'Cash Register',
                'openingBalance' => $cashTransactions['openingBalance'],
                'transactions' => $cashTransactions['entries'],
            ];
            return new JsonResponse(['data' => $responseData]);
        }
        return view('admin.finance.cash_register.index');
    }

    /**
     * Show the form for creating a new cash transaction.
     */
    public function create()
    {
        $dummyData = self::_getDummyData();
        $ledgers = $dummyData['ledgers']->where('is_active', true);
        return view('admin.finance.cash_register.create', [
            'ledgers' => $ledgers,
            'cash_account_id' => self::CASH_ACCOUNT_ID
        ]);
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'transaction_date' => 'required|date',
            'narration' => 'required|string|max:255',
            'details' => 'required|array|min:2',
            'details.*.type' => ['required', Rule::in(['Dr', 'Cr'])],
            'details.*.account_id' => 'required|integer',
            'details.*.amount' => 'required|numeric|gt:0',
        ]);

        // After initial validation, run custom accounting logic checks.
        $validator->after(function ($validator) use ($request) {
            $details = $request->input('details', []);
            $totalDebit = 0;
            $totalCredit = 0;
            $cashAccountFound = false;

            foreach ($details as $detail) {
                if (!empty($detail['amount'])) {
                    if ($detail['type'] === 'Dr') {
                        $totalDebit += (float)$detail['amount'];
                    } elseif ($detail['type'] === 'Cr') {
                        $totalCredit += (float)$detail['amount'];
                    }
                }
                if ((int)$detail['account_id'] === self::CASH_ACCOUNT_ID) {
                    $cashAccountFound = true;
                }
            }

            // 1. Check if debits equal credits
            if (round($totalDebit, 2) !== round($totalCredit, 2)) {
                $validator->errors()->add('details', 'Total Debit must be equal to Total Credit.');
            }

            // 2. Check if at least one entry is for the cash account
            if (!$cashAccountFound) {
                $validator->errors()->add('details', 'A cash transaction must include the "Cash in Hand" account.');
            }
        });

        if ($validator->fails()) {
            return redirect()->back()->withErrors($validator)->withInput();
        }

        // If validation passes, process the data (e.g., save to database)
        // ... Your database logic would go here ...

        return redirect()->route('finance.cash-register.index')->with('success', 'Transaction saved successfully!');
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit($id)
    {
        // Simulate fetching an existing transaction
        $transaction = (object) [
            'id' => $id,
            'transaction_date' => '2025-09-02',
            'narration' => 'Paid for Office Supplies',
        ];
        $details = collect([
            (object) ['type' => 'Dr', 'account_id' => 302, 'amount' => 4500.00],
            (object) ['type' => 'Cr', 'account_id' => self::CASH_ACCOUNT_ID, 'amount' => 4500.00],
        ]);

        $allDummyData = self::_getDummyData();
        $ledgers = $allDummyData['ledgers']->where('is_active', true);

        return view('admin.finance.cash_register.edit', [
            'transaction' => $transaction,
            'details' => $details,
            'ledgers' => $ledgers,
            'cash_account_id' => self::CASH_ACCOUNT_ID
        ]);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, $id)
    {
        // Validation logic is identical to the store method.
        $validator = Validator::make($request->all(), [
            'transaction_date' => 'required|date',
            'narration' => 'required|string|max:255',
            'details' => 'required|array|min:2',
            'details.*.type' => ['required', Rule::in(['Dr', 'Cr'])],
            'details.*.account_id' => 'required|integer',
            'details.*.amount' => 'required|numeric|gt:0',
        ]);

        $validator->after(function ($validator) use ($request) {
            $details = $request->input('details', []);
            $totalDebit = 0;
            $totalCredit = 0;
            $cashAccountFound = false;

            foreach ($details as $detail) {
                if (!empty($detail['amount'])) {
                    if ($detail['type'] === 'Dr') {
                        $totalDebit += (float)$detail['amount'];
                    } elseif ($detail['type'] === 'Cr') {
                        $totalCredit += (float)$detail['amount'];
                    }
                }
                if ((int)$detail['account_id'] === self::CASH_ACCOUNT_ID) {
                    $cashAccountFound = true;
                }
            }

            if (round($totalDebit, 2) !== round($totalCredit, 2)) {
                $validator->errors()->add('details', 'Total Debit must be equal to Total Credit.');
            }
            if (!$cashAccountFound) {
                $validator->errors()->add('details', 'A cash transaction must include the "Cash in Hand" account.');
            }
        });

        if ($validator->fails()) {
            return redirect()->back()->withErrors($validator)->withInput();
        }

        // If validation passes, update the record in the database
        // ... Your database logic would go here ...

        return redirect()->route('finance.cash-register.index')->with('success', 'Transaction updated successfully!');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy($id)
    {
        // Add your database delete logic here

        // For the demo, we always return a success response.
        if (request()->wantsJson()) {
            return new JsonResponse(['message' => 'Transaction deleted successfully.'], 200);
        }
        return back()->with('success', 'Transaction deleted!');
    }
}
