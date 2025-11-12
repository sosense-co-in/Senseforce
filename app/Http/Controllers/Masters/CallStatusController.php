<?php

namespace App\Http\Controllers\Masters;

use App\CallStatus;
use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Session;


class CallStatusController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        $callstatuses=CallStatus::all();
        return view('masters.callstatus.index',compact('callstatuses'));
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create()
    {
        return view('masters.callstatus.create');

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
        CallStatus::create([
            'callStatus'=>$request->name,
            'description'=>$request->description,
            'created_by'=>$uid]);
        Session::flash('flash_message', 'Call Status has been Created.!');

        // flash()->success('Employee Status has been Created.');
        return redirect()->route('callstatus.index');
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
        $callstatus = CallStatus::findOrFail($id);
        return view('masters.callstatus.edit',compact('callstatus'));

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
        $callstatus = CallStatus::findOrFail($id);
        $callstatus->update([
            'callStatus'=>$request->name,
            'description'=>$request->description,
            'updated_by'=>Auth::user()->id
            ]);
        Session::flash('flash_message', 'Call Status has been Updated.!');
        // flash()->success('Employee Status has been Updated.');
        return redirect()->route('callstatus.index');
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function destroy($id)
    {
        $callstatus = CallStatus::findOrFail($id);
        $callstatus->delete();
        Session::flash('flash_message', 'Call Status has been Deleted.!');

        // flash()->success('Employee Status has been Deleted.');
        return redirect()->route('callstatus.index');
    }
}
