<?php
use App\Http\Controllers\ConveyanceController;
use App\Http\Controllers\TourBillController;

Route::get('/', function () {
    if (Auth::check()) {
        return redirect('/home');
    // The user is logged in...
    }

    return view('auth.login');
});
Auth::routes();
Auth::routes(['verify'=>true]);

Route::get('/clear-cache', function () {

$exitCode = Artisan::call('config:clear');
    $exitCode = Artisan::call('cache:clear');
    // $exitCode = Artisan::call('config:cache');
    $exitCode = Artisan::call('storage:link');
    return 'DONE'; //Return anything
});


Route::group(['middleware' => ['auth']], function () {
    Route::get('/home', 'HomeController@index')->name('home');
    Route::get('/dashboard/getFunnelData', 'HomeController@getFunnelData')->name('funnel');
    Route::get('/dashboard/getTeamReport', 'HomeController@getTeamReport')->name('teamReport');
    Route::get('/dashboard/getCallReport', 'HomeController@getCallReport')->name('getCallReport');
    Route::get('/dashboard/getOpptReport', 'HomeController@getOpptReport')->name('getOpptReport');
    Route::get('/dashboard/getMeetings', 'HomeController@getMeetings');
    Route::get('/dashboard/getTasks', 'HomeController@getTasks');
    Route::patch('/uploadProfile', 'EmployeeController@uploadProfile')->name('uploadProfile');
    Route::get('/editpassword', 'UserController@updatepassword')->name('editpassword.updatepassword');

    Route::resource('users', 'UserController');
    Route::resource('roles', 'RoleController');
    Route::resource('posts', 'PostController');
    Route::resource('permissions', 'PermissionController');

    Route::resource('employees', 'EmployeeController');
    Route::get('myprofile','HomeController@myprofile');
    Route::resource('cities', 'CityController');
    Route::resource('departments', 'Masters\DepartmentController');
    Route::resource('designations', 'Masters\DesignationController');
    Route::resource('educations', 'Masters\EducationController');
    Route::resource('sourceofhires', 'Masters\SourceOfHireController');
    Route::resource('lineofbusiness', 'Masters\LineofbusinessController');
    Route::resource('organizations', 'Masters\OrganizationController');
    Route::resource('empstatus', 'Masters\EmployeeStatusController');
    Route::resource('state', 'Masters\StateController');
    Route::resource('city', 'Masters\CityController');
    // Route::resource('holidaytype', 'Masters\HolidayTypeController');
    Route::resource('location', 'Masters\LocationController');

    //Routes for Holiday Module
    Route::resource('holidays', 'HolidayController');

    //Routes for Products
    Route::get('/product-list', 'Product\ProductController@product');
    Route::get('/add-product', 'Product\ProductController@addproduct');
    Route::get('/product-inventory', 'Product\ProductController@inventory');

    //Routes for category

    Route::resource('category', 'Product\CategoryController');
    Route::resource('subcategory', 'Product\SubcategoryController');

    Route::get('/getStates', 'Masters\MasterController@getStates');
    Route::get('/getCity', 'Masters\MasterController@getCity');
    Route::get('/getLocation', 'Masters\MasterController@getLocation');
    Route::get('/getManagers', 'Masters\MasterController@getManagers');
    Route::get('/getSelectedManagers', 'Masters\MasterController@getSelectedManagers');
    Route::get('/getCustomers', 'Masters\MasterController@getCustomers');
    Route::get('/invite-user/{slug}', 'UserController@inviteUser');
    Route::get('/change-status/{slug}', 'UserController@changeStatus');

    Route::resource('mycalls', 'MycallsController');
    Route::get('exportMycalls', 'MycallsController@export')->name('mycalls.export');
    Route::get('/mycalls-filter','MycallsController@filterCalls');

    Route::resource('callstatus', 'Masters\CallStatusController');
    Route::resource('callrelatedto', 'Masters\CallRelatedToController');
    Route::get('customers/edit/{id}','MycallsController@editcustomer')->name('customerList.edit');
    Route::put('customers/update/{id}','MycallsController@updatecustomer')->name('customerList.updatecustomer');
    Route::get('/customer-filter','MycallsController@filterCustomer');


    Route::get('customers/addcust', 'MycallsController@addcust')->name('customerList.addcust');
    Route::post('customers/store', 'MycallsController@storecust')->name('customerList.store');

    Route::get('customers', 'MycallsController@customers')->name('mycalls.customers');
    Route::get('viewCustomer/{id}', 'MycallsController@viewCustomer')->name('mycalls.viewcust');
    Route::get('createFollowup/{id}', 'MycallsController@createFollowup')->name('mycalls.followUp');
    Route::post('postFollowup/{id}', 'MycallsController@postFollowup')->name('mycalls.postfollowUp');
    Route::get('followuplist', 'MycallsController@followuplist')->name('mycalls.followuplist');


    //document
    Route::resource('documents', 'DocumentController')->except(['show']);
    Route::get('documents/download/{type}/{id}', 'DocumentController@download')->name('documents.download');
    Route::delete('documents/{id}', 'DocumentController@destroy')->name('documents.destroy');
    Route::put('documents/{id}', 'DocumentController@update')->name('documents.update');
    Route::post('documents/bulk-action', 'DocumentController@bulkAction')->name('documents.bulk-action');
    Route::get('documents/download/{type}/{id}', 'DocumentController@download')->name('documents.download');
Route::get('documents/view/{type}/{id}', 'DocumentController@view')->name('documents.view');
    // Schneider, Vertiv & Delta UPS documentation pages
    Route::get('documents/schneider', 'DocumentController@schneider')->name('documents.schneider');
    Route::get('documents/vertiv', 'DocumentController@vertiv')->name('documents.vertiv');
    Route::get('documents/delta', 'DocumentController@delta')->name('documents.delta');


    //quotation
    Route::resource('quotations', 'QuotationController');
    Route::get('/quotations/delete/{id}', 'QuotationController@destroy');
    Route::get('/revisedQuotation/delete/{id}', 'QuotationController@destroyRevised');
    Route::get('getQuotationDetails', 'QuotationController@getQuotationDetails');
    Route::get('create-revised-quotation/{id}', 'QuotationController@createRevised')->name('quotations.revision');
    Route::get('show-revised-quotation/{id}', 'QuotationController@showRevised')->name('revision.show');
    Route::get('getQuotations', 'QuotationController@getQuotations');
    Route::get('getRevisedQuotations', 'QuotationController@getRevisedQuotations');
    Route::get('quotation-status-change', 'QuotationController@changeStatus');

    Route::get('/sendQuotation', 'QuotationController@send')->name('quotations.send');
    Route::get('/deleteQtnItem/{id}', 'QuotationController@deleteQtnItem');
    Route::get('/deleteREvisedQtnItem/{id}', 'QuotationController@deleteRevisedQtnItem');
	Route::get('/quotation/download/{id}', 'QuotationController@download')->name('quotations.download');
    Route::get('/quotation/editRevised/{id}', 'QuotationController@editRevised')->name('edit.revised');
    Route::get('/quotation/downloadRevised/{id}', 'QuotationController@downloadRevised')->name('download.revised');
    Route::resource('quotationtc', 'QuotationTcController');
    Route::get('/updateTc', 'QuotationController@updateTc');

    Route::get('/quotation_status/{id}/{status}', 'QuotationController@quotationStatus');
    Route::resource('quotationtemplate', 'QuotationTemplateController');
    Route::get('/quotation-filter', 'QuotationController@quotationFilter');

    Route::resource('/contracts', 'AmcContractController');
    Route::get('/contract/download/{id}', 'AmcContractController@download')->name('contracts.download');
    Route::get('/contract/delete/{id}', 'AmcContractController@destroy')->name('contracts.delete');
    Route::get('/deleteContractItem/{id}', 'AmcContractController@deleteContractItem');
    Route::get('/contract-status-change/{id}', 'AmcContractController@changeStatus')->name('contracts.status');


// //Quotataion buyback items
// Route::resource('quotations.buyback-items', QuotationBuybackItemController::class)
//     ->only(['store', 'update', 'destroy'])
//     ->middleware('auth');



    //email config
    Route::get('/getuser', 'Masters\MasterController@getUser');
    Route::resource('user-email-config', 'UserEmailConfigController');

Route::post('/email/send', 'EmailController@send')->name('email.send');

    Route::get('/email', 'EmailController@index')->name('email');


    Route::get('/emailread/{id}', 'EmailController@show')->name('email.read');
    Route::get('/email/compose', 'EmailController@compose')->name('email.compose');
    Route::get('emailconfiguration', 'EmailController@emailconfiguration')->name('email.emailconfiguration');
    Route::get('/getEmailid', 'Masters\MasterController@getEmailid');
    Route::get('/email-filter','EmailController@filterEmails');

    Route::get('sendnotification', 'HomeController@sendNotification');
    Route::get('/notificationRead','HomeController@markNotification');
    Route::get('/configurations', 'HomeController@config');

    //Route by sonali for Employee Module

    Route::get('/delete-work-history/{id}','EmployeeController@deletework');
    Route::get('/delete-education/{id}','EmployeeController@deleteeducation');
    Route::get('/delete-dependants/{id}','EmployeeController@deletedependants');
    Route::get('/delete-emergency/{id}','EmployeeController@deleteemergency');

	//product's price list
    Route::resource('priceLists', 'PriceListController');
    Route::get('/priceList-filter', 'PriceListController@priceListFilter');
    Route::get('/showPriceList/{id}', 'PriceListController@showPriceList');

    //For Company Brand

    Route::resource('companybrand','CompanyBrandController');
    Route::get('/editbrandname','CompanyBrandController@edit')->name('/editbrandname');

    //For Product category

    Route::resource('productcategory','ProductCategoryController');
    Route::get('/editproductcategory','ProductCategoryController@edit')->name('/editproductcategory');

    //For Product Type

    Route::resource('producttype','ProductTypeController');
    Route::get('/editproducttype','ProductTypeController@edit')->name('/editproducttype');

    //For Product Type

    Route::resource('voltage','VoltageCategoryController');
    Route::get('/editvoltage','VoltageCategoryController@edit')->name('/editvoltage');

    //For COPF

    Route::resource('COPF','COPFController');
    Route::get('/copf-filter', 'COPFController@copfFilter');
    Route::get('/deleteCopfItem/{id}', 'COPFController@deleteCopfItem');
    Route::get('/COPF/download/{id}', 'COPFController@download')->name('COPF.download');
	Route::get('/COPF/delete/{id}', 'COPFController@destroy')->name('COPF.delete');
    Route::get('/getPo/{filename}', 'COPFController@getFile')->name('getPoFile');
    Route::get('/copf/export', 'COPFController@exportCopf')->name('exportCopf');
    Route::get('/copf/status/{id}', 'COPFController@changeStatus')->name('COPF.status');
    Route::post('/add-account', 'COPFController@addAccount');
    Route::post('/add-oppt', 'COPFController@addOppt');
    Route::post('/add-contact', 'COPFController@addContact');
    Route::get('/copf/accountant/{id}','COPFController@accountant');
    Route::post('/copf/accountant-store/{id}','COPFController@accountantStore');
    Route::get('/delete-copf-account-item/{id}','COPFController@deleteCopfAccountItem');

    //For Accounts
    Route::resource('account', 'AccountController');
    Route::get('/account/delete/{id}','AccountController@destroy');
    Route::get('/getAccounts', 'Masters\MasterController@getAccounts');

    //For Contacts
    Route::resource('contact', 'ContactController');
    Route::get('/contact/delete/{id}','ContactController@destroy');
    Route::get('/getContacts', 'Masters\MasterController@getContacts');

    //For Leads
    Route::resource('lead', 'LeadController');
    Route::get('lead-status-change','LeadController@changeStatus');
    Route::get('/lead/delete/{id}','LeadController@destroy');
    Route::get('lead-convert','LeadController@leadConvert');

    //For Opportunies
    Route::resource('opportunities', 'OpportunitiesController');
    Route::get('oppt-status-change','OpportunitiesController@changeStatus');
    Route::get('/oppt/delete/{id}','OpportunitiesController@destroy');
    Route::get('/getOppts', 'Masters\MasterController@getOppts');

    //calls
    Route::resource('calls', 'CallController');
    Route::get('submit-call','CallController@submitCall');
    Route::get('call/delete/{id}','CallController@destroy');
    Route::get('/followup-status/{id}', 'CallController@followupStatus');
    Route::get('/followup-list', 'CallController@followupList');
    Route::post('calls/exportByDate', 'CallController@exportByDate')->name('calls.exportByDate');
    Route::post('calls/importDcr', 'CallController@importDcr')->name('calls.importDcr');

    //task
    Route::resource('tasks', 'TaskController');
    Route::get('task/delete/{id}','TaskController@destroy');
    Route::get('submit-task','TaskController@submitTask');
    Route::get('/task-status/{id}', 'TaskController@changeTaskStatus');

    //meetings
    Route::resource('meetings', 'MeetingController');
    Route::get('meeting/delete/{id}','MeetingController@destroy');
    Route::get('submit-meeting','MeetingController@submitMeeting');

    //routes todo
    Route::resource('todo', 'TodoController');
    Route::get('todo/delete/{id}', 'TodoController@destroy')->name('todo.delete');
    Route::get('todo/status/{id}', 'TodoController@status')->name('todo.status');

     //conveyance
     Route::resource('conveyance', 'ConveyanceController');
     Route::get('conveyance', 'ConveyanceController@index')->name('conveyance.index');
     Route::get('conveyance/create', 'ConveyanceController@create')->name('conveyance.create');
     Route::post('conveyance/store', 'ConveyanceController@store')->name('conveyance.store');
     Route::get('conveyance/show/{id}', 'ConveyanceController@show')->name('conveyance.show');
     Route::get('conveyance/edit/{id}', 'ConveyanceController@edit')->name('conveyance.edit');
     Route::put('conveyance/update/{id}', 'ConveyanceController@update')->name('conveyance.update');
     Route::get('conveyance/edit/km/{id}', 'ConveyanceController@editkm')->name('conveyance.edit.km');
     Route::post('conveyance/update/km/{id}', 'ConveyanceController@updatekm')->name('conveyance.update.km');
     Route::get('conveyance/delete/{id}', 'ConveyanceController@destroy')->name('conveyance.delete');
     Route::get('conveyance/status/{id}', 'ConveyanceController@status')->name('conveyance.status');
     Route::get('conveyance/filter/employee', 'ConveyanceController@filter')->name('conveyance.filter');
     Route::get('conveyance/filter/by/employee', 'ConveyanceController@filterByEmp')->name('conveyance.filteremp');
     Route::post('conveyance/verify-km-multiple', 'ConveyanceController@verifyKmMultiple')->name('conveyance.verify.km.multiple');
     Route::post('conveyance/delete-multiple', 'ConveyanceController@deleteMultiple')->name('conveyance.delete.multiple');
     Route::post('/conveyance/check-attempts', 'ConveyanceController@checkAttempts')->name('conveyance.checkAttempts');
     Route::get('conveyance/export', 'ConveyanceController@export')->name('conveyance.export');
     Route::get('conveyance/export/filtered', 'ConveyanceController@exportFiltered')->name('conveyance.export.filtered');


     //TOUR BILL
    Route::resource('tour-bill', 'TourBillController');
    Route::post('/tour-bill/{id}/verify', 'TourBillController@verify')->name('tour-bill.verify');
    Route::post('/tour-bill/verify-multiple', 'TourBillController@verifyMultiple')->name('tour-bill.verify.multiple');
    Route::post('/tour-bill/{id}/reject', 'TourBillController@reject')->name('tour-bill.reject');
    Route::get('tour-bill/filter', 'TourBillController@filter')->name('tour-bill.filter');
    Route::delete('tour-bill/delete-multiple', 'TourBillController@deleteMultiple')->name('tour-bill.delete.multiple');
    Route::post('tour-bill/export', 'TourBillController@export')->name('tour-bill.export');
    Route::get('tour-bill/{id}/download', 'TourBillController@download')->name('tour-bill.download');

     //DCR
    Route::get('/dailyCallReport', 'ReportController@dcr');
    Route::get('/dcr-filter', 'ReportController@dcrFilter');
    Route::get('/platform', 'ReportController@platform');
    Route::get('/platform-filter', 'ReportController@platformFilter');

    Route::get('/get-platform-total-amount', 'ReportController@getPlatformTotalAmount');
    Route::get('/report-by-sales-person', 'ReportController@reportBySalsePerson');
    Route::get('/sales-person-report/{id}', 'ReportController@salsePersonReport');


    Route::get('/case-list', 'IssueController@getIssueList');
    Route::get('/case/{id}', 'IssueController@getIssue');
    Route::post('/case', 'IssueController@createIssue');
    Route::put('/case/{id}', 'IssueController@updateIssue');
    Route::delete('/case/{issue}', 'IssueController@destroyIssue');
    Route::post('/update-issue-status', 'IssueController@updateIssueStatus');
    Route::post('/submit-service-report', 'ServiceReportController@store');
    Route::get('report-list', 'ServiceReportController@reportList');
    Route::get('/get-service-report/{id}', 'ServiceReportController@getServiceReport');
    Route::get('/report-pdf/{id}', 'ServiceReportController@reportPdf');

    Route::view('/{path?}', 'app')->where('path', '.*');
});
// Route::get('test', function () {
//     // dd($msg,$mobile);
//         $msg = 'Your mobile verification code is 1200';
//         $mobile = '9049430490';
//         /*******SMS Send Coding*/
//         $username = "Sosense";
//         $password = "Sosense123@";
//         $sid = "SOSENS";
//         $message = urlencode($msg);
//            $fl = "0";
//            $type = "txt";

//        //transactional
//            $ch = curl_init("http://cloud.smsindiahub.in/vendorsms/pushsms.aspx?user=".$username."&password=".$password."&msisdn=".$mobile."&sid=".$sid."&msg=".$message."&fl=".$fl."&gwid=2");

//         // promotional
//         //    $ch = curl_init("http://cloud.smsindiahub.in/vendorsms/pushsms.aspx?user=".$username."&password=".$password."&msisdn=".$mobile."&sid=".$sid."&msg=".$message."&fl=".$fl."");
//            curl_setopt($ch, CURLOPT_HEADER, 0);
//            curl_setopt($ch, CURLOPT_RETURNTRANSFER, 1);
//            $output = curl_exec($ch);
//            curl_close($ch);
//            dd($output);

// });
