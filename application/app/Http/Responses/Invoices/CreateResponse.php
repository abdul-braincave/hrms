<?php

/** --------------------------------------------------------------------------------
 * This classes renders the response for the [create] process for the invoices
 * controller
 * @package    Grow CRM
 * @author     NextLoop
 *----------------------------------------------------------------------------------*/

namespace App\Http\Responses\Invoices;
use Illuminate\Contracts\Support\Responsable;
use Illuminate\Support\Facades\DB;

class CreateResponse implements Responsable {

    private $payload;

    public function __construct($payload = array()) {
        $this->payload = $payload;
    }

    /**
     * render the view for invoices
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
//     public function toResponse($request) {

//         //set all data to arrays
//         foreach ($this->payload as $key => $value) {
//             $$key = $value;
//         }

//         $saleorders = DB::table('saleorder')->select('saleorder_id','saleorder_no')->get();
//   $products = DB::table('product')->get();
//         $gstList  = DB::table('xin_gst')->get();
//         $projects = DB::table('projects')->get();

//         //render the form
//         $html = view('pages/invoices/components/modals/add-edit-inc', compact('page', 'tags','payment_terms','gst','client','quotation','total_invoice_amount','saleorders','products','gstList','projects'))->render();
//         $jsondata['dom_html'][] = array(
//             'selector' => '#commonModalBody',
//             'action' => 'replace',
//             'value' => $html);

//         //show modal invoiceter
//         $jsondata['dom_visibility'][] = array('selector' => '#commonModalFooter', 'action' => 'show');

//         // POSTRUN FUNCTIONS------
//         $jsondata['postrun_functions'][] = [
//             'value' => 'NXInvoiceCreate',
//         ];

//         //ajax response
//         return response()->json($jsondata);

//     }
public function toResponse($request)
{
    foreach ($this->payload as $key => $value) {
        $$key = $value;
    }

    $saleorders = DB::table('saleorder')
        ->select('saleorder_id','saleorder_no')
        ->get();

    $products = DB::table('product')->get();
    $gstList  = DB::table('xin_gst')->get();
    $projects = DB::table('projects')->get();

    // --------------------------
    // ✅ DETECT EDIT MODE
    // --------------------------
    $invoice = null;
    $invoice_items = collect();

    // if (!empty($invoiceresource_id)) {

    //     $invoice = DB::table('finance_invoice')
    //         ->where('invoice_id', $invoiceresource_id)
    //         ->first();

    //     $invoice_items = DB::table('invoice_items')
    //         ->where('bill_invoiceid', $invoiceresource_id)
    //         ->get();
    // }
$invoice = null;
$invoice_items = collect();

if (!empty($invoiceresource_id)) {

    $invoice = DB::table('finance_invoice')
        ->where('invoice_id', $invoiceresource_id)
        ->first();

    $invoice_items = DB::table('invoice_items')
        ->where('bill_invoiceid', $invoiceresource_id)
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
}




    //render modal
    $html = view(
        'pages/invoices/components/modals/add-edit-inc',
        compact(
            'page',
            'tags',
            'payment_terms',
            'gst',
            'client',
            'quotation',
            'total_invoice_amount',
            'saleorders',
            'products',
            'gstList',
            'projects',
            'invoice',
            'invoice_items', // 🔥 important
        'invoiceresource_id'
            )
    )->render();

    $jsondata['dom_html'][] = [
        'selector' => '#commonModalBody',
        'action' => 'replace',
        'value' => $html
    ];

    $jsondata['dom_visibility'][] = [
        'selector' => '#commonModalFooter',
        'action' => 'show'
    ];

    $jsondata['postrun_functions'][] = [
        'value' => 'NXInvoiceCreate',
    ];

    return response()->json($jsondata);
}


}
