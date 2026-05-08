<?php

/** --------------------------------------------------------------------------------
 * This middleware class handles [index] precheck processes for tasks
 *
 * @package    Grow CRM
 * @author     NextLoop
 *----------------------------------------------------------------------------------*/

namespace App\Http\Middleware\quo;

use App\Models\Task;
use App\Permissions\ProjectPermissions;
use App\Permissions\TaskPermissions;
use Closure;
use Log;
use Illuminate\Support\Facades\Gate;

class Index {

    /**
     * The project permisson repository instance.
     */
    protected $projectpermissons;

    /**
     * The permisson repository instance.
     */
    protected $taskpermissions;

    /**
     * Inject any dependencies here
     *
     */
    public function __construct(ProjectPermissions $projectpermissons, TaskPermissions $taskpermissions) {

        $this->projectpermissons = $projectpermissons;

        $this->taskpermissions = $taskpermissions;
    }

    /**
     * This middleware does the following
     *   2. checks users permissions to [view] tasks
     *   3. modifies the request object as needed
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  \Closure  $next
     * @return mixed
     */
    // public function handle($request, Closure $next) {

    //     //various frontend and visibility settings
    //     $this->fronteEnd();

    //     //toggle layout
    //     $this->toggleKanbanView();

    //     //[limit] - for users with only local level scope
    //     if (auth()->user()->is_team) {
    //         if (auth()->user()->role->role_tasks_scope == 'own') {
    //             request()->merge(['filter_my_tasks' => array(auth()->id())]);
    //         }
    //     }

    //     //first check - if this is a dynamic task url
    //     if (is_numeric(request()->route('task')) && request()->segment(2) == 'v') {
    //         if ($this->taskpermissions->check('view', request()->route('task'))) {
    //             config([
    //                 'visibility.dynamic_load_modal' => true,
    //                 'settings.dynamic_trigger_dom' => '#dynamic-task-content',
    //             ]);
    //             return $next($request);
    //         } else {
    //             abort(404);
    //         }
    //     }

    //     //team user permission
    //     if (auth()->user()->is_team) {

    //         //viewing from projetc page
    //         if (request()->filled('taskresource_type') == 'project' && request()->filled('taskresource_id')) {
    //             //if user is a super user on the project - show all tasks
    //             if ($this->projectpermissons->check('super-user', request('taskresource_id'))) {
    //                 //toggle 'my tasks' button opntions
    //                 $this->toggleOwnFilter();
    //                 return $next($request);
    //             }
    //         }

    //         //generally
    //         if (auth()->user()->role->role_tasks >= 1) {
    //             //toggle 'my tasks' button opntions
    //             $this->toggleOwnFilter();
    //             return $next($request);
    //         }
    //     }

    //     //client - view tasks lists only when requested via an ajax call from projects page
    //     if (auth()->user()->is_client) {
    //         request()->merge([
    //             'filter_task_client_visibility' => 'yes',
    //             'filter_as_per_project_permissions' => 'yes',
    //             'filter_task_clientid' => auth()->user()->clientid,
    //         ]);
    //         return $next($request);
    //     }

    //     //permission denied
    //     Log::error("permission denied", ['process' => '[permissions][tasks][index]', 'ref' => config('app.debug_ref'), 'function' => __function__, 'file' => basename(__FILE__), 'line' => __line__, 'path' => __file__]);
    //     abort(403);
    // }
public function handle($request, Closure $next) {

    //various frontend and visibility settings
    $this->fronteEnd();

    //toggle layout
    $this->toggleKanbanView();
  if (!Gate::allows('permission', ['3001'])) {
             Log::error("permission denied", ['process' => '[permissions][tasks][index]', 'ref' => config('app.debug_ref'), 'function' => __function__, 'file' => basename(__FILE__), 'line' => __line__, 'path' => __file__]);
             abort(403);

        }
    //[limit] - for users with only local level scope
    if (auth()->user()->is_team) {
        if (auth()->user()->role->role_tasks_scope == 'own') {
            request()->merge(['filter_my_tasks' => array(auth()->id())]);
        }
    }

    //first check - if this is a dynamic task url
    if (is_numeric(request()->route('task')) && request()->segment(2) == 'v') {
        // Allow all users to view tasks regardless of permissions (bypass check)
        config([
            'visibility.dynamic_load_modal' => true,
            'settings.dynamic_trigger_dom' => '#dynamic-task-content',
        ]);
        return $next($request); // Allow to move forward without permission checks
    }

    // Allow team users to view all tasks (bypass permission checks)
    if (auth()->user()->is_team) {
        return $next($request); // Proceed without restrictions
    }

    // Allow clients to view tasks (bypass permission checks)
    if (auth()->user()->is_client) {
        request()->merge([
            'filter_task_client_visibility' => 'yes',
            'filter_as_per_project_permissions' => 'yes',
            'filter_task_clientid' => auth()->user()->clientid,
        ]);
        return $next($request); // Proceed without restrictions
    }

    // If no permissions are matched, deny access
    Log::error("permission denied", ['process' => '[permissions][tasks][index]', 'ref' => config('app.debug_ref'), 'function' => __function__, 'file' => basename(__FILE__), 'line' => __line__, 'path' => __file__]);
    abort(403);
}
    /*
     * various frontend and visibility settings
     */
    // private function fronteEnd() {

    //     //defaults
    //     config([
    //         'visibility.tasks_col_project' => false,
    //         'visibility.tasks_col_priority' => false,
    //         'visibility.taskss_kanban_actions' => true,
    //         'visibility.tasks_col_project' => false,
    //         'visibility.tasks_col_milestone' => false,
    //         'visibility.tasks_col_priority' => false,
    //     ]);

    //     /**
    //      * shorten resource type and id (for easy appending in blade templates)
    //      * [usage]
    //      *   replace the usual url('task') with urlResource('task'), in blade templated
    //      * */
    //     if (request('taskresource_type') != '' || is_numeric(request('taskresource_id'))) {
    //         request()->merge([
    //             'resource_query' => 'ref=list&taskresource_type=' . request('taskresource_type') . '&taskresource_id=' . request('taskresource_id'),
    //         ]);
    //     } else {
    //         request()->merge([
    //             'resource_query' => 'ref=list',
    //         ]);
    //     }

    //     //permissions -viewing
    //     if (auth()->user()->role->role_tasks >= 1) {
    //         if (auth()->user()->is_team) {
    //             config([
    //                 'visibility.tasks_col_assigned' => true,
    //                 'visibility.list_page_actions_filter_button' => false,
    //                 'visibility.list_page_actions_search' => true,
    //                 'visibility.stats_toggle_button' => true,
    //                 'visibility.tasks_checkbox' => true,
    //                 'visibility.tasks_col_mytime' => true,
    //             ]);
    //             if (auth()->user()->role_id == 1) {
    //                 config([
    //                     'visibility.tasks_col_all_time' => false,
    //                 ]);
    //             }
    //         }
    //         if (auth()->user()->is_client) {
    //             config([
    //                 //visibility
    //                 'visibility.list_page_actions_search' => true,
    //                 'visibility.tasks_col_project' => false,
    //                 'visibility.tasks_nocheckbox' => true,
    //             ]);
    //             if (config('system.settings_projects_clientperm_assigned_view') == 'yes') {
    //                 config([
    //                     'visibility.tasks_col_assigned' => true,
    //                 ]);
    //             }
    //         }
    //     }

    //     //permissions -adding
    //     if (auth()->user()->is_team) {
    //         if (auth()->user()->role->role_tasks >= 2) {
    //             config([
    //                 //visibility
    //                 'visibility.list_page_actions_add_button' => true,
    //                 'visibility.tasks_col_checkboxes' => true,
    //             ]);
    //         }
    //     }

    //     //columns visibility
    //     if (request('taskresource_type') == 'client') {
    //         config([
    //             //visibility
    //             'visibility.tasks_col_client' => false,
    //             'visibility.filter_panel_client_task' => false,
    //             'visibility.tasks_col_category' => false,
    //         ]);
    //     }

    //     //visibility of 'filter assigned" in filter panel
    //     if (auth()->user()->is_team) {
    //         if (auth()->user()->role->role_tasks_scope == 'global') {
    //             config([
    //                 //visibility
    //                 'visibility.filter_panel_assigned' => true,
    //             ]);
    //         }
    //     }

    //     //team users, show more important columns
    //     if (auth()->user()->is_team) {
    //         if (!auth()->user()->is_admin) {
    //             config([
    //                 'visibility.tasks_col_assigned' => false,
    //                 'visibility.tasks_col_priority' => true,
    //             ]);
    //         }
    //     }

    //     //visibility from project page
    //     if (request()->filled('taskresource_id') && request('taskresource_type') == 'project') {
    //         config([
    //             'visibility.tasks_filter_milestone' => true,
    //             'visibility.tasks_col_project' => false,
    //         ]);
    //     }
    // }
private function fronteEnd() {
    // Defaults: Make sure these settings are enabled for all users
    config([
        'visibility.tasks_col_assigned' => true,  // Show Assigned Column
        'visibility.list_page_actions_filter_button' => true, // Show Filter Button
        'visibility.list_page_actions_search' => true, // Show Search Button
        'visibility.stats_toggle_button' => true, // Show Stats Toggle Button
        'visibility.tasks_checkbox' => true, // Show Task Checkbox
        'visibility.tasks_col_mytime' => true, // Show My Time Column
        'visibility.tasks_col_project' => true, // Show Project Column (Optional)
        'visibility.tasks_col_priority' => true, // Show Priority Column (Optional)
        'visibility.tasks_col_milestone' => true, // Show Milestone Column (Optional)
                'visibility.quo_kanban_actions' => true, // Show Add Button

    ]);

    /**
     * Shorten resource type and id for easy appending in blade templates.
     * [usage] Replace url('task') with urlResource('task') in blade templates.
     */
    if (request('taskresource_type') != '' || is_numeric(request('taskresource_id'))) {
        request()->merge([
            'resource_query' => 'ref=list&taskresource_type=' . request('taskresource_type') . '&taskresource_id=' . request('taskresource_id'),
        ]);
    } else {
        request()->merge([
            'resource_query' => 'ref=list',
        ]);
    }

    // Permissions - viewing: Allow all users to see tasks (force visibility for all)
    if (auth()->user()->role->role_tasks >= 1) {
        // Team users: Show all task-related buttons and filters
        if (auth()->user()->is_team) {
            config([
                'visibility.tasks_col_assigned' => true,  // Show Assigned Column for team
                'visibility.list_page_actions_filter_button' => true, // Show Filter Button
                'visibility.list_page_actions_search' => true, // Show Search Button
                'visibility.stats_toggle_button' => true, // Show Stats Toggle Button
                'visibility.tasks_checkbox' => true, // Show Checkboxes for team
                'visibility.tasks_col_mytime' => true, // Show My Time Column for team
            ]);
        }

        // Client users: Show search and basic view with tasks
        if (auth()->user()->is_client) {
            config([
                'visibility.list_page_actions_search' => true, // Show Search Button for clients
                'visibility.tasks_col_project' => true, // Show Project Column for clients
                'visibility.tasks_nocheckbox' => true, // Disable Task Checkbox for clients
            ]);

            // Show assigned column if the client has permission
            if (config('system.settings_projects_clientperm_assigned_view') == 'yes') {
                config([
                    'visibility.tasks_col_assigned' => true, // Show Assigned Column for clients
                ]);
            }
        }
    }

    // Permissions - Adding: Show Add Button and Checkboxes for team members with permissions
    if (auth()->user()->is_team) {
        if (auth()->user()->role->role_tasks >= 2) {
            config([
                'visibility.list_page_actions_add_button' => true, // Show Add Button

                'visibility.tasks_col_checkboxes' => true, // Show Checkboxes
            ]);
        }else{
            if (Gate::allows('permission', ['3002'])) {
            config([
                'visibility.list_page_actions_add_button' => true,
            ]);
        } else {
            config([
                'visibility.list_page_actions_add_button' => false, // Otherwise, hide it
            ]);
        }


        }
    }

    // Columns visibility based on resource type
    if (request('taskresource_type') == 'client') {
        config([
            'visibility.tasks_col_client' => false, // Hide Client Column
            'visibility.filter_panel_client_task' => false, // Hide Client Filter
            'visibility.tasks_col_category' => false, // Hide Category Column
              'visibility.list_page_actions_add_button' => false, // Show Add Button
                'visibility.tasks_col_checkboxes' => false,
        ]);
    }
    // if (request('estimateresource_type') == 'client') {
    //     config([
    //         'visibility.tasks_col_client' => false, // Hide Client Column
    //         'visibility.filter_panel_client_task' => false, // Hide Client Filter
    //         'visibility.tasks_col_category' => false, // Hide Category Column
    //           'visibility.list_page_actions_add_button' => false, // Show Add Button
    //             'visibility.tasks_col_checkboxes' => false,
    //     ]);
    // }

    // Visibility of 'filter assigned' in filter panel for team members with global scope
    if (auth()->user()->is_team && auth()->user()->role->role_tasks_scope == 'global') {
        config([
            'visibility.filter_panel_assigned' => true, // Show Assigned Filter
        ]);
    }

    // Team users, show important columns (like priority) and hide others
    if (auth()->user()->is_team) {
        if (!auth()->user()->is_admin) {
            config([
                'visibility.tasks_col_assigned' => false, // Hide Assigned Column for non-admin team members
                'visibility.tasks_col_priority' => true, // Show Priority Column for team
            ]);
        }
    }

    // If viewing from a project page, modify visibility accordingly
    if (request()->filled('taskresource_id') && request('taskresource_type') == 'project') {
        config([
            'visibility.tasks_filter_milestone' => true, // Show Milestone Filter
            'visibility.tasks_col_project' => true, // Show Project Column for projects
        ]);
    }
}
    function toggleOwnFilter() {

        //visibility of 'my task(s" button - only users with globa scope need this button
        if (auth()->user()->role->role_tasks_scope == 'global') {
            config([
                //visibility
                'visibility.own_tasks_toggle_button' => false,
            ]);
        }

        //update 'own tasks filter'
        if (request('toggle') == 'pref_filter_own_tasks') {
            //toggle database settings
            auth()->user()->pref_filter_own_tasks = (auth()->user()->pref_filter_own_tasks == 'yes') ? 'no' : 'yes';
            auth()->user()->save();
        }

        //a filter panel search has been done with assigned - so reset 'my tasks' to 'no'
        if (request()->filled('filter_assigned')) {
            if (auth()->user()->pref_filter_own_tasks == 'yes') {
                auth()->user()->pref_filter_own_tasks = 'no';
                auth()->user()->save();
            }
        }

        //set
        if (auth()->user()->pref_filter_own_tasks == 'yes') {
            request()->merge(['filter_my_tasks' => auth()->id()]);
        }

    }

    function toggleKanbanView() {
        //update 'own tasks filter'
        if (request('toggle') == 'layout') {
            //toggle database settings
            auth()->user()->pref_view_tasks_layout = (auth()->user()->pref_view_tasks_layout == 'kanban') ? 'list' : 'kanban';
            auth()->user()->save();
        }

        //css setting for body
        if (auth()->user()->pref_view_tasks_layout == 'kanban') {
            config([
                'settings.css_kanban' => 'kanban',
                'visibility.kanban_tasks_sorting' => true,
            ]);
        }
    }

}
