<?php

namespace App\Http\Controllers\API;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\User;
use App\HrModels\XinAttendanceTime;
use Carbon\Carbon;
use Illuminate\Http\JsonResponse;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Validator;

class AttendanceController extends Controller
{
    public function isClockedIn()
    {
        $user = auth('api')->user();

        $attendance = User::find($user->id)->attendanceTime()
            ->select('attendance_date', 'clock_in')
            ->whereDate('attendance_date', '=', Carbon::today()->toDateString())
            ->where('clock_out', '=', '')
            ->first();


        if (!$attendance) {
            return response()->json([
                'message' => 'No active attendance record found for today.',
                'data' => null
            ], 404);
        }

        return response()->json([
            'message' => 'Today’s attendance record fetched successfully.',
            'data' => $attendance
        ], 200);

        // return response()->json($attendance);
    }

    public function setClockIn(Request $request)
    {
        $clockin = request(['longitude', 'latitude', 'ip_address', 'image']);

        if (!isset($clockin['longitude']) || !isset($clockin['latitude'])) {
            return response()->json([
                'error' => 'Location coords is required'
            ], 401);
        }

        $imagePath = null;
        $imageInput = $request->input('image');


        if ($request->hasFile('image') && $request->file('image')->isValid()) {
            $file = $request->file('image');
            // store on the public disk in clockins folder, returns path like "clockins/filename.jpg"
            $imagePath = $file->store('clockins', 'public');
        }
        // Case 2: base64 string (data URI or plain base64)
        elseif (is_string($imageInput) && preg_match('/^data:image\/(\w+);base64,/', $imageInput, $matches)) {
            $ext = $matches[1]; // jpg, png, etc
            $base64 = preg_replace('#^data:image/\w+;base64,#i', '', $imageInput);
            $data = base64_decode($base64);
            if ($data === false) {
                return response()->json(['error' => 'Invalid base64 image'], 422);
            }
            $filename = 'clockin_' . time() . '_' . uniqid() . '.' . $ext;
            $relativePath = 'clockins/' . $filename;
            Storage::disk('public')->put($relativePath, $data);
            $imagePath = $relativePath;
        }
        // optional: case 3: plain base64 without data URI
        elseif (is_string($imageInput) && base64_decode($imageInput, true) !== false) {
            $data = base64_decode($imageInput);
            // default to png if you don't know the extension
            $filename = 'clockin_' . time() . '_' . uniqid() . '.png';
            $relativePath = 'clockins/' . $filename;
            Storage::disk('public')->put($relativePath, $data);
            $imagePath = $relativePath;
        }


        $user = auth('api')->user();

        $attendance = XinAttendanceTime::create([
            'employee_id' => $user->id,
            'attendance_date' => Carbon::today()->toDateString(),
            'clock_in' => Carbon::now()->format('Y-m-d H:i:s'),
            'clock_in_ip_address' => $clockin['ip_address'],
            'clock_in_latitude' => $clockin['latitude'],
            'clock_in_longitude' => $clockin['longitude'],
            'clock_in_out' => 1,
            'attendance_status' => 'Present',
            'clock_in_img' => $imagePath ? $imagePath : null,
            'safety_ids' => $request->input('safety_ids', null),
        ]);

        $save = $attendance->save();

        if ($save) {
            return response()->json([
                'success' => 'Attendance saved successfully',
                'save_id' => $save
            ], 200);
        } else {
            return response()->json([
                'error' => 'Attendance could not be saved'
            ], 401);
        }
    }

    public function setClockOut(Request $request)
    {
        $clockout = request(['longitude', 'latitude', 'ip_address', 'image']);

        if (!isset($clockout['longitude']) || !isset($clockout['latitude'])) {
            return response()->json([
                'error' => 'Location coords is required'
            ], 401);
        }

        $imagePath = null;
        $imageInput = $request->input('image');


        if ($request->hasFile('image') && $request->file('image')->isValid()) {
            $file = $request->file('image');
            // store on the public disk in clockins folder, returns path like "clockins/filename.jpg"
            $imagePath = $file->store('clockins', 'public');
        }
        // Case 2: base64 string (data URI or plain base64)
        elseif (is_string($imageInput) && preg_match('/^data:image\/(\w+);base64,/', $imageInput, $matches)) {
            $ext = $matches[1]; // jpg, png, etc
            $base64 = preg_replace('#^data:image/\w+;base64,#i', '', $imageInput);
            $data = base64_decode($base64);
            if ($data === false) {
                return response()->json(['error' => 'Invalid base64 image'], 422);
            }
            $filename = 'clockin_' . time() . '_' . uniqid() . '.' . $ext;
            $relativePath = 'clockins/' . $filename;
            Storage::disk('public')->put($relativePath, $data);
            $imagePath = $relativePath;
        }
        // optional: case 3: plain base64 without data URI
        elseif (is_string($imageInput) && base64_decode($imageInput, true) !== false) {
            $data = base64_decode($imageInput);
            // default to png if you don't know the extension
            $filename = 'clockin_' . time() . '_' . uniqid() . '.png';
            $relativePath = 'clockins/' . $filename;
            Storage::disk('public')->put($relativePath, $data);
            $imagePath = $relativePath;
        }

        $user = auth('api')->user();

        $attendance = XinAttendanceTime::where('employee_id', '=', $user->id)
            ->whereDate('attendance_date', '=', Carbon::today()->toDateString())
            ->where('clock_in_out', '=', 1)
            ->first();

        if (!$attendance) {
            return response()->json([
                'error' => 'No attendance found'
            ], 401);
        }

        $clock_in_time = Carbon::parse($attendance->clock_in);
        $now = Carbon::now();
        $diff = $now->diff($clock_in_time)->format('%H:%I');

        $attendance->clock_out = Carbon::now()->format('Y-m-d H:i:s');
        $attendance->clock_out_ip_address = $clockout['ip_address'];
        $attendance->clock_in_out = 0;
        $attendance->clock_out_latitude = $clockout['latitude'];
        $attendance->clock_out_longitude = $clockout['longitude'];
        $attendance->total_work = $diff;
        $attendance->clock_out_img = $imagePath ? $imagePath : null;

        if ($attendance->save()) {
            return response()->json([
                'success' => 'Attendance saved successfully'
            ], 200);
        } else {
            return response()->json([
                'error' => 'Attendance could not be saved'
            ], 401);
        }
    }

    public function yearlySummary(Request $request): JsonResponse
    {
        $validator = Validator::make($request->all(), [
            'year' => 'nullable|integer|min:2000|max:' . date('Y'),
        ]);

        if ($validator->fails()) {
            return response()->json([
                'success' => false,
                'errors' => $validator->errors()
            ], 422);
        }

        $user = auth('api')->user();
        $employee = DB::table('xin_employees')->where('user_id', $user->id)->first();
        if (!$employee) {
            return response()->json([
                'success' => false,
                'error' => 'Employee record not found for the user.'
            ], 404);
        }
        $year = $request->year ?? now()->year;

        $result = [];

        for ($month = 1; $month <= 12; $month++) {

            $startDate = Carbon::create($year, $month, 1)->startOfMonth();
            $endDate   = Carbon::create($year, $month, 1)->endOfMonth();
            // 🔹 Total working days (excluding holidays)
            $totalDaysInMonth = $startDate->daysInMonth;

            $holidays = DB::table('xin_holidays')
                ->where('company_id', $employee->company_id)
                ->whereRaw("STR_TO_DATE(start_date, '%d-%m-%Y') <= ?", [$endDate->toDateString()])
                ->whereRaw("STR_TO_DATE(end_date, '%d-%m-%Y') >= ?", [$startDate->toDateString()])
                ->get();

            $holidayDates = [];
            foreach ($holidays as $holiday) {
                $begin = Carbon::parse($holiday->start_date);
                $end   = Carbon::parse($holiday->end_date);
                while ($begin <= $end) {
                    $holidayDates[] = $begin->toDateString();
                    $begin->addDay();
                }
            }

            $officeShift = DB::table('xin_office_shift')
                ->where('office_shift_id', $employee->office_shift_id)
                ->first();

            $totalWorkingDays = 0;
            for ($d = 1; $d <= $totalDaysInMonth; $d++) {
                $date = Carbon::create($year, $month, $d);
                if (
                    !$this->isWeeklyOff($date, $officeShift) &&
                    !in_array($date->toDateString(), $holidayDates)
                ) {
                    $totalWorkingDays++;
                }
            }

            $daysPresent = DB::table('xin_attendance_time')
                ->where('employee_id', $user->id)
                ->whereRaw("MONTH(STR_TO_DATE(attendance_date, '%Y-%m-%d')) = ?", [$month])
                ->whereRaw("YEAR(STR_TO_DATE(attendance_date, '%Y-%m-%d')) = ?", [$year])
                ->where('total_work', '!=', '')
                ->count();


            $officialLeaves = DB::table('xin_leave_applications')
                ->where('employee_id', $user->id)
                ->where('status', 2)
                ->whereRaw("YEAR(STR_TO_DATE(from_date, '%d-%m-%Y')) = ?", [$year])
                ->whereRaw("MONTH(STR_TO_DATE(from_date, '%d-%m-%Y')) = ?", [$month])
                ->count();

            if ($daysPresent > 0 || $officialLeaves > 0) {
                $result[] = [
                    'month' => Carbon::create($year, $month)->format('M Y'),
                    'daysPresent' => $daysPresent,
                    'totalWorkingDays' => $totalWorkingDays,
                    'officialLeaves' => $officialLeaves
                ];
            }
        }

        return response()->json([
            'success' => true,
            'data' => $result
        ]);
    }
    
    public function monthlySummary(Request $request): JsonResponse
    {
        $validator = Validator::make($request->all(), [
            'year'  => 'nullable|integer|min:2000|max:' . date('Y'),
            'month' => 'nullable|integer|min:1|max:12',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'success' => false,
                'errors'  => $validator->errors()
            ], 422);
        }

        $user = auth('api')->user();

        $employee = DB::table('xin_employees')
            ->where('user_id', $user->id)
            ->first();

        if (!$employee) {
            return response()->json([
                'success' => false,
                'error'   => 'Employee record not found for the user.'
            ], 404);
        }

        $year  = $request->year  ?? now()->year;
        $month = $request->month ?? now()->month;

        $startDate = Carbon::create($year, $month, 1)->startOfMonth();
        $endDate   = Carbon::create($year, $month, 1)->endOfMonth();

        // 🔹 Load office shift
        $officeShift = DB::table('xin_office_shift')
            ->where('office_shift_id', $employee->office_shift_id)
            ->first();

        // 🔹 Load holidays for the month
        $holidays = DB::table('xin_holidays')
            ->where('company_id', $employee->company_id)
            ->whereRaw("STR_TO_DATE(start_date, '%d-%m-%Y') <= ?", [$endDate->toDateString()])
            ->whereRaw("STR_TO_DATE(end_date, '%d-%m-%Y') >= ?", [$startDate->toDateString()])
            ->get();

        $holidayDates = [];
        foreach ($holidays as $holiday) {
            $begin = Carbon::parse($holiday->start_date);
            $end   = Carbon::parse($holiday->end_date);
            while ($begin <= $end) {
                $holidayDates[] = $begin->toDateString();
                $begin->addDay();
            }
        }


        // 🔹 Load all attendance records for this month (once)
        $attendances = DB::table('xin_attendance_time')
            ->where('employee_id', $user->id)
            ->whereRaw("YEAR(STR_TO_DATE(attendance_date, '%Y-%m-%d')) = ?", [$year])
            ->whereRaw("MONTH(STR_TO_DATE(attendance_date, '%Y-%m-%d')) = ?", [$month])
            ->orderBy('attendance_date')
            ->get()
            ->groupBy('attendance_date'); // group by date string

        // 🔹 Load approved leaves for this month
        $leaves = DB::table('xin_leave_applications')
            ->where('employee_id', $user->id)
            ->where('status', 2)
            ->whereRaw("STR_TO_DATE(from_date, '%d-%m-%Y') <= ?", [$endDate->toDateString()])
            ->whereRaw("STR_TO_DATE(to_date, '%d-%m-%Y') >= ?", [$startDate->toDateString()])
            ->get();

        // Build leave date array
        $leaveDates = [];
        foreach ($leaves as $leave) {
            $begin = Carbon::parse($leave->from_date);
            $end   = Carbon::parse($leave->to_date);
            while ($begin <= $end) {
                $leaveDates[] = $begin->toDateString();
                $begin->addDay();
            }
        }

        $data = [];

        $totalDaysInMonth = $startDate->daysInMonth;

        for ($d = 1; $d <= $totalDaysInMonth; $d++) {

            $date = Carbon::create($year, $month, $d);
            $dateStr = $date->toDateString();
            $dayName = $date->format('D');

            $isWeeklyOff = $this->isWeeklyOff($date, $officeShift);

            $isHoliday = in_array($dateStr, $holidayDates);

            $isLeave = in_array($dateStr, $leaveDates);

            $isWorkingDay = (!$isWeeklyOff && !$isHoliday);

            $checkIn  = '--';
            $checkOut = '--';
            $status   = 'ABSENT';

            if (isset($attendances[$dateStr])) {
                // Take first attendance record of the day
                $att = $attendances[$dateStr][0];

                if (!empty($att->clock_in)) {
                    $checkIn = Carbon::parse($att->clock_in)->format('h:i A');
                }

                if (!empty($att->clock_out)) {
                    $checkOut = Carbon::parse($att->clock_out)->format('h:i A');
                }

                if (!empty($att->total_work)) {
                    $status = 'PRESENT';
                } else {
                    $status = 'PARTIAL';
                }
            } elseif ($isLeave) {
                $status = 'LEAVE';
            } elseif ($isHoliday || $isWeeklyOff) {
                $status = 'HOLIDAY';
            } else {
                $status = 'ABSENT';
            }

            $data[] = [
                'date'         => $dateStr,
                'day'          => $dayName,
                'checkIn'      => $checkIn,
                'checkOut'     => $checkOut,
                'status'       => $status,
                'isWorkingDay' => $isWorkingDay,
            ];
        }

        return response()->json([
            'success' => true,
            'data'    => $data
        ]);
    }

    public function dayDetail(Request $request): JsonResponse
    {
        $validator = Validator::make($request->all(), [
            'date' => 'required|date_format:Y-m-d',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'success' => false,
                'errors'  => $validator->errors()
            ], 422);
        }

        $user = auth('api')->user();
        $date = $request->date;

        // 🔹 Fetch attendance for the day
        $attendance = DB::table('xin_attendance_time')
            ->where('employee_id', $user->id)
            ->where('attendance_date', $date)
            ->first();

        if (!$attendance) {
            return response()->json([
                'success' => false,
                'message' => 'No attendance record found for this date'
            ], 404);
        }

        // 🔹 Format total working hours (from total_work: "08:27")
        $totalWorkingHours = '--';
        if (!empty($attendance->total_work)) {
            // total_work = "08:27"
            [$h, $m] = array_pad(explode(':', $attendance->total_work), 2, 0);
            $totalWorkingHours = intval($h) . 'h ' . intval($m) . 'm';
        }

        // 🔹 Format check-in time
        $checkInTime = '--';
        if (!empty($attendance->clock_in)) {
            $checkInTime = Carbon::parse($attendance->clock_in)->format('h:i A');
        }

        // 🔹 Format check-out time
        $checkOutTime = '--';
        if (!empty($attendance->clock_out)) {
            $checkOutTime = Carbon::parse($attendance->clock_out)->format('h:i A');
        }

        // 🔹 Safety Equipment Handling
        $safetyEquipment = [];

        if (!empty($attendance->safety_ids)) {

            $safetyIds = json_decode($attendance->safety_ids, true); // expecting [1,2,3]


            if (is_array($safetyIds) && count($safetyIds) > 0) {

                $safetyItems = DB::table('safety_check')
                    ->whereIn('id', $safetyIds)
                    ->get();

                foreach ($safetyItems as $item) {
                    $safetyEquipment[] = [
                        'name'      => $item->name,
                        'isChecked' => true,
                        'iconPath'  => $item->image_path ? asset('hrms/uploads/safety_img/' . $item->image_path) : null,
                    ];
                }
            }
        }

        return response()->json([
            'success' => true,
            'data' => [
                'date' => $date,
                'totalWorkingHours' => $totalWorkingHours,
                'checkIn' => [
                    'time'      => $checkInTime,
                    'address'   => null, // not stored in DB
                    'latitude'  => !empty($attendance->clock_in_latitude) ? (float) $attendance->clock_in_latitude : null,
                    'longitude' => !empty($attendance->clock_in_longitude) ? (float) $attendance->clock_in_longitude : null,
                ],
                'checkOut' => [
                    'time'      => $checkOutTime,
                    'address'   => null, // not stored in DB
                    'latitude'  => !empty($attendance->clock_out_latitude) ? (float) $attendance->clock_out_latitude : null,
                    'longitude' => !empty($attendance->clock_out_longitude) ? (float) $attendance->clock_out_longitude : null,
                ],
                'safetyEquipment' => $safetyEquipment,
            ]
        ]);
    }

    private function isWeeklyOff($date, $officeShift): bool
    {
        $day = strtolower($date->format('l')); // monday, tuesday, ...

        $field = $day . '_in_time'; // monday_in_time, etc.

        return empty($officeShift->$field);
    }
}
