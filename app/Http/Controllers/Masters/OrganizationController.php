<?php

namespace App\Http\Controllers\Masters;

use App\Organization;
use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Session;
use App\LineOfBusiness;
use App\Country;
use App\Location;


class OrganizationController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        $organizations = Organization::with(['location','org_type'])->get();
      //  dd($organizations);
        return view('masters.organization.index',compact('organizations'));
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create()
    {
        $line_of_business = LineOfBusiness::pluck('name','id');
        $countries = Country::pluck('name', 'id');
        // $locations = Location::pluck('name','id');


        return view('masters.organization.create',compact('line_of_business','countries'));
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
            'org_name'=>'required|min:2',
            'line_of_business'=>'',
            'email'=>'required|email|unique:organizations,email'. ($request->id ? ",$request->id" : ''),
            'mobile_no'=>'required|digits:10',
            'website'=>'',
            'location_id'=>'',
            'address_line1'=>'required',
            'address_line2'=>'',
            'country'=>'required',
            'state'=>'required',
            'city'=>'required',
            'zipcode'=>'required|digits:6'
            ]);
        $uid = Auth::user()->id;
        // dd($uid);

        Organization::create([
            'org_name'=>$request->org_name,
            'line_of_business'=>$request->line_of_business,
            'email'=>$request->email,
            'mobile_no'=>$request->mobile_no,
            'website'=>$request->website,
            'location_id'=>$request->location,
            'address_line1'=>$request->address_line1,
            'address_line2'=>$request->address_line2,
            'country_id'=>$request->country,
            'state_id'=>$request->state,
            'city_id'=>$request->city,
            'zipcode'=>$request->zipcode,
            'created_by'=>$uid

            ]);

        Session::flash('flash_message', 'Organization has been Created.!');

        // flash()->success('Organization has been Created.');
        return redirect()->route('organizations.index');
    }

    /**
     * Display the specified resource.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     *
     */
    public function show($id)
    {
        $data = Organization:: where('id',$id)->with('state','city','location','country','org_type')->first();
        // dd($data);
         return view('masters.organization.show',compact('data'));
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function edit($id)
    {
        $organization = Organization::findorFail($id);
        $countries = Country::pluck('name', 'id');
        $line_of_business = LineOfBusiness::pluck('name','id');


        return view('masters.organization.edit',compact('organization','countries','line_of_business'));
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
            'org_name'=>'required|min:2',
            'line_of_business'=>'required',
            'email'=>'required|email',
            'mobile_no'=>'required|digits:10',
            'website'=>'',
            'location'=>'required',
            'address_line1'=>'required',
            'address_line2'=>'',
            'country'=>'required',
            'state'=>'required',
            'city'=>'required',
            'zipcode'=>'required|digits:6'
            ]);
            $organization= Organization::findorFail($id);


            $organization->update([
                'org_name'=>$request->org_name,
                'line_of_business'=>$request->line_of_business,
                'email'=>$request->email,
                'mobile_no'=>$request->mobile_no,
                'website'=>$request->website,
                'location_id'=>$request->location,
                'address_line1'=>$request->address_line1,
                'address_line2'=>$request->address_line2,
                'country_id'=>$request->country,
                'state_id'=>$request->state,
                'city_id'=>$request->city,
                'zipcode'=>$request->zipcode,
                'updated_by'=>Auth::user()->id

                ]);
            Session::flash('flash_message', 'Organization has been Updated.!');

            // flash()->success('Organization has been Updated.');
            return redirect()->route('organizations.index');

    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function destroy($id)
    {
        $organization = Organization::findorFail($id);

        $organization->delete();

        Session::flash('flash_message', 'Organization has been Deleted.!');

        // flash()->success('Organization has been Deleted.');
        return redirect()->route('organizations.index');
    }
}
