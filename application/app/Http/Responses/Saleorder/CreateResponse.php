<?php

/** --------------------------------------------------------------------------------
 * This classes renders the response for the [create] process for the tasks
 * controller
 * @package    Grow CRM
 * @author     NextLoop
 *----------------------------------------------------------------------------------*/

namespace App\Http\Responses\Saleorder;
use Illuminate\Contracts\Support\Responsable;
use App\Models\Xin_company;
use App\Models\Quos;
use Illuminate\Support\Facades\DB;

class CreateResponse implements Responsable {

    private $payload;

    public function __construct($payload = array()) {
        $this->payload = $payload;
    }

    /**
     * render the view for team members
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function toResponse($request) {

        //set all data to arrays
        foreach ($this->payload as $key => $value) {
            $$key = $value;
        }
        $company_list = Xin_company::select('company_id','trading_name','name')->latest()->get();
        $quotation_list = DB::table('quotation')->select('quotation_id', 'quotation_no')->get();
        $purchase_list = DB::table('purchase_order')->select('id', 'po_no')->get();

        $task_lists = DB::table('quos')->select('task_status','quo_number')->get();

        // STEP 1: filter only accepted tasks
        $accepted = $task_lists->where('task_status', 'accepted');

        // STEP 2: reindex $accepted by quo_number
        $acceptedIndexed = $accepted->keyBy('quo_number');

        // STEP 3: map over $quo_list and attach task_status if matched
        $merged = $quotation_list->map(function ($q) use ($acceptedIndexed) {

            $status = $acceptedIndexed[$q->quotation_no]->task_status ?? null;

            return (object)[
                'quotation_id' => $q->quotation_id,
                'quotation_no' => $q->quotation_no,
                'task_status'  => $status
            ];
        });

        // STEP 4: keep only matched rows (task_status not null)
        $quotation_list = $merged->filter(fn($i) => $i->task_status !== null)->values();

        $products = DB::table('product')->get();
        $gstList  = DB::table('xin_gst')->get();

        $html = view('pages/saleorders/components/modals/add-edit-inc', compact('page', 'tags', 'milestones','company_list','quotation_list','products', 'gstList','purchase_list'))->render();
        $jsondata['dom_html'][] = array(
            'selector' => '#commonModalBody',
            'action' => 'replace',
            'value' => $html);

        //refresh stats
        if (isset($stats)) {
            $html = view('misc/list-pages-stats-content', compact('stats'))->render();
            $jsondata['dom_html'][] = [
                'selector' => '#list-pages-stats-widget',
                'action' => 'replace',
                'value' => $html,
            ];
        }

        // POSTRUN FUNCTIONS------
        $jsondata['postrun_functions'][] = [
            'value' => 'NXTaskCreate',

        ];

        $jsondata['postrun_functions'][] = [
            'value' => 'NXSaleorderProductManage',
        ];

        $jsondata['postrun_functions'][] = [
            'value' => 'NXSaleorderPaymentSchedule',
        ];


        $jsondata['postrun_functions'][] = [
            'value' => 'NXSaleorderCreate',
        ];

        //show modal footer
        $jsondata['dom_visibility'][] = array('selector' => '#commonModalFooter', 'action' => 'show');

        //ajax response
        return response()->json($jsondata);

    }

}
