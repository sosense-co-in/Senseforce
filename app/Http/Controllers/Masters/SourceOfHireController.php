<?php

namespace App\Http\Controllers\Masters;

use App\SourceOfHire;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Session;


class SourceOfHireController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        $sourceofhires = SourceOfHire::all();
        return view('masters.SourceofHire.index',compact('sourceofhires'));
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create()
    {
         return view('masters.SourceofHire.create');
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
        SourceOfHire::create($request->all() + ['created_by'=>$uid]);
        Session::flash('flash_message', 'Source Of Hire has been Created.!');

        // flash()->success('Souurce Of Hire has been Created.');
        return redirect()->route('sourceofhires.index');
    }

    /**
     * Display the specified resource.
     *
     * @param  \App\SourceOfHire  $sourceOfHire
     * @return \Illuminate\Http\Response
     */
    public function show(SourceOfHire $sourceOfHire)
    {
    
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param  \App\SourceOfHire  $sourceOfHire
     * @return \Illuminate\Http\Response
     */
    public function edit($id)
    {
        $sourceOfHire = SourceOfHire::findorFail($id);
        return view('masters.SourceofHire.edit',compact('sourceOfHire'));
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  \App\SourceOfHire  $sourceOfHire
     * @return \Illuminate\Http\Response
     */
    public function update(Request $request, $id)
    {
        $this->validate($request,[
            'name'=>'required|min:2',
            'description'=>''
        ]);
        $sourceOfHire = SourceOfHire::findorFail($id);

        $sourceOfHire->update($request->all() + ['updated_by'=>Auth::user()->id]);
        Session::flash('flash_message', 'Source Of Hire has been Updated.!');

        // flash()->success('Source Of Hire has been Updated.');
        return redirect()->route('sourceofhires.index');
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  \App\SourceOfHire  $sourceOfHire
     * @return \Illuminate\Http\Response
     */
    public function destroy($id)
    {
        $sourceOfHire = SourceOfHire::findorFail($id);
        
        $sourceOfHire->delete();
        Session::flash('flash_message', 'Source Of Hire has been Deleted.!');
        
        // flash()->success('Souurce Of Hire has been Deleted.');
        return redirect()->route('sourceofhires.index');
    }
}
