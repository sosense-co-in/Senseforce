<?php

namespace App\Http\Controllers;

use App\Account;
use App\Contact;
use Illuminate\Http\Request;
use App\COPF;
use App\COPFItem;
use App\COPFAccountItems;
use App\Customer;
use App\Employee;
use App\User;
use App\Opportunities;
use App\Exports\CopfExport;
use App\Notifications\NewCopfCreated;
use Notification;
use PDF;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Validator;
use Maatwebsite\Excel\Facades\Excel;
use Carbon\Carbon;

class COPFController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        $user = Auth::user();
        $accountant = $user->hasPermissionTo('accountant');
        if ($accountant) {
            $copfs = COPF::with(['account','opportunity','owner'])->orderBy('created_at', 'desc')->get();
        }else{

            $isManager = $this->isManager($user);
            // dd($isManager);
            if($isManager){
                $copfs = COPF::with(['account','opportunity','owner'])->orderBy('created_at', 'desc')->get();
            }else{
                $copfs = COPF::where('created_by',$user->id)->with(['account','opportunity','owner'])->orderBy('created_at', 'desc')->get();
            }
        }
		$users = User::select(['id', 'first_name', 'last_name'])
            ->whereHas('employee')->get();
        return view('COPF.index',compact('copfs','users'));
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create()
    {
        $user = Auth::user();

        $copf = COPF::where('created_by',$user->id)->latest()->first();
        $lastCopf = $copf->copf_no ?? 0000;

        $newCopfNo = str_pad(substr($lastCopf, -4) + 1, 4, 0, STR_PAD_LEFT);

        $fname = $user->first_name;
        $term = strtoupper(substr($fname, 0, 3));

        if ($fname == 'Poonam') {
            $term = 'PNM';
        }
        $copfNo = $term.'/'.$newCopfNo;

        return view('COPF.create',compact('copfNo'));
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
        $user = Auth::user();
        if ($request->hasFile('po_file')) {
            $name = $request->po_file->getClientOriginalName();
            $request->po_file->storeAs('/public/po', $name);

        }
        $request->validate([
            'copf_no'=>'required',
            'copf_date'=>'required',
            'po_no'=>'nullable',
            'po_date'=>'nullable|date',
            'po_file'=>'nullable|file',
            'account_id'=>'required',
            'oppt_id'=>'required',
            'contact_name'=>'required',
            'telephone_no'=>'required|numeric',
            'alternate_mobile'=>'nullable|numeric',
            'accountant_name'=>'nullable',
            'accountant_mobile'=>'nullable|numeric',
            'accountant_email'=>'nullable|email',
            'email_id'=>'nullable|email',
            'delivery_date'=>'nullable|date',
            'install_date'=>'nullable|date',
			'product_items.*' => 'required',
            'model.*' => 'nullable',
            'make.*' => 'nullable',
            'discount.*' => 'nullable|numeric',
            'cost_per_unit.*' => 'required|numeric',
            'quantity.*' => 'required|numeric',
            'total_cost.*' => 'required|numeric',

        ], [
            'product_items.0.required' => 'Please add item description',
            'cost_per_unit.0.required' => 'Please add item Cost Per Unit',
            'quantity.0.required' => 'Please add item Qty',
            'total_cost.0.required' => 'Please add item Total Cost
            ',
            'cost_per_unit.0.numeric' => 'Cost Per Unit must be numeric',
            'quantity.0.numeric' => 'item Qty must be numeric',
            'total_cost.0.numeric' => 'item Total Cost must be numeric
            ',
            'oppt_id.required' => 'Please Select Opportunity'
        ]);

        DB::beginTransaction();
        $copf = new COPF();

        if ($request->hasFile('po_file')) {
            $name = $request->po_file->getClientOriginalName();
            $request->po_file->storeAs('/public/po', $name);

            $copf->po_file = $name;
        }

        $copf->copf_no = $request->copf_no;
        $copf->date = $request->copf_date;
        $copf->po_no = $request->po_no;
        $copf->po_date = $request->po_date;
        $copf->account_id = $request->account_id;
        $copf->oppt_id = $request->oppt_id;

        $copf->contact_name = $request->contact_name;
        $copf->telephone = $request->telephone_no;
        $copf->fax_no = $request->fax_no;
        $copf->email = $request->email_id;
        $copf->alternate_mo_no = $request->alternate_mobile;
        $copf->accountant_name = $request->accountant_name;
        $copf->accountant_mobile = $request->accountant_mobile;
        $copf->accountant_email = $request->accountant_email;
        $copf->gst_no = $request->gst_no;
        // $copf->vat_no = $request->vat_no;


        $copf->delivery_date = $request->delivery_date;
        $copf->install_date = $request->install_date;
		$copf->taxes_gst = $request->tax_gst;
        $copf->applicable_gst = $request->applicable_gst;
        $copf->freight = $request->freight;
        $copf->other = $request->other;
        $copf->payment_terms = $request->payment_terms;
        $copf->copf_type = $request->copf_type;
        $copf->period = $request->period;
        $copf->start_date = $request->start_date;
        $copf->end_date = $request->end_date;
        $copf->terms_cond = $request->terms_cond;
		$copf->remarks = $request->remarks;
        $copf->status = 'In Review';
        $copf->created_by = $user->id;
        $copf->save();


        for ($i=0; $i < count($request->product_items); $i++) {
            if ($request->product_items[$i] != null) {

                $test = new COPFItem();
                $test->copf_id = $copf->id;
                $test->product_items = $request->product_items[$i];
                $test->model = $request->model[$i];
                $test->make = $request->make[$i];
				$test->rate = $request->cost_per_unit[$i];
                $test->qty = $request->quantity[$i];
                $test->discount = $request->discount[$i];
				$test->amount = $request->total_cost[$i];
                $test->total = abs($request->total_cost[$i]);
	            $test->save();

            }

        }

        $managers = $user->employee->managers;
        $accountant = Employee::where('email','pvipl.accounts@powervision.net.in')->firstOrFail();
        $label = 'New';
        $message = 'New COPF has been created';
        Notification::send($managers->push($accountant), new NewCopfCreated($copf, $label, $message));
        DB::commit();
        return redirect()->route('COPF.index')->with('msg','Added Successfully...');


    }

    /**
     * Display the specified resource.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function show($id)
    {
        $copf = COPF::where('id',$id)->with(['account','opportunity','owner','items', 'accountItems'])->firstOrFail();

        return view('COPF.show',compact('copf'));
    }

    public function download($id)
    {
        $copf = COPF::where('id',$id)->with(['account','opportunity','owner','items', 'accountItems'])->firstOrFail();

        // return view('quotation.download', compact('quotation'));
        $pdf = PDF::loadView('COPF.download', compact('copf'));
        return $pdf->stream('COPF.pdf');
    }

    public function getFile($filename){
        return Storage::download('/public/po/'.$filename);
    }
    /**
     * Show the form for editing the specified resource.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function edit($id)
    {
        $copf = COPF::where('id',$id)->with(['account','opportunity','owner','items'])->firstOrFail();
        return view('COPF.edit',compact('copf'));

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
        $request->validate([
            'copf_no'=>'required',
            'copf_date'=>'required',
            'po_no'=>'nullable',
            'po_date'=>'nullable|date',
            // 'po_file'=>'required|file',
            // 'account_id'=>'nullable',
            // 'oppt_id'=>'nullable',
            'contact_name'=>'required',
            'telephone_no'=>'required|numeric',
            'alternate_mobile'=>'nullable|numeric',
            'accountant_name'=>'nullable',
            'accountant_mobile'=>'nullable|numeric',
            'accountant_email'=>'nullable|email',
            'email_id'=>'nullable|email',
            'delivery_date'=>'nullable|date',
            'install_date'=>'nullable|date',
			'product_items.*' => 'nullable',
            'model.*' => 'nullable',
            'make.*' => 'nullable',
            'discount.*' => 'nullable|numeric',
            'cost_per_unit.*' => 'nullable|numeric',
            'quantity.*' => 'nullable|numeric',
            'total_cost.*' => 'nullable|numeric',

        ], [
            'product_items.0.required' => 'Please add item description',
            'cost_per_unit.0.required' => 'Please add item Cost Per Unit',
            'quantity.0.required' => 'Please add item Qty',
            'total_cost.0.required' => 'Please add item Total Cost
            ',
            'cost_per_unit.0.numeric' => 'Cost Per Unit must be numeric',
            'quantity.0.numeric' => 'item Qty must be numeric',
            'total_cost.0.numeric' => 'item Total Cost must be numeric
            ',
            'oppt_id.required' => 'Please Select Opportunity'
        ]);
        DB::beginTransaction();
        $user = Auth::user();

        $copf = COPF::findOrFail($id);
        $copf->copf_no = $request->copf_no;
        $copf->date = $request->copf_date;
        $copf->po_no = $request->po_no;
        $copf->po_date = $request->po_date;
        if ($request->hasFile('po_file')) {
            Storage::delete('/public/po/'.$copf->po_file);
            $name = $request->po_file->getClientOriginalName();
            $request->po_file->storeAs('/public/po', $name);

            $copf->po_file = $name;
        }
        // $copf->account_id = $request->account_id;
        // $copf->oppt_id = $request->oppt_id;

        $copf->contact_name = $request->contact_name;
        $copf->telephone = $request->telephone_no;
        $copf->fax_no = $request->fax_no;
        $copf->email = $request->email_id;
        $copf->alternate_mo_no = $request->alternate_mobile;
        $copf->accountant_name = $request->accountant_name;
        $copf->accountant_mobile = $request->accountant_mobile;
        $copf->accountant_email = $request->accountant_email;
        $copf->gst_no = $request->gst_no;
        // $copf->vat_no = $request->vat_no;


        $copf->delivery_date = $request->delivery_date;
        $copf->install_date = $request->install_date;
		$copf->taxes_gst = $request->tax_gst;
        $copf->applicable_gst = $request->applicable_gst;
        $copf->freight = $request->freight;
        $copf->other = $request->other;
        $copf->payment_terms = $request->payment_terms;
        $copf->copf_type = $request->copf_type ;
        $copf->period = $request->period;
        $copf->start_date = $request->start_date;
        $copf->end_date = $request->end_date;
        $copf->remarks = $request->remarks;
        $copf->terms_cond = $request->terms_cond;
		//accountant
        $copf->acc_nett_proc_cost = $request->acc_nett_proc_cost;
        $copf->acc_applicable_tax = $request->acc_applicable_tax;
        $copf->acc_freight = $request->acc_freight;
        $copf->acc_install_charge = $request->acc_install_charge;
        $copf->acc_credit_share = $request->acc_credit_share;
        $copf->acc_order_value = $request->acc_order_value;
        $copf->acc_cont_value = $request->acc_cont_value;
        $copf->status = 'In Review';
        $copf->updated_by = $user->id;
        $copf->save();

        foreach ($copf->items as  $value) {
            $value->delete();
        }

        for ($i=0; $i < count($request->product_items); $i++) {

            if ($request->product_items[$i] != null) {

                $test = new COPFItem();
                $test->copf_id = $copf->id;
                $test->product_items = $request->product_items[$i];
                $test->model = $request->model[$i];
                $test->make = $request->make[$i];
				$test->rate = $request->cost_per_unit[$i];
                $test->qty = $request->quantity[$i];
                $test->discount = $request->discount[$i];
				$test->amount = $request->total_cost[$i];
                $test->total = abs($request->total_cost[$i]);
	            $test->save();

            }

        }

        $managers = $user->employee->managers;
        $accountant = Employee::where('email','pvipl.accounts@powervision.net.in')->firstOrFail();
        $label = 'Updated';
        $message = 'COPF has been updated';
        Notification::send($managers->push($accountant), new NewCopfCreated($copf, $label, $message));
        DB::commit();

        return redirect()->route('COPF.index')->with('msg','Edited Successfully...');

    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function destroy($id)
    {
        $data = COPF::findorFail($id);
        $data->delete();
        return redirect()->route('COPF.index')->with('msg','Deleted Successfully...');
    }

    public function deleteCopfItem($id)
    {
        $item = COPFItem::where('id', $id)->first();
        $item->delete();
        return redirect()->back();
    }
    public function isManager($user){
        $isManager = $user->hasAnyRole(['Admin']);
        return $isManager;
    }
    public function exportCopf(){
        $x = 1;
        return Excel::download(new CopfExport($x), 'copf.xlsx');
    }
    public function changeStatus($id){
        $copf = COPF::findorFail($id);
        $copf->update(['status'=>'Approved']);
        return back()->with('msg','Copf status changed successfully...');
    }
    public function addAccount(Request $request){

        $user = Auth::user();
        $validator = Validator::make($request->all(), [
            'name'=>'required|unique:accounts',
            'phone' => 'nullable|numeric',
            'email' => 'nullable|email',
            'ship_zip'=> 'nullable|numeric',
            'bill_zip'=> 'nullable|numeric',
        ]);

        if ($validator->passes()) {

            $account = Account::create([
                'name' => $request->name,
                'phone' => $request->phone,
                // 'fax_no' => $request->fax_no,
                'email' => $request->email,
                // 'website' => $request->website,
                // 'type' => $request->type,
                // 'industry' => $request->industry,
                // 'no_of_emp' => $request->employees,
                // 'sales_turnover' => $request->sales_turnover,
                // 'desc' => $request->desc,
                'ship_addr' => $request->ship_addr,
                'ship_city' => $request->ship_city,
                'ship_state' => $request->ship_state,
                'ship_country' => $request->ship_country,
                'ship_zip' => $request->ship_zip,
                'bill_addr' => $request->bill_addr,
                'bill_city' => $request->bill_city,
                'bill_state' => $request->bill_state,
                'bill_country' => $request->bill_country,
                'bill_zip' => $request->bill_zip,
                'created_by' => $user->id,
            ]);
            return response(['success' => 'success'], 200);
        } else {
            return response()->json($validator->errors(),400);
        }
    }

    public function addOppt(Request $request){
        $user = Auth::user();
        $validator = Validator::make($request->all(), [
            'oppt_name' => 'required',
            'account_id' => 'required',
            'stage' => 'required',
            'amount' => 'nullable|numeric',
            'probability' => 'nullable|numeric',
            'type' => 'nullable',
            'closed_date' => 'nullable',
        ],[
            'oppt_name.required'=>'Opportunity name is required',
            'account_id.required'=>'Please select account name'
        ]);

        if ($validator->passes()) {

            $opportunities = Opportunities::create([
                'name' => $request->oppt_name,
                'account_id' => $request->account_id,
                'stage' => $request->stage,
                'amount' => $request->amount,
                'probability' => $request->probability,
                'type' => $request->type,
                'close_date' => $request->closed_date,
                'created_by' => $user->id,
            ]);
            return response(['success' => 'success'], 200);
        } else {
            return response()->json($validator->errors(),400);
        }
    }

    public function addContact(Request $request){
        $user = Auth::user();
        $validator = Validator::make($request->all(), [
            'salutation' => 'required',
            'first_name' => 'required',
            'middle_name'=>'nullable',
            'last_name' => 'nullable',
            'contact_account' => 'required',
            'title' => 'nullable',
            'department' => 'nullable',
            'email' => 'nullable|email',
            'mobile' => 'nullable|numeric',
            'description'=>'nullable'
        ]);
        if ($validator->passes()) {

            $contact = Contact::create([
                'salutation'=> $request->salutation,
                'first_name'=> $request->first_name,
                'middle_name'=> $request->middle_name,
                'last_name'=> $request->last_name,
                'account_id'=> $request->contact_account,
                'title'=> $request->title,
                'department'=> $request->department,
                'email_id'=> $request->email,
                'mobile'=> $request->mobile,
                'description'=> $request->descrption,
                'created_by'=> $user->id,
            ]);

            return response(['success' => 'success'], 200);
        } else {
            return response()->json($validator->errors(),400);
        }

    }

    public function copfFilter(Request $request){
        // return $request->all();

        $copfs = COPF::query();
        $user = Auth::user();
        $accountant = $user->hasPermissionTo('accountant');

        if (!$accountant) {
            $copfs->where('created_by',$user->id);
        }
        if ($request->salesPerson != null) {
            $copfs->where('created_by', $request->salesPerson);
        }
        if ($request->copfType != null) {
            $copfs->where('copf_type', $request->copfType);
        }
        if ($request->period != null) {
            // return $request->period;
            if ($request->period == 'today') {
                $copfs->whereDate('created_at', Carbon::today());
            } elseif ($request->period == 'yesterday') {
                $copfs->whereDate('created_at', Carbon::yesterday());
            } elseif ($request->period == 'week') {
                $copfs->whereDate('created_at', '>', Carbon::now()->startOfWeek())
                    ->whereDate('created_at', '<', Carbon::now()->endOfWeek());
            } elseif($request->period == 'month') {
                $copfs->whereMonth('created_at', date('m'))
                    ->whereYear('created_at', date('Y'));
            }else {
                if ($request->customDate != null) {
                    $copfs->whereDate('created_at', $request->customDate);
                }
            }
        }
        $copfs = $copfs->with(['account','opportunity','owner'])->orderBy('created_at', 'desc')->get();

        return view('COPF.filter_result', compact('copfs'));

    }

    public Function accountant($id){
        $copf = COPF::with('accountItems')->where('id',$id)->firstOrFail();

        return  view('COPF.accountant', compact('copf'));
    }

    public function accountantStore(Request $request, $id){
        // dd($id);
        $this->validate($request,[
            'product_items.*' => 'nullable',
            'cost_per_unit.*' => 'nullable|numeric',
            'quantity.*' => 'nullable|numeric',
            'total_cost.*' => 'nullable|numeric',

        ], [
            'product_items.0.required' => 'Please add item description',
            'cost_per_unit.0.required' => 'Please add item Cost Per Unit',
            'quantity.0.required' => 'Please add item Qty',
            'total_cost.0.required' => 'Please add item Total Cost
            ',
            'cost_per_unit.0.numeric' => 'Cost Per Unit must be numeric',
            'quantity.0.numeric' => 'item Qty must be numeric',
            'total_cost.0.numeric' => 'item Total Cost must be numeric
            ',
            'oppt_id.required' => 'Please Select Opportunity'
        ]);
        // dd($request->all());
        $user = Auth::user();
        $copf = COPF::with('accountItems')->where('id',$id)->firstOrFail();

        $copf->acc_nett_proc_cost = $request->acc_nett_proc_cost;
        $copf->acc_applicable_tax = $request->acc_applicable_tax;
        $copf->acc_freight = $request->acc_freight;
        $copf->acc_install_charge = $request->acc_install_charge;
        $copf->acc_credit_share = $request->acc_credit_share;
        $copf->acc_order_value = $request->acc_order_value;
        $copf->acc_cont_value = $request->acc_cont_value;
        $copf->status = $request->status;
        $copf->accountant_id = $user->id;
        $copf->save();

        if (count($copf->accountItems) > 0) {

            foreach ($copf->accountItems as  $value) {
                $value->delete();
            }
        }

        for ($i=0; $i < count($request->product_items); $i++) {

            if ($request->product_items[$i] != null) {

                $test = new COPFAccountItems();
                $test->copf_id = $copf->id;
                $test->item_name = $request->product_items[$i];
                $test->rate = $request->cost_per_unit[$i];
                $test->qty = $request->quantity[$i];
                $test->amount = $request->total_cost[$i];
                $test->save();
            }
        }

        return redirect('/COPF/'.$copf->id);
        // dd($request->all());
    }

    public function deleteCopfAccountItem($id){
        $item = COPFAccountItems::where('id', $id)->firstOrFail();
        $item->delete();
        return redirect()->back();
    }
}
