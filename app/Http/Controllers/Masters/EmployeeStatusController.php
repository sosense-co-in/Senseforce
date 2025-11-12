<?php

namespace App\Http\Controllers\Masters;

use App\EmployeeStatus;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Session;


class EmployeeStatusController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        $empstatuses = EmployeeStatus::all();
        return view('masters.EmployeeStatus.index',compact('empstatuses'));
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create()
    {
        return view('masters.EmployeeStatus.create');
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
        EmployeeStatus::create($request->all() + ['created_by'=>$uid]);
        Session::flash('flash_message', 'Employee Status has been Created.!');

        // flash()->success('Employee Status has been Created.');
        return redirect()->route('empstatus.index');
    }

    /**
     * Display the specified resource.
     *
     * @param  \App\EmployeeStatus  $employeeStatus
     * @return \Illuminate\Http\Response
     */
    public function show(EmployeeStatus $employeeStatus)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param  \App\EmployeeStatus  $employeeStatus
     * @return \Illuminate\Http\Response
     */
    public function edit($id)
    {
        $employeeStatus = EmployeeStatus::findOrFail($id);
        return view('masters.EmployeeStatus.edit',compact('employeeStatus'));
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  \App\EmployeeStatus  $employeeStatus
     * @return \Illuminate\Http\Response
     */
    public function update(Request $request,$id)
    {
       // dd($request->all());
        $this->validate($request,[
            'name'=>'required|min:2',
            'description'=>''
        ]);
        $employeeStatus = EmployeeStatus::findOrFail($id);
        $employeeStatus->update($request->all() + ['updated_by'=>Auth::user()->id]);
        Session::flash('flash_message', 'Employee Status has been Updated.!');
        // flash()->success('Employee Status has been Updated.');
        return redirect()->route('empstatus.index');
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  \App\EmployeeStatus  $employeeStatus
     * @return \Illuminate\Http\Response
     */
    public function destroy($id)
    {
        $employeeStatus = EmployeeStatus::findOrFail($id);
        $employeeStatus->delete();
        Session::flash('flash_message', 'Employee Status has been Deleted.!');

        // flash()->success('Employee Status has been Deleted.');
        return redirect()->route('empstatus.index');
    }
}
