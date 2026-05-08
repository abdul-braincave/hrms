<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class NegotiationController extends Controller
{
    public function index()
    {
        // Demo data + saved session entries
        $demo = [
            [
                'request_id' => 'REQ-001',
                'project_ref' => 'Project A',
                'location' => 'Village X, State Y',
                'status' => 'Under Review',
                'approver' => 'Manager 1'
            ],
        ];

        $saved = session('negotiations', []);
        $records = array_merge($demo, $saved);

        return view('land_acquisition.negotiation.index', compact('records'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'project_ref' => 'required|string',
            'location' => 'required|string',
            'status' => 'required|string',
            'approver' => 'nullable|string',
        ]);

        $row = [
            'request_id' => 'REQ-' . strtoupper(substr(uniqid(), -4)),
            'project_ref' => $validated['project_ref'],
            'location' => $validated['location'],
            'status' => $validated['status'],
            'approver' => $validated['approver'] ?? '',
        ];

        $saved = session('negotiations', []);
        $saved[] = $row;

        session(['negotiations' => $saved]);

        return redirect()->route('negotiation.index')->with('success', 'Negotiation record added!');
    }
}