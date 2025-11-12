<?php

namespace App\Http\Controllers;

use App\Account;
use App\Contact;
use App\FollowupCall;
use App\Meeting;
use App\NewCall;
use App\Task;
use App\Opportunities;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Validator;
use App\Exports\CallExports;
use Maatwebsite\Excel\Facades\Excel;
use App\Imports\CallImport;
use App\Lead;

class CallController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        if (Auth::user()->hasAnyRole(['Admin'])) {
            $calls = NewCall::with('new_callable')->orderBy('created_at', 'desc')->get();
        } else {
            $calls = NewCall::where('created_by', Auth::user()->id)->with('new_callable')->orderBy('created_at', 'desc')->get();
        }
    //    dd($calls);
        return view('calls.index',compact('calls'));
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create()
    {

        return view('calls.create');
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function store(Request $request)
    {
            DB::beginTransaction();
            // dd($request->all());
            // dd($request->all());

            $this->validate($request,[
                'subject'=> 'required',
                'status'=> 'required',
                'call_date'=> 'required|date',
                'type'=> 'nullable',
                'duration'=> 'nullable',
                'description'=> 'nullable',
            ]);

            $user = Auth::user();
            if ($request->is_existing == 0) {
                $this->validate($request,[
                    'salutation'=>'required',
                    'first_name'=>'required',
                    'last_name'=>'required',
                    'company_name'=>'required',
                    'title'=>'nullable',
                    'email_id'=>'nullable|email',
                    'mobile'=>'nullable|numeric',
                    'fax_no'=>'nullable|numeric',
                    'phone'=>'nullable|numeric',
                    'mail_city'=>'nullable|regex:/^[a-zA-Z]+$/u',
                    'mail_state'=>'nullable|regex:/^[a-zA-Z]+$/u',
                    'mail_country'=>'nullable|regex:/^[a-zA-Z]+$/u',
                    'mail_zip'=>'nullable|numeric',
                ]);
                    // dd($request->all());
                    //create account
                $account = Account::create([
                    'name'=>$request->company_name,
                    'phone'=>$request->phone,
                    'fax_no'=>$request->fax_no,
                    'email'=>$request->email,
                    'website'=>$request->website,
                    'type'=>$request->cust_type,
                    'industry'=>$request->industry,
                    'no_of_emp'=>$request->employees,
                    'sales_turnover'=>$request->sales_turnover,
                    'desc'=>$request->desc,
                    'ship_addr'=>$request->ship_addr,
                    'ship_city'=>$request->ship_city,
                    'ship_state'=>$request->ship_state,
                    'ship_country'=>$request->ship_country,
                    'ship_zip'=>$request->ship_zip,
                    'bill_addr'=>$request->mail_addr,
                    'bill_city'=>$request->mail_city,
                    'bill_state'=>$request->mail_state,
                    'bill_country'=>$request->mail_country,
                    'bill_zip'=>$request->mail_zip,
                    'created_by'=>$user->id,
                ]);
                $accountId = $account->id;
                //create contact
                $contact = Contact::create([
                    'salutation'=>$request->salutation,
                    'first_name'=>$request->first_name,
                    'middle_name'=>$request->middle_name,
                    'last_name'=>$request->last_name,
                    'account_id'=>$accountId,
                    'title'=>$request->title,
                    'department'=>$request->department,
                    'email_id'=>$request->email_id,
                    'mobile'=>$request->mobile,
                    'fax_no'=>$request->fax_no,
                    'phone'=>$request->phone,
                    'mail_addr'=>$request->mail_addr,
                    'mail_city'=>$request->mail_city,
                    'mail_state'=>$request->mail_state,
                    'mail_country'=>$request->mail_country,
                    'mail_zip'=>$request->mail_zip,
                    'created_by'=>$user->id,

                ]);
                $contactId = $contact->id;
            }else{
                $this->validate($request,[
                    'contact_id' => 'required',
                ]);
                $contactId = $request->contact_id;
                $contact = Contact::where('id', $request->contact_id)->first();
	            $accountId = $contact->account_id;
            }

            if (isset($request->is_oppt)) {
                $this->validate($request,[
                    'name'=> 'required',
                    'stage'=> 'required',
                    'amount'=> 'required|numeric',
                    'probability'=> 'nullable',
                    'type'=> 'nullable',
                    'closed_date'=> 'required|date',
                ]);
                //create opportunity
                $oppt = Opportunities::create([
                    'name'=>$request->name,
                    'account_id'=>$accountId,
                    'stage'=>$request->stage,
                    'amount'=>$request->amount,
                    'probability'=>$request->probability,
                    'type'=>$request->busi_type,
                    'close_date'=>$request->closed_date,
                    'created_by'=>$user->id,
                ]);
            }
            //create call
            $call = NewCall::create([
                'subject'=>$request->subject,
                'status'=>$request->status,
                'call_date'=> $request->call_date,
                'new_callable_id'=>$contactId,
                'new_callable_type' => 'App\Contact',
                'type'=>$request->call_type,
                'duration'=>$request->duration,
                'description'=>$request->description,
                'created_by'=>$user->id,
            ]);

			//create followup call
	        if (isset($request->is_followup)) {
	            $this->validate($request, [
	                'followup_date' => 'required|date',
	                'followup_time' => 'required',
	            ]);

	            $followup = FollowupCall::create([
	                'subject' => $request->subject,
	                'contact_id' => $contactId,
	                'followup_date' => $request->followup_date,
	                'followup_time' => $request->followup_time,
	                'created_by' => $user->id,
	            ]);
	        }

	        //create meeting
	        if (isset($request->is_meeting)) {
	            $this->validate($request, [
	                'meeting_subject' => 'required',
	                'location' => 'nullable',
	                'start_date' => 'required|date',
	                'start_time' => 'nullable',
	                'end_date' => 'nullable|date',
	                'end_time' => 'nullable',
	            ]);

	            $start_time = date('H:i', strtotime($request->start_time));
	            $start = $request->start_date . ' ' . $start_time;

	            $end_time = date('H:i', strtotime($request->end_time));
	            $end = $request->end_date . ' ' . $end_time;

	            $meeting = Meeting::create([
	                'subject' => $request->meeting_subject,
	                'status' => "Planned",
	                'meetingable_id' => $contactId,
	                'meetingable_type' => 'App\Contact',
	                'account_id' => $accountId,
	                'location' => $request->location,
	                'description' => $request->description,
	                'start' => $start,
	                'end' => $end,
	                'created_by' => $user->id,
	            ]);
	        }

	        //create task
	        if (isset($request->is_task)) {
	            $this->validate($request, [
	                'task_subject' => 'required',
	                'priority' => 'required',
	                'dua_date' => 'required|date',
	            ]);

	            $task = Task::create([
	                'subject' => $request->task_subject,
	                'status' => 'Open',
	                'taskable_id' => $contactId,
	                'taskable_type' => 'App\Contact',
	                'priority' => $request->priority,
	                'due_date' => $request->dua_date,
	                'description' => $request->description,
	                'created_by' => $user->id,
	            ]);
	        }
            //  dd($lead);
            DB::commit();
            return redirect('/calls')->with('msg', 'New record has been Created...!');


    }

    /**
     * Display the specified resource.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function show($id)
    {
        $calls = NewCall::with(['new_callable','owner'])->where('id',$id)->first();
    //    dd($calls);
        return view('calls.show',compact('calls'));
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function edit($id)
    {
        $calls = NewCall::where('id', $id)->first();
        //dd($calls);
        $contacts = Contact::all();
       // dd($contacts);
        return view('calls.edit', compact('calls' ,'contacts'));
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function update(Request $request, $id)
    {
        $this->validate($request,[
            'subject'=> 'required',
            'status'=> 'required',
            'call_date'=> 'required|date',
            'type'=> 'nullable',
            'duration'=> 'nullable',
            'description'=> 'nullable',
        ]);

        $user = Auth::user();
        $data_1 = NewCall::findOrFail($id);

        // determine callable id from possible input names (contact_id or contact) or keep existing
        $callableId = $request->input('contact_id') ?? $request->input('contact') ?? $data_1->new_callable_id;

        // determine callable type by checking existing models; fallback to previous value if unsure
        $callableType = $data_1->new_callable_type;
        if ($callableId) {
            if (Contact::where('id', $callableId)->exists()) {
                $callableType = 'App\Contact';
            } elseif (class_exists(Lead::class) && Lead::where('id', $callableId)->exists()) {
                $callableType = 'App\Lead';
            }
        }

        $data_1->update([
            'subject' => $request->subject,
            'status' => $request->status,
            'call_date' => $request->call_date,
            'new_callable_id' => $callableId,
            'new_callable_type' => $callableType,
            'type' => $request->type,
            'duration' => $request->duration,
            'description' => $request->description,
            'updated_by' => $user->id,
        ]);

        return redirect('/calls')->with('msg', 'Record has been Updated...!');

    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function destroy($id)
    {
      //  dd("hello");
        $calls = NewCall::find($id);
      //  dd($calls);
        $calls->delete();
        return redirect('/calls')->with('msg', 'Record has been Deleted...!');

    }

    public function submitCall(Request $request){
        // return $request->all();
        $user = Auth::user();
        $validator = Validator::make($request->all(), [
            'call_subject'=>'required',
            'call_contact_id'=>'required',
            'call_status'=>'required',
            'call_date' => 'required|date'
        ]);
        if($validator->passes()){

            $call = NewCall::create([
                'subject'=>$request->call_subject,
                'status'=>$request->call_status,
                'call_date'=> $request->call_date,
                'new_callable_id'=>$request->call_contact_id,
                'new_callable_type'=>($request->call_to_lead == null)? 'App\Contact' : 'App\Lead',
                'type'=>$request->call_type,
                'duration'=>$request->call_duration,
                'description'=>$request->call_description,
                'created_by'=>$user->id,
            ]);
            return response(['success'=>'success'],200);
        }else{
            return response()->json($validator->errors());

        }
    }

    public function followupStatus($id)
    {
        $call = FollowupCall::findOrFail($id);

        $call->is_followed = !$call->is_followed;
        $call->save();
        return back();
    }

    public function followupList()
    {
        $userId = Auth::user()->id;

        if (Auth::user()->hasAnyRole(['Admin', 'Manager'])) {
            $calls = FollowupCall::with('contact')->orderBy('created_at', 'desc')->get();
        } else {
            $calls = FollowupCall::with('contact')->where('created_by', $userId)->orderBy('followup_date', 'desc')->get();
        }

        return view('calls.followup_list', compact('calls'));
    }

    public function exportByDate(Request $request)
    {
        $request->validate([
            'start_date' => 'required|date',
            'end_date'   => 'required|date|after_or_equal:start_date',
        ]);

        $user = auth()->user();
        $query = \App\Call::with(['customer','callstatus:id,callStatus','relatedto:id,relatedTo','user:id,first_name']);

        if (!$user->hasAnyRole(['Admin'])) {
            $query->where('created_by', $user->id);
        }

        $calls = $query
            ->whereDate('created_at', '>=', $request->start_date)
            ->whereDate('created_at', '<=', $request->end_date)
            ->orderBy('created_at', 'desc')
            ->get();

        // Pass filtered calls and starting index to export
        $export = new CallExports(1);
        $export->x = 1;
        $export->calls = $calls;

        // If your CallExports expects the data in constructor, update accordingly
        return Excel::download($export, 'calls_export_' . $request->start_date . '_to_' . $request->end_date . '.xlsx');
    }

    public function importDcr(Request $request)
    {
        $request->validate([
            'dcr_file' => 'required|file|mimes:xlsx,xls'
        ]);

        try {
            Excel::import(new CallImport, $request->file('dcr_file'));
            return redirect()->route('calls.index')->with('msg', 'Calls imported successfully!');
        } catch (\Exception $e) {
            return redirect()->route('calls.index')->with('msg', 'Import failed: ' . $e->getMessage());
        }
    }
}
