<?php

namespace App\Http\Controllers\finance;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\pettyCashTransactions;
use Illuminate\Support\Facades\DB;
use App\Exports\PettyCashExport;
use App\Imports\PettyCashImport;
use Maatwebsite\Excel\Facades\Excel;
use Maatwebsite\Excel\Validators\ValidationException;
use Illuminate\Pagination\LengthAwarePaginator;
use Illuminate\Support\Facades\Gate;

class PettyCashController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */

    public function exportExcel(Request $request)
    {
        abort_unless(
            Gate::allows('permission', ['105.5.4', '105.5.4.1', '105.5.4.2', '105.5.4.3', '105.5.4.4', '105.5.4.5']),
            403,
            'You do not have permission to perform this action.'
        );
        return Excel::download(
            new PettyCashExport(
                $request->start_date,
                $request->end_date,
            ),
            'petty_cash.xlsx'
        );
    }

    public function importExcel(Request $request)
    {
        abort_unless(
            Gate::allows('permission', ['105.5.4', '105.5.4.1', '105.5.4.2', '105.5.4.3', '105.5.4.4', '105.5.4.5']),
            403,
            'You do not have permission to perform this action.'
        );
        $request->validate([
            'file' => 'required|mimes:xlsx,xls,csv'
        ]);

        $import = new PettyCashImport();

        try {

            Excel::import($import, $request->file('file'));

            // Validation failures (row numbers + messages)
            $failures = $import->failures();

            $failedRows = collect($failures)->map(function ($failure) {
                return [
                    'row' => $failure->row(),      // Excel row number
                    'errors' => $failure->errors(),   // Validation messages
                    'values' => $failure->values(),   // Row data
                ];
            });

            return back()->with([
                'success' => 'Petty cash import completed.',
                'inserted' => $import->inserted,
                'skipped' => $import->skipped + $failedRows->count(),
                'failed_rows' => $failedRows,
            ]);
        } catch (ValidationException $e) {

            $failures = $e->failures();

            $failedRows = collect($failures)->map(function ($failure) {
                return [
                    'row' => $failure->row(),
                    'errors' => $failure->errors(),
                    'values' => $failure->values(),
                ];
            });

            return back()->with([
                'error' => 'Some rows failed to import.',
                'inserted' => $import->inserted,
                'skipped' => $import->skipped + count($failures),
                'failed_rows' => $failedRows,
            ]);
        }
    }

    //     public function index(Request $request)
//     {
//         abort_unless(
//             Gate::allows('permission', ['105.5.4', '105.5.4.1', '105.5.4.2', '105.5.4.3', '105.5.4.4']),
//             403,
//             'You do not have permission to perform this action.'
//         );
//         // $query = pettyCashTransactions::query();
//         $query = pettyCashTransactions::with(['creator']);
//         // $query = pettyCashTransactions::all();



    // // dd(pettyCashTransactions::select('status')->distinct()->get());

    //         // Filters
//         if ($request->search) {
//             $query->where(function ($q) use ($request) {
//                 $q->where('description', 'like', '%' . $request->search . '%')
//                     ->orWhere('category', 'like', '%' . $request->search . '%');
//             });
//         }

    //         // if (Gate::allows('permission', ['105.5.4.4'])) {
//         //     $query->where('created_by', auth()->id());
//         // }
//        $query->where(function ($q) {
//     $q->whereNull('status')          // include NULL
//       ->orWhere('status', '!=', 'pending'); // exclude only pending
// });


    // if (Gate::allows('permission', ['105.5.4.4'])) {

    //     $employeeLocationId = auth()->user()->employee->location_id ?? null;

    //     $query->where(function ($q) use ($employeeLocationId) {
//         $q->where('created_by', auth()->id())
//           ->orWhere('location_id', $employeeLocationId);
//     });
// }


    //         if ($request->start_date) {
//             $query->where('date', '>=', $request->start_date);
//         }

    //         if ($request->end_date) {
//             $query->where('date', '<=', $request->end_date);
//         }

    //         // IMPORTANT: Always calculate balances ASC
//         $records = $query->orderBy('date', 'asc')->orderBy('id', 'asc')->get();

    //         /* ===========================
//         STEP 1: Opening Balance
//         ============================ */
//         $openingBalance = 0;

    //         if ($request->start_date) {
//             $openingBalance = pettyCashTransactions::where('date', '<', $request->start_date)
//                 ->get()
//                 ->sum(
//                     fn($r) => $r->transaction_type === 'cr'
//                         ? $r->amount
//                         : -$r->amount
//                 );
//         }

    //         /* ===========================
//         STEP 2: Running Balance
//         ============================ */
//         $runningBalance = $openingBalance;
//         $transactions = [];

    //         foreach ($records as $record) {

    //             $amount = $record->transaction_type === 'cr'
//                 ? $record->amount
//                 : -$record->amount;

    //             $runningBalance += $amount;

    //             $transactions[] = [
//                 'id'          => $record->id,
//                 'date'        => $record->date->format('Y-m-d'),
//                 'type'        => $record->transaction_type,
//                 'category'    => $record->category,
//                 'site'        => $record->site,
//                 'ac_type'     => $record->ac_type,
//                 'mode'        => $record->mode,
//                 'description' => $record->description,
//                 'remark'      => $record->remark,
//                 'amount'      => $amount,
//                 'balance'     => $runningBalance,
//                 'created_by_name' => optional($record->creator)->first_name ?? '-',
//                 'created_at'  => $record->created_at->timestamp,
//             ];
//         }

    //         /* ===========================
//         STEP 3: Reverse (Latest First)
//         ============================ */
//         $transactions = collect($transactions)->reverse()->values();

    //         /* ===========================
//         STEP 4: Pagination
//         ============================ */
//         $perPage = $request->get('per_page', 25);

    //         $perPageOptions = ['ALL', 25, 50, 100];

    //         if (!in_array($perPage, $perPageOptions)) {
//             $perPage = 25;
//         }

    //         $page = LengthAwarePaginator::resolveCurrentPage();

    //         if ($perPage === 'ALL') {

    //             // Show all records without slicing
//             $paginated = new LengthAwarePaginator(
//                 $transactions,
//                 $transactions->count(),
//                 $transactions->count(), // per page = total count
//                 1, // single page
//                 [
//                     'path' => request()->url(),
//                     'query' => request()->query()
//                 ]
//             );
//         } else {

    //             $paginated = new LengthAwarePaginator(
//                 $transactions->slice(($page - 1) * $perPage, $perPage)->values(),
//                 $transactions->count(),
//                 $perPage,
//                 $page,
//                 [
//                     'path' => request()->url(),
//                     'query' => request()->query()
//                 ]
//             );
//         }

    //         return view('admin.finance.petty.index', [
//             'transactions'   => $paginated,
//             'search'         => $request->search,
//             'startDate'      => $request->start_date,
//             'endDate'        => $request->end_date,
//             'currentBalance' => $runningBalance,
//             'openingBalance' => $openingBalance,
//         ]);
//     }
// public function index(Request $request)
// {
//     abort_unless(
//         Gate::allows('permission', ['105.5.4', '105.5.4.1', '105.5.4.2', '105.5.4.3', '105.5.4.4']),
//         403,
//         'You do not have permission to perform this action.'
//     );

    //     // Get logged-in employee
//     $employee = \App\Models\xin_employees::where('user_id', auth()->id())->first();

    //     $query = pettyCashTransactions::with(['creator']);

    //     // ===============================
//     // MAIN FLOW (Exclude Pending)
//     // ===============================
//     $query->where(function ($q) {
//         $q->whereNull('status')
//           ->orWhereNotIn('status', ['pending', 'rejected']);
//     });

    //     // ===============================
//     // Location Filter
//     // ===============================

    //    $locations = DB::table('xin_office_location')
//     ->where('location_id', $request->input('location'))  // Use the actual location value
//     ->first();
//     if ($request->filled('location')) {

    //         $query->where('location_id', $request->location);

    //     } else {

    //         if (auth()->id() != 1) {
//             $query->where('created_by', auth()->id());
//         }
//     }

    //     // ===============================
//     // Search Filter
//     // ===============================
//     if ($request->search) {
//         $query->where(function ($q) use ($request) {
//             $q->where('description', 'like', '%' . $request->search . '%')
//               ->orWhere('category', 'like', '%' . $request->search . '%');
//         });
//     }

    //     // ===============================
//     // Date Filters
//     // ===============================
//     if ($request->start_date) {
//         $query->where('date', '>=', $request->start_date);
//     }

    //     if ($request->end_date) {
//         $query->where('date', '<=', $request->end_date);
//     }

    //     // ===============================
//     // Fetch Records
//     // ===============================
//     $records = $query->orderBy('date', 'asc')
//                      ->orderBy('id', 'asc')
//                      ->get();

    //     // ===============================
//     // Opening Balance
//     // ===============================
//     $openingBalance = 0;

    //     if ($request->start_date) {

    //         $openingQuery = pettyCashTransactions::where('date', '<', $request->start_date)
//                 ->where(function ($q) {
//                         $q->whereNull('status')
//                         ->orWhereNotIn('status', ['pending', 'rejected']);
//                     });
//             // ->where(function ($q) {
//             //     $q->whereNull('status')
//             //       ->orWhere('status', '!=', 'pending');
//             // });


    //         if ($request->filled('location')) {
//             $openingQuery->where('location_id', $request->location);
//         } elseif (auth()->id() != 1) {
//             $openingQuery->where('created_by', auth()->id());
//         }

    //         $openingBalance = $openingQuery->get()
//             ->sum(fn($r) => $r->transaction_type === 'cr' ? $r->amount : -$r->amount);
//     }

    //     // ===============================
//     // Running Balance
//     // ===============================
//     $runningBalance = $openingBalance;
//     $transactions = [];

    //     foreach ($records as $record) {

    //         $amount = $record->transaction_type === 'cr'
//             ? $record->amount
//             : -$record->amount;

    //         $runningBalance += $amount;

    //         $transactions[] = [
//             'id' => $record->id,
//             'date' => $record->date->format('Y-m-d'),
//             'type' => $record->transaction_type,
//             'category' => $record->category,
//             'site' => $record->site,
//             'ac_type' => $record->ac_type,
//             'mode' => $record->mode,
//             'description' => $record->description,
//             'remark' => $record->remark,
//             'amount' => $amount,
//             'balance' => $runningBalance,
//             'created_by_name' => optional($record->creator)->first_name ?? '-',
//             'created_at' => $record->created_at->timestamp,
//         ];
//     }

    //     $transactions = collect($transactions)->reverse()->values();

    //     // ===============================
//     // Pagination
//     // ===============================
//     $perPage = $request->get('per_page', 25);
//     $perPageOptions = ['ALL', 25, 50, 100];

    //     if (!in_array($perPage, $perPageOptions)) {
//         $perPage = 25;
//     }

    //     $page = LengthAwarePaginator::resolveCurrentPage();

    //     if ($perPage === 'ALL') {

    //         $paginated = new LengthAwarePaginator(
//             $transactions,
//             $transactions->count(),
//             $transactions->count(),
//             1,
//             [
//                 'path' => request()->url(),
//                 'query' => request()->query()
//             ]
//         );

    //     } else {

    //         $paginated = new LengthAwarePaginator(
//             $transactions->slice(($page - 1) * $perPage, $perPage)->values(),
//             $transactions->count(),
//             $perPage,
//             $page,
//             [
//                 'path' => request()->url(),
//                 'query' => request()->query()
//             ]
//         );
//     }

    //     // ==========================================================
//     // 🔥 NEW: Fetch Pending Entries (Separate Variable)
//     // Only if employee department_id == 1
//     // ==========================================================
//     $pendingTransactions = collect();
// // $employee && $employee->department_id == 111;
//    if ((Gate::allows('permission', ['105.5.4.5'])) || auth()->id() == 1) {
//     $pendingTransactions = pettyCashTransactions::with(['creator'])
//         ->where('status', 'pending')
//         ->orderBy('date', 'desc')
//         ->get();
//     // dd($pendingTransactions);
// }
// // dd($locations);
//     return view('admin.finance.petty.index', [
//         'transactions'        => $paginated,
//         'pendingTransactions' => $pendingTransactions, // NEW VARIABLE
//         'locationss'=>$locations,


    //         'search'              => $request->search,
//         'startDate'           => $request->start_date,
//         'endDate'             => $request->end_date,
//         'currentBalance'      => $runningBalance,
//         'openingBalance'      => $openingBalance,
//     ]);
// }
// public function index(Request $request)
// {
//     abort_unless(
//         Gate::allows('permission', ['105.5.4', '105.5.4.1', '105.5.4.2', '105.5.4.3', '105.5.4.4']),
//         403,
//         'You do not have permission to perform this action.'
//     );

    //     // Get logged-in employee
//     $employee = \App\Models\xin_employees::where('user_id', auth()->id())->first();

    //     $query = pettyCashTransactions::with(['creator']);

    //     // ===============================
//     // MAIN FLOW (Exclude Pending)
//     // ===============================
//     $query->where(function ($q) {
//         $q->whereNull('status')
//           ->orWhereNotIn('status', ['pending', 'rejected']);
//     });

    //     // ===============================
//     // Location Filter
//     // ===============================
//     $locations = DB::table('xin_office_location')
//         ->where('location_id', $request->input('location'))
//         ->first();

    //     if ($request->filled('location')) {
//         $query->where('location_id', $request->location);
//     } else {
//         if (auth()->id() != 1) {
//             $query->where('created_by', auth()->id());
//         }
//     }

    //     // ===============================
//     // Employee Filter (Added this block)
//     // ===============================
//     if ($request->filled('user_id')) {
//         $query->where('created_by', $request->input('user_id')); // Filter by employee ID
//     }

    //     // ===============================
//     // Search Filter
//     // ===============================
//     if ($request->search) {
//         $query->where(function ($q) use ($request) {
//             $q->where('description', 'like', '%' . $request->search . '%')
//               ->orWhere('category', 'like', '%' . $request->search . '%');
//         });
//     }

    //     // ===============================
//     // Date Filters
//     // ===============================
//     if ($request->start_date) {
//         $query->where('date', '>=', $request->start_date);
//     }

    //     if ($request->end_date) {
//         $query->where('date', '<=', $request->end_date);
//     }

    //     // ===============================
//     // Fetch Records
//     // ===============================
//     $records = $query->orderBy('date', 'asc')
//                      ->orderBy('id', 'asc')
//                      ->get();

    //     // ===============================
//     // Opening Balance
//     // ===============================
//     $openingBalance = 0;

    //     if ($request->start_date) {
//         $openingQuery = pettyCashTransactions::where('date', '<', $request->start_date)
//                 ->where(function ($q) {
//                         $q->whereNull('status')
//                         ->orWhereNotIn('status', ['pending', 'rejected']);
//                     });

    //         if ($request->filled('location')) {
//             $openingQuery->where('location_id', $request->location);
//         } elseif (auth()->id() != 1) {
//             $openingQuery->where('created_by', auth()->id());
//         }

    //         $openingBalance = $openingQuery->get()
//             ->sum(fn($r) => $r->transaction_type === 'cr' ? $r->amount : -$r->amount);
//     }

    //     // ===============================
//     // Running Balance
//     // ===============================
//     $runningBalance = $openingBalance;
//     $transactions = [];

    //     foreach ($records as $record) {
//         $amount = $record->transaction_type === 'cr'
//             ? $record->amount
//             : -$record->amount;

    //         $runningBalance += $amount;

    //         $transactions[] = [
//             'id' => $record->id,
//             'date' => $record->date->format('Y-m-d'),
//             'type' => $record->transaction_type,
//             'category' => $record->category,
//             'site' => $record->site,
//             'ac_type' => $record->ac_type,
//             'mode' => $record->mode,
//             'description' => $record->description,
//             'remark' => $record->remark,
//             'amount' => $amount,
//             'balance' => $runningBalance,
//             'created_by_name' => optional($record->creator)->first_name ?? '-',
//             'created_at' => $record->created_at->timestamp,
//         ];
//     }

    //     $transactions = collect($transactions)->reverse()->values();

    //     // ===============================
//     // Pagination
//     // ===============================
//     $perPage = $request->get('per_page', 25);
//     $perPageOptions = ['ALL', 25, 50, 100];

    //     if (!in_array($perPage, $perPageOptions)) {
//         $perPage = 25;
//     }

    //     $page = LengthAwarePaginator::resolveCurrentPage();

    //     if ($perPage === 'ALL') {
//         $paginated = new LengthAwarePaginator(
//             $transactions,
//             $transactions->count(),
//             $transactions->count(),
//             1,
//             [
//                 'path' => request()->url(),
//                 'query' => request()->query()
//             ]
//         );
//     } else {
//         $paginated = new LengthAwarePaginator(
//             $transactions->slice(($page - 1) * $perPage, $perPage)->values(),
//             $transactions->count(),
//             $perPage,
//             $page,
//             [
//                 'path' => request()->url(),
//                 'query' => request()->query()
//             ]
//         );
//     }

    //     // ===============================
//     // Pending Transactions
//     // ===============================
//     $pendingTransactions = collect();
//     if ((Gate::allows('permission', ['105.5.4.5'])) || auth()->id() == 1) {
//         $pendingTransactions = pettyCashTransactions::with(['creator'])
//             ->where('status', 'pending')
//             ->orderBy('date', 'desc')
//             ->get();
//     }
// $userss=DB::table('xin_employees')->where('user_id',$request->user_id)->first();
//     // ===============================
//     // Return View with the Data
//     // ===============================
//     return view('admin.finance.petty.index', [
//         'transactions'        => $paginated,
//         'pendingTransactions' => $pendingTransactions,
//         'locationss' => $locations,
//         'search'              => $request->search,
//         'startDate'           => $request->start_date,
//         'endDate'             => $request->end_date,
//         'currentBalance'      => $runningBalance,
//         'openingBalance'      => $openingBalance,
//         'user_id'             => $request->user_id,
//         'userss'              => $userss    // Pass the employee filter value
//     ]);
// }
    public function index(Request $request)
    {
        abort_unless(
            Gate::allows('permission', ['105.5.4', '105.5.4.1', '105.5.4.2', '105.5.4.3', '105.5.4.4']),
            403,
            'You do not have permission to perform this action.'
        );

        // Get logged-in employee
        $employee = \App\Models\xin_employees::where('user_id', auth()->id())->first();

        // Initialize the query with creator information (for filtering)
        $query = pettyCashTransactions::with(['creator']);

        // ===============================
        // MAIN FLOW (Exclude Pending)
        // ===============================
        $query->where(function ($q) {
            $q->whereNull('status')
                ->orWhereNotIn('status', ['pending', 'rejected']);
        });

        // ===============================
        // Location Filter
        // ===============================
        $locations = DB::table('xin_office_location')
            ->where('location_id', $request->input('location'))
            ->first();

        if ($request->filled('location')) {
            $query->where('location_id', $request->location);
        } else {
            // Super admins see all records; non-admins see only their own
            if ($request->filled('user_id')) {
                $query->where('created_by', $request->input('user_id'));
            } else {

                if (auth()->id() != 1) {
                    $query->where('created_by', auth()->id());  // Only show their own data
                }
            }
        }

        // ===============================
        // Employee Filter (Added this block)
        // ===============================
        if ($request->filled('user_id')) {
            $query->where('created_by', $request->input('user_id')); // Filter by selected user
        }

        // ===============================
        // Search Filter
        // ===============================
        if ($request->search) {
            $query->where(function ($q) use ($request) {
                $q->where('description', 'like', '%' . $request->search . '%')
                    ->orWhere('category', 'like', '%' . $request->search . '%');
            });
        }

        // ===============================
        // Date Filters
        // ===============================
        if ($request->start_date) {
            $query->where('date', '>=', $request->start_date);
        }

        if ($request->end_date) {
            $query->where('date', '<=', $request->end_date);
        }

        // ===============================
        // Fetch Records
        // ===============================
        $records = $query->orderBy('date', 'asc')
            ->orderBy('id', 'asc')
            ->get();

        // ===============================
        // Opening Balance
        // ===============================
        $openingBalance = 0;

        if ($request->start_date) {
            $openingQuery = pettyCashTransactions::where('date', '<', $request->start_date)
                ->where(function ($q) {
                    $q->whereNull('status')
                        ->orWhereNotIn('status', ['pending', 'rejected']);
                });

            if ($request->filled('location')) {
                $openingQuery->where('location_id', $request->location);
            } elseif (auth()->id() != 1) {
                $openingQuery->where('created_by', auth()->id());
            }

            $openingBalance = $openingQuery->get()
                ->sum(fn($r) => $r->transaction_type === 'cr' ? $r->amount : -$r->amount);
        }

        // ===============================
        // Running Balance
        // ===============================
        $runningBalance = $openingBalance;
        $transactions = [];

        foreach ($records as $record) {
            $amount = $record->transaction_type === 'cr'
                ? $record->amount
                : -$record->amount;

            $runningBalance += $amount;

            $transactions[] = [
                'id' => $record->id,
                'date' => $record->date->format('Y-m-d'),
                'type' => $record->transaction_type,
                'category' => $record->category,
                'site' => $record->site,
                'ac_type' => $record->ac_type,
                'mode' => $record->mode,
                'description' => $record->description,
                'remark' => $record->remark,
                'amount' => $amount,
                'balance' => $runningBalance,
                'created_by_name' => optional($record->creator)->first_name ?? '-',
                'created_at' => $record->created_at->timestamp,
            ];
        }

        $transactions = collect($transactions)->reverse()->values();

        // ===============================
        // Pagination
        // ===============================
        $perPage = $request->get('per_page', 25);
        $perPageOptions = ['ALL', 25, 50, 100];

        if (!in_array($perPage, $perPageOptions)) {
            $perPage = 25;
        }

        $page = LengthAwarePaginator::resolveCurrentPage();

        if ($perPage === 'ALL') {
            $paginated = new LengthAwarePaginator(
                $transactions,
                $transactions->count(),
                $transactions->count(),
                1,
                [
                    'path' => request()->url(),
                    'query' => request()->query()
                ]
            );
        } else {
            $paginated = new LengthAwarePaginator(
                $transactions->slice(($page - 1) * $perPage, $perPage)->values(),
                $transactions->count(),
                $perPage,
                $page,
                [
                    'path' => request()->url(),
                    'query' => request()->query()
                ]
            );
        }

        // ===============================
        // Pending Transactions
        // ===============================
        $pendingTransactions = collect();
        if ((Gate::allows('permission', ['105.5.4.5'])) || auth()->id() == 1) {
            $pendingTransactions = pettyCashTransactions::with(['creator'])
                ->where('status', 'pending')
                ->orderBy('date', 'desc')
                ->get();

        }
        $editpendingTransactions = DB::table('petty_cash_transactions_edit')->get();
        $userss = DB::table('xin_employees')->where('user_id', $request->user_id)->first();

        // ===============================
        // Return View with the Data
        // ===============================
        return view('admin.finance.petty.index', [
            'transactions' => $paginated,
            'pendingTransactions' => $pendingTransactions,
            'locationss' => $locations,
            'search' => $request->search,
            'startDate' => $request->start_date,
            'endDate' => $request->end_date,
            'currentBalance' => $runningBalance,
            'openingBalance' => $openingBalance,
            'user_id' => $request->user_id,
            'userss' => $userss,   // Pass the employee filter value
            'editpendingTransactions' => $editpendingTransactions
        ]);
    }
    // public function approve($id)
// {
//     $p= DB::table('petty_cash_transactions')->where('id',$id)->first();

    //     pettyCashTransactions::where('id', $id)
//         ->update(['status' => 'approved']);

    //     return back()->with('success', 'Transaction approved successfully.');
// }
    public function approve($id)
    {
        // Retrieve the original transaction
        $p = DB::table('petty_cash_transactions')->where('id', $id)->first();

        // Check if the 'edited' status is 'yes'
        if ($p && $p->edited === 'yes') {
            // Delete the corresponding entry from the petty_cash_transactions_edit table
            DB::table('petty_cash_transactions_edit')->where('petty_id', $p->id)->delete();

            // Update the 'edited' status to null in the petty_cash_transactions table
            DB::table('petty_cash_transactions')
                ->where('id', $id)
                ->update(['edited' => null]);
        }

        // Update the transaction status to 'approved'
        pettyCashTransactions::where('id', $id)
            ->update(['status' => 'approved']);

        // Return back with a success message
        return back()->with('success', 'Transaction approved successfully.');
    }

    public function reject($id)
    {
        pettyCashTransactions::where('id', $id)
            ->update(['status' => 'rejected']);

        return back()->with('success', 'Transaction rejected successfully.');
    }


    // public function index(Request $request)
// {
//     abort_unless(
//         Gate::allows('permission', ['105.5.4', '105.5.4.1', '105.5.4.2', '105.5.4.3', '105.5.4.4']),
//         403,
//         'You do not have permission to perform this action.'
//     );

    //     $query = pettyCashTransactions::with(['creator']);

    //     // ===============================
//     // Status Filter: exclude only 'pending', include NULL
//     // ===============================
//     $query->where(function ($q) {
//         $q->whereNull('status')
//           ->orWhere('status', '!=', 'pending');
//     });

    //     // ===============================
//     // Employee / Admin Filtering
//     // ===============================
//     if (Gate::allows('permission', ['105.5.4.4'])) {
//         // Restricted employee
//         $employee = \App\Models\xin_employees::where('user_id', auth()->id())->first();
//         $employeeLocationId = $employee->location_id ?? null;

    //         $query->where(function ($q) use ($employeeLocationId) {
//             $q->where('created_by', auth()->id())
//               ->orWhere('location_id', $employeeLocationId);
//         });
//     }
//     // Admins (no '105.5.4.4' permission) see all records

    //     // ===============================
//     // Search Filter
//     // ===============================
//     if ($request->search) {
//         $query->where(function ($q) use ($request) {
//             $q->where('description', 'like', '%' . $request->search . '%')
//               ->orWhere('category', 'like', '%' . $request->search . '%');
//         });
//     }

    //     // ===============================
//     // Date Filters
//     // ===============================
//     if ($request->start_date) {
//         $query->where('date', '>=', $request->start_date);
//     }

    //     if ($request->end_date) {
//         $query->where('date', '<=', $request->end_date);
//     }

    //     // ===============================
//     // Fetch Records (ASC for balance calculation)
//     // ===============================
//     $records = $query->orderBy('date', 'asc')
//                      ->orderBy('id', 'asc')
//                      ->get();

    //     // ===============================
//     // Step 1: Opening Balance
//     // ===============================
//     $openingBalance = 0;
//     if ($request->start_date) {
//         $openingBalance = pettyCashTransactions::where('date', '<', $request->start_date)
//             ->get()
//             ->sum(fn($r) => $r->transaction_type === 'cr' ? $r->amount : -$r->amount);
//     }

    //     // ===============================
//     // Step 2: Running Balance
//     // ===============================
//     $runningBalance = $openingBalance;
//     $transactions = [];

    //     foreach ($records as $record) {
//         $amount = $record->transaction_type === 'cr' ? $record->amount : -$record->amount;
//         $runningBalance += $amount;

    //         $transactions[] = [
//             'id' => $record->id,
//             'date' => $record->date->format('Y-m-d'),
//             'type' => $record->transaction_type,
//             'category' => $record->category,
//             'site' => $record->site,
//             'ac_type' => $record->ac_type,
//             'mode' => $record->mode,
//             'description' => $record->description,
//             'remark' => $record->remark,
//             'amount' => $amount,
//             'balance' => $runningBalance,
//             'created_by_name' => optional($record->creator)->first_name ?? '-',
//             'created_at' => $record->created_at->timestamp,
//         ];
//     }

    //     // ===============================
//     // Step 3: Reverse (Latest First)
//     // ===============================
//     $transactions = collect($transactions)->reverse()->values();

    //     // ===============================
//     // Step 4: Pagination
//     // ===============================
//     $perPage = $request->get('per_page', 25);
//     $perPageOptions = ['ALL', 25, 50, 100];
//     if (!in_array($perPage, $perPageOptions)) $perPage = 25;

    //     $page = LengthAwarePaginator::resolveCurrentPage();

    //     if ($perPage === 'ALL') {
//         $paginated = new LengthAwarePaginator(
//             $transactions,
//             $transactions->count(),
//             $transactions->count(),
//             1,
//             ['path' => request()->url(), 'query' => request()->query()]
//         );
//     } else {
//         $paginated = new LengthAwarePaginator(
//             $transactions->slice(($page - 1) * $perPage, $perPage)->values(),
//             $transactions->count(),
//             $perPage,
//             $page,
//             ['path' => request()->url(), 'query' => request()->query()]
//         );
//     }

    //     // ===============================
//     // Return View
//     // ===============================
//     return view('admin.finance.petty.index', [
//         'transactions' => $paginated,
//         'search' => $request->search,
//         'startDate' => $request->start_date,
//         'endDate' => $request->end_date,
//         'currentBalance' => $runningBalance,
//         'openingBalance' => $openingBalance,
//     ]);
// }

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create()
    {
        abort_unless(
            Gate::allows('permission', '105.5.4.1'),
            403,
            'You do not have permission to perform this action.'
        );
        $pay_mode = DB::table('xin_payment_method')->latest()->pluck('method_name');
        $site = DB::table('petty_cash_sites')->latest()->pluck('id', 'name');
        $category = DB::table('petty_cash_categories')->latest()->pluck('id', 'name');
        $account = DB::table('petty_cash_accounts')->latest()->pluck('id', 'name');
        return view('admin.finance.petty.create', compact('site', 'category', 'account', 'pay_mode'));
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function store(Request $request)
    {
        abort_unless(
            Gate::allows('permission', '105.5.4.1'),
            403,
            'You do not have permission to perform this action.'
        );
        $validate_data = $request->validate([
            'transaction_type' => 'required|in:cr,dr',
            'date' => 'required|date',
            'category' => 'nullable|string|max:100',
            'site' => 'nullable|string|max:100',
            'ac_type' => 'nullable|string|max:100',
            'mode' => 'nullable|string|max:100',
            'amount' => 'required|numeric|min:0',
            'description' => 'nullable|string|max:255',
            'related_bill' => 'nullable|file|mimes:jpeg,png,jpg,gif,pdf',
            'remark' => 'nullable|string|max:255',
        ]);

        if ($request->hasFile('related_bill')) {
            $file = $request->file('related_bill');
            $filename = time() . '_' . $file->getClientOriginalName();
            $filePath = $file->storeAs('petty_cash_bills', $filename, 'public');
            $validate_data['related_bill'] = $filePath;
        }

        $validate_data['created_by'] = auth()->id();
        $validate_data['status'] = 'approved';
        if (!empty($validate_data['site'])) {

            $site = DB::table('petty_cash_sites')
                ->where('id', $validate_data['site'])
                ->first();

            if ($site) {
                $validate_data['site'] = $site->name;
                $validate_data['location_id'] = $site->location_id;
            }

        }
        if (!empty($validate_data['transaction_type']) && auth()->id() !== 1) {

            if ($validate_data['transaction_type'] === 'cr') {
                $validate_data['status'] = 'pending';
            }
        }


        pettyCashTransactions::create($validate_data);

        return redirect()->route('finance.petty-cash.index')->with('success', 'Transaction recorded successfully.');
    }

    /**
     * Display the specified resource.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function show($id)
    {
        $transaction = pettyCashTransactions::findOrFail($id);
        $created_by = DB::table('users')->select('first_name')->where('id', $transaction->created_by)->first();
        $updated_by = DB::table('users')->select('first_name')->where('id', $transaction->updated_by)->first();

        return view('admin.finance.petty.show', compact('transaction', 'created_by', 'updated_by'));
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function edit($id)
    {
        abort_unless(
            Gate::allows('permission', '105.5.4.2'),
            403,
            'You do not have permission to perform this action.'
        );
        $pay_mode = DB::table('xin_payment_method')->latest()->pluck('method_name');
        $site = DB::table('petty_cash_sites')->latest()->pluck('id', 'name');
        $category = DB::table('petty_cash_categories')->latest()->pluck('id', 'name');
        $account = DB::table('petty_cash_accounts')->latest()->pluck('id', 'name');
        $transaction = pettyCashTransactions::findOrFail($id);
        return view('admin.finance.petty.edit', compact('transaction', 'site', 'category', 'account', 'pay_mode'));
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
        abort_unless(
            Gate::allows('permission', '105.5.4.2'),
            403,
            'You do not have permission to perform this action.'
        );
        $transaction = pettyCashTransactions::findOrFail($id);
        DB::table('petty_cash_transactions_edit')->insert([
            'petty_id' => $transaction->id,
            'transaction_type' => $transaction->transaction_type,
            'date' => $transaction->date,
            'category' => $transaction->category,
            'amount' => $transaction->amount,
            'description' => $transaction->description,
            'site' => $transaction->site,
            'location_id' => $transaction->location_id,
            'mode' => $transaction->mode,
            'ac_type' => $transaction->ac_type,
            'created_by' => $transaction->created_by,
            'related_bill' => $transaction->related_bill,
            'remark' => $transaction->remark,
            'created_at' => $transaction->created_at, // Include the created_at field if necessary
            'updated_at' => $transaction->updated_at,  // Include the updated_at field if necessary
        ]);
        // Validation
        $validate_data = $request->validate([
            'transaction_type' => 'required|in:cr,dr',
            'date' => 'required|date',
            'category' => 'nullable|string|max:100',
            'site' => 'nullable|string|max:100',
            'ac_type' => 'nullable|string|max:100',
            'mode' => 'nullable|string|max:100',
            'amount' => 'required|numeric|min:0',
            'description' => 'nullable|string|max:255',
            'related_bill' => 'nullable|file|mimes:jpeg,png,jpg,gif,pdf',
            'remark' => 'nullable|string|max:255',
            // 'status' => 'pending'
        ]);

        if ($request->hasFile('related_bill')) {
            $file = $request->file('related_bill');
            $filename = time() . '_' . $file->getClientOriginalName();
            $filePath = $file->storeAs('petty_cash_bills', $filename, 'public');
            $validate_data['related_bill'] = $filePath;
            $validate_data['updated_by'] = auth()->id();
        }
        $validate_data['status'] = 'pending';
        $validate_data['edited'] = 'yes';

        $transaction->update($validate_data);

        return redirect()
            ->route('finance.petty-cash.index')
            ->with('success', 'Transaction updated successfully.');
    }


    /**
     * Remove the specified resource from storage.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function destroy($id)
    {
        abort_unless(
            Gate::allows('permission', '105.5.4.3'),
            403,
            'You do not have permission to perform this action.'
        );
        $transaction = pettyCashTransactions::findOrFail($id);
        $transaction->delete();
        return redirect()->route('finance.petty-cash.index')->with('success', 'Transaction deleted successfully.');
    }

    public function currentMonthOpeningBalance()
    {
        abort_unless(
            Gate::allows('permission', '105.5.4', '105.5.4.1', '105.5.4.2', '105.5.4.3', '105.5.4.4'),
            403,
            'You do not have permission to perform this action.'
        );

        $query = pettyCashTransactions::query();

        // Only Self logic
        if (
            Gate::allows('permission', '105.5.4.4')
        ) {
            $query->where('created_by', auth()->id());
        }

        // First day of current month
        $startOfMonth = now()->startOfMonth();

        $openingBalance = $query
            ->where('date', '<', $startOfMonth)
            ->get()
            ->sum(function ($r) {
                return $r->transaction_type === 'cr'
                    ? $r->amount
                    : -$r->amount;
            });

        return response()->json([
            'openingBalance' => number_format($openingBalance, 2),
            'month' => $startOfMonth->format('F Y')
        ]);
    }
}
