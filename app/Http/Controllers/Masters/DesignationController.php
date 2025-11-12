<?php

namespace App\Http\Controllers\Masters;

use App\Designation;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Session;




class DesignationController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
       $designations= Designation::all();
        return view('masters.designation.index',compact('designations'));
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create()
    {
        return view('masters.designation.create');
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
        Designation::create($request->all() + ['created_by'=>$uid]);
        Session::flash('flash_message', 'Designation has been Created.!');

        // flash()->success('Designation has been Created.');
        return redirect()->route('designations.index');
    }

    /**
     * Display the specified resource.
     *
     * @param  \App\Designation  $designation
     * @return \Illuminate\Http\Response
     */
    public function show(Designation $designation)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param  \App\Designation  $designation
     * @return \Illuminate\Http\Response
     */
    public function edit(Designation $designation)
    {
        return view('masters.designation.edit',compact('designation'));
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  \App\Designation  $designation
     * @return \Illuminate\Http\Response
     */
    public function update(Request $request, Designation $designation)
    {
         $this->validate($request,[
            'name'=>'required|min:2',
            'description'=>''
        ]);

        $designation->update($request->all() + ['updated_by'=>Auth::user()->id]);
        Session::flash('flash_message', 'Designation has been Updated.!');

        // flash()->success('Designation has been Updated.');
        return redirect()->route('designations.index');
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  \App\Designation  $designation
     * @return \Illuminate\Http\Response
     */
    public function destroy(Designation $designation)
    {
        DB::beginTransaction();
        try
        {
            $designation->delete(); 
            DB::commit();
            return redirect()->route('designations.index')->with('flash_message', 'Designation has been Deleted.!');
            // Session::flash('flash_message', 'Designation has been Deleted.!');
        }
        catch(\Exception $e)
        {
            DB::rollback();
            return redirect()->back()->with('flash_message', 'Something went wrong!');

        }
    }
}
