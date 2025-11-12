<?php

namespace App\Http\Controllers\Masters;

use App\Education;
use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Session;



class EducationController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        $educations = Education::all();
        return view('masters.education.index',compact('educations'));
        //
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create()
    {
         return view('masters.education.create');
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
        Education::create($request->all() + ['created_by'=>$uid]);
        Session::flash('flash_message', 'Education has been Created.!');

        // flash()->success('Education has been Created.');
        return redirect()->route('educations.index');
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
    public function edit( Education $education)
    {
        return view('masters.education.edit',compact('education'));
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function update(Request $request, Education $education)
    {
         $this->validate($request,[
            'name'=>'required|min:2',
            'description'=>''
        ]);

        $education->update($request->all() + ['updated_by'=>Auth::user()->id]);
        Session::flash('flash_message', 'Education has been Updated.!');

        // flash()->success('Education has been Updated.');
        return redirect()->route('educations.index');
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function destroy(Education $education)
    {
        $education->delete();
        Session::flash('flash_message', 'Education has been Deleted.!');
        
        // flash()->success('Education has been Deleted.');
        return redirect()->route('educations.index');
    }
}
