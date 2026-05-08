<?php

namespace App\Http\Controllers\property;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class PropertyManageController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        return view('property.manage.index');
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create()
    {
        return view('property.manage.create');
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
        $property = array(
            'basic' =>
            array(
                'propertyName' => 'Skyline Residence',
                'propertyId' => 'PID-S0L7J9H4',
                'completionDate' => '2023-01-15',
                'totalArea' => '150000',
                'contactName' => 'Emily White',
                'contactPhone' => '9876543210',
                'totalTowers' => '2',
                'latitude' => '23.2599',
                'longitude' => '77.4126',
                'propertyAddress' => '123 Highland Ave, Metropolis',
                'images' => array(
                    0 => array(
                        'name' => 'image',
                        'url' => 'public/images/404.png',
                    ),
                    1 => array(
                        'name' => 'image',
                        'url' => 'public/images/404.png',
                    ),
                    2 => array(
                        'name' => 'image',
                        'url' => 'public/images/404.png',
                    ),
                    3 => array(
                        'name' => 'image',
                        'url' => 'public/images/404.png',
                    ),
                ),
            ),
            'towers' =>
            array(
                0 =>
                array(
                    'towerId' => 'TID-H4K2J5C1',
                    'name' => 'Tower A',
                    'inchargeName' => 'Michael Brown',
                    'floorCount' => 5,
                    'latitude' => '23.2605',
                    'longitude' => '77.4130',
                    'images' => array(
                        0 => array(
                            'name' => 'image',
                            'url' => 'public/images/404.png',
                        ),
                        1 => array(
                            'name' => 'image',
                            'url' => 'public/images/404.png',
                        ),
                        2 => array(
                            'name' => 'image',
                            'url' => 'public/images/404.png',
                        ),
                        3 => array(
                            'name' => 'image',
                            'url' => 'public/images/404.png',
                        ),
                    ),
                    'floors' =>
                    array(
                        0 =>
                        array(
                            'flats' =>
                            array(
                                0 =>
                                array(
                                    'flatId' => 'FID-P7R3W8F9',
                                    'name' => '101',
                                    'areaType' => '2BHK',
                                    'customFields' =>
                                    array(
                                        0 =>
                                        array(
                                            'name' => 'Balcony',
                                            'value' => 'Yes',
                                        ),
                                        1 =>
                                        array(
                                            'name' => 'View',
                                            'value' => 'City',
                                        ),
                                    ),
                                ),
                                1 =>
                                array(
                                    'flatId' => 'FID-T9B5X2J6',
                                    'name' => '102',
                                    'areaType' => '3BHK',
                                    'customFields' =>
                                    array(
                                        0 =>
                                        array(
                                            'name' => 'Balcony',
                                            'value' => 'No',
                                        ),
                                    ),
                                ),
                            ),
                        ),
                        1 =>
                        array(
                            'flats' =>
                            array(
                                0 =>
                                array(
                                    'flatId' => 'FID-M8C3G7Y2',
                                    'name' => '201',
                                    'areaType' => '2BHK',
                                    'customFields' =>
                                    array(
                                        0 =>
                                        array(
                                            'name' => 'Balcony',
                                            'value' => 'Yes',
                                        ),
                                    ),
                                ),
                            ),
                        ),
                        2 =>
                        array(
                            'flats' =>
                            array(),
                        ),
                        3 =>
                        array(
                            'flats' =>
                            array(),
                        ),
                        4 =>
                        array(
                            'flats' =>
                            array(),
                        ),
                    ),
                ),
                1 =>
                array(
                    'towerId' => 'TID-X6N9R2L7',
                    'name' => 'Tower B',
                    'inchargeName' => 'Sarah Davis',
                    'floorCount' => 4,
                    'latitude' => '23.2595',
                    'longitude' => '77.4120',
                    'images' => array(
                        0 => array(
                            'name' => 'image',
                            'url' => 'public/images/404.png',
                        ),
                        1 => array(
                            'name' => 'image',
                            'url' => 'public/images/404.png',
                        ),
                        2 => array(
                            'name' => 'image',
                            'url' => 'public/images/404.png',
                        ),
                        3 => array(
                            'name' => 'image',
                            'url' => 'public/images/404.png',
                        ),
                    ),
                    'floors' =>
                    array(
                        0 =>
                        array(
                            'flats' =>
                            array(
                                0 =>
                                array(
                                    'flatId' => 'FID-A1E4Q9Z0',
                                    'name' => '101',
                                    'areaType' => '1BHK',
                                    'customFields' =>
                                    array(),
                                ),
                            ),
                        ),
                        1 =>
                        array(
                            'flats' =>
                            array(),
                        ),
                        2 =>
                        array(
                            'flats' =>
                            array(),
                        ),
                        3 =>
                        array(
                            'flats' =>
                            array(),
                        ),
                    ),
                ),
            ),
        );
        return view('property.manage.show', compact('property'));
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function edit($id)
    {
        $property = array(
            'basic' =>
            array(
                'propertyName' => 'Skyline Residence',
                'propertyId' => 'PID-S0L7J9H4',
                'completionDate' => '2023-01-15',
                'totalArea' => '150000',
                'contactName' => 'Emily White',
                'contactPhone' => '9876543210',
                'totalTowers' => '2',
                'latitude' => '23.2599',
                'longitude' => '77.4126',
                'propertyAddress' => '123 Highland Ave, Metropolis',
                'images' => array(
                    0 => array(
                        'name' => 'image',
                        'url' => 'public/images/404.png',
                    ),
                    1 => array(
                        'name' => 'image',
                        'url' => 'public/images/404.png',
                    ),
                    2 => array(
                        'name' => 'image',
                        'url' => 'public/images/404.png',
                    ),
                    3 => array(
                        'name' => 'image',
                        'url' => 'public/images/404.png',
                    ),
                ),
            ),
            'towers' =>
            array(
                0 =>
                array(
                    'towerId' => 'TID-H4K2J5C1',
                    'name' => 'Tower A',
                    'inchargeName' => 'Michael Brown',
                    'floorCount' => 5,
                    'latitude' => '23.2605',
                    'longitude' => '77.4130',
                    'images' => array(
                        0 => array(
                            'name' => 'image',
                            'url' => 'public/images/404.png',
                        ),
                        1 => array(
                            'name' => 'image',
                            'url' => 'public/images/404.png',
                        ),
                        2 => array(
                            'name' => 'image',
                            'url' => 'public/images/404.png',
                        ),
                        3 => array(
                            'name' => 'image',
                            'url' => 'public/images/404.png',
                        ),
                    ),
                    'floors' =>
                    array(
                        0 =>
                        array(
                            'flats' =>
                            array(
                                0 =>
                                array(
                                    'flatId' => 'FID-P7R3W8F9',
                                    'name' => '101',
                                    'areaType' => '2BHK',
                                    'customFields' =>
                                    array(
                                        0 =>
                                        array(
                                            'name' => 'Balcony',
                                            'value' => 'Yes',
                                        ),
                                        1 =>
                                        array(
                                            'name' => 'View',
                                            'value' => 'City',
                                        ),
                                    ),
                                ),
                                1 =>
                                array(
                                    'flatId' => 'FID-T9B5X2J6',
                                    'name' => '102',
                                    'areaType' => '3BHK',
                                    'customFields' =>
                                    array(
                                        0 =>
                                        array(
                                            'name' => 'Balcony',
                                            'value' => 'No',
                                        ),
                                    ),
                                ),
                            ),
                        ),
                        1 =>
                        array(
                            'flats' =>
                            array(
                                0 =>
                                array(
                                    'flatId' => 'FID-M8C3G7Y2',
                                    'name' => '201',
                                    'areaType' => '2BHK',
                                    'customFields' =>
                                    array(
                                        0 =>
                                        array(
                                            'name' => 'Balcony',
                                            'value' => 'Yes',
                                        ),
                                    ),
                                ),
                            ),
                        ),
                        2 =>
                        array(
                            'flats' =>
                            array(),
                        ),
                        3 =>
                        array(
                            'flats' =>
                            array(),
                        ),
                        4 =>
                        array(
                            'flats' =>
                            array(),
                        ),
                    ),
                ),
                1 =>
                array(
                    'towerId' => 'TID-X6N9R2L7',
                    'name' => 'Tower B',
                    'inchargeName' => 'Sarah Davis',
                    'floorCount' => 4,
                    'latitude' => '23.2595',
                    'longitude' => '77.4120',
                    'images' => array(
                        0 => array(
                            'name' => 'image',
                            'url' => 'public/images/404.png',
                        ),
                        1 => array(
                            'name' => 'image',
                            'url' => 'public/images/404.png',
                        ),
                        2 => array(
                            'name' => 'image',
                            'url' => 'public/images/404.png',
                        ),
                        3 => array(
                            'name' => 'image',
                            'url' => 'public/images/404.png',
                        ),
                    ),
                    'floors' =>
                    array(
                        0 =>
                        array(
                            'flats' =>
                            array(
                                0 =>
                                array(
                                    'flatId' => 'FID-A1E4Q9Z0',
                                    'name' => '101',
                                    'areaType' => '1BHK',
                                    'customFields' =>
                                    array(),
                                ),
                            ),
                        ),
                        1 =>
                        array(
                            'flats' =>
                            array(),
                        ),
                        2 =>
                        array(
                            'flats' =>
                            array(),
                        ),
                        3 =>
                        array(
                            'flats' =>
                            array(),
                        ),
                    ),
                ),
            ),
        );

        return view('property.manage.edit', compact('property'));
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
