<?php

namespace App\Http\Controllers;

use App\CompanyBrand;
use Illuminate\Http\Request;

class CompanyBrandController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        $company = CompanyBrand::all();
        return view('companybrand.index',compact('company'));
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
        $data = CompanyBrand::create([
            'name'=>$request->name]);

        //dd($data);

        return redirect()->back()->with('msg','Added Successfully...');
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
    public function edit(Request $request)
    {
        $id = $request->id;
        $name =$request->name;

        $validatedData = $request->validate([
            'name' => 'required',
        ]);

        $brand = CompanyBrand::findOrFail($id);

        $brand->name = $request->name ;
        $brand->save();

        $result = [
            'success' => 'Edit successfully'
        ];


        return $result;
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
        //
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function destroy($id)
    {
        $data = CompanyBrand::findOrFail($id);
      //  dd($data);
        $data->delete();
        return redirect()->route('companybrand.index');
    }
}
