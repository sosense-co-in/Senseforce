<?php

namespace App\Http\Controllers;

use App\Customer;
use App\Mail\QuotationEmail;
use App\Notifications\NewQuotationGenerated;
use App\Quotation;
use App\User;
use App\QuotationEmail as AppQuotationEmail;
use App\QuotationItem;
use App\QuotationRevised;
use App\QuotationTC;
use App\BuybackItem;
use App\QuotationTCS;
use App\RevisedQtnItem;
use App\RevisedQtnTCS;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Mail\Mailer;
use Illuminate\Mail\Markdown;
use Notification;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\Validator;
use PDF;
use Illuminate\Support\Facades\Validator as FacadesValidator;

use Illuminate\Support\Facades\Crypt;
use Swift_Attachment;
use Swift_Message;
use Swift_MimePart;
use App\QuotationTemplate;
use Illuminate\Support\Facades\DB;

class QuotationController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index(Request $request)
    {
        // $qtn_no = Quotation::latest()->first()->quotation_no;
        // dd($qtn_no+1);
        $query = Quotation::with(['items','contact','account','template','revision']);

        if ($request->has('status') && $request->status !== null && $request->status !== '') {
            $query->where('status', $request->status);
        }

        if (Auth::user()->hasAnyRole(['Admin'])) {
            $quotations = $query->orderBy('created_at', 'desc')->get();
        } else {
            $quotations = $query->where('created_by', Auth::user()->id)->orderBy('created_at', 'desc')->get();
        }

        $users = User::select(['id', 'first_name', 'last_name'])
                ->whereHas('employee')->get();

        return view('quotation.index', compact('quotations','users'));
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
        $qtn = Quotation::where('created_by',$user->id)->latest()->first();

        $last_qtn = $qtn->quotation_no ?? 0000;

        $new_qtn = str_pad(substr($last_qtn, -4) + 1, 4, 0, STR_PAD_LEFT);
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
        $ref_no = 'PVIPL/'.$term.'/'.strtoupper($date->format('M')).'/'.($date->format('Y')).'-'.($date->format('y') + 1).'/'.$new_qtn;

        // dd($ref_no);
        $tc = QuotationTC::all();
        $emp = $user->employee;
        if (count($emp->templates) > 0) {
            # code...
            $templates = $emp->templates;
        } else {
            # code...
            $templates = QuotationTemplate::all();
        }

        return view('quotation.create', compact('tc', 'ref_no', 'templates'));
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */


    public function createRevised($id)
    {
        // return $id;
        $quotation = Quotation::where('id', $id)->with(['account','contact','oppt','user','tc','items'])->first();
        // dd($quotation->revision);
        $original_id = $quotation->id;
        $qtn_no = $quotation->quotation_no;
        $last_qtn = $qtn_no.'-R0';
        $first_revision = 1;
        if (count($quotation->revision) != 0) {
            $quotation = QuotationRevised::with(['account','contact','oppt','user','tc','items'])->latest()->first();
            // dd($quotation);
            $last_qtn = $quotation->quotation_no;
            $first_revision = 0;
        }

        $revision = str_pad(substr($last_qtn, -1) + 1, 1, 0, STR_PAD_LEFT);
        $ref_no = $qtn_no.'-R'.$revision;
        // dd($first_revsion);

        $revised = 1;
        $is_revised = 1;
        $tc = QuotationTC::all();
        return view('quotation.edit', compact('tc', 'ref_no', 'quotation', 'revised', 'original_id', 'first_revision','is_revised'));
    }
    public function store(Request $request)
    {
        $request->validate([
            'quotation_date'=>'required',
            'validity'=>'required|numeric',
            'subject'=>'required',
            'item_desc.*'=>'required',
            'cost_per_unit.*'=>'required|numeric',
            'quantity.*'=>'required|numeric',
            'total_cost.*'=>'required|numeric',
            'gst_rate.*' => 'required|numeric',
            'gst_amount.*' => 'required|numeric',
            'total_with_gst.*' => 'required|numeric',
            'buyback_item_desc.*' => 'nullable',
            'buyback_cost_per_unit.*' => 'nullable|numeric',
            'buyback_quantity.*' => 'nullable|numeric',
            'buyback_total_cost.*' => 'nullable|numeric',
            'buyback_gst_rate.*' => 'nullable|numeric',
            'buyback_gst_amount.*' => 'nullable|numeric',
            'buyback_total_with_gst.*' => 'nullable|numeric',
            'account_id'=>'required',
            'oppt_id'=>'required',
            'contact_id'=>'required',
            'status'=>'required'
        ], [
            'item_desc.0.required'=>'Please add item description',
            'cost_per_unit.0.required'=>'Please add item Cost Per Unit',
            'quantity.0.required'=>'Please add item Qty',
            'total_cost.0.required'=>'Please add item Total Cost
            ',
            'cost_per_unit.0.numeric'=>'Cost Per Unit must be numeric',
            'quantity.0.numeric'=>'item Qty must be numeric',
            'total_cost.0.numeric'=>'item Total Cost must be numeric
            ',
            'oppt_id.required'=>'Please Select Opportunity'

        ]);

        $customer_id = $request->customer;
        $user = Auth::user();
        //create quotation

        if ($request->is_revised == 0) {
            $qtn_date = $request->quotation_date;
			$quotation = Quotation::create([
                'subject'=>$request->subject,
                'quotation_no'=>$request->quotation_no,
                'date'=>$request->quotation_date,
                'validity'=>$request->validity,
                'note'=>$request->note,
                'expiry_date'=>Carbon::create($qtn_date)->addDays($request->validity)->format('Y-m-d'),
                'account_id'=>$request->account_id,
                'opportunity_id'=>$request->oppt_id,
                'contact_id'=>$request->contact_id,
                'status'=>$request->status,
                'template_id'=>$request->template,
                'created_by'=>$user->id,
            ]);

            if (is_array($request->item_desc)) {
                for ($i = 0; $i < count($request->item_desc); $i++) {
                    if ($request->item_desc[$i] != null) {
                        QuotationItem::create([
                            'quotation_id' => $quotation->id,
                            'item_desc' => $request->item_desc[$i],
                            'cost_per_unit' => $request->cost_per_unit[$i] ?? 0,
                            'qty' => $request->quantity[$i] ?? 0,
                            'total_cost' => $request->total_cost[$i] ?? 0,
                            'gst_rate' => $request->gst_rate[$i] ?? 0,
                            'gst_amount' => $request->gst_amount[$i] ?? 0,
                            'total_with_gst' => $request->total_with_gst[$i] ?? 0,
                        ]);
                    }
                }
            }

            if ($request->has('buyback_item_desc')) {
                foreach ($request->buyback_item_desc as $index => $desc) {
                    if ($desc !== null) {
                        BuybackItem::create([
                            'quotation_id' => $quotation->id,
                            'item_desc' => $desc,
                            'cost_per_unit' => $request->buyback_cost_per_unit[$index] ?? 0,
                            'qty' => $request->buyback_quantity[$index] ?? 0,
                            'total_cost' => $request->buyback_total_cost[$index] ?? 0,
                            'gst_rate' => $request->buyback_gst_rate[$index] ?? 0,
                            'gst_amount' => $request->buyback_gst_amount[$index] ?? 0,
                            'total_with_gst' => $request->buyback_total_with_gst[$index] ?? 0,
                        ]);
                    }
                }
            }

            if ($request->tc != null) {
                foreach ($request->tc as $value) {
                    $qtc = QuotationTC::find($value);

                    $test = QuotationTCS::create([
                        'quotation_id'=>$quotation->id,
                        'tc_name'=>$qtc->name,
                        'tc_desc'=>$qtc->description,
                        'tc_id'=>$qtc->id
                    ]);
                }
            }

            if ($request->newtc != null) {
            	for ($i = 0; $i < count($request->newtc); $i++) {
                    if ($request->newtc[$i] != null) {
                        $test = QuotationTCS::create([
                            'quotation_id' => $quotation->id,
                            'tc_desc' => $request->newtc[$i],
                        ]);
                    }
                }
            }

            if ($request->extra_tc != null) {
                $test = QuotationTCS::create([
                    'quotation_id' => $quotation->id,
                    'tc_desc' => $request->extra_tc,
                ]);
            }

            flash()->success('Quotation has been Created.');
            return redirect()->route('quotations.show', $quotation->id);
        } else {
            $quotation_rev = QuotationRevised::create([
                'subject'=>$request->subject,
                'quotation_no'=>$request->quotation_no,
                'quotation_id'=>$request->quotation_id,
                'date'=>$request->quotation_date,
                'validity'=>$request->validity,
                'note'=>$request->note,
                'template_id'=>$request->template,
                'account_id'=>$request->account_id,
                'opportunity_id'=>$request->oppt_id,
                'contact_id'=>$request->contact_id,
                'status'=>$request->status,
                'created_by'=>$user->id,
            ]);

            for ($i=0; $i < count($request->item_desc); $i++) {
                if ($request->item_desc[$i] != null) {
                    $test = RevisedQtnItem::create([
                        'quotation_id'=>$quotation_rev->id,
                        'item_desc'=>$request->item_desc[$i],
                        'cost_per_unit'=>$request->cost_per_unit[$i],
                        'qty'=>$request->quantity[$i],
                        'total_cost'=>$request->total_cost[$i],
                    ]);
                }
            }

            if ($request->tc != null) {
                foreach ($request->tc as $value) {
                    $qtc = QuotationTC::find($value);

                    $test = RevisedQtnTCS::create([
                        'quotation_id'=>$quotation_rev->id,
                        'tc_name'=>$qtc->name,
                        'tc_desc'=>$qtc->description,
                        'tc_id'=>$qtc->id
                    ]);
                }
            }

            if ($request->newtc != null) {
            	for ($i = 0; $i < count($request->newtc); $i++) {
                    if ($request->newtc[$i] != null) {
                        $test = RevisedQtnTCS::create([
                            'quotation_id' => $quotation_rev->id,
                            'tc_desc' => $request->newtc[$i],
                            'tc_id' => $request->id
                        ]);
                    }
                }
            }

            flash()->success('Revised Quotation has been Created.');
            return redirect()->route('revision.show', $quotation_rev->id);
        }
    }

    /**
     * Display the specified resource.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function show($id)
    {
        $quotation = Quotation::with(['items', 'buyback_items', 'account', 'contact', 'user', 'template', 'tc', 'revision'])->findOrFail($id);

        // Ensure buyback_items is not null
        if (!isset($quotation->buyback_items)) {
            $quotation->buyback_items = collect();
        }

        return view('quotation.view', compact('quotation'));
    }

    public function showRevised($id)
    {
        $quotation = QuotationRevised::where('id', $id)->with(['account','contact','oppt','user','tc','items','template'])->first();
        $is_revised = 1;
        // dd($quotation);
        return view('quotation.view', compact('quotation', 'is_revised'));
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function edit($id)
    {
        $tc = QuotationTC::all();
        $quotation = Quotation::where('id', $id)->with(['account','contact','oppt','user','tc','items'])->first();
        // dd($tc,$quo);
        $revised = 0;
        $is_revised = 0;
        return view('quotation.edit', compact('tc', 'quotation','revised','is_revised'));
    }
    public function editRevised($id)
    {
        $tc = QuotationTC::all();
        $quotation = QuotationRevised::where('id', $id)->with(['account','contact','oppt','user','tc','items'])->first();
        // dd($tc,$quo);
        $is_revised = 1;
        $revised = 1;
        $for_update = 1;
        return view('quotation.edit', compact('tc', 'quotation', 'is_revised','revised','for_update'));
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
        'quotation_date' => 'required',
        'validity' => 'required|numeric',
        'subject' => 'required',
        'item_desc.*' => 'nullable',
        'cost_per_unit.*' => 'nullable|numeric',
        'quantity.*' => 'nullable|numeric',
        'total_cost.*' => 'nullable|numeric',
        'gst_rate.*' => 'nullable|numeric',
        'gst_amount.*' => 'nullable|numeric',
        'total_with_gst.*' => 'nullable|numeric',
        'buyback_item_desc.*' => 'nullable',
        'buyback_cost_per_unit.*' => 'nullable|numeric',
        'buyback_quantity.*' => 'nullable|numeric',
        'buyback_total_cost.*' => 'nullable|numeric',
        'buyback_gst_rate.*' => 'nullable|numeric',
        'buyback_gst_amount.*' => 'nullable|numeric',
        'buyback_total_with_gst.*' => 'nullable|numeric',
        'account_id' => 'required',
        'oppt_id' => 'required',
        'contact_id' => 'required',
        'status' => 'required'
    ], [
        'item_desc.0.required' => 'Please add item description',
        'cost_per_unit.0.required' => 'Please add item Cost Per Unit',
        'quantity.0.required' => 'Please add item Qty',
        'total_cost.0.required' => 'Please add item Total Cost',
        'cost_per_unit.0.numeric' => 'Cost Per Unit must be numeric',
        'quantity.0.numeric' => 'item Qty must be numeric',
        'total_cost.0.numeric' => 'item Total Cost must be numeric',
        'oppt_id.required' => 'Please Select Opportunity'
    ]);

    $user = Auth::user();

    if ($request->is_revised == 0) {
        $quotation = Quotation::where('id', $id)->first();
        $items = QuotationItem::where('quotation_id', $quotation->id)->get();

        if (count($items) == 0) {
            $request->validate([
                'item_desc.*' => 'required',
                'cost_per_unit.*' => 'required|numeric',
                'quantity.*' => 'required|numeric',
                'total_cost.*' => 'required|numeric',
                'gst_rate.*' => 'required|numeric',
                'gst_amount.*' => 'required|numeric',
                'total_with_gst.*' => 'required|numeric',
            ], [
                'item_desc.0.required' => 'Please add item description',
                'cost_per_unit.0.required' => 'Please add item Cost Per Unit',
                'quantity.0.required' => 'Please add item Qty',
                'total_cost.0.required' => 'Please add item Total Cost',
                'gst_rate.0.required' => 'Please add GST Rate',
                'gst_amount.0.required' => 'Please add GST Amount',
                'total_with_gst.0.required' => 'Please add Total with GST',
            ]);
        }

        $qtn_date = $request->quotation_date;
        $quotation->update([
            'subject' => $request->subject,
            'quotation_no' => $request->quotation_no,
            'date' => $request->quotation_date,
            'validity' => $request->validity,
            'note' => $request->note,
            'expiry_date' => Carbon::create($qtn_date)->addDays($request->validity)->format('Y-m-d'),
            'account_id' => $request->account_id,
            'opportunity_id' => $request->oppt_id,
            'contact_id' => $request->contact_id,
            'status' => $request->status,
            'template_id' => $request->template,
            'updated_by' => $user->id,
        ]);

        // Delete existing items
        QuotationItem::where('quotation_id', $quotation->id)->delete();
        BuybackItem::where('quotation_id', $quotation->id)->delete();

        // Add new items
        if (is_array($request->item_desc)) {
            for ($i = 0; $i < count($request->item_desc); $i++) {
                if ($request->item_desc[$i] != null) {
                    QuotationItem::create([
                        'quotation_id' => $quotation->id,
                        'item_desc' => $request->item_desc[$i],
                        'cost_per_unit' => $request->cost_per_unit[$i] ?? 0,
                        'qty' => $request->quantity[$i] ?? 0,
                        'total_cost' => $request->total_cost[$i] ?? 0,
                        'gst_rate' => $request->gst_rate[$i] ?? 0,
                        'gst_amount' => $request->gst_amount[$i] ?? 0,
                        'total_with_gst' => $request->total_with_gst[$i] ?? 0,
                    ]);
                }
            }
        }

        // Handle buyback items
        if ($request->has('buyback_item_desc')) {
            foreach ($request->buyback_item_desc as $index => $desc) {
                if ($desc !== null) {
                    BuybackItem::create([
                        'quotation_id' => $quotation->id,
                        'item_desc' => $desc,
                        'cost_per_unit' => $request->buyback_cost_per_unit[$index] ?? 0,
                        'qty' => $request->buyback_quantity[$index] ?? 0,
                        'total_cost' => $request->buyback_total_cost[$index] ?? 0,
                        'gst_rate' => $request->buyback_gst_rate[$index] ?? 0,
                        'gst_amount' => $request->buyback_gst_amount[$index] ?? 0,
                        'total_with_gst' => $request->buyback_total_with_gst[$index] ?? 0,
                    ]);
                }
            }
        }

        // Handle terms and conditions
        QuotationTCS::where('quotation_id', $quotation->id)->delete();

        if ($request->tc != null) {
            foreach ($request->tc as $value) {
                $qtc = QuotationTC::find($value);
                QuotationTCS::create([
                    'quotation_id' => $quotation->id,
                    'tc_name' => $qtc->name,
                    'tc_desc' => $qtc->description,
                    'tc_id' => $qtc->id
                ]);
            }
        }

        if ($request->newtc != null) {
            for ($i = 0; $i < count($request->newtc); $i++) {
                if ($request->newtc[$i] != null) {
                    QuotationTCS::create([
                        'quotation_id' => $quotation->id,
                        'tc_desc' => $request->newtc[$i],
                    ]);
                }
            }
        }

        if ($request->extra_tc != null) {
            QuotationTCS::create([
                'quotation_id' => $quotation->id,
                'tc_desc' => $request->extra_tc,
            ]);
        }

        flash()->success('Quotation has been Updated.');
        return redirect()->route('quotations.show', $quotation->id);
    } else {
        // Revised quotation update
        $quotation = QuotationRevised::where('id', $id)->first();
        $items = RevisedQtnItem::where('quotation_id', $quotation->id)->get();

        if (count($items) == 0) {
            $request->validate([
                'item_desc.*' => 'required',
                'cost_per_unit.*' => 'required|numeric',
                'quantity.*' => 'required|numeric',
                'total_cost.*' => 'required|numeric',
            ], [
                'item_desc.0.required' => 'Please add item description',
                'cost_per_unit.0.required' => 'Please add item Cost Per Unit',
                'quantity.0.required' => 'Please add item Qty',
                'total_cost.0.required' => 'Please add item Total Cost',
            ]);
        }

        $quotation->update([
            'subject' => $request->subject,
            'quotation_no' => $request->quotation_no,
            'date' => $request->quotation_date,
            'validity' => $request->validity,
            'note' => $request->note,
            'account_id' => $request->account_id,
            'opportunity_id' => $request->oppt_id,
            'contact_id' => $request->contact_id,
            'status' => $request->status,
            'template_id' => $request->template,
            'updated_by' => $user->id,
        ]);

        // Delete existing items
        RevisedQtnItem::where('quotation_id', $quotation->id)->delete();

        // Add new items
        for ($i = 0; $i < count($request->item_desc); $i++) {
            if ($request->item_desc[$i] != null) {
                RevisedQtnItem::create([
                    'quotation_id' => $quotation->id,
                    'item_desc' => $request->item_desc[$i],
                    'cost_per_unit' => $request->cost_per_unit[$i],
                    'qty' => $request->quantity[$i],
                    'total_cost' => $request->total_cost[$i],
                ]);
            }
        }

        // Handle terms and conditions
        RevisedQtnTCS::where('quotation_id', $quotation->id)->delete();

        if ($request->tc != null) {
            foreach ($request->tc as $value) {
                $qtc = QuotationTC::find($value);
                RevisedQtnTCS::create([
                    'quotation_id' => $quotation->id,
                    'tc_name' => $qtc->name,
                    'tc_desc' => $qtc->description,
                    'tc_id' => $qtc->id
                ]);
            }
        }

        if ($request->newtc != null) {
            for ($i = 0; $i < count($request->newtc); $i++) {
                if ($request->newtc[$i] != null) {
                    RevisedQtnTCS::create([
                        'quotation_id' => $quotation->id,
                        'tc_desc' => $request->newtc[$i],
                        'tc_id' => $request->id
                    ]);
                }
            }
        }

        flash()->success('Revised Quotation has been Updated.');
        return redirect()->route('revision.show', $quotation->id);
    }
}

    /**
     * Remove the specified resource from storage.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function destroy($id)
    {
        // dd($id);
        try {
            DB::beginTransaction();

            $qtn = Quotation::where('id', $id)->first();
            $qtn->delete();
            // dd($qtn);

            DB::commit();
            flash()->success('Quotation has been Deleted.');
            return redirect('/quotations');

        } catch (\Exception $ex) {
            DB::rollback();
            flash()->success('something went wrong....');
            // dd($ex);
            return back();
        }
    }
	public function destroyRevised($id)
    {
        // dd($id);
        try {
            DB::beginTransaction();

            $qtn = QuotationRevised::where('id', $id)->first();
            $qtn->delete();
            // dd($qtn);

            DB::commit();
            flash()->success('Quotation has been Deleted.');
            return redirect('/quotations');

        } catch (\Exception $ex) {
            DB::rollback();
            flash()->success('something went wrong....');
            // dd($ex);
            return back();
        }


    }
    public function deleteQtnItem($id)
    {
        $item = QuotationItem::where('id', $id)->first();
        $item->delete();
        return redirect()->back();
    }
    public function deleteRevisedQtnItem($id)
    {
        $item = RevisedQtnItem::where('id', $id)->first();
        $item->delete();
        return redirect()->back();
    }
    public function download($id)
    {
        $quotation = Quotation::where('id', $id)->with(['account','contact','user','tc','items'])->first();
        // return view('quotation.download', compact('quotation'));
        $pdf = PDF::loadView('quotation.download', compact('quotation'));
        return $pdf->stream('quotation.pdf');
    }
    public function downloadRevised($id)
    {
        $quotation = QuotationRevised::where('id', $id)->with(['account','contact','user','tc','items'])->first();
        // return view('quotation.download', compact('quotation'));
        $pdf = PDF::loadView('quotation.download', compact('quotation'));
        return $pdf->stream('quotation.pdf');
    }

    public function getQuotationDetails(Request $request)
    {
        $validator = FacadesValidator::make($request->all(), [
            'id'=>'required',
            'is_revised'=>'required'
        ]);

        $id = $request->id;
        $is_revised = $request->is_revised;

        if ($validator->passes()) {

            if ($is_revised == 1) {
                $quotation = QuotationRevised::where('id', $id)->with(['contact'])->first();
            } else {
                $quotation = Quotation::where('id', $id)->with(['contact'])->first();
            }

            // return $quotation;
            $data = [
                'quotation_id' => $quotation->id,
                'quotation_no' => $quotation->quotation_no,
                'customer_id' => $quotation->contact['id'],
                'customer_email'=> $quotation->contact['email_id'],
                'is_revised'=>$is_revised
            ];
            return $data;
        }


        return response()->json(['error'=>$validator->errors()->all()]);

    }

    public function getQuotations(Request $request)
    {
        $accountId = $request->cust_id;
        $uid = Auth::user()->id;
        $quotations = Quotation::where('account_id', $accountId)->where('created_by', $uid)->get();
        return $quotations;
    }

    public function getRevisedQuotations(Request $request)
    {
        // $cust_id = $request->cust_id;
        $qtn_id = $request->qtn_id;
        $uid = Auth::user()->id;
        $quotations = QuotationRevised::where('quotation_id', $qtn_id)->where('created_by', $uid)->get();
        return $quotations;
    }
	public function changeStatus(Request $request)
    {
        if ($request->isRevised) {
            $quotation = QuotationRevised::where('quotation_id', $request->id)->firstOrFail();
        } else {
            $quotation = Quotation::where('id', $request->id)->firstOrFail();
        }

        $quotation->update(['status'=>$request->status]);

        return response(['success'=>'success'],200);
    }

     public function send(Request $request)
    {
        $id = $request->id;
        $subject = $request->subject;
        $message = $request->message;
        $cc = $request->cc;
        $bcc = $request->bcc;
        $uid = Auth::user()->id;
        $is_revised = $request->is_revised;
        $to = $request->to;
        // dd($request->id);
        // return $request->all();

        try {
            if ($is_revised == 1) {
                $quotation = QuotationRevised::where('id', $id)
                    ->with(['account', 'contact', 'user', 'tc', 'items', 'template'])
                    ->first();
            } else {
                $quotation = Quotation::where('id', $id)
                    ->with(['account', 'contact', 'user', 'tc', 'items', 'template'])
                    ->first();
            }

            $pdf = PDF::loadView('quotation.download', compact('quotation'));
            $invoice = $pdf->output();
            // return $quotation;
            if (Auth::user()->emailConfig != null) {
                // return 'sdf';
                $user = Auth::user()->emailConfig;
                $password = Crypt::decrypt($user->password);

                $configuration = [
                    'smtp_host' => $user->host,
                    'smtp_port' => $user->port,
                    'smtp_username' => $user->username,
                    'smtp_password' => $password,
                    'smtp_encryption' => $user->encryption,

                    'from_email' => $user->username,
                    'from_name' => $user->first_name,
                ];
                // dd($configuration);
                // return $configuration;
                $mailer = app()->makeWith('user.mailer', $configuration);

                $mailer
                    ->to($to)
                    ->cc($cc ?? ['devanand.k@powervision.net.in'])
                    ->bcc($bcc ?? [])
                    ->send(new QuotationEmail($invoice, $message, $subject));

                $msg = new Swift_Message();
                $attach = new Swift_Attachment($invoice, 'quotation.pdf', 'application/pdf');

                // $body->renderText('emails.quotations',$message);
                $msg->setSubject($subject)
                    ->setFrom([$user->username => $user->first_name])
                    ->setTo([$to])
                    ->setCc($cc ?? [])
                    ->setBcc($bcc ?? [])
                    ->setBody($message, 'text/html')
                    ->attach($attach);

                //check if its powervision.net.in or powervision.co.in
                $mailType = substr($user->username, strpos($user->username, '@') + 1);

                // Only try to save to Sent folder if imap_open exists
                if (function_exists('imap_open')) {
                    try {
                        // Set mailbox based on email domain
                        $mailType = substr($user->username, strpos($user->username, '@') + 1);
                        if ($mailType == 'powervision.co.in') {
                            $mailbox = "{mail.powervision.co.in/imap/ssl/novalidate-cert}";
                            $sentFolder = "INBOX.Sent";
                        } else {
                            $mailbox = "{imap.asia.secureserver.net/imap/ssl/novalidate-cert}";
                            $sentFolder = "Sent Items";
                        }

                        // Connect to IMAP server
                        $stream = imap_open($mailbox, $user->username, $password, null, 1, ['DISABLE_AUTHENTICATOR' => 'GSSAPI']);

                        if (!$stream) {
                            throw new \Exception('IMAP connection failed: ' . imap_last_error());
                        }

                        // Save message to Sent folder
                        $result = imap_append($stream, $mailbox . $sentFolder, $msg->toString(), '\\Seen');

                        if (!$result) {
                            throw new \Exception('Failed to save to Sent folder: ' . imap_last_error());
                        }

                        imap_close($stream);
                    } catch (\Exception $e) {
                        // Log the error for debugging
                        \Log::error('IMAP Error: ' . $e->getMessage());
                        // You might want to continue even if saving to Sent folder fails
                    }
                } else {
                    // IMAP extension not enabled, skip saving to Sent folder
                    \Log::warning('IMAP extension not enabled. Skipping saving email to Sent folder.');
                }

                AppQuotationEmail::create([
                    'to' => $to,
                    'cc' => implode(',', $cc ?? []),
                    'bcc' => implode(',', $bcc ?? []),
                    'quotation_no' => $quotation->quotation_no,
                    'subject' => $subject,
                    'message' => $message,
                    'cust_id' => $quotation->account['id'],
                    'quotation_id' => $is_revised == 1 ? null : $quotation->id,
                    'revised_quotation_id' => $is_revised == 1 ? $quotation->id : null,
                    'created_by' => $uid,
                ]);

                $data = ['message' => 'success'];
                return response()->json($data, 200);
            } else {
                $data = ['err' => 'success'];
                return response()->json($data, 200);
            }
        } catch (Exception $ex) {
            $data = ['message' => $ex];

            return response()->json($data, 200);
        }
    }

protected function saveToSentFolder($user, $password, $message)
{
    $mailType = substr($user->username, strpos($user->username, "@") + 1);

    if (!function_exists('imap_open')) {
        \Log::error('IMAP extension is not enabled. Unable to save email to Sent folder.');
        return false;
    }

    try {
        if ($mailType == 'powervision.co.in') {
            $stream = imap_open(
                "{mail.powervision.co.in/imap/ssl/novalidate-cert}",
                $user->username,
                $password,
                null,
                1,
                ['DISABLE_AUTHENTICATOR' => 'GSSAPI']
            );
            imap_append($stream, "{mail.powervision.co.in/imap/ssl/novalidate-cert}INBOX.Sent", $message->toString() . "\r\n", "\\Seen");
            imap_close($stream);
        } else {
            $stream = imap_open(
                "{imap.asia.secureserver.net/imap/ssl/novalidate-cert}",
                $user->username,
                $password,
                null,
                1,
                ['DISABLE_AUTHENTICATOR' => 'GSSAPI']
            );
            imap_append($stream, "{imap.asia.secureserver.net/imap/ssl/novalidate-cert}Sent Items", $message->toString() . "\r\n", "\\Seen");
            imap_close($stream);
        }
        return true;
    } catch (Exception $e) {
        \Log::error('IMAP error: ' . $e->getMessage());
        return false;
    }
}


    public function updateTc()
    {
        $id = $_GET['id'];
        $val = $_GET['val'];
        // return $val;
        $qtn = QuotationTC::find($id);
        $qtn->update([
            'description'=>$val,
        ]);
        return response()->json($qtn, 200);
    }

    public function quotationFilter(Request $request)
    {
        $quotations = Quotation::query();
        $user = Auth::user();

        if($request->salesPerson != null)
        {
            $quotations->where('created_by', $request->salesPerson);
        }
        if($request->status != null)
        {
            $quotations->where('status',$request->status);
        }
        if($request->period != null)
        {
            if($request->period == 'today'){
                $quotations->whereDate('date', Carbon::today()->format('Y-m-d'));
              //  dd($quotations);
            }
            elseif($request->period == 'yesterday'){
                $quotations->whereDate('date', Carbon::yesterday()->format('Y-m-d'));
            }
            elseif($request->period == 'week'){
                $quotations->whereDate('date', '>', Carbon::now()->startOfWeek()->format('Y-m-d'))
                           ->whereDate('date', '<', Carbon::now()->endOfWeek()->format('Y-m-d'));
            }
            elseif($request->period == 'month'){
                $quotations->whereMonth('date', date('m'))
                           ->whereYear('date', date('Y'));
            }else {
                if ($request->customDate != null) {
                    $quotations->whereDate('date', $request->customDate);
                }
            }


        }

        if(Auth::user()->hasAnyRole(['Admin' , 'Manager'])){
            $quotations = $quotations->with(['account','contact', 'template', 'revision'])->orderBy('created_at', 'desc')->get();
        }
        else{
            $quotations = $quotations->where('created_by' , Auth::user()->id)->with(['account','contact', 'template', 'revision'])->orderBy('created_at', 'desc')->get();
        }

        return view('quotation.filter_result', compact('quotations'));


    }
}
