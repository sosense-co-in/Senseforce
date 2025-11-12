<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Account;
use App\SourceOfHire;
use App\Opportunities;
use Carbon\Carbon;
use Illuminate\Support\Facades\Auth;
use App\Http\Requests\OpportunitiesStoreRequest;

class OpportunitiesController extends Controller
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
            $opportunities = Opportunities::with(['account'])->orderBy('created_at', 'desc')->get();
            // dd($opportunities);
        }
        else{
            $opportunities = Opportunities::with(['account'])->where('created_by',$user->id)->orderBy('created_at', 'desc')->get();
        }
        return view('opportunities.index',compact('opportunities'));
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create()
    {
         $accounts = Account::pluck('name', 'id');
        // $source = SourceOfHire::pluck('name', 'id');
        return view('opportunities.create',compact('accounts'));
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function store(OpportunitiesStoreRequest $request)
    {
        $validated = $request->validated();

        $user = Auth::user();
        $opportunities = Opportunities::create([
            'name'=>$request->name,
            'account_id'=>$request->account_id,
            'stage'=>$request->stage,
            'amount'=>$request->amount,
            'contact_no'=>$request->mobile_no,
            'probability'=>$request->probability,
            'type'=>$request->type,
            'close_date'=>$request->closed_date,
            'loss_reason'=>$request->loss_reason,
            'next_step'=>$request->next_step,
            'lead_source'=>$request->source,
            'description'=>$request->description,
            'created_by'=>$user->id,
        ]);

      //  dd($opportunities);

        return redirect('/opportunities')->with('msg', 'New record has been Created...!');
    }

    /**
     * Display the specified resource.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function show($id)
    {
        $user = Auth::user();

        $oppt = Opportunities::with(['account.contacts','quotes','owner','modefied_by'])->where('id', $id)->firstOrFail();

        if ($user->id != $oppt->owner['id'] && $this->isManager($user) == false) {
            return abort(403,'Permission denied | You are not owner.');
        }
        $calls = [];
        $today = Carbon::now();
        $upcomings = [];

        foreach ($oppt->account->contacts as $contact) {
            foreach ($contact->calls as $call) {
                # code...
                $calls[] = $call;
                //    dump($call);
            }
            //upcoming meetings
            foreach ($contact->meetings as $meet) {
                $start = Carbon::create($meet->start) ;
                $upcomings[] = $meet;
            }

            //upcoming tasks
            foreach ($contact->tasks as $task) {
                $due_date = Carbon::create($task->due_date) ;
                $upcomings[] = $task;
            }
        }
        $calls = collect($calls)->sortBy('created_at');
        $upcomings = collect($upcomings)->sortBy('created_at')->take(4);
        // dd($upcomings);
        return view('opportunities.show',compact('oppt','calls','upcomings'));
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function edit($id)
    {
        $user = Auth::user();

        $opportunities = Opportunities::where('id', $id)->firstOrFail();
       // dd($opportunities);
        $accounts = Account::all();
       // dd($accounts);
       if ($user->id != $opportunities->owner['id'] && $this->isManager($user) == false) {
        return abort(403,'Permission denied | You are not owner.');
        }

        return view('opportunities.edit', compact('opportunities', 'accounts'));
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function update(OpportunitiesStoreRequest $request, $id)
    {
        $validated = $request->validated();

        $data_1 = Opportunities::findOrFail($id);
        $user = Auth::user();
        $data_1->update([
            'name'=>$request->name,
            'account_id'=>$request->account_id,
            'stage'=>$request->stage,
            'amount'=>$request->amount,
            'contact_no'=>$request->mobile_no,
            'probability'=>$request->probability,
            'type'=>$request->type,
            'close_date'=>$request->closed_date,
            'loss_reason'=>$request->loss_reason,
            'next_step'=>$request->next_step,
            'lead_source'=>$request->source,
            'description'=>$request->description,
            'updated_by'=>$user->id,
        ]);
      //  dd($data_1);
        return redirect('/opportunities')->with('msg', 'Record has been Updated...!');
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function destroy($id)
    {
        $opportunities = Opportunities::findOrFail($id);
        $opportunities->delete();
        return redirect('/opportunities')->with('msg', 'Record Deleted Successfully...!');
    }

    public function changeStatus(Request $request){
        // return $request->all();
        $id = $request->id;
        $status = $request->status;
        $oppt = Opportunities::findOrFail($id);
        $oppt->update(['stage'=>$status]);
        return response(['success'=>'success'],200);
    }
    public function isManager($user){
        $isManager = $user->hasAnyRole(['Admin']);
        return $isManager;
    }
}
