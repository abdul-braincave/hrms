<?php

/** --------------------------------------------------------------------------------
 * This controller manages all the business logic for tasks
 *
 * @package    Grow CRM
 * @author     NextLoop
 *----------------------------------------------------------------------------------*/

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use App\Http\Requests\Saleorder\TaskStoreUpdate;
use App\Http\Responses\Saleorder\AttachFilesResponse;
use App\Http\Responses\Saleorder\ChangeStatusResponse;
use App\Http\Responses\Saleorder\ChecklistResponse;
use App\Http\Responses\Saleorder\CreateResponse;
use App\Http\Responses\Saleorder\DestroyResponse;
use App\Http\Responses\Saleorder\IndexKanbanResponse;
use App\Http\Responses\Saleorder\IndexListResponse;
use App\Http\Responses\Saleorder\SaleOrderDetailsResponse;
use App\Http\Responses\Saleorder\SaleOrderProductsResponse;
use App\Http\Responses\Saleorder\ShowResponse;
use App\Http\Responses\Saleorder\StoreChecklistResponse;
use App\Http\Responses\Saleorder\StoreCommentResponse;
use App\Http\Responses\Saleorder\StoreResponse;
use App\Http\Responses\Saleorder\TimerStartResponse;
use App\Http\Responses\Saleorder\TimerStopResponse;
use App\Http\Responses\Saleorder\UpdateChecklistResponse;
use App\Http\Responses\Saleorder\UpdateErrorResponse;
use App\Http\Responses\Saleorder\UpdateResponse;
use App\Http\Responses\Saleorder\UpdateStatusResponse;
use App\Mail\TaskStatusChanged;
use App\Models\Checklist;
use App\Models\Comment;
use App\Models\saleorders;
use App\Models\Timer;
use App\Permissions\AttachmentPermissions;
use App\Permissions\ChecklistPermissions;
use App\Permissions\CommentPermissions;
use App\Permissions\ProjectPermissions;
use App\Permissions\QuoPermissions;
use App\Repositories\AttachmentRepository;
use App\Repositories\CategoryRepository;
use App\Repositories\ChecklistRepository;
use App\Repositories\CommentRepository;
use App\Repositories\DestroyRepository;
use App\Repositories\EmailerRepository;
use App\Repositories\EventRepository;
use App\Repositories\EventTrackingRepository;
use App\Repositories\ProjectAssignedRepository;
use App\Repositories\TagRepository;
use App\Repositories\QuoAssignedRepository;
use App\Repositories\SaleorderReposetory;
use App\Repositories\TimerRepository;
use App\Repositories\UserRepository;
use App\Rules\CheckBox;
use App\Repositories\EstimateRepository;
use Carbon\Carbon;
use Barryvdh\DomPDF\Facade\Pdf as PDF;
use Illuminate\Support\Facades\Gate;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Image;
use Intervention\Image\Exception\NotReadableException;
use Illuminate\Support\Facades\Validator;

class SaleOrderController extends Controller
{


    /**
     * The task repository instance.
     */
    protected $taskrepo;

    /**
     * The tags repository instance.
     */
    protected $tagrepo;

    /**
     * The user repository instance.
     */
    protected $userrepo;


    /**
     * The timer repository instance.
     */
    protected $timerrepo;

    /**
     * The task model instance.
     */
    protected $taskmodel;

    /**
     * The comment permission instance.
     */
    protected $commentpermissions;

    /**
     * The attachment permission instance.
     */
    protected $attachmentpermissions;

    /**
     * The checklist permission instance.
     */
    protected $checklistpermissions;

    /**
     * The task permission instance.
     */
    protected $taskpermissions;

    /**
     * The event repository instance.
     */
    protected $eventrepo;
    protected $estimaterepo;
    /**
     * The event tracking repository instance.
     */
    protected $trackingrepo;

    /**
     * The emailer repository
     */
    protected $emailerrepo;

    public function __construct(
        SaleorderReposetory $taskrepo,
        EstimateRepository $estimaterepo,
        TagRepository $tagrepo,
        UserRepository $userrepo,
        TimerRepository $timerrepo,
        QuoPermissions $taskpermissions,
        CommentPermissions $commentpermissions,
        AttachmentPermissions $attachmentpermissions,
        ChecklistPermissions $checklistpermissions,
        EventRepository $eventrepo,
        EventTrackingRepository $trackingrepo,
        EmailerRepository $emailerrepo,
        saleorders $taskmodel
    ) {


        //core controller instantation
        parent::__construct();

        $this->taskrepo = $taskrepo;
        $this->estimaterepo = $estimaterepo;

        $this->tagrepo = $tagrepo;
        $this->userrepo = $userrepo;
        $this->taskpermissions = $taskpermissions;
        $this->taskmodel = $taskmodel;
        $this->commentpermissions = $commentpermissions;
        $this->attachmentpermissions = $attachmentpermissions;
        $this->checklistpermissions = $checklistpermissions;
        $this->timerrepo = $timerrepo;
        $this->eventrepo = $eventrepo;
        $this->trackingrepo = $trackingrepo;
        $this->emailerrepo = $emailerrepo;

        //authenticated
        // $this->middleware('auth')->only(['getAddressDetails']);

        //route middleware
        $this->middleware('quoMiddlewareTimer')->only([
            'timerStart',
            'timerStop',
            'timerStopAll',
        ]);

        //Permissions on methods
        $this->middleware('saleOrderMiddlewareIndex')->only([
            'index',
            'store',
            'update',
            'toggleStatus',
            'updateStartDate',
            'updateDueDate',
            'updateStatus',
            'updatePriority',
            'updateVisibility',
            'updateMilestone',
            'updateAssigned',
            'timerStart',
            'timerStop',
            'timerStopAll'
        ]);

        // $this->middleware('saleOrderMiddlewareDestroy')->only([
        //     'destroy',
        // ]);

        // $this->middleware('saleOrderMiddlewareShow')->only(['show']);
        // $this->middleware('saleOrderMiddlewareGetAddressDetails')->only(['getAddressDetails']);

        // $this->middleware('quoMiddlewareCreate')->only([
        //     'create',
        //     'store',
        //     // 'getAddressDetails'
        // ]);

        // $this->middleware('quoMiddlewareShow')->only([
        //     'show',
        // ]);

        $this->middleware('quoMiddlewareEdit')->only([
            'updateDescription',
            // 'getAddressDetails',
            'updateTitle',
            'updateStartDate',
            'updateDueDate',
            'updateStatus',
            'updatePriority',
            'updateVisibility',
            'updateMilestone',
            'updateAssigned',
            'storeChecklist',
        ]);

        $this->middleware('quoMiddlewareParticipate')->only([
            'storeComment',
            // 'getAddressDetails',
            'attachFiles',
        ]);

        $this->middleware('quoMiddlewareDeleteAttachment')->only([
            'deleteAttachment',
        ]);

        $this->middleware('quoMiddlewareDownloadAttachment')->only([
            'downloadAttachment',
        ]);

        $this->middleware('quoMiddlewareDeleteComment')->only([
            'deleteComment',
        ]);

        $this->middleware('quoMiddlewareEditDeleteChecklist')->only([
            'updateChecklist',
            'deleteChecklist',
            'toggleChecklistStatus',
        ]);

        // $this->middleware('quoMiddlewareDestroy')->only([
        //     'destroy',
        // ]);

        $this->middleware('quoMiddlewareAssign')->only([
            'updateAssigned',
        ]);
    }
    /**
     * Display a listing of tasks
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        if (auth()->user()->pref_view_tasks_layout == 'list') {
            $payload = $this->indexList();
            return new IndexListResponse($payload);
        } else {
            $payload = $this->indexKanban();
            return new IndexKanbanResponse($payload);
        }
    }

    public function GetDefaultAddress()
    {

        echo json_encode(DB::table('billing_addresses')->where('client_id', request('id'))->where('d_address', 1)->get()->first());
    }
    public function Defaoutdataget()
    {

        echo json_encode(DB::table('billing_addresses')->where('id', request('id'))->where('d_address', 1)->get()->first());
    }

    /**
     * Display a listing of tasks
     * @return \Illuminate\Http\Response
     */
    // public function indexList()
    // {

    //     //defaults
    //     $milestones = [];

    //     //get tasks
    //     $tasks = $this->taskrepo;
    //     $tasks = $this->taskrepo->search();

    //     //count rows
    //     $count = $tasks->total();

    //     //process for timers
    //     $this->processTasks($tasks);

    //     //apply some permissions
    //     if ($tasks) {
    //         foreach ($tasks as $task) {
    //             $this->applyPermissions($task);
    //         }
    //     }

    //     //basic page settings
    //     $page = $this->pageSettings('tasks', ['count' => $count]);

    //     //page setting for embedded view
    //     if (request('source') == 'ext') {
    //         $page = $this->pageSettings('ext', ['count' => $count]);
    //     }

    //     //get all tags (type: lead) - for filter panel
    //     $tags = $this->tagrepo->getByType('task');
    //     //get all milestones if viewing from project page (for use in filter panel)
    //     if (request()->filled('taskresource_id') && request('taskresource_type') == 'project') {
    //         $milestones = \App\Models\Milestone::Where('milestone_projectid', request('taskresource_id'))->get();
    //     }
    //     //reponse payload

    //     // $firstTask = $tasks->first();

    //     $saleorderDataSet = DB::table('saleorder')->get();
    //     //$saleorderDatas = collect($saleorderDataSet);

    //     // merge data
    //     $tasks->getCollection()->transform(function ($tasks) use ($saleorderDataSet) {
    //         $extra = $saleorderDataSet->firstWhere('saleorder_no', $tasks->saleorder_number);

    //         if ($extra) {
    //             foreach ($extra as $key => $value) {
    //                 $tasks->$key = $value;
    //             }
    //         }

    //         return $tasks;
    //     });

    //     $payload = [
    //         'page' => $page,
    //         'milestones' => $milestones,
    //         'tasks' => $tasks,
    //         'saleorder' => $tasks,
    //         'stats' => $this->statsWidget(),
    //         'tags' => $tags,
    //     ];

    //     //show the view
    //     return $payload;
    // }
    public function indexList()
    {
        //defaults
        $milestones = [];

        //get tasks
        $tasks = $this->taskrepo;
        $tasks = $this->taskrepo->search();
        //count rows
        $count = $tasks->total();

        //process for timers
        $this->processTasks($tasks);

        //apply some permissions
        if ($tasks) {
            foreach ($tasks as $task) {
                $this->applyPermissions($task);
            }
        }

        //basic page settings
        $page = $this->pageSettings('tasks', ['count' => $count]);

        //page setting for embedded view
        if (request('source') == 'ext') {
            $page = $this->pageSettings('ext', ['count' => $count]);
        }

        //get all tags (type: lead) - for filter panel
        $tags = $this->tagrepo->getByType('task');

        //get all milestones if viewing from project page
        if (request()->filled('taskresource_id') && request('taskresource_type') == 'project') {
            $milestones = \App\Models\Milestone::Where('milestone_projectid', request('taskresource_id'))->get();
        }

        // -------------------------
        // FETCH SALEORDERS + PURCHASE ORDERS
        // -------------------------
        $saleorderDataSet = DB::table('saleorder as s')
            ->leftJoin('purchase_order as p', 'p.id', '=', 's.po_id')
            ->select('s.*', 'p.po_no');
        if (Gate::allows('permission', ['3010'])) {
            // dd("hi");
            // Only fetch saleorders created by this user
            $saleorderDataSet->where('s.created_by', auth()->id());
        }

        $saleorderDataSet = $saleorderDataSet->get();

        // merge saleorder + po_no into tasks
        $tasks->getCollection()->transform(function ($task) use ($saleorderDataSet) {
            $extra = $saleorderDataSet->firstWhere('saleorder_no', $task->saleorder_number);

            if ($extra) {
                foreach ($extra as $key => $value) {
                    $task->$key = $value;
                }
            } else {
                // If no saleorder found, po_no will be null
                $task->po_no = null;
            }

            return $task;
        });

        $payload = [
            'page' => $page,
            'milestones' => $milestones,
            'tasks' => $tasks,
            'saleorder' => $tasks,
            'stats' => $this->statsWidget(),
            'tags' => $tags,
        ];

        return $payload;
    }
    /**
     * Display a listing of tasks
     * @return \Illuminate\Http\Response
     */
    public function indexKanban()
    {

        //get tasks
        $tasks = $this->taskrepo->search();


        //count rows
        $count = $tasks->total();

        //process for timers
        $this->processTasks($tasks);

        //apply some permissions
        if ($tasks) {
            foreach ($tasks as $task) {
                $this->applyPermissions($task);
            }
        }

        //defaults
        $milestones = [];

        $boards = $this->taskBoards();

        //basic page settings
        $page = $this->pageSettings('tasks', []);

        //page setting for embedded view
        if (request('source') == 'ext') {
            $page = $this->pageSettings('ext', []);
        }

        //get all tags (type: lead) - for filter panel
        $tags = $this->tagrepo->getByType('task');

        //get all milestones if viewing from project page (for use in filter panel)
        if (request()->filled('taskresource_id') && request('taskresource_type') == 'project') {
            $milestones = \App\Models\Milestone::Where('milestone_projectid', request('taskresource_id'))->get();
        }
        //reponse payload
        $payload = [
            'page' => $page,
            'boards' => $boards,
            'milestones' => $milestones,
            'stats' => $this->statsWidget(),
            'tags' => $tags,
            'tasks' => $tasks
        ];

        //show the view
        return $payload;
    }

    /**
     * process/group tasks into boards
     * @return object
     */
    private function taskBoards()
    {


        $list = [
            'Approval_from_Management' => [],
            'Draft' => [],
            'Accepted' => [],
            'Declined' => [],
            'Revised' => [],
            'Expired' => [],
        ];

        foreach ($list as $key => $value) {
            request()->merge([
                'filter_single_task_status' => $key,
                'query_type' => 'kanban',
            ]);

            //get tasks
            $tasks = $this->taskrepo->search();

            //count rows
            $count = $tasks->total();

            //process for timers
            $this->processTasks($tasks);

            //apply some permissions
            if ($tasks) {
                foreach ($tasks as $task) {
                    $this->applyPermissions($task);
                }
            }

            //initial loadmore button
            if ($tasks->currentPage() < $tasks->lastPage()) {
                $boards[$key]['load_more'] = '';
                $boards[$key]['load_more_url'] = loadMoreButtonUrl($tasks->currentPage() + 1, $key);
            } else {
                $boards[$key]['load_more'] = 'hidden';
                $boards[$key]['load_more_url'] = '';
            }

            $boards[$key]['name'] = $key;
            $boards[$key]['tasks'] = $tasks;
        }

        return $boards;
    }

    /**
     * Show the form for creating a new task
     * @param object CategoryRepository instance of the repository
     * @return \Illuminate\Http\Response
     */
    public function create(CategoryRepository $categoryrepo)
    {
        $selected_quotation_id = request('company_id');
        $quotation_details = null;

        if ($selected_quotation_id) {
            $quotation_details = DB::table('quotation')
                ->where('quotation_id', $selected_quotation_id)
                ->first();
        }
        //default
        $milestones = [];

        //page settings
        $page = $this->pageSettings('create');

        //get tags
        $tags = $this->tagrepo->getByType('task');

        //milestones
        if (request()->filled('taskresource_id') && request('taskresource_type') == 'project') {
            $milestones = \App\Models\Milestone::Where('milestone_projectid', request('taskresource_id'))->get();
        }

        //reponse payload

        $payload = [
            'page' => $page,
            'quotation_details' => $quotation_details,
            'tags' => $tags,
            'milestones' => $milestones,
            'stats' => $this->statsWidget(),
        ];

        //show the form
        return new CreateResponse($payload);
    }

    public function getDetails($id)
    {
        // Fetch the quotation details
        $quotation = DB::table('quotation')
            ->where('quotation_id', $id)
            ->first();

        // Fetch the products related to the quotation
        $products = DB::table('quotation_items')
            ->where('quotation_id', $id)
            ->get();

        $estimates = DB::table('estimates')
            ->where('bill_estimateid', $id)
            ->first();



        // Fetch the payment schedules
        $payment_schedules = DB::table('saleorder_payment_schedules')
            ->where('quotation_id', $id)->where('saleorder_id', null)
            ->get();

        // Fetch the customer details
        $customer = DB::table('clients')
            ->where('client_id', $quotation->customer_id)
            ->selectRaw('client_id, CONCAT(COALESCE(f_name,"")," ",COALESCE(client_company_name,"")) as full_name')
            ->first();

        // Fetch the company and client address details
        $company = DB::table('xin_companies')
            ->where('company_id', $quotation->quotation_for)
            ->select('address_1', 'city', 'state')
            ->first();

        $client = DB::table('billing_addresses')
            ->where('client_id', $quotation->customer_id)
            ->select('street as address', 'city', 'state')
            ->first();

        // Return all the data in the response
        return new SaleOrderDetailsResponse([
            'quotation' => $quotation,
            'customer' => $customer,
            'products' => $products,
            'payment_schedules' => $payment_schedules,
            'company' => $company,
            'client' => $client,
            'estimates' => $estimates
        ]);

    }


    public function changeStatus($id)
    {


        //get the estimate
        $estimate = DB::table('saleorders')->Where('task_id', $id)->first();
        //reponse payload
        $payload = [
            'estimate' => $estimate,
        ];

        //show the form
        return new ChangeStatusResponse($payload);
    }

    public function changeStatusUpdate($id)
    {
        // echo "12";die;
        if ($id) {

            $estimate = DB::table('estimates')->Where('bill_estimateid', $id)->first();
            $task = DB::table('saleorders')->Where('task_id', $id)->first();

            //update the estimate
            DB::table('saleorders')->Where('task_id', $id)->update(['task_status' => request('bill_status')]);
            // $task->save();
            DB::table('estimates')->Where('bill_estimateid', $id)->update(['bill_status' => 'new']);

            DB::table('saleorder')->Where('saleorder_no', $task->saleorder_number)->update(['status' => request('bill_status')]);
            // $estimate->save();

        } else {


            //validate the estimate exists
            $estimate = DB::table('estimates')->Where('bill_estimateid', request('iiid'))->first();
            $task = DB::table('saleorders')->Where('task_id', request('iiid'))->first();

            //update the estimate
            DB::table('saleorders')->Where('task_id', $id)->update(['task_status' => (request('bill_status') == "new") ? "Approval_from_Management" : request('bill_status')]);
            //$task->save();
            DB::table('estimates')->Where('bill_estimateid', $id)->update(['bill_status' => request('bill_status')]);

            DB::table('saleorder')->Where('saleorder_no', $task->saleorder_number)->update(['status' => request('bill_status')]);
            //$estimate->save();
        }
        //get refreshed estimate
        // $estimates = $this->estimaterepo->search(request('iiid'));

        // //reponse payload
        // $payload = [
        //     'estimates' => $estimates,
        //     'bill_estimateid' => request()->route('saleorder'),
        //     'stats' => $this->statsWidget(),
        // ];
        // // echo "gg";die;
        // //show the form
        // return new UpdateResponse($payload);
        return response()->json([
            'notification' => [
                'type' => 'success',
                'value' => 'Saleorder status updated successfully'
            ],
            'redirect_url' => url('/sale-order') // 👈 quotation index
        ]);
    }

    /**
     * Store a newly created task in storage.
     * @param object TaskStoreUpdate instance of the request validation object
     * @param object TaskAssignedRepository instance of the repository
     * @return \Illuminate\Http\Response
     */
    public function store(QuoAssignedRepository $assignedrepo)
    {
        // dd(request()->all());
        $validator = Validator::make(request()->all(), [
            'company_id' => 'required|numeric',
            'bill_clientid' => 'required|numeric',
            'q_title' => 'required|string',
            'sale_order_amount' => 'required|numeric|min:1',
            'bill_date' => 'required|date',
            'bill_expiry_date' => 'required|date',
            'payment_schedule_json' => 'required|string',
        ]);

        if ($validator->fails()) {
            $jsondata['notification'] = array('type' => 'error', 'value' => $validator->errors()->first());
            return response()->json($jsondata);
        }

        $paymentSchedules = json_decode(request('payment_schedule_json'), true);
        if (empty($paymentSchedules)) {
            $jsondata['notification'] = array('type' => 'error', 'value' => 'Please add payment schedule before submitting sale order.');
            return response()->json($jsondata);
        }

        $total = collect($paymentSchedules)->sum('amount');

        if ((float) $total !== (float) request('sale_order_amount')) {
            $jsondata['notification'] = array('type' => 'error', 'value' => 'Please Make sure payment schedule grand total amount always equal to sale order amount.');
            return response()->json($jsondata);
        }


        //get the last row (order by position - desc)
        if ($last = $this->taskmodel::orderBy('task_position', 'desc')->first()) {
            $position = $last->task_position + config('settings.db_position_increment');
        } else {
            //default position increment
            $position = config('settings.db_position_increment');
        }

        //create new record
        if (!$task_id = $this->taskrepo->create($position)) {
            abort(409);
        }


        //add tags
        $this->tagrepo->add('task', $task_id);

        /**
         * [client added task]
         *     - task will remain un-assigned
         * [team added task - with no assigning permission]
         *     - assigned to the user adding the task
         * [team added task - with assigning permission]
         *     - assign as per posted list (or none)
         * */
        if (auth()->user()->is_team) {
            if (auth()->user()->role->role_assign_tasks == 'no') {
                $assigned_users = $assignedrepo->add($task_id, auth()->id());
            } else {
                $assigned_users = $assignedrepo->add($task_id, '');
            }
        }


        //get the task object (friendly for rendering in blade template)
        $tasks = $this->taskrepo->search($task_id, ['apply_filters' => false]);
        $task = $tasks->first();

        // process task (timers)
        $this->processTask($task);

        //apply permissions
        $this->applyPermissions($task);

        /** ----------------------------------------------
         * record assignment events and send emails
         * ----------------------------------------------*/
        foreach ($assigned_users as $assigned_user_id) {
            if ($assigned_user = \App\Models\User::Where('id', $assigned_user_id)->first()) {

                $data = [
                    'event_creatorid' => auth()->id(),
                    'event_item' => 'assigned',
                    'event_item_id' => '',
                    'event_item_lang' => 'event_assigned_user_to_a_task',
                    'event_item_lang_alt' => 'event_assigned_user_to_a_task_alt',
                    'event_item_content' => __('lang.assigned'),
                    'event_item_content2' => $assigned_user_id,
                    'event_item_content3' => $assigned_user->first_name,
                    'event_parent_type' => 'task',
                    'event_parent_id' => $task->task_id,
                    'event_parent_title' => $task->task_title,
                    'event_show_item' => 'yes',
                    'event_show_in_timeline' => 'yes',
                    'event_clientid' => $task->task_clientid,
                    'eventresource_type' => 'project',
                    'eventresource_id' => $task->task_projectid,
                    'event_notification_category' => 'notifications_new_assignement',
                ];
                //record event
                if ($event_id = $this->eventrepo->create($data)) {
                    //record notification (skip the user creating this event)
                    if ($assigned_user_id != auth()->id()) {
                        $emailusers = $this->trackingrepo->recordEvent($data, [$assigned_user_id], $event_id);
                    }
                }

                /** ----------------------------------------------
                 * send email [assignment]
                 * ----------------------------------------------*/
                if ($assigned_user_id != auth()->id()) {
                    if ($assigned_user->notifications_new_assignement == 'yes_email') {
                        $mail = new \App\Mail\TaskAssignment($assigned_user, $data, $task);
                        $mail->build();
                    }
                }
            }
        }

        //counting rows
        $rows = $this->taskrepo->search();
        $count = $rows->total();


        //reponse payload
        $payload = [
            'tasks' => $tasks,
            'task' => $task,
            'count' => $count,
            'id' => $task_id,
            'stats' => $this->statsWidget(),
        ];

        //card view response
        if (auth()->user()->pref_view_tasks_layout == 'kanban') {
            request()->merge([
                'filter_task_status' => request('task_status')
            ]);
            if (request()->filled('taskresource_id')) {
                request()->merge([
                    'filter_task_projectid' => request('task_projectid'),
                ]);
            }
            //counting rows
            $rows = $this->taskrepo->search();
            //payload
            $board['tasks'] = $tasks;
            $payload['board'] = $board;
            $payload['count'] = $rows->total();
        }

        //process reponse
        return new StoreResponse($payload);
    }

    /**
     * Display the specified task
     * @param object TaskAssignedRepository instance of the repository
     * @param object ProjectAssignedRepository instance of the repository
     * @param object CommentRepository instance of the repository
     * @param object AttachmentRepository instance of the repository
     * @param object ChecklistRepository instance of the repository
     * @param int $id task id
     * @return \Illuminate\Http\Response
     */

    public function show($id)
    {

        // ✅ 1. Get Sale Order
        $saleorder = DB::table('saleorder')
            ->where('saleorder_id', $id)
            ->first();

        if (!$saleorder) {
            abort(404, 'Sale Order Not Found');
        }

        // ✅ 2. Get Sale Order Items
        $items = DB::table('saleorder_items')
            ->where('saleorder_id', $id)
            ->get();

        // ✅ 3. Get Customer
        $customer = DB::table('clients')
            ->where('client_id', $saleorder->customer_id)
            ->first();

        // ✅ 4. Attach Related Data
        $saleorder->items = $items;
        $saleorder->customer = $customer;

        // ✅ 5. Page Settings
        // 3. Page settings
        $page = $this->pageSettingsSaleorderDetails('sale-order', saleorder: (object) $saleorder);

        // 4. Which tab is active?
        $segment2 = request()->segment(2);

        $validTabs = ['products', 'billing', 'saleorder', 'overview', 'invoice', 'files', 'payment'];

        if (in_array($segment2, $validTabs)) {
            $active = $segment2;
        } else {
            $active = 'overview';
        }  // products, billing, quotation, etc.

        $page['active_tab'] = $active;
        //---test switch -----//
        switch ($active) {
            case 'products':
                $page['dynamic_url'] = url("/sale-order/products?saleorder_id=$id");
                $page['tabmenu_products'] = 'active';
                break;

            case 'billing':
                $page['dynamic_url'] = url("/sale-order/billing?saleorder_id=$id");
                $page['tabmenu_billing'] = 'active';
                break;

            case 'saleorder':
                $page['dynamic_url'] = url("/sale-order/saleorder?saleorder_id=$id");
                $page['tabmenu_saleorder'] = 'active';
                break;

            case 'invoice':
                $page['dynamic_url'] = url("/sale-order/invoice?saleorder_id=$id");
                $page['tabmenu_invoice'] = 'active';
                break;

            case 'files':
                $page['dynamic_url'] = url("/sale-order/files?saleorder_id=$id");
                $page['tabmenu_files'] = 'active';
                break;

            case 'payment':
                $page['dynamic_url'] = url("/sale-order/payment?saleorder_id=$id");
                $page['tabmenu_payment'] = 'active';
                break;
            case 'projects':
                $page['dynamic_url'] = url("/sale-order/projects?saleorder_id=$id");
                $page['tabmenu_projects'] = 'active';
                break;
            default:
                $page['dynamic_url'] = url("/sale-order/overview?saleorder_id=$id");
                $page['tabmenu_overview'] = 'active';
                break;
        }

        return new ShowResponse([
            'page' => $page,
            'saleorder' => $saleorder,
        ]);
    }

    private function pageSettingsSaleorderDetails($section = '', $saleorder = null)
    {
        $page = [
            'crumbs' => ['Sale Order Details'],
            'crumbs_special_class' => 'list-pages-crumbs',
            'page' => 'sale_order_details',
            'no_results_message' => __('lang.no_results_found'),

            // ✅ Menu Active States
            'mainmenu_sales' => 'active',
            'submenu_saleorders' => 'active',

            // ✅ Tabs
            'tabmenu_details' => 'active',

            'sidepanel_id' => 'sidepanel-filter-saleorders',
            'dynamic_search_url' => url('sale-order/search'),

            'add_button_classes' => 'hidden',
            'load_more_button_route' => 'sale-order',
            'source' => 'list',
        ];

        // ✅ Header Section
        if ($section === 'sale-order') {
            $page += [
                'meta_title' => 'Sale Order ' . $saleorder->saleorder_no,
                'heading' => 'Sale Order - ' . $saleorder->saleorder_no,
                'saleorder_id' => $saleorder->saleorder_id,
            ];
        }

        return $page;
    }

    // -------------------testing custome modal--------------------//

    public function customModalCreate(Request $request)
    {
        $type = $request->query('type', 'products'); // products|billing|shipping
        $saleorder_id = (int) $request->query('saleorder_id', 0);

        // Basic validation - we allow $quotation_id = 0 (for forms that don't require it)
        if (!$saleorder_id && in_array($type, ['products', 'billing', 'shipping'])) {
            // If you want to require id for products/billing/shipping, uncomment:
            return response()->json(['notification' => ['type' => 'error', 'value' => 'Missing saleorder id']], 422);
        }

        // prepare html for modal body from blade partials in pages/quo/modals/
        $html = '';
        switch ($type) {
            case 'products':
                $products = DB::table('product')->select('product_id', 'product_name', 'description', 'std_uom', 'sell_p')->get();
                $html = view('pages.saleorder.modals.products', compact('products', 'saleorder_id'))->render();
                break;

            case 'billing':

                $billing_id = (int) $request->query('record_id', 0);

                if ($billing_id > 0) {
                    // ----- EDIT MODE -----
                    $billing = DB::table('saleorder_billing_add')
                        ->where('billing_id', $billing_id)
                        ->first();

                    if (!$billing) {
                        return response()->json([
                            'notification' => ['type' => 'error', 'value' => 'Billing record not found'],
                        ], 422);
                    }
                } else {
                    // ----- ADD MODE -----
                    $billing = (object) [
                        'billing_id' => 0,
                        'saleorder_id' => $saleorder_id,
                        'name' => '',
                        'email' => '',
                        'phone' => '',
                        'address' => '',
                        'city' => '',
                        'state' => '',
                        'pincode' => '',
                        'country' => ''
                    ];
                }

                $html = view('pages.saleorder.modals.billing', compact('billing'))->render();
                break;

            case 'shipping':

                $shipping_id = intval($request->query('record_id', 0));

                if ($shipping_id > 0) {
                    // EDIT MODE → load specific row
                    $shipping = DB::table('saleorder_shipping_add')
                        ->where('shipping_id', $shipping_id)
                        ->first();
                } else {
                    // ADD MODE → load empty form, DO NOT auto insert!
                    $shipping = (object) [
                        'shipping_id' => 0,
                        'saleorder_id' => $saleorder_id,
                        'name' => '',
                        'email' => '',
                        'phone' => '',
                        'address' => '',
                        'city' => '',
                        'state' => '',
                        'pincode' => '',
                        'country' => '',
                    ];
                }

                $billingList = DB::table('saleorder_billing_add')->where('saleorder_id', $saleorder_id)->get();
                $html = view('pages.saleorder.modals.shipping', compact('shipping', 'billingList'))->render();
                break;

            case 'invoice':

                $invoice_id = (int) $request->query('record_id', 0);

                // quotation products (for auto load)
                $products = DB::table('saleorder_items')
                    ->where('saleorder_id', $saleorder_id)
                    ->get();

                // payment terms
                $paymentTerms = DB::table('xin_payment_term')->get();

                if ($invoice_id > 0) {
                    $invoice = DB::table('invoices')->where('bill_invoiceid', $invoice_id)->first();

                    // load existing invoice items
                    $invoiceItems = DB::table('invoice_items')
                        ->where('bill_invoiceid', $invoice_id)
                        ->get();
                } else {
                    $invoice = (object) [
                        'bill_invoiceid' => 0,
                        'saleorder_id' => $saleorder_id,
                        'bill_date' => '',
                        'bill_due_date' => '',
                        'bill_subtotal' => 0,
                        'bill_tax_total_amount' => 0,
                        'bill_final_amount' => 0,
                        'bill_status' => 'draft',
                        'bill_terms' => '',
                        'bill_notes' => '',
                    ];
                    $invoiceItems = collect();
                }

                $html = view(
                    'pages.saleorder.modals.invoice',
                    compact('invoice', 'products', 'paymentTerms', 'invoiceItems')
                )->render();

                break;


            case 'files':
                $quotation_id = (int) $request->query('saleorder_id', 0);

                // existing files for this quotation
                $filesList = DB::table('saleorder_files')
                    ->where('saleorder_id', $saleorder_id)
                    ->orderBy('created_at', 'desc')
                    ->get();

                $html = view('pages.saleorder.modals.files', compact('saleorder_id', 'filesList'))->render();
                break;



            default:
                return response()->json(['notification' => ['type' => 'error', 'value' => 'Unknown modal type']], 422);
        }

        $jsondata['dom_html'][] = [
            'selector' => '#customModalBody',
            'action' => 'replace',
            'value' => $html,
        ];
        $jsondata['dom_visibility'][] = [
            'selector' => '#customModalFooter',
            'action' => 'show'
        ];

        // we will use our own JS initializer NXCustomModalInit
        $jsondata['postrun_functions'][] = ['value' => 'NXCustomModalInit'];
        $jsondata['postrun_functions'][] = [
            'value' => 'NXSaleorderProductManage',
        ];

        // --------------------
        // MODAL TITLE
        // --------------------
        $isEdit = ($request->query('record_id', 0) > 0);

        $titleMap = [
            'products' => 'Product',
            'billing' => 'Billing Address',
            'shipping' => 'Shipping Address',
            'invoice' => 'Invoice',
            'files' => 'File',
        ];

        $baseTitle = $titleMap[$type] ?? 'Item';

        $jsondata['modal_title'] = ($isEdit ? 'Edit ' : 'Add ') . $baseTitle;

        return response()->json($jsondata);
    }
    public function deleteProduct(Request $request)
    {
        $id = intval($request->id);

        DB::table('saleorder_items')->where('id', $id)->delete();

        return response()->json([
            'notification' => ['type' => 'success', 'value' => 'Product deleted successfully']
        ]);
    }

    public function customModalStore(Request $request)
    {
        $type = $request->input('type', 'products');

        if ($type === 'products') {
            $request->validate([
                'products_json' => 'required',
            ]);
            $quotation_id = intval($request->input('quotation_id', 0));
            $products_json = $request->input('products_json', '[]');
            $items = json_decode($products_json, true);

            if (!is_array($items) || !$quotation_id) {
                return response()->json(['notification' => ['type' => 'error', 'value' => 'Invalid data']], 422);
            }

            foreach ($items as $it) {
                DB::table('quotation_items')->insert([
                    'quotation_id' => $quotation_id,
                    'product_id' => $it['product_id'] ?? null,
                    'product_name' => $it['product_name'] ?? null,
                    'product_description' => $it['description'] ?? null,
                    'uom' => $it['uom'] ?? null,
                    'unit_price' => $it['unit_price'] ?? 0,
                    'quantity' => $it['qty'] ?? 0,
                    'total_price' => $it['total'] ?? 0,
                    'created_at' => now(),
                    'updated_at' => now()
                ]);
            }

            // re-render products tab html and return to client in same dom_html array shape
            $items = DB::table('quotation_items')->where('quotation_id', $quotation_id)->get();
            $html = view('pages.quo.tabs.products', compact('items'))->render();

            $jsondata['dom_html'][] = [
                'selector' => '#embed-content-container',
                'action' => 'replace',
                'value' => $html
            ];

            $jsondata['notification'] = ['type' => 'success', 'value' => 'Products added'];
            $jsondata['postrun_functions'][] = ['value' => 'NXSaleorderProductManage']; // re-init product js if needed

            return response()->json($jsondata);
        }

        if ($type === 'billing') {
            $request->validate([
                'name' => 'required',
                'email' => 'required|email',
                'phone' => 'required',
                'address' => 'required',
                'city' => 'required',
                'state' => 'required',
                'pincode' => 'required',
                'country' => 'required'
            ]);

            $billing_id = intval($request->input('billing_id', 0));
            $quotation_id = intval($request->input('quotation_id', 0));
            // dd($billing_id,$quotation_id);
            $data = $request->only(['quotation_id', 'name', 'email', 'phone', 'address', 'city', 'state', 'pincode', 'country']);
            $data['updated_at'] = now();

            if ($billing_id > 0) {
                // ----- UPDATE MODE -----
                DB::table('quotation_billing_add')
                    ->where('billing_id', $billing_id)
                    ->update($data);
            } else {
                // ----- INSERT MODE -----
                $data['quotation_id'] = $quotation_id;
                $data['created_at'] = now();

                $billing_id = DB::table('quotation_billing_add')->insertGetId($data);
            }

            // Rebuild Billing Tab
            $billingList = DB::table('quotation_billing_add')
                ->where('quotation_id', $quotation_id)
                ->get();

            $html = view('pages.quo.tabs.billing', compact('billingList'))->render();

            return response()->json([
                'dom_html' => [
                    [
                        'selector' => '#embed-content-container',
                        'action' => 'replace',
                        'value' => $html
                    ]
                ],
                'notification' => ['type' => 'success', 'value' => 'Billing saved'],
                'postrun_functions' => [['value' => 'NXBillingManage']],
            ]);
        }

        if ($type === 'shipping') {
            $request->validate([
                'name' => 'required',
                'email' => 'required|email',
                'phone' => 'required',
                'address' => 'required',
                'city' => 'required',
                'state' => 'required',
                'pincode' => 'required',
                'country' => 'required'
            ]);
            $shipping_id = intval($request->input('shipping_id', 0));
            $quotation_id = intval($request->input('quotation_id', 0));

            $data = $request->only(['quotation_id', 'name', 'email', 'phone', 'address', 'city', 'state', 'pincode', 'country']);
            $data['updated_at'] = now();

            if ($shipping_id == 0) {
                // ADD MODE → insert
                $data['quotation_id'] = $quotation_id;
                $data['created_at'] = now();

                $shipping_id = DB::table('quotation_shipping_add')->insertGetId($data);
            } else {
                // EDIT MODE → update
                DB::table('quotation_shipping_add')
                    ->where('shipping_id', $shipping_id)
                    ->update($data);
            }

            // reload shipping tab
            $shipping = DB::table('quotation_shipping_add')->where('quotation_id', $quotation_id)->get();
            $html = view('pages.quo.tabs.shipping', compact('shipping'))->render();

            return response()->json([
                'dom_html' => [
                    [
                        'selector' => '#embed-content-container',
                        'action' => 'replace',
                        'value' => $html
                    ]
                ],
                'notification' => ['type' => 'success', 'value' => 'Shipping saved'],
                'postrun_functions' => [['value' => 'NXShippingManage']]
            ]);
        }

        if ($type === 'invoice') {
            $request->validate([
                'quotation_id_modal' => 'required|integer|min:1',
                'invoice_title' => 'required|string|max:255',
                'invoice_date' => 'required|date',
                'invoice_due_date' => 'required|date',
                'bill_status' => 'required',
                'products_json' => 'required',
                'subtotal' => 'required|numeric|min:0',
                'total_amount' => 'required|numeric|min:0',
            ]);


            $invoice_id = (int) $request->invoice_id_modal;
            $quotation_id = (int) $request->quotation_id_modal;

            $quotation = DB::table('quotation')->where('quotation_id', $quotation_id)->first();

            if (!$quotation) {
                return response()->json([
                    'notification' => [
                        'type' => 'error',
                        'value' => 'Invalid quotation. Please reload the page.'
                    ]
                ], 422);
            }

            DB::beginTransaction();

            try {

                $invoiceData = [
                    'quotation_id' => $quotation_id,
                    'quotation_no' => $quotation->quotation_no ?? null,
                    'bill_clientid' => $quotation->customer_id ?? 0,
                    'bill_creatorid' => auth()->id(),

                    'bill_date' => $request->invoice_date,
                    'bill_due_date' => $request->invoice_due_date,

                    'bill_subtotal' => $request->subtotal,
                    'bill_tax_total_amount' => $request->gst_amount ?? 0,
                    'bill_final_amount' => $request->total_amount,

                    'bill_terms' => $request->payment_term,
                    'bill_notes' => $request->invoice_title,

                    'bill_status' => $request->bill_status,
                    'bill_type' => 'invoice',
                    'bill_visibility' => 'visible',
                    'bill_updated' => now(),
                ];

                if ($invoice_id > 0) {
                    DB::table('invoices')->where('bill_invoiceid', $invoice_id)->update($invoiceData);

                    // clear old items
                    DB::table('invoice_items')->where('bill_invoiceid', $invoice_id)->delete();
                } else {
                    $invoiceData['bill_created'] = now();
                    $invoice_id = DB::table('invoices')->insertGetId($invoiceData);
                }

                $items = json_decode($request->products_json, true);

                foreach ($items as $item) {
                    DB::table('invoice_items')->insert([
                        'bill_invoiceid' => $invoice_id,
                        'product_id' => $item['product_id'],
                        'product_name' => $item['product_name'],
                        'product_description' => $item['description'],
                        'uom' => $item['uom'],
                        'unit_price' => $item['unit_price'],
                        'quantity' => $item['qty'],
                        'created_at' => now(),
                        'updated_at' => now(),
                    ]);
                }

                DB::commit();
            } catch (\Exception $e) {
                DB::rollBack();
                throw $e;
            }
            $invoices = DB::table('invoices')
                ->where('quotation_id', $quotation_id)
                ->get();

            $html = view('pages.quo.tabs.invoice', compact('invoices'))->render();

            return response()->json([
                'dom_html' => [
                    [
                        'selector' => '#embed-content-container',
                        'action' => 'replace',
                        'value' => $html
                    ]
                ],
                'notification' => [
                    'type' => 'success',
                    'value' => 'Invoice saved successfully'
                ],
                'postrun_functions' => [['value' => 'NXInvoiceManage']],
            ]);
        }

        if ($type === 'files') {

            $request->validate([
                'files.*' => 'required|mimes:jpg,jpeg,png,pdf|max:5120',
            ]);

            $quotation_id = intval($request->input('quotation_id', 0));

            if (!$quotation_id) {
                return response()->json(['notification' => ['type' => 'error', 'value' => 'Invalid quotation id']], 422);
            }

            $uploadedAny = false;
            $stored = [];

            if ($request->hasFile('files')) {
                $files = $request->file('files');
                foreach ($files as $file) {
                    if (!$file->isValid())
                        continue;

                    $filename = time() . '_' . preg_replace('/[^A-Za-z0-9.\-_]/', '_', $file->getClientOriginalName());
                    $path = $file->storeAs("quotation_files/quotation_id_{$quotation_id}_docs", $filename, 'public');

                    $id = DB::table('quotation_files')->insertGetId([
                        'quotation_id' => $quotation_id,
                        'file_name' => $filename,
                        'file_path' => $path,
                        'mime_type' => $file->getClientMimeType(),
                        'file_size' => $file->getSize(),
                        'uploaded_by' => auth()->id() ?? null,
                        'created_at' => now(),
                        'updated_at' => now(),
                    ]);

                    $stored[] = ['id' => $id, 'file_name' => $filename, 'file_path' => $path];
                    $uploadedAny = true;
                }
            }

            if (!$uploadedAny) {
                return response()->json(['notification' => ['type' => 'error', 'value' => 'No files uploaded']], 422);
            }

            // reload files tab view
            $files = DB::table('quotation_files')->where('quotation_id', $quotation_id)->orderBy('created_at', 'desc')->get();
            $html = view('pages.quo.tabs.files', compact('files'))->render();

            return response()->json([
                'dom_html' => [
                    [
                        'selector' => '#embed-content-container',
                        'action' => 'replace',
                        'value' => $html
                    ]
                ],
                'notification' => ['type' => 'success', 'value' => 'Files uploaded'],
                'postrun_functions' => [['value' => 'ReloadFilesTab']]
            ]);
        }



        return response()->json(['notification' => ['type' => 'error', 'value' => 'Unknown type']], 422);
    }


    //--------------------testing custome modal -------------------------------//

    public function getAddressDetails(Request $request)
    {
        $company = DB::table('xin_companies')
            ->where('company_id', $request->company_id)
            ->select('address_1', 'city', 'state')
            ->first();

        $client = DB::table('billing_addresses')
            ->where('client_id', $request->client_id)
            ->select(
                'street as address',
                'city as city',
                'state as state'
            )
            ->first();

        return response()->json([
            'company' => $company,
            'client' => $client,
        ]);
    }
    public function getAddressDetailsS(Request $request)
    {
        $company = DB::table('xin_companies')
            ->where('company_id', $request->company_id)
            ->select('address_1', 'city', 'state')
            ->first();

        $client = DB::table('billing_addresses')
            ->where('client_id', $request->client_id)
            ->select(
                'street as address',
                'city as city',
                'state as state'
            )
            ->first();

        return response()->json([
            'company' => $company,
            'client' => $client,
        ]);
    }
    public function overview()
    {
        $id = request('saleorder_id');
        $quotation = DB::table('saleorder')->where('saleorder_id', $id)->first();
        if (!$quotation)
            abort(404);

        $items = DB::table('saleorder_items')
            ->where('saleorder_id', $id)
            ->get();

        $customer = DB::table('clients')
            ->where('client_id', $quotation->customer_id)
            ->first();
        $billingAddress = DB::table('saleorder_billing_add')->where('saleorder_id', $id)
            //  ->where('default_b', 1)
            ->first();

        // 5. Fetch the shipping address for this quotation
        $shippingAddress = DB::table('saleorder_shipping_add')->where('saleorder_id', $id)
            // ->where('default_b', 1)
            ->first();
        $html = view(
            'pages.saleorder.tabs.overview',
            compact([
                'quotation',
                'items',
                'customer',
                'billingAddress',
                'shippingAddress'
            ])
        )->render();

        $jsondata['dom_html'][] = [
            'selector' => '#embed-content-container',
            'action' => 'replace',
            'value' => $html
        ];

        $jsondata['postrun'] = [
            'function' => 'nxAjaxUxRequest'
        ];

        return response()->json($jsondata);
    }

    // public function products()
    // {
    //     $id = request('saleorder_id');

    //     // Get sale order items
    //     $items = DB::table('saleorder_items')
    //         ->where('saleorder_id', $id)
    //         ->get();

    //     if (!$items) {
    //         abort(404);
    //     }

    //     // Render products tab view
    //     $html = view(
    //         'pages.saleorder.tabs.products',
    //         compact('items')
    //     )->render();

    //     // Prepare JSON response
    //     $jsondata['dom_html'][] = [
    //         'selector' => '#embed-content-container',
    //         'action'   => 'replace',
    //         'value'    => $html,
    //     ];

    //     // Important → allow NX to initialize JS
    //     $jsondata['postrun'] = [
    //         'function' => 'nxAjaxUxRequest'
    //     ];

    //     return response()->json($jsondata);
    // }
    public function products()
    {
        $saleorderId = request('saleorder_id');

        if (!$saleorderId) {
            abort(404);
        }

        // Fetch sale order items
        $items = DB::table('saleorder_items')->where('saleorder_id', $saleorderId)->get();

        /* --------------------------------------------
           HANDLE EMPTY ITEMS (same logic as QUOTATION)
        ---------------------------------------------*/
        if ($items->isEmpty()) {

            $summary = [
                'subtotal' => 0,
                'cgst' => 0,
                'sgst' => 0,
                'igst' => 0,
                'grand_total' => 0,
                'tax_type' => null,
            ];

            $html = view('pages.saleorder.tabs.products', compact('items', 'summary'))->render();

            return response()->json([
                'dom_html' => [
                    [
                        'selector' => '#embed-content-container',
                        'action' => 'replace',
                        'value' => $html,
                    ]
                ],
                'postrun' => ['function' => 'nxAjaxUxRequest']
            ]);
        }

        /* ------------------------------
           FETCH SALE ORDER & STATES
        ------------------------------ */
        $saleorder = DB::table('saleorder')->where('saleorder_id', $saleorderId)->first();

        // company_id = sale order for-company
        $companyState = DB::table('xin_companies')
            ->where('company_id', $saleorder->saleorder_for)
            ->value('state');

        // customer billing state
        $clientState = DB::table('billing_addresses')
            ->where('client_id', $saleorder->customer_id)
            ->value('state');

        // Same tax logic as quotation
        $taxType = strcasecmp(trim($companyState), trim($clientState)) === 0
            ? 'CGST_SGST'
            : 'IGST';

        /* ------------------------------
           CALCULATIONS
        ------------------------------ */
        $subtotal = 0;
        $totalGst = 0;

        foreach ($items as $item) {
            $itemGst = round($item->gst_amount, 2);
            $subtotal += $item->unit_price * $item->quantity;
            $totalGst += $itemGst;
        }

        // GST breakup
        $cgst = $sgst = $igst = 0;

        if ($taxType === 'CGST_SGST') {
            $cgst = round($totalGst / 2, 2);
            $sgst = round($totalGst / 2, 2);
        } else {
            $igst = round($totalGst, 2);
        }

        $grandTotal = round($subtotal + $totalGst, 2);

        /* ------------------------------
           SUMMARY ARRAY
        ------------------------------ */
        $summary = [
            'subtotal' => round($subtotal, 2),
            'cgst' => $cgst,
            'sgst' => $sgst,
            'igst' => $igst,
            'grand_total' => $grandTotal,
            'tax_type' => $taxType,
        ];

        /* ------------------------------
           RENDER VIEW
        ------------------------------ */
        $html = view('pages.saleorder.tabs.products', compact('items', 'summary'))->render();

        return response()->json([
            'dom_html' => [
                [
                    'selector' => '#embed-content-container',
                    'action' => 'replace',
                    'value' => $html,
                ]
            ],
            'postrun' => ['function' => 'nxAjaxUxRequest']
        ]);
    }

    public function updateProduct(Request $request)
    {
        try {

            // Validate incoming request
            $validated = $request->validate([
                'id' => 'required|exists:saleorder_items,id',
                'quantity' => 'required|numeric|min:1',
                'rate' => 'required|numeric|min:0',
                'total_price' => 'required|numeric|min:0',
                'uom' => 'required|string|max:10',
            ]);

            $id = $request->id;
            $quantity = (float) $request->quantity;
            $rate = (float) $request->rate;
            $uom = $request->uom;
            $total_price = (float) $request->total_price;

            // Fetch item
            $item = DB::table('saleorder_items')->where('id', $id)->first();
            if (!$item) {
                return response()->json([
                    'notification' => [
                        'type' => 'error',
                        'value' => 'Sale order item not found.',
                    ],
                ]);
            }

            $saleorder_id = $item->saleorder_id;
            $gst_percent = $item->gst_percent;

            $gst_amount = ($total_price * $gst_percent) / 100;
            $row_total = $total_price + $gst_amount;

            DB::table('saleorder_items')->where('id', $id)->update([
                'quantity' => $quantity,
                'unit_price' => $rate,
                'uom' => $uom,
                'gst_amount' => $gst_amount,
                'row_total' => $row_total,
                'total_price' => $total_price,
                'updated_at' => now(),
            ]);

            $items = DB::table('saleorder_items')
                ->where('saleorder_id', $saleorder_id)
                ->get();

            $total_row_total = $items->sum('row_total');
            $total_gst_amount = $items->sum('gst_amount');
            $subtotal_amount = $total_row_total - $total_gst_amount;

            DB::table('saleorder')
                ->where('saleorder_id', $saleorder_id)
                ->update([
                    'saleorder_amount' => $total_row_total,
                    'subtotal_amount' => $subtotal_amount,
                    'gst_value' => $total_gst_amount
                ]);

            return response()->json([
                'notification' => [
                    'type' => 'success',
                    'value' => 'Product updated successfully',
                ],
            ]);

        } catch (\Exception $e) {

            // IMPORTANT: Return error message for debugging
            return response()->json([
                'notification' => [
                    'type' => 'error',
                    'value' => 'Debug Error: ' . $e->getMessage(),
                ],
                'line' => $e->getLine(),        // optional
                'file' => $e->getFile(),        // optional
            ]);
        }
    }

    public function quotationTab()
    {
        $id = request('saleorder_id');
        if (!$id)
            abort(404);

        $quotation = DB::table('saleorder')->where('saleorder_id', $id)->first();
        if (!$quotation)
            abort(404);

        // Render the quotation tab blade (see blade below)
        $html = view('pages.saleorder.tabs.quotation', compact('quotation'))->render();

        $jsondata['dom_html'][] = [
            'selector' => '#embed-content-container',
            'action' => 'replace',
            'value' => $html,
        ];

        // Ask NX to run our JS initializer
        $jsondata['postrun_functions'][] = [
            'value' => 'NXSaleorderInlineEdit',
        ];

        return response()->json($jsondata);
    }
    public function updateSaleField(Request $request)
    {
        $data = $request->only(['saleorder_id', 'field', 'value']);

        // Editable whitelist (Sale Order fields)
        $allowed = [
            'saleorder_amount',
            'project_name',
            'project_s_add',
            'pic_name',
            'pic_email',
            'pic_phone',
            'so_notes',
            'so_title',
            'total_item_amount',
            'is_gst_inclusive',
            'gst',
            'scope',
            'terms_conditions'
        ];

        $validator = Validator::make($data, [
            'saleorder_id' => 'required|integer',
            'field' => 'required|string|in:' . implode(',', $allowed),
            'value' => 'nullable',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'notification' => ['type' => 'error', 'value' => 'Invalid input'],
            ], 422);
        }

        $field = $data['field'];
        $id = (int) $data['saleorder_id'];
        $value = $data['value'];

        // Numeric fields sanitization
        if (in_array($field, ['saleorder_amount', 'total_item_amount', 'gst'])) {
            $value = str_replace([',', '₹', '$'], '', trim($value));
            if (!is_numeric($value)) {
                return response()->json([
                    'notification' => ['type' => 'error', 'value' => 'Value must be numeric']
                ], 422);
            }
        }

        // Update DB
        $updated = DB::table('saleorder')
            ->where('saleorder_id', $id)
            ->update([
                $field => $value,
                'modified_datetime' => now(),
            ]);

        // Create formatted display value
        $displayValue = $value;

        // Format numeric
        if (in_array($field, ['saleorder_amount', 'total_item_amount', 'gst'])) {
            $displayValue = '₹' . number_format((float) $value, 2);
        }

        // CKEditor fields formatting
        if (in_array($field, ['so_notes', 'terms_conditions'])) {
            $displayValue = nl2br(e(strip_tags($value)));
        }

        // scope — plain text, no nl2br
        if ($field === 'scope') {
            $displayValue = strip_tags($value);
        }

        // Default escape
        if (!in_array($field, ['so_notes', 'terms_conditions', 'scope'])) {
            $displayValue = e($displayValue);
        }

        $jsondata['dom_html'][] = [
            'selector' => '#sale_field_' . $field,
            'action' => 'replace',
            'value' => $displayValue,
        ];

        $jsondata['notification'] = [
            'type' => 'success',
            'value' => 'Sale Order updated',
        ];

        $jsondata['postrun_functions'][] = [
            'value' => 'NXSaleOrderInlineEdit'
        ];

        return response()->json($jsondata);
    }

    // public function billingTab()
    // {
    //     $saleorder_id = request('saleorder_id');
    //     if (!$saleorder_id) abort(404);
    //     $quotation = DB::table('saleorder')->where('saleorder_id', $saleorder_id)->first();
    //     $quotation_id = $quotation->quotation_id;
    //     // Fetch all billing rows for this quotation
    //     $billingList = DB::table('quotation_billing_add')
    //         ->where('quotation_id', $quotation_id)
    //         ->get();

    //     // Render table view
    //     $html = view('pages.saleorder.tabs.billing', compact('billingList'))->render();

    //     $jsondata['dom_html'][] = [
    //         'selector' => '#embed-content-container',
    //         'action'   => 'replace',
    //         'value'    => $html
    //     ];

    //     $jsondata['postrun_functions'][] = [
    //         'value' => 'NXBillingManage',
    //     ];

    //     return response()->json($jsondata);
    // }

    // public function shippingTab()
    // {
    //     $saleorder_id = request('saleorder_id');
    //     if (!$saleorder_id) abort(404);
    //     $quotation = DB::table('saleorder')->where('saleorder_id', $saleorder_id)->first();
    //     $quotation_id = $quotation->quotation_id;
    //     // Fetch all billing rows for this quotation
    //     $shipping = DB::table('quotation_shipping_add')
    //         ->where('quotation_id', $quotation_id)
    //         ->get();

    //     // Render table view
    //     $html = view('pages.saleorder.tabs.shipping', compact('shipping'))->render();

    //     $jsondata['dom_html'][] = [
    //         'selector' => '#embed-content-container',
    //         'action'   => 'replace',
    //         'value'    => $html
    //     ];

    //     $jsondata['postrun_functions'][] = [
    //         'value' => 'NXBillingManage',
    //     ];

    //     return response()->json($jsondata);
    // }
    public function billingTab()
    {
        $saleorder_id = request('saleorder_id');
        if (!$saleorder_id)
            abort(404);

        // Fetch billing rows belonging to this saleorder, NOT quotation
        $billingList = DB::table('saleorder_billing_add')
            ->where('saleorder_id', $saleorder_id)
            ->get();

        $html = view('pages.saleorder.tabs.billing', compact('billingList'))->render();

        return response()->json([
            'dom_html' => [
                [
                    'selector' => '#embed-content-container',
                    'action' => 'replace',
                    'value' => $html
                ]
            ],
            'postrun_functions' => [
                [
                    'value' => 'NXBillingManage',
                ]
            ]
        ]);
    }
    public function shippingTab()
    {
        $saleorder_id = request('saleorder_id');
        if (!$saleorder_id)
            abort(404);

        // Fetch shipping rows belonging to this saleorder
        $shipping = DB::table('saleorder_shipping_add')
            ->where('saleorder_id', $saleorder_id)
            ->get();

        $html = view('pages.saleorder.tabs.shipping', compact('shipping'))->render();

        return response()->json([
            'dom_html' => [
                [
                    'selector' => '#embed-content-container',
                    'action' => 'replace',
                    'value' => $html
                ]
            ],
            'postrun_functions' => [
                [
                    'value' => 'NXShippingManage',
                ]
            ]
        ]);
    }
    public function deleteBilling(Request $request)
    {
        $id = $request->id;

        DB::table('saleorder_billing_add')->where('billing_id', $id)->delete();

        return response()->json([
            'notification' => ['type' => 'success', 'value' => 'Billing address deleted'],
            'postrun_functions' => [['value' => 'ReloadBillingTab']],
        ]);
    }
    public function deleteShipping(Request $request)
    {
        $id = $request->id;

        DB::table('saleorder_shipping_add')->where('shipping_id', $id)->delete();

        return response()->json([
            'notification' => ['type' => 'success', 'value' => 'Shipping address deleted'],
            'postrun_functions' => [['value' => 'ReloadShippingTab']],
        ]);
    }

    public function DefatAddressSB(Request $request)
    {
        // Validate input
        $validated = $request->validate([
            'billing_id' => 'required|exists:saleorder_billing_add,billing_id',
            'saleorder_id' => 'required|exists:saleorder,saleorder_id',
        ]);

        $billingId = $request->billing_id;
        $saleorderId = $request->saleorder_id;

        // Reset all billing addresses for this saleorder
        DB::table('saleorder_billing_add')
            ->where('saleorder_id', $saleorderId)
            ->update(['default_b' => null]);

        // Make selected billing address default
        DB::table('saleorder_billing_add')
            ->where('billing_id', $billingId)
            ->update(['default_b' => 1]);

        return response()->json([
            'success' => true,
        ]);
    }
    public function DefatAddressSS(Request $request)
    {
        \Log::info('Sales Shipping Request:', $request->all());

        // Validate input
        $validated = $request->validate([
            'shipping_id' => 'required|exists:saleorder_shipping_add,shipping_id',
            'saleorder_id' => 'required|exists:saleorder,saleorder_id',
        ]);

        $shippingId = $request->shipping_id;
        $saleorderId = $request->saleorder_id;

        // Reset all shipping addresses for this saleorder
        DB::table('saleorder_shipping_add')
            ->where('saleorder_id', $saleorderId)
            ->update(['default_b' => null]);

        // Set this shipping address as default
        DB::table('saleorder_shipping_add')
            ->where('shipping_id', $shippingId)
            ->update(['default_b' => 1]);

        return response()->json([
            'success' => true,
        ]);
    }


    public function invoiceTab()
    {
        $saleorder_id = request('saleorder_id');
        if (!$saleorder_id)
            abort(404);

        $quotation = DB::table('saleorder')->where('saleorder_id', $saleorder_id)->first();
        // $quotation_id = $quotation->quotation_id;

        $invoices = DB::table('finance_invoice')
            ->select('finance_invoice.*', 'invoice_id as bill_invoiceid')
            ->where('saleorder_id', $saleorder_id)
            ->get();

        $html = view('pages.saleorder.tabs.invoice', compact('invoices'))->render();

        return response()->json([
            "dom_html" => [
                [
                    "selector" => "#embed-content-container",
                    "action" => "replace",
                    "value" => $html
                ]
            ],
            "postrun_functions" => [["value" => "NXInvoiceManage"]],
        ]);
    }
    public function pdfPreview($id, Request $request)
    {
        // 1. Load quotation
        $saleorder = DB::table('saleorder')->where('saleorder_id', $id)->first();
        if (!$saleorder) {
            return response()->json(['notification' => ['type' => 'error', 'value' => 'saleorder not found']], 404);
        }

        // 2. Items
        $items = DB::table('saleorder_items')->where('saleorder_id', $id)->get();

        // 3. Billing and Shipping (may be multiple; show all)
        $billingAddresses = DB::table('saleorder_billing_add')->where('saleorder_id', $id)->get();

        $shippingAddresses = DB::table('saleorder_shipping_add')->where('saleorder_id', $id)->get();

        // 4. Company info (take first or company_id from saleorder_for if stored)
        $company = DB::table('xin_companies')->first();

        // 5. Quo statuses from quos table matching saleorder_no(s)
        $quo_number = $saleorder->saleorder_no ?? null;
        $statuses = [];
        if ($quo_number) {
            $statuses = DB::table('saleorders')->where('quo_number', $quo_number)->pluck('task_status')->toArray();
        }

        // 6. Calculations: subtotal, gst checks
        $subtotal = 0.0;
        foreach ($items as $it) {
            $subtotal += (float) ($it->total_price ?? 0);
        }

        $is_gst_inclusive = strtolower($saleorder->is_gst_inclusive ?? 'no');
        $gst_value = (float) ($saleorder->gst_value ?? 0);
        $show_gst = $is_gst_inclusive === 'no' && $gst_value > 0;

        // 7. Render preview view
        $html = view('pages.saleorder.pdf.preview', [
            'quotation' => $saleorder,
            'items' => $items,
            'billingAddresses' => $billingAddresses,
            'shippingAddresses' => $shippingAddresses,
            'company' => $company,
            'statuses' => $statuses,
            'subtotal' => $subtotal,
            'show_gst' => $show_gst,
            'gst_value' => $gst_value,
        ])->render();

        // return wrapped into NX-style dom_html so your existing JS can inject
        return response()->json([
            'dom_html' => [
                [
                    'selector' => '#embed-content-container',
                    'action' => 'replace',
                    'value' => $html,
                ],
            ],
        ]);
    }
    public function pdfDownload($id, Request $request)
    {
        $saleorder = DB::table('saleorder')->where('saleorder_id', $id)->first();
        if (!$saleorder) {
            abort(404, 'saleorder not found');
        }

        $items = DB::table('saleorder_items')->where('saleorder_id', $id)->get();
        $billingAddresses = DB::table('saleorder_billing_add')->where('saleorder_id', $id)->get();
        $shippingAddresses = DB::table('saleorder_shipping_add')->where('saleorder_id', $id)->get();
        $company = DB::table('xin_companies')->first();

        $quo_number = $saleorder->saleorder_no ?? null;
        $statuses = [];
        // if ($quo_number) {
        //     $statuses = DB::table('saleorder')->where('quo_number', $quo_number)->pluck('task_status')->toArray();
        // }

        $subtotal = 0.0;
        foreach ($items as $it) {
            $subtotal += (float) ($it->total_price ?? 0);
        }
        $is_gst_inclusive = strtolower($saleorder->is_gst_inclusive ?? 'no');
        $gst_value = (float) ($saleorder->gst_value ?? 0);
        $show_gst = $is_gst_inclusive === 'no' && $gst_value > 0;

        $viewData = [
            'quotation' => $saleorder,
            'items' => $items,
            'billingAddresses' => $billingAddresses,
            'shippingAddresses' => $shippingAddresses,
            'company' => $company,
            'statuses' => $statuses,
            'subtotal' => $subtotal,
            'show_gst' => $show_gst,
            'gst_value' => $gst_value,
        ];

        // Use the same view used for preview but load a PDF friendly version
        $pdf = PDF::loadView('pages.saleorder.pdf.pdf', $viewData)->setPaper('a4', 'portrait');

        $fileName = ($saleorder->saleorder_no ?? 'sale') . '.pdf';
        return $pdf->download($fileName);
    }
    public function filesTab()
    {
        $saleorder_id = request('saleorder_id');
        if (!$saleorder_id)
            abort(404);

        // $quotation = DB::table('saleorder')->where('saleorder_id', $saleorder_id)->first();
        // $quotation_id = $quotation->quotation_id;

        $files = DB::table('quotation_files')
            ->where('saleorder_id', $saleorder_id)
            ->get();

        $html = view('pages.saleorder.tabs.files', compact('files'))->render();

        return response()->json([
            'dom_html' => [
                [
                    'selector' => '#embed-content-container',
                    'action' => 'replace',
                    'value' => $html
                ]
            ],
            'postrun_functions' => [['value' => 'NXFilesManage']]
        ]);
    }

    // public function paymentTab()
    // {
    //     $saleorder_id = request('saleorder_id');
    //     if (!$saleorder_id) abort(404);

    //     $paymentSchedules = DB::table('saleorder_payment_schedules')
    //         ->where('saleorder_id', $saleorder_id)
    //         ->orderBy('sr_no')
    //         ->get();

    //     $html = view(
    //         'pages.saleorder.tabs.payment',
    //         compact('paymentSchedules' , 'saleorder_id')
    //     )->render();

    //     return response()->json([
    //         'dom_html' => [[
    //             'selector' => '#embed-content-container',
    //             'action'   => 'replace',
    //             'value'    => $html
    //         ]],
    //         'postrun' => [
    //             'function' => 'nxAjaxUxRequest'
    //         ]
    //     ]);
    // }

    public function paymentTab()
    {
        // Get saleorder_id from request
        $saleorder_id = request('saleorder_id');

        // Validate saleorder_id
        if (!$saleorder_id) {
            return response()->json([
                'status' => 'error',
                'message' => 'Sale Order ID is required.'
            ], 400);
        }

        // Get payment schedules for this sale order
        $paymentSchedules = DB::table('saleorder_payment_schedules')
            ->where('saleorder_id', $saleorder_id)

            ->orderBy('sr_no')
            ->get();

        // Get saleorder details
        $saleorder = DB::table('saleorder')
            ->where('saleorder_id', $saleorder_id)
            ->first();

        // If saleorder not found
        if (!$saleorder) {
            return response()->json([
                'status' => 'error',
                'message' => 'Sale Order not found.'
            ], 404);
        }

        // Render view
        $html = view('pages.saleorder.tabs.payment', compact('paymentSchedules', 'saleorder'))->render();

        // Return JSON response
        return response()->json([
            'dom_html' => [
                [
                    'selector' => '#embed-content-container',
                    'action' => 'replace',
                    'value' => $html,
                ],
            ],
            'postrun' => [
                'function' => 'nxAjaxUxRequest',
            ],
        ]);
    }
    public function projectsTab()
    {
        // Get saleorder_id from request
        $saleorder_id = request('saleorder_id');

        // Validate saleorder_id
        if (!$saleorder_id) {
            return response()->json([
                'status' => 'error',
                'message' => 'Sale Order ID is required.'
            ], 400);
        }



        // Get saleorder details
        $saleorder = DB::table('saleorder')
            ->where('saleorder_id', $saleorder_id)
            ->first();
        $saleorders = DB::table('saleorders')
            ->where('saleorder_number', $saleorder->saleorder_no)
            ->first();
        $projectIds = explode(',', $saleorders->project_ids);

        $projects = DB::table('projects')
            ->leftJoin('clients', 'clients.client_id', '=', 'projects.project_clientid')
            ->where('projects.saleorder_id', $saleorder_id)
            ->get();

        // If saleorder not found
        if (!$saleorder) {
            return response()->json([
                'status' => 'error',
                'message' => 'Sale Order not found.'
            ], 404);
        }

        // Render view
        $html = view('pages.saleorder.tabs.projects', compact('projects', 'saleorder', 'saleorders'))->render();

        // Return JSON response
        return response()->json([
            'dom_html' => [
                [
                    'selector' => '#embed-content-container',
                    'action' => 'replace',
                    'value' => $html,
                ],
            ],
            'postrun' => [
                'function' => 'nxAjaxUxRequest',
            ],
        ]);
    }

    public function storePaymentSchedule(Request $request)
    {
        $request->validate([
            'saleorder_id' => 'required',
            'percentage' => 'required|numeric|min:0',
            // 'date' => 'required'
        ]);
        // dd($request->date);

        // Convert DD-MM-YYYY → YYYY-MM-DD
        // $date = Carbon::createFromFormat('d-m-Y', trim($request->date))->format('Y-m-d');

        // Fetch sale order total
        $saleorder = DB::table('saleorder')
            ->where('saleorder_id', $request->saleorder_id)
            ->first();

        if (!$saleorder) {
            return response()->json([
                'status' => 'error',
                'message' => 'Sale order not found'
            ]);
        }

        // Calculate amount
        $amount = ($saleorder->saleorder_amount * $request->percentage) / 100;

        // Total percentage check
        $existingTotal = DB::table('saleorder_payment_schedules')
            ->where('saleorder_id', $request->saleorder_id)
            ->sum('amount_percentage');

        if (($existingTotal + $request->percentage) > 100) {
            return response()->json([
                'status' => 'error',
                'message' => 'Total percentage cannot exceed 100%'
            ]);
        }

        // Sr No
        $sr = DB::table('saleorder_payment_schedules')
            ->where('saleorder_id', $request->saleorder_id)
            ->max('sr_no') + 1;

        DB::table('saleorder_payment_schedules')->insert([
            'saleorder_id' => $request->saleorder_id,
            'sr_no' => $sr,
            'amount_percentage' => $request->percentage,
            'amount' => $amount,
            'description' => $request->description ?? null,
            'milestone' => $request->milestone ?? null,
            // 'payment_date' => $date,
            'created_at' => now(),
            'updated_at' => now()
        ]);

        return response()->json([
            'status' => 'success',
            'message' => 'Payment schedule added successfully'
        ]);
    }
    public function updatePaymentSchedule(Request $request)
    {
        $request->validate([
            'id' => 'required',
            'percentage' => 'required|numeric|min:0',
            // 'date' => 'required'
        ]);

        $schedule = DB::table('saleorder_payment_schedules')
            ->where('id', $request->id)
            ->first();

        if (!$schedule) {
            return response()->json([
                'status' => 'error',
                'message' => 'Record not found'
            ]);
        }

        // Convert date
        // $date = Carbon::createFromFormat('d-m-Y', trim($request->date))->format('Y-m-d');

        // Get sale order
        $saleorder = DB::table('saleorder')
            ->where('saleorder_id', $schedule->saleorder_id)
            ->first();

        // Recalculate amount
        $amount = ($saleorder->saleorder_amount * $request->percentage) / 100;

        // Total percentage excluding current
        $existingTotal = DB::table('saleorder_payment_schedules')
            ->where('saleorder_id', $schedule->saleorder_id)
            ->where('id', '!=', $schedule->id)
            ->sum('amount_percentage');

        if (($existingTotal + $request->percentage) > 100) {
            return response()->json([
                'status' => 'error',
                'message' => 'Total percentage cannot exceed 100%'
            ]);
        }

        // Update
        DB::table('saleorder_payment_schedules')
            ->where('id', $request->id)
            ->update([
                'amount_percentage' => $request->percentage,
                'amount' => $amount,
                // 'payment_date' => $date,
                'description' => $request->description ?? null,
                'milestone' => $request->milestone ?? null,
                'updated_at' => now()
            ]);

        return response()->json([
            'status' => 'success',
            'message' => 'Updated successfully'
        ]);
    }
    public function deletePaymentSchedule(Request $request)
    {
        $request->validate([
            'id' => 'required'
        ]);

        $schedule = DB::table('saleorder_payment_schedules')
            ->where('id', $request->id)
            ->first();

        if (!$schedule) {
            return response()->json([
                'status' => 'error',
                'message' => 'Record not found'
            ]);
        }

        DB::table('saleorder_payment_schedules')
            ->where('id', $request->id)
            ->delete();

        return response()->json([
            'status' => 'success',
            'message' => 'Deleted successfully'
        ]);
    }


    // private function pageSettingsSaleorderDetails($section = '', $saleorder = null)
    // {
    //     return [
    //         'crumbs' => ['Sale Order Details'],
    //         'mainmenu_sales' => 'active',
    //         'submenu_saleorders' => 'active',

    //         'meta_title' => 'Sale Order ' . $saleorder->saleorder_no,
    //         'heading'    => 'Sale Order - ' . $saleorder->saleorder_no,
    //         'saleorder_id' => $saleorder->saleorder_id,

    //         'dynamic_search_url' => url('sale-order/search'),
    //     ];
    // }



    /**
     * Update the specified task in storage.
     * @param int $id task id
     * @return \Illuminate\Http\Response
     */
    public function update($id)
    {

        //reponse payload
        $payload = [
            'stats' => $this->statsWidget(),
        ];

        //process reponse
        return new UpdateResponse($payload);
    }

    /**
     * Remove the specified task from storage.
     * @param object DestroyRepository instance of the repository
     * @return \Illuminate\Http\Response
     */
    public function destroy($task_id, DestroyRepository $destroyrepo)
    {
        if (!is_numeric($task_id)) {
            abort(404, 'Invalid Task ID');
        }

        DB::beginTransaction();

        try {

            /** -----------------------------------------
             * 1. Get Saleorder TASK
             * ------------------------------------------*/
            $saleorderTask = DB::table('saleorders')
                ->where('task_id', $task_id)
                ->first();

            if (!$saleorderTask) {
                abort(404, 'Saleorder Task Not Found');
            }

            /** -----------------------------------------
             * 2. Find Saleorder using saleorder_number
             * ------------------------------------------*/
            $saleorder = DB::table('saleorder')
                ->where('saleorder_no', $saleorderTask->saleorder_number)
                ->first();

            if ($saleorder) {
                // delete saleorder + all related data
                $destroyrepo->destroySaleOrder($saleorder->saleorder_id);
            }

            /** -----------------------------------------
             * 3. Delete Saleorder TASK
             * ------------------------------------------*/
            $destroyrepo->destroySaleorderTask($task_id);

            DB::commit();

            return new DestroyResponse([
                'allrows' => [$task_id],
                'stats' => $this->statsWidget(),
            ]);
        } catch (\Exception $e) {
            DB::rollBack();
            throw $e;
        }
    }







    /**
     * Start a users timer for a given task
     * @param int $id task id
     * @return \Illuminate\Http\Response
     */
    public function timerStart($id)
    {

        $action = 'start';

        //get the task and apply permissions
        $tasks = $this->taskrepo->search($id);
        $task = $tasks->first();
        $this->applyPermissions($task);

        //stop running timer for this user
        $this->timerrepo->stopRunningTimers([
            'timer_creatorid' => auth()->id(),
        ]);

        //create a new timer for this user
        if (!$this->timerrepo->createTimer($task)) {
            $action = 'failed';
        }

        // new code
        //needed by the topnav timer dropdown
        request()->merge([
            'users_running_timer_task_id' => $task->task_id,
            'users_running_timer_title' => $task->task_title,
            'users_running_timer_task_title' => str_slug($task->task_title),
        ]);

        $payload = [
            'task' => $task,
        ];
        // end new code

        // $payload = [];

        //process reponse
        return new TimerStartResponse($payload);
    }

    /**
     * Stop a users timer for a given task
     * @param int $id task id
     * @return \Illuminate\Http\Response
     */
    public function timerStop($id)
    {

        //get the task and apply permissions
        $tasks = $this->taskrepo->search($id);
        $task = $tasks->first();
        $this->applyPermissions($task);

        //stop running timer for this user
        $this->timerrepo->stopRunningTimers([
            'timer_creatorid' => auth()->id(),
        ]);

        $payload = [
            'task_id' => $id,
        ];

        //process reponse
        return new TimerStopResponse($payload);
    }

    /**
     * Stop a users timer for a given task
     * @param int $id task id
     * @return \Illuminate\Http\Response
     */
    public function timerStopAll($id)
    {

        //get the task and apply permissions
        $tasks = $this->taskrepo->search($id);
        $task = $tasks->first();
        $this->applyPermissions($task);

        //stop all running timers for this task
        $this->timerrepo->stopRunningTimers([
            'task_id' => $id,
        ]);

        $payload = [
            'task_id' => $id,
        ];

        //process reponse
        return new TimerStopResponse($payload);
    }

    /**
     * send each task for processing
     * @return null
     */
    private function processTasks($tasks = '')
    {

        //sanity - make sure this is a valid tasks object
        if ($tasks instanceof \Illuminate\Pagination\LengthAwarePaginator) {
            foreach ($tasks as $task) {
                $this->processTask($task);
            }
        }
    }

    /**
     * check the task for the following:
     *    1. Check if task is assigned to me - add 'assigned_to_me' (yes/no) attribute
     *    2. check if there are any running timers on the tasks - add 'running_timer' (yes/no)
     * @param object task instance of the task model object
     * @return object
     */
    private function processTask($task = '')
    {

        //sanity - make sure this is a valid task object
        if ($task instanceof \App\Models\Task) {

            //default values
            $task->assigned_to_me = false;
            $task->running_timers = false;
            $task->timer_current_status = false;
            $task->has_attachments = false;
            $task->has_comments = false;
            $task->has_checklist = false;

            //check if the task is assigned to me
            foreach ($task->assigned as $user) {
                if ($user->id == auth()->id()) {
                    //its assigned to me
                    $task->assigned_to_me = true;
                }
            }

            $task->has_attachments = ($task->attachments_count > 0) ? true : false;
            $task->has_comments = ($task->comments_count > 0) ? true : false;
            $task->has_checklist = ($task->checklists_count > 0) ? true : false;

            //check if there are any running timers
            foreach ($task->timers as $timer) {
                if ($timer->timer_status == 'running') {
                    //its has a running timer
                    $task->running_timers = true;
                    if ($timer->timer_creatorid == auth()->id()) {
                        $task->timer_current_status = true;
                    }
                }
            }

            //get users current/refreshed time for the task (if applcable)
            $task->my_time = $this->timerrepo->sumTimers($task->task_id, auth()->id());
        }
    }

    /**
     * update task description
     * @param int $id task id
     * @return object
     */
    public function updateDescription($id)
    {

        $task = $this->taskmodel::find($id);
        $task->task_description = request('task_description');
        $task->save();

        //update card description
        $jsondata['dom_html'][] = [
            'selector' => '#card-description-container',
            'action' => 'replace',
            'value' => clean($task->task_description),
        ];
        $jsondata['dom_visibility'][] = [
            'selector' => '#card-description-container',
            'action' => 'show',
        ];
        return response()->json($jsondata);
    }

    /**
     * update resource
     * @param int $id task id
     * @return null
     */
    public function updateStartDate($id)
    {

        //get the task
        $tasks = $this->taskrepo->search($id);
        $task = $tasks->first();

        //save task_date_due to request so can access it n validation
        request()->merge(['task_date_due' => $task->task_date_due]);

        //validate
        $validator = Validator::make(request()->all(), [
            'task_date_start' => [
                'bail',
                'required',
                'date',
                function ($attribute, $value, $fail) {
                    if (request('task_date_due') != '') {
                        if (strtotime($value) > strtotime(request('task_date_due'))) {
                            return $fail(__('lang.start_date_must_be_before_due_date'));
                        }
                    }
                },
            ],
        ]);

        //validation errors
        if ($validator->fails()) {
            $errors = $validator->errors();
            $messages = '';
            foreach ($errors->all() as $message) {
                $messages .= "<li>$message</li>";
            }
            return new UpdateErrorResponse([
                'reset_target' => '#task-start-date-container',
                'reset_value' => runtimeDate($task->task_date_start),
                'error_message' => $messages,
            ]);
        }

        //update
        $task->task_date_start = request('task_date_start');
        $task->save();

        //update and apply permissions
        $this->processTask($task);
        $this->applyPermissions($task);

        //reponse payload
        $payload = [
            'tasks' => $tasks,
            'stats' => $this->statsWidget(),
        ];

        //process reponse
        return new UpdateResponse($payload);
    }

    /**
     * update resource
     * @param int $id task id
     * @return null
     */
    public function updateDueDate($id)
    {

        //get the task
        $tasks = $this->taskrepo->search($id);
        $task = $tasks->first();

        //save task_date_start to request so can access it in validation
        request()->merge(['task_date_start' => $task->task_date_start]);

        //validate
        $validator = Validator::make(request()->all(), [
            'task_date_due' => [
                'bail',
                'required',
                'date',
                function ($attribute, $value, $fail) {
                    if (request('task_date_due') != '') {
                        if (strtotime($value) < strtotime(request('task_date_start'))) {
                            return $fail(__('lang.due_date_must_be_after_start_date'));
                        }
                    }
                },
            ],
        ]);

        //validation errors
        if ($validator->fails()) {
            $errors = $validator->errors();
            $messages = '';
            foreach ($errors->all() as $message) {
                $messages .= "<li>$message</li>";
            }
            return new UpdateErrorResponse([
                'reset_target' => '#task-due-date-container',
                'reset_value' => runtimeDate($task->task_date_due),
                'error_message' => $messages,
            ]);
        }

        //update
        $task->task_date_due = request('task_date_due');
        $task->save();

        //process and apply permissions
        $this->processTask($task);
        $this->applyPermissions($task);

        //reponse payload
        $payload = [
            'tasks' => $tasks,
            'stats' => $this->statsWidget(),
        ];

        //process reponse
        return new UpdateResponse($payload);
    }

    /**
     * update task status
     * @param object ProjectPermissions instance of the repository
     * @param int $id task id
     * @return \Illuminate\Http\Response
     */
    public function updateStatus(ProjectPermissions $projectpermissions, $id)
    {

        //get the task
        $tasks = $this->taskrepo->search($id);
        $task = $tasks->first();

        //old status
        $old_status = $task->task_status;

        //validate
        $validator = Validator::make(request()->all(), [
            'task_status' => [
                'required',
                function ($attribute, $value, $fail) {
                    if (!array_key_exists($value, config('settings.task_statuses'))) {
                        return $fail(__('lang.invalid_status'));
                    }
                },
            ],
        ]);

        //validation errors
        if ($validator->fails()) {
            $errors = $validator->errors();
            $messages = '';
            foreach ($errors->all() as $message) {
                $messages .= "<li>$message</li>";
            }
            return new UpdateErrorResponse([
                'reset_target' => '#card-task-status-text',
                'reset_value' => safestr(request('current_task_status_text')),
                'error_message' => $messages,
            ]);
        }

        //we are moving task to a new board - update its position to top of the new list
        if ($old_status != request('task_status')) {
            if ($first_task = \App\Models\Task::Where('task_status', request('task_status'))->orderBy('task_position', 'ASC')->first()) {
                $task->task_position = $first_task->task_position / 2;
            }
        }

        //update
        $task->task_status = request('task_status');
        $task->save();

        $quos = DB::table('quos')->where('task_id', $id)->first();
        $quo_number = $quos->quo_number;
        $quotation = DB::table('quotation')->where('quotation_no', $quo_number)->first();
        DB::table('quotation')->where('quotation_id', $quotation->id)->update(['status' => $quos->task_status]);
        //get refreshed
        $tasks = $this->taskrepo->search($id);
        $task = $tasks->first();

        //process and apply permissions
        $this->processTask($task);
        $this->applyPermissions($task);

        /** ----------------------------------------------
         * record event [status]
         * ----------------------------------------------*/
        $data = [
            'event_creatorid' => auth()->id(),
            'event_item' => 'status',
            'event_item_id' => '',
            'event_item_lang' => 'event_changed_task_status',
            'event_item_content' => $task->task_status,
            'event_item_content2' => '',
            'event_parent_type' => 'task',
            'event_parent_id' => $task->task_id,
            'event_parent_title' => $task->task_title,
            'event_show_item' => 'yes',
            'event_show_in_timeline' => 'no',
            'event_clientid' => $task->task_clientid,
            'eventresource_type' => 'project',
            'eventresource_id' => $task->task_projectid,
            'event_notification_category' => 'notifications_tasks_activity',
        ];
        //record event
        if ($old_status != request('task_status')) {
            if ($event_id = $this->eventrepo->create($data)) {
                //get users
                $users = $projectpermissions->check('users', $task);
                //record notification
                $emailusers = $this->trackingrepo->recordEvent($data, $users, $event_id);
            }
        }
        /** ----------------------------------------------
         * send email [status]
         * ----------------------------------------------*/
        if (isset($emailusers) && is_array($emailusers)) {
            $data = [];
            //send to users
            if ($users = \App\Models\User::WhereIn('id', $emailusers)->get()) {
                foreach ($users as $user) {
                    $mail = new \App\Mail\TaskStatusChanged($user, $data, $task);
                    $mail->build();
                }
            }
        }

        //reponse payload
        $payload = [
            'tasks' => $tasks,
            'stats' => $this->statsWidget(),
            'old_status' => $old_status,
            'new_status' => request('task_status'),
            'display_status' => runtimeLang(request('task_status')),
        ];

        //process reponse
        return new UpdateStatusResponse($payload);
    }

    /**
     * update task priority
     * @param int $id task id
     * @return \Illuminate\Http\Response
     */
    public function updatePriority($id)
    {

        //get the task
        $tasks = $this->taskrepo->search($id);
        $task = $tasks->first();

        //validate
        $validator = Validator::make(request()->all(), [
            'task_priority' => [
                'required',
                function ($attribute, $value, $fail) {
                    if (!array_key_exists($value, config('settings.task_priority'))) {
                        return $fail(__('lang.invalid_priority'));
                    }
                },
            ],
        ]);

        //validation errors
        if ($validator->fails()) {
            $errors = $validator->errors();
            $messages = '';
            foreach ($errors->all() as $message) {
                $messages .= "<li>$message</li>";
            }
            return new UpdateErrorResponse([
                'reset_target' => '#card-task-priority-text',
                'reset_value' => safestr(request('current_task_priority_text')),
                'error_message' => $messages,
            ]);
        }

        //save
        $task->task_priority = request('task_priority');
        $task->save();

        //process and permissions
        $this->processTask($task);
        $this->applyPermissions($task);

        //reponse payload
        $payload = [
            'type' => 'update-priority',
            'tasks' => $tasks,
            'stats' => $this->statsWidget(),
            'display_priority' => runtimeLang(request('task_priority')),

        ];

        //process reponse
        return new UpdateResponse($payload);
    }

    /**
     * update task visibility
     * @param int $id task id
     * @return \Illuminate\Http\Response
     */
    public function updateVisibility($id)
    {

        //get the task
        $tasks = $this->taskrepo->search($id);
        $task = $tasks->first();

        //validate
        $validator = Validator::make(request()->all(), [
            'task_client_visibility' => [
                'required',
                function ($attribute, $value, $fail) {
                    if (!in_array($value, ['yes', 'no'])) {
                        return $fail(__('lang.client_visibility_invalid'));
                    }
                },
            ],
        ]);

        //validation errors
        if ($validator->fails()) {
            $errors = $validator->errors();
            $messages = '';
            foreach ($errors->all() as $message) {
                $messages .= "<li>$message</li>";
            }
            return new UpdateErrorResponse([
                'error_message' => $messages,
            ]);
        }

        //validate
        $task->task_client_visibility = request('task_client_visibility');
        $task->save();

        //process and apply permissions
        $this->processTask($task);
        $this->applyPermissions($task);

        //reponse payload
        $payload = [
            'type' => 'update-vivibility',
            'tasks' => $tasks,
            'stats' => $this->statsWidget(),
            'display_text' => ($task->task_client_visibility == 'yes') ? __('lang.visible') : __('lang.hidden'),
        ];

        //process reponse
        return new UpdateResponse($payload);
    }

    /**
     * update task milestone
     * @param int $id task id
     * @return \Illuminate\Http\Response
     */
    public function updateMilestone($id)
    {

        //get the task
        $tasks = $this->taskrepo->search($id);
        $task = $tasks->first();

        //validate
        if (!\App\Models\Milestone::Where('milestone_id', request('task_milestoneid'))->where('milestone_projectid', $task->task_projectid)->exists()) {
            //show error and reset values
            $payload = [
                'reset_target' => '',
                'reset_value' => '',
                'error_message' => __('lang.invalid_or_missing_data'),
            ];
            //process reponse
            return new UpdateErrorResponse($payload);
        }

        //validate
        $task->task_milestoneid = request('task_milestoneid');
        $task->save();

        //process and apply permissions
        $this->processTask($task);
        $this->applyPermissions($task);

        //get refreshed
        $tasks = $this->taskrepo->search($id);

        //reponse payload
        $payload = [
            'tasks' => $tasks,
            'stats' => $this->statsWidget(),
        ];

        //process reponse
        return new UpdateResponse($payload);
    }

    /**
     * update task title
     * @param int $id task id
     * @return \Illuminate\Http\Response
     */
    public function updateTitle($id)
    {

        //get the task
        $task = $this->taskmodel::find($id);

        //validation
        if (hasHTML(request('task_title'))) {
            //[type options] error|success
            $jsondata['notification'] = [
                'type' => 'error',
                'value' => __('lang.title') . ' ' . __('lang.must_not_contain_any_html'),
            ];

            //update back the title
            $jsondata['dom_html'][] = [
                'selector' => '#card-title-editable',
                'action' => 'replace',
                'value' => safestr($task->task_title),
            ];
            return response()->json($jsondata);
        }

        //validation
        if (!request()->filled('task_title')) {

            //[type options] error|success
            $jsondata['notification'] = [
                'type' => 'error',
                'value' => __('lang.title_is_required'),
            ];

            //update back the title
            $jsondata['dom_html'][] = [
                'selector' => '#card-title-editable',
                'action' => 'replace',
                'value' => safestr($task->task_title),
            ];

            return response()->json($jsondata);
        } else {
            $task->task_title = request('task_title');
            $task->save();

            //update table row
            $jsondata['dom_html'][] = [
                'selector' => "#table_task_title_$id",
                'action' => 'replace',
                'value' => str_limit(safestr($task->task_title), 25),
            ];
            //update kanban card title
            $jsondata['dom_html'][] = [
                'selector' => "#kanban_task_title_$id",
                'action' => 'replace',
                'value' => str_limit(safestr($task->task_title), 45),
            ];
            //update card
            $jsondata['dom_html'][] = [
                'selector' => '#card-title-editable',
                'action' => 'replace',
                'value' => safestr($task->task_title),
            ];

            return response()->json($jsondata);
        }
    }

    /**
     * update task assigned users
     * @param object TaskAssignedRepository instance of the repository
     * @param int $id task id
     * @return \Illuminate\Http\Response
     */
    public function updateAssigned(TaskAssignedRepository $assignedrepo, $id)
    {

        //get the task
        $tasks = $this->taskrepo->search($id);
        $task = $tasks->first();

        //currently assigned
        $currently_assigned = $task->assigned->pluck('id')->toArray();

        //milestone
        $milestones = \App\Models\Milestone::Where('milestone_projectid', $task->task_projectid)->get();

        //validation - data type
        if (request()->filled('assigned') && !is_array(request('assigned'))) {
            return new UpdateResponse([
                'type' => 'update-assigned',
                'tasks' => $tasks,
                'task' => $task,
                'assigned' => $assignedrepo->getAssigned($id),
                'milestones' => $milestones,
                'error' => true,
                'message' => __('lang.request_is_invalid'),
            ]);
        }

        //validate users exist
        if (request()->filled('assigned')) {
            foreach (request('assigned') as $user_id => $value) {
                if ($value == 'on') {
                    //validate user exists
                    if (\App\Models\User::Where('id', $user_id)->Where('type', 'team')->doesntExist()) {
                        return new UpdateResponse([
                            'type' => 'update-assigned',
                            'tasks' => $tasks,
                            'task' => $task,
                            'assigned' => $assignedrepo->getAssigned($id),
                            'milestones' => $milestones,
                            'error' => true,
                            'message' => __('lang.assiged_user_not_found'),
                        ]);
                    }
                }
            }
        }

        //delete all assigned
        $assignedrepo->delete($id);

        //add each user
        $newly_signed_users = [];
        if (request()->filled('assigned')) {
            foreach (request('assigned') as $user_id => $value) {
                if ($value == 'on') {
                    $assigned_users = $assignedrepo->add($id, $user_id);
                    if (!in_array($user_id, $currently_assigned)) {
                        $newly_signed_users[] = $user_id;
                    }
                }
            }
        }

        //stop timers of recently un-assigned users
        foreach ($currently_assigned as $current_user) {
            if (!in_array($current_user, $newly_signed_users)) {
                //reset existing account owner
                \App\Models\Timer::where('timer_taskid', $id)->where('timer_creatorid', $current_user)
                    ->update(['timer_status' => 'stopped']);
            }
        }

        /** ----------------------------------------------
         * record assignment events and send emails
         * ----------------------------------------------*/
        foreach ($newly_signed_users as $assigned_user_id) {
            if ($assigned_user = \App\Models\User::Where('id', $assigned_user_id)->first()) {

                $data = [
                    'event_creatorid' => auth()->id(),
                    'event_item' => 'assigned',
                    'event_item_id' => '',
                    'event_item_lang' => 'event_assigned_user_to_a_task',
                    'event_item_lang_alt' => 'event_assigned_user_to_a_task_alt',
                    'event_item_content' => __('lang.assigned'),
                    'event_item_content2' => $assigned_user_id,
                    'event_item_content3' => $assigned_user->first_name,
                    'event_parent_type' => 'task',
                    'event_parent_id' => $task->task_id,
                    'event_parent_title' => $task->task_title,
                    'event_show_item' => 'yes',
                    'event_show_in_timeline' => 'yes',
                    'event_clientid' => $task->task_clientid,
                    'eventresource_type' => 'project',
                    'eventresource_id' => $task->task_projectid,
                    'event_notification_category' => 'notifications_new_assignement',
                ];
                //record event
                if ($event_id = $this->eventrepo->create($data)) {
                    //record notification (skip the user creating this event)
                    if ($assigned_user_id != auth()->id()) {
                        $emailusers = $this->trackingrepo->recordEvent($data, [$assigned_user_id], $event_id);
                    }
                }

                /** ----------------------------------------------
                 * send email [assignment]
                 * ----------------------------------------------*/
                if ($assigned_user_id != auth()->id()) {
                    if ($assigned_user->notifications_new_assignement == 'yes_email') {
                        $mail = new \App\Mail\TaskAssignment($assigned_user, $data, $task);
                        $mail->build();
                    }
                }
            }
        }

        //get refereshed
        $tasks = $this->taskrepo->search($id);
        $task = $tasks->first();

        //process and apply permissions
        $this->processTask($task);
        $this->applyPermissions($task);

        //get assigned
        $assigned = $assignedrepo->getAssigned($id);

        //reponse payload
        $payload = [
            'type' => 'update-assigned',
            'tasks' => $tasks,
            'task' => $task,
            'assigned' => $assigned,
            'milestones' => $milestones,
        ];

        //process reponse
        return new UpdateResponse($payload);
    }

    /**
     * save task comment
     * @param object CommentRepository instance of the repository
     * @return \Illuminate\Http\Response
     */
    public function storeComment(CommentRepository $commentrepo, $id)
    {

        //validate
        $validator = Validator::make(request()->all(), [
            'comment_text' => [
                'required',
            ],
        ]);

        //validation errors
        if ($validator->fails()) {
            $errors = $validator->errors();
            $messages = '';
            foreach ($errors->all() as $message) {
                $messages .= "<li>$message</li>";
            }
            abort(409, $messages);
        }

        request()->merge([
            'commentresource_type' => 'task',
            'commentresource_id' => $id,
            'comment_text' => request('comment_text'),
        ]);
        $comment_id = $commentrepo->create();

        //get complete comment
        $comments = $commentrepo->search($comment_id);
        $comment = $comments->first();
        $this->applyCommentPermissions($comment);

        //get task
        $tasks = $this->taskrepo->search($id);
        $task = $tasks->first();
        $this->processTask($task);

        /** ----------------------------------------------
         * record event [coment]
         * ----------------------------------------------*/
        $data = [
            'event_creatorid' => auth()->id(),
            'event_item' => 'comment',
            'event_item_id' => $comment->comment_id,
            'event_item_lang' => 'event_posted_a_comment',
            'event_item_content' => $comment->comment_text,
            'event_item_content2' => '',
            'event_parent_type' => 'task',
            'event_parent_id' => $task->task_id,
            'event_parent_title' => $task->task_title,
            'event_show_item' => 'yes',
            'event_show_in_timeline' => 'no',
            'event_clientid' => $task->task_clientid,
            'eventresource_type' => 'project',
            'eventresource_id' => $task->task_projectid,
            'event_notification_category' => 'notifications_tasks_activity',
        ];
        //record event
        if ($event_id = $this->eventrepo->create($data)) {
            //get users
            $users = $this->taskpermissions->check('users', $task);
            //record notification
            $emailusers = $this->trackingrepo->recordEvent($data, $users, $event_id);
        }

        /** ----------------------------------------------
         * send email [comment]
         * ----------------------------------------------*/
        if (isset($emailusers) && is_array($emailusers)) {
            //the comment
            $data = $comment->toArray();
            //send to users
            if ($users = \App\Models\User::WhereIn('id', $emailusers)->get()) {
                foreach ($users as $user) {
                    $mail = new \App\Mail\TaskComment($user, $data, $task);
                    $mail->build();
                }
            }
        }

        //reponse payload
        $payload = [
            'comments' => $comments,
            'tasks' => $tasks,
        ];

        //show the form
        return new StoreCommentResponse($payload);
    }

    /**
     * store checklist
     * @param object ChecklistRepository instance of the repository
     * @return object
     */
    public function StoreChecklist(ChecklistRepository $checklistrepo, $id)
    {

        //validate
        $validator = Validator::make(request()->all(), [
            'checklist_text' => [
                'required',
            ],
        ]);

        //validation errors
        if ($validator->fails()) {
            $errors = $validator->errors();
            $messages = '';
            foreach ($errors->all() as $message) {
                $messages .= "<li>$message</li>";
            }
            return new UpdateErrorResponse([
                'type' => 'store-checklist',
                'error_message' => $messages,
            ]);
        }

        //we are creating a new list
        request()->merge([
            'checklistresource_type' => 'task',
            'checklistresource_id' => $id,
            'checklist_text' => request('checklist_text'),
        ]);

        //get next position
        if (
            $last = \App\Models\Checklist::Where('checklistresource_type', 'task')
                ->Where('checklistresource_id', $id)
                ->orderBy('checklist_position', 'desc')
                ->first()
        ) {
            $position = $last->checklist_position + 1;
        } else {
            //default position
            $position = 1;
        }
        //save checklist
        $checklist_id = $checklistrepo->create($position);

        //get complete checklist
        $checklists = $checklistrepo->search($checklist_id);
        $this->applyChecklistPermissions($checklists->first());

        //get task
        $tasks = $this->taskrepo->search($id);
        $this->processTask($tasks->first());

        //reponse payload
        $payload = [
            'checklists' => $checklists,
            'progress' => $this->checklistProgress($checklistrepo->search()),
            'tasks' => $tasks,
        ];

        //show the form
        return new StoreChecklistResponse($payload);
    }

    /**
     * update a task checklist
     * @param object ChecklistRepository instance of the repository
     * @param int $id task id
     * @return \Illuminate\Http\Response
     */
    public function UpdateChecklist(ChecklistRepository $checklistrepo, $id)
    {

        //validate
        $validator = Validator::make(request()->all(), [
            'checklist_text' => [
                'required',
            ],
        ]);

        //validation errors
        if ($validator->fails()) {
            $errors = $validator->errors();
            $messages = '';
            foreach ($errors->all() as $message) {
                $messages .= "<li>$message</li>";
            }
            return new UpdateErrorResponse([
                'type' => 'store-checklist',
                'error_message' => $messages,
            ]);
        }

        //update checklist
        $checklist = \App\Models\Checklist::Where('checklist_id', $id)->first();
        $checklist->checklist_text = request('checklist_text');
        $checklist->save();

        //get refreshed
        $checklists = $checklistrepo->search($id);
        $this->applyChecklistPermissions($checklists->first());

        //reponse payload
        $payload = [
            'checklist' => $checklist,
            'checklists' => $checklists,
        ];

        //show the form
        return new UpdateChecklistResponse($payload);
    }

    /**
     * change task status using the checkbox
     * @return \Illuminate\Http\Response
     */
    public function toggleStatus()
    {

        // \DB::enableQueryLog();
        //validate the task exists
        $task = \App\Models\Task::Where('task_id', request()->route('task'))->first();
        // dd(\DB::getQueryLog());
        //update the task
        if (request('toggle_task_status') == 'on') {
            $task->task_previous_status = $task->task_status;
            $task->task_status = 'completed';
            $task->save();
        } else {
            $task->task_status = $task->task_previous_status;
            $task->save();
        }

        //stop all running timers
        if ($task->task_status == 'completed') {
            $this->timerrepo->stopRunningTimers([
                'task_id' => request()->route('task'),
            ]);
        }

        //get refreshed task
        $tasks = $this->taskrepo->search(request()->route('task'));
        $task = $tasks->first();

        //apply permissions
        $this->applyPermissions($task);

        //process
        $this->processTask($task);

        //record event (task completed)
        if ($task->task_status == 'completed') {

            /** ----------------------------------------------
             * record event [comment]
             * see database table to details of each key
             * ----------------------------------------------*/
            $data = [
                'event_creatorid' => auth()->id(),
                'event_item' => 'task',
                'event_item_id' => $task->task_id,
                'event_item_lang' => 'event_changed_task_status_completed',
                'event_item_content' => $task->task_title,
                'event_item_content2' => '',
                'event_clientid' => $task->task_clientid,
                'event_parent_type' => 'project',
                'event_parent_id' => $task->task_projectid,
                'event_parent_title' => $task->project_title,
                'event_show_item' => 'yes',
                'event_show_in_timeline' => 'yes',
                'eventresource_type' => 'project',
                'eventresource_id' => $task->task_projectid,
                'event_notification_category' => 'notifications_tasks_activity',
            ];
            //record event
            if ($event_id = $this->eventrepo->create($data)) {
                //get users
                $users = $this->taskpermissions->check('users', $task);
                //record notification
                $emailusers = $this->trackingrepo->recordEvent($data, $users, $event_id);
            }

            /** ----------------------------------------------
             * send email [comment
             * ----------------------------------------------*/
            if (isset($emailusers) && is_array($emailusers)) {
                //additional data
                $data = [];
                //send to users
                if ($users = \App\Models\User::WhereIn('id', $emailusers)->get()) {
                    foreach ($users as $user) {
                        $mail = new \App\Mail\TaskStatusChanged($user, $data, $task);
                        $mail->build();
                    }
                }
            }
        }

        //reponse payload
        $payload = [
            'tasks' => $tasks,
            'task_id' => request()->route('task'),
            'stats' => $this->statsWidget(),
        ];

        //show the form
        return new UpdateResponse($payload);
    }

    /**
     * save an uploaded file
     * @param object Request instance of the request object
     * @param object AttachmentRepository instance of the repository
     * @param int $id task id
     */
    public function attachFiles(Request $request, AttachmentRepository $attachmentrepo, $id)
    {

        //validate the task exists
        $task = $this->taskmodel::find($id);

        //save the file in its own folder in the temp folder
        if ($file = $request->file('file')) {

            //defaults
            $file_type = 'file';

            //unique file id & directory name
            $uniqueid = Str::random(40);
            $directory = $uniqueid;

            //original file name
            $filename = $file->getClientOriginalName();

            //filepath
            $file_path = BASE_DIR . "/storage/files/$directory/$filename";

            //extension
            $extension = pathinfo($file_path, PATHINFO_EXTENSION);

            //thumb path
            $thumb_name = generateThumbnailName($filename);
            $thumb_path = BASE_DIR . "/storage/files/$directory/$thumb_name";

            //create directory
            Storage::makeDirectory("files/$directory");

            //save file to directory
            Storage::putFileAs("files/$directory", $file, $filename);

            //if the file type is an image, create a thumb by default
            if (is_array(@getimagesize($file_path))) {
                $file_type = 'image';
                try {
                    $img = Image::make($file_path)->resize(null, 90, function ($constraint) {
                        $constraint->aspectRatio();
                        $constraint->upsize();
                    });
                    $img->save($thumb_path);
                } catch (NotReadableException $e) {
                    $message = $e->getMessage();
                    Log::error("[Image Library] failed to create uplaoded image thumbnail. Image type is not supported on this server", ['process' => '[permissions]', config('app.debug_ref'), 'function' => __FUNCTION__, 'file' => basename(__FILE__), 'line' => __LINE__, 'path' => __FILE__, 'error_message' => $message]);
                    abort(409, __('lang.image_file_type_not_supported'));
                }
            }

            //save files
            $data = [
                'attachment_clientid' => $task->task_clientid,
                'attachment_uniqiueid' => $uniqueid,
                'attachment_directory' => $directory,
                'attachment_filename' => $filename,
                'attachment_extension' => $extension,
                'attachment_type' => $file_type,
                'attachment_size' => humanFileSize(filesize($file_path)),
                'attachment_thumbname' => $thumb_name,
                'attachmentresource_type' => 'task',
                'attachmentresource_id' => $id,
            ];
            $attachment_id = $attachmentrepo->create($data);

            //get refreshed attachment
            $attachments = $attachmentrepo->search($attachment_id);
            $attachment = $attachments->first();
            //apply permissions
            $this->applyAttachmentPermissions($attachment);

            //get task
            $tasks = $this->taskrepo->search($id);
            $task = $tasks->first();
            $this->processTask($task);

            /** ----------------------------------------------
             * record event [attachment]
             * ----------------------------------------------*/
            $data = [
                'event_creatorid' => auth()->id(),
                'event_item' => 'attachment',
                'event_item_id' => $attachment_id,
                'event_item_lang' => 'event_attached_a_file',
                'event_item_content' => $filename,
                'event_item_content2' => "tasks/download-attachment/$uniqueid",
                'event_parent_type' => 'task',
                'event_parent_id' => $task->task_id,
                'event_parent_title' => $task->task_title,
                'event_show_item' => 'yes',
                'event_show_in_timeline' => 'no',
                'event_clientid' => $task->task_clientid,
                'eventresource_type' => 'project',
                'eventresource_id' => $task->task_projectid,
                'event_notification_category' => 'notifications_tasks_activity',
            ];
            //record event
            if ($event_id = $this->eventrepo->create($data)) {
                //get users
                $users = $this->taskpermissions->check('users', $task);
                //record notification
                $emailusers = $this->trackingrepo->recordEvent($data, $users, $event_id);
            }

            /** ----------------------------------------------
             * send email [attachment]
             * ----------------------------------------------*/
            if (isset($emailusers) && is_array($emailusers)) {
                $data = $attachment->toArray();
                //send to users
                if ($users = \App\Models\User::WhereIn('id', $emailusers)->get()) {
                    foreach ($users as $user) {
                        $mail = new \App\Mail\TaskFileUploaded($user, $data, $task);
                        $mail->build();
                    }
                }
            }

            //reponse payload
            $payload = [
                'attachments' => $attachments,
                'tasks' => $tasks,
            ];

            //show the form
            return new AttachFilesResponse($payload);
        }
    }

    /**
     * delete task attachment
     * @param int $id task id
     * @return \Illuminate\Http\Response
     */
    public function deleteAttachment()
    {

        //check if file exists in the database
        $attachment = \App\Models\Attachment::Where('attachment_uniqiueid', request()->route('uniqueid'))->first();

        //confirm thumb exists
        if ($attachment->attachment_directory != '') {
            if (Storage::exists("files/$attachment->attachment_directory")) {
                Storage::deleteDirectory("files/$attachment->attachment_directory");
            }
        }

        $attachment->delete();

        //hide and remove row
        $jsondata['dom_visibility'][] = array(
            'selector' => '#card_attachment_' . $attachment->attachment_uniqiueid,
            'action' => 'slideup-slow-remove',
        );

        //response
        return response()->json($jsondata);
    }

    /**
     * download task attachment
     * @param int $id task id
     * @return \Illuminate\Http\Response
     */
    public function downloadAttachment()
    {

        //check if file exists in the database
        $attachment = \App\Models\Attachment::Where('attachment_uniqiueid', request()->route('uniqueid'))->first();

        //confirm thumb exists
        if ($attachment->attachment_filename != '') {
            $file_path = "files/$attachment->attachment_directory/$attachment->attachment_filename";
            if (Storage::exists($file_path)) {
                return Storage::download($file_path);
            }
        }
        abort(404, __('lang.file_not_found'));
    }

    /**
     * delete a task comment
     * @param object DestroyRepository instance of the repository
     * @param object Comment instance of the comment model object
     * @param int $id task id
     * @return \Illuminate\Http\Response
     */
    public function deleteComment(DestroyRepository $destroyrepo, Comment $comment, $id)
    {

        //delete comment
        $destroyrepo->destroyComment($id);

        //hide and remove row
        $jsondata['dom_visibility'][] = array(
            'selector' => '#card_comment_' . $comment->comment_id,
            'action' => 'slideup-slow-remove',
        );

        //response
        return response()->json($jsondata);
    }

    /**
     * delete checklist
     * @param object Checklist instance of the request object
     * @param object ChecklistRepository instance of the repository
     * @param int $id task id
     * @return \Illuminate\Http\Response
     */
    public function deleteChecklist(Checklist $checklist, ChecklistRepository $checklistrepo)
    {

        //check if file exists in the database
        $checklist = $checklist::find(request()->route('checklistid'));

        //some data
        $resource_id = $checklist->checklistresource_id;
        $checklist_id = $checklist->checklist_id;

        //delete
        $checklist->delete();

        //checklists
        request()->merge([
            'checklistresource_type' => 'task',
            'checklistresource_id' => $resource_id,
        ]);
        $checklists = $checklistrepo->search();

        //reponse payload
        $payload = [
            'progress' => $this->checklistProgress($checklists),
            'action' => 'delete',
            'checklistid' => $checklist_id,
        ];

        //show the form
        return new ChecklistResponse($payload);
    }

    /**
     * delete checklist
     * @param object Checklist instance of the request validation object
     * @param object ChecklistRepository instance of the repository
     * @param int $id task id
     * @return \Illuminate\Http\Response
     */
    public function toggleChecklistStatus(Checklist $checklist, ChecklistRepository $checklistrepo)
    {

        //check if file exists in the database
        $checklist = $checklist::find(request()->route('checklistid'));

        if (request('card_checklist') == 'on') {
            $checklist->checklist_status = 'completed';
        } else {
            $checklist->checklist_status = 'pending';
        }

        //save
        $checklist->save();

        //checklists
        request()->merge([
            'checklistresource_type' => 'task',
            'checklistresource_id' => $checklist->checklistresource_id,
        ]);
        $checklists = $checklistrepo->search();

        //reponse payload
        $payload = [
            'progress' => $this->checklistProgress($checklists),
        ];

        //show the form
        return new ChecklistResponse($payload);
    }

    /**
     * create the checklists progress bar data
     * @param object checklists instance of the checklists model object
     * @return object
     */
    private function checklistProgress($checklists)
    {

        $progress['bar'] = 'w-0'; //css width %
        $progress['completed'] = '---';

        //sanity - make sure this is a valid tasks object
        if ($checklists instanceof \Illuminate\Pagination\LengthAwarePaginator) {
            $count = 0;
            $completed = 0;
            foreach ($checklists as $checklist) {
                if ($checklist->checklist_status == 'completed') {
                    $completed++;
                }
                $count++;
            }
            //finial
            $progress['completed'] = "$completed/$count";
            if ($count > 0) {
                $percentage = round(($completed / $count) * 100);
                $progress['bar'] = "w-$percentage";
            }
        }

        return $progress;
    }

    /**
     * apply permissions.
     * @param object $task instance of the task model object
     * @return object
     */
    private function applyPermissions($task = '')
    {


        //sanity - make sure this is a valid task object
        if ($task instanceof \App\Models\Task) {
            //edit permissions
            $task->permission_edit_task = $this->taskpermissions->check('edit', $task);
            //delete permissions
            $task->permission_delete_task = $this->taskpermissions->check('delete', $task);
            //delete participate
            $task->permission_participate = $this->taskpermissions->check('participate', $task);
            //super user
            $task->permission_assign_users = $this->taskpermissions->check('assign-users', $task);
            //super user
            $task->permission_super_user = $this->taskpermissions->check('super-user', $task);
        }
    }

    /**
     * apply permissions to each comment
     * @param object $comment instance of the comment model object
     * @return object
     */
    private function applyCommentPermissions($comment = '')
    {

        //sanity - make sure this is a valid object
        if ($comment instanceof \App\Models\Comment) {
            //delete permissions
            $comment->permission_delete_comment = $this->commentpermissions->check('delete', $comment);
        }
    }

    /**
     * apply permissions to each attachment
     * @param object $attachment instance of the attachment model object
     * @return object
     */
    private function applyAttachmentPermissions($attachment = '')
    {

        //sanity - make sure this is a valid object
        if ($attachment instanceof \App\Models\Attachment) {
            //delete permissions
            $attachment->permission_delete_attachment = $this->attachmentpermissions->check('delete', $attachment);
        }
    }

    /**
     * apply permissions to each checklist
     * @param object $checklist instance of the checklist model object
     * @return object
     */
    private function applyChecklistPermissions($checklist = '')
    {

        //sanity - make sure this is a valid object
        if ($checklist instanceof \App\Models\Checklist) {
            //delete permissions
            $checklist->permission_edit_delete_checklist = $this->checklistpermissions->check('edit-delete', $checklist);
        }
    }

    /**
     * update a cards position (kanban drag & drop)
     * @return null
     */
    public function updatePosition()
    {


        //validation
        if (!request()->filled('status')) {
            abort(409, __('lang.error_request_could_not_be_completed'));
        }
        if (!array_key_exists(request('status'), config('settings.task_statuses'))) {
            abort(409, __('lang.error_request_could_not_be_completed'));
        }
        if (!$task = $this->taskmodel::find(request('task_id'))) {
            abort(409, __('lang.error_request_could_not_be_completed'));
        }

        //get the task
        $tasks = $this->taskrepo->search(request('task_id'));
        $task = $tasks->first();

        //old status
        $old_status = $task->task_status;

        //(scenario - 1) card is placed in between 2 other cards
        if (is_numeric(request('previous_task_id')) && is_numeric(request('next_task_id'))) {
            //get previous task
            if (!$previous_task = $this->taskmodel::find(request('previous_task_id'))) {
                abort(409, __('lang.error_request_could_not_be_completed'));
            }
            //get next task
            if (!$next_task = $this->taskmodel::find(request('next_task_id'))) {
                abort(409, __('lang.error_request_could_not_be_completed'));
            }
            //calculate this tasks new position & update it
            $new_position = ($previous_task->task_position + $next_task->task_position) / 2;
            $task->task_position = $new_position;
            $task->task_status = request('status');
            $task->save();
        }

        //(scenario - 2) card is placed at the end of a list
        if (is_numeric(request('previous_task_id')) && !request()->filled('next_task_id')) {
            //get previous task
            if (!$previous_task = $this->taskmodel::find(request('previous_task_id'))) {
                abort(409, __('lang.error_request_could_not_be_completed'));
            }
            //calculate this tasks new position & update it
            $new_position = $previous_task->task_position + config('settings.db_position_increment');
            $task->task_position = $new_position;
            $task->task_status = request('status');
            $task->save();
        }

        //(scenario - 3) card is placed at the start of a list
        if (is_numeric(request('next_task_id')) && !request()->filled('previous_task_id')) {
            //get next task
            if (!$next_task = $this->taskmodel::find(request('next_task_id'))) {
                abort(409, __('lang.error_request_could_not_be_completed'));
            }
            //calculate this tasks new position & update it
            $new_position = $next_task->task_position / 2;
            $task->task_position = $new_position;
            $task->task_status = request('status');
            $task->save();
        }

        //(scenario - 4) card is placed on an empty board
        if (!request()->filled('previous_task_id') && !request()->filled('next_task_id')) {
            //update only status
            $task->task_status = request('status');
            $task->save();
        }

        //status was changed - record event
        if ($old_status != $task->task_status) {
            //get refreshed task
            $tasks = $this->taskrepo->search(request('task_id'));
            $task = $tasks->first();

            /** ----------------------------------------------
             * record event [status]
             * ----------------------------------------------*/
            $data = [
                'event_creatorid' => auth()->id(),
                'event_item' => 'status',
                'event_item_id' => '',
                'event_item_lang' => 'event_changed_task_status',
                'event_item_content' => $task->task_status,
                'event_item_content2' => '',
                'event_parent_type' => 'task',
                'event_parent_id' => $task->task_id,
                'event_parent_title' => $task->task_title,
                'event_show_item' => 'yes',
                'event_show_in_timeline' => 'no',
                'event_clientid' => $task->task_clientid,
                'eventresource_type' => 'project',
                'eventresource_id' => $task->task_projectid,
                'event_notification_category' => 'notifications_tasks_activity',
            ];
            //record event
            if ($event_id = $this->eventrepo->create($data)) {
                //get users
                $users = $this->taskpermissions->check('users', $task);
                //record notification
                $emailusers = $this->trackingrepo->recordEvent($data, $users, $event_id);
            }

            /** ----------------------------------------------
             * send email [status]
             * ----------------------------------------------*/
            if (isset($emailusers) && is_array($emailusers)) {
                $data = [];
                //send to users
                if ($users = \App\Models\User::WhereIn('id', $emailusers)->get()) {
                    foreach ($users as $user) {
                        $mail = new \App\Mail\TaskStatusChanged($user, $data, $task);
                        $mail->build();
                    }
                }
            }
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
                "Sale Order",
            ],
            'crumbs_special_class' => 'list-pages-crumbs',
            'page' => 'Sale Order',
            'no_results_message' => __('lang.no_results_found'),
            'quo' => 'active',
            'sidepanel_id' => 'sidepanel-filter-tasks',
            'dynamic_search_url' => url('sale-order/search?action=search&taskresource_id=' . request('taskresource_id') . '&taskresource_type=' . request('taskresource_type')),
            'add_button_classes' => '',
            'load_more_button_route' => 'sale-order',
            'source' => 'list',
        ];

        //default modal settings (modify for sepecif sections)
        $page += [
            'add_modal_title' => "Sale Order",
            'add_modal_create_url' => url('sale-order/create?taskresource_id=' . request('taskresource_id') . '&taskresource_type=' . request('taskresource_type')),
            'add_modal_action_url' => url('sale-order?taskresource_id=' . request('taskresource_id') . '&taskresource_type=' . request('taskresource_type') . '&count=' . ($data['count'] ?? '')),
            'add_modal_action_ajax_class' => '',
            'add_modal_action_ajax_loading_target' => 'commonModalBody',
            'add_modal_action_method' => 'POST',
        ];

        //tasks list page
        if ($section == 'tasks') {
            $page += [
                'meta_title' => "Sale Order",
                'heading' => 'Sale Order',
                'saleorder-menu' => 'active',
            ];
            return $page;
        }

        //task page
        if ($section == 'task') {
            //adjust
            $page['page'] = 'task';
            //add
            $page += [];
            return $page;
        }

        //ext page settings
        if ($section == 'ext') {

            $page += [
                'list_page_actions_size' => 'col-lg-12',
            ];
            return $page;
        }

        //create new resource
        if ($section == 'create') {
            $page += [
                'section' => 'create',
            ];
            return $page;
        }

        //edit new resource
        if ($section == 'edit') {
            $page += [
                'section' => 'edit',
            ];
            return $page;
        }

        //return
        return $page;
    }

    //-------------------------------testing for sale order show page setting------------------------------------------//

    /**
     * data for the stats widget
     * @return array
     */
    private function statsWidget($data = array())
    {


        // //get expense (all rows - for stats etc)
        // $count_in_progress = $this->taskrepo->search('', ['stats' => 'Draft']);

        // $count_testing = $this->taskrepo->search('', ['stats' => 'accepted']);
        // $count_awaiting_feedback = $this->taskrepo->search('', ['stats' => 'Expired']);
        // $count_completed = $this->taskrepo->search('', ['stats' => 'declined']);

        // //default values
        // $stats = [
        //     [
        //         'value' => $count_in_progress,
        //         'title' =>  __('lang.pending'),
        //         'percentage' => '100%',
        //         'color' => 'bg-blue',
        //     ],
        //     [
        //         'value' => $count_testing,
        //         'title' =>  __('lang.accepted'),
        //         'percentage' => '100%',
        //         'color' => runtimeTaskStatusColors('testing', 'background'),
        //     ],
        //     [
        //         'value' => $count_awaiting_feedback,
        //         'title' => __('lang.expired'),
        //         'percentage' => '100%',
        //         'color' => runtimeTaskStatusColors('awaiting_feedback', 'background'),
        //     ],
        //     [
        //         'value' => $count_completed,
        //         'title' =>__('lang.declined'),
        //         'percentage' => '100%',
        //         'color' => runtimeTaskStatusColors('completed', 'background'),
        //     ],
        // ];

        // //return
        // return $stats;
        // this os  nn
        //stats
        $count_new = $this->estimaterepo->search('', ['stats' => 'count-new']);
        $count_accepted = $this->estimaterepo->search('', ['stats' => 'count-accepted']);
        $count_declined = $this->estimaterepo->search('', ['stats' => 'count-declined']);
        $count_expired = $this->estimaterepo->search('', ['stats' => 'count-expired']);

        $sum_new = $this->estimaterepo->search('', ['stats' => 'sum-new']);
        $sum_accepted = $this->estimaterepo->search('', ['stats' => 'sum-accepted']);
        $sum_declined = $this->estimaterepo->search('', ['stats' => 'sum-declined']);
        $sum_expired = $this->estimaterepo->search('', ['stats' => 'sum-expired']);

        //default values
        $stats = [
            [
                'value' => runtimeMoneyFormat($sum_new),
                'title' => __('lang.pending') . " ($count_new)",
                'percentage' => '100%',
                'color' => 'bg-info',
            ],
            [
                'value' => runtimeMoneyFormat($sum_accepted),
                'title' => __('lang.accepted') . " ($count_accepted)",
                'percentage' => '100%',
                'color' => 'bg-success',
            ],
            [
                'value' => runtimeMoneyFormat($sum_expired),
                'title' => __('lang.expired') . " ($count_expired)",
                'percentage' => '100%',
                'color' => 'bg-warning',
            ],
            [
                'value' => runtimeMoneyFormat($sum_declined),
                'title' => __('lang.declined') . " ($count_declined)",
                'percentage' => '100%',
                'color' => 'bg-danger',
            ],
        ];
        //return
        return $stats;
        // this os  nn
    }
}
