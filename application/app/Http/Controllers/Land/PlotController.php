<?php

namespace App\Http\Controllers\Land;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class PlotController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        return view('land_acquisition.plot.index');
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create()
    {
        return view('land_acquisition.plot.create');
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
        $plots_array = [];
        $letters = range('A', 'Z');
        $letterIndex = 0;
        $number = 1;

        // Loop 50 times to create 50 plots
        for ($i = 0; $i < 50; $i++) {

            // Generate plot name like A1, A2, ... A10, B1, B2, ...
            $plot_name = $letters[$letterIndex] . $number;

            $plots_array[] = array(
                'plot_id' => 'PID-' . strtoupper(uniqid()), // Generates a unique ID
                'plot_name' => $plot_name,
                'size' => '3000', // Static data from your example
                'height' => '60', // Static data from your example
                'width' => '50', // Static data from your example
                'location' => 'Michael Brown', // Static data from your example
                'description' => $plot_name . ', a dynamically generated plot.', // Dynamic description
                'images' => array(
                    0 => array(
                        'name' => strtolower(str_replace(' ', '_', $plot_name)) . '_1.png',
                        'url' => 'public/images/404.png',
                    ),
                    1 => array(
                        'name' => strtolower(str_replace(' ', '_', $plot_name)) . '_2.png',
                        'url' => 'public/images/404.png',
                    ),
                ),
            );

            $number++;
            // This logic matches the JS function in create.blade.php
            if ($number > 10) {
                $number = 1;
                $letterIndex++;
                if ($letterIndex >= count($letters)) {
                    $letterIndex = 0; // Reset letter index if we run out of letters
                }
            }
        }

        $land = array(
            'basic' =>
            array(
                'land_name' => 'Skyline Residence',
                'land_id' => 'PID-S0L7J9H4',
                'completion_date' => '2023-01-15',
                'land_area' => '150000',
                'height' => '500',
                'width' => '300',
                'land_row' => '10',
                'land_column' => '5',
                'assigned_to' => 'Emily White',
                'contact_number' => '9876543210',
                'plots_count' => '50',
                'latitude' => '23.2599',
                'longitude' => '77.4126',
                'address' => '123 Highland Ave, Metropolis',
                'description' => 'Main land plot for the Skyline project.',
                'images' => array(
                    0 => array(
                        'name' => 'main_image_1.png',
                        'url' => 'public/images/404.png',
                    ),
                    1 => array(
                        'name' => 'main_image_2.png',
                        'url' => 'public/images/404.png',
                    ),
                ),
            ),
            'plots' => $plots_array,
        );
        // dd($land);
        return view('land_acquisition.plot.show', compact('land'));
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function edit($id)
    {
        $land = array(
            'basic' =>
            array(
                'land_name' => 'Skyline Residence',
                'land_id' => 'PID-S0L7J9H4',
                'completion_date' => '2023-01-15',
                'land_area' => '150000',
                'height' => '500',
                'width' => '300',
                'land_row' => '2',
                'land_column' => '2',
                'assigned_to' => 'Emily White',
                'contact_number' => '9876543210',
                'plots_count' => '2',
                'latitude' => '23.2599',
                'longitude' => '77.4126',
                'address' => '123 Highland Ave, Metropolis',
                'description' => 'Main land plot for the Skyline project.',
                'images' => array(
                    0 => array(
                        'name' => 'main_image_1.png',
                        'url' => 'public/images/404.png',
                    ),
                    1 => array(
                        'name' => 'main_image_2.png',
                        'url' => 'public/images/404.png',
                    ),
                ),
            ),
            'plots' =>
            array(
                0 =>
                array(
                    'plot_id' => 'TID-H4K2J5C1',
                    'plot_name' => 'Plot A',
                    'size' => '5000',
                    'height' => '100',
                    'width' => '50',
                    'location' => 'Michael Brown',
                    'description' => 'Plot A, located at the north end.',
                    'images' => array(
                        0 => array(
                            'name' => 'plot_a_1.png',
                            'url' => 'public/images/404.png',
                        ),
                        1 => array(
                            'name' => 'plot_a_2.png',
                            'url' => 'public/images/404.png',
                        ),
                    ),
                ),
                1 =>
                array(
                    'plot_id' => 'TID-X6N9R2L7',
                    'plot_name' => 'Plot B',
                    'size' => '4500',
                    'height' => '100',
                    'width' => '45',
                    'location' => 'Sarah Davis',
                    'description' => 'Plot B, with ocean view.',
                    'images' => array(
                        0 => array(
                            'name' => 'plot_b_1.png',
                            'url' => 'public/images/404.png',
                        ),
                    ),
                ),
            ),
        );

        return view('land_acquisition.plot.edit', compact('land'));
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
