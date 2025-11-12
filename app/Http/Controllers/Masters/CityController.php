<?php

namespace App\Http\Controllers\Masters;
use App\State;
use App\City;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Session;


class CityController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        $cities = City::all();
        // dd($states);
         return view('masters.city.index',compact('cities'));
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create()
    {
        $state = State::pluck('name','id');
       // dd($countries);
        return view('masters.city.create',compact('state'));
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
            'state'=>'required'
        ]);
       // dd($request->all());
        $uid = Auth::user()->id;
        // dd($uid);
        City::create([
            'name'=>$request->name,
            'fk_state_code'=>$request->state,
            'created_by'=>$uid,
        ]);
        Session::flash('flash_message', 'City has been Created.!');

        // flash()->success('City has been Created.');
        return redirect()->route('city.index');
    }

    /**
     * Display the specified resource.
     *
     * @param  \App\City  $city
     * @return \Illuminate\Http\Response
     */
    public function show(City $city)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param  \App\City  $city
     * @return \Illuminate\Http\Response
     */
    public function edit($id)
    {
        $city = City::findOrFail($id);
        $state = State::pluck('name','id');
        return view('masters.city.edit',compact('city','state'));
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  \App\City  $city
     * @return \Illuminate\Http\Response
     */
    public function update(Request $request, $id)
    {
        $this->validate($request,[
            'name'=>'required|min:2',

        ]);
        $city = City::findOrFail($id);
        $city->update($request->all() + ['updated_by'=>Auth::user()->id]);
        Session::flash('flash_message', 'City has been Updated.!');

        // flash()->success('City has been Updated.');
        return redirect()->route('city.index');
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  \App\City  $city
     * @return \Illuminate\Http\Response
     */
    public function destroy($id)
    {
        $city = City::findOrFail($id);
        $city->delete();
        Session::flash('flash_message', 'City has been Deleted.!');

        // flash()->success('City has been Deleted.');
        return redirect()->route('city.index');
    }
}
