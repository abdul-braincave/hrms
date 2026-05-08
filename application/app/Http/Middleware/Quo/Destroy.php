<?php

/** --------------------------------------------------------------------------------
 * This middleware class handles [destroy] precheck processes for tasks
 *
 * @package    Grow CRM
 * @author     NextLoop
 *----------------------------------------------------------------------------------*/

namespace App\Http\Middleware\Quo;
use App\Models\Task;
use App\Permissions\TaskPermissions;
use Closure;
use Log;

class Destroy {

    /**
     * The permisson repository instance.
     */
    protected $taskpermissions;

    /**
     * Inject any dependencies here
     *
     */
    public function __construct(TaskPermissions $taskpermissions, Task $task_model) {

        //task permissions repo
        $this->taskpermissions = $taskpermissions;

    }

    /**
     * Check user permissions to destroy a task
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  \Closure  $next
     * @return mixed
     */
    public function handle($request, Closure $next) {

        //for a single item request - merge into an $ids[x] array and set as if checkox is selected (on)
        if (is_numeric($request->route('task'))) {
            $ids[$request->route('task')] = 'on';
            request()->merge([
                'ids' => $ids,
            ]);
        }

        //loop through each task and check permissions
        if (is_array(request('ids'))) {

            //validate each item in the list exists
            foreach (request('ids') as $id => $value) {
                //only checked items
                if ($value == 'on') {
                    //validate
                    if (!$task = \App\Models\Task::Where('task_id', $id)->first()) {
                        abort(409, __('lang.one_of_the_selected_items_nolonger_exists'));
                    }
                }
                //permission on each one
                if (!$this->taskpermissions->check('delete', $id)) {
                    abort(403, __('lang.permission_denied_for_this_item') . " - #$id");
                }
            }
        } else {
            //no items were passed with this request
            Log::error("no items were sent with this request", ['process' => '[permissions][tasks][change-category]', 'ref' => config('app.debug_ref'), 'function' => __function__, 'file' => basename(__FILE__), 'line' => __line__, 'path' => __file__, 'task id' => $task_id ?? '']);
            abort(409);
        }

        //all is on - passed
        return $next($request);
    }

    // public function handle($request, Closure $next) 
    // {

    //     // ✅ FIX 1: Convert single delete into checkbox-style request
    //     if ($request->route('task_id') && !request()->has('ids')) {
    //         $ids[$request->route('task_id')] = 'on';

    //         request()->merge([
    //             'ids' => $ids
    //         ]);
    //     }

    //     // ✅ FIX 2: If STILL no ids → hard fail (your 409 error)
    //     if (!request()->has('ids')) {
    //         Log::error("no items were sent with this request", [
    //             'process' => '[permissions][tasks][change-category]',
    //             'ref' => config('app.debug_ref'),
    //             'function' => __function__,
    //             'file' => basename(__FILE__),
    //             'line' => __line__,
    //             'path' => __file__,
    //             'task id' => request()->route('task_id') ?? ''
    //         ]);

    //         abort(409);
    //     }

    //     // ✅ FIX 3: Validate each selected task
    //     foreach (request('ids') as $id => $value) {

    //         if ($value == 'on') {

    //             // validate task exists
    //             if (!$task = \App\Models\Task::where('task_id', $id)->first()) {
    //                 abort(409, __('lang.one_of_the_selected_items_nolonger_exists'));
    //             }

    //             // permission check
    //             if (!$this->taskpermissions->check('delete', $id)) {
    //                 abort(403, __('lang.permission_denied_for_this_item') . " - #$id");
    //             }
    //         }
    //     }

    //     return $next($request);
    // }

}
