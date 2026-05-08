<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class LandIdentificationController extends Controller
{
    // List page
    public function index()
    {
        $demo = [
            [
                'request_id'   => 'LI-001',
                'project_ref'  => 'Project Alpha',
                'location'     => 'Village X, State Y',
                'size'         => '25 acres',
                'status'       => 'Under Review',
            ]
        ];

        $saved = session('land_identifications', []);
        $records = array_merge($demo, $saved);

        return view('land_acquisition.land_identification.index', compact('records'));
    }

    // Show create form
    public function create()
    {
        return view('land_acquisition.land_identification.create');
    }

    // Store form submission
    public function store(Request $request)
    {
        $validated = $request->validate([
            'project_ref'        => 'required|string',
            'location'           => 'required|string',
            'size'               => 'required|string',
            'zoning'             => 'nullable|string',
            'survey_number'      => 'nullable|string',
            'feasibility_report' => 'nullable|file',
            'site_survey'        => 'nullable|string',
            'environment_notes'  => 'nullable|string',
            'financial_score'    => 'nullable|numeric',
            'legal_score'        => 'nullable|numeric',
            'env_score'          => 'nullable|numeric',
            'benefits'           => 'nullable|string',
            'challenges'         => 'nullable|string',
            'status'             => 'required|string',
        ]);

        // Auto-generate Request ID
        $id = 'LI-' . rand(100, 999);

        // Save uploaded file if any
        $filePath = null;
        if ($request->hasFile('feasibility_report')) {
            $filePath = $request->file('feasibility_report')->store('feasibility_reports', 'public');
        }

        $row = [
            'request_id'        => $id,
            'project_ref'       => $validated['project_ref'],
            'location'          => $validated['location'],
            'size'              => $validated['size'],
            'zoning'            => $validated['zoning'] ?? '',
            'survey_number'     => $validated['survey_number'] ?? '',
            'feasibility_report'=> $filePath,
            'site_survey'       => $validated['site_survey'] ?? '',
            'environment_notes' => $validated['environment_notes'] ?? '',
            'financial_score'   => $validated['financial_score'] ?? '',
            'legal_score'       => $validated['legal_score'] ?? '',
            'env_score'         => $validated['env_score'] ?? '',
            'benefits'          => $validated['benefits'] ?? '',
            'challenges'        => $validated['challenges'] ?? '',
            'status'            => $validated['status'],
        ];

        $saved = session('land_identifications', []);
        $saved[] = $row;

        session(['land_identifications' => $saved]);

        return redirect()->route('landidentification.index')->with('success', 'Land Identification request saved!');
    }
}