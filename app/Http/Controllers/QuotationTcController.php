<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Http\Controllers\Controller;

use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Session;
use App\QuotationTC;

class QuotationTcController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        $quotations=QuotationTC::all();
        return view('quotationtc.index',compact('quotations'));

    }

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create()
    {
        return view('quotationtc.create');
        //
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
            'name'=>'required|min:2',
            'description'=>'required'
        ]);
        // dd($request->all());
        $uid = Auth::user()->id;
        // dd($uid);
        QuotationTC::create($request->all() + ['created_by'=>$uid]);
        Session::flash('flash_message', 'Terms and Condition has been Created.!');

        // flash()->success('Employee Status has been Created.');
        return redirect()->route('quotationtc.index');
    }

    /**
     * Display the specified resource.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function show($id)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function edit($id)
    {
        $quotations = QuotationTC::findOrFail($id);
        return view('quotationtc.edit',compact('quotations'));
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
            'name'=>'required|min:2',
            'description'=>'required'
        ]);
        $quotations = QuotationTC::findOrFail($id);
        $quotations->update($request->all() + ['updated_by'=>Auth::user()->id]);
        Session::flash('flash_message', 'Terms and Condition has been Updated.!');
        // flash()->success('Employee Status has been Updated.');
        return redirect()->route('quotationtc.index');
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function destroy($id)
    {
        $quotations = QuotationTC::findOrFail($id);
        $quotations->delete();
        Session::flash('flash_message', 'Terms and Condition has been Deleted.!');

        // flash()->success('Employee Status has been Deleted.');
        return redirect()->route('quotationtc.index');
    }
}
