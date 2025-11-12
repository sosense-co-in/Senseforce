<?php

namespace App\Http\Controllers;
use Illuminate\Http\Request;
use App\Account;
use App\Contact;
use App\SourceOfHire;
use App\Lead;
use App\Opportunities;
use Carbon\Carbon;
use Exception;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use App\Http\Requests\LeadsStoreRequest;


class LeadController extends Controller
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
            $leads = Lead::whereNotIn('lead_status',['Qualified'])->get();
        }
        else{
            $leads = Lead::whereNotIn('lead_status',['Qualified'])->where('created_by',$user->id)->get();
        }
        return view('lead.index',compact('leads'));
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create()
    {
        return view('lead.create');
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function store(LeadsStoreRequest $request)
    {

       // dd('hii');

    //   $validated = $request->validated();

        $user = Auth::user();
        $lead = Lead::create([
            'lead_status'=>$request->lead_status,
            'salutation'=>$request->salutation,
            'first_name'=>$request->fname,
            'middle_name'=>$request->mname,
            'last_name'=>$request->lname,
            'suffix'=>$request->suffix,
            'company_name'=>$request->company_name,
            'title'=>$request->title,
            'department'=>$request->department,
            'phone'=>$request->phone,
            'website'=>$request->website,
            'email_id'=>$request->email,
            'mobile'=>$request->mobile,
            'lead_source'=>$request->source,
            'industry'=>$request->industry,
            'no_of_emp'=>$request->employees,
            'rating'=>$request->rating,
            'description'=>$request->desc,
            'addr'=>$request->lead_addr,
            'city'=>$request->lead_city,
            'state'=>$request->lead_state,
            'country'=>$request->lead_country,
            'zip'=>$request->lead_zip,
            'created_by'=>$user->id,
        ]);

      //  dd($lead);
        return redirect('/lead')->with('msg', 'New record has been Created...!');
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

        $lead = Lead::with(['calls','owner','modefied_by'])->where('id', $id)->first();
        // dd($lead);
        if ($user->id != $lead->owner['id'] && $this->isManager($user) == false) {
            return abort(403,'Permission denied | You are not owner.');
        }

        $today = Carbon::now();
        // dd($today);
        $upcomings = [];

        //upcoming meetings
        if (count($lead->meetings) > 0) {
            # code...
            foreach ($lead->meetings as $meet) {
                $start = Carbon::create($meet->start) ;
                // dump($start >= $today);
                $upcomings[] = $meet;
            }
        }

        //upcoming tasks
        if (count($lead->tasks) > 0 ) {
            # code...
            foreach ($lead->tasks as $task) {
                $due_date = Carbon::create($task->due_date) ;
                // dump($due_date >= $today);
                $upcomings[] = $task;
            }
        }
        $upcomings = collect($upcomings)->sortBy('created_at');
        return view('lead.show',compact('lead','upcomings'));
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

        $lead = Lead::where('id', $id)->first();
        // dd($lead);
        if ($user->id != $lead->owner['id'] && $this->isManager($user) == false) {
            return abort(403,'Permission denied | You are not owner.');
        }
        // dd($lead);
        return view('lead.edit', compact('lead'));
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
        // $validated = $request->validated();

        $user = Auth::user();
        $data_1 = Lead::findOrFail($id);

        $data_1->update([
        'lead_status'=>$request->lead_status,
        'salutation'=>$request->salutation,
        'first_name'=>$request->fname,
        'middle_name'=>$request->mname,
        'last_name'=>$request->lname,
        'suffix'=>$request->suffix,
        'company_name'=>$request->company_name,
        'title'=>$request->title,
        'department'=>$request->department,
        'phone'=>$request->phone,
        'website'=>$request->website,
        'email_id'=>$request->email,
        'mobile'=>$request->mobile,
        'lead_source'=>$request->source,
        'industry'=>$request->industry,
        'no_of_emp'=>$request->employees,
        'rating'=>$request->rating,
        'description'=>$request->desc,
        'addr'=>$request->lead_addr,
        'city'=>$request->lead_city,
        'state'=>$request->lead_state,
        'country'=>$request->lead_country,
        'zip'=>$request->lead_zip,
        'updated_by'=>$user->id,
    ]);


        return redirect('/lead')->with('msg', 'Record has been Updated...!');
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function destroy($id)
    {
        DB::beginTransaction();

        try {

                $user = Auth::user();
                $lead = Lead::with('owner')->where('id', $id)->firstOrFail();

                if ($user->id != $lead->owner['id'] && $this->isManager($user) == false) {
                    return abort(403,'Permission denied | You are not owner.');
                }

                if (count($lead->calls) > 0) {
                    foreach ($lead->calls as $key => $value) {
                        $value->delete();
                    }
                }
                if (count($lead->meetings) > 0) {
                    foreach ($lead->meetings as $key => $value) {
                        $value->delete();
                    }
                }
                if (count($lead->tasks) > 0) {
                    foreach ($lead->tasks as $key => $value) {
                        $value->delete();
                    }
                }
                $lead->delete();
                DB::commit();
                return redirect('/lead')->with('msg', 'Record Deleted Successfully...!');
            }
            catch (\Exception $e) {
                 DB::rollback();
                // something went wrong
                return redirect()->back()->with('msg', 'Something went wrong!');

            }
    }

    public function changeStatus(Request $request){
        // return $request->all();
        $id = $request->id;
        $status = $request->status;
        $lead = Lead::findOrFail($id);
        $lead->update(['lead_status'=>$status]);
        return response(['success'=>'success'],200);
    }

    public function leadConvert(Request $request){
        try {
            DB::beginTransaction();

            // return $request->all();

            $id = $request->id;
            $user = Auth::user();

            $lead = Lead::with('calls')->where('id',$id)->first();
            // return $lead;
            $lead->update(['lead_status'=>'Qualified']);
            //create account
            $account = Account::create([
                'name'=>$request->acc_name,
                'phone'=>$lead->phone,
                'fax_no'=>$lead->fax_no,
                'website'=>$lead->website,
                'type'=>'',
                'industry'=>$lead->industry,
                'no_of_emp'=>$lead->employees,
                'sales_turnover'=>null,
                'bill_addr'=>$lead->addr,
                'bill_city'=>$lead->city,
                'bill_state'=>$lead->state,
                'bill_country'=>$lead->country,
                'bill_zip'=>$lead->zip,
                'created_by'=>$user->id,
            ]);

            //create contact
            $contact = Contact::create([
                'salutation'=>$request->c_sal,
                'first_name'=>$request->c_fname,
                'middle_name'=>$request->c_mname,
                'last_name'=>$request->c_lname,
                'suffix'=>$request->c_sufix,
                'account_id'=>$account->id,
                'title'=>$lead->title,
                'department'=>$lead->department,
                'phone'=>$lead->phone,
                'email_id'=>$lead->email_id,
                'mobile'=>$lead->mobile,
                'description'=>$lead->description,
                'mail_addr'=>$lead->addr,
                'mail_city'=>$lead->city,
                'mail_state'=>$lead->state,
                'mail_country'=>$lead->country,
                'mail_zip'=>$lead->zip,
                'created_by'=>$user->id,
            ]);
//create opportunity
            $oppt = Opportunities::create([
                'name'=> $request->oppt_name,
                'account_id'=> $account->id,
                'stage'=> 'Universe',
                'lead_source'=> $lead->lead_source,
                'description'=> $lead->desciption,
            ]);
            foreach ($lead->calls as $value) {
                // dump($value);
                $value->update(['new_callable_id'=>$contact->id,'new_callable_type'=>'App\Contact']);
            }
            foreach ($lead->meetings as $value) {
                // dump($value);
                $value->update(['meetingable_id'=>$contact->id,'meetingable_type'=>'App\Contact']);
            }

            foreach ($lead->tasks as $value) {
                // dump($value);
                $value->update(['taskable_id'=>$contact->id,'taskable_type'=>'App\Contact']);
            }
            DB::commit();
            return response(['success'=>'success'],200);
        } catch (Exception $ex) {
            $data = ['message' => $ex];
            DB::rollBack();
            Log::info($data);
            return response()->json($data, 200);
        }
    }
    public function isManager($user){
        $isManager = $user->hasAnyRole(['Admin']);
        return $isManager;
    }

}
