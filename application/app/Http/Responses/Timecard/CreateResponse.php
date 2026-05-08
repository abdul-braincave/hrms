<?php
namespace App\Http\Responses\Timecard;

use Illuminate\Contracts\Support\Responsable;
use Illuminate\Support\Facades\DB;

class CreateResponse implements Responsable
{
    private $payload;

    public function __construct($payload = array())
    {
        $this->payload = $payload;
    }

    public function toResponse($request)
    {
        // set all data to variables
        foreach ($this->payload as $key => $value) {
            $$key = $value;
        }

        // fetch select options
        $activities = DB::table('activity_category')->get();
        $subActivities = DB::table('sub_activity_category')->get();

        $project_id = request('timesheetresource_id');
        $edit = null;
        $activityRows = []; // NEW: store existing activities
        $time_id = request('time_id') ?? null;

        if ($time_id) {
            // fetch main timesheet
            $edit = DB::table('time_sheet')->where('id', $time_id)->first();

            // NEW: fetch all activity rows for this timesheet
            $activityRows = DB::table('time_sheet_activities')
                ->where('time_sheet_id', $time_id)
                ->get();
        }

        // render the modal with activityRows
        $html = view('pages.timecard.components.modals.add-edit-inc', compact(
            'page',
            'activities',
            'subActivities',
            'project_id',
            'edit',
            'activityRows' // pass existing activities to Blade
        ))->render();

        // replace modal body
        $jsondata['dom_html'][] = [
            'selector' => '#commonModalBody',
            'action' => 'replace',
            'value' => $html
        ];

        // show modal footer
        $jsondata['dom_visibility'][] = [
            'selector' => '#commonModalFooter',
            'action' => 'show'
        ];

        // run JS initializer for the modal
        $jsondata['postrun_functions'][] = [
            'value' => 'NXTimesheetCreate'
        ];

        return response()->json($jsondata);
    }
}
// /** --------------------------------------------------------------------------------
//  * This class renders the response for the [create] process for the timesheet
//  * controller
//  * @package    Grow CRM
//  * @author     NextLoop
//  *----------------------------------------------------------------------------------*/

// namespace App\Http\Responses\Timecard;

// use Illuminate\Contracts\Support\Responsable;
// use Illuminate\Support\Facades\DB;

// class CreateResponse implements Responsable
// {

//     private $payload;

//     public function __construct($payload = array())
//     {
//         $this->payload = $payload;
//     }

//     /**
//      * render the view
//      *
//      * @param  \Illuminate\Http\Request  $request
//      * @return \Illuminate\Http\Response
//      */
//     public function toResponse($request)
//     {
//         //set all data to arrays
//         foreach ($this->payload as $key => $value) {
//             $$key = $value;
//         }
//         $activities = DB::table('activity_category')->get();
//         $subActivities = DB::table('sub_activity_category')->get();
//         //render the timesheet form modal (your blade file)
//         $project_id = request('timesheetresource_id');
//         $edit = null;
//         $time_id= request('time_id') ?? null;

//         if(isset($time_id)){
//         $time_id= request('time_id');
// $edit=DB::table('time_sheet')->where('id',$time_id)->first();
//         }

//         $html = view('pages/timecard/components/modals/add-edit-inc', compact(
//             'page',
//             'activities',
//             'subActivities',
// 'project_id',
// 'edit'
//         ))->render();

//         //replace modal body
//         $jsondata['dom_html'][] = [
//             'selector' => '#commonModalBody',
//             'action' => 'replace',
//             'value' => $html
//         ];

//         //show modal footer
//         $jsondata['dom_visibility'][] = [
//             'selector' => '#commonModalFooter',
//             'action' => 'show'
//         ];

//         //run JS initializer for the timesheet modal
//         $jsondata['postrun_functions'][] = [
//             'value' => 'NXTimesheetCreate'
//         ];

//         //ajax response
//         return response()->json($jsondata);
//     }
// }
