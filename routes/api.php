<?php

use Illuminate\Http\Request;
use App\User;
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

Route::middleware('auth:api')->get('/user', function (Request $request) {
    return $request->user();
});

Route::get('/cases', 'Api\CaseController@caseList');
Route::get('/case/{id}', 'IssueController@getIssue');
Route::post('/case', 'IssueController@createIssue');
Route::put('/case/{id}', 'IssueController@updateIssue');
Route::delete('/case/{issue}', 'IssueController@destroyIssue');
Route::post('/update-issue-status', 'IssueController@updateIssueStatus');
Route::post('/submit-service-report', 'ServiceReportController@store');
Route::get('report-list', 'ServiceReportController@reportList');
Route::get('/get-service-report/{id}', 'ServiceReportController@getServiceReport');
