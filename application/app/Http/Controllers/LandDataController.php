<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class LandDataController extends Controller
{
    // List view + "Add New Form" button
    public function index()
    {
        // Demo data only; stays as examples
        $demo = [
            [
                'parcel_id'      => 'LP-001',
                'survey_number'  => '1234',
                'location'       => 'Village A, District X, State Y',
                'land_type'      => 'Agricultural',
                'status'         => 'Identified',
            ],
            [
                'parcel_id'      => 'LP-002',
                'survey_number'  => '5678',
                'location'       => 'Village B, District Z, State Y',
                'land_type'      => 'Residential',
                'status'         => 'Acquired',
            ],
        ];

        // What the user saved during this session
        $saved = session('land_parcels', []);

        // Merge demo + saved
        $parcels = array_merge($demo, $saved);

        return view('land_acquisition.land_data.index', compact('parcels'));
    }

    // Show the full form
    public function create()
    {
        return view('land_acquisition.land_data.create');
    }

    // Save form into SESSION (no DB)
    public function store(Request $request)
    {
        $validated = $request->validate([
            'parcel_id'      => 'required|string',
            'survey_number'  => 'nullable|string',
            'location'       => 'nullable|string',   // e.g., Village A
            'state'          => 'nullable|string',   // e.g., State X
            'land_type'      => 'nullable|string',
            'zoning'         => 'nullable|string',
            'status'         => 'nullable|string',
            'area'           => 'nullable',
            'boundaries'     => 'nullable|string',   // your field name for coordinates
        ]);

        // Build the row that the Index table expects
        $row = [
            'parcel_id'     => $validated['parcel_id'],
            'survey_number' => $validated['survey_number'] ?? '',
            // Join Location + State for the list view
            'location'      => trim(($validated['location'] ?? '') . (isset($validated['state']) ? ', ' . $validated['state'] : '')),
            'land_type'     => $validated['land_type'] ?? '',
            'status'        => $validated['status'] ?? '',
            // You can keep the rest if you later want to display them
            'zoning'        => $validated['zoning'] ?? '',
            'area'          => $validated['area'] ?? '',
            'coordinates'   => $validated['boundaries'] ?? '',
        ];

        // Append to existing session data (replace if same parcel_id already exists)
        $saved = session('land_parcels', []);
        $saved = array_values(array_filter($saved, fn ($p) => $p['parcel_id'] !== $row['parcel_id']));
        $saved[] = $row;

        session(['land_parcels' => $saved]);

        return redirect()->route('landdata.index')->with('success', 'Land parcel saved!');
    }
    public function show($id){

    }
    public function edit($id){

    }
}
