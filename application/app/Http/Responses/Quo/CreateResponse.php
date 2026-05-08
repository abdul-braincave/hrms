<?php

/** --------------------------------------------------------------------------------
 * This classes renders the response for the [create] process for the tasks
 * controller
 * @package    Grow CRM
 * @author     NextLoop
 *----------------------------------------------------------------------------------*/

namespace App\Http\Responses\Quo;

use Illuminate\Contracts\Support\Responsable;
use App\Models\Xin_company;
use Illuminate\Support\Facades\DB;

class CreateResponse implements Responsable
{

    private $payload;

    public function __construct($payload = array())
    {
        $this->payload = $payload;
    }

    /**
     * render the view for team members
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function toResponse($request)
    {

        //set all data to arrays
        foreach ($this->payload as $key => $value) {
            $$key = $value;
        }
        $payment_schedule=null;
        $items=null;
        $quotation=null;
        $estimate=null;
        $quotation_id=$t;
        if(isset($quotation_id) ){
        $quotation= DB::table('quotation')->where('quotation_id',$t)->first();
        // dd($quotation_id);
        $estimate = DB::table('estimates')
            ->where('quotation_no', $quotation->quotation_no)
            ->first();
        // $items = DB::table('quotation_items')->where('quotation_id',$t)->get();
         $items = DB::table('quotation_items')
        ->where('quotation_id', $t)
        ->select(
            'product_id',
            'product_name',
            'uom',
            DB::raw('CAST(unit_price AS UNSIGNED) as price'),
            DB::raw('CAST(quantity AS UNSIGNED) as qty'),
            DB::raw('CAST(gst_percent AS UNSIGNED) as gst'),
            DB::raw('CAST(gst_amount AS UNSIGNED) as unit_gst'),
            DB::raw('CAST(total_price AS UNSIGNED) as unit_total'),
            DB::raw('CAST(row_total AS UNSIGNED) as row_total')
        )
        ->get();
        $payment_schedule = DB::table('saleorder_payment_schedules')->where('quotation_id',$t)->where('saleorder_id',null)->get();
        }

        // dd($payment_schedule);
    // $payment_schedule = $payment_schedule->toArray();

        $company_list = Xin_company::select('company_id', 'trading_name', 'name')->latest()->get();
        $products = DB::table('product')->get();
        $gstList  = DB::table('xin_gst')->get();
        //render the form
        $html = view('pages/quos/components/modals/add-edit-inc', compact('page', 'tags', 'milestones', 'company_list', 'products', 'gstList','estimate','items','payment_schedule','quotation'))->render();
        $jsondata['dom_html'][] = array(
            'selector' => '#commonModalBody',
            'action' => 'replace',
            'value' => $html
        );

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
            'value' => 'NXQuotationProductManage',
        ];

        $jsondata['postrun_functions'][] = [
            'value' => 'NXSaleorderPaymentSchedule',
        ];

        //show modal footer
        $jsondata['dom_visibility'][] = array('selector' => '#commonModalFooter', 'action' => 'show');

        //ajax response
        return response()->json($jsondata);
    }
}
