<?php

/** --------------------------------------------------------------------------------
 * This classes renders the response for the [index] process for the timesheets
 * controller
 * @package    Grow CRM
 * @author     NextLoop
 *----------------------------------------------------------------------------------*/

namespace App\Http\Responses\Timecard;

use Illuminate\Contracts\Support\Responsable;
use Illuminate\Support\Facades\DB;

class IndexResponse implements Responsable
{

    private $payload;

    public function __construct($payload = array())
    {
        $this->payload = $payload;
    }

    /**
     * render the view for timesheets
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    // public function toResponse($request)
    // {

    //     //set all data to arrays
    //     foreach ($this->payload as $key => $value) {
    //         $$key = $value;
    //     }


    //     $month = date('n');
    //     $year = date('Y');


    //     $numberOfDays = cal_days_in_month(CAL_GREGORIAN, $month, $year);
    //     $dayy = [];
    //     $dayyr = [];
    //     $W = [];

    //     for ($day = 1; $day <= $numberOfDays; $day++) {

    //         $currentDate = date('d', mktime(0, 0, 0, $month, $day, $year));
    //         $WW= date('D', mktime(0, 0, 0, $month, $day, $year));


    //        $dayy[]=$currentDate;
    //        $dayyr[]='r'.$currentDate;
    //        $W[]=$WW;
    //     }



    //     //was this call made from an embedded page/ajax or directly on temp page
    //     if (request('source') == 'ext' || request('action') == 'search' || request()->ajax()) {

    //         //template and dom - for additional ajax loading
    //         switch (request('action')) {

    //                 //typically from the loadmore button
    //             case 'load':
    //                 $template = 'pages/timecard/components/table/ajax';
    //                 $dom_container = '#timesheets-td-container';
    //                 $dom_action = 'append';
    //                 break;

    //                 //from the sorting links
    //             case 'sort':
    //                 $template = 'pages/timecard/components/table/ajax';
    //                 $dom_container = '#timesheets-td-container';
    //                 $dom_action = 'replace';
    //                 break;

    //                 //from search box or filter panel
    //             case 'search':
    //                 $template = 'pages/timecard/components/table/table';
    //                 $dom_container = '#timesheets-table-wrapper';
    //                 $dom_action = 'replace';
    //                 break;

    //                 //template and dom - for ajax initial loading
    //             default:
    //                 $template = 'pages/timecard/tabswrapper';
    //                 $dom_container = '#embed-content-container';
    //                 $dom_action = 'replace';
    //                 break;
    //         }

    //         //load more button - change the page number and determine buttons visibility
    //         if ($timesheets->currentPage() < $timesheets->lastPage()) {
    //             $url = loadMoreButtonUrl($timesheets->currentPage() + 1, request('source'));
    //             $jsondata['dom_attributes'][] = array(
    //                 'selector' => '#load-more-button',
    //                 'attr' => 'data-url',
    //                 'value' => $url
    //             );
    //             //load more - visible
    //             $jsondata['dom_visibility'][] = array('selector' => '.loadmore-button-container', 'action' => 'show');
    //             //load more: (intial load - sanity)
    //             $page['visibility_show_load_more'] = true;
    //             $page['url'] = $url;
    //         } else {
    //             $jsondata['dom_visibility'][] = array('selector' => '.loadmore-button-container', 'action' => 'hide');
    //         }

    //         //flip sorting url for this particular link - only is we clicked sort menu links
    //         if (request('action') == 'sort') {
    //             $sort_url = flipSortingUrl(request()->fullUrl(), request('sortorder'));
    //             $element_id = '#sort_' . request('orderby');
    //             $jsondata['dom_attributes'][] = array(
    //                 'selector' => $element_id,
    //                 'attr' => 'data-url',
    //                 'value' => $sort_url
    //             );
    //         }

    //         //render the view and save to json
    //         $html = view($template, compact('page', 'timesheets','dayy','bigarray','W','emph','dayyr'))->render();
    //         $jsondata['dom_html'][] = array(
    //             'selector' => $dom_container,
    //             'action' => $dom_action,
    //             'value' => $html
    //         );

    //         //move the actions buttons
    //         if (request('source') == 'ext' && request('action') == '') {
    //             $jsondata['dom_move_element'][] = array(
    //                 'element' => '#list-page-actions',
    //                 'newparent' => '.parent-page-actions',
    //                 'method' => 'replace',
    //                 'visibility' => 'show'
    //             );
    //             $jsondata['dom_visibility'][] = [
    //                 'selector' => '#list-page-actions-container',
    //                 'action' => 'show',
    //             ];
    //         }

    //         //for embedded - change breadcrumb title
    //         $jsondata['dom_html'][] = [
    //             'selector' => '.active-bread-crumb',
    //             'action' => 'replace',
    //             'value' => strtoupper(__('lang.timesheets')),
    //         ];

    //         //for embedded request -change active tabs menu
    //         $jsondata['dom_classes'][] = [
    //             'selector' => '.tabs-menu-item',
    //             'action' => 'remove',
    //             'value' => 'active',
    //         ];
    //         $jsondata['dom_classes'][] = [
    //             // 'selector' => '#tabs-menu-billing, #tabs-menu-expenses',
    //             'selector' => '#tabs-menu-timesheet',

    //             'action' => 'add',
    //             'value' => 'active',
    //         ];

    //         //remove kanban mode
    //         $jsondata['dom_classes'][] = [
    //             'selector' => '#main-body',
    //             'action' => 'remove',
    //             'value' => 'kanban',
    //         ];

    //         //ajax response
    //         return response()->json($jsondata);
    //     } else {
    //         //standard view
    //         $page['url'] = loadMoreButtonUrl($timesheets->currentPage() + 1, request('source'));
    //         $page['loading_target'] = 'timesheets-td-container';
    //         $page['visibility_show_load_more'] = ($timesheets->currentPage() < $timesheets->lastPage()) ? true : false;
    //         return view('pages/timecard/wrapper', compact('page', 'timesheets','dayy','bigarray','W','emph','dayyr'))->render();
    //     }
    // }
    public function toResponse($request)
{
    $notifications ='';
    // --------------------------------------------
    // Set all payload values to local variables
    // --------------------------------------------
    foreach ($this->payload as $key => $value) {
        $$key = $value;
    }

    // --------------------------------------------
    // Generate days and labels
    // --------------------------------------------
    $month = date('n');
    $year = date('Y');

    $numberOfDays = cal_days_in_month(CAL_GREGORIAN, $month, $year);
    $dayy = [];
    $dayyr = [];
    $W = [];

    for ($day = 1; $day <= $numberOfDays; $day++) {
        $currentDate = date('d', mktime(0, 0, 0, $month, $day, $year));
        $WW = date('D', mktime(0, 0, 0, $month, $day, $year));

        $dayy[] = $currentDate;
        $dayyr[] = 'r' . $currentDate;
        $W[] = $WW;
    }

    // --------------------------------------------
    // NEW LOGIC — FETCH TIMESHEET WITH ACTIVITY
    // --------------------------------------------
if(request('timesheetresource_type') == 'client'){
    $client_id = request('timesheetresource_id');
$project_id = false;
}else{
$client_id = false;
    $project_id = request('timesheetresource_id');
}
    $timeSheetsData = [];
// $project_id=15;
    if ($project_id) {
        $timeSheetsData = DB::table('time_sheet')
            ->where('project_id', $project_id)
            ->leftJoin('activity_category', 'time_sheet.activity_id', '=', 'activity_category.id')
            ->leftJoin('sub_activity_category', 'time_sheet.sub_activity_id', '=', 'sub_activity_category.id')
            ->select(
                'time_sheet.*',
                'activity_category.name as activity_name',
                'sub_activity_category.name as sub_activity_name'
            );
    if (request()->has('filter_from_date') && request()->has('filter_to_date')) {
    $timeSheetsData->whereBetween('time_sheet.start_time', [
        request('filter_from_date') . ' 00:00:00',
        request('filter_to_date') . ' 23:59:59'
    ]);
}

$timeSheetsData = $timeSheetsData->orderBy('time_sheet.created_at', 'desc')->get();
            // ->get();
    }elseif($client_id){
$timeSheetsData = DB::table('time_sheet')
    ->join('projects', 'time_sheet.project_id', '=', 'projects.project_id') // only timesheets linked to projects
    ->leftJoin('activity_category', 'time_sheet.activity_id', '=', 'activity_category.id')
    ->leftJoin('sub_activity_category', 'time_sheet.sub_activity_id', '=', 'sub_activity_category.id')
    ->where('projects.project_clientid', $client_id) // filter by client
    ->select(
        'time_sheet.*',
        'activity_category.name as activity_name',
        'sub_activity_category.name as sub_activity_name',
        'projects.project_title' // optional: get project title
    );
    if (request()->has('filter_from_date') && request()->has('filter_to_date')) {


    $timeSheetsData->whereBetween('time_sheet.start_time', [
        request('filter_from_date') . ' 00:00:00',
        request('filter_to_date') . ' 23:59:59'
    ]);
}

$timeSheetsData = $timeSheetsData->orderBy('time_sheet.created_at', 'desc')->get();
    // ->orderBy('time_sheet.created_at', 'desc')
    // ->get();
    }
    else {
    // If no project_id is provided, fetch records with null project_id
    $timeSheetsData = DB::table('time_sheet')
        ->whereNull('project_id')  // Fetch records where project_id is null
        ->leftJoin('activity_category', 'time_sheet.activity_id', '=', 'activity_category.id')
        ->leftJoin('sub_activity_category', 'time_sheet.sub_activity_id', '=', 'sub_activity_category.id')
        ->select(
            'time_sheet.*',
            'activity_category.name as activity_name',
            'sub_activity_category.name as sub_activity_name'
        );
    if (request()->has('filter_from_date') && request()->has('filter_to_date')) {
        // dd('yes');
    $timeSheetsData->whereBetween('time_sheet.start_time', [
        request('filter_from_date') . ' 00:00:00',
        request('filter_to_date') . ' 23:59:59'
    ]);
}

$timeSheetsData = $timeSheetsData->orderBy('time_sheet.created_at', 'desc')->get();
        // ->orderBy('time_sheet.created_at', 'desc')
        // ->get();
}
//  dd($timeSheetsData);

    // ---------------------------------------------------------
    // AJAX / SEARCH / EMBEDDED REQUEST FLOW
    // ---------------------------------------------------------
    if (request('source') == 'ext' || request('action') == 'search' || request()->ajax() )  { //noneed is added to not run this if because not working and it is done to work the date so if it fix then shift to this
        // dd('hi');
        // *** IMPORTANT: reset json array ***
        $jsondata = [];

        // --------------------------------------------
        // Define template & DOM container based on action
        // --------------------------------------------
        switch (request('action')) {

            case 'load':
                $template = 'pages/timecard/components/table/ajax';
                $dom_container = '#timesheets-td-container';
                $dom_action = 'append';
                break;

            case 'sort':
                $template = 'pages/timecard/components/table/ajax';
                $dom_container = '#timesheets-td-container';
                $dom_action = 'replace';
                break;

            case 'search':
                $template = 'pages/timecard/components/table/table';
                $dom_container = '#timesheets-table-wrapper';
                $dom_action = 'replace';
                break;
             // ✅ NEW CASE (for date filter)
    case 'filter':
        $template = 'pages/timecard/components/table/table'; // same as table rows
        $dom_container = '#timesheets-table-wrapper'; // 🔥 important
        $dom_action = 'replace';
        break;
            default:
                $template = 'pages/timecard/tabswrapper';
                $dom_container = '#embed-content-container';
                $dom_action = 'replace';
                break;
        }

        // --------------------------------------------
        // Handle Load More button
        // --------------------------------------------
        if ($timesheets->currentPage() < $timesheets->lastPage()) {

            $url = loadMoreButtonUrl($timesheets->currentPage() + 1, request('source'));

            $jsondata['dom_attributes'][] = [
                'selector' => '#load-more-button',
                'attr' => 'data-url',
                'value' => $url
            ];

            $jsondata['dom_visibility'][] = [
                'selector' => '.loadmore-button-container',
                'action' => 'show'
            ];

            $page['visibility_show_load_more'] = true;
            $page['url'] = $url;

        } else {
            $jsondata['dom_visibility'][] = [
                'selector' => '.loadmore-button-container',
                'action' => 'hide'
            ];
        }

        // --------------------------------------------
        // Flip Sorting URL
        // --------------------------------------------
        if (request('action') == 'sort') {
            $sort_url = flipSortingUrl(request()->fullUrl(), request('sortorder'));
            $element_id = '#sort_' . request('orderby');

            $jsondata['dom_attributes'][] = [
                'selector' => $element_id,
                'attr' => 'data-url',
                'value' => $sort_url
            ];
        }

$page['add_modal_url'] = urlResource('/timesheets/create?timesheetresource_id=' . request('timesheetresource_id') . '&timesheetresource_type=project');
$page['data-action-url'] = urlResource('/timesheets?timesheetresource_id=' . request('timesheetresource_id') . '&timesheetresource_type=project');
$page['add_modal_title'] = 'Add New Timesheet Entry';
        // --------------------------------------------
        // RENDER AJAX VIEW
        // --------------------------------------------
        $html = view($template, compact(
            'page',
            'timesheets',
            'dayy',
            'bigarray',
            'W',
            'emph',
            'dayyr',
            'timeSheetsData',
            'notifications'
        ))->render();

        $jsondata['dom_html'][] = [
            'selector' => $dom_container,
            'action' => $dom_action,
            'value' => $html
        ];

        // -----------------------------------------------------
        // RESTORE MISSING DOM RESET LOGIC (IMPORTANT)
        // -----------------------------------------------------

        // Move action buttons
        if (request('source') == 'ext' && request('action') == '') {
            $jsondata['dom_move_element'][] = [
                'element' => '#list-page-actions',
                'newparent' => '.parent-page-actions',
                'method' => 'replace',
                'visibility' => 'show'
            ];
            $jsondata['dom_visibility'][] = [
                'selector' => '#list-page-actions-container',
                'action' => 'show',
            ];
        }

        // Breadcrumb title
        $jsondata['dom_html'][] = [
            'selector' => '.active-bread-crumb',
            'action' => 'replace',
            'value' => strtoupper(__('lang.timesheets')),
        ];

        // Active tab styling
        $jsondata['dom_classes'][] = [
            'selector' => '.tabs-menu-item',
            'action' => 'remove',
            'value' => 'active',
        ];
        $jsondata['dom_classes'][] = [
            'selector' => '#tabs-menu-timesheet',
            'action' => 'add',
            'value' => 'active',
        ];

        // Remove kanban mode
        $jsondata['dom_classes'][] = [
            'selector' => '#main-body',
            'action' => 'remove',
            'value' => 'kanban',
        ];

        // --------------------------------------------
        // Return AJAX JSON
        // --------------------------------------------
        return response()->json($jsondata);
    }

    // ---------------------------------------------------------
    // NORMAL PAGE LOAD
    // ---------------------------------------------------------
    $page['url'] = loadMoreButtonUrl($timesheets->currentPage() + 1, request('source'));
    $page['loading_target'] = 'timesheets-td-container';
    $page['visibility_show_load_more'] = ($timesheets->currentPage() < $timesheets->lastPage());
$page['add_modal_url'] = urlResource('/timesheets/create?timesheetresource_id=' . request('timesheetresource_id') . '&timesheetresource_type=project');
$page['add_action_url'] = urlResource('/timesheets?timesheetresource_id=' . request('timesheetresource_id') . '&timesheetresource_type=project');
$page['add_modal_title'] = 'Add New Timesheet Entry';
    return view('pages/timecard/wrapper', compact(
        'page',
        'timesheets',
        'dayy',
        'bigarray',
        'W',
        'emph',
        'dayyr',
        'timeSheetsData',
        'notifications'
    ))->render();
}
}
