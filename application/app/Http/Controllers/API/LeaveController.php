<?php

namespace App\Http\Controllers\API;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\XinLeaveApplication;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Carbon\Carbon;

class LeaveController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */

    public function index(Request $request)
    {
        $query = XinLeaveApplication::query();

        // 🔹 Filter: leave type
        if ($request->filled('type_id')) {
            $query->where('leave_type_id', $request->type_id);
        }

        // 🔹 Filter: year
        if ($request->filled('year')) {
            $query->whereYear(
                DB::raw("STR_TO_DATE(from_date, '%d-%m-%Y')"),
                $request->year
            );
        }

        // 🔹 Filter: month
        if ($request->filled('month')) {
            $query->whereMonth(
                DB::raw("STR_TO_DATE(from_date, '%d-%m-%Y')"),
                $request->month
            );
        }

        $leaves = $query
            ->with(['leaveType', 'employee', 'manager'])
            ->orderBy('leave_id', 'desc')
            ->get();


        $data = $leaves->map(function ($leave) {

            return [
                'leaveId'      => (string) $leave->leave_id,
                'title'        => $leave->reason,
                'leaveType'    => optional($leave->leaveType)->type_name,
                'startDate'    => Carbon::createFromFormat('d-m-Y', $leave->from_date)->toDateString(),
                'endDate'      => Carbon::createFromFormat('d-m-Y', $leave->to_date)->toDateString(),
                'isHalfDay'    => (bool) $leave->is_half_day,
                'status'       => $this->mapStatus($leave->status),
                'managerName'  => optional($leave->manager)->first_name ?? null,
                'appliedOn'    => Carbon::parse($leave->created_at)->toDateString(),
            ];
        });

        return response()->json([
            'success' => true,
            'data'    => $data
        ]);
    }
    private function mapStatus($status)
    {
        return match ((int) $status) {
            1 => 'AWAITING',
            2 => 'APPROVED',
            3 => 'DECLINED',
            default => 'UNKNOWN',
        };
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function store(Request $request)
    {
        $request->validate([
            'leaveTypeId' => 'required|integer|exists:xin_leave_type,leave_type_id',
            'reason'      => 'required|string|max:255',
            'isHalfDay'   => 'required|boolean',
            'startDate'   => 'required|date_format:Y-m-d',
            'endDate'     => 'required|date_format:Y-m-d|after_or_equal:startDate',
            'remarks'     => 'nullable|string|max:255',
            'attachment'  => 'nullable|file|mimes:jpg,jpeg,png,pdf|max:2048',
        ]);

        $user = auth('api')->user();

        // Handle attachment upload
        $attachmentName = null;
        if ($request->hasFile('attachment')) {
            $file = $request->file('attachment');
            $attachmentName = 'leave_' . time() . '_' . uniqid() . '.' . $file->getClientOriginalExtension();
            $destination = base_path('/../hrms/uploads/leave');

            if (!file_exists($destination)) {
                mkdir($destination, 0755, true);
            }

            $file->move($destination, $attachmentName);
        }

        $employee = DB::table('xin_employees')->where('user_id', $user->id)->first();

        $leave = XinLeaveApplication::create([
            'company_id'      => $employee->company_id ?? 0,
            'employee_id'     => $user->id,
            'department_id'   => $employee->department_id ?? 0,
            'leave_type_id'   => $request->leaveTypeId,
            'from_date'       => Carbon::parse($request->startDate)->format('d-m-Y'),
            'to_date'         => Carbon::parse($request->endDate)->format('d-m-Y'),
            'applied_on'      => Carbon::now()->format('d-m-Y H:i:s'),
            'reason'          => $request->reason,
            'remarks'         => $request->remarks,
            'status'          => 1, // 1 = AWAITING
            'is_half_day'     => $request->isHalfDay ? 1 : 0,
            'is_notify'       => 1,
            'leave_attachment' => $attachmentName,
        ]);

        return response()->json([
            'success' => true,
            'message' => 'Leave applied successfully',
            'data' => [
                'leaveId' => (string) $leave->leave_id,
                'status'  => 'AWAITING'
            ]
        ], 201);
    }

    /**
     * Display the specified resource.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function show($id)
    {
        $leave = XinLeaveApplication::with(['leaveType', 'manager'])
            ->where('leave_id', $id)
            ->first();

        if (!$leave) {
            return response()->json([
                'success' => false,
                'message' => 'Leave record not found'
            ], 404);
        }

        $attachmentUrl = null;
        if (!empty($leave->leave_attachment)) {
            $attachmentUrl = asset('hrms/uploads/leave/' . $leave->leave_attachment);
        }

        return response()->json([
            'success' => true,
            'data' => [
                'leaveId'       => (string) $leave->leave_id,
                'leaveType'     => optional($leave->leaveType)->type_name,
                'reason'        => $leave->reason,
                'startDate'     => Carbon::createFromFormat('d-m-Y', $leave->from_date)->toDateString(),
                'endDate'       => Carbon::createFromFormat('d-m-Y', $leave->to_date)->toDateString(),
                'isHalfDay'     => (bool) $leave->is_half_day,
                'remarks'       => $leave->remarks,
                'attachmentUrl' => $attachmentUrl,
                'status'        => $this->mapStatus($leave->status),
                'managerName'   => optional($leave->manager)->first_name ?? null,
            ]
        ], 200);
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
        $user = auth('api')->user();

        $leave = XinLeaveApplication::where('leave_id', $id)
            // ->where('employee_id', $user->id) // user can delete only own leave
            ->first();

        if (!$leave) {
            return response()->json([
                'success' => false,
                'message' => 'Leave record not found'
            ], 404);
        }

        // Status check: only AWAITING (1) can be deleted
        if ((int) $leave->status !== 1) {
            return response()->json([
                'success' => false,
                'message' => 'Only awaiting leave can be deleted'
            ], 403);
        }

        // Delete attachment if exists
        if (!empty($leave->leave_attachment)) {
            $filePath = base_path('/../hrms/uploads/leave/' . $leave->leave_attachment);

            if (is_file($filePath)) {
                @unlink($filePath);
            }
        }

        $leave->delete();

        return response()->json([
            'success' => true,
            'message' => 'Leave deleted successfully'
        ], 200);
    }

    public function leaveTypes()
    {
        $leave_types = DB::table('xin_leave_type')->where('status', 1)->get();
        return response()->json(
            [
                'success' => true,
                'data' => $leave_types
            ]
        );
    }
}
