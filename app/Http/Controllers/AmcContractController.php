<?php

namespace App\Http\Controllers;

use App\AmcContract;
use App\ContractItems;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use PDF;

class AmcContractController extends Controller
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

            $contracts = AmcContract::with(['account', 'owner'])->orderBy('created_at', 'desc')->get();

        }else{

            $contracts = AmcContract::where('created_by',$user->id)->with(['account', 'owner'])->orderBy('created_at', 'desc')->get();
        }

        return view('contracts.index', compact('contracts'));
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create()
    {
        $user = Auth::user();
        // $qtn = Quotation::latest()->first();
        $contract = AmcContract::where('created_by', $user->id)->latest()->first();

        $lastRefNo = $contract->ref_no ?? 0000;

        $newRefNo = str_pad(substr($lastRefNo, -4) + 1, 4, 0, STR_PAD_LEFT);
        // dd($new_qtn);
        // PVIPL/PRI/JAN/2018-19/001
        $fname = $user->first_name;
        // dd($fname);
        $term = strtoupper(substr($fname, 0, 3));
        if ($fname == 'Poonam') {
            $term = 'PNM';
        }
        // dd($term);

        $date = Carbon::now();
        $refNo = 'PVIPL/' . $term . '/' . strtoupper($date->format('M')) . '/' . ($date->format('Y')) . '-' . ($date->format('y') + 1) . '/' . $newRefNo;

        return view('contracts.create', compact('refNo'));

    }

    /**
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function store(Request $request)
    {
        $this->validate($request,[
            'account_id'=> 'required',
            'product_items.*' => 'required',
            'cost_per_unit.*' => 'required|numeric',
            'quantity.*' => 'required|numeric',
            'total_cost.*' => 'required|numeric',
            'contract_start' => 'nullable|date',
            'contract_end' => 'nullable|date'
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

        $user = Auth::user();

        DB::beginTransaction();

        $contract = new AmcContract();
        $contract->ref_no = $request->ref_no;
        $contract->type = $request->type == 'comp' ? 'Comprehensive' : 'Non Comprehensive';
        $contract->location = $request->location;
        $contract->account_id = $request->account_id;
        $contract->terms_conditions = $request->terms_cond;
        $contract->own_auth_sign_name = $request->own_auth_sign_name;
        $contract->own_auth_sign_desn = $request->own_auth_sign_desn;
        $contract->own_auth_sign_mobile = $request->own_auth_sign_mobile;
        $contract->cust_auth_sign_name = $request->cust_auth_sign_name;
        $contract->cust_auth_sign_desn = $request->cust_auth_sign_desn;
        $contract->taxes = $request->taxes;
        $contract->payment = $request->payment;
        $contract->validity = $request->validity;
        $contract->contract_start = $request->contract_start;
        $contract->contract_end = $request->contract_end;
        $contract->status = 'In Review';
        $contract->created_by = $user->id;
        $contract->save();

        for ($i=0; $i < count($request->product_items); $i++) {
            if ($request->product_items[$i] != null) {

                $product = new ContractItems();
                $product->contract_id = $contract->id;
                $product->product_desc = $request->product_items[$i];
                $product->hsn = $request->hsn[$i];
                $product->rating = $request->rating[$i];
                $product->sr_no = $request->sr_no[$i];
                $product->rate = $request->cost_per_unit[$i];
                $product->qty = $request->quantity[$i];
                $product->amount = $request->total_cost[$i];
                $product->save();
            }

        }
        DB::commit();
        return redirect()->route('contracts.index')->with('msg','New AMC Contract created Successfully...');
    }

    /**
     * Display the specified resource.
     *
     * @param  \App\AmcContract  $amcContract
     * @return \Illuminate\Http\Response
     */
    public function show($id)
    {
        $contract = AmcContract::with(['account', 'owner', 'modefied_by', 'items'])->where('id', $id)->firstOrFail();

        return view('contracts.show', compact('contract'));
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param  \App\AmcContract  $amcContract
     * @return \Illuminate\Http\Response
     */
    public function edit($id)
    {
        $contract = AmcContract::with(['account', 'items'])->where('id', $id)->firstOrFail();
        return view('contracts.edit', compact('contract'));
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  \App\AmcContract  $amcContract
     * @return \Illuminate\Http\Response
     */
    public function update(Request $request, $id)
    {
        $this->validate($request,[
            // 'account_id'=> 'required',
            'product_items.*' => 'nullable',
            'cost_per_unit.*' => 'nullable|numeric',
            'quantity.*' => 'nullable|numeric',
            'total_cost.*' => 'nullable|numeric',
            'contract_start' => 'nullable|date',
            'contract_end' => 'nullable|date'
        ], [
            'cost_per_unit.*.numeric' => 'Cost Per Unit must be numeric',
            'quantity.*.numeric' => 'item Qty must be numeric',
            'total_cost.*.numeric' => 'item Total Cost must be numeric
            ',
        ]);

        $user = Auth::user();

        DB::beginTransaction();

        $contract = AmcContract::with('items')->where('id',$id)->firstOrFail();
        $contract->ref_no = $request->ref_no;
        $contract->type = $request->type == 'comp' ? 'Comprehensive' : 'Non Comprehensive';
        $contract->location = $request->location;
        $contract->account_id = $request->account_id;
        $contract->terms_conditions = $request->terms_cond;
        $contract->own_auth_sign_name = $request->own_auth_sign_name;
        $contract->own_auth_sign_desn = $request->own_auth_sign_desn;
        $contract->own_auth_sign_mobile = $request->own_auth_sign_mobile;
        $contract->cust_auth_sign_name = $request->cust_auth_sign_name;
        $contract->cust_auth_sign_desn = $request->cust_auth_sign_desn;
        $contract->taxes = $request->taxes;
        $contract->payment = $request->payment;
        $contract->validity = $request->validity;
        $contract->contract_start = $request->contract_start;
        $contract->contract_end = $request->contract_end;
        $contract->status = 'In Review';
        $contract->updated_by = $user->id;
        $contract->save();

        foreach ($contract->items as  $value) {
            $value->delete();
        }

        for ($i=0; $i < count($request->product_items); $i++) {
            if ($request->product_items[$i] != null) {

                $product = new ContractItems();
                $product->contract_id = $contract->id;
                $product->product_desc = $request->product_items[$i];
                $product->hsn = $request->hsn[$i];
                $product->rating = $request->rating[$i];
                $product->sr_no = $request->sr_no[$i];
                $product->rate = $request->cost_per_unit[$i];
                $product->qty = $request->quantity[$i];
                $product->amount = $request->total_cost[$i];
                $product->save();
            }

        }
        DB::commit();
        return redirect()->route('contracts.index')->with('msg','AMC Contract updated Successfully...');

    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  \App\AmcContract  $amcContract
     * @return \Illuminate\Http\Response
     */
    public function destroy($id)
    {
        $data = AmcContract::findorFail($id);
        $data->delete();
        return redirect()->route('contracts.index')->with('msg','Deleted Successfully...');
    }
    public function download($id)
    {
        $contract = AmcContract::with(['account', 'owner', 'items'])->where('id', $id)->firstOrFail();
        // return view('contracts.download', compact('contract'));
        $pdf = PDF::loadView('contracts.download', compact('contract'));
        return $pdf->stream('Contract.pdf');
    }

    public function deleteContractItem($id)
    {
        // dd($id);
        $contractItem = ContractItems::where('id', $id)->firstOrFail();
        $contractItem->delete();

        return redirect()->back();
    }
    public function changeStatus($id){
        $copf = AmcContract::findorFail($id);
        $copf->update(['status'=>'Approved']);
        return back()->with('msg','Contract status changed successfully...');
    }
    public function isManager($user){
        $isManager = $user->hasAnyRole(['Admin']);
        return $isManager;
    }
}
