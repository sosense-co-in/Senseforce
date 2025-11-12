<?php

namespace App\Http\Controllers;

use App\Issue;
use App\IssueActivity;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Str;

class IssueController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function getIssueList()
    {

        $issues = Issue::with(['contact', 'account', 'assignee.employee.designation', 'owner'])->orderBy('created_at', 'desc')->get();
        return response($issues, 200);
    }


    public function getIssue($id)
    {

        $issue = Issue::with(['account', 'contact', 'assignee.employee.designation', 'owner', 'reports', 'activities'])->where('id', $id)->first();
        return response($issue, 200);
    }


    public function createIssue(Request $request)
    {
        $validator = $request->validate([
            'subject' => 'required',
            'status' => 'required',
            'contact' => 'required',
            'account' => 'required',
            'assignTo' => 'nullable',
            'priority' => 'required',
            'closeDate' => 'required',
            'description' => 'nullable',
        ]);

        $caseNo = Str::random(10);
        $user = Auth::user();

        $issue = Issue::create([
            'case_no' => $caseNo,
            'subject' => $request->subject,
            'status' => $request->status,
            'priority' => $request->priority,
            'contact_id' => $request->contact,
            'account_id' => $request->account,
            'type' => $request->type,
            'location' => $request->location,
            'close_date' => $request->closeDate,
            'description' => $request->description,
            'created_by' => $user->id,
        ]);

        $issue->assignee()->sync($request->assignTo);

        $log = IssueActivity::create([
            'title' => 'Case Created',
            'issue_id' => $issue->id,
            'description' => 'new case created by' . $user->first_name . " " . $user->last_name,
        ]);

        return response()->json([
            'success' => true,
            "message" => "issue record created"
        ], 201);
    }



    /**
     * Show the form for editing the specified resource.
     *
     * @param  \App\Issue  $issue
     * @return \Illuminate\Http\Response
     */
    public function updateIssueStatus(Request $request)
    {
        $id = $request->issueId;
        $status = $request->status;

        $issue = Issue::where('id', $id)->first();
        $issue->update(['status' => $status]);
        $log = IssueActivity::create([
            'title' => 'Status Updated',
            'issue_id' => $issue->id,
            'description' => 'status changed to ' . $status . ' by Gajanan Khatke',
        ]);
        return response()->json([
            'success' => true,
            'issue' => $issue,
            "message" => "issue status updated..."
        ], 201);
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  \App\Issue  $issue
     * @return \Illuminate\Http\Response
     */
    public function updateIssue(Request $request, $id)
    {
        $issue = Issue::with(['account', 'contact'])->where('id', $id)->first();
        $caseNo = Str::random(10);
        $issue->update([
            'case_no' => $caseNo,
            'subject' => $request->subject,
            'status' => $request->status,
            'priority' => $request->priority,
            'contact_id' => $request->contact,
            'account_id' => $request->account,
            'type' => $request->type,
            'location' => $request->location,
            'close_date' => $request->closeDate,
            'description' => $request->description,
            'updated_by' => 1,
        ]);

        $issue->assignee()->sync($request->assignTo);


        return response()->json([
            "success" => true,
            "message" => "issue record created"
        ], 200);
    }


    public function destroyIssue(Issue $issue)
    {

        $issue->delete();
        return response()->json([
            "message" => "issue record created"
        ], 200);
    }
}
