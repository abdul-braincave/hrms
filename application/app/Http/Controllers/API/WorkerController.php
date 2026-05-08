<?php

namespace App\Http\Controllers\API;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\User;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Carbon;
use App\HrModels\XinAttendanceTime;
use Illuminate\Support\Facades\Storage;

class WorkerController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        $users = User::select(
            'id',
            'email',
            'first_name',
            'username',
            'phone',
            'role_id',
            'gender',
            'date_of_birth'
        )
            ->where('status', 'active')
            ->with('hrRole:role_id,role_name,role_resources')
            ->latest('created')
            ->get();

        $workers = [];

        foreach ($users as $user) {

            if ($user->hrRole === null) {
                continue;
            }

            $roleResources = explode(',', $user->hrRole->role_resources);
            // Permission check
            if (in_array(100, $roleResources)) {
                $workers[] = [
                    'id'            => $user->id,
                    'name'          => trim($user->first_name),
                    'username'      => trim($user->username),
                    'email'         => $user->email,
                    'phone'         => $user->phone,
                    'gender'        => $user->gender,
                    'date_of_birth' => $user->date_of_birth,
                    'role'          => $user->hrRole->role_name,
                ];
            }
        }

        return response()->json([
            'message' => 'Workers retrieved successfully',
            'count'   => count($workers),
            'workers' => $workers
        ], 200);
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
        $user = User::select(
            'id',
            'email',
            'first_name',
            'username',
            'phone',
            'role_id',
            'gender',
            'date_of_birth'
        )
            ->where('status', 'active')
            ->with('hrRole:role_id,role_name,role_resources')
            ->findOrFail($id);

        if (!$user || ($user->hrRole === null)) {
            return response()->json([
                'error' => 'Employee not found'
            ], 404);
        }

        $roleResources = explode(',', $user->hrRole->role_resources);

        // Permission check
        if (!in_array(100, $roleResources)) {
            return response()->json([
                'error' => 'Not a worker'
            ], 403);
        }

        return response()->json([
            'message' => 'Employee retrieved successfully',
            'employee' => [
                'id'            => $user->id,
                'name'          => trim($user->first_name),
                'username'      => trim($user->username),
                'email'         => $user->email,
                'phone'         => $user->phone,
                'gender'        => $user->gender,
                'date_of_birth' => $user->date_of_birth,
                'role'          => $user->hrRole->role_name,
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
        //
    }

    public function setClockIn(Request $request)
    {
        $request->validate([
            'employee_id' => 'required|integer|exists:users,id',
            'latitude'    => 'required',
            'longitude'   => 'required',
            'ip_address'  => 'nullable|string',
            'image'       => 'nullable'
        ]);


        $alreadyClockedIn = XinAttendanceTime::where('employee_id', $request->employee_id)
            ->whereDate('attendance_date', Carbon::today()->toDateString())
            ->where('clock_in_out', 1)
            ->exists();

        if ($alreadyClockedIn) {
            return response()->json([
                'error' => 'Already clocked in for today'
            ], 409);
        }

        $imagePath = null;
        $imageInput = $request->input('image');

        // File upload
        if ($request->hasFile('image') && $request->file('image')->isValid()) {
            $imagePath = $request->file('image')->store('clockins', 'public');
        }
        // Base64 with data URI
        elseif (is_string($imageInput) && preg_match('/^data:image\/(\w+);base64,/', $imageInput, $matches)) {
            $ext = $matches[1];
            $base64 = preg_replace('#^data:image/\w+;base64,#i', '', $imageInput);
            $data = base64_decode($base64);

            if ($data === false) {
                return response()->json(['error' => 'Invalid base64 image'], 422);
            }

            $filename = 'clockin_' . time() . '_' . uniqid() . '.' . $ext;
            $imagePath = 'clockins/' . $filename;
            Storage::disk('public')->put($imagePath, $data);
        }
        // Plain base64
        elseif (is_string($imageInput) && base64_decode($imageInput, true) !== false) {
            $filename = 'clockin_' . time() . '_' . uniqid() . '.png';
            $imagePath = 'clockins/' . $filename;
            Storage::disk('public')->put($imagePath, base64_decode($imageInput));
        }

        $attendance = XinAttendanceTime::create([
            'employee_id'            => $request->employee_id,
            'attendance_date'        => Carbon::today()->toDateString(),
            'clock_in'               => Carbon::now()->format('Y-m-d H:i:s'),
            'clock_in_ip_address'    => $request->ip_address,
            'clock_in_latitude'      => $request->latitude,
            'clock_in_longitude'     => $request->longitude,
            'clock_in_out'           => 1,
            'attendance_status'      => 'Present',
            'clock_in_img'           => $imagePath,
        ]);

        return response()->json([
            'success' => 'Clock-in successful',
            'attendance_id' => $attendance->id
        ], 200);
    }

    public function setClockOut(Request $request)
    {
        $request->validate([
            'employee_id' => 'required|integer|exists:users,id',
            'latitude'    => 'required',
            'longitude'   => 'required',
            'ip_address'  => 'nullable|string',
            'image'       => 'nullable'
        ]);

        $imagePath = null;
        $imageInput = $request->input('image');

        // File upload
        if ($request->hasFile('image') && $request->file('image')->isValid()) {
            $imagePath = $request->file('image')->store('clockins', 'public');
        }
        // Base64 with data URI
        elseif (is_string($imageInput) && preg_match('/^data:image\/(\w+);base64,/', $imageInput, $matches)) {
            $ext = $matches[1];
            $base64 = preg_replace('#^data:image/\w+;base64,#i', '', $imageInput);
            $data = base64_decode($base64);

            if ($data === false) {
                return response()->json(['error' => 'Invalid base64 image'], 422);
            }

            $filename = 'clockout_' . time() . '_' . uniqid() . '.' . $ext;
            $imagePath = 'clockins/' . $filename;
            Storage::disk('public')->put($imagePath, $data);
        }
        // Plain base64
        elseif (is_string($imageInput) && base64_decode($imageInput, true) !== false) {
            $filename = 'clockout_' . time() . '_' . uniqid() . '.png';
            $imagePath = 'clockins/' . $filename;
            Storage::disk('public')->put($imagePath, base64_decode($imageInput));
        }

        $attendance = XinAttendanceTime::where('employee_id', $request->employee_id)
            ->whereDate('attendance_date', Carbon::today()->toDateString())
            ->where('clock_in_out', 1)
            ->first();

        if (!$attendance) {
            return response()->json([
                'error' => 'No active clock-in found for today'
            ], 404);
        }

        $clockInTime = Carbon::parse($attendance->clock_in);
        $totalWork = Carbon::now()->diff($clockInTime)->format('%H:%I');

        $attendance->update([
            'clock_out'               => Carbon::now()->format('Y-m-d H:i:s'),
            'clock_out_ip_address'    => $request->ip_address,
            'clock_out_latitude'      => $request->latitude,
            'clock_out_longitude'     => $request->longitude,
            'clock_in_out'            => 0,
            'total_work'              => $totalWork,
            'clock_out_img'           => $imagePath,
        ]);

        return response()->json([
            'success' => 'Clock-out successful'
        ], 200);
    }
}
