<?php

namespace App\Http\Controllers\Masters;

use App\HolidayType;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Session;


class HolidayTypeController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        $holidaytypes = HolidayType::all();
        return view('masters.holidaytype.index',compact('holidaytypes'));
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create()
    {
        return view('masters.holidaytype.create');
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
        HolidayType::create($request->all() + ['created_by'=>$uid]);
        Session::flash('flash_message', 'Holiday Type has been Created.!');

        // flash()->success('Holiday Type has been Created.');
        return redirect()->route('holidaytype.index');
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
        $holidaytype = HolidayType::findOrFail($id);
        return view('masters.holidaytype.edit',compact('holidaytype'));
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
        $holidaytype = HolidayType::findOrFail($id);
        $holidaytype->update($request->all() + ['updated_by'=>Auth::user()->id]);
        Session::flash('flash_message', 'Holiday Type has been Updated.!');

        // flash()->success('Holiday Type has been Updated.');
        return redirect()->route('holidaytype.index');
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function destroy($id)
    {
        $holidaytype = HolidayType::findOrFail($id);
        $holidaytype->delete();
        Session::flash('flash_message', 'Holiday Type has been Deleted.!');

        // flash()->success('Holiday Type has been Deleted.');
        return redirect()->route('holidaytype.index');
    }
}
