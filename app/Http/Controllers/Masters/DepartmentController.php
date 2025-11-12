<?php

namespace App\Http\Controllers\Masters;

use App\Department;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class DepartmentController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        $departments = Department::all();
        return view('masters.department.index',compact('departments'));
        //
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create()
    {
        return view('masters.department.create');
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
        Department::create($request->all() + ['created_by'=>$uid]);
        // flash()->success('Department has been Created.');
        return redirect()->route('departments.index')->with('flash_message','Department has been Created.');
    }

    /**
     * Display the specified resource.
     *
     * @param  \App\Department  $department
     * @return \Illuminate\Http\Response
     */
    public function show(Department $department)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param  \App\Department  $department
     * @return \Illuminate\Http\Response
     */
    public function edit(Department $department)
    {
        return view('masters.department.edit',compact('department'));
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  \App\Department  $department
     * @return \Illuminate\Http\Response
     */
    public function update(Request $request, Department $department)
    {
        $this->validate($request,[
            'name'=>'required|min:2',
            'description'=>''
        ]);

        $department->update($request->all() + ['updated_by'=>Auth::user()->id]);
        // flash()->success('Department has been Updated.');
        return redirect()->route('departments.index')->with('flash_message','Department has been Updated.');
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  \App\Department  $department
     * @return \Illuminate\Http\Response
     */
    public function destroy(Department $department)
    {
        DB::beginTransaction();
        try
        {
            $department->delete();
            DB::commit();
            // flash()->success('Department has been Deleted.');
            return redirect()->route('departments.index')->with('flash_message','Department has been Deleted.');
        } catch (\Exception $e) {
            DB::rollback();
            // something went wrong
            return redirect()->back()->with('flash_message', 'Something went wrong!');
        }
    }
}
