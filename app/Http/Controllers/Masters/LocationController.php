<?php

namespace App\Http\Controllers\Masters;

use App\Location;
use App\City;
use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Session;

class LocationController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        $locations = Location::all();
        return view('masters.Location.index',compact('locations'));
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create()
    {
        $city = City::pluck('name','id');
        return view('masters.Location.create',compact('city'));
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

        ]);
        // dd($request->all());
        $uid = Auth::user()->id;
        // dd($uid);
        Location::create([
            'name'=>$request->name,
            'fk_city_id'=>$request->city,
            'created_by'=>$uid,
        ]);
        Session::flash('flash_message', 'Location has been Created.!');

        // flash()->success('Location has been Created.');
        return redirect()->route('location.index');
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
        $location = Location::findOrFail($id);
        $city = City::pluck('name','id');
        return view('masters.Location.edit',compact('location','city'));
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

        ]);
        $location = Location::findOrFail($id);
        // $city = City::findorFail($id);

        $location->update($request->all() + ['updated_by'=>Auth::user()->id]);
        Session::flash('flash_message', 'Location has been Updated.!');

        // dd($location);
        // $city->update($request->all());
        // flash()->success('Location has been Updated.');
        return redirect()->route('location.index');
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function destroy($id)
    {
        $location = Location::findOrFail($id);
        $location->delete();
        Session::flash('flash_message', 'Location has been Deleted.!');

        // flash()->success('Location has been Deleted.');
        return redirect()->route('Location.index');
    }
}
