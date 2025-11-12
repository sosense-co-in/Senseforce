<?php

namespace App\Http\Controllers;

use App\QuotationTemplate;
use Illuminate\Http\Request;
use Intervention\Image\ImageManager;
use App\Employee;
class QuotationTemplateController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        $temps = QuotationTemplate::all();
        // dd($temps);
        return view('templates.index', compact('temps'));
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create()
    {
        $emps = Employee::select(['id','first_name','last_name'])->get();
        return view('templates.create', compact('emps'));
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function store(Request $request)
    {
        $this->validate($request, [
            'title'=>'required',
            'logo'=>'required',
            'company_name'=>'required',
            'subtitle'=>'',
            'full_address'=>'required',
        ]);
        // dd($request->all());
        $image = $request->file('logo');

        if ($request->hasFile('logo')) {
            //get filename with extension
            $fileNameWithExtension = $image->getClientOriginalName();
            // dd($fileNameWithExtension);
            //get filename without extension
            $fileName = pathinfo($fileNameWithExtension, PATHINFO_FILENAME);
            // dd($fileName);
            //get file extension
            $extension = $image->getClientOriginalExtension();
            // dd($extension);
            //filename to store
            $fileNameToStore = $fileName.'_'.time().'.'.$extension;
            //   dd($fileNameToStore);
            //Upload File
            $image->storeAs('public/companyLogo/', $fileNameToStore);

            //Resize image here
            $thumbnailPath = public_path('storage/companyLogo/'.$fileNameToStore);
            // dd($thumbnailPath);
            $manager = new ImageManager();

            $img = $manager->make($thumbnailPath)->resize(100, 100, function ($constraint) {
                // dd('Hi');
                $constraint->aspectRatio();
            });
            $img->save($thumbnailPath);
        }

        $temp = QuotationTemplate::create([
            'title'=>$request->title,
            'logo'=>($request->has('logo')) ? '/storage/companyLogo/'.$fileNameToStore: null,
            'company_name'=>$request->company_name,
            'subtitle'=>$request->subtitle,
            'full_address'=>$request->full_address,
        ]);

        if ($request->has('emp_id')) {
            $emps = Employee::findOrFail($request->emp_id);
            $temp->employees()->sync($emps);
        }
        // dd($temp);
        // flash()->success('New template created successfully.');
        return redirect()->route('quotationtemplate.index')->with('flash_message','New template created successfully.');
    }

    /**
     * Display the specified resource.
     *
     * @param  \App\QuotationTemplate  $quotationTemplate
     * @return \Illuminate\Http\Response
     */
    public function show($id)
    {
        $data = QuotationTemplate::with('employees')->where('id',$id)->first();
       // dd($data);
        return view('templates.show', compact('data')); 
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param  \App\QuotationTemplate  $quotationTemplate
     * @return \Illuminate\Http\Response
     */
    public function edit($id)
    {
        // dd($id);
        $temp = QuotationTemplate::findOrFail($id);
        // dd($temp);
        $emps = Employee::select(['id','first_name','last_name'])->get();

        return view('templates.edit', compact('temp','emps'));
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  \App\QuotationTemplate  $quotationTemplate
     * @return \Illuminate\Http\Response
     */
    public function update(Request $request,$id)
    {
        $this->validate($request, [
            'title'=>'required',
            'logo'=>'',
            'company_name'=>'required',
            'subtitle'=>'',
            'full_address'=>'required',
        ]);
        // dd($request->all());
        $image = $request->file('logo');

        if ($request->hasFile('logo')) {
            // dd($request->all());
            //get filename with extension
            $fileNameWithExtension = $image->getClientOriginalName();
            // dd($fileNameWithExtension);
            //get filename without extension
            $fileName = pathinfo($fileNameWithExtension, PATHINFO_FILENAME);
            // dd($fileName);
            //get file extension
            $extension = $image->getClientOriginalExtension();
            // dd($extension);
            //filename to store
            $fileNameToStore = $fileName.'_'.time().'.'.$extension;
            //   dd($fileNameToStore);
            //Upload File
            $image->storeAs('public/companyLogo/', $fileNameToStore);

            //Resize image here
            $thumbnailPath = public_path('storage/companyLogo/'.$fileNameToStore);
            // dd($thumbnailPath);
            $manager = new ImageManager();

            $img = $manager->make($thumbnailPath)->resize(100, 100, function ($constraint) {
                // dd('Hi');
                $constraint->aspectRatio();
            });
            $img->save($thumbnailPath);
        }
        $quotationTemplate = QuotationTemplate::findOrFail($id);

        if ($request->has('logo')) {
            $quotationTemplate->update([
                'logo'=> '/storage/companyLogo/'.$fileNameToStore,
            ]);
        }
        $quotationTemplate->update([
            'title'=>$request->title,
            'company_name'=>$request->company_name,
            'subtitle'=>$request->subtitle,
            'full_address'=>$request->full_address,
        ]);

        if ($request->has('emp_id')) {
            # code...
            $emps = Employee::findOrFail($request->emp_id);
            $quotationTemplate->employees()->sync($emps);
        }
        // flash()->success('Template updated successfully.');
        return redirect()->route('quotationtemplate.index')->with('flash_message','Template updated successfully.');
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  \App\QuotationTemplate  $quotationTemplate
     * @return \Illuminate\Http\Response
     */
    public function destroy($id)
    {
        try {

            $quotationTemplate = QuotationTemplate::findOrFail($id);
            $quotationTemplate->employees()->detach();
            $quotationTemplate->delete();
            flash()->success('Template deleted.');
            return redirect()->route('quotationtemplate.index')->with('flash_message','Template deleted.');

        } catch (\Throwable $th) {

            flash()->success('Template can not delete.');
            return redirect()->route('quotationtemplate.index')->with('flash_message','Template can not delete.');
        }
    }
}
