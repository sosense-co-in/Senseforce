<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Call;
use App\Customer;
use App\User;
use App\CallStatus;
use App\CallRelatedTo;
use App\Exports\CallExports;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Session;
use DB;
use Carbon\Carbon;
use Excel;
use Illuminate\Database\Eloquent\Collection;

class MycallsController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        // dd(Auth::user()->id);
        // $data = Call::select('customers.*', 'calls.*', 'call_statuses.callStatus')
        //     ->join('customers', 'customers.id', '=', 'calls.fk_cust_id')
        //     ->join('call_statuses', 'call_statuses.id', '=', 'calls.fk_callStatus')

        //     ->get();
        if (Auth::user()->hasAnyRole(['Admin'])) {
            $data = Call::with(['customer','callstatus:id,callStatus'])->orderBy('created_at', 'desc')->get();
        } else {
            $data = Call::where('created_by', Auth::user()->id)->with(['customer','callstatus:id,callStatus'])->orderBy('created_at', 'desc')->get();
        }

		$users = User::select(['id','first_name','last_name'])
	                ->whereHas('employee')->get();
        $statuses = CallStatus::all();

        // dd($data);

       // return $data;

        return view('mycalls.index', compact('data','users','statuses'));
    }

    public function create()
    {
        $callstatus = CallStatus::pluck('callStatus', 'id');
        $relatedto = CallRelatedTo::pluck('relatedTo', 'id');
        // dd($callstatus,$relatedto);

        return view('mycalls.create', compact('callstatus', 'relatedto'));
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */

    public function store(Request $request)
    {
        // dd($request->all());
        $this->validate($request, [
            'call_date'=>'required',
            'call_status'=>'required',

            'related_to'=>'required',

            'subject'=>'required',
            'hours'=>'nullable|numeric',
            'minutes'=>''

        ]);

        $user = Auth::user();
        if ($request->radio == 1) {

            $request->validate([
                'customer'=>'required',
            ]);
            $customer_id = $request->customer;
            $customerStatus = Customer::where('id',$customer_id);
            $customerStatus->update(['status_id' => $request->call_status]);
        } else {

            $request->validate([

                'company_name'=>'required',
                'contact_name'=>'',
                'mobile_no'=>'required||min:10|max:10| regex:/^[789]\d{9}$/|unique:customers',
                'email_id'=>'nullable|email|unique:customers',
                'addr1'=>'required',
            ]);

            //create customer if not exist
            $data = new Customer();

            $data->company_name = $request->company_name;
            $data->type_of_company = $request->type_of_company;
            $data->type_of_customer = $request->customer_type;

            $data->department = $request->department;

            $data->contact_PersonName = $request->contact_name;
            $data->mobile_no = $request->mobile_no;
            $data->landline_no = $request->landline_no;

            $data->email_id = $request->email_id;
            $data->address_line1 = $request->addr1;
            $data->address_line2 = $request->addr2;
            $data->status_id = $request->call_status;
            $data->created_by = $user->id;
            $data->save();

           // dd($data);
        }




        //create quotation

        // $call = Call::create([
        //     'call_date'=>$request->call_date,
        //     'call_type'=>$request->call_type,
        //     'fk_callStatus'=>$request->call_status,
        //     'visit_type'=>$request->visit_type,

        //     'subject'=>$request->subject,
        //     'hours'=>$request->hours,
        //     'minute'=>$request->minute,
        //     'fk_relatedTo'=>$request->related_to,
        //     'followup_date'=>$request->followup_date,
        //     'discription'=>$request->description,
        //     'fk_cust_id'=>$data->id ?? $customer_id,
        //     'created_by'=>$user->id,
        // ]);

        $call = Call::create([
            'call_date'=>$request->call_date,
            'call_type'=>$request->call_type,
            'fk_callStatus'=>$request->call_status,
            'visit_type'=>$request->visit_type,
            'subject'=>$request->subject,
            'hours'=>$request->hours,
            'minute'=>$request->minute,
            'fk_relatedTo'=>$request->related_to,
            'followup_date'=>$request->followup_date,
            'pitched_product'=>$request->product,

            'discription'=>$request->description,
            'fk_cust_id'=>$data->id ?? $customer_id,
            'created_by'=>$user->id,
        ]);

       // dd($call);

        return redirect('/mycalls')->with('flash_message', 'New call has been Created...!');
    }

    // public function store(Request $request)
    // {
    //     // dd($request->address);
    //     $this->validate($request, [
    //         'call_date'=>'required',
    //         'call_status'=>'required',
    //         'related_to'=>'required',
    //         'subject'=>'required',
    //         'hours'=>'nullable|numeric',
    //         'minutes'=>'',
    //         'company_name'=>'required',
    //         'contact_name'=>'required',
    //         'mobile_no'=>'required|min:10|max:10| regex:/^[789]\d{9}$/|unique:customers',
    //         'email'=>'required|email',
    //         'address'=>'required'
    //     ]);

    //     $data = new Customer();

    //     $data->company_name = $request->company_name;
    //     $data->contact_PersonName = $request->contact_name;
    //     $data->mobile_no = $request->mobile_no;
    //     $data->email_id = $request->email;
    //     $data->address = $request->address;
    //     $data->created_by = Auth::user()->id;

    //     $data->save();

    //     $Luid = DB::getPdo()->lastInsertId();

    //     $data_1 = new Call();

    //     $data_1->fk_cust_id = $Luid;
    //     $data_1->call_date = $request->call_date;
    //     $data_1->call_type = $request->call_type;
    //     $data_1->fk_callStatus = $request->call_status;
    //     $data_1->subject = $request->subject;
    //     $data_1->hours = $request->hours;
    //     $data_1->minute = $request->minutes;
    //     $data_1->fk_relatedTo = $request->related_to;
    //     $data_1->followup_date = $request->followup_date;
    //     $data_1->discription = $request->description;
    //     $data_1->created_by = Auth::user()->id;

    //     $data_1->save();



    //     return redirect('/mycalls')->with('flash_message', 'Data inseted Successfully');
    // }

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    /**
     * Display the specified resource.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function show($id)
    {
        $data = Call::with(['customer','callstatus','relatedto'])->where('id',$id)->first();

        // dd($id);
        // $data = Call::select('calls.*', 'customers.*', 'call_statuses.callStatus', 'call_related_tos.relatedTo')
        //     ->join('customers', 'customers.id', '=', 'calls.fk_cust_id')
        //     ->join('call_statuses', 'call_statuses.id', '=', 'calls.fk_callStatus')
        //     ->join('call_related_tos', 'call_related_tos.id', '=', 'calls.fk_relatedTo')
        //     ->where('calls.id', '=', $id)
        //     ->first();
        //dd($data);

        return view('mycalls.view', compact('data'));
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function edit($id)
    {
        $data = Call::select('customers.*', 'calls.*')
                ->join('customers', 'customers.id', '=', 'calls.fk_cust_id')
                ->where('calls.id', '=', $id)
                ->first();
        // dd($data);

        $callstatus = CallStatus::pluck('callStatus', 'id');
        $relatedto = CallRelatedTo::pluck('relatedTo', 'id');

        return view('mycalls.edit', compact('data', 'callstatus', 'relatedto'));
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
        // dd($id);
        $this->validate($request, [
            'call_date'=>'required',
            'fk_callStatus'=>'required',
            'fk_relatedTo'=>'required',
            'followup_date'=>'nullable|date',
            'company_name'=>'required',
            'contact_PersonName'=>'required',
            'mobile_no'=>'required|min:10|max:10| regex:/^[789]\d{9}$/',
            'email_id'=>'nullable|email',
            'addr1'=>'required'
         ]);

         $uid = Auth::user()->id;

        $data_1 = Call::findOrFail($id);
        // dd($data_1->fk_cust_id);
        $data_1->update($request->all());

        $data_2 = Customer::findOrFail($data_1->fk_cust_id);

            $data_2->company_name = $request->company_name;
            $data_2->type_of_company = $request->type_of_company;
            $data_2->type_of_customer = $request->type_of_customer;

            $data_2->department = $request->department;

            $data_2->contact_PersonName = $request->contact_PersonName;
            $data_2->mobile_no = $request->mobile_no;
            $data_2->landline_no = $request->landline_no;

            $data_2->email_id = $request->email_id;
            $data_2->address_line1 = $request->addr1;
            $data_2->address_line2 = $request->addr2;
            $data_2->status_id = $request->call_status;
            $data_2->updated_by = $uid;

        //dd($data_2);

            $data_2->save();

        // $data_2->update($request->all() + ['updated_by'=>Auth::user()->id]);


        Session::flash('flash_message', 'Mycalls has been Updated.!');
        return redirect()->route('mycalls.index');
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function destroy($id)
    {
        //
    }

    public function customers()
    {
        if (Auth::user()->hasAnyRole(['Admin'])) {
            $data = Customer::with('status')->orderBy('created_at', 'desc')->get();
        } else {
            $data = Customer::with('status')->where('created_by', Auth::user()->id)->orderBy('created_at', 'desc')->get();
        }

        $statuses = CallStatus::all();

        $users = User::select(['id','first_name','last_name'])
	                ->whereHas('employee')->get();
        // $data = Customer::orderBy('created_at', 'desc')->get();



        // dd($data);
        return view('customerList.index', compact('data','statuses','users'));
    }

    public function viewCustomer($id)
    {
        $cust = Customer::where('id', $id)->with(['calls','quotations.items','emails'])->first();
        // dd($cust);
        $calls = Call::select('calls.*', 'call_statuses.callStatus', 'call_related_tos.relatedTo')
                ->join('call_statuses', 'call_statuses.id', '=', 'calls.fk_callStatus')
                ->join('call_related_tos', 'call_related_tos.id', '=', 'calls.fk_relatedTo')
                ->where('calls.fk_cust_id', '=', $id)
                ->orderBy('created_at','desc')
                ->get();
        // dd($cust);
        $cust_calls = collect($cust->calls);
        $emails = collect($cust->emails) ;
        $all =  $emails->merge($cust_calls)->sortByDesc('created_at');


        // dd($all);

        return view('customerList.view', compact('cust', 'calls', 'all'));
    }

    public function createFollowup($id)
    {
        // dd($id);
        $callstatus = CallStatus::pluck('callStatus', 'id');
        $relatedto = CallRelatedTo::pluck('relatedTo', 'id');

        return view('customerList.create', compact('id', 'callstatus', 'relatedto'));
    }

    public function postFollowup(Request $request, $id)
    {
        // dd($request->all());


        $this->validate($request, [
            'call_date'=>'required',
            'call_status'=>'required',
            'related_to'=>'required',
            'followup_date'=>'',
            'subject'=>'required',
            'hours'=>'nullable|numeric',
            'minutes'=>'',
         ]);
        $data = new Call();

        $data->fk_cust_id = $id;
        $data->call_date = $request->call_date;
        $data->call_type = $request->call_type;
        $data->fk_callStatus = $request->call_status;
        $data->subject = $request->subject;
        $data->hours = $request->hours;
        $data->minute = $request->minutes;
        $data->fk_relatedTo = $request->related_to;
        $data->followup_date = $request->followup_date;
        $data->discription = $request->followup_disc;
        $data->created_by = Auth::user()->id;

        $data->save();

        Session::flash('flash_message', 'FollowUp has been Added..!');
        return redirect()->route('mycalls.viewcust', $id);
    }


    public function followuplist()
    {
        // $data = Call::select('calls.*', 'customers.*')
        //             ->join('customers', 'customers.id', '=', 'calls.fk_cust_id')
        //             ->get();

        if (Auth::user()->hasAnyRole(['Admin'])) {
            // dump('Admin or Manger');
            $data = Call::with(['customer','callstatus:id,callStatus'])->orderBy('created_at', 'desc')->get();
        } else {
            $data = Call::where('created_by', Auth::user()->id)->with(['customer','callstatus:id,callStatus'])->orderBy('created_at', 'desc')->get();
        }
        // dd($data);

        $curr_date = Carbon::now();
        $cd = $curr_date->format('Y-m-d');
        // dd($data,$curr_date,$cd);
        return view('mycalls.followup', compact('data', 'cd'));
    }

    public function export()
    {
        $date = Carbon::now()->format('d-M-Y');
        $filename = 'Calls-'.$date.'.xlsx';
        $x = 1;
        return Excel::download(new CallExports($x), $filename);
    }


    // add or update customer from customer menu

    public function addcust()
    {
        return view('customerList.addcust');
    }
    public function storecust(Request $request)
    {
        $this->validate($request, [
            'company_name'=>'required',
            'contact_name'=>'required',
            'mobile_no'=>'required|min:10|max:10| regex:/^[789]\d{9}$/|unique:customers',
            'email_id'=>'required|email|unique:customers',
            'addr1'=>'required'
        ]);

        $data = new Customer();
        $data->company_name = $request->company_name;
        $data->type_of_company = $request->type_of_company;
        $data->department = $request->department;
        $data->contact_PersonName = $request->contact_name;
        $data->mobile_no = $request->mobile_no;
        $data->email_id = $request->email_id;
        $data->address_line1 = $request->addr1;
        $data->address_line2 = $request->addr2;
        $data->created_by = Auth::user()->id;
        $data->save();

        return redirect('/customers')->with('flash_message', 'Customer has been Created...!');
    }
    public function editcustomer($id)
    {
        $customer = Customer::findOrFail($id);

        return view('customerList.edit',compact('customer'));
    }
    public function updatecustomer(Request $request, $id)
    {
        $this->validate($request,[
            'company_name'=>'required',
            'contact_PersonName'=>'required',
            'mobile_no'=>'required|min:10|max:10| regex:/^[789]\d{9}$/',
            'email_id'=>'required|email',
            'addr1'=>'required'
        ]);
        $customer = Customer::findOrFail($id);
        $customer->update([
            'company_name'=>$request->company_name,
            'type_of_company' => $request->type_of_company,
            'department' => $request->department,
            'contact_PersonName'=>$request->contact_PersonName,
            'mobile_no'=>$request->mobile_no,
            'email_id'=>$request->email_id,
            'address_line1'=>$request->addr1,
            'address_line2'=>$request->addr2,
            'updated_by'=>Auth::user()->id
        ]);
        Session::flash('flash_message', 'Customer has been Updated...!');

        return redirect()->route('mycalls.customers');
    }

	public function filterCalls(Request $request ){
        // return $request->all();
        $uid = Auth::user()->id;

        if (Auth::user()->hasAnyRole(['Admin'])) {
            $calls = Call::query();

        }else{
            $calls = Call::query();

            $calls->where('created_by',$uid);

        }

        // return $calls;
        if ($request->salesPerson != null) {
            $calls->where('created_by',$request->salesPerson);

        }
        if ($request->status != null) {
            $calls->where('fk_callStatus', $request->status);

        }
        if ($request->period != null) {
            // return $request->period;
            if ($request->period == 'today') {
                $calls->whereDate('created_at', Carbon::today());
            }elseif($request->period == 'yesterday'){
                $calls->whereDate('created_at', Carbon::yesterday());

            }elseif($request->period == 'week'){
                $calls->whereDate('created_at', '>', Carbon::now()->startOfWeek())
                        ->whereDate('created_at', '<', Carbon::now()->endOfWeek());
            }else{
                $calls->whereMonth('created_at', date('m'))
                ->whereYear('created_at', date('Y'));
            }

        }

        if ($request->custom_date != null) {
            $calls->whereDate('created_at', $request->custom_date);

        }
        // if ($request->has('created_at')) {
        //     $users->where('created_at','>=', $request->created_at);
        // }
        $data = $calls->with(['customer','callstatus:id,callStatus'])->get();
        return view('mycalls.filter_result', compact('data'));
    }

    public function filterCustomer(Request $request ){
        //return $request->all();
        $uid = Auth::user()->id;

        if (Auth::user()->hasAnyRole(['Admin'])) {
            $customer = Customer::query();

        }else{
            $customer = Customer::query();

            $customer->where('created_by',$uid);
        }
        if ($request->salesPerson != null) {
            $customer->where('created_by',$request->salesPerson);

        }
        if ($request->status != null) {
            $customer->where('status_id', $request->status);

        }
        $data = $customer->with(['status','customer'])->get();
       // return $data;
        return view('customerList.filter_result', compact('data'));
    }



}
