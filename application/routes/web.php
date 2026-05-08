<?php

//TESTING [DEV]

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Manufacturing\MRPController;
use App\Http\Controllers\ManufacturingOrderController;
use App\Http\Controllers\Manufacturing\OperationController;
use App\Http\Controllers\property\PropertyManageController;
use App\Http\Controllers\property\PropertyRentController;
use App\Http\Controllers\property\PropertyDashboardController;
use App\Http\Controllers\property\PropertyMaintenanceController;
use App\Http\Controllers\property\PropertyComplainController;
// use Illuminate\Support\Facades\Auth;

use App\Http\Controllers\Manufacturing\BillOfMaterialController;


use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Artisan;
use App\Http\Controllers\ImportController;
use App\Http\Controllers\company\CompanyController;
use App\Http\Controllers\finance\{
    BankManagementController,
    TransactionController,
    CashRegisterController,
    DashboardController,
    PettyCashController
};

use App\Http\Controllers\ETimeOffice\ETimeOfficeController;
use App\Http\Controllers\Zkteco\ZktecoController;


Route::prefix('company')->as('company.')->group(function () {
    Route::get('list', [CompanyController::class, 'list'])->name('list');
});

Route::post('/employees/import', [ImportController::class, 'employeesImport'])->name('employees.import');
Route::get('/employees/export', [ImportController::class, 'employeesExport'])->name('employees.export');

Route::get('/sync/attendance', [ETimeOfficeController::class, 'syncInOutData'])
    ->name('sync.attendance');
Route::get('/sync/zkteco-attendance', [ZktecoController::class, 'syncInOutData'])
    ->name('sync.zkteco.attendance');
// Route::get("test", "Test@index");
// Route::post("test", "Test@index");

//HOME PAGE
Route::any('/', function () {
    return redirect('/grid-menu');
});
Route::any('project/dashboard', 'Home@index')->name('home');
// Route::any('home', 'Home@index')->name('home');

//LOGIN & SIGNUP
Route::get("/login", "Authenticate@logIn")->name('login');
Route::post("/login", "Authenticate@logInAction");
Route::get("/forgotpassword", "Authenticate@forgotPassword");
Route::post("/forgotpassword", "Authenticate@forgotPasswordAction");
Route::get("/signup", "Authenticate@signUp");
Route::post("/signup", "Authenticate@signUpAction");
Route::get("/resetpassword", "Authenticate@resetPassword");
Route::post("/resetpassword", "Authenticate@resetPasswordAction");

//LOGOUT
Route::any('logout', function () {
    Auth::logout();
    return redirect('/login');
});


//CLIENTS
Route::group(['prefix' => 'clients'], function () {
    Route::any("/search", "Clients@index");
    Route::post("/delete", "Clients@destroy")->middleware(['demoModeCheck']);
    Route::get("/change-category", "Clients@changeCategory");
    Route::post("/change-category", "Clients@changeCategoryUpdate");
    Route::post("/store", "Clients@store");

    Route::get("/logo", "Clients@logo");
    Route::put("/logo", "Clients@updateLogo")->middleware(['demoModeCheck']);

    //dynamic load
    Route::any("/{client}/{section}", "Clients@showDynamic")
        ->where(['client' => '[0-9]+', 'section' => 'contacts|address|addressb|projects|files|tickets|invoices|expenses|payments|timesheets|estimates|notes|subtasks']);
});
Route::any("/client/{x}/profile", "Clients@profile")->where('x', '[0-9]+');

Route::get('delete_logo', 'Clients@Delete_logo')->name('client.delete_logo');
Route::get('client_status_change', 'Clients@Client_status_change')->name('client.client_status_change');
Route::get('add_more_tha_owner', 'Clients@Add_more_tha_owner')->name('client.add_more_tha_owner');
Route::resource('clients', 'Clients');

//CONTACTS
Route::group(['prefix' => 'contacts'], function () {
    Route::any("/search", "Contacts@index");
    Route::get("/updatepreferences", "Contacts@updatePreferences");
    Route::post("/delete", "Contacts@destroy")->middleware(['demoModeCheck']);
});
Route::resource('contacts', 'Contacts');
Route::resource('users', 'Contacts');

//NOTES
Route::group(['prefix' => 'address'], function () {
    Route::any("/search", "Address@index");

    Route::post("/delete", "Address@destroy")->middleware(['demoModeCheck']);
});
Route::post('/setDefaultAddress', "Address@DefatAddress")->name("setDefaultAddress");
Route::resource('address', 'Address');
//TEAM

Route::group(['prefix' => 'addressb'], function () {
    Route::any("/search", "Addressb@index");
    Route::get("/updatepreferences", "Addressb@updatePreferences");
    Route::post("/delete", "Addressb@destroy")->middleware(['demoModeCheck']);
});
Route::resource('addressb', 'Addressb');



//TEAM
//TEAM
Route::group(['prefix' => 'team'], function () {
    Route::any("/search", "Team@index");
    Route::get("/updatepreferences", "Team@updatePreferences");
});
Route::resource('team', 'Team');

//SETTINGS - USER
Route::group(['prefix' => 'user'], function () {
    Route::get("/avatar", "User@avatar");
    Route::put("/avatar", "User@updateAvatar")->middleware(['demoModeCheck']);
    Route::get("/notifications", "User@notifications");
    Route::put("/notifications", "User@updateNotifications");
    Route::get("/updatepassword", "User@updatePassword");
    Route::put("/updatepassword", "User@updatePasswordAction")->middleware(['demoModeCheck']);
    Route::get("/updatenotifications", "User@updateNotifications");
    Route::put("/updatenotifications", "User@updateNotificationsAction")->middleware(['demoModeCheck']);
    Route::post("/updatelanguage", "User@updateLanguage");
});

//INVOICES
Route::group(['prefix' => 'invoices'], function () {
    Route::any("/search", "Invoices@index");
    Route::post("/delete", "Invoices@destroy")->middleware(['demoModeCheck']);
    Route::get("/change-category", "Invoices@changeCategory");
    Route::post("/change-category", "Invoices@changeCategoryUpdate");
    Route::get("/add-payment", "Invoices@addPayment");
    Route::post("/add-payment", "Invoices@addPayment");
    Route::get("/{invoice}/clone", "Invoices@createClone")->where('invoice', '[0-9]+');
    Route::post("/{invoice}/clone", "Invoices@storeClone")->where('invoice', '[0-9]+');
    Route::get("/{invoice}/stop-recurring", "Invoices@stopRecurring")->where('invoice', '[0-9]+');
    Route::get("/{invoice}/attach-project", "Invoices@attachProject")->where('invoice', '[0-9]+');
    Route::post("/{invoice}/attach-project", "Invoices@attachProjectUpdate")->where('invoice', '[0-9]+');
    Route::get("/{invoice}/detach-project", "Invoices@dettachProject")->where('invoice', '[0-9]+');
    Route::get("/{invoice}/email-client", "Invoices@emailClient")->where('invoice', '[0-9]+');
    Route::get("/{invoice}/download-pdf", "Invoices@downloadPDF")->where('invoice', '[0-9]+');
    Route::get("/{invoice}/recurring-settings", "Invoices@recurringSettings")->where('invoice', '[0-9]+');
    Route::post("/{invoice}/recurring-settings", "Invoices@recurringSettingsUpdate")->where('invoice', '[0-9]+');
    Route::get("/{invoice}/edit-invoice", "Invoices@show")->where('invoice', '[0-9]+')->middleware(['invoicesMiddlewareEdit', 'invoicesMiddlewareShow']);
    //Route::post("/{invoice}/edit-invoice", "Invoices@saveInvoice")->where('invoice', '[0-9]+');
    Route::get("/{invoice}/pdf", "Invoices@show")->where('invoice', '[0-9]+')->middleware(['invoicesMiddlewareShow']);
    Route::get("/{invoice}/publish", "Invoices@publishInvoice")->where('invoice', '[0-9]+')->middleware(['invoicesMiddlewareEdit', 'invoicesMiddlewareShow']);
    Route::get("/{invoice}/resend", "Invoices@resendInvoice")->where('invoice', '[0-9]+')->middleware(['invoicesMiddlewareEdit', 'invoicesMiddlewareShow']);
    Route::get("/{invoice}/stripe-payment", "Invoices@paymentStripe")->where('invoice', '[0-9]+');
    Route::get("/{invoice}/paypal-payment", "Invoices@paymentPaypal")->where('invoice', '[0-9]+');
    Route::get("/timebilling/{project}/", "Timebilling@index")->where('project', '[0-9]+');
    Route::post("/{invoice}/update", "Invoices@update")->where('invoice', '[0-9]+');
    Route::delete("/{invoice}/delete", "Invoices@destroy")->where('invoice', '[0-9]+');

    Route::post("/create", "Invoices@store");
});
Route::resource('invoices', 'Invoices');

//REPORTS
Route::group(['prefix' => 'reports'], function () {

    Route::any("/", "ProjectCostReport@indexList");
    Route::any("/project_cost_report", "ProjectCostReport@indexList");
    Route::any("/exportCSV", "ProjectCostReport@exportCSV");
});
Route::resource('project_cost_report', 'ProjectCostReport');


Route::get('/invoice/{id}/preview', 'Invoices@preview');
Route::get('/invoice/{id}/print-preview', 'Invoices@printPreview');
Route::post('/expenses/upload-temp', 'Expenses@uploadTemp');

Route::get('/timecard/{id}/print-preview', 'Timecard@printPreview');

//ESTIMATES
Route::group(['prefix' => 'estimates'], function () {
    Route::any("/search", "Estimates@index");
    Route::post("/delete", "Estimates@destroy")->middleware(['demoModeCheck']);
    Route::get("/change-category", "Estimates@changeCategory");
    Route::post("/change-category", "Estimates@changeCategoryUpdate");
    Route::get("/{estimate}/attach-project", "Estimates@attachProject")->where('estimate', '[0-9]+');
    Route::post("/{estimate}/attach-project", "Estimates@attachProjectUpdate")->where('invoice', '[0-9]+');
    Route::get("/{estimate}/detach-project", "Estimates@dettachProject")->where('estimate', '[0-9]+');
    Route::get("/{estimate}/email-client", "Estimates@emailClient")->where('estimate', '[0-9]+');
    Route::get("/{estimate}/convert-to-invoice", "Estimates@convertToInvoice")->where('estimate', '[0-9]+');
    Route::get("/{estimate}/change-status", "Estimates@changeStatus")->where('estimate', '[0-9]+');
    Route::post("/{estimate}/change-status", "Estimates@changeStatusUpdate")->where('estimate', '[0-9]+');
    Route::post("/{estimate}/add-form", "Estimates@AddFormUpdate")->where('estimate', '[0-9]+');
    Route::get("/{estimate}/add-form", "Estimates@AddForm")->where('estimate', '[0-9]+');
    Route::get("/{estimate}/edit-estimate", "Estimates@show")->where('estimate', '[0-9]+')->middleware(['estimatesMiddlewareEdit', 'estimatesMiddlewareShow']);
    Route::post("/{estimate}/edit-estimate", "Estimates@saveEstimate")->where('estimate', '[0-9]+');
    Route::get("/{estimate}/pdf", "Estimates@show")->where('estimate', '[0-9]+')->middleware(['estimatesMiddlewareShow']);
    Route::get("/{estimate}/publish", "Estimates@publishEstimate")->where('estimate', '[0-9]+')->middleware(['estimatesMiddlewareEdit', 'estimatesMiddlewareShow']);
    Route::get("/{estimate}/publish-revised", "Estimates@publishRevisedEstimate")->where('estimate', '[0-9]+')->middleware(['estimatesMiddlewareEdit', 'estimatesMiddlewareShow']);
    Route::get("/{estimate}/resend", "Estimates@resendEstimate")->where('estimate', '[0-9]+')->middleware(['estimatesMiddlewareEdit', 'estimatesMiddlewareShow']);
    Route::get("/{estimate}/accept", "Estimates@acceptEstimate")->where('estimate', '[0-9]+');
    Route::get("/{estimate}/decline", "Estimates@declineEstimate")->where('estimate', '[0-9]+');
});
Route::get('/waitingforappoval', 'Estimates@F_waitingforappoval')->name('waitingforappoval');

Route::get('/get_supplier_data', 'Estimates@Get_supplierdata')->name('get_supplier_data');
Route::resource('estimates', 'Estimates');

//PAYMENTS
Route::group(['prefix' => 'payments'], function () {
    Route::any("/search", "Payments@index");
    Route::post("/delete", "Payments@destroy")->middleware(['demoModeCheck']);
    Route::get("/change-category", "Payments@changeCategory");
    Route::post("/change-category", "Payments@changeCategoryUpdate");
    Route::any("/v/{payment}", "Payments@index")->where('payment', '[0-9]+');
    Route::any("/thankyou", "Payments@thankYou");
});
Route::resource('payments', 'Payments');

//ITEMS
Route::group(['prefix' => 'items'], function () {
    Route::any("/search", "Items@index");
    Route::post("/delete", "Items@destroy")->middleware(['demoModeCheck']);
    Route::get("/change-category", "Items@changeCategory");
    Route::post("/change-category", "Items@changeCategoryUpdate");
});
Route::resource('items', 'Items');

//PRODUCTS (same as items above)
Route::group(['prefix' => 'products'], function () {
    Route::any("/search", "Items@index");
    Route::post("/delete", "Items@destroy")->middleware(['demoModeCheck']);
    Route::get("/change-category", "Items@changeCategory");
    Route::post("/change-category", "Items@changeCategoryUpdate");
});
Route::get("/getproductbyid", "Items@Getproductbyid")->name("getproductbyid");
Route::resource('products', 'Items');
Route::post('/onchange_amount', 'Items@onchange_function');



//EXPENSES
Route::group(['prefix' => 'expenses'], function () {
    Route::any("/search", "Expenses@index");
    Route::get("/attachments/download/{uniqueid}", "Expenses@downloadAttachment");
    Route::delete("/attachments/{uniqueid}", "Expenses@deleteAttachment")->middleware(['demoModeCheck']);
    Route::post("/delete", "Expenses@destroy")->middleware(['demoModeCheck']);
    Route::get("/{expense}/attach-dettach", "Expenses@attachDettach")->where('invoice', '[0-9]+');
    Route::post("/{expense}/attach-dettach", "Expenses@attachDettachUpdate")->where('invoice', '[0-9]+');
    Route::get("/change-category", "Expenses@changeCategory");
    Route::post("/change-category", "Expenses@changeCategoryUpdate");
    Route::get("/{expense}/create-new-invoice", "Expenses@createNewInvoice")->where('expense', '[0-9]+');
    Route::post("/{expense}/create-new-invoice", "Expenses@createNewInvoice")->where('expense', '[0-9]+');
    Route::get("/{expense}/add-to-invoice", "Expenses@addToInvoice")->where('expense', '[0-9]+');
    Route::post("/{expense}/add-to-invoice", "Expenses@addToInvoice")->where('expense', '[0-9]+');
    Route::any("/v/{expense}", "Expenses@index")->where('expense', '[0-9]+');
});
Route::resource('expenses', 'Expenses');

//PROJECTS & PROJECT
Route::group(['prefix' => 'projects'], function () {
    Route::any("/search", "Projects@index");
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
        ->where(['project' => '[0-9]+', 'section' => 'details|comments|files|tasks|quo|invoices|payments|timesheets|expenses|quotaion|milestones|tickets|notes|projectinventory|prq|subtasks|project_cost_report']);
});
Route::resource('projects', 'Projects');

//TASKS
Route::group(['prefix' => 'tasks'], function () {
    Route::any("/search", "Tasks@index");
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

Route::group(['prefix' => 'quo'], function () {
    Route::any("/search", "quo@index");
    Route::get("/{id}/change-status", "quo@changeStatus")->where('quo', '[0-9]+');
    Route::post("/{id}/change-status", "quo@changeStatusUpdate")->where('quo', '[0-9]+');
});
Route::get('/getDefaultAddress', 'quo@GetDefaultAddress')->name('getDefaultAddress');
Route::get('/defaoutdataget', 'quo@Defaoutdataget')->name('defaoutdataget');

Route::get('/quo/overview', 'quo@overview')->name('quo.overview');
Route::get('/quo/products', 'quo@products')->name('quo.products');
Route::get('/quo/quotation', 'quo@quotationTab')->name('quo.quotationTab');
Route::get('/quo/billing', 'quo@billingTab')->name('quo.billing');
Route::get('/quo/list', 'quo@listTab')->name('quo.list');

Route::get('/quo/shipping', 'quo@shippingTab')->name('quo.shipping');
Route::get('/quo/invoice', 'quo@invoiceTab')->name('quo.invoice');
Route::get('/quo/files', 'quo@filesTab')->name('quo.files');
Route::get('/quo/payment', 'quo@paymentTab')->name('quo.payment');
Route::post('/setDefaultAddressQ', "quo@DefatAddressQ")->name("setDefaultAddressQ");
Route::post('/setDefaultAddressQS', "quo@DefatAddressQS")->name("setDefaultAddressQS");

Route::post(
    'paymentA',
    'quo@paymentA'
)
    ->name('quotation.payment-schedule.store');


Route::post(
    'paymentU',
    'quo@paymentU'
)
    ->name('quotation.payment-schedule.update');


Route::post(
    'paymentD',
    'quo@paymentD'
)
    ->name('quotation.payment-schedule.delete');

Route::get('/quo/address-details', 'quo@getAddressDetails')->name('quo.address.details');
Route::post('/quo/products/update', 'quo@updateProduct')->name('quo.products.update');
Route::post('/quo/products/delete', 'quo@deleteProduct')->name('quo.products.delete');
Route::post('/quo/update-field', 'quo@updateField')->name('quo.updateField');
Route::post('/quo/billing/update', 'quo@billingUpdate')->name('quo.billing.update');
Route::post('/quo/billing/delete', 'quo@deleteBilling')->name('quo.billing.delete');
Route::post('/quo/shipping/delete', 'quo@deleteShipping')->name('quo.shipping.delete');

Route::post('/quo/invoice/delete', 'quo@invoiceDelete')->name('quo.invoice.delete');

Route::post('/quo/files/upload', 'quo@uploadFile')->name('quo.files.upload');
Route::post('/quo/files/delete', 'quo@deleteFile')->name('quo.files.delete');

Route::get('/quo/{id}/pdf/preview', 'quo@pdfPreview')->name('quo.pdf.preview');
Route::get('/quo/{id}/pdf/download', 'quo@pdfDownload')->name('quo.pdf.download');
Route::get('/quo/{invoice}/invoice-pdf', 'quo@viewInvoicePdf')->name('quo.invoice.pdf.view');
Route::get('/quo/{invoice}/invoice-download', 'quo@downloadInvoicePdf')->name('quo.invoice.pdf.download');

//-----------------testing coustome modal------------------------------//
Route::get('/quo/custom-modal/create', 'quo@customModalCreate')->name('quo.customModalCreate');
Route::post('/quo/custom-modal/store', 'quo@customModalStore')->name('quo.customModalStore');



//-----------------testing coustome modal------------------------------//



Route::resource('quo', 'quo');


// sale order route similar to Quotation
Route::group(['prefix' => 'sale-order'], function () {
    Route::any("/search", "SaleOrderController@index");
    Route::get("/{id}/change-status", "SaleOrderController@changeStatus")->where('saleorder', '[0-9]+');
    Route::post("/{id}/change-status", "SaleOrderController@changeStatusUpdate")->where('saleorder', '[0-9]+');
});
Route::get('/sale-order/{id}/pdf/preview', 'SaleOrderController@pdfPreview')->name('sale.pdf.preview');
Route::get('/sale-order/{id}/pdf/download', 'SaleOrderController@pdfDownload')->name('sale_order.pdf.download');

Route::get('/sale-order-getDefaultAddress', 'SaleOrderController@GetDefaultAddress')->name('saleOrder_getDefaultAddress');
Route::get('/sale-order-defaoutdataget', 'SaleOrderController@Defaoutdataget')->name('saleOrder_defaoutdataget');
Route::match(['GET', 'POST'], '/saleorder/get-details/{id}', 'SaleOrderController@getDetails');
Route::post('/saleorder/update-field', 'SaleOrderController@updateSaleField')->name('sale.updateSaleField');

Route::get('/sale-order/overview', 'SaleOrderController@overview')->name('saleorder.overview');
Route::get('/sale-order/products', 'SaleOrderController@products')->name('saleorder.products');
Route::get('/sale-order/saleorder', 'SaleOrderController@quotationTab')->name('saleorder.quotationTab');
Route::get('/sale-order/billing', 'SaleOrderController@billingTab')->name('saleorder.billing');
Route::get('/sale-order/shipping', 'SaleOrderController@shippingTab')->name('saleorder.shipping');
Route::get('/sale-order/invoice', 'SaleOrderController@invoiceTab')->name('saleorder.invoice');
Route::get('/sale-order/files', 'SaleOrderController@filesTab')->name('saleorder.files');
Route::get('/sale-order/payment', 'SaleOrderController@paymentTab')->name('saleorder.payment');
Route::get('/sale-order/projects', 'SaleOrderController@projectsTab')->name('saleorder.projects');

Route::post('/sales/products/delete', 'SaleOrderController@deleteProduct');

Route::get('/sale-order/address-details', 'SaleOrderController@getAddressDetails')->name('quo.address.details');
Route::get('/sale-order/address-detailsS', 'SaleOrderController@getAddressDetailsS')->name('quo.address.detailsS');

Route::post('/sale-order/products/update', 'SaleOrderController@updateProduct')->name('saleorder.products.update');
Route::post('/sale-order/products/delete', 'SaleOrderController@deleteProduct')->name('saleorder.products.delete');
Route::post('/sale-order/update-field', 'SaleOrderController@updateField')->name('saleorder.updateField');
Route::post('/sale-order/billing/update', 'SaleOrderController@billingUpdate')->name(name: 'saleorder.billing.update');
Route::post('/sale-order/billing/delete', 'SaleOrderController@deleteBilling')->name('saleorder.billing.delete');
Route::post('/sale-order/shipping/delete', 'SaleOrderController@deleteShipping')->name('saleorder.shipping.delete');
Route::post('/setDefaultAddressSB', "SaleOrderController@DefatAddressSB")->name('setDefaultAddressSB');
Route::post('/setDefaultAddressSS', "SaleOrderController@DefatAddressSS")->name("setDefaultAddressSS");
//payment schedule
Route::post('/sales/payment-schedule/store', 'SaleOrderController@storePaymentSchedule')->name('sales.payment-schedule.store');
Route::post('/sales/payment-schedule/update', 'SaleOrderController@updatePaymentSchedule')->name('sales.payment-schedule.update');
Route::post('/sales/payment-schedule/delete', 'SaleOrderController@deletePaymentSchedule')->name('sales.payment-schedule.delete');

Route::post('/sale-order/invoice/delete', 'SaleOrderController@invoiceDelete')->name('saleorder.invoice.delete');

Route::post('/sale-order/files/upload', 'SaleOrderController@uploadFile')->name('saleorder.files.upload');
Route::post('/sale-order/files/delete', 'SaleOrderController@deleteFile')->name('saleorder.files.delete');

Route::get('/sale-order/{id}/pdf/preview', 'SaleOrderController@pdfPreview')->name('saleorder.pdf.preview');
Route::get('/sale-order/{id}/pdf/download', 'SaleOrderController@pdfDownload')->name('saleorder.pdf.download');
Route::get('/sale-order/{invoice}/invoice-pdf', 'SaleOrderController@viewInvoicePdf')->name('saleorder.invoice.pdf.view');
Route::get('/sale-order/{invoice}/invoice-download', 'SaleOrderController@downloadInvoicePdf')->name('saleorder.invoice.pdf.download');

//-----------------testing coustome modal------------------------------//
Route::get('/sale-order/custom-modal/create', 'SaleOrderController@customModalCreate')->name('saleorder.customModalCreate');
Route::post('/sale-order/custom-modal/store', 'SaleOrderController@customModalStore')->name('saleorder.customModalStore');

Route::resource('sale-order', 'SaleOrderController');
Route::post('/sale-order/products/update', 'SaleOrderController@updateProduct')->name('sale.products.update');


// invoice route similar to sale order
Route::group(['prefix' => 'invoice'], function () {
    Route::any("/search", "Invoices@index");
    Route::get('/saleorder/{id}/payment-schedules', 'Invoices@paymentSchedules');
    Route::get('/saleorder/{id}/items', 'Invoices@getsaleitems');
    Route::get('/get-gst-type', 'Invoices@getGstType');

    Route::get("/{id}/change-status", "Invoices@changeStatus")->where('finance-invoice', '[0-9]+');
    Route::post("/{id}/change-status", "Invoices@changeStatusUpdate")->where('finance-invoice', '[0-9]+');
});

Route::resource('invoice', 'Invoices');


//TASKS
Route::group(['prefix' => 'subtasks'], function () {
    Route::any("/", "Subtasks@index");
    Route::get("/{id}/edit", "Subtasks@editSubtasks")->where('id', '[0-9]+');
});
Route::resource('subtasks', 'Subtasks');

//LEADS & LEAD
Route::group(['prefix' => 'leads'], function () {
    Route::any("/search", "Leads@index");
    Route::any("/{lead}/details", "Leads@details")->where('lead', '[0-9]+');
    Route::post("/delete", "Leads@destroy")->middleware(['demoModeCheck']);
    Route::get("/change-category", "Leads@changeCategory");
    Route::post("/change-category", "Leads@changeCategoryUpdate");
    Route::get("/{lead}/change-status", "Leads@changeStatus")->where('lead', '[0-9]+');
    Route::post("/{lead}/change-status", "Leads@changeStatusUpdate")->where('lead', '[0-9]+');
    Route::post("/{lead}/update-description", "Leads@updateDescription")->where('lead', '[0-9]+');
    Route::post("/{lead}/attach-files", "Leads@attachFiles")->where('lead', '[0-9]+');
    Route::delete("/delete-attachment/{uniqueid}", "Leads@deleteAttachment");
    Route::get("/download-attachment/{uniqueid}", "Leads@downloadAttachment");
    Route::post("/{lead}/update-title", "Leads@updateTitle")->where('lead', '[0-9]+');
    Route::post("/{lead}/post-comment", "Leads@storeComment")->where('lead', '[0-9]+');
    Route::delete("/delete-comment/{commentid}", "Leads@deleteComment")->where('commentid', '[0-9]+');
    Route::post("/{lead}/add-checklist", "Leads@storeChecklist")->where('lead', '[0-9]+');
    Route::post("/update-checklist/{checklistid}", "Leads@updateChecklist")->where('checklistid', '[0-9]+');
    Route::delete("/delete-checklist/{checklistid}", "Leads@deleteChecklist")->where('checklistid', '[0-9]+');
    Route::post("/toggle-checklist-status/{checklistid}", "Leads@toggleChecklistStatus")->where('checklistid', '[0-9]+');
    Route::post("/{lead}/update-date-added", "Leads@updateDateAdded")->where('lead', '[0-9]+');
    Route::post("/{lead}/update-name", "Leads@updateName")->where('lead', '[0-9]+');
    Route::post("/{lead}/update-value", "Leads@updateValue")->where('lead', '[0-9]+');
    Route::post("/{lead}/update-status", "Leads@updateStatus")->where('lead', '[0-9]+');
    Route::post("/{lead}/update-category", "Leads@updateCategory")->where('lead', '[0-9]+');
    Route::post("/{lead}/update-contacted", "Leads@updateContacted")->where('lead', '[0-9]+');
    Route::post("/{lead}/update-phone", "Leads@updatePhone")->where('lead', '[0-9]+');
    Route::post("/{lead}/update-email", "Leads@updateEmail")->where('lead', '[0-9]+');
    Route::post("/{lead}/update-source", "Leads@updateSource")->where('lead', '[0-9]+');
    Route::post("/{lead}/update-organisation", "Leads@updateOrganisation")->where('lead', '[0-9]+');
    Route::post("/{lead}/update-assigned", "Leads@updateAssigned")->where('lead', '[0-9]+');
    Route::post("/update-position", "Leads@updatePosition");
    Route::post("/{lead}/convert-lead", "Leads@convertLead")->where('lead', '[0-9]+');
    Route::any("/v/{lead}/{slug}", "Leads@index")->where('lead', '[0-9]+');
});
Route::resource('leads', 'Leads');

//TICKETS
Route::group(['prefix' => 'tickets'], function () {
    Route::any("/search", "Tickets@index");
    Route::get("/{x}/editdetails", "Tickets@editDetails")->where('x', '[0-9]+');
    Route::get("/{ticket}/reply", "Tickets@reply")->where('x', '[0-9]+');
    Route::post("/{ticket}/postreply", "Tickets@storeReply")->where('x', '[0-9]+');
    Route::post("/delete", "Tickets@destroy")->middleware(['demoModeCheck']);
    Route::get("/change-category", "Tickets@changeCategory");
    Route::post("/change-category", "Tickets@changeCategoryUpdate");
    Route::get("/attachments/download/{uniqueid}", "Tickets@downloadAttachment");
});
Route::resource('tickets', 'Tickets');

//REPORTS
Route::group(['prefix' => 'reports'], function () {
    Route::any("/", "Reports@index");
    Route::any("/search", "Reports@index");
});


//TIMELINE
Route::group(['prefix' => 'timeline'], function () {
    Route::any("/client", "Timeline@clientTimeline");
    Route::any("/project", "Timeline@projectTimeline");
});

//TIMESHEETS
Route::group(['prefix' => 'timesheets'], function () {
    Route::any("/my", "Timesheets@index");
    Route::any("/", "Timesheets@index");
    Route::any("/search", "Timesheets@index");
    Route::post("/delete", "Timesheets@destroy")->middleware(['demoModeCheck']);
});
// Route::resource('timesheets', 'Timesheets');
Route::resource('timesheets', 'Timecard');

//TIMEcard
Route::group(['prefix' => 'timecard'], function () {

    Route::any("/my", "Timecard@index");
    Route::any("/", "Timecard@index");
    Route::any("/search", "Timecard@index");
    Route::post("/delete", "Timecard@delete");
    Route::get("/show/{id}", "Timecard@show");



});

// Route::post("/timesheets/create", "Invoices@store");
Route::post("/timesheets/post", "Timecard@delete");


Route::post('timecard/bulk', 'Timecard@BulkUpload')->name('timecard.bulk');
Route::resource('timecard', 'Timecard');
Route::post('timecard/delete_att', 'Timecard@delete_att')->name('timecard.delete_att');


//FILES
Route::group(['prefix' => 'files'], function () {
    Route::any("/search", "Files@index");
    Route::get("/getimage", "Files@showImage");
    Route::get("/download", "Files@download");
    Route::post("/delete", "Files@destroy")->middleware(['demoModeCheck']);
});
Route::resource('files', 'Files');

//NOTES
Route::group(['prefix' => 'notes'], function () {
    Route::any("/search", "Notes@index");
    Route::post("/delete", "Notes@destroy")->middleware(['demoModeCheck']);
});
Route::resource('notes', 'Notes');

//ProjectInventory
Route::group(['prefix' => 'projectinventory'], function () {
    Route::any("/search", "ProjectInventory@index");
    Route::post("/delete", "ProjectInventory@destroy")->middleware(['demoModeCheck']);
});
Route::resource('projectinventory', 'ProjectInventory');
Route::get('/get_product_details', 'Prq@Get_product_details');
Route::resource('prq', 'Prq');
Route::post("pi/delete", "Prq@destroy");


//COMMENTS
Route::group(['prefix' => 'comments'], function () {
    Route::any("/search", "Comments@index");
    Route::post("/delete", "Comments@destroy")->middleware(['demoModeCheck']);
});
Route::resource('comments', 'Comments');

//AUTOCOMPLETE AJAX FEED
Route::group(['prefix' => 'feed'], function () {
    Route::get("/", "Feed@index");
    Route::get("/company_names", "Feed@companyNames");
    Route::get("/contacts", "Feed@contactNames");
    Route::get("/email", "Feed@emailAddress");
    Route::get("/tags", "Feed@tags");
    Route::get("/leads", "Feed@leads");
    Route::get("/projects", "Feed@projects");
    Route::get("/projectassigned", "Feed@projectAssignedUsers");
    Route::get('/saleorders', "Feed@saleOrders");
    // Route::post('/products',  "Feed@products");
    Route::match(['GET', 'POST'], '/products', 'Feed@products');
    Route::get('/location', "Feed@location");
    Route::get('/user', "Feed@employees");





});

//PROJECTS & PROJECT
Route::group(['prefix' => 'feed'], function () {
    Route::any("/team", "Team@index"); //[TODO]  auth middleware
});

//MILESTONES
Route::group(['prefix' => 'milestones'], function () {
    Route::any("/search", "Milestones@index");
    Route::post("/update-positions", "Milestones@updatePositions");
});
Route::resource('milestones', 'Milestones');

//CATEGORIES
Route::group(['prefix' => 'categories'], function () {
    Route::any("/", "Categories@index");
});
Route::resource('categories', 'Categories');

//FILEUPLOAD
Route::post("/fileupload", "Fileupload@save");

//AVATAR FILEUPLOAD
Route::post("/avatarupload", "Fileupload@saveAvatar");

//CLIENT LOGO FILEUPLOAD
Route::post("/uploadlogo", "Fileupload@saveLogo");

//APP LOGO FILEUPLOAD
Route::post("/upload-app-logo", "Fileupload@saveAppLogo");

//TINYMCE IMAGE FILEUPLOAD
Route::post("/upload-tinymce-image", "Fileupload@saveTinyMCEImage");

//TAGS - GENERAL
Route::group(['prefix' => 'tags'], function () {
    Route::any("/search", "Tags@index");
});
Route::resource('tags', 'Tags');

//KNOWLEDGEBASE - CATEGORIES
Route::group(['prefix' => 'knowledgebase'], function () {
    //category
    Route::get("/", "KBCategories@index");
});
Route::resource('knowledgebase', 'KBCategories');

//KNOWLEDGEBASE - ARTICLES
Route::group(['prefix' => 'kb'], function () {
    //category
    Route::any("/search", "Knowledgebase@index");
    //pretty url domain.com/kb/12/some-category-title
    Route::any("/articles/{slug}", "Knowledgebase@index");
    Route::any("/article/{slug}", "Knowledgebase@show");
});
Route::resource('kb', 'Knowledgebase');

//SETTINGS - HOME
Route::group(['prefix' => 'settings'], function () {
    Route::get("/", "Settings\Home@index");
});

//SETTINGS - SYSTEM
Route::group(['prefix' => 'settings/system'], function () {
    Route::get("/clearcache", "Settings\System@clearLaravelCache");
});

//SETTINGS - GENERAL
Route::group(['prefix' => 'settings/general'], function () {
    Route::get("/", "Settings\General@index");
    Route::put("/", "Settings\General@update")->middleware(['demoModeCheck']);
});

//SETTINGS - COMPANY
Route::group(['prefix' => 'settings/company'], function () {
    Route::get("/", "Settings\Company@index");
    Route::put("/", "Settings\Company@update")->middleware(['demoModeCheck']);
});

//SETTINGS - THEME
Route::group(['prefix' => 'settings/theme'], function () {
    Route::get("/", "Settings\Theme@index");
    Route::put("/", "Settings\Theme@update")->middleware(['demoModeCheck']);
});

//SETTINGS - CLIENT
Route::group(['prefix' => 'settings/clients'], function () {
    Route::get("/", "Settings\Clients@index");
    Route::put("/", "Settings\Clients@update")->middleware(['demoModeCheck']);
});

//SETTINGS - TAGS
Route::group(['prefix' => 'settings/tags'], function () {
    Route::get("/", "Settings\Tags@index");
    Route::put("/", "Settings\Tags@update")->middleware(['demoModeCheck']);
});

//SETTINGS - PROJECT
Route::group(['prefix' => 'settings/projects'], function () {
    Route::get("/general", "Settings\Projects@general");
    Route::put("/general", "Settings\Projects@updateGeneral")->middleware(['demoModeCheck']);
    Route::get("/client", "Settings\Projects@clientPermissions");
    Route::put("/client", "Settings\Projects@updateClientPermissions")->middleware(['demoModeCheck']);
    Route::get("/staff", "Settings\Projects@staffPermissions");
    Route::put("/staff", "Settings\Projects@updateStaffPermissions")->middleware(['demoModeCheck']);
});

//SETTINGS - INVOICES
Route::group(['prefix' => 'settings/invoices'], function () {
    Route::get("/", "Settings\Invoices@index");
    Route::put("/", "Settings\Invoices@update")->middleware(['demoModeCheck']);
});

//SETTINGS - UNITS
// Route::group(['prefix' => 'settings/units'], function () {
//     Route::get("/", "Settings\Units@index");
//     Route::put("/", "Settings\Units@update")->middleware(['demoModeCheck']);
// });
// Route::resource('settings/units', 'Settings\Units');

//SETTINGS - TAX RATES
Route::group(['prefix' => 'settings/taxrates'], function () {
    Route::get("/", "Settings\Taxrates@index");
    Route::put("/", "Settings\Taxrates@update")->middleware(['demoModeCheck']);
});
Route::resource('settings/taxrates', 'Settings\Taxrates');

//SETTINGS - ESTIMATES
Route::group(['prefix' => 'settings/estimates'], function () {
    Route::get("/", "Settings\Estimates@index");
    Route::put("/", "Settings\Estimates@update")->middleware(['demoModeCheck']);
});

//SETTINGS - EXPENSES
Route::group(['prefix' => 'settings/expenses'], function () {
    Route::get("/", "Settings\Expenses@index");
    Route::put("/", "Settings\Expenses@update")->middleware(['demoModeCheck']);
});

//SETTINGS - STRIPE
Route::group(['prefix' => 'settings/stripe'], function () {
    Route::get("/", "Settings\Stripe@index")->middleware(['demoModeCheck']);
    Route::put("/", "Settings\Stripe@update")->middleware(['demoModeCheck']);
});

//SETTINGS - PAYPAL
Route::group(['prefix' => 'settings/paypal'], function () {
    Route::get("/", "Settings\Paypal@index")->middleware(['demoModeCheck']);
    Route::put("/", "Settings\Paypal@update")->middleware(['demoModeCheck']);
});

//SETTINGS - BANK
Route::group(['prefix' => 'settings/bank'], function () {
    Route::get("/", "Settings\Bank@index");
    Route::put("/", "Settings\Bank@update")->middleware(['demoModeCheck']);
});

//SETTINGS - LEADS
Route::group(['prefix' => 'settings/leads'], function () {
    Route::get("/general", "Settings\Leads@general");
    Route::put("/general", "Settings\Leads@updateGeneral");
    Route::get("/statuses", "Settings\Leads@statuses");
    Route::put("/statuses", "Settings\Leads@updateStatuses")->middleware(['demoModeCheck']);
    Route::get("/statuses/{id}/edit", "Settings\Leads@editStatus")->where('lead', '[0-9]+');
    Route::put("/statuses/{id}", "Settings\Leads@updateStatus")->where('lead', '[0-9]+')->middleware(['demoModeCheck']);
    Route::get("/statuses/create", "Settings\Leads@createStatus");
    Route::post("/statuses/create", "Settings\Leads@storeStatus");
    Route::get("/move/{id}", "Settings\Leads@move")->where('id', '[0-9]+');
    Route::put("/move/{id}", "Settings\Leads@updateMove")->where('id', '[0-9]+');
    Route::delete("/statuses/{id}", "Settings\Leads@destroyStatus")->where('id', '[0-9]+')->middleware(['demoModeCheck']);
    Route::post("/update-stage-positions", "Settings\Leads@updateStagePositions");
});

//SETTINGS - MILESTONES
Route::group(['prefix' => 'settings/milestones'], function () {
    Route::get("/settings", "Settings\Milestones@index");
    Route::put("/settings", "Settings\Milestones@update")->middleware(['demoModeCheck']);
    Route::get("/default", "Settings\Milestones@categories");
    Route::get("/create", "Settings\Milestones@create");
    Route::post("/create", "Settings\Milestones@storeCategory")->middleware(['demoModeCheck']);
    Route::get("/{id}/edit", "Settings\Milestones@editCategory")->where('id', '[0-9]+');
    Route::put("/{id}", "Settings\Milestones@updateCategory")->where('id', '[0-9]+')->middleware(['demoModeCheck']);
    Route::post("/update-positions", "Settings\Milestones@updateCategoryPositions");
    Route::delete("/{id}", "Settings\Milestones@destroy")->where('id', '[0-9]+')->middleware(['demoModeCheck']);
});

//SETTINGS - knowledgebase
Route::group(['prefix' => 'settings/knowledgebase'], function () {
    Route::get("/settings", "Settings\Knowledgebase@index");
    Route::put("/settings", "Settings\Knowledgebase@update")->middleware(['demoModeCheck']);
    Route::get("/default", "Settings\Knowledgebase@categories");
    Route::get("/create", "Settings\Knowledgebase@create");
    Route::post("/create", "Settings\Knowledgebase@storeCategory")->middleware(['demoModeCheck']);
    Route::get("/{id}/edit", "Settings\Knowledgebase@editCategory")->where('id', '[0-9]+');
    Route::put("/{id}", "Settings\Knowledgebase@updateCategory")->where('id', '[0-9]+')->middleware(['demoModeCheck']);
    Route::post("/update-positions", "Settings\Knowledgebase@updateCategoryPositions");
    Route::delete("/{id}", "Settings\Knowledgebase@destroy")->where('id', '[0-9]+')->middleware(['demoModeCheck']);
});

//SETTINGS - LEAD SOURCES
Route::group(['prefix' => 'settings/sources'], function () {
    Route::get("/", "Settings\Sources@index");
    Route::put("/", "Settings\Sources@update")->middleware(['demoModeCheck']);
});
Route::resource('settings/sources', 'Settings\Sources');

//SETTINGS - TASKS
Route::group(['prefix' => 'settings/tasks'], function () {
    Route::get("/", "Settings\Tasks@index");
    Route::put("/", "Settings\Tasks@update")->middleware(['demoModeCheck']);
});

//SETTINGS - EMAIL
Route::group(['prefix' => 'settings/email'], function () {
    Route::get("/general", "Settings\Email@general");
    Route::put("/general", "Settings\Email@updateGeneral")->middleware(['demoModeCheck']);
    Route::get("/smtp", "Settings\Email@smtp")->middleware(['demoModeCheck']);
    Route::put("/smtp", "Settings\Email@updateSMTP")->middleware(['demoModeCheck']);
    Route::get("/templates", "Settings\Emailtemplates@index");
    Route::get("/templates/{id}", "Settings\Emailtemplates@show")->where('id', '[0-9]+');
    Route::post("/templates/{id}", "Settings\Emailtemplates@update")->where('id', '[0-9]+')->middleware(['demoModeCheck']);
});

//SETTINGS - UPDATES
// Route::group(['prefix' => 'settings/updates'], function () {
//     Route::get("/", "Settings\Updates@index");
//     Route::post("/check", "Settings\Updates@checkUpdates");
// });

//SETTINGS - ROLES
Route::group(['prefix' => 'settings/roles'], function () {
    Route::get("/", "Settings\Roles@index");
    Route::put("/", "Settings\Roles@update")->middleware(['demoModeCheck']);
});
Route::resource('settings/roles', 'Settings\Roles');
Route::post("/settings/roles", "Settings\Roles@Store")->middleware(['demoModeCheck']);



//SETTINGS - CLIENTS
Route::group(['prefix' => 'settings/clients'], function () {
    Route::get("/", "Settings\Clients@index");
    Route::put("/", "Settings\Clients@update")->middleware(['demoModeCheck']);
});

//SETTINGS - TICKETS
Route::group(['prefix' => 'settings/tickets'], function () {
    Route::get("/", "Settings\Tickets@index");
    Route::put("/", "Settings\Tickets@update")->middleware(['demoModeCheck']);
});

//SETTINGS - LOGO
Route::group(['prefix' => 'settings/logos'], function () {
    Route::get("/", "Settings\Logos@index");
    Route::get("/uploadlogo", "Settings\Logos@logo");
    Route::put("/uploadlogo", "Settings\Logos@updateLogo")->middleware(['demoModeCheck']);
});

//SETTINGS - DYNAMIC URLS's
Route::group(['prefix' => 'app/settings'], function () {
    Route::get("/{any}", "Settings\Dynamic@showDynamic")->where(['any' => '.*']);
});
Route::get("app/categories", "Settings\Dynamic@showDynamic");
Route::get("app/tags", "Settings\Dynamic@showDynamic");

//SETTINGS - CRONJOBS
Route::get("/settings/cronjobs", "Settings\Cronjobs@index");


//SETTINGS - TASKS
Route::group(['prefix' => 'settings/subscriptions'], function () {
    Route::get("/plans", "Settings\Subscriptions@plans");
    Route::get("/plans/create", "Settings\Subscriptions@createPlan");
    Route::post("/plans", "Settings\Subscriptions@storePlan")->middleware(['demoModeCheck']);
    Route::put("/plans", "Settings\Subscriptions@updatePlan")->middleware(['demoModeCheck']);
});


//EVENTS - TIMELINE
Route::group(['prefix' => 'events'], function () {
    Route::get("/topnav", "Events@topNavEvents");
    Route::get("/{id}/mark-read-my-event", "Events@markMyEventRead")->where('id', '[0-9]+');
    Route::get("/mark-allread-my-events", "Events@markAllMyEventRead");
});

//WEBHOOKS & IPN API
Route::group(['prefix' => 'api'], function () {
    Route::any("/stripe/webhooks", "API\Stripe\Webhooks@index");
    Route::any("/paypal/ipn", "API\Paypal\Ipn@index");
});

//POLLING
Route::group(['prefix' => 'polling'], function () {
    Route::get("/general", "Polling@generalPoll");
    Route::post("/timers", "Polling@timersPoll");

    // new code
    Route::get("/timer", "Polling@activeTimerPoll");
});

//SETUP GROUP (with group route name 'setup'
Route::group(['prefix' => 'setup', 'as' => 'setup'], function () {
    //requirements
    Route::get("/requirements", "Setup\Setup@checkRequirements");
    //server phpinfo()
    Route::get("/serverinfo", "Setup\Setup@serverInfo");
    //database
    Route::get("/database", "Setup\Setup@showDatabase");
    Route::post("/database", "Setup\Setup@updateDatabase");
    //settings
    Route::get("/settings", "Setup\Setup@showSettings");
    Route::post("/settings", "Setup\Setup@updateSettings");
    //admin user
    Route::get("/adminuser", "Setup\Setup@showUser");
    Route::post("/adminuser", "Setup\Setup@updateUser");
    //load first page -put this as last item
    Route::any("/", "Setup\Setup@index");
});

//Clear configurations:
Route::get('/config-clear', function () {
    $status = Artisan::call('config:clear');
    return '<h1>Configurations cleared</h1>';
});

//Clear cache:
Route::get('/cache-clear', function () {
    $status = Artisan::call('cache:clear');
    return '<h1>Cache cleared</h1>';
});

//Clear configuration cache:
Route::get('/config-cache', function () {
    $status = Artisan::call('config:Cache');
    return '<h1>Configurations cache cleared</h1>';
});

//GMap
Route::group(['prefix' => 'map'], function () {
    Route::get("/", "MapController@index");
    Route::get("/getlivegpslocation", "MapController@liveGps");
});

Route::get('/grid-menu', function () {
    if (auth()->check() && isset($_COOKIE['hrms_session'])) {
        redirect('/menu/hrms');
        // return view('nav.menu');
    }
    Auth::logout();
    return redirect('/login');
});

Route::get('/menu/{name}', function ($name) {
    return view('nav.nested-menu', compact('name'));
});

Route::get('/sidebar', function () {
    return view('nav.sidebar');
});

Route::view('/manufacturing', 'modules.manufacturing');
Route::view('/manufacturing/mrp', 'modules.manufacturing.mrp');
// routes/web.php
Route::get('/mrp', [MRPController::class, 'index'])->name('mrp.index');
Route::post('/mrp/store', [MRPController::class, 'store'])->name('mrp.create');

Route::prefix('mrp')->name('mrp.')->group(function () {
    Route::get('/', [MRPController::class, 'index'])->name('index');
    Route::post('/process-options', [MRPController::class, 'processOptions'])->name('processOptions');
    Route::get('/create', [MRPController::class, 'create'])->name('create');
    Route::get('/create-from-sales-order', [MRPController::class, 'createFromSalesOrder'])->name('createFromSalesOrder');
});

Route::prefix('manufacturing')->group(function () {
    Route::get('operation', [OperationController::class, 'index'])->name('operation.index');
});
// Route::get('/bom', function () {
//     return view('manufacturing.bom.index');
// })->name('bom.index');
// in routes/web.php
Route::get('/manufacturing/production-planning', function () {
    return view('manufacturing.productionplanning.index');
})->name('productionplanning.index');
Route::get('/manufacturing/workcenters', function () {
    return view('manufacturing.workcenter.index');
})->name('workcenters.index');

Route::get('manufacturing/workstation', function () {
    return view('manufacturing.workstation.index');
})->name('workstation.index');

Route::get('manufacturing/shopfloor', function () {
    return view('manufacturing.workstation.shopFloor');
})->name('workstation.shopfloor');

Route::get('manufacturing/stationcontroller', function () {
    return view('manufacturing.workstation.workStationView');
})->name('workstation.stationcontroller');

Route::get('manufacturing/qualitycontrol', function () {
    return view('manufacturing.qualitycontrol.index');
})->name('qualitycontrol.index');

Route::get('manufacturing/subcontracting', function () {
    return view('manufacturing.subcontracting.index');
})->name('subcontracting.index');

Route::prefix('manufacturing/scrab')->name('manufacturing.scrab.')->group(function () {
    Route::get('/', function () {
        return view('manufacturing.scrab.index');
    })->name('index');
    Route::get('create', function () {
        return view('manufacturing.scrab.create');
    })->name('create');
    Route::get('edit/{id}', function () {
        $scrab = (object) [
            'id' => 1,
            'scrab_id' => 'SID4A9B2C1D8',
            'product' => 'Steel Plate Offcut',
            'material' => 'Mild Steel',
            'quantity' => 15,
            'uom' => 'kg',
            'location' => 'Warehouse Section C',
            'date' => '2025-09-15',
            'status' => 'Available for Sale',
            'reason' => 'Excess material from production run #PR-2025-08-112.',
        ];
        return view('manufacturing.scrab.create', compact('scrab'));
    })->name('edit');
    Route::get('store', function () {
        return view('manufacturing.scrab.index');
    })->name('store');
    Route::get('update/{id}', function () {
        return view('manufacturing.scrab.index');
    })->name('update');
});

Route::get('/material-tracking', function () {
    return view('materialtracking.index');
})->name('materialtracking.index');

Route::get('/cost-tracking', function () {
    return view('costtracking.index');
})->name('costtracking.index');

Route::get('/maintenance-repairing', function () {
    return view('maintenance.index');
})->name('maintenance.index');

Route::get('/landacquisition', function () {
    return view('modules.landacquisition');
});

Route::get('/propertymanagement', function () {
    return view('modules.propertymanagement');
});

Route::name('property.')->prefix('property')->group(function () {
    Route::resource('manage', PropertyManageController::class);
    Route::resource('rent', PropertyRentController::class);
    Route::resource('dashboard', PropertyDashboardController::class);
    Route::resource('maintenance', PropertyMaintenanceController::class);
    Route::resource('complain', PropertyComplainController::class);
});

Route::prefix('land')->name('land.')->namespace('Land')->group(function () {
    Route::resource('plot', 'PlotController');
    Route::resource('lead', 'LeadController');
});

// Land Acquisition → Land & Data Management
Route::prefix('land-acquisition')->group(function () {
    Route::get('/land-data', [App\Http\Controllers\LandDataController::class, 'index'])
        ->name('landdata.index');

    Route::get('/land-data/create', [App\Http\Controllers\LandDataController::class, 'create'])
        ->name('landdata.create');

    Route::post('/land-data', [App\Http\Controllers\LandDataController::class, 'store'])
        ->name('landdata.store');

    Route::get('/land-data/show/{id}', [App\Http\Controllers\LandDataController::class, 'show'])
        ->name('landdata.edit');

    Route::get('/land-data/edit/{id}', [App\Http\Controllers\LandDataController::class, 'edit'])
        ->name('landdata.show');
});

// Land Acquisition → Land Identification
Route::prefix('land-acquisition')->group(function () {

    Route::get('/land-identification', [App\Http\Controllers\LandIdentificationController::class, 'index'])
        ->name('landidentification.index');

    Route::get('/land-identification/create', [App\Http\Controllers\LandIdentificationController::class, 'create'])
        ->name('landidentification.create');

    Route::post('/land-identification', [App\Http\Controllers\LandIdentificationController::class, 'store'])
        ->name('landidentification.store');
});

// Land Acquisition → Negotiation Stage Tracking
Route::prefix('land-acquisition')->group(function () {
    Route::get('/negotiation', [App\Http\Controllers\NegotiationController::class, 'index'])
        ->name('negotiation.index');

    Route::post('/negotiation', [App\Http\Controllers\NegotiationController::class, 'store'])
        ->name('negotiation.store');
});

Route::prefix('land-acquisition')->group(function () {
    Route::get('/acquisition-approval', [App\Http\Controllers\AcquisitionApprovalController::class, 'index'])->name('acquisitionapproval.index');
    Route::get('/payment-registration', [App\Http\Controllers\AcquisitionApprovalController::class, 'payment'])->name('paymentregistration.payment');
    Route::get('/resource-tracking', [App\Http\Controllers\AcquisitionApprovalController::class, 'resource_tracking'])->name('resourcetracking.resource_tracking');
    Route::get('/legal-checklist', [App\Http\Controllers\AcquisitionApprovalController::class, 'checklist'])->name('legalchecklist.checklist');
});



Route::prefix('mo')->name('mo.')->group(function () {
    Route::get('/', [ManufacturingOrderController::class, 'index'])->name('index');
    Route::get('/create', [ManufacturingOrderController::class, 'create'])->name('create');
    Route::post('/store', [ManufacturingOrderController::class, 'store'])->name('store');
    Route::get('/{id}/edit', [ManufacturingOrderController::class, 'edit'])->name('edit');
    Route::post('/{id}/update', [ManufacturingOrderController::class, 'update'])->name('update');
    Route::post('/{id}/confirm', [ManufacturingOrderController::class, 'confirm'])->name('confirm');
    Route::post('/{id}/start', [ManufacturingOrderController::class, 'start'])->name('start');
    Route::post('/{id}/complete', [ManufacturingOrderController::class, 'complete'])->name('complete');
    Route::post('/{id}/cancel', [ManufacturingOrderController::class, 'cancel'])->name('cancel');
    Route::post('/{id}/reopen', [ManufacturingOrderController::class, 'reopen'])->name('reopen');
    Route::get('/{id}/produce', [ManufacturingOrderController::class, 'produce'])->name('produce');
    Route::get('/list', [ManufacturingOrderController::class, 'getOrders'])->name('list');
    Route::delete('/{id}/delete', [ManufacturingOrderController::class, 'destroy'])->name('delete');
    Route::post('/{id}/change-status', [ManufacturingOrderController::class, 'changeStatus']);
});




Route::prefix('bom')->name('bom.')->group(function () {

    Route::get('/', [BillOfMaterialController::class, 'index'])->name('index');
    Route::get('/list', [BillOfMaterialController::class, 'getBoms'])->name('list');
    Route::get('/get-uom/{id}', [BillOfMaterialController::class, 'getUom']);

    Route::get('/create', [BillOfMaterialController::class, 'create'])->name('create');
    Route::post('/store', [BillOfMaterialController::class, 'store'])->name('store');

    Route::get('/{id}/edit', [BillOfMaterialController::class, 'edit'])->name('edit');
    Route::PUT('/{id}/update', [BillOfMaterialController::class, 'update'])->name('update');

    Route::delete('/{id}/delete', [BillOfMaterialController::class, 'destroy'])->name('delete');
});

Route::prefix('finance')->name('finance.')->group(function () {
    Route::get('dashboard', [DashboardController::class, 'index'])->name('dashboard');
    Route::resource('bank', BankManagementController::class);
    Route::prefix('bank')->name('bank.')->group(function () {
        Route::patch('/{bank_account}/toggle', [BankManagementController::class, 'toggleStatus'])->name('toggle');
    });
    Route::resource('transaction', TransactionController::class);
    Route::resource('cash-register', CashRegisterController::class);
    Route::get('petty-cash/opening-balance', [PettyCashController::class, 'currentMonthOpeningBalance'])->name('petty-cash.opening-balance');
    Route::resource('petty-cash', PettyCashController::class);
    Route::get('petty-cash-export', [PettyCashController::class, 'exportExcel'])->name('petty-cash.export');
    Route::post('petty-cash-import', [PettyCashController::class, 'importExcel'])
        ->name('petty-cash.import');
    Route::post('petty-cash/{id}/approve', [PettyCashController::class, 'approve'])->name('petty-cash.approve');
    Route::post('petty-cash/{id}/reject', [PettyCashController::class, 'reject'])->name('petty-cash.reject');

});

// Route::get('/time_sheet/delete/{id}', [Timecard::class, 'delete'])->name('time_sheet.delete');
