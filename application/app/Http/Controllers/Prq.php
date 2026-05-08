<?php

/** --------------------------------------------------------------------------------
 * This controller manages all the business logic for notes
 *
 * @package    Grow CRM
 * @author     NextLoop
 *----------------------------------------------------------------------------------*/

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use App\Http\Responses\Prq\CreateResponse;
use App\Http\Responses\ProjectInventory\DestroyResponse;
use App\Http\Responses\Prq\EditResponse;
use App\Http\Responses\Prq\IndexResponse;
use App\Http\Responses\Prq\ShowResponse;
use App\Http\Responses\ProjectInventory\StoreResponse;
use App\Http\Responses\Prq\UpdateResponse;
use App\Permissions\ProjectInventoryPermissions;
use App\Repositories\CategoryRepository;
use App\Repositories\ProjectInventoryRepository;
use App\Repositories\TagRepository;
use App\Repositories\UserRepository;
use App\Rules\NoTags;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Validator;

class Prq extends Controller
{

    /**
     * The note repository instance.
     */
    protected $noterepo;

    /**
     * The tags repository instance.
     */
    protected $tagrepo;

    /**
     * The user repository instance.
     */
    protected $userrepo;

    /**
     * The note permission instance.
     */
    protected $notepermissions;

    public function __construct(
        ProjectInventoryRepository $noterepo,
        TagRepository $tagrepo,
        UserRepository $userrepo,
        ProjectInventoryPermissions $notepermissions
    ) {

        //parent
        parent::__construct();

        //authenticated
        $this->middleware('auth');
        config([
            'visibility.list_page_actions_add_button' => true,
        ]);

        $this->noterepo = $noterepo;

        $this->tagrepo = $tagrepo;

        $this->userrepo = $userrepo;

        $this->notepermissions = $notepermissions;
    }


    /**
     * Display a listing of notes
     * @param object CategoryRepository instance of the repository
     * @return blade view | ajax view
     */

    // public function index()
    // {




    //     //default to user notes if type is not set
    //     if (request('noteresource_type')) {
    //         $page = $this->pageSettings('mynotes');
    //     } else {
    //         $page = $this->pageSettings('notes');
    //     }
    //     $a = request('prqresource_id');
    //     $b = request('noteresource_id');

    //     // $grn_data = $this->noterepo->get_grn_data($a ?? $b);
    //     $grn_data = DB::table('purchase_requistion')->where('project_id', $a ?? $b)->get();
    //     $notes = $this->noterepo->search();
    //     if ($notes) {
    //         foreach ($notes as $note) {
    //             $this->applyPermissions($note);
    //         }
    //     }

    //     //reponse payload
    //     $payload = [
    //         'page' => $page,
    //         'notes' => $notes,
    //         'grn_data' => $grn_data,

    //     ];


    //     //show the view
    //     return new IndexResponse($payload);
    // }
public function index()
{
    $page = $this->pageSettings('notes'); // keep if UI depends on it

    // get project id from request
    $project_id = request('noteresource_id');

    /* ===========================
       FETCH PROJECT INVENTORY
    =========================== */
    $inventories = DB::table('project_inventory as pi')
        ->leftJoin('product as p', 'p.product_id', '=', 'pi.product_id')
        ->select(
            'pi.id',
            'pi.project_id',
            'pi.product_id',
            'pi.stock',
            'pi.used',
            'pi.not_used',
            'p.product_name',
            'p.code',
            'pi.created_at'
        )
        ->where('pi.project_id', $project_id) // ✅ IMPORTANT FILTER
        ->orderBy('pi.id', 'desc')
        ->paginate(10);

    $payload = [
        'page' => $page,
        'inventories' => $inventories, // ✅ clean variable
    ];

    return new IndexResponse($payload);
}
    /**
     * Show the form for creating a new  note
     * @param object CategoryRepository instance of the repository
     * @return \Illuminate\Http\Response
     */
public function create()
{
    $id = request('projectinventory_id');

    $inventory_items = [];
    $page_type = 'create';

    // ✅ EDIT MODE
    if ($id) {

        $inventory_items = DB::table('project_inventory')
            ->where('id', $id)
            ->get();
        $page_type = 'edit';
    }

    $payload = [
        'page' => $this->pageSettings($page_type),
        'inventory_items' => $inventory_items,
        'projectinventory_id' => $id,
    ];

    return new CreateResponse($payload);
}

    /**
     * Store a newly created note in storage.
     * @return \Illuminate\Http\Response
     */
    // public function store()
    // {

    //     $messages = [];

    //     //validate
    //     $validator = Validator::make(request()->all(), [
    //         'pp' => [
    //             'required',
    //             new NoTags,
    //         ],
    //         'remark' => [
    //             'required',
    //             new NoTags,
    //         ],
    //         'pur_date' => 'required',
    //         'tags' => [
    //             'bail',
    //             'nullable',
    //             'array',
    //             function ($attribute, $value, $fail) {
    //                 foreach ($value as $key => $data) {
    //                     if (hasHTML($data)) {
    //                         return $fail(__('lang.tags_no_html'));
    //                     }
    //                 }
    //             },
    //         ],
    //     ], $messages);

    //     //errors
    //     if ($validator->fails()) {
    //         $errors = $validator->errors();
    //         $messages = '';
    //         foreach ($errors->all() as $message) {
    //             $messages .= "<li>$message</li>";
    //         }

    //         abort(409, $messages);
    //     }

    //     $a = request('prqresource_id');
    //     $b = request('noteresource_id');

    //     $grn_data = $this->noterepo->get_grn_data($a ?? $b);
    //     //create the note
    //     $res = "Waiting for Confirmation";
    //     $data = array(
    //         'project_id' => $a ?? $b,
    //         'customer_id' => request('customer_id'),
    //         'required_date' => request('pur_date'),
    //         'purchase' => request('pp'),
    //         'location' => request('location'),
    //         'site_address' => request('s_address'),
    //         'created_by' => auth()->user()->id,
    //         'created_datetime' => date('Y-m-d h:i:s'),
    //         'status' => $res
    //     );
    //     $r = DB::table('purchase_requistion')->insertGetId($data);


    //     if (count(request('product_id')) > 0 ||$r>0) {

    //         $k = 1;
    //         for ($i = 0; $i < count(request('product_id')); $i++) {

    //             $data_opt = array(
    //                 'purchase_requistion_id' => $r,
    //                 'product_id' =>request('product_id')[$k],
    //                 'qty' => request('quantity')[$k],
    //                 'remark' =>request('remark')[$k],
    //                 'description' => request('description')[$k],
    //                 'created_by' => auth()->user()->id,
    //                 'created_datetime' => date('Y-m-d h:i:s'),

    //             );
    //             $k++;
    //             DB::table('purchase_requistion_item_mapping')->insertGetId($data_opt);



    //         }
    //     }


    //     //create the note
    //     // if (!$note_id = $this->noterepo->create()) {
    //     //     abort(409);
    //     // }

    //     // //add tags
    //     // $this->tagrepo->add('note', $note_id);

    //     // //get the note object (friendly for rendering in blade template)
    //     // $notes = $this->noterepo->search($note_id);

    //     //permissions
    //     // $this->applyPermissions($notes->first());

    //     //counting rows
    //     $rows = $this->noterepo->search();
    //     $count = $rows->total();

    //     //reponse payload
    //     $payload = [
    //         'notes' =>10,
    //         'count' => $count,
    //         'grn_data' => $grn_data
    //     ];

    //     //process reponse
    //     return new StoreResponse($payload);
    // }
// public function store()
// {
//     $messages = [];

//     // ✅ VALIDATION
//     $validator = Validator::make(request()->all(), [
//         'project_id' => 'required|integer',
//         'product_id' => 'required|array',
//         'stock'      => 'required|array',
//         'used'       => 'required|array',
//     ], $messages);

//     // ❌ VALIDATION ERROR
//     if ($validator->fails()) {
//         $errors = $validator->errors();
//         $messages = '';
//         foreach ($errors->all() as $message) {
//             $messages .= "<li>$message</li>";
//         }
//         abort(409, $messages);
//     }

//     $project_id = request('project_id');
//     $products   = request('product_id');
//     $stocks     = request('stock');
//     $useds      = request('used');

//     // ✅ LOOP INSERT
//     if (!empty($products)) {

//         foreach ($products as $key => $product_id) {

//             // skip empty rows
//             if (!$product_id) {
//                 continue;
//             }

//             $stock = isset($stocks[$key]) ? (float)$stocks[$key] : 0;
//             $used  = isset($useds[$key]) ? (float)$useds[$key] : 0;

//             // ✅ ALWAYS CALCULATE (DON'T TRUST FRONTEND)
//             $not_used = $stock - $used;
//             if ($not_used < 0) {
//                 $not_used = 0;
//             }

//             DB::table('project_inventory')->insert([
//                 'project_id' => $project_id,
//                 'product_id' => $product_id,
//                 'stock'      => $stock,
//                 'used'       => $used,
//                 'not_used'   => $not_used,
//                 'created_at' => now(),
//                 'updated_at' => now(),
//             ]);
//         }
//     }

//     $inventories = DB::table('project_inventory')
//     ->where('project_id', $project_id)
//     ->latest()
//     ->get();

// $payload = [
//     'inventories' => $inventories,
//     'count' => $inventories->count()
// ];

//     // // ✅ RESPONSE (KEEP YOUR FLOW)
//     // $payload = [
//     //     'inventories' => [],
//     //     'count' => DB::table('project_inventory')
//     //                 ->where('project_id', $project_id)
//     //                 ->count()
//     // ];

//     return new StoreResponse($payload);
// }
public function store()
{
    $messages = [];

    // ✅ VALIDATION
    $validator = Validator::make(request()->all(), [
        'project_id' => 'required|integer',
        'product_id' => 'required|array',
        'stock'      => 'required|array',
        'used'       => 'required|array',
    ], $messages);

    // ❌ VALIDATION ERROR
    if ($validator->fails()) {
        $errors = $validator->errors();
        $messages = '';
        foreach ($errors->all() as $message) {
            $messages .= "<li>$message</li>";
        }
        abort(409, $messages);
    }

    $project_id = request('project_id');
    $products   = request('product_id');
    $stocks     = request('stock');
    $useds      = request('used');

    // ✅ IMPORTANT (EDIT ID)
    $edit_id = request('projectinventory_id');

    // =====================================================
    // ✅ EDIT MODE
    // =====================================================
    if ($edit_id) {

        foreach ($products as $key => $product_id) {

            if (!$product_id) {
                continue;
            }

            $stock = isset($stocks[$key]) ? (float)$stocks[$key] : 0;
            $used  = isset($useds[$key]) ? (float)$useds[$key] : 0;

            $not_used = $stock - $used;
            if ($not_used < 0) {
                $not_used = 0;
            }

            DB::table('project_inventory')
                ->where('id', $edit_id)
                ->update([
                    'project_id' => $project_id,
                    'product_id' => $product_id,
                    'stock'      => $stock,
                    'used'       => $used,
                    'not_used'   => $not_used,
                    'updated_at' => now(),
                ]);
        }

    } else {

        // =====================================================
        // ✅ ADD MODE (UNCHANGED)
        // =====================================================
        if (!empty($products)) {

            foreach ($products as $key => $product_id) {

                if (!$product_id) {
                    continue;
                }

                $stock = isset($stocks[$key]) ? (float)$stocks[$key] : 0;
                $used  = isset($useds[$key]) ? (float)$useds[$key] : 0;

                $not_used = $stock - $used;
                if ($not_used < 0) {
                    $not_used = 0;
                }

                DB::table('project_inventory')->insert([
                    'project_id' => $project_id,
                    'product_id' => $product_id,
                    'stock'      => $stock,
                    'used'       => $used,
                    'not_used'   => $not_used,
                    'created_at' => now(),
                    'updated_at' => now(),
                ]);
            }
        }
    }

    // =====================================================
    // ✅ FETCH UPDATED DATA
    // =====================================================
    $inventories = DB::table('project_inventory as pi')
        ->leftJoin('product as p', 'p.product_id', '=', 'pi.product_id')
        ->select(
            'pi.id',
            'pi.project_id',
            'pi.product_id',
            'pi.stock',
            'pi.used',
            'pi.not_used',
            'p.product_name',
            'p.code',
            'pi.created_at'
        )
        ->where('pi.project_id', $project_id) // ✅ IMPORTANT FILTER
        ->orderBy('pi.id', 'desc')
        ->paginate(10);


    $payload = [
        'inventories' => $inventories,
        'count' => $inventories->count()
    ];

    return new StoreResponse($payload);
}
    /**
     * display a note via ajax modal
     * @param int $id note id
     * @return \Illuminate\Http\Response
     */
    public function show($id)
    {


        //get the note
        // $note = $this->noterepo->search($id);

        //note not found
        // if (!$note = $note->first()) {
        //     abort(409, __('lang.note_not_found'));
        // }
        $note = DB::table('purchase_requistion')->where('purchase_requistion_id', $id)->get();
        // $note = $this->noterepo->search($id);
        $note_item=DB::table('purchase_requistion_item_mapping')->where('purchase_requistion_id',$id)->get();
        $tags = $this->tagrepo->getByResource('note', $id);
        // print_r($note[0]);die;
        //reponse payload
        $payload = [
            'note' => $note,
            'a'=>1,
            'page' => $this->pageSettings('show'),
            'note' => $note[0],
            'note_item' => $note_item,
            'tags' => $tags,
        ];

        //process reponse
        return new ShowResponse($payload);
        // return new EditResponse($payload);
    }
    public function Get_product_details()
	{

		echo json_encode(DB::table('product')->where('product_id',request('id'))->get());
	}

    /**
     * Show the form for editing the specified  note
     * @param int $id note id
     * @return \Illuminate\Http\Response
     */
    public function edit($id)
    {


        //get the note
        $note = DB::table('purchase_requistion')->where('purchase_requistion_id', $id)->get();
        // $note = $this->noterepo->search($id);
        $note_item=DB::table('purchase_requistion_item_mapping')->where('purchase_requistion_id',$id)->get();
        //get tags
        $tags = $this->tagrepo->getByResource('note', $id);

        //note not found
        if (!$note = $note->first()) {
            abort(409, __('lang.note_not_found'));
        }

        //reponse payload
        $payload = [
            'page' => $this->pageSettings('edit'),
            'note' => $note,
            'a'=>0,
            'note_item' => $note_item,
            'tags' => $tags,
        ];

        //response
        return new EditResponse($payload);
    }

    /**
     * Update the specified note in storage.
     * @param int $id note id
     * @return \Illuminate\Http\Response
     */
    public function update($id)
    {

        //custom error messages
        $messages = [];

        //validate
        $validator = Validator::make(request()->all(), [
            'pp' => [
                'required',
                new NoTags,
            ],
            'remark' => [
                'required',
                new NoTags,
            ],
            'pur_date' => 'required',
            'tags' => [
                'bail',
                'nullable',
                'array',
                function ($attribute, $value, $fail) {
                    foreach ($value as $key => $data) {
                        if (hasHTML($data)) {
                            return $fail(__('lang.tags_no_html'));
                        }
                    }
                },
            ],
        ], $messages);

        //errors
        if ($validator->fails()) {
            $errors = $validator->errors();
            $messages = '';
            foreach ($errors->all() as $message) {
                $messages .= "<li>$message</li>";
            }

            abort(409, $messages);
        }


   //create the note
   $res = "Waiting for Confirmation";
   $a = request('projectinventoryresource_id');
   $b = request('noteresource_id');
   $data = array(
       'project_id' =>request('project_id'),
       'customer_id' => request('customer_id'),
       'required_date' => request('pur_date'),
       'purchase' => request('pp'),
       'location' => request('location'),
       'site_address' => request('s_address'),
       'created_by' => auth()->user()->id,
       'created_datetime' => date('Y-m-d h:i:s'),
       'status' => $res
   );
   $r = DB::table('purchase_requistion')->where('purchase_requistion_id',request('uniq_id'))->update($data);

   DB::table('purchase_requistion_item_mapping')->where('purchase_requistion_id',request('uniq_id'))->delete();

   if (count(request('product_id')) > 0 ||$r>0) {

       $k = 1;
       for ($i = 0; $i < count(request('product_id')); $i++) {

           $data_opt = array(
               'purchase_requistion_id' => request('uniq_id'),
               'product_id' =>request('product_id')[$k],
               'qty' => request('quantity')[$k],
               'remark' =>request('remark')[$k],
               'description' => request('description')[$k],
               'created_by' => auth()->user()->id,
               'created_datetime' => date('Y-m-d h:i:s'),

           );
           $k++;
           DB::table('purchase_requistion_item_mapping')->insertGetId($data_opt);



       }
   }


   //create the note
        //update
        // if (!$this->noterepo->update($id)) {
        //     abort(409);
        // }

        //delete & update tags
        $this->tagrepo->delete('note', $id);
        $this->tagrepo->add('note', $id);

        //get note
        $notes = $this->noterepo->search($id);

        $this->applyPermissions($notes->first());
        $a = request('projectinventoryresource_id');
        $b = request('noteresource_id');

        $grn_data = $this->noterepo->get_grn_data($a ?? $b);
        //reponse payload
        $payload = [
            'notes' => $notes,
            'grn_data'=>$grn_data
        ];

        //generate a response
        return new UpdateResponse($payload);
    }

    /**
     * Remove the specified note from storage.
     * @param int $id note id
     * @return \Illuminate\Http\Response
     */
    // public function destroy($id)
    // {

    //     $note = \App\Models\Note::Where('note_id', $id)->first();
    //     $r = DB::table('purchase_requistion')->where('purchase_requistion_id',$id)->delete();

    //     DB::table('purchase_requistion_item_mapping')->where('purchase_requistion_id',$id)->delete();

    //     //remove the item
    //     $note->delete();

    //     //reponse payload
    //     $payload = [
    //         'note_id' => $id,
    //     ];

    //     //generate a response
    //     return new DestroyResponse($payload);
    // }
public function destroy(Request $request)
{
    $id = $request->id;


    if (!$id) {
        return response()->json([
            'notification' => [
                'type'  => 'error',
                'value' => 'No inventory ID provided'
            ]
        ]);
    }

// dd($id);
    $deleted =   DB::table('project_inventory')
        ->where('id', $id)
        ->delete();

    if ($deleted) {
        return response()->json([
            'notification' => [
                'type'  => 'success',
                'value' => 'Project Inventory Deleted Successfully',
            ],
            'dom_visibility' => [
                [
                    'selector' => "#note_$id",
                    'action'   => 'remove'
                ]
            ]
        ]);
    }


    return response()->json([
        'notification' => [
            'type'  => 'error',
            'value' => 'Item not found',
        ]
    ]);
}
    /**
     * pass the file through the ProjectPermissions class and apply user permissions.
     * @param object note instance of the note model object
     * @return object
     */
    private function applyPermissions($note = '')
    {

        //sanity - make sure this is a valid file object
        if ($note instanceof \App\Models\Note) {
            //delete permissions
            $note->permission_edit_delete_note = $this->notepermissions->check('edit-delete', $note);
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
        $a = request('prqresource_id');
        $b = request('noteresource_id');

        //common settings
        $page = [
            'crumbs' => [
                "projectinventory",
            ],
            'crumbs_special_class' => 'list-pages-crumbs',
            'page' => 'projectinventory',
            'no_results_message' => __('lang.no_results_found'),
            'mainmenu_notes' => 'active',
            'sidepanel_id' => 'sidepanel-filter-notes',
            'dynamic_search_url' => url('prq/search?action=search&noteresource_id=' .$a??$b. '&noteresource_type=' . request('noteresource_type')),
            'add_button_classes' => 'add-edit-note-button',
            'load_more_button_route' => 'notes',
            'source' => 'list',
        ];

        //default modal settings (modify for sepecif sections)
        $page += [
            'add_modal_title' => "projectinventory",
            'add_modal_create_url' => url('prq/create?noteresource_id=' .$a??$b . '&noteresource_type=' . request('noteresource_type')),
            'add_modal_action_url' => url('prq?noteresource_id=' . $a??$b . '&noteresource_type=' . request('noteresource_type')),
            'add_modal_action_ajax_class' => '',
            'add_modal_action_ajax_loading_target' => 'commonModalBody',
            'add_modal_action_method' => 'POST',
        ];

        //notes list page
        if ($section == 'projectinventory') {
            $page += [
                'meta_title' => "projectinventory",
                'heading' => "projectinventory",
            ];
            if (request('source') == 'ext') {
                $page += [
                    'list_page_actions_size' => 'col-lg-12',
                ];
            }
            return $page;
        }

        //notes list my notes
        if ($section == 'mynotes') {
            $page += [
                'meta_title' => "projectinventory",
                'heading' => "projectinventory",
            ];
            if (request('source') == 'ext') {
                $page += [
                    'list_page_actions_size' => 'col-lg-12',
                ];
            }
            return $page;
        }

        //note page
        if ($section == 'note') {
            //adjust
            $page['page'] = 'note';
            //add
            $page += [
                'crumbs' => [
                    "projectinventory",
                ],
                'meta_title' => "projectinventory",
                'note_id' => request()->segment(2),
                'section' => 'overview',
            ];
            //ajax loading and tabs
            $page += $this->setActiveTab(request()->segment(3));
            return $page;
        }

        //create new resource
        if ($section == 'create') {
            $page += [
                'section' => 'create',
            ];
            return $page;
        }
        if ($section == 'show') {
            $page += [
                'section' => 'show',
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
}
