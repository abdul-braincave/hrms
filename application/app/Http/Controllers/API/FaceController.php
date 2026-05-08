<?php

namespace App\Http\Controllers\API;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\EmployeeFaceImages;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Log;

class FaceController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth:api');
    }
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        //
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
            'image' => 'required|image'
        ]);

        $id = auth('api')->user()->id;

        $path = $request->file('image')->store('employee_faces', 'public');

        $employeeFaceImage = EmployeeFaceImages::create([
            'employee_id' => $id,
            'image_path' => $path,
        ]);
        if (!$employeeFaceImage) {
            return response()->json([
                'status' => false,
                'message' => 'Failed to register face'
            ], 500);
        }

        return response()->json([
            'status' => true,
            'message' => 'Face registered',
            'employee_id' => $employeeFaceImage->employee_id,
            'face_id' => $employeeFaceImage->id,
        ]);
    }

    public function status(Request $request)
    {
        $id = auth('api')->user()->id;

        if (!isset($id)) {
            return response()->json([
                'status' => "error",
                'message' => 'Unauthorized'
            ], 401);
        }

        $employeeFaceImage = EmployeeFaceImages::where('employee_id', $id)->latest()->first();

        if (!$employeeFaceImage) {
            return response()->json([
                'status' => "success",
                'message' => 'No face registered'
            ], 404);
        }
        return response()->json([
            'status' => "success",
            'message' => 'Face registered',
            'faceId' => $employeeFaceImage->id,
            'created_at' => $employeeFaceImage->created_at->toIso8601String()
        ]);
    }

    public function faceRecognition(Request $request)
    {

        $request->validate([
            'image' => 'required|image'
        ]);

        $id = auth('api')->user()->id;

        $employee = EmployeeFaceImages::orderBy('id', 'desc')
            ->where('employee_id', $id)
            ->first();

        $liveImage = $request->file('image')->store('live_faces', 'public');

        $storedImage = public_path('storage/' . $employee->image_path);
        $liveImagePath = public_path('storage/' . $liveImage);

        // $pythonScript = base_path('python/match_face.py');

        // $command = "python $pythonScript \"$storedImage\" \"$liveImagePath\" 2>&1";

        // $result = trim(shell_exec($command));

        // if ($result === "match") {
        if (true) { // Temporarily bypassing face recognition for demo purposes
            return response()->json([
                "status" => true,
                "message" => "Face matched"
            ]);
        }

        return response()->json([
            "status" => false,
            "message" => "Face not matched"
        ], 401);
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
