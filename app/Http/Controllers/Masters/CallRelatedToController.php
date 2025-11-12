<?php

namespace App\Http\Controllers\Masters;

use App\CallRelatedTo;
use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Session;

class CallRelatedToController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        $callsrelatedto=CallRelatedTo::all();
        return view('masters.callrelatedto.index',compact('callsrelatedto'));
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create()
    {
        return view('masters.callrelatedto.create');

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
        CallRelatedTo::create([
            'relatedTo'=>$request->name,
            'description'=>$request->description,
            'created_by'=>$uid
            ]);
        Session::flash('flash_message', 'Calls Related To has been Created.!');

        // flash()->success('Employee Status has been Created.');
        return redirect()->route('callrelatedto.index');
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
        $callrelatedto = CallRelatedTo::findOrFail($id);
        return view('masters.callrelatedto.edit',compact('callrelatedto'));
        //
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
        $callrelatedto = CallRelatedTo::findOrFail($id);
        $callrelatedto->update(['relatedTo'=>$request->name,
        'description'=>$request->description,'updated_by'=>Auth::user()->id]);
        Session::flash('flash_message', 'Calls Related To has been Updated.!');
        // flash()->success('Employee Status has been Updated.');
        return redirect()->route('callrelatedto.index');
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function destroy($id)
    {
        $callrelatedto = CallRelatedTo::findOrFail($id);
        $callrelatedto->delete();
        Session::flash('flash_message', 'Calls Related To has been Deleted.!');

        // flash()->success('Employee Status has been Deleted.');
        return redirect()->route('callrelatedto.index');
    }
}
