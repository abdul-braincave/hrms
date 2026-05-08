<?php

use App\Http\Controllers\API\AuthController;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| API Routes
|--------------------------------------------------------------------------
|
| Here is where you can register API routes for your application. These
| routes are loaded by the RouteServiceProvider within a group which
| is assigned the "api" middleware group. Enjoy building your API!
|
*/

header('Access-Control-Allow-Origin: *');
header('Access-Control-Allow-Headers: Authorization, Content-Type');


Route::middleware('auth:api')->get('/user', function (Request $request) {
    return $request->user();
});

Route::post('auth/login', [AuthController::class, 'login']);

Route::group(['middleware' => 'auth:api', 'prefix' => 'auth'], function () {
    Route::post('logout', 'API\AuthController@logout');
    Route::post('refresh', 'API\AuthController@refresh');
    Route::post('me', 'API\AuthController@me');
});
Route::group(['middleware' => 'auth:api'], function () {

    Route::GET('safety-check', 'API\SafetyCheckController@index');

    Route::GET('users/me/summary', 'API\AuthController@profile');
    Route::GET('users/me/details', 'API\AuthController@fullDetail');
    Route::group(['prefix' => 'face'], function () {
        Route::POST('/register', 'API\FaceController@store');
        Route::POST('/verify', 'API\FaceController@faceRecognition');
        Route::GET('/status', 'API\FaceController@status');
    });
    Route::group(['prefix' => 'leaves'], function () {
        Route::get('leave-types', 'API\LeaveController@leaveTypes');
        Route::get("/", "API\LeaveController@index");
        Route::get("/{id}", "API\LeaveController@show")->where('id', '[0-9]+');
        Route::post("/", "API\LeaveController@store");
        Route::delete("/{id}", "API\LeaveController@destroy")->where('id', '[0-9]+');
    });
    Route::group(['prefix' => 'attendance'], function () {
        Route::get('/', 'API\AttendanceController@isClockedIn');
        Route::post('/', 'API\AttendanceController@setClockIn');
        Route::post('/clockout', 'API\AttendanceController@setClockOut');

        Route::get('/summary', 'API\AttendanceController@yearlySummary'); //done
        Route::get('/monthly', 'API\AttendanceController@monthlySummary'); //done
        Route::get('/details', 'API\AttendanceController@dayDetail');
    });
    Route::group(['prefix' => 'worker'], function () {
        Route::get("/", "API\WorkerController@index");
        Route::get("/{worker}", "API\WorkerController@show")->where('worker', '[0-9]+');
        Route::post("setClockIn", "API\WorkerController@setClockIn");
        Route::post("setClockOut", "API\WorkerController@setClockOut");
    });

    Route::group(['prefix' => 'payslips'], function () {
        Route::get("/", "API\PayslipController@index");
        Route::get("/{payslip}", "API\PayslipController@show")->where('payslip', '[0-9]+');
        Route::get("/{payslip}", "API\PayslipController@show");
    });
    Route::group(['prefix' => 'petty-cash'], function () {
        Route::get("/accounts", "API\PettyCashController@accounts");
        Route::get("/sites", "API\PettyCashController@sites");
        Route::get("/categories", "API\PettyCashController@categories");
        Route::get("/payment_methods", "API\PettyCashController@paymentMethods");
        Route::get('/permissions', 'API\PettyCashController@permissions');
    });
    Route::post('/location', 'API\LocationController@storeLocation');

    Route::get('/dashboard', 'API\Dashboard@index');

    //PROJECTS & PROJECT
    Route::group(['prefix' => 'projects'], function () {
        Route::get("/", "API\Projects@index");
        Route::get("/latest", "API\Projects@latest");
        Route::get("/stats", "API\Projects@stats");
        Route::get("/{project}", "API\Projects@show")->where('project', '[0-9]+');
        Route::post("/delete", "Projects@destroy")->middleware(['demoModeCheck']);
        Route::get("/change-category", "Projects@changeCategory");
        Route::post("/change-category", "Projects@changeCategoryUpdate");
        Route::get("/{project}/change-status", "Projects@changeStatus")->where('project', '[0-9]+');
        Route::post("/{project}/change-status", "Projects@changeStatusUpdate")->where('project', '[0-9]+');
        Route::get("/{project}/project-details", "Projects@details")->where('project', '[0-9]+');
        Route::post("/{project}/project-details", "Projects@updateDescription")->where('project', '[0-9]+');
        Route::put("/{project}/stop-all-timers", "Projects@stopAllTimers")->where('project', '[0-9]+');

        //dynamic load
        Route::any("/{project}/{section}", "Projects@showDynamic")
            ->where(['project' => '[0-9]+', 'section' => 'details|comments|files|tasks|invoices|payments|timesheets|expenses|estimates|milestones|tickets|notes']);
    });
    Route::resource('projects', 'Projects');

    //TASKS
    Route::group(['prefix' => 'tasks'], function () {
        Route::any("/", "API\Tasks@index");
        Route::any("/timer/{id}/start", "Tasks@timerStart")->where('id', '[0-9]+');
        Route::any("/timer/{id}/stop", "Tasks@timerStop")->where('id', '[0-9]+');
        Route::any("/timer/{id}/stopall", "Tasks@timerStopAll")->where('id', '[0-9]+');
        Route::post("/delete", "Tasks@destroy")->middleware(['demoModeCheck']);
        Route::post("/{task}/toggle-status", "Tasks@toggleStatus")->where('task', '[0-9]+');
        Route::post("/{task}/update-description", "Tasks@updateDescription")->where('task', '[0-9]+');
        Route::post("/{task}/attach-files", "Tasks@attachFiles")->where('task', '[0-9]+');
        Route::delete("/delete-attachment/{uniqueid}", "Tasks@deleteAttachment")->middleware(['demoModeCheck']);
        Route::get("/download-attachment/{uniqueid}", "Tasks@downloadAttachment");
        Route::post("/{task}/post-comment", "Tasks@storeComment")->where('task', '[0-9]+');
        Route::delete("/delete-comment/{commentid}", "Tasks@deleteComment")->where('commentid', '[0-9]+');
        Route::post("/{task}/update-title", "Tasks@updateTitle")->where('task', '[0-9]+');
        Route::post("/{task}/add-checklist", "Tasks@storeChecklist")->where('task', '[0-9]+');
        Route::post("/update-checklist/{checklistid}", "Tasks@updateChecklist")->where('checklistid', '[0-9]+');
        Route::delete("/delete-checklist/{checklistid}", "Tasks@deleteChecklist")->where('checklistid', '[0-9]+');
        Route::post("/toggle-checklist-status/{checklistid}", "Tasks@toggleChecklistStatus")->where('checklistid', '[0-9]+');
        Route::post("/{task}/update-start-date", "Tasks@updateStartDate")->where('task', '[0-9]+');
        Route::post("/{task}/update-due-date", "Tasks@updateDueDate")->where('task', '[0-9]+');
        Route::post("/{task}/update-status", "Tasks@updateStatus")->where('task', '[0-9]+');
        Route::post("/{task}/update-priority", "Tasks@updatePriority")->where('task', '[0-9]+');
        Route::post("/{task}/update-visibility", "Tasks@updateVisibility")->where('task', '[0-9]+');
        Route::post("/{task}/update-milestone", "Tasks@updateMilestone")->where('task', '[0-9]+');
        Route::post("/{task}/update-assigned", "Tasks@updateAssigned")->where('task', '[0-9]+');
        Route::post("/update-position", "Tasks@updatePosition");
        Route::any("/v/{task}/{slug}", "Tasks@index")->where('task', '[0-9]+');
    });
    Route::resource('tasks', 'Tasks');
});
