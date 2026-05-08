<?php

/** --------------------------------------------------------------------------------
 * This repository class manages all the data absctration for clients
 *
 * @package    Grow CRM
 * @author     NextLoop
 *----------------------------------------------------------------------------------*/

namespace App\Repositories;

use App\Models\Client;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

use Illuminate\Support\Facades\Schema;
use Log;

class ClientRepository {

    /**
     * The clients repository instance.
     */
    protected $clients;

    /**
     * Inject dependecies
     */
    public function __construct(Client $clients) {
        $this->clients = $clients;
    }

    /**
     * Search model
     * @param int $id optional for getting a single, specified record
     * @return object clients collection
     */
    public function get($id = '') {

        $clients = $this->clients->newQuery();
        $clients->selectRaw('*');
        $clients->from('clients');
        $clients->whereRaw("1 = 1");
        if (is_numeric($id)) {
            $clients->where('client_id', $id);
        }

        // Get the results and return them.
        return $clients->paginate(config('system.settings_system_pagination_limits'));
    }
    public function search($id = '') {

        $clients = $this->clients->newQuery();

        // all client fields
        $clients->selectRaw('*');

        //count: clients projects by status
        foreach (config('settings.project_statuses') as $key => $value) {
            $clients->countProjects($key);
        }
        $clients->countProjects('all');
        $clients->countProjects('pending');

        //count: clients invoices by status
        foreach (config('settings.invoice_statuses') as $key => $value) {
            $clients->countInvoices($key);
        }
        $clients->countInvoices('all');

        //sum: clients invoices by status
        foreach (config('settings.invoice_statuses') as $key => $value) {
            $clients->sumInvoices($key);
        }
        $clients->sumInvoices('all');

        //sum payments
        $clients->selectRaw("(SELECT SUM(payment_amount)
                                     FROM payments
                                     WHERE payments.payment_clientid = clients.client_id
                                     ) AS sum_all_payments");

        //join: primary contact
        $clients->leftJoin('users', function ($join) {
            $join->on('users.clientid', '=', 'clients.client_id');
            $join->on('users.account_owner', '=', DB::raw("'yes'"));
        });

        //join: client category
        $clients->leftJoin('categories', 'categories.category_id', '=', 'clients.client_categoryid');

        //default where
        $clients->whereRaw("1 = 1");

        //filters: id
        if (request()->filled('filter_client_id')) {
            $clients->where('client_id', request('filter_client_id'));
        }
        if (is_numeric($id)) {
            $clients->where('client_id', $id);
        }

        //filter: status
        if (request()->filled('filter_client_status')) {
            $clients->where('client_status', request('filter_client_status'));
        }

        //filter: created date (start)
        if (request()->filled('filter_date_created_start')) {
            $clients->where('client_created', '>=', request('filter_date_created_start'));
        }

        //filter: created date (end)
        if (request()->filled('filter_date_created_end')) {
            $clients->where('client_created', '<=', request('filter_date_created_end'));
        }

        //filter: contacts
        if (is_array(request('filter_client_contacts')) && !empty(array_filter(request('filter_client_contacts'))) && !empty(array_filter(request('filter_client_contacts')))) {
            $clients->whereHas('users', function ($query) {
                $query->whereIn('id', request('filter_client_contacts'));
            });
        }

        //filter: catagories
        if (is_array(request('filter_client_categoryid')) && !empty(array_filter(request('filter_client_categoryid'))) && !empty(array_filter(request('filter_client_categoryid')))) {
            $clients->whereHas('category', function ($query) {
                $query->whereIn('category_id', request('filter_client_categoryid'));
            });
        }

        //filter: tags
        if (is_array(request('filter_tags')) && !empty(array_filter(request('filter_tags'))) && !empty(array_filter(request('filter_tags')))) {
            $clients->whereHas('tags', function ($query) {
                $query->whereIn('tag_title', request('filter_tags'));
            });
        }

        //search: various client columns and relationships (where first, then wherehas)
        if (request()->filled('search_query')) {
            $clients->where(function ($query) {
                $query->Where('client_id', '=', request('search_query'));
                $query->orwhere('client_company_name', 'LIKE', '%' . request('search_query') . '%');
                $query->orWhere('client_created', 'LIKE', '%' . request('search_query') . '%');
                $query->orWhere('client_status', '=', request('search_query'));
                $query->orWhereHas('tags', function ($query) {
                    $query->where('tag_title', 'LIKE', '%' . request('search_query') . '%');
                });
                $query->orWhereHas('category', function ($query) {
                    $query->where('category_name', 'LIKE', '%' . request('search_query') . '%');
                });
            });

        }

        //sorting
        if (in_array(request('sortorder'), array('desc', 'asc')) && request('orderby') != '') {
            //direct column name
            if (Schema::hasColumn('clients', request('orderby'))) {
                $clients->orderBy(request('orderby'), request('sortorder'));
            }
            //others
            switch (request('orderby')) {
            case 'contact':
                $clients->orderBy('first_name', request('sortorder'));
                break;
            case 'count_projects':
                $clients->orderBy('count_projects_all', request('sortorder'));
                break;
            case 'sum_invoices':
                $clients->orderBy('sum_invoices_all', request('sortorder'));
                break;
            case 'category':
                $clients->orderBy('category_name', request('sortorder'));
                break;
            }
        } else {
            //default sorting
            $clients->orderBy('client_company_name', 'asc');
        }

        //eager load
        $clients->with([
            'tags',
            'users',
        ]);

        // Get the results and return them.
        return $clients->paginate(config('system.settings_system_pagination_limits'));
    }

    /**
     * Create a new record
     * @return mixed object|bool  object or process outcome
     */
    public function create() {
        // die;
        $xyz=DB::table('cust_info')->orderBy('cust_id','desc')->first();
    if(empty($xyz)){
        $g=1;
    }else{
        $g=$xyz->cust_id+1;

    }
        //save new user
        $client = new $this->clients;

        //data


        if(request('cust_type')==0){
            $client->client_creatorid = Auth()->user()->id;
            $client->cust_type = request('cust_type');
            $client->client_company_name = request('client_company_name');
            $client->gst = request('client_company_gst');
            $client->company_type = request('client_company_Type');

            // $client->cust_code = request('c_cust_code');
            $client->u_email = request('c_email');
            $client->client_phone = request('mobile_no');
            $client->credit_term = request('c_credit_term');
            $client->credit_lim_etra = request('c_credit_term');
            $client->currency = request('c_currency');
            $client->com_uen = request('com_uen');

        }
        if(request('cust_type')==1){
            $client->client_creatorid = Auth()->user()->id;
            // $client->cust_code = request('cu_cust_code');
            $client->cust_type = request('cust_type');
            $client->individual_type = request('Individual_type');
            $client->f_name = request('first_name');
            $client->u_email = request('cu_email');
            $client->client_phone = request('cu_mobile_no');
            $client->credit_term = request('cu_credit_term');
            $client->currency = request('cu_currency');
            $client->credit_lim_etra=request('cu_credit_term');

        }
        $client->cust_code1=request('customer_code')??$g;

        DB::table('cust_info')->insert(['cust_id'=>request('customer_code')??$g]);


        //save and return id
        if ($client->save()) {
            return $client->client_id;
        } else {
            Log::error("record could not be saved - database error", ['process' => '[ClientRepository]', config('app.debug_ref'), 'function' => __function__, 'file' => basename(__FILE__), 'line' => __line__, 'path' => __file__]);
            return false;
        }
    }
public function saveBillingAddress($clientId, array $billing)
{
    DB::table('billing_addresses')->insert([
        'client_id'    => $clientId,
        'client_email' => $billing['p_email'] ?? null,
        'state'        => $billing['state'] ?? null,
        'city'         => $billing['city'] ?? null,
        'country'      => $billing['country'] ?? null,
        'zipcode'      => $billing['zipcode'] ?? null,
        'street'       => $billing['street'] ?? null,
        'p_i'          => $billing['p_i'] ?? null,
        'p_email'      => $billing['p_email'] ?? null,
        'p_contact'    => $billing['p_contact'] ?? null,
        'p_unit'       => $billing['p_unit'] ?? null,
        'd_address'    => 1, // default billing address
        'created'      => now(),
    ]);
}

    /**
     * Create a new client
     * @return mixed object|bool client object or failed
     */
    public function signUp() {

        //save new user
        $client = new $this->clients;

        //data
        $client->client_company_name = request('client_company_name');
        $client->client_creatorid = 0;

        //save and return id
        if ($client->save()) {
            return $client;
        } else {
            Log::error("record could not be saved - database error", ['process' => '[ClientRepository]', config('app.debug_ref'), 'function' => __function__, 'file' => basename(__FILE__), 'line' => __line__, 'path' => __file__]);
            return false;
        }
    }

    /**
     * update a record
     * @param int $id client id
     * @return mixed int|bool client id or failed
     */
    public function update($id) {

        //get the record
        if (!$client = $this->clients->find($id)) {
            Log::error("client record could not be found", ['process' => '[ClientRepository]', config('app.debug_ref'), 'function' => __function__, 'file' => basename(__FILE__), 'line' => __line__, 'path' => __file__, 'client_id' => $id ?? '']);
            return false;
        }

        //general
        if(request('cust_type')==0){
            $client->client_creatorid = Auth()->user()->id;
            $client->cust_type = request('cust_type');
            $client->client_company_name = request('client_company_name');
            // $client->cust_code = request('c_cust_code');
            $client->u_email = request('c_email');
            $client->client_phone = request('mobile_no');
            $client->credit_term = request('c_credit_term');
            $client->currency = request('c_currency');
            $client->com_uen = request('com_uen');
            $client->credit_lim_etra = request('c_credit_term');

        }
        if(request('cust_type')==1){
            $client->client_creatorid = Auth()->user()->id;
            // $client->cust_code = request('cu_cust_code');
            $client->cust_type = request('cust_type');
            $client->f_name = request('first_name');
            $client->u_email = request('cu_email');
            $client->client_phone = request('cu_mobile_no');
            $client->credit_term = request('cu_credit_term');
            $client->currency = request('cu_currency');
            $client->credit_lim_etra=request('cu_credit_term');
        }
        $client->cust_code1=request('customer_code');


        // $client->client_website = request('client_website');
        // $client->client_vat = request('client_vat');

        // //billing address
        // $client->client_billing_street = request('client_billing_street');
        // $client->client_billing_city = request('client_billing_city');
        // $client->client_billing_state = request('client_billing_state');
        // $client->client_billing_zip = request('client_billing_zip');
        // $client->client_billing_country = request('client_billing_country');

        //shipping address
        // if (config('system.settings_clients_shipping_address') == 'enabled') {
        //     $client->client_shipping_street = request('client_shipping_street');
        //     $client->client_shipping_city = request('client_shipping_city');
        //     $client->client_shipping_state = request('client_shipping_state');
        //     $client->client_shipping_zip = request('client_shipping_zip');
        //     $client->client_shipping_country = request('client_shipping_country');
        // }

        //status
        // if (auth()->user()->is_team) {
        //     $client->client_status = request('client_status');
        // }

        //save
        if ($client->save()) {
            return $client->client_id;
        } else {
            Log::error("record could not be updated - database error", ['process' => '[ClientRepository]', config('app.debug_ref'), 'function' => __function__, 'file' => basename(__FILE__), 'line' => __line__, 'path' => __file__]);
            return false;
        }
    }

    /**
     * various feeds for ajax auto complete
     * @param string $type (company_name)
     * @param string $searchterm
     * @return object client model object
     */
    public function autocompleteFeed($type = '', $searchterm = '') {

        //validation
        if ($type == '' || $searchterm == '') {
            return [];
        }

        //start
        $query = $this->clients->newQuery();

        //feed: company names
        if ($type == 'company_name') {
            $query->selectRaw('CONCAT(COALESCE(f_name, ""), "  ", COALESCE(client_company_name, "")) AS value, client_id AS id');
            $query->where(function ($query) use ($searchterm) {
                $query->where(function ($query) use ($searchterm) {
                    $query->where('f_name', 'LIKE', '%' . $searchterm . '%');
                    // $query->orWhere('f_name', 'IS', null); // Match if f_name is null
                });
                $query->orWhere(function ($query) use ($searchterm) {
                    $query->where('client_company_name', 'LIKE', '%' . $searchterm . '%');
                    // $query->orWhere('client_company_name', 'IS', null); // Match if client_company_name is null
                });
            });
        }








        //return
        return $query->get();
    }

    /**
     * update a record
     * @param int $id record id
     * @return bool process outcome
     */
    public function updateLogo($id) {

        //get the user
        if (!$client = $this->clients->find($id)) {
            return false;
        }

        //update logo
        $client->client_logo_folder = request('logo_directory');
        $client->client_logo_filename = request('logo_filename');

        //save
        if ($client->save()) {
            return true;
        } else {
            Log::error("record could not be updated - database error", ['process' => '[ClientRepository]', config('app.debug_ref'), 'function' => __function__, 'file' => basename(__FILE__), 'line' => __line__, 'path' => __file__]);
            return false;
        }
    }

}
