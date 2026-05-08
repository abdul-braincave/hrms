<?php

namespace App\Http\Controllers\API;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Http\JsonResponse;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Validator;
use Carbon\Carbon;

class PayslipController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index(Request $request): JsonResponse
    {
        // 🔹 Validate year (nullable)
        $validator = Validator::make($request->all(), [
            'year' => 'nullable|integer|min:2000|max:' . date('Y'),
        ]);

        if ($validator->fails()) {
            return response()->json([
                'success' => false,
                'errors'  => $validator->errors()
            ], 422);
        }

        $user = auth('api')->user();

        // 🔹 If year not provided, take current year
        $year = $request->year ?? now()->year;

        // 🔹 Fetch only generated payslips for this employee & year
        // salary_month format in DB: "12-2025" or "11-2025"
        $payslips = DB::table('xin_salary_payslips')
            ->where('employee_id', $user->id)
            ->whereRaw("RIGHT(salary_month, 4) = ?", [$year])
            ->orderByRaw("STR_TO_DATE(CONCAT('01-', salary_month), '%d-%m-%Y') DESC")
            ->get();
        $result = [];

        foreach ($payslips as $slip) {

            // salary_month = "12-2025"
            [$monthNum, $yearNum] = explode('-', $slip->salary_month);

            $startDate = Carbon::createFromDate($yearNum, $monthNum, 1)->startOfMonth();
            $endDate   = Carbon::createFromDate($yearNum, $monthNum, 1)->endOfMonth();

            $result[] = [
                'payslipId' => $slip->payslip_id, // or use $slip->payslip_id if you prefer
                'month'     => $startDate->format('F'), // January, February...
                'year'      => (int) $yearNum,
                'startDate' => $startDate->toDateString(),
                'endDate'  => $endDate->toDateString(),
                'netPay'   => (float) $slip->net_salary,
            ];
        }

        return response()->json([
            'success' => true,
            'data'    => $result
        ]);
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

    public function show($payslipId): JsonResponse
    {
        $user = auth('api')->user();

        // 🔹 Fetch main payslip (by payslip_key)
        $payslip = DB::table('xin_salary_payslips')
            ->where('payslip_id', $payslipId)
            ->where('employee_id', $user->id)
            ->first();

        if (!$payslip) {
            return response()->json([
                'success' => false,
                'error'   => 'Payslip not found.'
            ], 404);
        }

        // salary_month format: "12-2025"
        [$monthNum, $yearNum] = explode('-', $payslip->salary_month);

        $startDate = Carbon::createFromDate($yearNum, $monthNum, 1)->startOfMonth();
        $endDate   = Carbon::createFromDate($yearNum, $monthNum, 1)->endOfMonth();

        // ==========================
        // 🔹 EARNINGS
        // ==========================

        $earnings = [];

        // 1. Basic Salary
        $basicAmount = (float) $payslip->basic_salary;
        if ($basicAmount > 0) {
            $earnings[] = [
                'name'   => 'Basic',
                'amount' => $basicAmount
            ];
        }

        $totalEarnings = $basicAmount;

        // 2. Allowances
        $allowances = DB::table('xin_salary_payslip_allowances')
            ->where('payslip_id', $payslip->payslip_id)
            ->get();

        foreach ($allowances as $a) {
            $amount = (float) $a->allowance_amount;

            $earnings[] = [
                'name'   => $a->allowance_title,
                'amount' => $amount
            ];

            $totalEarnings += $amount;
        }

        // 3. Commissions
        $commissions = DB::table('xin_salary_payslip_commissions')
            ->where('payslip_id', $payslip->payslip_id)
            ->get();

        foreach ($commissions as $c) {
            $amount = (float) $c->commission_amount;

            $earnings[] = [
                'name'   => 'Commission',
                'amount' => $amount
            ];

            $totalEarnings += $amount;
        }

        // 4. Overtime
        $overtime = DB::table('xin_salary_payslip_overtime')
            ->where('payslip_id', $payslip->payslip_id)
            ->first();

        if ($overtime && $overtime->total_overtime > 0) {
            $amount = (float) $overtime->total_overtime;

            $earnings[] = [
                'name'   => 'Overtime',
                'amount' => $amount
            ];

            $totalEarnings += $amount;
        }

        // 5. Share Options
        $shares = DB::table('xin_salary_payslip_share_options')
            ->where('payslip_id', $payslip->payslip_id)
            ->get();

        foreach ($shares as $s) {
            $amount = (float) $s->amount;

            $earnings[] = [
                'name'   => 'Share Options',
                'amount' => $amount
            ];

            $totalEarnings += $amount;
        }

        // 6. Other Payments
        $otherPayments = DB::table('xin_salary_payslip_other_payments')
            ->where('payslip_id', $payslip->payslip_id)
            ->get();

        foreach ($otherPayments as $op) {
            $amount = (float) $op->payments_amount;

            $earnings[] = [
                'name'   => $op->payments_title,
                'amount' => $amount
            ];

            $totalEarnings += $amount;
        }

        // ==========================
        // 🔹 DEDUCTIONS
        // ==========================

        $deductions = [];
        $totalDeductions = 0;

        // 1. Statutory Deductions
        $statutory = DB::table('xin_salary_payslip_statutory_deductions')
            ->where('payslip_id', $payslip->payslip_id)
            ->get();

        foreach ($statutory as $sd) {
            $amount = (float) $sd->deduction_amount;

            $deductions[] = [
                'name'   => $sd->deduction_title,
                'amount' => $amount
            ];

            $totalDeductions += $amount;
        }

        // 2. Loan Deductions
        $loans = DB::table('xin_salary_payslip_loan')
            ->where('payslip_id', $payslip->payslip_id)
            ->get();

        foreach ($loans as $l) {
            $amount = (float) $l->loan_amount;

            $deductions[] = [
                'name'   => $l->loan_title,
                'amount' => $amount
            ];

            $totalDeductions += $amount;
        }

        // 3. Leave Deductions (Unpaid Leave)
        $leaveDeductions = DB::table('xin_salary_payslip_leave_deductions')
            ->where('payslip_id', $payslip->payslip_id)
            ->get();

        if ($leaveDeductions->count() > 0) {
            // Use total_leave_amount once (same for all rows)
            $leaveAmount = (float) $leaveDeductions->first()->total_leave_amount;

            if ($leaveAmount > 0) {
                $deductions[] = [
                    'name'   => 'Unpaid Leave',
                    'amount' => $leaveAmount
                ];

                $totalDeductions += $leaveAmount;
            }
        }

        // ==========================
        // 🔹 FINAL RESPONSE
        // ==========================

        return response()->json([
            'success' => true,
            'data' => [
                'payslipId' => $payslip->payslip_id,
                'payslipKey' => $payslip->payslip_key,
                'month'     => $startDate->format('F'),
                'year'      => (int) $yearNum,
                'startDate' => $startDate->toDateString(),
                'endDate'  => $endDate->toDateString(),
                'netPay'   => (float) $payslip->net_salary,

                'earnings'       => $earnings,
                'totalEarnings' => round($totalEarnings, 2),

                'deductions'        => $deductions,
                'totalDeductions'  => round($totalDeductions, 2),
            ]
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
}
