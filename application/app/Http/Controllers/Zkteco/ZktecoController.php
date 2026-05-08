<?php

namespace App\Http\Controllers\Zkteco;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Carbon\Carbon;
use App\Models\Attendace_time;
use App\Models\xin_employees;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\DB;

class ZktecoController extends Controller
{

    public function syncInOutData($isCron = false)
    {
        $inserted = 0;
        $updated  = 0;
        $skipped  = 0;
        $errors   = [];

        try {
            // ---------- date handling ----------
            if (!$isCron) {
                $from = request()->from_date;
                $to   = request()->to_date;

                if (!$from || !$to) {
                    return response()->json([
                        'status' => 'error',
                        'message' => 'From Date and To Date required'
                    ], 422);
                }
            } else {
                $from = now()->format('Y-m-d');
                $to   = now()->format('Y-m-d');
            }

            Log::info("===== ZKTeco Sync Started From: {$from} To: {$to} =====");

            // ---------- call ZK API ----------
            $endpoint = 'https://zkt.braincave360.com';
            $authKey  = base64_encode("akrivis_zk_api_321");

            $response = Http::timeout(30)->post($endpoint, [
                'auth_key'  => $authKey,
                'from_date' => $from,
                'to_date'   => $to
            ]);
            if ($response->failed()) {
                $msg = "ZK API request failed. HTTP status: " . $response->status();
                Log::error($msg);
                if (!$isCron) {
                    return response()->json(['status' => 'error', 'message' => $msg], 500);
                }
                return false;
            }

            $payload = $response->json();

            if (!is_array($payload) || !isset($payload['data']) || !is_array($payload['data'])) {
                $msg = 'Invalid ZK response structure.';
                Log::error($msg, ['response' => $payload]);
                if (!$isCron) {
                    return response()->json(['status' => 'error', 'message' => $msg], 422);
                }
                return false;
            }

            // ---------- filter & group rows ----------
            $rows = collect($payload['data'])->filter(function ($r) {
                // minimal sanity checks
                return isset($r['employee_id']) && isset($r['punch_date']) && isset($r['punch_date_time']);
            });

            if ($rows->isEmpty()) {
                Log::info("No punch rows found for {$from} to {$to}.");
                if (!$isCron) {
                    return response()->json([
                        'status' => 'success',
                        'inserted' => 0,
                        'updated' => 0,
                        'skipped' => 0,
                        'message' => 'No records to process'
                    ]);
                }
                return true;
            }

            $grouped = $rows->groupBy(function ($item) {
                // group by employee + date (string)
                return trim((string)$item['employee_id']) . '_' . trim((string)$item['punch_date']);
            });

            // ---------- process groups ----------
            foreach ($grouped as $key => $records) {
                try {
                    // normalize records collection and sort by punch_date_time
                    $records = collect($records)
                        ->map(function ($r) {
                            // ensure keys exist and trim strings
                            return [
                                'employee_id'     => isset($r['employee_id']) ? (string)$r['employee_id'] : '',
                                'punch_date'      => isset($r['punch_date']) ? (string)$r['punch_date'] : '',
                                'punch_date_time' => isset($r['punch_date_time']) ? (string)$r['punch_date_time'] : '',
                                'device_ip'       => $r['device_ip'] ?? '',
                                'device_serial_no' => $r['device_serial_no'] ?? '',
                                'area_name'       => $r['area_name'] ?? ''
                            ];
                        })
                        ->sortBy('punch_date_time')
                        ->values();

                    if ($records->count() === 0) {
                        $skipped++;
                        continue;
                    }

                    $firstRecord = $records->first();
                    $lastRecord  = $records->last();

                    // find employee mapping: adjust if your mapping is different
                    $employee = xin_employees::where('etime_empcode', $firstRecord['employee_id'])->first();

                    if (!$employee) {
                        $msg = "Employee not found for etime_empcode: {$firstRecord['employee_id']}";
                        Log::warning($msg, ['group' => $key]);
                        $errors[] = $msg;
                        $skipped++;
                        continue;
                    }

                    $attendanceDate = $firstRecord['punch_date']; // expected Y-m-d; adjust if different

                    // Parse clock in/out to Carbon safely
                    try {
                        $clockInCarbon  = Carbon::parse($firstRecord['punch_date_time']);
                    } catch (\Exception $e) {
                        $msg = "Invalid clock_in datetime for employee {$employee->user_id} => " . $firstRecord['punch_date_time'];
                        Log::warning($msg);
                        $errors[] = $msg;
                        $skipped++;
                        continue;
                    }

                    try {
                        $clockOutCarbon = Carbon::parse($lastRecord['punch_date_time']);
                    } catch (\Exception $e) {
                        // If last record invalid, use first record as both in/out (will produce 00:00)
                        $clockOutCarbon = $clockInCarbon;
                        Log::warning("Invalid clock_out datetime, using clock_in for employee {$employee->user_id}", [
                            'value' => $lastRecord['punch_date_time']
                        ]);
                    }

                    // If clockout earlier than clockin -> log + treat as 00:00 (avoid negative)
                    if ($clockOutCarbon->lessThan($clockInCarbon)) {
                        Log::warning("clock_out < clock_in for employee {$employee->user_id} on {$attendanceDate}", [
                            'clock_in' => $clockInCarbon->toDateTimeString(),
                            'clock_out' => $clockOutCarbon->toDateTimeString()
                        ]);
                        $totalWork = '00:00';
                    } else {
                        $diffInMinutes = $clockOutCarbon->diffInMinutes($clockInCarbon);
                        $hours   = floor($diffInMinutes / 60);
                        $minutes = $diffInMinutes % 60;
                        $totalWork = sprintf('%02d:%02d', $hours, $minutes);
                    }

                    // determine in/out status (0 when both present)
                    $inOutStatus = ($clockInCarbon && $clockOutCarbon && !$clockOutCarbon->equalTo($clockInCarbon)) ? 0 : 1;

                    // ----------------- DB create/update (transaction per record) -----------------
                    DB::beginTransaction();

                    // find existing attendance rows for that employee + date
                    $attendances = Attendace_time::where('employee_id', $employee->user_id)
                        ->where('attendance_date', $attendanceDate)
                        ->get();

                    // if there are multiple rows, keep first and delete others
                    if ($attendances->count() > 1) {
                        $attendance = $attendances->first();
                        Attendace_time::where('employee_id', $employee->user_id)
                            ->where('attendance_date', $attendanceDate)
                            ->where('time_attendance_id', '!=', $attendance->time_attendance_id)
                            ->delete();
                    } elseif ($attendances->count() == 1) {
                        $attendance = $attendances->first();
                    } else {
                        $attendance = null;
                    }

                    $dataForSave = [
                        'employee_id'            => $employee->user_id,
                        'attendance_date'        => $attendanceDate,
                        'clock_in'               => $clockInCarbon->toDateTimeString(),
                        'clock_out'              => $clockOutCarbon->toDateTimeString(),
                        'clock_in_ip_address'    => $firstRecord['device_ip'] ?? '',
                        'clock_out_ip_address'   => $lastRecord['device_ip'] ?? '',
                        'clock_in_out'           => $inOutStatus,
                        'attendance_status'      => 'Present',
                        'total_work'             => $totalWork,
                        // keep other fields empty/default for now
                        'overtime'               => '',
                        'total_rest'             => '',
                        'clock_in_latitude'      => '',
                        'clock_in_longitude'     => '',
                        'clock_out_latitude'     => '',
                        'clock_out_longitude'    => '',
                        'time_late'              => '',
                        'early_leaving'          => ''
                    ];

                    if (!$attendance) {
                        Attendace_time::create($dataForSave);
                        $inserted++;
                    } else {
                        $attendance->update($dataForSave);
                        $updated++;
                    }

                    DB::commit();
                    // ----------------------------------------------------------------------------

                } catch (\Throwable $inner) {
                    DB::rollBack();
                    $msg = "Error processing group {$key}: " . $inner->getMessage();
                    Log::error($msg, ['exception' => $inner]);
                    $errors[] = $msg;
                    $skipped++;
                    // continue with next group
                }
            } // end foreach groups

            Log::info("ZKTeco Sync Completed. Inserted: {$inserted}, Updated: {$updated}, Skipped: {$skipped}");

            if (!$isCron) {
                return response()->json([
                    'status'   => 'success',
                    'inserted' => $inserted,
                    'updated'  => $updated,
                    'skipped'  => $skipped,
                    'errors'   => $errors,
                    'message'  => "ZKTeco Sync Completed. Inserted: {$inserted}, Updated: {$updated}, Skipped: {$skipped}"
                ]);
            }

            return true;
        } catch (\Throwable $e) {
            $msg = "ZKTeco Sync Fatal Error: " . $e->getMessage();
            Log::error($msg, ['exception' => $e]);

            if (!$isCron) {
                return response()->json(['status' => 'error', 'message' => $msg], 500);
            }

            return false;
        }
    }

    // public function syncInOutData($isCron = false)
    // {
    //     try {

    //         // Date handling
    //         if (!$isCron) {
    //             $from = request()->from_date;
    //             $to   = request()->to_date;

    //             if (!$from || !$to) {
    //                 return response()->json([
    //                     'status' => 'error',
    //                     'message' => 'From Date and To Date required'
    //                 ], 422);
    //             }
    //         } else {
    //             $from = now()->format('Y-m-d');
    //             $to   = now()->format('Y-m-d');
    //         }

    //         Log::info("===== ZKTeco Sync From $from to $to =====");

    //         // Call your ZK API
    //         $response = Http::post('https://zkt.braincave360.com', [
    //             "auth_key"    => base64_encode("MY_SUPER_SECRET_123"),
    //             "from_date"   => $from,
    //             "to_date"     => $to
    //         ]);

    //         if ($response->failed()) {
    //             return false;
    //         }

    //         $data = $response->json();

    //         if (!isset($data['data'])) {
    //             return false;
    //         }

    //         $inserted = 0;
    //         $updated  = 0;

    //         // Group by employee + date
    //         $grouped = collect($data['data'])
    //             ->groupBy(function ($item) {
    //                 return $item['employee_id'] . '_' . $item['punch_date'];
    //             });

    //         foreach ($grouped as $key => $records) {

    //             $firstRecord = $records->sortBy('punch_date_time')->first();
    //             $lastRecord  = $records->sortByDesc('punch_date_time')->first();

    //             $employee = xin_employees::where('etime_empcode', $firstRecord['employee_id'])->first();
    //             if (!$employee) continue;

    //             $date = $firstRecord['punch_date'];

    //             $clockIn  = $firstRecord['punch_date_time'];
    //             $clockOut = $lastRecord['punch_date_time'];

    //             $inOutStatus = ($clockIn && $clockOut) ? 0 : 1;

    //             $attendance = Attendace_time::where('employee_id', $employee->user_id)
    //                 ->where('attendance_date', $date)
    //                 ->first();

    //             if (!$attendance) {

    //                 Attendace_time::create([
    //                     'employee_id'       => $employee->user_id,
    //                     'attendance_date'   => $date,
    //                     'clock_in'          => $clockIn,
    //                     'clock_out'         => $clockOut,
    //                     'clock_in_ip_address'  => $firstRecord['device_ip'] ?? '',
    //                     'clock_out_ip_address' => $lastRecord['device_ip'] ?? '',
    //                     'clock_in_out'      => $inOutStatus,
    //                     'attendance_status' => 'Present',
    //                     'total_work'        => '',
    //                     'overtime'          => '',
    //                     'total_rest'        => '',
    //                     'clock_in_latitude' => '',
    //                     'clock_in_longitude' => '',
    //                     'clock_out_latitude' => '',
    //                     'clock_out_longitude' => '',
    //                     'time_late'         => '',
    //                     'early_leaving'     => ''
    //                 ]);

    //                 $inserted++;
    //             } else {

    //                 $attendance->update([
    //                     'clock_in'          => $clockIn,
    //                     'clock_out'         => $clockOut,
    //                     'clock_in_ip_address'  => $firstRecord['device_ip'] ?? '',
    //                     'clock_out_ip_address' => $lastRecord['device_ip'] ?? '',
    //                     'clock_in_out'      => $inOutStatus,
    //                     'attendance_status' => 'Present'
    //                 ]);

    //                 $updated++;
    //             }
    //         }

    //         if (!$isCron) {
    //             return response()->json([
    //                 'status'   => 'success',
    //                 'inserted' => $inserted,
    //                 'updated'  => $updated,
    //                 'message'  => "ZKTeco Sync Completed"
    //             ]);
    //         }

    //         return true;
    //     } catch (\Throwable $e) {
    //         Log::error("ZKTeco Sync Error: " . $e->getMessage());
    //         return false;
    //     }
    // }

    public function syncInOutDataFromCron()
    {
        return $this->syncInOutData(true);
    }
}
