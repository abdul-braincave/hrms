<?php

/** --------------------------------------------------------------------------------
 * This controller manages all the business logic for notes
 *
 * @package    Grow CRM
 * @author     NextLoop
 *----------------------------------------------------------------------------------*/

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use App\Http\Responses\ProjectInventory\CreateResponse;
use App\Http\Responses\ProjectInventory\DestroyResponse;
use App\Http\Responses\ProjectInventory\EditResponse;
use App\Http\Responses\ProjectInventory\IndexResponse;
use App\Http\Responses\ProjectInventory\ShowResponse;
use App\Http\Responses\ProjectInventory\StoreResponse;
use App\Http\Responses\ProjectInventory\UpdateResponse;
use App\Permissions\ProjectInventoryPermissions;
use App\Repositories\CategoryRepository;
use App\Repositories\ProjectInventoryRepository;
use App\Repositories\TagRepository;
use App\Repositories\UserRepository;
use App\Rules\NoTags;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Validator;

class ProjectInventory extends Controller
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
//  $this->middleware('projectsINVMiddlewareIndex')->only(['index']);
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

    public function index()
    {



        //default to user notes if type is not set
        if (request('noteresource_type')) {
            $page = $this->pageSettings('mynotes');
        } else {
            $page = $this->pageSettings('notes');
        }
        $a = request('projectinventoryresource_id');
        $b = request('noteresource_id');

        // $grn_data = $this->noterepo->get_grn_data($a ?? $b);
        $grn_data = null;

        $notes = $this->noterepo->search();
        if ($notes) {
            foreach ($notes as $note) {
                $this->applyPermissions($note);
            }
        }

        //reponse payload
        $payload = [
            'page' => $page,
            'notes' => $notes,
            'grn_data' => $grn_data,

        ];


        //show the view
        return new IndexResponse($payload);
    }

    /**
     * Show the form for creating a new  note
     * @param object CategoryRepository instance of the repository
     * @return \Illuminate\Http\Response
     */
    public function create(CategoryRepository $categoryrepo)
    {

        //get tags
        $tags = $this->tagrepo->getByType('notes');

        //reponse payload
        $payload = [
            'page' => $this->pageSettings('create'),
            'tags' => $tags,
        ];

        //show the form
        return new CreateResponse($payload);
    }

    /**
     * Store a newly created note in storage.
     * @return \Illuminate\Http\Response
     */
    public function store()
    {

        $messages = [];

        //validate
        $validator = Validator::make(request()->all(), [
            // 'note_title' => [
            //     'required',
            //     new NoTags,
            // ],
            // 'note_description' => 'required',
        //     'tags' => [
        //         'bail',
        //         'nullable',
        //         'array',
        //         function ($attribute, $value, $fail) {
        //             foreach ($value as $key => $data) {
        //                 if (hasHTML($data)) {
        //                     return $fail(__('lang.tags_no_html'));
        //                 }
        //             }
        //         },
        //     ],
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

        $a = request('projectinventoryresource_id');
        $b = request('noteresource_id');

        $grn_data = $this->noterepo->get_grn_data($a ?? $b);
        //create the note
        if (!$note_id = $this->noterepo->create()) {
            abort(409);
        }
        if (count(request('product_id')) > 0) {
            $data = array();
            foreach (request('product_id') as $key => $value) {

                $data = array(
                    'from_w' => request('warehouse')[$key],
                    'to_w' => request('product_id')[$key],
                    'p_id' => request('product_id')[$key],
                    'total' => request('quantity')[$key],
                    'request' => request('quantity')[$key],
                    'balance' => request('quantity')[$key],
                );
            }

            DB::table('warehouse_deduct')->insert($data);
        }


        //add tags
        $this->tagrepo->add('note', $note_id);

        //get the note object (friendly for rendering in blade template)
        $notes = $this->noterepo->search($note_id);

        //permissions
        $this->applyPermissions($notes->first());

        //counting rows
        $rows = $this->noterepo->search();
        $count = $rows->total();

        //reponse payload
        $payload = [
            'notes' => $notes,
            'count' => $count,
            'grn_data' => $grn_data
        ];

        //process reponse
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
        $note = $this->noterepo->search($id);

        //note not found
        if (!$note = $note->first()) {
            abort(409, __('lang.note_not_found'));
        }

        //reponse payload
        $payload = [
            'note' => $note,
        ];

        //process reponse
        return new ShowResponse($payload);
    }

    /**
     * Show the form for editing the specified  note
     * @param int $id note id
     * @return \Illuminate\Http\Response
     */
    public function edit($id)
    {

        //get the note
        $note = $this->noterepo->search($id);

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
            'note_title' => [
                'required',
                new NoTags,
            ],
            'note_description' => 'required',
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

        //update
        if (!$this->noterepo->update($id)) {
            abort(409);
        }

        //delete & update tags
        $this->tagrepo->delete('note', $id);
        $this->tagrepo->add('note', $id);

        //get note
        $notes = $this->noterepo->search($id);

        $this->applyPermissions($notes->first());

        //reponse payload
        $payload = [
            'notes' => $notes,
        ];

        //generate a response
        return new UpdateResponse($payload);
    }

    /**
     * Remove the specified note from storage.
     * @param int $id note id
     * @return \Illuminate\Http\Response
     */
    public function destroy($id)
    {

        $note = \App\Models\Note::Where('note_id', $id)->first();

        //remove the item
        $note->delete();

        //reponse payload
        $payload = [
            'note_id' => $id,
        ];

        //generate a response
        return new DestroyResponse($payload);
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
            'dynamic_search_url' => url('projectinventory/search?action=search&noteresource_id=' . request('noteresource_id') . '&noteresource_type=' . request('noteresource_type')),
            'add_button_classes' => 'add-edit-note-button',
            'load_more_button_route' => 'notes',
            'source' => 'list',
        ];

        //default modal settings (modify for sepecif sections)
        $page += [
            'add_modal_title' => "projectinventory",
            'add_modal_create_url' => url('projectinventory/create?noteresource_id=' . request('noteresource_id') . '&noteresource_type=' . request('noteresource_type')),
            'add_modal_action_url' => url('projectinventory?noteresource_id=' . request('noteresource_id') . '&noteresource_type=' . request('noteresource_type')),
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
