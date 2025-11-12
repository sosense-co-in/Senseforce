<?php

namespace App\Http\Controllers;

use App\Contact;
use App\Meeting;
use App\Account;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Validator;
use App\Http\Requests\MeetingStoreRequest;


class MeetingController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        $user = Auth::user();
        $isManager = $this->isManager($user);
        // dd($isManager);
        if($isManager){
            $meeting = Meeting::with(['meetingable','account'])->get();
            // dd($meeting);
        }
        else{
            $meeting = Meeting::with(['meetingable','account'])->where('created_by',$user->id)->get();

        }
        return view('meeting.index',compact('meeting'));
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create()
    {
        $contact = Contact::pluck('first_name', 'id');
        return view('meeting.create',compact('contact'));
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function store(MeetingStoreRequest $request)
    {
        $validated = $request->validated();

        // dd($request->all());
        $user = Auth::user();

        $start_time =date('H:i',strtotime($request->start_time));
        $start = $request->start_date .' '.$start_time;

        $end_time =date('H:i',strtotime($request->end_time));
        $end = $request->end_date .' '.$end_time;

        $meeting = Meeting::create([
            'subject'=>$request->subject,
            'status'=>$request->status,
            'meetingable_id'=>$request->contact,
            'meetingable_type' =>'App\Contact',
            'account_id'=>$request->account,
            'location'=>$request->location,
            'description'=>$request->description,
            'start'=>$start,
            'end'=>$end,
            'reminder'=>$request->reminder,
            'date'=>$request->rem_date,
            'time'=>$request->rem_time,
            'created_by'=>$user->id,
        ]);

       // dd($task);

        return redirect('/meetings')->with('msg', 'New record has been Created...!');

    }

    /**
     * Display the specified resource.
     *
     * @param  \App\Meeting  $meeting
     * @return \Illuminate\Http\Response
     */
    public function show($id)
    {
        $user = Auth::user();

        $meeting = Meeting::with(['meetingable','owner','modefied_by','account'])->where('id',$id)->first();
       // dd($meeting);

       if ($user->id != $meeting->owner['id'] && $this->isManager($user) == false) {
        return abort(403,'Permission denied | You are not owner.');
        }
        return view('meeting.show',compact('meeting'));
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param  \App\Meeting  $meeting
     * @return \Illuminate\Http\Response
     */
    public function edit($id)
    {
        $user = Auth::user();

        $meeting =Meeting::findOrFail($id);
        //dd($task);
        if ($user->id != $meeting->owner['id'] && $this->isManager($user) == false) {
            return abort(403,'Permission denied | You are not owner.');
        }
        $contacts = Contact::all();
        $accounts = Account::all();
        return view('meeting.edit',compact('meeting','contacts','accounts'));
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  \App\Meeting  $meeting
     * @return \Illuminate\Http\Response
     */
    public function update(MeetingStoreRequest $request, $id)
    {
        $validated = $request->validated();

        $user = Auth::user();
        $data_1 = Meeting::findOrFail($id);

        $start_time =date('H:i',strtotime($request->start_time));
        $start = $request->start_date .' '.$start_time;

        $end_time =date('H:i',strtotime($request->end_time));
        $end = $request->end_date .' '.$end_time;


        $data_1->update([
            'subject'=>$request->subject,
            'status'=>$request->status,
            'meetingable_id'=>$request->contact,
            'account_id'=>$request->account,
            'location'=>$request->location,
            'description'=>$request->description,
            'start'=>$start,
            'end'=>$end,
            'reminder'=>$request->reminder,
            'date'=>$request->rem_date,
            'time'=>$request->rem_time,
            'updated_by'=>$user->id,
        ]);

       // dd($task);

        return redirect('/meetings')->with('msg', 'Record has been Updated...!');

    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  \App\Meeting  $meeting
     * @return \Illuminate\Http\Response
     */
    public function destroy($id)
    {
        $meeting = Meeting::findOrFail($id);
        $meeting->delete();
        return redirect('/meetings')->with('msg', 'Record has been Deleted...!');

    }

    public function submitMeeting(Request $request)
    {
       // console.log('hiii');
        // return $request->all();
        $user = Auth::user();

        $start_time =date('H:i',strtotime($request->start_time));
        $start = $request->start_date .' '.$start_time;

        $end_time =date('H:i',strtotime($request->end_time));
        $end = $request->end_date .' '.$end_time;

        $validator = Validator::make($request->all(), [
            'meeting_subject'=>'required',
            'meeting_contact_id'=>'required',
            'meeting_status'=>'required'
        ]);
        if($validator->passes()){

            $meeting = Meeting::create([
                'subject'=>$request->meeting_subject,
                'status'=>$request->meeting_status,
                'meetingable_id'=>$request->meeting_contact_id,
                'meetingable_type'=>($request->meeting_to_lead == null)? 'App\Contact' : 'App\Lead',
                'account_id'=>$request->account,
                'location'=>$request->meeting_location,
                'start'=>$start,
                'end'=>$end,
                'description'=>$request->meeting_description,
                'reminder'=>$request->meeting_reminder,
                'date'=>$request->meeting_rem_date,
                'time'=>$request->meeting_rem_time,
                'created_by'=>$user->id,
            ]);
            return response(['success'=>'success'],200);
        }else{
            return response()->json($validator->errors());

        }
    }
    public function isManager($user){
        $isManager = $user->hasAnyRole(['Admin']);
        return $isManager;
    }
}
