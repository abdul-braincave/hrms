<?php

/** --------------------------------------------------------------------------------
 * This controller manages all the business logic for time sheets
 *
 * @package    Grow CRM
 * @author     NextLoop
 *----------------------------------------------------------------------------------*/

namespace App\Http\Controllers;
use App\Http\Controllers\Controller;
use App\Http\Responses\Timecard\IndexResponse;
use App\Http\Responses\Timecard\DestroyResponse;
use App\Http\Responses\Timecard\StoreResponse;
use Shuchkin\SimpleXLSX;
use App\Repositories\TimecardRepository;
use Illuminate\Http\Request;
use Illuminate\Support\Arr;
use Illuminate\Support\Facades\DB;
use Maatwebsite\Excel\Facades\Excel;
use App\Http\Responses\Timecard\CreateResponse;
use Carbon\Carbon;

class Timecard extends Controller
{

    /**
     * The timesheet repository instance.
     */
    protected $timerrepo;

    public function __construct(TimecardRepository $timerrepo)
    {
        //parent
        parent::__construct();

        //authenticated
        $this->middleware('auth');

        $this->middleware('timesheetsMiddlewareIndex')->only(['index']);
        $this->middleware('timesheetsMiddlewareDestroy')->only(['destroy']);


        $this->timerrepo = $timerrepo;
    }

    /**
     * Display a listing of timesheets
     * @return \Illuminate\Http\Response
     */
    public function index()
    {




        //only stopped timers
        // request()->merge([
        //     'filter_timer_status' => 'stopped',
        // ]);

        //get timesheets
        // $timesheets = $this->timerrepo->search();
        $emph = $this->timerrepo->getEmploeeHours();
        $timesheets = $this->timerrepo->getday();
        $bigarray = $this->timerrepo->geemployee();




        //reponse payload
        $payload = [
            'page' => $this->pageSettings('TimeCard'),
            'timesheets' => $timesheets,
            'bigarray' => $bigarray,
            'dayy' => "dayy",
            'emph' => $emph,
        ];


        return new IndexResponse($payload);
    }

    /**
     * Show the form for creating a new resource.
     * @return \Illuminate\Http\Response
     */
    public function create()
    {
            //get tags
        // $tags = $this->tagrepo->getByType('TimeCard');

        //reponse payload
        $project_id = request('timesheetresource_id');
        $payload = [
            'page' => $this->pageSettings('create'),
            'tags' => $tags ?? [],
        ];

        //show the form
        return new CreateResponse($payload);
    }
    public function BulkUpload(Request $request)
    {
        $ht = 'r';
        $htz = 'r0';
        $file = $request->file('excelFile');
        if ($xlsx = SimpleXLSX::parse($file)) {
            $header_values = $rows = [];
            foreach ($xlsx->rows() as $k => $r) {
                if ($k === 0) {
                    $header_values = $r;

                    continue;
                }
                $tt = array();
                foreach ($header_values as $t) {
                    if (is_int($t) && $t < 10) {
                        $tt[] = $htz . $t;
                    } elseif (is_int($t)) {

                        $tt[] = $ht . $t;
                    }else{
                        $tt[] =  $t;


                    }
                }

                $rows[] = array_combine($tt, $r);
            }

            foreach ($rows as $value) {

                unset($value["sr "]);
                unset($value["employee"]);
                $value['date'] = date('m-Y');
                $value['status'] = true;
                $d = "";
                $res = DB::table('timecards')->where('user_id', $value['user_id'])->get();
                if (count($res) > 0) {
                    $d = DB::table('timecards')->where(['user_id' => $value['user_id']])->update($value);
                } else {

                    $d = DB::table('timecards')->insert($value);
                }
                if ($d) {


                    echo $d;
                }
            }
        } else {
            echo SimpleXLSX::parseError();
        }
    }
    public function update(Request $r)
    {
        dd($r->file());
    }
//   public function show($id)
// {
//     try {
//         // Fetch the timesheet record
//         $sheet = DB::table('time_sheet')
//             ->leftJoin('activity_category', 'time_sheet.activity_id', '=', 'activity_category.id')
//             ->leftJoin('sub_activity_category', 'time_sheet.sub_activity_id', '=', 'sub_activity_category.id')
//             ->select(
//                 'time_sheet.*',
//                 'activity_category.name as activity_name',
//                 'sub_activity_category.name as sub_activity_name'
//             )
//             ->where('time_sheet.id', $id)
//             ->first();

//         if (!$sheet) {
//             return response()->json([
//                 'notification' => [
//                     'type'  => 'error',
//                     'value' => __('lang.item_not_found'),
//                 ]
//             ]);
//         }

//         // Render the modal view
//         $html = view('pages.timecard.components.modals.show-timesheet', compact('sheet'))->render();

//         $jsondata['dom_html'][] = [
//             'selector' => '#plainModalBody',
//             'action'   => 'replace',
//             'value'    => $html
//         ];

//         $jsondata['dom_html'][] = [
//             'selector' => '#plainModalTitle',
//             'action'   => 'replace',
//             'value'    => 'Timesheet Details' // You can customize this
//         ];

//         // Show the modal
//         $jsondata['dom_visibility'][] = [
//             'selector' => '#plainModal',
//             'action'   => 'show'
//         ];

//         return response()->json($jsondata);

//     } catch (\Exception $e) {
//         return response()->json([
//             'notification' => [
//                 'type'  => 'error',
//                 'value' => 'Something went wrong: ' . $e->getMessage(),
//             ],
//         ]);
//     }
// }
public function show($id)
{
    try {
        // Fetch the main timesheet record
        $sheet = DB::table('time_sheet')
            ->where('id', $id)
            ->first();

        if (!$sheet) {
            return response()->json([
                'notification' => [
                    'type'  => 'error',
                    'value' => __('lang.item_not_found'),
                ]
            ]);
        }

        // Fetch all activities for this timesheet
        $activities = DB::table('time_sheet_activities')
            ->leftJoin('activity_category', 'time_sheet_activities.activity_id', '=', 'activity_category.id')
            ->leftJoin('sub_activity_category', 'time_sheet_activities.sub_activity_id', '=', 'sub_activity_category.id')
            ->where('time_sheet_activities.time_sheet_id', $id)
            ->select(
                'time_sheet_activities.*',
                'activity_category.name as activity_name',
                'sub_activity_category.name as sub_activity_name'
            )
            ->get();

        // Render the modal view
        $html = view('pages.timecard.components.modals.show-timesheet', compact('sheet', 'activities'))->render();

        $jsondata['dom_html'][] = [
            'selector' => '#plainModalBody',
            'action'   => 'replace',
            'value'    => $html
        ];

        $jsondata['dom_html'][] = [
            'selector' => '#plainModalTitle',
            'action'   => 'replace',
            'value'    => 'Timesheet Details'
        ];

        // Show the modal
        $jsondata['dom_visibility'][] = [
            'selector' => '#plainModal',
            'action'   => 'show'
        ];

        return response()->json($jsondata);

    } catch (\Exception $e) {
        return response()->json([
            'notification' => [
                'type'  => 'error',
                'value' => 'Something went wrong: ' . $e->getMessage(),
            ],
        ]);
    }
}
    // public function store(Request $r)
    // {


        // $data = array($r->all());
        // unset($data[0]["visibility_left_menu_toggle_button"]);
        // unset($data[0]["_token"]);
        // unset($data[0]["system_languages"]);
        // unset($data[0]["system_language"]);
        // $data[0]['date'] = date('m-Y');
        // $data[0]['status'] = true;

        // $d = "";
        // $res = DB::table('timecards')->where('user_id', $data[0]['user_id'])->get();
        // if (count($res) > 0) {
        //     $d = DB::table('timecards')->where(['user_id' => $data[0]['user_id']])->update($data[0]);
        // } else {

        //     $d = DB::table('timecards')->insert($data);
        // }
        // if ($d) {


        //     echo $d;
        // }
    // }
//     public function store(Request $r)
// {
//     try {

//         // ------------------------------
//         // VALIDATION
//         // ------------------------------
//         $r->validate([
//             'project_id'      => 'required|integer',
//             'activity_id'     => 'required|integer',
//             'sub_activity_id' => 'required|integer',
//             'start_time'      => 'required|date',
//             'end_time'        => 'required|date|after:start_time',
//             'code'            => 'nullable|string|max:255',
//             'description'     => 'nullable|string',
//         ]);

//         // ------------------------------
//         // TOTAL HOURS CALCULATION
//         // ------------------------------
//          $start  = Carbon::parse($r->start_time);
//         $end    = Carbon::parse($r->end_time);
//         $hours  = round($start->floatDiffInHours($end), 2);

//         // ------------------------------
//         // INSERT IN DB
//         // ------------------------------
//         DB::table('time_sheet')->insert([
//             'project_id'      => $r->project_id,
//             'activity_id'     => $r->activity_id,
//             'sub_activity_id' => $r->sub_activity_id,
//             'start_time'      => $r->start_time,
//             'end_time'        => $r->end_time,
//             'total_hours'     => $hours,
//             'code'            => $r->code,
//             'discription'     => $r->description,
//             'status'          => $r->status,
//             'created_at'      => now(),
//             'updated_at'      => now(),
//         ]);

//         // ------------------------------
//         // SUCCESS RESPONSE
//         // ------------------------------
//         $jsondata = [];

//         // close modal
//         $jsondata['dom_visibility'][] = [
//             'selector' => '#commonModal',
//             'action'   => 'close-modal'
//         ];

//         // success message
//         $jsondata['notification'] = [
//             'type'  => 'success',
//             'value' => __('lang.request_has_been_completed'),
//         ];

//         // update list? (OPTIONAL)
//         // $jsondata['dom_html'][] = [
//         //     'selector' => '#timesheet-list-wrapper',
//         //     'action'   => 'replace',
//         //     'value'    => view('pages.timecards.components.table.ajax', [])->render(),
//         // ];

//         return response()->json($jsondata);

//     } catch (\Exception $e) {

//         return response()->json([
//             'notification' => [
//                 'type'  => 'error',
//                 'value' => 'Something went wrong: ' . $e->getMessage(),
//             ],
//         ]);
//     }
// }


// public function store(Request $r)
// {
//     try {

//         // ------------------------------
//         // VALIDATION
//         // ------------------------------
//         $r->validate([
//             'project_id'      => 'nullable|integer',
//             'activity_id'     => 'required|integer',
//             'sub_activity_id' => 'required|integer',
//             'start_time'      => 'required|date',
//             'end_time'        => 'required|date|after:start_time',
//             'code'            => 'nullable|string|max:255',
//             'description'     => 'nullable|string',
//             'status'          => 'required|string',
//             'next_work'       => 'nullable|string'
//         ]);

//         // ------------------------------
//         // TOTAL HOURS CALCULATION
//         // ------------------------------
//         $start = Carbon::parse($r->start_time);
//         $end   = Carbon::parse($r->end_time);
//         $hours = round($start->floatDiffInHours($end), 2);

//         // ------------------------------
//         // DATA ARRAY
//         // ------------------------------
//         $data = [
//             'project_id'      => $r->project_id,
//             'activity_id'     => $r->activity_id,
//             'sub_activity_id' => $r->sub_activity_id,
//             'start_time'      => $r->start_time,
//             'end_time'        => $r->end_time,
//             'total_hours'     => $hours,
//             'code'            => $r->code,
//             'discription'     => $r->description,
//             'status'          => $r->status,
//             'updated_at'      => now(),
//             'next_work'       =>  $r->next_work
//         ];

//         // ------------------------------
//         // INSERT OR UPDATE
//         // ------------------------------
//         if ($r->has('time_id') && $r->time_id) {
//             // EDIT: Update existing record
//             DB::table('time_sheet')->where('id', $r->time_id)->update($data);
//         } else {
//             // ADD: Insert new record
//             $data['created_at'] = now();
//             DB::table('time_sheet')->insert($data);
//         }

//         // ------------------------------
//         // SUCCESS RESPONSE
//         // ------------------------------
//         $jsondata = [];

//         // close modal
//         $jsondata['dom_visibility'][] = [
//             'selector' => '#commonModal',
//             'action'   => 'close-modal'
//         ];

//         // success message
//         $jsondata['notification'] = [
//             'type'  => 'success',
//             'value' => 'Added the Sheet ',
//         ];

//         // OPTIONAL: reload timesheet list via AJAX
//         // $jsondata['dom_html'][] = [
//         //     'selector' => '#timesheets-td-container',
//         //     'action'   => 'replace',
//         //     'value'    => view('pages.timecard.components.table.ajax', [])->render(),
//         // ];

//         // return response()->json($jsondata);
//           $emph = $this->timerrepo->getEmploeeHours();
//         $timesheets = $this->timerrepo->getday();
//         $bigarray = $this->timerrepo->geemployee();




//         //reponse payload
//         $payload = [
//             'page' => $this->pageSettings('TimeCard'),
//             'timesheets' => $timesheets,
//             'bigarray' => $bigarray,
//             'dayy' => "dayy",
//             'emph' => $emph,
//             'notification' => $jsondata['notification']
//         ];


//         return new IndexResponse($payload);

//     } catch (\Exception $e) {

//         return response()->json([
//             'notification' => [
//                 'type'  => 'error',
//                 'value' => 'Something went wrong: ' . $e->getMessage(),
//             ],
//         ]);
//     }
// }
public function printPreview($id)
{
    // Fetch main timesheet
    $sheet = DB::table('time_sheet')->where('id', $id)->first();
    if (!$sheet) {
        abort(404, 'Timesheet not found');
    }

    // Fetch all activity rows
    $activities = DB::table('time_sheet_activities')
        ->leftJoin('activity_category', 'time_sheet_activities.activity_id', '=', 'activity_category.id')
        ->leftJoin('sub_activity_category', 'time_sheet_activities.sub_activity_id', '=', 'sub_activity_category.id')
        ->where('time_sheet_activities.time_sheet_id', $id)
        ->select(
            'time_sheet_activities.*',
            'activity_category.name as activity_name',
            'sub_activity_category.name as sub_activity_name'
        )
        ->get();

    // Optional: fetch project info if needed
    $project = DB::table('projects')->where('project_id', $sheet->project_id)->first();

    // Render PDF-ready view (A4 layout)
    return view('pages.timecard.pdf', compact(
        'sheet',
        'activities',
        'project'
    ));
}
public function store(Request $r)
{
    try {

        // ------------------------------
        // VALIDATION
        // ------------------------------
        $r->validate([
            'project_id'      => 'nullable|integer',
            'start_time'      => 'required|date',
            'end_time'        => 'required|date|after:start_time',
            'code'            => 'nullable|string|max:255',
            'description'     => 'nullable|string',
            'status'          => 'required|string',
            'next_work'       => 'nullable|string',
            // Validate activities array
            'activities'      => 'required|array|min:1',
            'activities.*.activity_id'     => 'required|integer',
            'activities.*.sub_activity_id' => 'required|integer',
            'activities.*.hours'           => 'required|numeric|min:0',
            'activities.*.description'     => 'nullable|string'
        ]);

        // ------------------------------
        // TOTAL HOURS CALCULATION
        // ------------------------------
        $start = Carbon::parse($r->start_time);
        $end   = Carbon::parse($r->end_time);
        $hours = round($start->floatDiffInHours($end), 2);

        // ------------------------------
        // DATA ARRAY for time_sheet
        // ------------------------------
        $data = [
            'project_id'      => $r->project_id,
            'start_time'      => $r->start_time,
            'end_time'        => $r->end_time,
            'total_hours'     => $hours,
            'code'            => $r->code,
            'discription'     => $r->description,
            'status'          => $r->status,
            'updated_at'      => now(),
            'next_work'       => $r->next_work
        ];

        // ------------------------------
        // INSERT OR UPDATE time_sheet
        // ------------------------------
        if ($r->has('time_id') && $r->time_id) {
            // EDIT: Update existing record
            DB::table('time_sheet')->where('id', $r->time_id)->update($data);
            $timeSheetId = $r->time_id;

            // Delete old activities for this timesheet
            DB::table('time_sheet_activities')->where('time_sheet_id', $timeSheetId)->delete();
        } else {
            // ADD: Insert new record
            $data['created_at'] = now();
            $timeSheetId = DB::table('time_sheet')->insertGetId($data);
        }

        // ------------------------------
        // INSERT MULTIPLE ACTIVITIES
        // ------------------------------
        $totalActivityHours = 0;
        $activitiesData = [];
        foreach ($r->activities as $activity) {
            $totalActivityHours += floatval($activity['hours']);

            $activitiesData[] = [
                'time_sheet_id'    => $timeSheetId,
                'activity_id'      => $activity['activity_id'],
                'sub_activity_id'  => $activity['sub_activity_id'],
                'hours'            => $activity['hours'],
                'description'      => $activity['description'] ?? null,
                'created_at'       => now(),
                'updated_at'       => now()
            ];
        }

        // Optional: Validate total activity hours
        if ($totalActivityHours > $hours) {
            return response()->json([
                'notification' => [
                    'type'  => 'error',
                    'value' => 'Total activity hours exceed timesheet hours.'
                ]
            ]);
        }

        // Insert all activities
        if (!empty($activitiesData)) {
            DB::table('time_sheet_activities')->insert($activitiesData);
        }

        // ------------------------------
        // SUCCESS RESPONSE (existing flow)
        // ------------------------------
        $jsondata = [];
        $jsondata['dom_visibility'][] = [
            'selector' => '#commonModal',
            'action'   => 'close-modal'
        ];

        $jsondata['notification'] = [
            'type'  => 'success',
            'value' => 'Added the Sheet',
        ];

        $emph = $this->timerrepo->getEmploeeHours();
        $timesheets = $this->timerrepo->getday();
        $bigarray = $this->timerrepo->geemployee();

        // Response payload
        $payload = [
            'page'       => $this->pageSettings('TimeCard'),
            'timesheets' => $timesheets,
            'bigarray'   => $bigarray,
            'dayy'       => "dayy",
            'emph'       => $emph,
            'notification' => $jsondata['notification']
        ];

        return new IndexResponse($payload);

    } catch (\Exception $e) {

        return response()->json([
            'notification' => [
                'type'  => 'error',
                'value' => 'Something went wrong: ' . $e->getMessage(),
            ],
        ]);
    }
}
    public function delete_att()
    {
        return DB::table('timecards')->where('user_id', request('id'))->update(['status' => 0]);
    }
public function delete(Request $request)
{
    // Get the ID from the request
    $id = $request->id;

    if (!$id) {
        return response()->json([
            'notification' => [
                'type'  => 'error',
                'value' => __('No timesheet ID provided.'),
            ]
        ], 409);
    }

    // Permanently delete the timesheet entry
    $deleted = DB::table('time_sheet')->where('id', $id)->delete();

    if ($deleted) {
       return response()->json([
            'notification' => [
                'type'  => 'success',
                'value' => __('lang.request_has_been_completed'),
            ]
        ]);
    } else {
        return response()->json([
            'notification' => [
                'type'  => 'error',
                'value' => __('lang.item_not_found'),
            ]
        ], 404);
    }
}


 public function destroy(Request $request)
{
    $id = $request->id;

    if (!$id) {
        return response()->json([
            'notification' => [
                'type'  => 'error',
                'value' => 'No timesheet ID provided'
            ]
        ]);
    }

    $deleted = DB::table('time_sheet')
        ->where('id', $id)
        ->update(['status' => 0]);

    if ($deleted) {
        return response()->json([
            'notification' => [
                'type'  => 'success',
                'value' => __('lang.request_has_been_completed'),
            ]
        ]);
    } else {
        return response()->json([
            'notification' => [
                'type'  => 'error',
                'value' => __('lang.item_not_found'),
            ]
        ]);
    }
}
    /**
     * basic page setting for this section of the app
     * @param string $section page section (optional)
     * @param array $data any other data (optional)
     * @return array
     */
    private function pageSettings($section = '', $data = [])
    {

        //common settings
        $page = [
            'crumbs' => [
                "TimeCard",
            ],
            'crumbs_special_class' => 'list-pages-crumbs',
            'page' => 'timecard',
            'no_results_message' => __('lang.no_results_found'),
            'mainmenu_timecard' => 'active',
            'mainmenu_sales' => 'active',
            'submenu_timecard' => 'active',
            'sidepanel_id' => 'sidepanel-filter-timecard',
            'dynamic_search_url' => url('timecard/search?action=search&timesheetresource_id=' . request('timesheetresource_id') . '&timesheetresource_type=' . request('timesheetresource_type')),
            'add_button_classes' => '',
            'load_more_button_route' => 'timecard',
            'source' => 'list',
        ];

        //projects list page
        if ($section == 'timesheets') {
            $page += [
                'meta_title' => "timecard",
                'heading' => "Timecard",

            ];
            if (request('source') == 'ext') {
                $page += [
                    'list_page_actions_size' => 'col-lg-12',
                ];
            }
            return $page;
        }

        //return
        return $page;
    }
}
