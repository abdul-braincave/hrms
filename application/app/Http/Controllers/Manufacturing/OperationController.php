<?php

namespace App\Http\Controllers\Manufacturing;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class OperationController extends Controller
{
    public function index(Request $request)
    {
        $operations = [
            [
                'id' => 1,
                'name' => 'Cutting',
                'default_workcenter' => 'Laser Cutter',
                'standard_duration' => 60,
                'setup_time' => 10,
                'transfer_time' => 5,
                'cost_per_hour' => 200.00,
                'required_skill' => 'CNC Operator',
                'status' => 'active',
                'description' => 'Initial cutting of raw materials.',
            ],
            [
                'id' => 2,
                'name' => 'Welding',
                'default_workcenter' => 'Welding Bay',
                'standard_duration' => 45,
                'setup_time' => 15,
                'transfer_time' => 10,
                'cost_per_hour' => 180.00,
                'required_skill' => 'Welder',
                'status' => 'inactive',
                'description' => 'Joining metal parts.',
            ]
        ];

        $workcenters = [
            ['id' => 1, 'name' => 'Laser Cutter'],
            ['id' => 2, 'name' => 'Welding Bay'],
            ['id' => 3, 'name' => 'Paint Booth'],
        ];

        return view('manufacturing.operation.index', compact('operations', 'workcenters'));
    }

    public function store(Request $request)
    {
        // Just for demo — not saving anywhere
        return back()->with('success', 'Operation added (dummy).');
    }
}
