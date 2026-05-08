<?php

namespace App\Http\Controllers\ETimeOffice;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Carbon\Carbon;
use App\Models\Attendace_time;
use App\Models\xin_employees;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;


class ETimeOfficeController extends Controller
{
    public function syncInOutData($isCron = false)
    {
        try {

            // If request from UI
            if (!$isCron) {
                $from = request()->from_date;
                $to   = request()->to_date;

                if (!$from || !$to) {
                    return response()->json([
                        'status' => 'error',
                        'message' => 'From Date and To Date are required'
                    ], 422);
                }
            } else {
                // Cron uses SAME-DAY
                $from = now()->format('Y-m-d');
                $to   = now()->format('Y-m-d');
            }

            // Convert to API required format dd/mm/YYYY
            $fromApi = Carbon::parse($from)->format('d/m/Y');
            $toApi   = Carbon::parse($to)->format('d/m/Y');

            Log::info("===== Sync Started From $fromApi to $toApi =====");

            // Credentials
            $etime = DB::table('api_data')->where('name', 'etimeoffice')->first();
            $auth = 'Basic ' . base64_encode(
                base64_decode($etime->key) . ':' .
                    base64_decode($etime->value) . ':' .
                    base64_decode($etime->password) . ':true'
            );

            // API CALL
            $response = Http::withHeaders([
                "Authorization" => $auth
            ])->get("https://api.etimeoffice.com/api/DownloadInOutPunchData", [
                "Empcode"  => "ALL",
                "FromDate" => $fromApi,
                "ToDate"   => $toApi
            ]);

            if ($response->failed()) {
                return !$isCron ? response()->json([
                    'status' => 'error',
                    'message' => 'API request failed'
                ], 500) : false;
            }

            $data = $response->json();

            if (!isset($data['InOutPunchData'])) {
                return !$isCron ? response()->json([
                    'status' => 'error',
                    'message' => 'Invalid API Response'
                ], 422) : false;
            }

            $inserted = 0;
            $updated = 0;

            foreach ($data['InOutPunchData'] as $row) {

                $employee = xin_employees::where('etime_empcode', $row['Empcode'])->first();
                if (!$employee) continue;

                if ($row['Status'] == 'A' || $row['Status'] == 'WO') continue;

                $date = Carbon::createFromFormat('d/m/Y', $row['DateString'])->format('Y-m-d');
                $clockIn  = $row['INTime']  != "--:--" ? "$date {$row['INTime']}:00"  : '';
                $clockOut = $row['OUTTime'] != "--:--" ? "$date {$row['OUTTime']}:00" : '';
                $inOutStatus = ($clockIn != '' && $clockOut != '') ? 0 : 1;

                $attendances = Attendace_time::where('employee_id', $employee->user_id)
                    ->where('attendance_date', $date)
                    ->get();

                $attendance = null;

                if ($attendances->count() > 1) {
                    // keep the first row, delete all others
                    $attendance = $attendances->first();
                    Attendace_time::where('employee_id', $employee->user_id)
                        ->where('attendance_date', $date)
                        ->where('time_attendance_id', '!=', $attendance->time_attendance_id)
                        ->delete();
                } elseif ($attendances->count() == 1) {
                    $attendance = $attendances->first();
                }

                if (!$attendance) {
                    $attendance = Attendace_time::create([
                        'employee_id'       => $employee->user_id,
                        'attendance_date'   => $date,
                        'clock_in'          => $clockIn,
                        'clock_out'         => $clockOut,
                        'total_work'        => $row['WorkTime'],
                        'overtime'          => $row['OverTime'],
                        'total_rest'        => $row['BreakTime'],
                        'attendance_status' => "Present",
                        'clock_in_out'      => $inOutStatus,
                    ]);
                    $inserted++;
                } else {
                    $attendance->update([
                        'clock_in'          => $clockIn,
                        'clock_out'         => $clockOut,
                        'total_work'        => $row['WorkTime'],
                        'overtime'          => $row['OverTime'],
                        'total_rest'        => $row['BreakTime'],
                        'attendance_status' => "Present",
                        'clock_in_out'      => $inOutStatus,
                    ]);
                    $updated++;
                }
            }

            if (!$isCron) {
                return response()->json([
                    'status'   => 'success',
                    'inserted' => $inserted,
                    'updated'  => $updated,
                    'message'  => "Sync completed. Inserted: $inserted, Updated: $updated"
                ]);
            }

            return true;
        } catch (\Throwable $e) {
            if (!$isCron) {
                return response()->json([
                    'status' => 'error',
                    'message' => $e->getMessage()
                ], 500);
            }
            return false;
        }
    }


    public function syncInOutDataFromCron()
    {
        return $this->syncInOutData(true);
    }
}
