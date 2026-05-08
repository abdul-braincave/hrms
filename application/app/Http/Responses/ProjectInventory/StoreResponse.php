<?php


namespace App\Http\Responses\ProjectInventory;

use Illuminate\Contracts\Support\Responsable;

class StoreResponse implements Responsable {

    private $payload;

    public function __construct($payload = array()) {
        $this->payload = $payload;
    }

    public function toResponse($request) {

        // extract payload
        foreach ($this->payload as $key => $value) {
            $$key = $value;
        }

        // ✅ FIRST RECORD → FULL TABLE LOAD
        if ($count == 1) {

            $html = view(
                'pages/projectinventory/components/table/table',
                compact('inventories')
            )->render();

            $jsondata['dom_html'][] = [
                'selector' => '#notes-table-wrapper',
                'action'   => 'replace',
                'value'    => $html
            ];

        } else {

            // ✅ ADD NEW ROWS (AJAX PARTIAL)
            $html = view(
                'pages/projectinventory/components/table/ajax',
                compact('inventories')
            )->render();

            $jsondata['dom_html'][] = [
                'selector' => '#notes-td-container',
                'action'   => 'prepend',
                'value'    => $html
            ];
        }

        // ✅ CLOSE MODAL
        $jsondata['dom_visibility'][] = [
            'selector' => '#commonModal',
            'action'   => 'close-modal'
        ];

        // ✅ SUCCESS MESSAGE
        $jsondata['notification'] = [
            'type'  => 'success',
            'value' => 'Project Inventory Added Successfully'
        ];

        return response()->json($jsondata);
    }
}
// /** --------------------------------------------------------------------------------
//  * This classes renders the response for the [store] process for the notes
//  * controller
//  * @package    Grow CRM
//  * @author     NextLoop
//  *----------------------------------------------------------------------------------*/

// namespace App\Http\Responses\ProjectInventory;
// use Illuminate\Contracts\Support\Responsable;

// class StoreResponse implements Responsable {

//     private $payload;

//     public function __construct($payload = array()) {
//         $this->payload = $payload;
//     }

//     /**
//      * render the view for notes
//      *
//      * @param  \Illuminate\Http\Request  $request
//      * @return \Illuminate\Http\Response
//      */
//     public function toResponse($request) {

//         //set all data to arrays
//         foreach ($this->payload as $key => $value) {
//             $$key = $value;
//         }

//         //prepend content on top of list or show full table
//         if ($count == 1) {
//             $html = view('pages/projectinventory/components/table/table', compact('notes','grn_data'))->render();
//             $jsondata['dom_html'][] = array(
//                 'selector' => '#notes-table-wrapper',
//                 'action' => 'replace',
//                 'value' => $html);
//         } else {
//             //prepend content on top of list
//             $html = view('pages/projectinventory/components/table/ajax', compact('notes','grn_data'))->render();
//             $jsondata['dom_html'][] = array(
//                 'selector' => '#notes-td-container',
//                 'action' => 'prepend',
//                 'value' => $html);
//         }
//         //close modal
//         $jsondata['dom_visibility'][] = array('selector' => '#commonModal', 'action' => 'close-modal');

//         //notice
//         $jsondata['notification'] = array('type' => 'success', 'value' => __('lang.request_has_been_completed'));

//         //response
//         return response()->json($jsondata);

//     }

// }
