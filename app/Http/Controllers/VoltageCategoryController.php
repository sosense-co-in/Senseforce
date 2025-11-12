<?php

namespace App\Http\Controllers;

use App\VoltageCategory;
use Illuminate\Http\Request;

class VoltageCategoryController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index() 
    {
        $voltage = VoltageCategory::all();
        return view('voltage.index',compact('voltage'));
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create()
    {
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
        $data = VoltageCategory::create([
            'name'=>$request->name]);

        //dd($data);

        return redirect()->back()->with('msg','Added Successfully...');
    }

    /**
     * Display the specified resource.
     *
     * @param  \App\VoltageCategory  $voltageCategory
     * @return \Illuminate\Http\Response
     */
    public function show(VoltageCategory $voltageCategory)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param  \App\VoltageCategory  $voltageCategory
     * @return \Illuminate\Http\Response
     */
    public function edit(Request $request)
    {
        $id = $request->id;
        $name =$request->name;

        $validatedData = $request->validate([
            'name' => 'required',
        ]);

        $voltage = VoltageCategory::findOrFail($id);

        $voltage->name = $request->name ;
        $voltage->save();

        $result = [
            'success' => 'Edit successfully'
        ];


        return $result;
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  \App\VoltageCategory  $voltageCategory
     * @return \Illuminate\Http\Response
     */
    public function update(Request $request, VoltageCategory $voltageCategory)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  \App\VoltageCategory  $voltageCategory
     * @return \Illuminate\Http\Response
     */
    public function destroy($id)
    {
        $data = VoltageCategory::findOrFail($id);
        //dd($data);
        $data->delete();
        return redirect()->route('voltage.index')->with('msg', 'Deleted Successfully.....');
    }
}
