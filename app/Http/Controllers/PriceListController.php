<?php

namespace App\Http\Controllers;

use App\PriceList;
use Illuminate\Http\Request;
use App\ProductCategory;
use App\ProductType;
use App\CompanyBrand;
use App\VoltageCategory;
use Illuminate\Support\Facades\Storage;

class PriceListController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        $prices = PriceList::with(['category','type','brand','voltage'])->orderBy('created_at','desc')->get();
        // dd($prices);
        //for filter
        $categories = ProductCategory::pluck('name','id');
        $types = ProductType::pluck('name','id');
        $brands = CompanyBrand::pluck('name','id');
        $voltageTypes = VoltageCategory::pluck('name','id');

        return view('priceList.index', compact('prices','categories','types','brands','voltageTypes'));
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create()
    {
        $categories = ProductCategory::pluck('name','id');
        $types = ProductType::pluck('name','id');
        $brands = CompanyBrand::pluck('name','id');
        $voltageTypes = VoltageCategory::pluck('name','id');

        return view('priceList.create', compact('categories','types','brands','voltageTypes'));
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function store(Request $request)
    {
        // dd($request->all());
        $this->validate($request,[
            'name'=>'required',
            'category'=>'required',
            'type'=>'required',
            'brand'=>'required',
            'voltageTypes'=>'required',
            'catalogue'=>'required|mimes:pdf|max:10000',
            'brochure'=>'nullable|mimes:pdf|max:10000',
            'manual'=>'nullable|mimes:pdf|max:10000',
            'drawing'=>'nullable|mimes:pdf|max:10000',
        ]);

        $item = new PriceList();
        $item->name = $request->name;
        $item->category_id = $request->category;
        $item->product_type_id = $request->type;
        $item->brand_name_id = $request->brand;
        $item->voltage_id = $request->voltageTypes;

        if ($request->has('catalogue')) {
            $file = $request->catalogue;
            $path = '/storage/catalogue/'.$file->getClientOriginalName();
            // dd($file);
            $file->storeAs('public/catalogue/',$file->getClientOriginalName());
            // Storage::put('public/catalogue/', $file);
            $item->price_catalogue = $path;

        }
        if ($request->has('brochure')) {
            $file = $request->brochure;
            $path = '/storage/brochure/'.$file->getClientOriginalName();
            $file->storeAs('public/brochure/',$file->getClientOriginalName());

            // Storage::put('brochure/', $file);
            $item->brochure = $path;

        }
        if ($request->has('manual')) {
            $file = $request->manual;
            $path = '/storage/manual/'.$file->getClientOriginalName();
            $file->storeAs('public/manual/',$file->getClientOriginalName());
            Storage::put('manual/', $file);
            $item->manual = $path;

        }
        if ($request->has('drawing')) {
            $file = $request->drawing;
            $path = '/storage/drawing/'.$file->getClientOriginalName();
            $file->storeAs('public/drawing/',$file->getClientOriginalName());
            Storage::put('drawing/', $file);
            $item->drawing = $path;

        }
        $item->save();
        return redirect()->route('priceLists.index');
    }

    /**
     * Display the specified resource.
     *
     * @param  \App\PriceList  $priceList
     * @return \Illuminate\Http\Response
     */
    public function show(PriceList $priceList)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param  \App\PriceList  $priceList
     * @return \Illuminate\Http\Response
     */
    public function edit($id)
    {
        $categories = ProductCategory::pluck('name','id');
        $types = ProductType::pluck('name','id');
        $brands = CompanyBrand::pluck('name','id');
        $voltageTypes = VoltageCategory::pluck('name','id');

        $price = PriceList::findOrFail($id);
        // dd($price);
        return view('priceList.edit', compact('price','categories','types','brands','voltageTypes'));
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  \App\PriceList  $priceList
     * @return \Illuminate\Http\Response
     */
    public function update(Request $request, PriceList $priceList)
    {
        // dd($priceList);
        $this->validate($request,[
            'name'=>'required',
            'category'=>'required',
            'type'=>'required',
            'brand'=>'required',
            'voltageTypes'=>'required',
            'catalogue'=>'nullable|mimes:pdf|max:10000',
            'brochure'=>'nullable|mimes:pdf|max:10000',
            'manual'=>'nullable|mimes:pdf|max:10000',
            'drawing'=>'nullable|mimes:pdf|max:10000',
        ]);

        // $item = new PriceList();
        $priceList->name = $request->name;
        $priceList->category_id = $request->category;
        $priceList->product_type_id = $request->type;
        $priceList->brand_name_id = $request->brand;
        $priceList->voltage_id = $request->voltageTypes;

        if ($request->has('catalogue')) {
            $file = $request->catalogue;
            $path = '/storage/catalogue/'.$file->getClientOriginalName();
            $file->storeAs('public/catalogue/',$file->getClientOriginalName());
            // Storage::put('catalogue/', $file);
            $priceList->price_catalogue = $path;

        }
        if ($request->has('brochure')) {
            $file = $request->brochure;
            $path = '/storage/brochure/'.$file->getClientOriginalName();
            $file->storeAs('public/brochure/',$file->getClientOriginalName());
            Storage::put('brochure/', $file);
            $priceList->brochure = $path;

        }
        if ($request->has('manual')) {
            $file = $request->manual;
            $path = '/storage/manual/'.$file->getClientOriginalName();
            $file->storeAs('public/manual/',$file->getClientOriginalName());
            Storage::put('manual/', $file);
            $priceList->manual = $path;

        }
        if ($request->has('drawing')) {
            $file = $request->drawing;
            $path = '/storage/drawing/'.$file->getClientOriginalName();
            $file->storeAs('public/drawing/',$file->getClientOriginalName());
            Storage::put('drawing/', $file);
            $priceList->drawing = $path;

        }
        $priceList->save();
        return redirect()->route('priceLists.index');

    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  \App\PriceList  $priceList
     * @return \Illuminate\Http\Response
     */
    public function destroy(PriceList $priceList)
    {
        $priceList->delete();
        Storage::delete($priceList->price_catalogue);
        return redirect()->route('priceLists.index');

    }

    public function priceListFilter(Request $request){
        // return $request->all();
        $data  = PriceList::query();
        // return $calls;
        if ($request->category != null) {
            $data->where('category_id',$request->category);

        }
        if ($request->prod_type != null) {
            $data->where('product_type_id', $request->prod_type);

        }
        if ($request->brand != null) {
            $data->where('brand_name_id', $request->brand);

        }
        if ($request->voltage != null) {
            $data->where('voltage_id', $request->voltage);

        }
        $prices = $data->with(['category','type','brand','voltage'])->orderBy('created_at','desc')->get();
        return view('priceList.filter_result', compact('prices'));
    }

    public function showPriceList($id){
        $priceList = PriceList::select('price_catalogue')->where('id',$id)->first();
        // dd($priceList);
        return view('priceList.showPriceList',compact('priceList'));
    }
}
