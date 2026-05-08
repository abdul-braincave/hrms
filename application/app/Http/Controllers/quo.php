<?php

/** --------------------------------------------------------------------------------
 * This controller manages all the business logic for tasks
 *
 * @package    Grow CRM
 * @author     NextLoop
 *----------------------------------------------------------------------------------*/

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use App\Http\Responses\Quo\ChangeStatusResponse;
use App\Http\Requests\Quo\TaskStoreUpdate;
use App\Http\Responses\Quo\AttachFilesResponse;
use App\Http\Responses\Quo\ChecklistResponse;
use App\Http\Responses\Quo\CreateResponse;
use App\Http\Responses\Quo\DestroyResponse;
use App\Http\Responses\Quo\IndexKanbanResponse;
use App\Http\Responses\Quo\IndexListResponse;
use App\Http\Responses\Quo\ShowResponse;
use App\Http\Responses\Quo\StoreChecklistResponse;
use App\Http\Responses\Quo\StoreCommentResponse;
use App\Http\Responses\Quo\StoreResponse;
use App\Http\Responses\Quo\TimerStartResponse;
use App\Http\Responses\Quo\TimerStopResponse;
use App\Http\Responses\Quo\UpdateChecklistResponse;
use App\Http\Responses\Quo\UpdateErrorResponse;
use App\Http\Responses\Quo\UpdateResponse;
use App\Http\Responses\Quo\UpdateStatusResponse;
use App\Mail\TaskStatusChanged;
use App\Models\Checklist;
use App\Models\Comment;
use App\Models\Quos;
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
use App\Repositories\QuoRepository;
use App\Repositories\TimerRepository;
use App\Repositories\UserRepository;
use App\Rules\CheckBox;
use App\Repositories\EstimateRepository;
use Barryvdh\DomPDF\Facade\Pdf as PDF;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Image;
use Intervention\Image\Exception\NotReadableException;
use Illuminate\Support\Facades\Validator;
use Symfony\Contracts\Service\Attribute\Required;
use App\Http\Controllers\Invoices;
use Illuminate\Support\Facades\Gate;

class quo extends Controller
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

    public function __construct(QuoRepository $taskrepo, EstimateRepository $estimaterepo, TagRepository $tagrepo, UserRepository $userrepo, TimerRepository $timerrepo, QuoPermissions $taskpermissions, CommentPermissions $commentpermissions, AttachmentPermissions $attachmentpermissions, ChecklistPermissions $checklistpermissions, EventRepository $eventrepo, EventTrackingRepository $trackingrepo, EmailerRepository $emailerrepo, Quos $taskmodel)
    {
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
        $this->middleware('auth');

        //route middleware
        $this->middleware('quoMiddlewareTimer')->only(['timerStart', 'timerStop', 'timerStopAll']);

        //Permissions on methods
        $this->middleware('quoMiddlewareIndex')->only(['index', 'update', 'toggleStatus', 'store', 'show', 'customModalCreate', 'customModalStore', 'products', 'billingTab', 'shippingTab', 'invoiceTab', 'filesTab', 'updateStartDate', 'updateDueDate', 'updateStatus', 'updatePriority', 'updateVisibility', 'updateMilestone', 'updateAssigned', 'timerStart', 'timerStop', 'timerStopAll']);

        // $this->middleware('quoMiddlewareCreate')->only(['create', 'store']);

        // $this->middleware('quoMiddlewareShow')->only([
        //     'show',
        // ]);

        // $this->middleware('saleOrderMiddlewareShow')->only(['show']);
        // $this->middleware('saleOrderMiddlewareCustomModalCreate')->only(['customModalCreate']);
        // $this->middleware('saleOrderMiddlewareCustomModalStore')->only(['customModalStore']);
        // $this->middleware('saleOrderMiddlewareBillingTab')->only(['products', 'billingTab', 'shippingTab', 'invoice', 'filesTab']);

        $this->middleware('quoMiddlewareEdit')->only(['updateDescription', 'updateTitle', 'updateStartDate', 'updateDueDate', 'updateStatus', 'updatePriority', 'updateVisibility', 'updateMilestone', 'updateAssigned', 'storeChecklist']);

        $this->middleware('quoMiddlewareParticipate')->only(['storeComment', 'attachFiles']);

        $this->middleware('quoMiddlewareDeleteAttachment')->only(['deleteAttachment']);

        $this->middleware('quoMiddlewareDownloadAttachment')->only(['downloadAttachment']);

        $this->middleware('quoMiddlewareDeleteComment')->only(['deleteComment']);

        $this->middleware('quoMiddlewareEditDeleteChecklist')->only(['updateChecklist', 'deleteChecklist', 'toggleChecklistStatus']);

        // $this->middleware('quoMiddlewareDestroy')->only([
        //     'destroy',
        // ]);
        $this->middleware('saleOrderMiddlewareDestroy')->only(['destroy']);

        $this->middleware('quoMiddlewareAssign')->only(['updateAssigned']);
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
    public function indexList()
    {
    //     abort_unless(
    //     Gate::allows('permission', ['105.5.4', '105.5.4.1', '105.5.4.2', '105.5.4.3', '105.5.4.4']),
    //     403,
    //     'You do not have permission to perform this action.'
    // );
        //defaults
        $milestones = [];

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

        //basic page settings
        $page = $this->pageSettings('tasks', ['count' => $count]);

        //page setting for embedded view
        if (request('source') == 'ext') {
            $page = $this->pageSettings('ext', ['count' => $count]);
        }

        //get all tags (type: lead) - for filter panel
        $tags = $this->tagrepo->getByType('task');
        //get all milestones if viewing from project page (for use in filter panel)
        if (request()->filled('taskresource_id') && request('taskresource_type') == 'project') {
            $milestones = \App\Models\Milestone::Where('milestone_projectid', request('taskresource_id'))->get();
        }

        $quotationDataSet = DB::table('quotation');
//             if (Gate::allows('permission', ['3005'])) {
// dd(auth()->id());
//     $quotationDataSet->where('created_by', auth()->id());
// }

$quotationDataSet = $quotationDataSet->get();

        // $quotationDataSet = DB::table('quotation')->whereNull('original_quotation_id')->get();

        //$saleorderDatas = collect($saleorderDataSet);

        //merge data
        $tasks->getCollection()->transform(function ($tasks) use ($quotationDataSet) {
            $extra = $quotationDataSet->firstWhere('quotation_no', $tasks->quo_number);

            if ($extra) {
                foreach ($extra as $key => $value) {
                    $tasks->$key = $value;
                }
            }

            return $tasks;
        });

        //reponse payload
        $payload = [
            'page' => $page,
            'milestones' => $milestones,
            'tasks' => $tasks,
            'quos' => $tasks,
            'stats' => $this->statsWidget(),
            'tags' => $tags,
        ];

        //show the view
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
            'tasks' => $tasks,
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

    public function changeStatus($id)
    {
        //get the estimate
        $estimate = DB::table('quos')->Where('task_id', $id)->first();
        //reponse payload
        $payload = [
            'estimate' => $estimate,
        ];

        //show the form
        foreach ($payload as $key => $value) {
            $$key = $value;
        }

        //render the form
        $html = view('pages/quos/components/actions/change-status', compact('estimate'))->render();
        $jsondata['dom_html'][] = [
            'selector' => '#actionsModalBody',
            'action' => 'replace',
            'value' => $html,
        ];

        $jsondata['dom_visibility'][] = ['selector' => '#actionsModalFooter', 'action' => 'show'];

        //ajax response
        return response()->json($jsondata);
    }

    public function changeStatusUpdate($id)
    {
        if ($id) {
            $estimate = DB::table('estimates')->Where('bill_estimateid', $id)->first();
            $task = DB::table('quos')->Where('task_id', $id)->first();

            //update the estimate
            DB::table('quos')
                ->Where('task_id', $id)
                ->update(['task_status' => request('bill_status')]);
            // $task->save();
            DB::table('estimates')
                ->Where('bill_estimateid', $id)
                ->update(['bill_status' => 'new']);

            DB::table('quotation')
                ->Where('quotation_no', $task->quo_number)
                ->update(['status' => request('bill_status')]);
            // $estimate->save();
        } else {
            //validate the estimate exists
            $estimate = DB::table('estimates')->Where('bill_estimateid', request('iiid'))->first();
            $task = DB::table('quos')->Where('task_id', request('iiid'))->first();

            //update the estimate
            DB::table('quos')
                ->Where('task_id', $id)
                ->update(['task_status' => request('bill_status') == 'new' ? 'Approval_from_Management' : request('bill_status')]);
            //$task->save();
            DB::table('estimates')
                ->Where('bill_estimateid', $id)
                ->update(['bill_status' => request('bill_status')]);

            DB::table('quotation')
                ->Where('quotation_no', $task->quo_number)
                ->update(['status' => request('bill_status')]);
            //$estimate->save();
        }
        // //get refreshed estimate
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
        $jsondata['notification'] = ['type' => 'success', 'value' => __('lang.request_has_been_completed')];
        $jsondata['redirect_url'] = url('/quo');
        return response()->json($jsondata);
    }

    /**
     * Show the form for creating a new task
     * @param object CategoryRepository instance of the repository
     * @return \Illuminate\Http\Response
     */
    public function create(CategoryRepository $categoryrepo)
    {

        //default
        $milestones = [];

        //page settings
        $page = $this->pageSettings('create');

        //get tags
        $tags = $this->tagrepo->getByType('task');
        $t = request()->input('taskresource_id');
        //milestones
        if (request()->filled('taskresource_id') && request('taskresource_type') == 'project') {
            $milestones = \App\Models\Milestone::Where('milestone_projectid', request('taskresource_id'))->get();
        }

        //reponse payload
        $payload = [
            'page' => $page,
            'tags' => $tags,
            'milestones' => $milestones,
            't' => $t,
            'stats' => $this->statsWidget(),
        ];

        //show the form
        return new CreateResponse($payload);
    }

    /**
     * Store a newly created task in storage.
     * @param object TaskStoreUpdate instance of the request validation object
     * @param object TaskAssignedRepository instance of the repository
     * @return \Illuminate\Http\Response
     */
    public function store(TaskStoreUpdate $request, QuoAssignedRepository $assignedrepo)
    {
        $validator = Validator::make(request()->all(), [
            'company_id' => 'required|numeric',
            'bill_clientid' => 'required|numeric',
            'q_title' => 'required|string',
            'quotation_amount' => 'required|numeric|min:1',
            'bill_date' => 'required|date',
            'bill_expiry_date' => 'required|date',
            'products_json' => 'required|string',
            'payment_schedule_json' => 'required|string',
            'site_address' => 'nullable|string',
            'pic_name' => 'nullable|string',
            'pic_contact' => 'nullable|string',
            'pic_email' => 'nullable|string',
        ]);

        if ($validator->fails()) {
            $jsondata['notification'] = ['type' => 'error', 'value' => $validator->errors()->first()];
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
        if (!($task_id = $this->taskrepo->create($position))) {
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
                'filter_task_status' => request('task_status'),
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

    //-------------------------testing new show function--------------------------------------//

    public function show($id)
    {
        // 1. Fetch main quotation
        $quotation = DB::table('quotation')->where('quotation_id', $id)->first();

        if (!$quotation) {
            abort(404);
        }

        // 2. Load related data
        $items = DB::table('quotation_items')->where('quotation_id', $id)->get();

        $customer = DB::table('clients')->where('client_id', $quotation->customer_id)->first();

        $quotation->items = $items;
        $quotation->customer = $customer;

        // 3. Page settings
        $page = $this->pageSettingsSaleorderDetails('quotation', quotation: (object) $quotation);

        // 4. Which tab is active?
        $segment2 = request()->segment(2);

        $validTabs = ['products', 'billing', 'quotation', 'overview', 'invoice', 'files', 'payment', 'list'];

        if (in_array($segment2, $validTabs)) {
            $active = $segment2;
        } else {
            $active = 'overview';
        } // products, billing, quotation, etc.

        $page['active_tab'] = $active;

        //---test switch -----//
        switch ($active) {
            case 'products':
                $page['dynamic_url'] = url("/quo/products?quotation_id=$id");
                $page['tabmenu_products'] = 'active';
                break;

            case 'billing':
                $page['dynamic_url'] = url("/quo/billing?quotation_id=$id");
                $page['tabmenu_billing'] = 'active';
                break;

            case 'quotation':
                $page['dynamic_url'] = url("/quo/quotation?quotation_id=$id");
                $page['tabmenu_quotation'] = 'active';
                break;

            case 'invoice':
                $page['dynamic_url'] = url("/quo/invoice?quotation_id=$id");
                $page['tabmenu_invoice'] = 'active';
                break;

            case 'files':
                $page['dynamic_url'] = url("/quo/files?quotation_id=$id");
                $page['tabmenu_files'] = 'active';
                break;

            case 'payment':
                $page['dynamic_url'] = url("/quo/payment?quotation_id=$id");
                $page['tabmenu_payment'] = 'active';
                break;
            case 'list':
                $page['dynamic_url'] = url("/quo/list?quotation_id=$id");
                $page['tabmenu_payment'] = 'active';
                break;

            default:
                $page['dynamic_url'] = url("/quo/overview?quotation_id=$id");
                $page['tabmenu_overview'] = 'active';
                break;
        }


        return new ShowResponse([
            'page' => $page,
            'quotation' => $quotation
        ]);
    }

    private function pageSettingsSaleorderDetails($section = '', $quotation = null)
    {
        $page = [
            'crumbs' => ['Quotation Details'],
            'crumbs_special_class' => 'list-pages-crumbs',
            'page' => 'quotation_details',
            'no_results_message' => __('lang.no_results_found'),

            'mainmenu_sales' => 'active',
            'submenu_quotation' => 'active',

            'sidepanel_id' => 'sidepanel-filter-quotation',
            'dynamic_search_url' => url('quo/search'),
        ];

        if ($section === 'quotation') {
            $page['meta_title'] = 'Quotation ' . $quotation->quotation_no;
            $page['heading'] = 'Quotation - ' . $quotation->quotation_no;
            $page['quotation_id'] = $quotation->quotation_id;
        }

        return $page;
    }

    // -------------------testing custome modal--------------------//

    public function customModalCreate(Request $request)
    {
        // dd($page['heading']);
        $type = $request->query('type', 'products'); // products|billing|shipping
        $quotation_id = (int) $request->query('quotation_id', 0);
        $source = $request->query('source', 'quotation');
        // Basic validation - we allow $quotation_id = 0 (for forms that don't require it)
        if (!$quotation_id && in_array($type, ['products', 'billing', 'shipping'])) {
            // If you want to require id for products/billing/shipping, uncomment:
            return response()->json(['notification' => ['type' => 'error', 'value' => 'Missing quotation id']], 422);
        }

        // prepare html for modal body from blade partials in pages/quo/modals/
        $html = '';
        switch ($type) {
            case 'products':

                $products = DB::table('product')->get();
                $gstList = DB::table('xin_gst')->get();
                $quotation = DB::table('quotation')->where('quotation_id', $quotation_id)->select('quotation_for', 'customer_id', 'quotation_amount')->first();

                $companyState = null;
                $clientState = null;

                if ($quotation) {
                    $companyState = DB::table('xin_companies')->where('company_id', $quotation->quotation_for)->value('state');

                    $clientState = DB::table('clients')->where('client_id', $quotation->customer_id)->value('client_billing_state');
                }
                // Fetch existing products for this quotation
                $quotationItems = DB::table('quotation_items')->where('quotation_id', $quotation_id)->get();
                $html = view('pages.quo.modals.products', compact('products', 'quotation_id', 'gstList', 'companyState', 'clientState', 'quotation', 'quotationItems', 'source'))->render();
                break;

            // $products = DB::table('product')->get();
            // $gstList = DB::table('xin_gst')->get();

            // if ($source === 'sales') {
            //     // -------------------------
            //     // SALES FETCH
            //     // -------------------------
            //     $quotation = DB::table('saleorder')
            //         ->where('saleorder_id', $quotation_id)
            //         ->select('saleorder_for as quotation_for', 'customer_id as customer_id', 'saleorder_amount as quotation_amount')
            //         ->first();

            //     // Existing products for sales
            //     $quotationItems = DB::table('saleorder_items')
            //         ->where('saleorder_id', $quotation_id)
            //         ->get();

            // } else {
            //     // -------------------------
            //     // QUOTATION FETCH (old way)
            //     // -------------------------
            //     $quotation = DB::table('quotation')
            //         ->where('quotation_id', $quotation_id)
            //         ->select('quotation_for', 'customer_id', 'quotation_amount')
            //         ->first();

            //     $quotationItems = DB::table('quotation_items')
            //         ->where('quotation_id', $quotation_id)
            //         ->get();
            // }

            // // Company & Client State
            // $companyState = $quotation
            //     ? DB::table('xin_companies')->where('company_id', $quotation->quotation_for)->value('state')
            //     : null;

            // $clientState = $quotation
            //     ? DB::table('clients')->where('client_id', $quotation->customer_id)->value('client_billing_state')
            //     : null;

            // // Return correct modal
            // $html = view('pages.quo.modals.products', compact(
            //     'products',
            //     'quotation_id',
            //     'gstList',
            //     'companyState',
            //     'clientState',
            //     'quotation',
            //     'quotationItems',
            //     'source'        // <-- IMPORTANT
            // ))->render();

            // break;

            case 'billing':
                $billing_id = (int) $request->query('record_id', 0);

                if ($billing_id > 0) {
                    // ----- EDIT MODE -----
                    if ($source === 'sales') {
                        $billing = DB::table('saleorder_billing_add')->where('billing_id', $billing_id)->first();
                    } else {

                // $billing_id = (int) $request->query('source', 0);

                        $billing = DB::table('quotation_billing_add')->where('billing_id', $billing_id)->first();
                    }

                    if (!$billing) {
                        return response()->json(
                            [
                                'notification' => ['type' => 'error', 'value' => 'Billing record not found'],
                            ],
                            422,
                        );
                    }
                } else {
                    // ----- ADD MODE -----
                    $billing = (object) [
                        'billing_id' => 0,
                        'quotation_id' => $quotation_id,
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

                $html = view('pages.quo.modals.billing', compact('billing', 'source'))->render();
                break;

            case 'shipping':
                $shipping_id = intval($request->query('record_id', 0));
                if ($shipping_id > 0) {
                    // EDIT MODE → load specific row
                    if ($source === 'sales') {
                        $shipping = DB::table('saleorder_shipping_add')->where('shipping_id', $shipping_id)->first();
                    } else {

                        $shipping = DB::table('quotation_shipping_add')->where('shipping_id', $shipping_id)->first();
                    }
                } else {
                    // ADD MODE → load empty form, DO NOT auto insert!
                    $shipping = (object) [
                        'shipping_id' => 0,
                        'quotation_id' => $quotation_id,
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
                if ($source === 'sales') {
                    $billingList = DB::table('saleorder_billing_add')->where('saleorder_id', $quotation_id)->get();
                } else {

                    $billingList = DB::table('quotation_billing_add')->where('quotation_id', $quotation_id)->get();
                }

                $html = view('pages.quo.modals.shipping', compact('shipping', 'billingList', 'source'))->render();
                break;

            case 'invoice':
                $invoice_id = (int) $request->query('record_id', 0);

                // quotation products (for auto load)
                $products = DB::table('saleorder_items')->where('saleorder_id', $quotation_id)->get();
                $saleorder = DB::table('saleorder')->where('saleorder_id', $quotation_id)->first();
                $saleorders = DB::table('saleorder')->where('saleorder_id', $quotation_id)->get();

                // payment terms
                $payment_terms = DB::table('xin_payment_term')->get();
                $products = DB::table('product')->get();
                $gstList  = DB::table('xin_gst')->get();
                // if ($invoice_id > 0) {
                //     $invoice = DB::table('invoices')->where('bill_invoiceid', $invoice_id)->first();

                //     // load existing invoice items
                //     $invoiceItems = DB::table('invoice_items')->where('bill_invoiceid', $invoice_id)->get();
                // } else {
                //     $invoice = (object) [
                //         'bill_invoiceid' => 0,
                //         'quotation_id' => $quotation_id,
                //         'bill_date' => '',
                //         'bill_due_date' => '',
                //         'bill_subtotal' => 0,
                //         'bill_tax_total_amount' => 0,
                //         'bill_final_amount' => 0,
                //         'bill_status' => 'draft',
                //         'bill_terms' => '',
                //         'bill_notes' => '',
                //     ];
                //     $invoiceItems = collect();
                // }


                $html = view('pages.quo.modals.invoice', compact('products', 'payment_terms', 'saleorders', 'saleorder', 'source', 'products', 'gstList'))->render();

                break;



            case 'files':
                $quotation_id = (int) $request->query('quotation_id', 0);
                // existing files for this quotation
                if ($source === 'sales') {
                    $filesList = DB::table('quotation_files')->where('saleorder_id', $quotation_id)->orderBy('created_at', 'desc')->get();
                } else {

                    $filesList = DB::table('quotation_files')->where('quotation_id', $quotation_id)->orderBy('created_at', 'desc')->get();
                }


                $html = view('pages.quo.modals.files', compact('quotation_id', 'filesList', 'source'))->render();
                break;
            case 'receivable':

                $invoiceId = $quotation_id;


                $invoice = DB::table('finance_invoice as fi')
                    ->leftJoin('saleorder as so', 'so.saleorder_id', '=', 'fi.saleorder_id')
                    ->leftJoin('clients as c', 'c.client_id', '=', 'fi.client_id')
                    ->leftJoin('projects as p', 'p.project_id', '=', 'fi.project_id')
                    ->where('fi.invoice_id', $invoiceId)
                    ->select(
                        'fi.*',
                        'so.saleorder_no',
                        'so.gst_type',

                        'c.*',
                        'p.*'
                    )
                    ->first();

                $items = DB::table('invoice_items')
                    ->where('bill_invoiceid', $invoiceId)
                    ->get();
                $pays = DB::table('xin_payment_method')->get();
                $html = view(
                    'pages.invoices.receivable_canvas',
                    compact('invoice', 'items', 'pays')
                )->render();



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
            'action' => 'show',
        ];

        // we will use our own JS initializer NXCustomModalInit
        // $jsondata['postrun_functions'][] = ['value' => 'NXCustomModalInit'];
        // $jsondata['postrun_functions'][] = [
        //     'value' => 'NXQuotationProductManage',
        // ];
        $jsondata['postrun_functions'][] = [
            'value' => 'NXQuotationProductModalGSTInit',
        ];

        // --------------------
        // MODAL TITLE
        // --------------------
        $isEdit = $request->query('record_id', 0) > 0;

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
    private function generateRevisionCode($originalQuotationId)
    {
        $revisionCount = DB::table('quotation')
            ->where('original_quotation_id', $originalQuotationId)
            ->count();

        return 'R' . ($revisionCount + 1);
    }

    // Helper function to generate a quotation number
    // private function generateQuotationNumber($revisionCode)
    // {
    //     $y = date('Y');
    //     $mm = date('m');
    //     $lastQuotation = DB::table('quotation')
    //         ->whereYear('created_datetime', $y)
    //         ->whereMonth('created_datetime', $mm)
    //         ->orderBy('quotation_id', 'desc')
    //         ->first();

    //     if ($lastQuotation) {
    //         $lastNumber = str_replace("UA/QTN/{$y}/{$mm}/", "", $lastQuotation->quotation_no);
    //         $newNumber = str_pad((int)$lastNumber + 1, 3, '0', STR_PAD_LEFT);
    //     } else {
    //         $newNumber = '001';
    //     }

    //     return "UA/QTN/{$y}/{$mm}/{$newNumber} {$revisionCode}";
    // }
    private function generateQuotationNumber($oldQuotationNo, $revisionCode)
    {
        // Remove existing revision if any (R1, R2, etc.)
        $baseQuotationNo = preg_replace('/\sR\d+$/', '', trim($oldQuotationNo));

        // Append new revision
        return $baseQuotationNo . ' ' . $revisionCode;
    }


    // Helper function to update the original quotation's revision code
    private function updateOriginalQuotationRevisionCode($originalQuotationId, $revisionCode)
    {
        $originalQuotation = DB::table('quotation')->where('quotation_id', $originalQuotationId)->first();
        $existingRevisions = explode(',', $originalQuotation->revision_code);
        $existingRevisions[] = $revisionCode;
        $newRevisionCode = implode(',', $existingRevisions);

        DB::table('quotation')
            ->where('quotation_id', $originalQuotationId)
            ->update(['revision_code' => $newRevisionCode]);
    }
    private function updateOriginalQuotationRevisionCode1($originalQuotationId, $revisionCode)
    {
        $originalQuotation = DB::table('quotation')->where('quotation_id', $originalQuotationId)->first();


        DB::table('quotation')
            ->where('quotation_id', $originalQuotationId)
            ->update(['revision_code' => $revisionCode]);
    }
    private function copyShippingAndBillingAddresses($originalQuotationId, $newQuotationId)
    {
        // Fetch the original shipping and billing addresses
        $originalShipping = DB::table('quotation_shipping_add')->where('quotation_id', $originalQuotationId)->where('default_b', 1)->first();
        $originalBilling = DB::table('quotation_billing_add')->where('quotation_id', $originalQuotationId)->where('default_b', 1)->first();

        // Copy shipping address
        if ($originalShipping) {
            DB::table('quotation_shipping_add')->insert([
                'quotation_id' => $newQuotationId,
                'address' => $originalShipping->address,
                'city' => $originalShipping->city,
                'state' => $originalShipping->state,
                'pincode' => $originalShipping->pincode,
                'country' => $originalShipping->country,
                'name' => $originalShipping->name,
                'email' => $originalShipping->email,
                'phone' => $originalShipping->phone,
                'phone' => $originalShipping->phone,
                'created_at' => now(),
                'updated_at' => now(),
                'default_b' => $originalShipping->default_b,

            ]);
        }

        // Copy billing address
        if ($originalBilling) {
            DB::table('quotation_billing_add')->insert([
                'quotation_id' => $newQuotationId,
                'address' => $originalBilling->address,
                'city' => $originalBilling->city,
                'state' => $originalBilling->state,
                'pincode' => $originalBilling->pincode,
                'country' => $originalBilling->country,
                'name' => $originalBilling->name,
                'email' => $originalBilling->email,
                'phone' => $originalBilling->phone,
                'created_at' => now(),
                'updated_at' => now(),
                'default_b' => $originalBilling->default_b,

            ]);
        }
    }
    private function copyPaymentSchedules($originalQuotationId, $newQuotationId, $totalGst)
    {
        // Fetch the original payment schedules from the parent quotation
        $originalPaymentSchedules = DB::table('saleorder_payment_schedules')
            ->where('quotation_id', $originalQuotationId)
            ->where('saleorder_id', null)

            ->get();
        //in this add the quo for the MOUNT BY THE NEW QUO NET DAY
        // Loop through and copy payment schedules to the new quotation
        foreach ($originalPaymentSchedules as $schedule) {
            // Calculate the new amount based on the percentage and new total (totalGst)
            $newAmount = ($schedule->amount_percentage / 100) * $totalGst;

            // Insert the new payment schedule record for the revised quotation
            DB::table('saleorder_payment_schedules')->insert([
                'saleorder_id' => null,  // Assuming it's null for this use case
                'quotation_id' => $newQuotationId,  // The new revised quotation ID
                'sr_no' => $schedule->sr_no,  // Copy the sequence number
                'amount_percentage' => $schedule->amount_percentage,  // Copy the amount percentage
                'amount' => $newAmount,  // The new calculated amount
                'payment_date' => $schedule->payment_date,
                'description' => $schedule->description ?? null,
                'milestone' => $schedule->milestone ?? null,
                'created_at' => now(),
                'updated_at' => now(),
            ]);
        }
    }

    private function handleSalesModalStore(Request $request)
    {
        $type = $request->input('type');
        // dd($request);
        if ($type === 'products') {
            $request->validate([
                'products_json' => 'required',
            ]);
            $saleorder_id = intval($request->input('quotation_id', 0));
            $products_json = $request->input('products_json', '[]');
            $items = json_decode($products_json, true);

            if (!is_array($items) || !$saleorder_id) {
                return response()->json(['notification' => ['type' => 'error', 'value' => 'Invalid data']], 422);
            }
            $saleorder = DB::table('saleorder')->where('saleorder_id', $saleorder_id)->first();

            $subtotal = 0;
            $totalGst = 0;

            foreach ($items as $it) {
                $gstAmount = ($it['price'] * $it['qty'] * $it['gst']) / 100;
                $rowTotal = $it['price'] * $it['qty'] + $gstAmount;

                $lineBase = $it['price'] * $it['qty'];
                $lineGst = ($lineBase * $it['gst']) / 100;

                $subtotal += $lineBase;
                $totalGst += $lineGst;

                $quo_item_quoid = DB::table('saleorder_items')->where('saleorder_id', $saleorder_id)->get();
                if (!empty($quo_item_quoid->saleorder_id)) {
                    DB::table('saleorder_items')
                        ->where('saleorder_id', $quo_item_quoid->saleorder_id)
                        ->update([
                            'saleorder_id' => $saleorder_id,
                            'saleorder_number' => $saleorder->saleorder_no,
                            'product_id' => $it['product_id'],
                            'product_name' => $it['product_name'],
                            'uom' => $it['uom'],
                            'unit_price' => $it['price'],
                            'quantity' => $it['qty'],

                            'gst_percent' => $it['gst'],
                            'gst_amount' => $gstAmount,
                            'row_total' => $rowTotal,

                            'created_at' => now(),
                            'updated_at' => now(),
                        ]);
                } else {
                    DB::table('saleorder_items')->insert([
                        'saleorder_id' => $saleorder_id,
                        'saleorder_number' => $saleorder->saleorder_no,
                        'product_id' => $it['product_id'],
                        'product_name' => $it['product_name'],
                        'uom' => $it['uom'],
                        'unit_price' => $it['price'],
                        'quantity' => $it['qty'],

                        'gst_percent' => $it['gst'],
                        'gst_amount' => $gstAmount,
                        'row_total' => $rowTotal,

                        'created_at' => now(),
                        'updated_at' => now(),
                    ]);
                }
            }

            $saleorder = DB::table('saleorder')->where('saleorder_id', $saleorder_id)->first();
            $grandTotal = (float) $subtotal + (float) $totalGst;
            $total = (float) $saleorder->saleorder_amount + (float) $grandTotal;

            $companyState = DB::table('xin_companies')->where('company_id', $saleorder->saleorder_for)->value('state');

            $clientState = DB::table('clients')->where('client_id', $saleorder->customer_id)->value('client_billing_state');

            // 3️⃣ Decide GST type
            $gstType = strcasecmp(trim($companyState), trim($clientState)) === 0 ? 'CGST_SGST' : 'IGST';

            // 4️⃣ Split GST
            $cgst = $sgst = $igst = 0;

            if ($gstType === 'CGST_SGST') {
                $cgst = $totalGst / 2;
                $sgst = $totalGst / 2;
            } else {
                $igst = $totalGst;
            }

            // 5️⃣ Update saleorder master table
            DB::table('saleorder')
                ->where('saleorder_id', $saleorder_id)
                ->update([
                    'subtotal_amount' => $subtotal,
                    'gst_type' => $gstType,
                    'gst_value' => $totalGst,
                    'saleorder_amount' => $total,
                    'modified_datetime' => now(),
                ]);
            // --------------------------------------------
            // UPDATE PAYMENT SCHEDULE ACCORDING TO NEW TOTAL
            // --------------------------------------------
            $paymentSchedules = DB::table('saleorder_payment_schedules')
                ->where('saleorder_id', $saleorder_id)
                ->get();

            foreach ($paymentSchedules as $ps) {

                $newAmount = ($ps->amount_percentage / 100) * $total; // NEW TOTAL FROM PRODUCTS UPDATE

                DB::table('saleorder_payment_schedules')
                    ->where('id', $ps->id)
                    ->update([
                        'amount' => $newAmount,
                        'updated_at' => now(),
                    ]);
            }

            // re-render products tab html and return to client in same dom_html array shape
            $items = DB::table('saleorder_items')->where('saleorder_id', $saleorder_id)->get();
            $html = view('pages.quo.tabs.products', compact('items'))->render();

            $jsondata['dom_html'][] = [
                'selector' => '#embed-content-container',
                'action' => 'replace',
                'value' => $html,
            ];

            $jsondata['notification'] = ['type' => 'success', 'value' => 'Products added'];
            $jsondata['postrun_functions'][] = ['value' => 'NXQuotationProductModalGSTInit']; // re-init product js if needed

            return response()->json($jsondata);
        }

        if ($type === 'billing') {
            // dd($request);
            $request->validate([
                'name'     => 'required',
                'email'    => 'required|email',
                'phone'    => 'required',
                'address'  => 'required',
                'city'     => 'required',
                'state'    => 'required',
                'pincode'  => 'required',
                'country'  => 'required',
            ]);

            $billing_id   = intval($request->input('billing_id', 0));
            $saleorder_id = intval($request->input('quotation_id', 0));

            $data = $request->only([
                'saleorder_id',
                'name',
                'email',
                'phone',
                'address',
                'city',
                'state',
                'pincode',
                'country'
            ]);

            // keep updated_at intact
            $data['updated_at'] = now();

            // Always keep default_b = NULL
            $data['default_b'] = null;

            if ($billing_id > 0) {

                // UPDATE
                DB::table('saleorder_billing_add')
                    ->where('billing_id', $billing_id)
                    ->update($data);
            } else {

                // INSERT
                $data['saleorder_id'] = $saleorder_id;
                $data['created_at']   = now();

                $billing_id = DB::table('saleorder_billing_add')
                    ->insertGetId($data);
            }

            // reload Billing tab
            $billingList = DB::table('saleorder_billing_add')
                ->where('saleorder_id', $saleorder_id)
                ->get();

            $html = view('pages.saleorder.tabs.billing', compact('billingList'))->render();

            return response()->json([
                'dom_html' => [
                    [
                        'selector' => '#embed-content-container',
                        'action'   => 'replace',
                        'value'    => $html,
                    ],
                ],
                'notification' => ['type' => 'success', 'value' => 'Billing saved'],
                'postrun_functions' => [
                    ['value' => 'NXBillingManage']
                ],
            ]);
        }


        if ($type === 'shipping') {

            $request->validate([
                'name'     => 'required',
                'email'    => 'required|email',
                'phone'    => 'required',
                'address'  => 'required',
                'city'     => 'required',
                'state'    => 'required',
                'pincode'  => 'required',
                'country'  => 'required',
            ]);
            // $saleorder_id = intval($request->input('quotation_id', 0));

            $shipping_id  = intval($request->input('shipping_id', 0));
            $saleorder_id = intval($request->input('quotation_id', 0));

            $data = $request->only([
                'saleorder_id',
                'name',
                'email',
                'phone',
                'address',
                'city',
                'state',
                'pincode',
                'country'
            ]);

            $data['updated_at'] = now();

            // keep default_b NULL
            $data['default_b'] = null;

            if ($shipping_id == 0) {

                // INSERT
                $data['saleorder_id'] = $saleorder_id;
                $data['created_at']   = now();

                $shipping_id = DB::table('saleorder_shipping_add')
                    ->insertGetId($data);
            } else {

                // UPDATE
                DB::table('saleorder_shipping_add')
                    ->where('shipping_id', $shipping_id)
                    ->update($data);
            }

            // reload Shipping tab
            $shippingList = DB::table('saleorder_shipping_add')
                ->where('saleorder_id', $saleorder_id)
                ->get();

            // $html = view('pages.saleorder.tabs.shipping', compact('shippingList'))->render();
            $html = view('pages.saleorder.tabs.shipping', ['shipping' => $shippingList])->render();


            return response()->json([
                'dom_html' => [
                    [
                        'selector' => '#embed-content-container',
                        'action'   => 'replace',
                        'value'    => $html,
                    ],
                ],
                'notification' => ['type' => 'success', 'value' => 'Shipping saved'],
                'postrun_functions' => [
                    ['value' => 'NXShippingManage']
                ],
            ]);
        }


        if ($type === 'invoice') {
            // TODO: handle Sales Invoice
        }

        if ($type === 'files') {
            $request->validate([
                'files.*' => 'required|mimes:jpg,jpeg,png,pdf|max:5120',
            ]);

            $quotation_id = intval($request->input('quotation_id', 0));

            if (!$quotation_id) {
                return response()->json(['notification' => ['type' => 'error', 'value' => 'Invalid sale order id']], 422);
            }

            $uploadedAny = false;
            $stored = [];

            if ($request->hasFile('files')) {
                $files = $request->file('files');
                foreach ($files as $file) {
                    if (!$file->isValid()) {
                        continue;
                    }

                    $filename = time() . '_' . preg_replace('/[^A-Za-z0-9.\-_]/', '_', $file->getClientOriginalName());
                    $path = $file->storeAs("quotation_files/sale_id_{$quotation_id}_docs", $filename, 'public');

                    $id = DB::table('quotation_files')->insertGetId([
                        'saleorder_id' => $quotation_id,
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
            $files = DB::table('quotation_files')->where('saleorder_id', $quotation_id)->orderBy('created_at', 'desc')->get();
            $html = view('pages.quo.tabs.files', compact('files'))->render();

            return response()->json([
                'dom_html' => [
                    [
                        'selector' => '#embed-content-container',
                        'action' => 'replace',
                        'value' => $html,
                    ],
                ],
                'notification' => ['type' => 'success', 'value' => 'Files uploaded'],
                'postrun_functions' => [['value' => 'ReloadFilesTab']],
            ]);
        }

        return response()->json([
            'notification' => ['type' => 'error', 'value' => 'Unknown sales type'],
        ], 422);
    }

    public function customModalStore(Request $request, QuoAssignedRepository $assignedrepo)
    {
        $source = $request->input('source', 'quotation');

        $type = $request->input('type', 'products');
        // dd($request);

        if ($source === 'sales') {


            return $this->handleSalesModalStore($request);
        } else if ($source === 'quotation') {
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

                // Fetch the original quotation
                $quotation = DB::table('quotation')->where('quotation_id', $quotation_id)->first();
                if ($quotation->revision_code) {

                    $original_quotation_id = $quotation_id;
                } else {


                    $original_quotation_id = $quotation->original_quotation_id;
                }


                if ($original_quotation_id) {
                    // Generate new revision code (R1, R2, ...)
                    $revisionCode = $this->generateRevisionCode($original_quotation_id);
                    // $newQuotationNo = $this->generateQuotationNumber($revisionCode);
                    $newQuotationNo = $this->generateQuotationNumber(
                        $quotation->quotation_no,
                        $revisionCode
                    );



                    $newQuotationId = DB::table('quotation')->insertGetId([
                        'quotation_no' => $newQuotationNo,
                        'quotation_for' => $quotation->quotation_for,
                        'gst_type'  => $quotation->gst_type,
                        'term_condition' => $quotation->term_condition,
                        'scoop' => $quotation->scoop,
                        'q_notes' => $quotation->q_notes,
                        'q_title' => $quotation->q_title,
                        'pic_name' => $quotation->pic_name,
                        'pic_email' => $quotation->pic_email,
                        'pic_phone' => $quotation->pic_phone,
                        'customer_id' => $quotation->customer_id,
                        'q_date' => now(),
                        'q_expire_date' => $quotation->q_expire_date,
                        'project_s_add' => $quotation->project_s_add,
                        'status' => 'Draft',
                        'original_quotation_id' => $original_quotation_id,
                        'revision_code' => null,
                        'modified_datetime' => now(),
                    ]);


                    $this->updateOriginalQuotationRevisionCode($original_quotation_id, $newQuotationId);
                } else {

                    $revisionCode = "R1";
                    // $newQuotationNo = $this->generateQuotationNumber($revisionCode);
                    $newQuotationNo = $this->generateQuotationNumber(
                        $quotation->quotation_no,
                        $revisionCode
                    );


                    $newQuotationId = DB::table('quotation')->insertGetId([
                        'quotation_no' => $newQuotationNo,
                        'quotation_for' => $quotation->quotation_for,
                        'q_title' => $quotation->q_title,
                        'gst_type'  => $quotation->gst_type,
                        'term_condition' => $quotation->term_condition,
                        'scoop' => $quotation->scoop,
                        'q_notes' => $quotation->q_notes,
                        'pic_name' => $quotation->pic_name,
                        'pic_email' => $quotation->pic_email,
                        'pic_phone' => $quotation->pic_phone,
                        'customer_id' => $quotation->customer_id,
                        'q_date' => now(),
                        'q_expire_date' => $quotation->q_expire_date,
                        'project_s_add' => $quotation->project_s_add,
                        'status' => 'Draft',
                        'original_quotation_id' => $quotation_id,
                        'revision_code' => null,
                        'modified_datetime' => now(),
                    ]);
                    $this->updateOriginalQuotationRevisionCode1($quotation_id, $newQuotationId);
                }


                $subtotal = 0;
                $totalGst = 0;

                foreach ($items as $item) {
                    $gstAmount = ($item['price'] * $item['qty'] * $item['gst']) / 100;
                    $rowTotal = ($item['price'] * $item['qty']) + $gstAmount;


                    $subtotal += $item['price'] * $item['qty'];
                    $totalGst += $gstAmount;


                    DB::table('quotation_items')->insert([
                        'quotation_id' => $newQuotationId,
                        'quotation_number' => $newQuotationNo,
                        'product_id' => $item['product_id'],
                        'product_name' => $item['product_name'],
                        'uom' => $item['uom'],
                        'unit_price' => $item['price'],
                        'quantity' => $item['qty'],
                        'gst_percent' => $item['gst'],
                        'gst_amount' => $gstAmount,
                        'row_total' => $rowTotal,
                        'created_at' => now(),
                        'updated_at' => now(),
                    ]);
                }

                $grandTotal = $subtotal + $totalGst;
                $this->copyPaymentSchedules($quotation_id, $newQuotationId, $grandTotal);
                $this->copyShippingAndBillingAddresses($quotation_id, $newQuotationId);


                DB::table('quotation')
                    ->where('quotation_id', $newQuotationId)
                    ->update([
                        'subtotal_amount' => $subtotal,
                        'gst_value' => $totalGst,
                        'quotation_amount' => $grandTotal,
                        'modified_datetime' => now(),
                    ]);

                $oldEstimate = DB::table('estimates')
                    ->where('bill_estimateid', $quotation_id)
                    ->first();

                if ($oldEstimate) {

                    $newEstimateData = (array) $oldEstimate;


                    $newEstimateData['bill_estimateid'] = $newQuotationId;


                    $newEstimateData['quotation_no']    = $newQuotationNo;
                    $newEstimateData['bill_creatorid']  = auth()->id();
                    $newEstimateData['bill_created']      = now();
                    $newEstimateData['bill_updated']      = now();


                    DB::table('estimates')->insert($newEstimateData);
                }

                $oldTask = DB::table('quos')
                    ->where('view_id', $quotation_id)
                    ->first();

                if ($oldTask) {

                    $newQuoData = (array) $oldTask;

                    $newQuoData['quo_number']   = $newQuotationNo;
                    $newQuoData['view_id']      = $newQuotationId;

                    if ($last = DB::table('quos')->orderBy('task_position', 'desc')->first()) {
                        $newQuoData['task_position'] = $last->task_position + config('settings.db_position_increment');
                    } else {
                        $newQuoData['task_position'] = config('settings.db_position_increment');
                    }

                    $newQuoData['task_created'] = now();
                    $newQuoData['task_updated'] = now();

                    unset($newQuoData['task_id']);

                    $newQuoTaskId = DB::table('quos')->insertGetId($newQuoData);
                }

                $assigned_users = [];
                // Add tags (same as in store function)
                $this->tagrepo->add('task', $newQuoTaskId);

                // Check if user is team
                if (auth()->user()->is_team) {
                    if (auth()->user()->role->role_assign_tasks == 'no') {
                        $assigned_users = $assignedrepo->add($newQuoTaskId, auth()->id());
                    } else {
                        $assigned_users = $assignedrepo->add($newQuoTaskId, '');
                    }
                }

                // Get the task object (friendly for rendering in blade template)
                $tasks = $this->taskrepo->search($newQuoTaskId, ['apply_filters' => false]);
                $task = $tasks->first();


                $this->processTask($task);

                $this->applyPermissions($task);

                foreach ($assigned_users as $assigned_user_id) {
                    if ($assigned_user = \App\Models\User::where('id', $assigned_user_id)->first()) {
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

                        // Record event
                        if ($event_id = $this->eventrepo->create($data)) {
                            // Record notification for assigned user (skip creator)
                            if ($assigned_user_id != auth()->id()) {
                                $emailusers = $this->trackingrepo->recordEvent($data, [$assigned_user_id], $event_id);
                            }
                        }

                        // Send email if enabled
                        if ($assigned_user_id != auth()->id() && $assigned_user->notifications_new_assignement == 'yes_email') {
                            $mail = new \App\Mail\TaskAssignment($assigned_user, $data, $task);
                            $mail->build();
                        }
                    }
                }


                // Return response
                return response()->json([
                    'notification' => ['type' => 'success', 'value' => 'Quotation revised successfully.'],
                    'new_quotation_id' => $newQuotationId,
                ]);
                //      $newQuotationUrl = url('/quo/' . $newQuotationId);  // Construct the URL dynamically, using the newQuotationId
                //  session()->flash('quotation_revised', [
                //         'message' => 'The quotation has been successfully revised.',
                //         'url' => $newQuotationUrl
                //     ]);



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
                    'country' => 'required',
                ]);

                $billing_id = intval($request->input('billing_id', 0));
                $quotation_id = intval($request->input('quotation_id', 0));
                // dd($billing_id,$quotation_id);
                $data = $request->only(['quotation_id', 'name', 'email', 'phone', 'address', 'city', 'state', 'pincode', 'country']);
                $data['updated_at'] = now();

                if ($billing_id > 0) {
                    // ----- UPDATE MODE -----
                    DB::table('quotation_billing_add')->where('billing_id', $billing_id)->update($data);
                } else {
                    // ----- INSERT MODE -----
                    $data['quotation_id'] = $quotation_id;
                    $data['created_at'] = now();

                    $billing_id = DB::table('quotation_billing_add')->insertGetId($data);
                }

                // Rebuild Billing Tab
                $billingList = DB::table('quotation_billing_add')->where('quotation_id', $quotation_id)->get();

                $html = view('pages.quo.tabs.billing', compact('billingList'))->render();

                return response()->json([
                    'dom_html' => [
                        [
                            'selector' => '#embed-content-container',
                            'action' => 'replace',
                            'value' => $html,
                        ],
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
                    'country' => 'required',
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
                    DB::table('quotation_shipping_add')->where('shipping_id', $shipping_id)->update($data);
                }

                // reload shipping tab
                $shipping = DB::table('quotation_shipping_add')->where('quotation_id', $quotation_id)->get();
                $html = view('pages.quo.tabs.shipping', compact('shipping'))->render();

                return response()->json([
                    'dom_html' => [
                        [
                            'selector' => '#embed-content-container',
                            'action' => 'replace',
                            'value' => $html,
                        ],
                    ],
                    'notification' => ['type' => 'success', 'value' => 'Shipping saved'],
                    'postrun_functions' => [['value' => 'NXShippingManage']],
                ]);
            }

            if ($type === 'invoice') {
                // $request->validate([
                //     'quotation_id_modal' => 'required|integer|min:1',
                //     'invoice_title' => 'required|string|max:255',
                //     'invoice_date' => 'required|date',
                //     'invoice_due_date' => 'required|date',
                //     'bill_status' => 'required',
                //     'products_json' => 'required',
                //     'subtotal' => 'required|numeric|min:0',
                //     'total_amount' => 'required|numeric|min:0',
                // ]);

                // $invoice_id = (int) $request->invoice_id_modal;
                // $quotation_id = (int) $request->quotation_id_modal;

                // $quotation = DB::table('quotation')->where('quotation_id', $quotation_id)->first();

                // if (!$quotation) {
                //     return response()->json(
                //         [
                //             'notification' => [
                //                 'type' => 'error',
                //                 'value' => 'Invalid quotation. Please reload the page.',
                //             ],
                //         ],
                //         422,
                //     );
                // }

                DB::beginTransaction();

                try {
                    // $invoiceData = [
                    //     'quotation_id' => $quotation_id,
                    //     'quotation_no' => $quotation->quotation_no ?? null,
                    //     'bill_clientid' => $quotation->customer_id ?? 0,
                    //     'bill_creatorid' => auth()->id(),

                    //     'bill_date' => $request->invoice_date,
                    //     'bill_due_date' => $request->invoice_due_date,

                    //     'bill_subtotal' => $request->subtotal,
                    //     'bill_tax_total_amount' => $request->gst_amount ?? 0,
                    //     'bill_final_amount' => $request->total_amount,

                    //     'bill_terms' => $request->payment_term,
                    //     'bill_notes' => $request->invoice_title,

                    //     'bill_status' => $request->bill_status,
                    //     'bill_type' => 'invoice',
                    //     'bill_visibility' => 'visible',
                    //     'bill_updated' => now(),
                    // ];

                    // if ($invoice_id > 0) {
                    //     DB::table('invoices')->where('bill_invoiceid', $invoice_id)->update($invoiceData);

                    //     // clear old items
                    //     DB::table('invoice_items')->where('bill_invoiceid', $invoice_id)->delete();
                    // } else {
                    //     $invoiceData['bill_created'] = now();
                    //     $invoice_id = DB::table('invoices')->insertGetId($invoiceData);
                    // }

                    // $items = json_decode($request->products_json, true);

                    // foreach ($items as $item) {
                    //     DB::table('invoice_items')->insert([
                    //         'bill_invoiceid' => $invoice_id,
                    //         'product_id' => $item['product_id'],
                    //         'product_name' => $item['product_name'],
                    //         'product_description' => $item['description'],
                    //         'uom' => $item['uom'],
                    //         'unit_price' => $item['unit_price'],
                    //         'quantity' => $item['qty'],
                    //         'created_at' => now(),
                    //         'updated_at' => now(),
                    //     ]);
                    // }

                    // DB::commit();
                    // dd($request);
                    $items = json_decode($request->products_json, true);

                    if (!$items || count($items) === 0) {
                        return response()->json(['success' => false, 'message' => 'No products found'], 422);
                    }

                    // 2. Subtotal
                    // $subTotal = array_sum(array_column($items, 'row_total'));
                    // subtotal = unit_price × quantity (NOT row_total)
                    $subTotal = array_sum(array_map(function ($item) {
                        return floatval($item['price']) * floatval($item['qty']);
                    }, $items));

                    // total = sum of row_total (your existing logic stays same)
                    $total = array_sum(array_column($items, 'row_total'));
                    $totalgst = array_sum(array_column($items, 'unit_gst'));


                    // 3. Generate invoice number
                    $year = date('Y');

                    $lastInvoice = DB::table('finance_invoice')
                        ->orderBy('invoice_id', 'desc')
                        ->lockForUpdate()
                        ->value('invoice_no');

                    $next = ($lastInvoice && preg_match('/(\d+)$/', $lastInvoice, $m))
                        ? intval($m[1]) + 1
                        : 1;

                    $invoiceNo = "UA/INV/{$year}/{$next}";

                    $s = DB::table('saleorder')->where('saleorder_id', $request->saleorder_id)->first();
                    // -----------------------------
                    // 4. Insert INTO finance_invoice
                    // -----------------------------
                    $invoiceId = DB::table('finance_invoice')->insertGetId([

                        'invoice_no'        => $invoiceNo,
                        'saleorder_id'      => $request->saleorder_id,
                        'saleorder_no'      => $s->saleorder_no,
                        'project_id'        => $request->project_id,
                        'client_id'         => $request->bill_clientid ?? $s->customer_id,

                        'terms'             => $request->payment_terms,

                        'invoice_date'      => $request->invoice_date,
                        'invoice_due_date'  => $request->bill_due_date,

                        'sub_total'         => $subTotal,

                        'gst'               => 0,
                        'gst_value'         => $totalgst,

                        // REQUIRED FIELD → must not be null
                        'total'             => $total,

                        'is_gst_inclusive'  => 0,

                        // TinyMCE terms saved in cterm
                        'cterm'             => $request->bill_terms,

                        // Dynamic paragraphs
                        'paras'             => $request->para_merged,

                        // 'bill_status'       => 'Pending',
                        // 'status'            => 'Active',

                        'created_datetime'  => now(),
                    ]);

                    // Save items
                    foreach ($items as $item) {
                        DB::table('invoice_items')->insert([
                            'bill_invoiceid'     => $invoiceId,
                            'product_id'         => $item['product_id'],
                            'product_name'       => $item['product_name'],
                            'product_description' => null,
                            'uom'                => $item['uom'],
                            'unit_price'         => $item['price'],
                            'quantity'           => $item['qty'],
                            'gst_percent'        => $item['gst'],
                            'gst_amount'         => $item['unit_gst'],
                            'row_total'          => $item['row_total'],
                            'total_price'        => $item['unit_total'],
                            'created_at'         => now(),
                            'updated_at'         => now(),
                        ]);
                    }

                    DB::commit();
                } catch (\Exception $e) {
                    DB::rollBack();
                    throw $e;
                }
                $invoices = DB::table('finance_invoice')->where('saleorder_id', $request->saleorder_id)->get();

                $html = view('pages.saleorder.tabs.invoice', compact('invoices'))->render();

                return response()->json([
                    'dom_html' => [
                        [
                            'selector' => '#embed-content-container',
                            'action' => 'replace',
                            'value' => $html,
                        ],
                    ],
                    'notification' => [
                        'type' => 'success',
                        'value' => 'Invoice saved successfully',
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
                        if (!$file->isValid()) {
                            continue;
                        }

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
                            'value' => $html,
                        ],
                    ],
                    'notification' => ['type' => 'success', 'value' => 'Files uploaded'],
                    'postrun_functions' => [['value' => 'ReloadFilesTab']],
                ]);
            }
            //         if ($type === 'receivable') {

            //                 $request->validate([
            //                     'invoice_id'      => 'required|integer|exists:finance_invoice,invoice_id',
            //                     'amount'          => 'required',
            //                     'remaining_amount'=> 'nullable|numeric|min:0',
            //                     'due_date'        => 'nullable|date',
            //                     'payment_type'    => 'required|integer|exists:xin_payment_method,payment_method_id',
            //                     'payment_date'    => 'nullable|date',
            //                     'is_gst_inclusive'=> 'nullable|boolean',
            //                     'payable_gst'     => 'nullable',
            //                     'payable_total_amount' => 'required|numeric|min:0',
            //                 ]);
            // // After $request->validate([...]);

            // $payload = [
            //     'invoice_id'          => (int) $request->input('invoice_id'),
            //     'amount'              => (float) $request->input('amount'),
            //     'remaining_amount'    => $request->filled('remaining_amount') ? (float) $request->input('remaining_amount') : 0,
            //     'due_date'            => $request->input('due_date'), // keep as string/date
            //     'payment_type'        => (int) $request->input('payment_type'),
            //     'payment_date'        => $request->input('payment_date'), // keep as string/date
            //     'is_gst_inclusive'    => $request->boolean('is_gst_inclusive'),
            //     'payable_gst'         => $request->filled('payable_gst') ? (float) $request->input('payable_gst') : 0,
            //     'payable_total_amount'=> (float) $request->input('payable_total_amount'),
            // ];

            //                 DB::beginTransaction();
            //                 try {
            //                     // GST Number logic
            //                     $newGst = $request->input('payable_gst', 9); // default 9 if not passed

            //                     $invoiceData = [
            //                         'invoice_id'            => $request->invoice_id,
            //                         'inv_total'             => $request->input('payable_total_amount'),
            //                         'gst_num_inv_total'     => $newGst,
            //                         'gst_on_inv_total'      => $request->input('gst_val', 0),
            //                         'after_gst_inv_gt'      => $request->input('def_val', 0),
            //                         'amount'                => $request->amount,
            //                         'gst'                   => $request->payable_gst ?? 0,
            //                         'is_gst_inclusive'      => $request->is_gst_inclusive ?? 0,
            //                         'gst_value'             => $request->amount * ($request->payable_gst / 100),
            //                         'total'                 => $request->payable_total_amount,
            //                         'due_date'              => $request->due_date,
            //                         'payment_type'          => $request->payment_type,
            //                         'date'                  => $request->payment_date,
            //                         'remaining_amount'      => $request->remaining_amount,
            //                         'status'                => 'Pending',
            //                         'created_by'            => auth()->id(),
            //                         'created_datetime'      => now(),
            //                     ];

            //                     DB::table('invoice_receivables')->insert($invoiceData);

            //                     DB::commit();

            //                     return response()->json([
            //                         'notification' => [
            //                             'type' => 'success',
            //                             'value' => 'Receivable added successfully'
            //                         ],
            //                         'postrun_functions' => [['value' => 'ReloadReceivableTab']],
            //                     ]);

            //                 } catch (\Exception $e) {
            //                     DB::rollBack();
            //                     return response()->json([
            //                         'notification' => [
            //                             'type' => 'error',
            //                             'value' => 'Something went wrong: ' . $e->getMessage()
            //                         ]
            //                     ], 500);
            //                 }
            //             }
            if ($type === 'receivable') {

                // 1️⃣ Validate request
                $request->validate([
                    'invoice_id'          => 'required|integer|exists:finance_invoice,invoice_id',
                    'amount'              => 'required',
                    'remaining_amount'    => 'nullable|numeric|min:0',
                    'due_date'            => 'nullable|date',
                    'payment_type'        => 'required|integer|exists:xin_payment_method,payment_method_id',
                    'payment_date'        => 'nullable|date',
                    'is_gst_inclusive'    => 'nullable|boolean',
                    'payable_gst'         => 'nullable',
                    'payable_total_amount' => 'required|numeric|min:0',
                    'gst_val'             => 'nullable',
                    'def_val'             => 'nullable',
                ]);

                // 2️⃣ Cast all numeric values
                $invoice_id          = (int) $request->input('invoice_id');
                $amount              = (float) $request->input('amount', 0);
                $remaining_amount    = (float) $request->input('remaining_amount', 0);
                $payment_type        = (int) $request->input('payment_type');
                $payable_gst         = (float) $request->input('payable_gst', 0);
                $payable_total_amount = (float) $request->input('payable_total_amount', 0);
                $gst_val             = (float) $request->input('gst_val', 0);
                $def_val             = (float) $request->input('def_val', 0);
                $is_gst_inclusive    = $request->boolean('is_gst_inclusive');

                $due_date            = $request->input('due_date');
                $payment_date        = $request->input('payment_date');

                // 3️⃣ Compute derived fields
                $gst_value = $amount * ($payable_gst / 100);

                // 4️⃣ Begin transaction
                DB::beginTransaction();
                try {

                    $invoiceData = [
                        'invoice_id'         => $invoice_id,
                        'inv_total'          => $payable_total_amount,
                        'gst_num_inv_total'  => $payable_gst,
                        'gst_on_inv_total'   => $gst_val,
                        'after_gst_inv_gt'   => $def_val,
                        'amount'             => $amount,
                        'gst'                => $payable_gst,
                        'is_gst_inclusive'   => $is_gst_inclusive,
                        'gst_value'          => $gst_value,
                        'total'              => $payable_total_amount,
                        'due_date'           => $due_date,
                        'payment_type'       => $payment_type,
                        'date'               => $payment_date,
                        'remaining_amount'   => $remaining_amount,
                        'status'             => 'Pending',
                        'created_by'         => auth()->id(),
                        'created_datetime'   => now(),
                    ];

                    DB::table('xin_receivable')->insert($invoiceData);

                    DB::commit();

                    return response()->json([
                        'notification' => [
                            'type' => 'success',
                            'value' => 'Receivable added successfully'
                        ],
                        'postrun_functions' => [['value' => 'ReloadReceivableTab']],
                    ]);
                } catch (\Exception $e) {
                    DB::rollBack();
                    return response()->json([
                        'notification' => [
                            'type' => 'error',
                            'value' => 'Something went wrong: ' . $e->getMessage()
                        ]
                    ], 500);
                }
            }


            return response()->json(['notification' => ['type' => 'error', 'value' => 'Unknown type']], 422);
        }
    }

    //--------------------testing custome modal -------------------------------//

    public function getAddressDetails(Request $request)
    {
        // $company = DB::table('xin_companies')->where('company_id', $request->company_id)->select('address_1','address_2', 'city', 'state','zipcode','country')->first();
        $company = DB::table('xin_companies')
            ->join('xin_countries', 'xin_companies.country', '=', 'xin_countries.country_id')
            ->where('xin_companies.company_id', $request->company_id)
            ->select('xin_companies.address_1', 'xin_companies.address_2', 'xin_companies.city', 'xin_companies.state', 'xin_companies.zipcode', 'xin_countries.country_name as country')
            ->first();


        // $client = DB::table('billing_addresses')->where('client_id', $request->client_id)->select('street as address', 'city as city', 'state as state','zipcode','country')->first();
        $client = DB::table('billing_addresses')
            ->where('billing_addresses.client_id', $request->client_id)
            ->where('billing_addresses.d_address', 1)
            ->select('billing_addresses.street as address', 'billing_addresses.city', 'billing_addresses.state', 'billing_addresses.zipcode', 'country') // Joining the country name
            ->first();


        return response()->json([
            'company' => $company,
            'client' => $client,
        ]);
    }

    public function overview()
    {
        $id = request('quotation_id');
        $quotation = DB::table('quotation')->where('quotation_id', $id)->first();
        if (!$quotation) {
            abort(404);
        }

        $items = DB::table('quotation_items')->where('quotation_id', $id)->get();

        $customer = DB::table('clients')->where('client_id', $quotation->customer_id)->first();
        $billingAddress = DB::table('quotation_billing_add')->where('quotation_id', $id)->where('default_b', 1)->first();

        // 5. Fetch the shipping address for this quotation
        $shippingAddress = DB::table('quotation_shipping_add')->where('quotation_id', $id)->where('default_b', 1)->first();
        $html = view('pages.quo.tabs.overview', compact(['quotation', 'items', 'customer', 'billingAddress', 'shippingAddress']))->render();

        $jsondata['dom_html'][] = [
            'selector' => '#embed-content-container',
            'action' => 'replace',
            'value' => $html,
        ];

        $jsondata['postrun'] = [
            'function' => 'nxAjaxUxRequest',
        ];

        return response()->json($jsondata);
    }
    public function paymentA(Request $request)
    {
        $request->validate([
            'quotation_id' => 'required',
            'percentage' => 'required|numeric|min:0',
            'amount' => 'required|numeric|min:0',
            // 'date' => 'required'
        ]);
        //  $date = trim($request->date);
        // Convert DD-MM-YYYY → YYYY-MM-DD
        // $date = Carbon::createFromFormat('d-m-Y', $request->date)->format('Y-m-d');

        // Total percentage check
        $existingTotal = DB::table('saleorder_payment_schedules')
            ->where('quotation_id', $request->quotation_id)->where('saleorder_id', null)
            ->sum('amount_percentage');

        if (($existingTotal + $request->percentage) > 100) {
            return response()->json([
                'status' => 'error',
                'message' => 'Total percentage cannot exceed 100%'
            ]);
        }

        // New Sr No
        $sr = DB::table('saleorder_payment_schedules')
            ->where('quotation_id', $request->quotation_id)
            ->max('sr_no') + 1;

        DB::table('saleorder_payment_schedules')->insert([
            'quotation_id' => $request->quotation_id,
            'sr_no' => $sr,
            'amount_percentage' => $request->percentage,
            'amount' => $request->amount,
            // 'payment_date' => $date,
            'description' => $request->description ?? null,
            'milestone' => $request->milestone ?? null,
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        return response()->json([
            'status' => 'success',
            'message' => 'Payment schedule added successfully'
        ]);
    }

    // public function paymentU(Request $request)
    // {
    //     $request->validate([
    //         'id' => 'required',
    //         'percentage' => 'required|numeric|min:0',
    //         'amount' => 'required|numeric|min:0',
    //         // 'date' => 'required'
    //     ]);

    //     $schedule = DB::table('saleorder_payment_schedules')
    //         ->where('id', $request->id)
    //         ->first();

    //     if (!$schedule) {
    //         return response()->json([
    //             'status' => 'error',
    //             'message' => 'Record not found'
    //         ]);
    //     }
    // //  $date = trim($request->date);
    //     // Convert DD-MM-YYYY → YYYY-MM-DD
    //     // $date = Carbon::createFromFormat('d-m-Y', $request->date)->format('Y-m-d');

    //     // Total percentage excluding old one
    //     $existingTotal = DB::table('saleorder_payment_schedules')
    //         ->where('quotation_id', $schedule->quotation_id)
    //         ->where('id', '!=', $request->id)
    //         ->sum('amount_percentage');

    //     if (($existingTotal + $request->percentage) > 100) {
    //         return response()->json([
    //             'status' => 'error',
    //             'message' => 'Total percentage cannot exceed 100%'
    //         ]);
    //     }

    //     DB::table('saleorder_payment_schedules')
    //         ->where('id', $request->id)
    //         ->update([
    //             'amount_percentage' => $request->percentage,
    //             'amount' => $request->amount,
    //             // 'payment_date' => $date,
    //              'description' => $request->description ?? null,
    //     'milestone' => $request->milestone ?? null,
    //             'updated_at' => now()
    //         ]);

    //     return response()->json([
    //         'status' => 'success',
    //         'message' => 'Updated successfully'
    //     ]);
    // }
    public function paymentU(Request $request)
    {
        // Validate input
        $request->validate([
            'id' => 'required',
            'percentage' => 'required|numeric|min:0',
            'amount' => 'required|numeric|min:0',
            // 'date' => 'sometimes|nullable'
        ]);

        // Fetch existing schedule
        $schedule = DB::table('saleorder_payment_schedules')
            ->where('id', $request->id)
            ->first();

        if (!$schedule) {
            return response()->json([
                'status' => 'error',
                'message' => 'Record not found'
            ]);
        }

        // Total percentage excluding current
        $existingTotal = DB::table('saleorder_payment_schedules')
            ->where('quotation_id', $schedule->quotation_id)->where('saleorder_id', null)
            ->where('id', '!=', $request->id)
            ->sum('amount_percentage');

        // Convert to float and round to 2 decimals
        $existingTotal = round((float)$existingTotal, 2);
        $currentPercentage = round((float)$request->percentage, 2);

        if (($existingTotal + $currentPercentage) > 100) {
            return response()->json([
                'status' => 'error',
                'message' => 'Total percentage cannot exceed 100%'
            ]);
        }

        // Update schedule
        DB::table('saleorder_payment_schedules')
            ->where('id', $request->id)
            ->update([
                'amount_percentage' => $currentPercentage,
                'amount' => round((float)$request->amount, 2),
                'description' => $request->description ?? null,
                'milestone' => $request->milestone ?? null,
                'updated_at' => now()
            ]);

        return response()->json([
            'status' => 'success',
            'message' => 'Updated successfully'
        ]);
    }
    public function paymentD(Request $request)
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

    // public function products()
    // {
    //     $id = request('quotation_id');

    //     // Get sale order items
    //     $items = DB::table('quotation_items')
    //         ->where('quotation_id', $id)
    //         ->get();

    //     if (!$items) {
    //         abort(404);
    //     }

    //     // Render products tab view
    //     $html = view(
    //         'pages.quo.tabs.products',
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

    // public function products()
    // {
    //     $quotationId = request('quotation_id');

    //     // Fetch items
    //     $items = DB::table('quotation_items')->where('quotation_id', $quotationId)->get();

    //     // Always safe: empty collection instead of abort
    //     if ($items->isEmpty()) {
    //         $summary = [
    //             'subtotal' => 0,
    //             'cgst' => 0,
    //             'sgst' => 0,
    //             'igst' => 0,
    //             'grand_total' => 0,
    //             'tax_type' => null,
    //         ];

    //         $html = view('pages.quo.tabs.products', compact('items', 'summary'))->render();

    //         return response()->json([
    //             'dom_html' => [
    //                 [
    //                     'selector' => '#embed-content-container',
    //                     'action' => 'replace',
    //                     'value' => $html,
    //                 ],
    //             ],
    //             'postrun' => ['function' => 'nxAjaxUxRequest'],
    //         ]);
    //     }

    //     /* ------------------------------
    //     CALCULATIONS
    //     ------------------------------ */

    //     $subtotal = 0;
    //     $totalGst = 0;

    //     $quotation = DB::table('quotation')->where('quotation_id', $quotationId)->first();

    //     $companyState = DB::table('xin_companies')->where('company_id', $quotation->quotation_for)->value('state');

    //     $clientState = DB::table('billing_addresses')->where('client_id', $quotation->customer_id)->value('state');

    //     $taxType = strcasecmp(trim($companyState), trim($clientState)) === 0 ? 'CGST_SGST' : 'IGST';
    //     foreach ($items as $item) {
    //         $subtotal += $item->unit_price * $item->quantity;
    //         $totalGst += $item->gst_amount;
    //     }

    //     $cgst = $sgst = $igst = 0;

    //     if ($taxType === 'CGST_SGST') {
    //         $cgst = $totalGst / 2;
    //         $sgst = $totalGst / 2;
    //     } else {
    //         $igst = $totalGst;
    //     }

    //     $summary = [
    //         'subtotal' => $subtotal,
    //         'cgst' => $cgst,
    //         'sgst' => $sgst,
    //         'igst' => $igst,
    //         'grand_total' => $subtotal + $totalGst,
    //         'tax_type' => $taxType,
    //     ];

    //     /* ------------------------------
    //     RENDER VIEW
    //     ------------------------------ */

    //     $html = view('pages.quo.tabs.products', compact('items', 'summary'))->render();

    //     return response()->json([
    //         'dom_html' => [
    //             [
    //                 'selector' => '#embed-content-container',
    //                 'action' => 'replace',
    //                 'value' => $html,
    //             ],
    //         ],
    //         'postrun' => ['function' => 'nxAjaxUxRequest'],
    //     ]);
    // }
    public function products()
    {
        $quotationId = request('quotation_id');

        // Fetch items
        $items = DB::table('quotation_items')->where('quotation_id', $quotationId)->get();

        // Always safe: empty collection instead of abort
        if ($items->isEmpty()) {
            $summary = [
                'subtotal' => 0,
                'cgst' => 0,
                'sgst' => 0,
                'igst' => 0,
                'grand_total' => 0,
                'tax_type' => null,
            ];

            $html = view('pages.quo.tabs.products', compact('items', 'summary'))->render();

            return response()->json([
                'dom_html' => [
                    [
                        'selector' => '#embed-content-container',
                        'action' => 'replace',
                        'value' => $html,
                    ],
                ],
                'postrun' => ['function' => 'nxAjaxUxRequest'],
            ]);
        }

        /* ------------------------------
    CALCULATIONS
    ------------------------------ */

        $subtotal = 0;
        $totalGst = 0;

        $quotation = DB::table('quotation')->where('quotation_id', $quotationId)->first();

        $companyState = DB::table('xin_companies')->where('company_id', $quotation->quotation_for)->value('state');

        $clientState = DB::table('billing_addresses')->where('client_id', $quotation->customer_id)->value('state');

        // Determine tax type based on company and client state
        $taxType = strcasecmp(trim($companyState), trim($clientState)) === 0 ? 'CGST_SGST' : 'IGST';

        foreach ($items as $item) {
            // Calculate subtotal and total GST
            $itemGst = round($item->gst_amount, 2);  // Round GST for each item to 2 decimal places
            $subtotal += $item->unit_price * $item->quantity;
            $totalGst += $itemGst;
        }

        // Initialize GST values
        $cgst = $sgst = $igst = 0;

        // If CGST and SGST apply (intra-state)
        if ($taxType === 'CGST_SGST') {
            $cgst = round($totalGst / 2, 2);  // Divide and round CGST
            $sgst = round($totalGst / 2, 2);  // Divide and round SGST
        } else {  // IGST applies (inter-state)
            $igst = round($totalGst, 2);  // Use total GST for IGST
        }

        // Calculate grand total (subtotal + total GST)
        $grandTotal = round($subtotal + $totalGst, 2);

        // Prepare summary
        $summary = [
            'subtotal' => round($subtotal, 2),  // Round subtotal to 2 decimal places
            'cgst' => $cgst,
            'sgst' => $sgst,
            'igst' => $igst,
            'grand_total' => $grandTotal,
            'tax_type' => $taxType,
        ];

        /* ------------------------------
    RENDER VIEW
    ------------------------------ */

        $html = view('pages.quo.tabs.products', compact('items', 'summary'))->render();

        return response()->json([
            'dom_html' => [
                [
                    'selector' => '#embed-content-container',
                    'action' => 'replace',
                    'value' => $html,
                ],
            ],
            'postrun' => ['function' => 'nxAjaxUxRequest'],
        ]);
    }

    public function quotationTab()
    {
        $id = request('quotation_id');
        if (!$id) {
            abort(404);
        }

        $quotation = DB::table('quotation')->where('quotation_id', $id)->first();
        if (!$quotation) {
            abort(404);
        }

        // Render the quotation tab blade (see blade below)
        $html = view('pages.quo.tabs.quotation', compact('quotation'))->render();

        $jsondata['dom_html'][] = [
            'selector' => '#embed-content-container',
            'action' => 'replace',
            'value' => $html,
        ];

        // Ask NX to run our JS initializer
        $jsondata['postrun_functions'][] = [
            'value' => 'NXQuotationInlineEdit',
        ];

        return response()->json($jsondata);
    }

    public function updateField(Request $request)
    {
        $data = $request->only(['quotation_id', 'field', 'value']);

        // allowed editable fields (whitelist)
        $allowed = ['quotation_amount', 'project_name', 'project_s_add', 'pic_name', 'pic_email', 'pic_phone', 'q_notes', 'q_title', 'total_item_amount', 'is_gst_inclusive', 'gst', 'scoop', 'term_condition'];

        // basic validation
        $validator = Validator::make($data, [
            'quotation_id' => 'required|integer',
            'field' => 'required|string|in:' . implode(',', $allowed),
            'value' => 'nullable', // further validation below for specific fields
        ]);

        if ($validator->fails()) {
            return response()->json(
                [
                    'notification' => ['type' => 'error', 'value' => 'Invalid input'],
                ],
                422,
            );
        }

        $field = $data['field'];
        $id = (int) $data['quotation_id'];
        $value = $data['value'];

        // optional: additional per-field sanitization/validation
        if (in_array($field, ['quotation_amount', 'total_item_amount', 'gst'])) {
            // remove commas/currency if present
            $value = str_replace([',', '₹', '$'], '', trim($value));
            if (!is_numeric($value)) {
                return response()->json(['notification' => ['type' => 'error', 'value' => 'Value must be numeric']], 422);
            }
        }

        // Update
        $updated = DB::table('quotation')
            ->where('quotation_id', $id)
            ->update([
                $field => $value,
                'modified_datetime' => now(),
            ]);

        if ($updated === 0) {
            // Could be 0 rows updated because value didn't change. Treat as success but still return response.
        }

        // Prepare DOM update: replace the display text for the single field
        // we assume each field has selector '#quo_field_{field}'
        $displayValue = $value;

        // format numeric displays
        if (in_array($field, ['quotation_amount', 'total_item_amount', 'gst'])) {
            $displayValue = is_numeric($value) ? '₹' . number_format((float) $value, 2) : $value;
        }

        // For long text (notes) we may want to preserve line breaks
        if ($field === 'q_notes') {
            $displayValue = nl2br(e(strip_tags($value)));
        } else {
            $displayValue = e($displayValue);
        }
        if ($field === 'scoop') {
            $displayValue = strip_tags($value);
        } else {
            $displayValue = e($displayValue);
        }
        if ($field === 'term_condition') {
            $displayValue = nl2br(e(strip_tags($value)));
        } else {
            $displayValue = e($displayValue);
        }

        $jsondata['dom_html'][] = [
            'selector' => '#quo_field_' . $field,
            'action' => 'replace',
            'value' => $displayValue,
        ];

        // small inline "success" notice
        $jsondata['notification'] = [
            'type' => 'success',
            'value' => 'Quotation updated',
        ];

        // Also request NX to re-initialize the inline edit handlers
        $jsondata['postrun_functions'][] = [
            'value' => 'NXQuotationInlineEdit',
        ];

        return response()->json($jsondata);
    }

    public function billingTab()
    {
        $quotation_id = request('quotation_id');
        if (!$quotation_id) {
            abort(404);
        }

        // Fetch all billing rows for this quotation
        $billingList = DB::table('quotation_billing_add')->where('quotation_id', $quotation_id)->get();

        // Render table view
        $html = view('pages.quo.tabs.billing', compact('billingList'))->render();

        $jsondata['dom_html'][] = [
            'selector' => '#embed-content-container',
            'action' => 'replace',
            'value' => $html,
        ];

        $jsondata['postrun_functions'][] = [
            'value' => 'NXBillingManage',
        ];

        return response()->json($jsondata);
    }
    public function listTab()
    {
        $quotation_id = request('quotation_id');

        if (!$quotation_id) {
            return response()->json(['notification' => ['type' => 'error', 'value' => 'Quotation ID is required']], 422);
        }

        // Fetch the quotation to check if it is an original or revised quotation
        $quotation = DB::table('quotation')->where('quotation_id', $quotation_id)->first();

        if (!$quotation) {
            return response()->json(['notification' => ['type' => 'error', 'value' => 'Quotation not found']], 404);
        }

        // Step 1: Check if it's an original quotation
        if ($quotation->original_quotation_id == null) {
            // This is the original quotation, no revision
            $originalQuotationId = $quotation->quotation_id;

            // Fetch all revised quotations by checking the `original_quotation_id` (not null)
            $revisedQuotations = DB::table('quotation')
                ->where('original_quotation_id', $originalQuotationId)
                ->orderBy('quotation_id', 'desc')  // You can change the order if needed
                ->get();
        } else {
            // This is a revised quotation, fetch the original quotation from the `original_quotation_id`
            $originalQuotationId = $quotation->original_quotation_id;

            // Fetch all the revised quotations from the `revision_code` field (comma-separated IDs)
            $revisionCodes = $quotation->revision_code ? explode(',', $quotation->revision_code) : [];

            // Add the current quotation ID to the list of revisions if it's not already there
            if (!in_array($quotation_id, $revisionCodes)) {
                $revisionCodes[] = $quotation_id;
            }

            // Fetch all quotations whose IDs are in the `revision_code` field
            $revisedQuotations = DB::table('quotation')
                ->whereIn('quotation_id', $revisionCodes)
                ->orderBy('quotation_id', 'desc')
                ->get();
        }
        // Step 2: Fetch Task IDs and Task Details for each revised quotation
        foreach ($revisedQuotations as $quotation) {
            // Match the `quotation_no` from the `quotation` table with `quo_number` in the `quos` table
            $task = DB::table('quos')
                ->where('quo_number', $quotation->quotation_no)  // Assuming `quotation_no` matches `quo_number`
                ->first();  // We expect only one task_id per quo_number

            // If a matching task is found, add the task details to the quotation object
            if ($task) {
                $quotation->task_id = $task->task_id;

                // Fetch additional task details if needed (assuming task_id links to a `tasks` table)
                $taskDetails = DB::table('tasks')->where('task_id', $task->task_id)->first();

                // Add task details to the quotation
                $quotation->task_details = $taskDetails;  // Now `task_details` contains the full task information
            } else {
                // If no task found, set it to null or handle accordingly
                $quotation->task_id = null;
                $quotation->task_details = null;
            }
        }
        // Render table view
        $html = view('pages.quo.tabs.lists', compact('revisedQuotations'))->render();

        $jsondata['dom_html'][] = [
            'selector' => '#embed-content-container', // The container where the list will be inserted
            'action' => 'replace',  // Action to replace the content
            'value' => $html, // The list of revised quotations
        ];

        // Optionally you can add additional post-run functions if required
        $jsondata['postrun_functions'][] = [
            'value' => 'NXRevisedQuotationsManage', // Custom JS function to handle the revised quotations list
        ];

        return response()->json($jsondata);
    }


    public function shippingTab()
    {
        $quotation_id = request('quotation_id');
        if (!$quotation_id) {
            abort(404);
        }

        // Fetch all billing rows for this quotation
        $shipping = DB::table('quotation_shipping_add')->where('quotation_id', $quotation_id)->get();

        // Render table view
        $html = view('pages.quo.tabs.shipping', compact('shipping'))->render();

        $jsondata['dom_html'][] = [
            'selector' => '#embed-content-container',
            'action' => 'replace',
            'value' => $html,
        ];

        $jsondata['postrun_functions'][] = [
            'value' => 'NXBillingManage',
        ];

        return response()->json($jsondata);
    }
    public function DefatAddressQ(Request $request)
    {
        // Validate the incoming request
        $validated = $request->validate([
            'billing_id' => 'required|exists:quotation_billing_add,billing_id',  // Ensure the address exists
            'quotation_id' => 'required|exists:quotation,quotation_id',  // Ensure the quotation exists
        ]);

        $billingId = $request->billing_id;
        $quotationId = $request->quotation_id;

        // First, set all addresses related to the same quotation to null
        DB::table('quotation_billing_add')
            ->where('quotation_id', $quotationId)
            ->update(['default_b' => null]);  // Reset default for all addresses with this quotation_id

        // Now set the selected address as the default
        DB::table('quotation_billing_add')
            ->where('billing_id', $billingId)
            ->update(['default_b' => 1]);  // Mark this address as the default

        // Return success response
        return response()->json([
            'success' => true,
        ]);
    }
    public function DefatAddressQS(Request $request)
    {
        // \Log::info('Request data:', $request->all());
        // Validate the incoming request
        $validated = $request->validate([
            'billing_id' => 'required|exists:quotation_shipping_add,shipping_id',  // Ensure the address exists
            'quotation_id' => 'required|exists:quotation,quotation_id',  // Ensure the quotation exists
        ]);

        $billingId = $request->billing_id;
        $quotationId = $request->quotation_id;

        // First, set all addresses related to the same quotation to null
        DB::table('quotation_shipping_add')
            ->where('quotation_id', $quotationId)
            ->update(['default_b' => null]);  // Reset default for all addresses with this quotation_id

        // Now set the selected address as the default
        DB::table('quotation_shipping_add')
            ->where('shipping_id', $billingId)
            ->update(['default_b' => 1]);  // Mark this address as the default

        // Return success response
        return response()->json([
            'success' => true,
        ]);
    }
    public function invoiceTab()
    {
        $quotation_id = request('quotation_id');
        if (!$quotation_id) {
            abort(404);
        }

        // ❗ YOUR TABLE NEEDS quotation_id FIELD
        $invoices = DB::table('invoices')->where('quotation_id', $quotation_id)->get();

        $html = view('pages.quo.tabs.invoice', compact('invoices'))->render();

        return response()->json([
            'dom_html' => [
                [
                    'selector' => '#embed-content-container',
                    'action' => 'replace',
                    'value' => $html,
                ],
            ],
            'postrun_functions' => [['value' => 'NXInvoiceManage']],
        ]);
    }

    public function filesTab()
    {
        $quotation_id = request('quotation_id');
        if (!$quotation_id) {
            abort(404);
        }

        $files = DB::table('quotation_files')->where('quotation_id', $quotation_id)->get();

        $html = view('pages.quo.tabs.files', compact('files'))->render();

        return response()->json([
            'dom_html' => [
                [
                    'selector' => '#embed-content-container',
                    'action' => 'replace',
                    'value' => $html,
                ],
            ],
            'postrun_functions' => [['value' => 'NXFilesManage']],
        ]);
    }

    // public function paymentTab()
    // {
    //     $quotation_id = request('quotation_id');
    //     if (!$quotation_id) {
    //         abort(404);
    //     }

    //     $paymentSchedules = DB::table('saleorder_payment_schedules')->where('quotation_id', $quotation_id)->orderBy('sr_no')->get();
    //     $quotation=DB::table('quotation')->where('quotation_id',$quotation_id)->get();
    //     $html = view('pages.quo.tabs.payment', compact('paymentSchedules','quotation'))->render();

    //     return response()->json([
    //         'dom_html' => [
    //             [
    //                 'selector' => '#embed-content-container',
    //                 'action' => 'replace',
    //                 'value' => $html,
    //             ],
    //         ],
    //         'postrun' => [
    //             'function' => 'nxAjaxUxRequest',
    //         ],
    //     ]);
    // }
    public function paymentTab()
    {
        // Get the quotation_id from request
        $quotation_id = request('quotation_id');

        // Check if quotation_id exists
        if (!$quotation_id) {
            return response()->json([
                'status' => 'error',
                'message' => 'Quotation ID is required.'
            ], 400);
        }

        // Get the payment schedules for the given quotation_id
        $paymentSchedules = DB::table('saleorder_payment_schedules')
            ->where('quotation_id', $quotation_id)
            ->where('saleorder_id', null)
            ->orderBy('sr_no')
            ->get();

        // Get the quotation details (first row only since we're using quotation_id)
        $quotation = DB::table('quotation')
            ->where('quotation_id', $quotation_id)
            ->first();

        // If the quotation does not exist, return an error
        if (!$quotation) {
            return response()->json([
                'status' => 'error',
                'message' => 'Quotation not found.'
            ], 404);
        }

        // Render the view
        $html = view('pages.quo.tabs.payment', compact('paymentSchedules', 'quotation'))->render();

        // Return JSON response with updated HTML content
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

    public function billingUpdate(Request $request)
    {
        $data = $request->only(['billing_id', 'name', 'email', 'phone', 'address', 'city', 'state', 'pincode', 'country']);

        // basic validation (you can expand)
        $billing_id = intval($data['billing_id'] ?? 0);
        if (!$billing_id) {
            return response()->json(
                [
                    'notification' => ['type' => 'error', 'value' => 'Invalid billing id'],
                ],
                422,
            );
        }

        // update
        DB::table('quotation_billing_add')
            ->where('billing_id', $billing_id)
            ->update([
                'name' => $data['name'] ?? '',
                'email' => $data['email'] ?? '',
                'phone' => $data['phone'] ?? '',
                'address' => $data['address'] ?? '',
                'city' => $data['city'] ?? '',
                'state' => $data['state'] ?? '',
                'pincode' => $data['pincode'] ?? '',
                'country' => $data['country'] ?? '',
                'updated_at' => now(),
            ]);

        // re-render the billing tab to show updated values
        $billing = DB::table('quotation_billing_add')->where('billing_id', $billing_id)->first();
        $html = view('pages.quo.tabs.billing', compact('billing'))->render();

        $jsondata['dom_html'][] = [
            'selector' => '#embed-content-container',
            'action' => 'replace',
            'value' => $html,
        ];

        // success notice
        $jsondata['notification'] = [
            'type' => 'success',
            'value' => 'Billing address updated',
        ];

        // re-init JS if needed
        $jsondata['postrun_functions'][] = [
            'value' => 'NXBillingManage',
        ];

        return response()->json($jsondata);
    }

    public function deleteBilling(Request $request)
    {
        $id = $request->billing_id;

        DB::table('quotation_billing_add')->where('billing_id', $id)->delete();

        return response()->json([
            'notification' => ['type' => 'success', 'value' => 'Billing address deleted'],
            'postrun_functions' => [['value' => 'ReloadBillingTab']],
        ]);
    }

    public function deleteShipping(Request $request)
    {
        $id = $request->shipping_id;

        DB::table('quotation_shipping_add')->where('shipping_id', $id)->delete();

        return response()->json([
            'notification' => ['type' => 'success', 'value' => 'Shipping address deleted'],
            'postrun_functions' => [['value' => 'ReloadShippingTab']],
        ]);
    }

    // public function updateProduct(Request $request)
    // {
    // $id = $request->id;
    // $qty = (float) $request->quantity;
    // $total = (float) $request->total_price;

    // DB::table('quotation_items')
    //     ->where('id', $id)
    //     ->update([
    //         'quantity' => $qty,
    //         'total_price' => $total,
    //         'updated_at' => now(),
    //     ]);

    // return response()->json([
    //     'notification' => [
    //         'type' => 'success',
    //         'value' => 'Product updated successfully',
    //     ],
    // ]);

    // }
    public function updateProduct(Request $request)
    {
        try {


            // Validate the incoming request
            $validated = $request->validate([
                'id' => 'required|exists:quotation_items,id', // Ensure item exists
                'quantity' => 'required|numeric|min:1',
                'rate' => 'required|numeric|min:0',
                'total_price' => 'required|numeric|min:0',
                'uom' => 'required|string|max:10',
            ]);

            // Get values from the request
            $id = $request->id;
            $quantity = (float) $request->quantity;
            $rate = (float) $request->rate;
            $uom = $request->uom;
            $total_price = (float) $request->total_price;

            // Fetch the quotation_item and its associated gst_percent
            $quotation_item = DB::table('quotation_items')->where('id', $id)->first();
            if (!$quotation_item) {
                return response()->json([
                    'notification' => [
                        'type' => 'error',
                        'value' => 'Quotation item not found.',
                    ],
                ]);
            }

            // Fetch the `quotation_id` from the `quotation_items` table
            $quotation_id = $quotation_item->quotation_id;

            // Fetch the GST percentage for this quotation item (from the table)
            $gst_percent = $quotation_item->gst_percent; // Fetch dynamic GST percent from the table

            // Calculate GST and row total
            $gst_amount = ($total_price * $gst_percent) / 100;
            $row_total = $total_price + $gst_amount;

            // Update the quotation_items table
            DB::table('quotation_items')
                ->where('id', $id)
                ->update([
                    'quantity' => $quantity,
                    'unit_price' => $rate, // Update the unit price
                    'uom' => $uom,         // Update the UOM
                    'gst_amount' => $gst_amount,
                    'row_total' => $row_total,
                    'total_price' => $total_price,
                    'updated_at' => now(),
                ]);

            // Get all the quotation items for the same quotation_id
            $quotation_items = DB::table('quotation_items')->where('quotation_id', $quotation_id)->get();

            // Calculate the sum of row totals and GST amounts for the current quotation
            $total_row_total = $quotation_items->sum('row_total');
            $total_gst_amount = $quotation_items->sum('gst_amount');

            // Calculate the subtotal_amount (total before GST)
            $subtotal_amount = $total_row_total - $total_gst_amount;

            // Update the quotation with the new totals
            DB::table('quotation')
                ->where('quotation_id', $quotation_id)
                ->update([
                    'quotation_amount' => $total_row_total,  // Total amount including GST
                    'subtotal_amount' => $subtotal_amount,  // Total amount before GST
                    'gst_value' => $total_gst_amount

                ]);

            // Return the response with updated data
            return response()->json([
                'notification' => [
                    'type' => 'success',
                    'value' => 'Product updated successfully',
                ],
            ]);
        } catch (\Exception $e) {


            return response()->json([
                'notification' => [
                    'type' => 'error',
                    'value' => 'Error updating product. Please try again.',
                ],
            ]);
        }
    }

    public function deleteProduct(Request $request)
    {
        $itemId = (int) $request->id;

        // 1️⃣ Get the product row
        $item = DB::table('quotation_items')->where('id', $itemId)->first();

        if (!$item) {
            return response()->json(
                [
                    'notification' => [
                        'type' => 'error',
                        'value' => 'Product not found',
                    ],
                ],
                404,
            );
        }

        $quotationId = $item->quotation_id;

        // 2️⃣ Delete the product
        DB::table('quotation_items')->where('id', $itemId)->delete();

        // 3️⃣ Recalculate from remaining products
        $summary = DB::table('quotation_items')
            ->where('quotation_id', $quotationId)
            ->selectRaw(
                '
                COALESCE(SUM(unit_price * quantity), 0) as subtotal,
                COALESCE(SUM(gst_amount), 0) as total_gst
            ',
            )
            ->first();

        $subtotal = (float) $summary->subtotal;
        $totalGst = (float) $summary->total_gst;
        $grandTotal = $subtotal + $totalGst;

        // 4️⃣ Update quotation safely
        DB::table('quotation')
            ->where('quotation_id', $quotationId)
            ->update([
                'quotation_amount' => $grandTotal,
                'subtotal_amount' => $subtotal,
                'gst_value' => $totalGst,
                'modified_datetime' => now(),
            ]);

        return response()->json([
            'notification' => [
                'type' => 'success',
                'value' => 'Product deleted successfully',
            ],
            'postrun_functions' => [['value' => 'ReloadProductsTab']],
        ]);
    }

    public function uploadFiles(Request $request)
    {
        $quotation_id = $request->quotation_id;

        if (!$quotation_id) {
            return response()->json(['notification' => ['type' => 'error', 'value' => 'Invalid quotation id']], 422);
        }

        if ($request->hasFile('file')) {
            $file = $request->file('file');
            $filename = time() . '_' . $file->getClientOriginalName();

            $path = $file->storeAs("quotation_files/$quotation_id", $filename, 'public');

            DB::table('quotation_files')->insert([
                'quotation_id' => $quotation_id,
                'file_name' => $filename,
                'file_path' => $path,
                'created_at' => now(),
            ]);

            return response()->json([
                'notification' => ['type' => 'success', 'value' => 'File uploaded'],
            ]);
        }

        return response()->json(['notification' => ['type' => 'error', 'value' => 'No file uploaded']], 422);
    }

    public function deleteFile(Request $request)
    {
        $id = intval($request->input('id', 0));
        if (!$id) {
            return response()->json(['notification' => ['type' => 'error', 'value' => 'Invalid id']], 422);
        }
        $row = DB::table('quotation_files')->where('id', $id)->first();
        if (!$row) {
            return response()->json(['notification' => ['type' => 'error', 'value' => 'File not found']], 422);
        }
        // delete file from storage
        try {
            Storage::disk('public')->delete($row->file_path);
        } catch (\Exception $e) {
            // ignore
        }
        DB::table('quotation_files')->where('id', $id)->delete();

        return response()->json(['notification' => ['type' => 'success', 'value' => 'File deleted']]);
    }

    public function invoiceDelete(Request $request)
    {
        $id = intval($request->input('id', 0));
        $quotation_id = intval($request->input('quotation_id', 0));

        if (!$id || !$quotation_id) {
            return response()->json(
                [
                    'notification' => ['type' => 'error', 'value' => 'Invalid invoice id'],
                ],
                422,
            );
        }

        // Ensure invoice exists and belongs to quotation
        $invoice = DB::table('invoices')->where('bill_invoiceid', $id)->where('quotation_id', $quotation_id)->first();

        if (!$invoice) {
            return response()->json(
                [
                    'notification' => ['type' => 'error', 'value' => 'Invoice not found'],
                ],
                422,
            );
        }

        // Delete Invoice
        DB::table('invoices')->where('bill_invoiceid', $id)->delete();

        // Reload invoice tab
        $invoices = DB::table('invoices')->where('quotation_id', $quotation_id)->get();

        $html = view('pages.quo.tabs.invoice', compact('invoices'))->render();

        return response()->json([
            'dom_html' => [
                [
                    'selector' => '#embed-content-container',
                    'action' => 'replace',
                    'value' => $html,
                ],
            ],
            'notification' => ['type' => 'success', 'value' => 'Invoice deleted'],
            'postrun_functions' => [['value' => 'NXInvoiceManage']],
        ]);
    }

    public function pdfPreview($id, Request $request)
    {
        // 1. Load quotation
        $quotation = DB::table('quotation')->where('quotation_id', $id)->first();
        if (!$quotation) {
            return response()->json(['notification' => ['type' => 'error', 'value' => 'Quotation not found']], 404);
        }

        // 2. Items
        $items = DB::table('quotation_items')->where('quotation_id', $id)->get();

        // 3. Billing and Shipping (may be multiple; show all)
        $billingAddresses = DB::table('quotation_billing_add')->where('quotation_id', $id)->get();

        $shippingAddresses = DB::table('quotation_shipping_add')->where('quotation_id', $id)->get();

        // 4. Company info (take first or company_id from quotation_for if stored)
        $company = DB::table('xin_companies')->first();

        // 5. Quo statuses from quos table matching quotation_no(s)
        $quo_number = $quotation->quotation_no ?? null;
        $statuses = [];
        if ($quo_number) {
            $statuses = DB::table('quos')->where('quo_number', $quo_number)->pluck('task_status')->toArray();
        }

        // 6. Calculations: subtotal, gst checks
        $subtotal = 0.0;
        foreach ($items as $it) {
            $subtotal += (float) ($it->total_price ?? 0);
        }

        $is_gst_inclusive = strtolower($quotation->is_gst_inclusive ?? 'no');
        $gst_value = (float) ($quotation->gst_value ?? 0);
        $show_gst = $is_gst_inclusive === 'no' && $gst_value > 0;

        // 7. Render preview view
        $html = view('pages.quo.pdf.preview', [
            'quotation' => $quotation,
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
        $quotation = DB::table('quotation')->where('quotation_id', $id)->first();
        if (!$quotation) {
            abort(404, 'Quotation not found');
        }

        $items = DB::table('quotation_items')->where('quotation_id', $id)->get();
        $billingAddresses = DB::table('quotation_billing_add')->where('quotation_id', $id)->get();
        $shippingAddresses = DB::table('quotation_shipping_add')->where('quotation_id', $id)->get();
        $company = DB::table('xin_companies')->first();

        $quo_number = $quotation->quotation_no ?? null;
        $statuses = [];
        if ($quo_number) {
            $statuses = DB::table('quos')->where('quo_number', $quo_number)->pluck('task_status')->toArray();
        }

        $subtotal = 0.0;
        foreach ($items as $it) {
            $subtotal += (float) ($it->total_price ?? 0);
        }
        $is_gst_inclusive = strtolower($quotation->is_gst_inclusive ?? 'no');
        $gst_value = (float) ($quotation->gst_value ?? 0);
        $show_gst = $is_gst_inclusive === 'no' && $gst_value > 0;

        $viewData = [
            'quotation' => $quotation,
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
        $pdf = PDF::loadView('pages.quo.pdf.pdf', $viewData)->setPaper('a4', 'portrait');

        $fileName = ($quotation->quotation_no ?? 'quotation') . '.pdf';
        return $pdf->download($fileName);
    }

    public function viewInvoicePdf($invoiceId)
    {
        $data = $this->getInvoiceData($invoiceId);

        return PDF::loadView('pages.quo.pdf.invoicePdf', $data)->stream('invoice_' . $data['invoice']->bill_invoiceid . '.pdf');
    }

    public function downloadInvoicePdf($invoiceId)
    {
        $data = $this->getInvoiceData($invoiceId);

        return PDF::loadView('pages.quo.pdf.invoicePdf', $data)->download('invoice_' . $data['invoice']->bill_invoiceid . '.pdf');
    }

    private function getInvoiceData($invoiceId)
    {
        $invoice = DB::table('invoices')->where('bill_invoiceid', $invoiceId)->first();

        if (!$invoice) {
            abort(404, 'Invoice not found');
        }

        $quotation = DB::table('quotation')->where('quotation_id', $invoice->quotation_id)->first();

        $client = DB::table('clients')->where('client_id', $invoice->bill_clientid)->first();

        $items = DB::table('quotation_items')->where('quotation_id', $invoice->quotation_id)->get();

        return compact('invoice', 'quotation', 'client', 'items');
    }

    //---------------Tabs ends here----------------------------//

    //---------------------------------------testing create product------------------------------//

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
    // public function destroy($task_id, DestroyRepository $destroyrepo)
    // {
    //     if (!is_numeric($task_id)) {
    //         abort(404, 'Invalid Task ID');
    //     }

    //     DB::beginTransaction();

    //     try {
    //         $allrows = [];

    //         /** -----------------------------------------
    //          * 1. Get Quotation TASK (quos table)
    //          * ------------------------------------------*/
    //         $quosTask = DB::table('quos')->where('task_id', $task_id)->first();

    //         if (!$quosTask) {
    //             abort(404, 'Quotation Task Not Found');
    //         }

    //         /** -----------------------------------------
    //          * 2. Get quotation using quotation_no
    //          * ------------------------------------------*/
    //         $quotation = DB::table('quotation')->where('quotation_no', $quosTask->quo_number)->first();

    //         /** -----------------------------------------
    //          * 3. Delete quotation (CASCADE handles children)
    //          * ------------------------------------------*/
    //         if ($quotation) {
    //             $destroyrepo->destroyQuotation($quotation->quotation_id);
    //         }

    //         DB::commit();

    //         $allrows[] = $task_id;

    //         return new DestroyResponse([
    //             'allrows' => $allrows,
    //             'stats' => $this->statsWidget(),
    //         ]);
    //     } catch (\Exception $e) {
    //         DB::rollBack();
    //         throw $e;
    //     }
    // }
    public function destroy($task_id, DestroyRepository $destroyrepo)
    {
        if (!is_numeric($task_id)) {
            abort(404, 'Invalid Task ID');
        }

        DB::beginTransaction();

        try {
            $allrows = [];

            /** -----------------------------------------
             * 1. Get Quotation TASK (quos table)
             * ------------------------------------------*/
            $quosTask = DB::table('quos')->where('task_id', $task_id)->first();

            if (!$quosTask) {
                abort(404, 'Quotation Task Not Found');
            }

            /** -----------------------------------------
             * 2. Get quotation using quotation_no
             * ------------------------------------------*/
            $quotation = DB::table('quotation')->where('quotation_no', $quosTask->quo_number)->first();

            if ($quotation) {
                // Step 1: Check if there is a revision_code (CSV) that contains other quotation IDs
                $revision_code = $quotation->revision_code;

                if (!empty($revision_code)) {
                    // Step 2: Parse the CSV and delete each related quotation
                    $revision_quotations = explode(',', $revision_code);

                    foreach ($revision_quotations as $rev_quo_id) {
                        $rev_quo_id = trim($rev_quo_id);  // Clean up any extra spaces
                        $dependentQuotation = DB::table('quotation')->where('quotation_id', $rev_quo_id)->first();

                        if ($dependentQuotation) {
                            // Step 3: Delete the dependent quotation
                            $destroyrepo->destroyQuotation($dependentQuotation->quotation_id);
                        }
                    }
                }

                // Step 4: Delete the original quotation (CASCADE handles children)
                $destroyrepo->destroyQuotation($quotation->quotation_id);
            }

            DB::commit();

            $allrows[] = $task_id;

            return new DestroyResponse([
                'allrows' => $allrows,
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

            $task->has_attachments = $task->attachments_count > 0 ? true : false;
            $task->has_comments = $task->comments_count > 0 ? true : false;
            $task->has_checklist = $task->checklists_count > 0 ? true : false;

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
        DB::table('quotation')
            ->where('quotation_id', $quotation->id)
            ->update(['status' => $quos->task_status]);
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
            'display_text' => $task->task_client_visibility == 'yes' ? __('lang.visible') : __('lang.hidden'),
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
                \App\Models\Timer::where('timer_taskid', $id)
                    ->where('timer_creatorid', $current_user)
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
            'comment_text' => ['required'],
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
            'checklist_text' => ['required'],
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
        if ($last = \App\Models\Checklist::Where('checklistresource_type', 'task')->Where('checklistresource_id', $id)->orderBy('checklist_position', 'desc')->first()) {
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
            'checklist_text' => ['required'],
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
                    Log::error('[Image Library] failed to create uplaoded image thumbnail. Image type is not supported on this server', ['process' => '[permissions]', config('app.debug_ref'), 'function' => __FUNCTION__, 'file' => basename(__FILE__), 'line' => __LINE__, 'path' => __FILE__, 'error_message' => $message]);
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
        $jsondata['dom_visibility'][] = [
            'selector' => '#card_attachment_' . $attachment->attachment_uniqiueid,
            'action' => 'slideup-slow-remove',
        ];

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
        $jsondata['dom_visibility'][] = [
            'selector' => '#card_comment_' . $comment->comment_id,
            'action' => 'slideup-slow-remove',
        ];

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
        if (!($task = $this->taskmodel::find(request('task_id')))) {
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
            if (!($previous_task = $this->taskmodel::find(request('previous_task_id')))) {
                abort(409, __('lang.error_request_could_not_be_completed'));
            }
            //get next task
            if (!($next_task = $this->taskmodel::find(request('next_task_id')))) {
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
            if (!($previous_task = $this->taskmodel::find(request('previous_task_id')))) {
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
            if (!($next_task = $this->taskmodel::find(request('next_task_id')))) {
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
            'crumbs' => ['Quotation'],
            'crumbs_special_class' => 'list-pages-crumbs',
            'page' => 'Quotation',
            'no_results_message' => __('lang.no_results_found'),
            'quo' => 'active',
            'sidepanel_id' => 'sidepanel-filter-tasks',
            'dynamic_search_url' => url('quo/search?action=search&taskresource_id=' . request('taskresource_id') . '&taskresource_type=' . request('taskresource_type')),
            'add_button_classes' => '',
            'load_more_button_route' => 'quo',
            'source' => 'list',
        ];

        //default modal settings (modify for sepecif sections)
        $page += [
            'add_modal_title' => 'Quotation',
            'add_modal_create_url' => url('quo/create?taskresource_id=' . request('taskresource_id') . '&taskresource_type=' . request('taskresource_type')),
            'add_modal_action_url' => url('quo?taskresource_id=' . request('taskresource_id') . '&taskresource_type=' . request('taskresource_type') . '&count=' . ($data['count'] ?? '')),
            'add_modal_action_ajax_class' => '',
            'add_modal_action_ajax_loading_target' => 'commonModalBody',
            'add_modal_action_method' => 'POST',
        ];

        //tasks list page
        if ($section == 'tasks') {
            $page += [
                'meta_title' => 'Quotaion',
                'heading' => 'Quotation',
                'quo-menu' => 'active',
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

    /**
     * data for the stats widget
     * @return array
     */
    private function statsWidget($data = [])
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
