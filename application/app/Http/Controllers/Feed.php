<?php

/** --------------------------------------------------------------------------------
 * This controller manages all the business logic for various feeds
 *
 * @package    Grow CRM
 * @author     NextLoop
 *----------------------------------------------------------------------------------*/

namespace App\Http\Controllers;
use App\Permissions\ProjectPermissions;
use App\Repositories\ClientRepository;
use App\Repositories\LeadRepository;
use App\Repositories\ProjectRepository;
use App\Repositories\TagRepository;
use App\Repositories\UserRepository;
use Log;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;


class Feed extends Controller {

    public function __construct() {

        //parent
        parent::__construct();

        //authenticated
        $this->middleware('auth');

        //team only stuff
        $this->middleware('teamCheck')->only([
            'companyNames',
            'contactNames',
            'tags',
            'emailAddress',
            'projects',
            'leads',
        ]);

        //no search term provided
        if (request('term') == '') {
            $results = [];
            return response()->json($results);
        }

    }

// public function saleOrders(Request $request)
// {
//     $search = $request->q;

//     $orders = DB::table('saleorder')
//         ->when($search, function ($q) use ($search) {
//             $q->where('saleorder_no', 'like', "%$search%");
//         })
//         ->select('saleorder_id as id', 'saleorder_no as text', 'customer_id as client_id')
//         ->get();

//     return response()->json(['results' => $orders]);
// }
public function saleOrders()
{
    $search = request('term'); // use 'term' to match companyNames ajax

    // fetch matching sale orders
    $orders = DB::table('saleorder')
        ->when($search, function ($q) use ($search) {
            $q->where('saleorder_no', 'like', "%$search%");
        })
        ->selectRaw('saleorder_id AS id, saleorder_no AS value, customer_id AS client_id')
        ->get();

    return response()->json($orders);
}
public function products(Request $request) {
    if ($request->isMethod('post')) {
        // Add new product
        $name = $request->product_name;

        $id = DB::table('product')->insertGetId([
            'product_name' => $name,
            'std_uom' => '',   // optional default
            'sell_p' => 0,     // optional default
             'modified_by' => now(),
            'created_datetime' => now()



        ]);

        $product = DB::table('product')->where('product_id', $id)->first();

        return response()->json($product);
    }

    // GET: search products
    return response()->json(
        DB::table('product')
            ->where('product_name', 'like', '%' . $request->term . '%')
            ->select('product_id', 'product_name', 'std_uom', 'sell_p','hsn')
            ->get()
    );
}

public function location(Request $request)
{
    $searchterm = $request->term;

    // validation like your repo function
    if (!$searchterm) {
        return response()->json([]);
    }

    $locations = DB::table('xin_office_location')
        ->selectRaw('location_name AS value, location_id AS id')
        ->where('location_name', 'LIKE', '%' . $searchterm . '%')
        ->get();

    return response()->json($locations);
}

public function employees(Request $request)
{
    $searchterm = $request->term;

    // validation to ensure the search term exists
    if (!$searchterm) {
        return response()->json([]);
    }

    // Query the xin_employees table
    $employees = DB::table('xin_employees')
        ->selectRaw('first_name AS value, user_id AS id')  // Adjust field names accordingly
        ->where('first_name', 'LIKE', '%' . $searchterm . '%')
        ->get();

    return response()->json($employees);
}
    /**
     * ajax search results for company name
     * @permissions team members only
     * @return \Illuminate\Http\Response
     */
    public function companyNames(ClientRepository $clientrepo) {

        $feed = $clientrepo->autocompleteFeed('company_name', request('term'));

        return response()->json($feed);
    }

    /**
     * ajax search results for contact names (client & team)
     * @permissions team members only
     * @return \Illuminate\Http\Response
     */
    public function contactNames(UserRepository $userepo) {

        $feed = $userepo->autocompleteNames(request('type'), request('term'));

        return response()->json($feed);
    }

    /**
     * ajax search results for email address
     * @permissions team members only
     * @return \Illuminate\Http\Response
     */
    public function emailAddress(UserRepository $clientrepo) {

        $feed = $clientrepo->autocompleteEmail(request('type'), request('term'));

        return response()->json($feed);
    }

    /**
     * ajax search results for tags
     * @permissions team members only
     * @return \Illuminate\Http\Response
     */
    public function tags(TagRepository $tagrepo) {

        $feed = $tagrepo->autocompleteFeed(request('type'), request('term'));

        return response()->json($feed);
    }

    /**
     * ajax search results for projects
     * calls to this function MUST have a request('ref'), so that a specific check in done
     * @permissions team members only
     * @return \Illuminate\Http\Response
     */
    public function projects(ProjectRepository $projectrepo) {

        //default
        $feed = [];

        /**
         * The returned projects are limted as follows:
         *          - all the projects. Limited by the active users 'projects permissions' level and scope
         * */
        if (request('ref') == 'general' && auth()->user()->role->role_projects > 0) {
            if (auth()->user()->role->role_projects_scope == 'global') {
                $feed = $projectrepo->autocompleteFeed('active', '', request('term'));
            } else {
                $feed = $projectrepo->autocompleteFeed('active', 'assigned', request('term'));
            }
        }

        /**
         * The returned projects are limted as follows:
         *      - all project belonging to the specified client. Limited by the active users 'projects permissions' level and scope
         *      - client ID is optional. If not specified, then all general projects are returned (nb: its needed this way by other processes)
         * */

        if (request('ref') == 'clients_projects') {
            if (auth()->user()->role->role_projects_scope == 'global') {
                $feed = $projectrepo->autocompleteClientsProjectsFeed('active', '', request('client_id'), request('term'));
            } else {
                $feed = $projectrepo->autocompleteClientsProjectsFeed('active', 'assigned', request('client_id'), request('term'));
            }
        }

        //default
        return response()->json($feed);
    }

    /**
     * ajax search results for leads
     * calls to this function MUST have a request('ref'), so that a specific check in done
     * @permissions team members only
     * @return \Illuminate\Http\Response
     */
    public function leads(LeadRepository $leadrepo) {

        $feed = [];

        /**
         * The returned projects are limted as follows:
         *          - only the leads that a user is assigned to
         *          - all the leads, if the user has global project viewing permissions
         * */
        if (request('ref') == 'general' && auth()->user()->role->role_leads > 0) {
            if (auth()->user()->role->role_leads_scope == 'global') {
                $feed = $leadrepo->autocompleteFeed('active', '', request('term'));
            } else {
                $feed = $leadrepo->autocompleteFeed('active', 'assigned', request('term'));
            }
            return response()->json($feed);
        }

        //default
        return response()->json($feed);
    }

    /**
     * ajax search results for contact names (client & team)
     * @permissions team members only
     * @return \Illuminate\Http\Response
     */
    public function projectAssignedUsers(ProjectPermissions $projectpermissions) {

        $feed = [];

        //validate
        if (!request()->filled('project_id')) {
            Log::error("no project id was provided in the request", ['process' => '[Feed--projectAssignedUsers]', config('app.debug_ref'), 'function' => __function__, 'file' => basename(__FILE__), 'line' => __line__, 'path' => __file__]);
            return response()->json([]);
        }

        //fetch the project
        if (!$project = \App\Models\Project::Where('project_id', request('project_id'))->first()) {
            Log::error("project could not be found", ['process' => '[Feed--projectAssignedUsers]', config('app.debug_ref'), 'function' => __function__, 'file' => basename(__FILE__), 'line' => __line__, 'path' => __file__]);
            return response()->json([]);
        }

        //check users permissions
        if (!$projectpermissions->check('super-user', request('project_id'))) {
            Log::error("user does not have adequet permissions on this project", ['process' => '[Feed--projectAssignedUsers]', config('app.debug_ref'), 'function' => __function__, 'file' => basename(__FILE__), 'line' => __line__, 'path' => __file__, 'project_id' => request('project_id'), 'user_id' => auth()->id()]);
            return response()->json([]);
        }

        //get the users assiged to the project and return as array
        foreach ($project->assigned()->get() as $user) {
            $feed[] = [
                'value' => $user->full_name,
                'id' => $user->id,
            ];
        }

        return response()->json($feed);
    }

}
