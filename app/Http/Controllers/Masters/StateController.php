<?php

namespace App\Http\Controllers\Masters;

use App\Country;
use App\State;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Session;


class StateController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {

        $states = State::all();
       // dd($states);
        return view('masters.State.index',compact('states'));
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create()
    {
        $countries = Country::pluck('name','id');
       // dd($countries);
        return view('masters.State.create',compact('countries'));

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
            'country'=>'required'
        ]);
       // dd($request->all());
        $uid = Auth::user()->id;
        // dd($uid);
        State::create([
            'name'=>$request->name,
            'fk_country_id'=>$request->country,
            'created_by'=>$uid,
        ]);
        Session::flash('flash_message', 'State has been Created.!');

        // flash()->success('State has been Created.');
        return redirect()->route('state.index');
    }

    /**
     * Display the specified resource.
     *
     * @param  \App\State  $state
     * @return \Illuminate\Http\Response
     */
    public function show(State $state)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param  \App\State  $state
     * @return \Illuminate\Http\Response
     */
    public function edit($id)
    {
        $state = State::findOrFail($id);
       // dd($state);
        $country = Country::pluck('name','id');
        return view('masters.State.edit',compact('state','country'));
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  \App\State  $state
     * @return \Illuminate\Http\Response
     */
    public function update(Request $request, $id)
    {
        $this->validate($request,[
            'name'=>'required|min:2',

        ]);
        $state = State::findOrFail($id);
        $state->update($request->all() + ['updated_by'=>Auth::user()->id]);
        Session::flash('flash_message', 'State has been Updated.!');

        // flash()->success('State has been Updated.');
        return redirect()->route('state.index');
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  \App\State  $state
     * @return \Illuminate\Http\Response
     */
    public function destroy($id)
    {
        $state = State::findOrFail($id);
        $state->delete();
        Session::flash('flash_message', 'State has been Deleted.!');

        // flash()->success('State has been Deleted.');
        return redirect()->route('state.index');
    }
}
