<?php

namespace App\Http\Controllers\Masters;

use App\LineOfBusiness;
use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Session;



class LineOfBusinessController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        $lineofbusiness = LineOfBusiness::all();
        return view('masters.LineofBusiness.index', compact('lineofbusiness'));
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create()
    {
        return view('masters.LineofBusiness.create');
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
            'description'=>''
        ]);
        // dd($request->all());
        $uid = Auth::user()->id;
        // dd($uid);
        LineOfBusiness::create($request->all() + ['created_by'=>$uid]);
        Session::flash('flash_message', 'Line oF Business has been Created.!');

        // flash()->success('Line oF Business has been Created.');
        return redirect()->route('lineofbusiness.index');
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
    public function edit( LineOfBusiness $lineofbusiness)
    {
        return view('masters.LineofBusiness.edit',compact('lineofbusiness'));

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
            'description'=>''
        ]);
        $lineofbusiness= LineOfBusiness::findorFail($id);


        $lineofbusiness->update($request->all() + ['updated_by'=>Auth::user()->id]);
        Session::flash('flash_message', 'Line oF Business has been Updated.!');

        // flash()->success('Line of Business has been Updated.');
        return redirect()->route('lineofbusiness.index');
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function destroy( LineOfBusiness $lineofbusiness)
    {
        $lineofbusiness->delete();
        Session::flash('flash_message', 'Line oF Business has been Deleted.!');

        // flash()->success('Line of business has been Deleted.');
        return redirect()->route('lineofbusiness.index');
    }
}
