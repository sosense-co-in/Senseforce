<?php

namespace App\Http\Controllers;

use App\Country;
use App\Department;
use App\Designation;
use App\Education;
use App\EmpDependant;
use App\EmpEducation;
use App\EmpEmergencyContact;
use App\Employee;
use App\EmployeeManager;
use App\EmployeeStatus;
use App\EmpWorkHistory;
use App\Organization;
use App\Role;
use App\SourceOfHire;
use App\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Validator;
use Intervention\Image\Facades\Image;
use Intervention\Image\ImageManager;

class EmployeeController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function __construct()
    {
        $this->middleware('auth');
    }

    public function index()
    {
        $employees = Employee::with('user')->get();
        // dd($employees);
        return view('employee.index', compact('employees'));
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create()
    {
        $org = Organization::pluck('org_name', 'id');
        $roles = Role::pluck('name', 'id');
        $dept = Department::pluck('name', 'id');
        $designations = Designation::pluck('name', 'id');
        $sourceofhires = SourceOfHire::pluck('name', 'id');
        $empStatus = EmployeeStatus::pluck('name', 'id');
        $countries = Country::pluck('name', 'id');
        $degrees = Education::pluck('name', 'id');

        return view('employee.create', compact('roles', 'org', 'dept', 'designations', 'sourceofhires', 'empStatus', 'countries', 'degrees'));
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function store(Request $request)
    {


        // dd($request->profile_pic);

        // validation
        $this->validator($request->all(), null)->validate();

        if ($request->has('profile_pic')) {
            $image = $request->file('profile_pic');
            // dd($image);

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
            // dd($fileNameToStore);
            //Upload File
            $image->storeAs('public/profilePics/', $fileNameToStore);

            //Resize image here
            $thumbnailPath = public_path('storage/profilePics/'.$fileNameToStore);
            // dd($thumbnailPath);
            $manager = new ImageManager();

            $img = $manager->make($thumbnailPath)->resize(120, 120, function ($constraint) {
                // dd('Hi');
                $constraint->aspectRatio();
            });
            $img->save($thumbnailPath);
        }


        // create user details for employee
        $user = new User();
        $user->first_name = $request->first_name;
        $user->middle_name = $request->middle_name;
        $user->last_name = $request->last_name;
        $user->slug = $request->first_name.'-'.mt_rand(1000, 9999);
        $user->mobile = $request->mobile;
        $user->email = $request->email;
        $user->is_active = 0;
        // default password is'password';
        $user->password = '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi';
        $user->save();

        if ($user->exists) {
            $this->syncPermissions($request, $user);
        }

        $is_manager = 0;

        if ($user->hasRole('Manager')) {
            $is_manager = 1;
            dump($is_manager);
        }
        $employee = Employee::create([
            'first_name'=> $request->first_name,
            'last_name'=> $request->last_name,
            'middle_name'=> $request->middle_name,
            'email'=> $request->email,
            'mobile'=> $request->mobile,
            'system_id'=> $request->system_id,
            'date_of_joining'=> $request->date_of_joining,
            'profile_image'=> ($request->has('profile_pic')) ? '/storage/profilePics/'.$fileNameToStore: null,
            'fk_user_id'=> $user->id,
            'roles'=> implode(',', $request->get('roles', [])),
            'fk_org_id'=> $request->organization,
            'fk_department_id'=> $request->department,
            'fk_designation_id'=> $request->designation,
            'fk_source_of_hire_id'=> $request->source_of_hire,
            'fk_emp_status_id'=> $request->status,
            'fk_salary_id'=> null,
            'father_name'=> $request->father_name,
            'mother_name'=> $request->mother_name,
            'alt_mobile_no'=> $request->alt_mobile,
            'alt_email_id'=> $request->alt_email,
            'date_of_birth'=> $request->date_of_birth,
            'marital_status'=> $request->marital_status,
            'spouse_name'=> $request->spouse_name,
            'gender'=> $request->gender,
            'permanent_addr1'=> $request->permanent_addr1,
            'permanent_addr2'=> $request->permanent_addr2,
            'fk_country1_id'=> $request->fk_country_id1,
            'fk_state1_id'=> $request->fk_state1_id,
            'fk_city1_id'=> $request->fk_city1_id,
            'permanent_pincode'=> $request->permanent_pincode,

            'same_as_permanent'=> ($request->is_permanent == true)? 1 : 0,
            'temp_addr1'=> $request->temp_addr1,
            'temp_addr2'=> $request->temp_addr2,
            'fk_country2_id'=> $request->fk_country2_id,
            'fk_state2_id'=> $request->fk_state2_id,
            'fk_city2_id'=> $request->fk_city2_id,
            'temp_pincode'=> $request->temp_pincode,

            'bank_name' =>$request->bank_name,
            'account_no' =>$request->account_no,
            'branch_name' =>$request->branch_name,
            'ifsc_code'=>$request->ifsc_code,
            'pan_no'=>$request->pan_no,
            'adhar_no'=>$request->adhar_no,
            'is_manager' => $is_manager,
            'created_by'=> Auth::user()->id,

        ]);

        //creating managers
        $managers = $request->managers;
        $employee->managers()->sync($managers);
        // for ($i=0; $i < count($managers); $i++) {

        //     EmployeeManager::firstOrCreate([
        //         'employee_id'=>$employee->id,
        //         'manager_id'=>$managers[$i]
        //     ]);

        // }

        //previous work histories
        if ($request->has('company_name')) {
            for ($i=0; $i < count($request->company_name); $i++) {
                // dump($request->company_name[$i]);
                $test = EmpWorkHistory::create([
                    'emp_id'=>$employee->id,
                    'company_name'=>$request->company_name[$i],
                    'job_title'=>$request->job_title[$i],
                    'from_date'=>$request->from_date[$i],
                    'to_date'=>$request->to_date[$i],
                    'description'=>$request->description[$i],
                ]);
            }
        }

        //education details
        if ($request->has('education')) {
            for ($i=0; $i < count($request->education); $i++) {
                // dump($request->company_name[$i]);
                $test = EmpEducation::create([
                    'emp_id'=>$employee->id,
                    'education_id'=>$request->education[$i],
                    'school_name'=>$request->school_name[$i],
                    'field_of_study'=>$request->field_of_study[$i],
                    'date_of_completion'=>$request->date_of_completion[$i],
                    'additional_note'=>$request->additional_note[$i],
                ]);
            }
        }

        //dependant details
        if ($request->has('full_name')) {
            for ($i=0; $i < count($request->full_name); $i++) {
                // dump($request->company_name[$i]);
                $test = EmpDependant::create([
                    'emp_id'=>$employee->id,
                    'name'=>$request->full_name[$i],
                    'ralation'=>$request->ralation[$i],
                    'date_of_birth'=>$request->rel_birth_date[$i],
                    'contact_no'=>$request->rel_contact_no[$i],
                ]);
            }
        }

        //Emergency Contact details
        if ($request->has('emer_full_name')) {
            for ($i=0; $i < count($request->emer_full_name); $i++) {
                // dump($request->company_name[$i]);
                $test = EmpEmergencyContact::create([
                    'emp_id'=>$employee->id,
                    'name'=>$request->emer_full_name[$i],
                    'ralation'=>$request->emr_ralation[$i],
                    'contact_no'=>$request->emer_contact_no[$i],
                    'address'=>$request->emer_address[$i],

                ]);
            }
        }

        // flash()->success('Employee has been Created.');
        return redirect()->route('employees.index')->with('msg', 'Employee has been Created.');
    }

    /**
     * Display the specified resource.
     *
     * @param  \App\Employee  $employee
     * @return \Illuminate\Http\Response
     */
    public function show($employee)
    {
        // $emp = $employee;
        $emp = Employee::where('id', $employee)->with(['organization','workHistories','dependants','education','emergency','user','managers','managees','designation','department'])->first();
        // dd($emp->user->getRoleNames());

        return view('employee.show', compact('emp'));
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param  \App\Employee  $employee
     * @return \Illuminate\Http\Response
     */
    public function edit($id)
    {
        $emp = Employee::where('id', $id)->with(['workHistories','dependants','education','emergency'])->first();
        $org = Organization::pluck('org_name', 'id');
        $roles = Role::pluck('name', 'id');
        $dept = Department::pluck('name', 'id');
        $designations = Designation::pluck('name', 'id');
        $sourceofhires = SourceOfHire::pluck('name', 'id');
        $empStatus = EmployeeStatus::pluck('name', 'id');
        $countries = Country::pluck('name', 'id');
        $degrees = Education::pluck('name', 'id');

       // dd($emp);
        return view('employee.edit', compact('roles', 'org', 'dept', 'designations', 'sourceofhires', 'empStatus', 'countries', 'emp', 'degrees'));
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  \App\Employee  $employee
     * @return \Illuminate\Http\Response
     */
    public function update(Request $request, Employee $employee)
    {
        // dd($request->profile_pic);
        $this->validator($request->all(), $employee->id)->validate();

        if ($request->has('profile_pic')) {
            $image = $request->file('profile_pic');
            // dd($image);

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
            // dd($fileNameToStore);
            //Upload File
            $image->storeAs('public/profilePics/', $fileNameToStore);

            //Resize image here
            $thumbnailPath = public_path('storage/profilePics/'.$fileNameToStore);
            // dd($thumbnailPath);
            $manager = new ImageManager();

            $img = $manager->make($thumbnailPath)->resize(120, 120, function ($constraint) {
                // dd('Hi');
                $constraint->aspectRatio();
            });
            $img->save($thumbnailPath);
        }

        if ($employee->user->exists) {
            $this->syncPermissions($request, $employee->user);
        }
        // dd($employee->user);
        $is_manager = 0;
        if ($employee->user->hasRole('Manager')) {
            $is_manager = 1;
            // dump($is_manager);
        }
        // dd('stop');
        $employee->update([
            'first_name'=> $request->first_name,
            'last_name'=> $request->last_name,
            'middle_name'=> $request->middle_name,
            'email'=> $request->email,
            'mobile'=> $request->mobile,
            'system_id'=> $request->system_id,
            'date_of_joining'=> $request->date_of_joining,
            // 'fk_user_id'=> $employee->user->id,
            'profile_image'=> (!empty($fileNameToStore))? '/storage/profilePics/'.$fileNameToStore : $employee->profile_image,
            'roles'=> implode(',', $request->get('roles', [])),
            'fk_org_id'=> $request->organization,
            'fk_department_id'=> $request->department,
            'fk_designation_id'=> $request->designation,
            'fk_source_of_hire_id'=> $request->source_of_hire,
            'fk_emp_status_id'=> $request->status,
            'fk_salary_id'=> null,
            'father_name'=> $request->father_name,
            'mother_name'=> $request->mother_name,
            'alt_mobile_no'=> $request->alt_mobile,
            'alt_email_id'=> $request->alt_email,
            'date_of_birth'=> $request->date_of_birth,
            'marital_status'=> $request->marital_status,
            'spouse_name'=> $request->spouse_name,
            'gender'=> $request->gender,
            'permanent_addr1'=> $request->permanent_addr1,
            'permanent_addr2'=> $request->permanent_addr2,
            'fk_country1_id'=> $request->fk_country_id1,
            'fk_state1_id'=> $request->fk_state1_id,
            'fk_city1_id'=> $request->fk_city1_id,
            'permanent_pincode'=> $request->permanent_pincode,

            'same_as_permanent'=> ($request->is_permanent == true)? 1 : 0,
            'temp_addr1'=> $request->temp_addr1,
            'temp_addr2'=> $request->temp_addr2,
            'fk_country2_id'=> $request->fk_country2_id,
            'fk_state2_id'=> $request->fk_state2_id,
            'fk_city2_id'=> $request->fk_city2_id,
            'temp_pincode'=> $request->temp_pincode,

            'is_manager'=>$is_manager,
            'bank_name' =>$request->bank_name,
            'account_no' =>$request->account_no,
            'branch_name' =>$request->branch_name,
            'ifsc_code'=>$request->ifsc_code,
            'pan_no'=>$request->pan_no,
            'adhar_no'=>$request->adhar_no,
            'created_by'=> Auth::user()->id,

        ]);


        //creating managers
        $newManagers = $request->managers;
        // dump(implode(',',$newManagers));
        $employee->managers()->sync($newManagers);

        //previous work histories
        if ($request->has('company_name')) {
            $works = EmpWorkHistory::where('emp_id', $employee->id)->get();
            // delete previous
            foreach ($works as $value) {
                $value->delete();
            }

            //insert updated
            for ($i=0; $i < count($request->company_name); $i++) {
                // dump($request->company_name[$i]);
                if ($request->company_name[$i] != null) {
                    $test = EmpWorkHistory::create([
                        'emp_id'=>$employee->id,
                        'company_name'=>$request->company_name[$i],
                        'job_title'=>$request->job_title[$i],
                        'from_date'=>$request->from_date[$i],
                        'to_date'=>$request->to_date[$i],
                        'description'=>$request->description[$i],
                    ]);
                }
            }
        }

        //education details
        if ($request->has('education')) {
            $education = EmpEducation::where('emp_id', $employee->id)->get();
            // delete previous
            foreach ($education as $value) {
                $value->delete();
            }
            for ($i=0; $i < count($request->education); $i++) {
                // dump($request->company_name[$i]);
                if ($request->education[$i] != null) {
                    $test = EmpEducation::create([
                        'emp_id'=>$employee->id,
                        'education_id'=>$request->education[$i],
                        'school_name'=>$request->school_name[$i],
                        'field_of_study'=>$request->field_of_study[$i],
                        'date_of_completion'=>$request->date_of_completion[$i],
                        'additional_note'=>$request->additional_note[$i],
                    ]);
                }
            }
        }

        //dependant details
        if ($request->has('full_name')) {
            $dependants = EmpDependant::where('emp_id', $employee->id)->get();
            // delete previous
            foreach ($dependants as $value) {
                $value->delete();
            }
            for ($i=0; $i < count($request->full_name); $i++) {
                // dump($request->company_name[$i]);
                if ($request->full_name[$i] != null) {
                    $test = EmpDependant::create([
                        'emp_id'=>$employee->id,
                        'name'=>$request->full_name[$i],
                        'ralation'=>$request->ralation[$i],
                        'date_of_birth'=>$request->rel_birth_date[$i],
                        'contact_no'=>$request->rel_contact_no[$i],
                    ]);
                }
            }
        }

        //Emergency Contact details
        if ($request->has('emer_full_name')) {
            $emergency = EmpEmergencyContact::where('emp_id', $employee->id)->get();
            // delete previous
            foreach ($emergency as $value) {
                $value->delete();
            }
            for ($i=0; $i < count($request->emer_full_name); $i++) {
                // dump($request->company_name[$i]);
                if ($request->emer_full_name[$i] != null) {
                    $test = EmpEmergencyContact::create([
                        'emp_id'=>$employee->id,
                        'name'=>$request->emer_full_name[$i],
                        'ralation'=>$request->emr_ralation[$i],
                        'contact_no'=>$request->emer_contact_no[$i],
                        'address'=>$request->emer_address[$i],

                    ]);
                }
            }
        }
        // flash()->success('Employee profile has been updated.');
        return redirect()->route('employees.index')->with('msg', 'Employee has been updated.');
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  \App\Employee  $employee
     * @return \Illuminate\Http\Response
     */
    public function destroy(Employee $employee)
    {
        //
    }

    protected function validator(array $request, $id)
    {
        // dd($request);
        $validator = Validator::make(
            $request,
            [
            'first_name'=>'required|min:3',
            'last_name'=>'required|min:3',
            'middle_name'=>'nullable|min:3',
            'email'=>'required|email|unique:employees,email'.($id ? ",$id" : ''),
            'mobile'=>'required|min:10|max:10| regex:/^[789]\d{9}$/|unique:employees,mobile'.($id ? ",$id" : ''),
            // 'system_id'=>'required|numeric',
            'organization'=>'required',
            'department'=>'required',
            'designation'=>'required',
            'date_of_joining'=>'required',
            'status'=>'required',
            'roles'=>'required',
            'managers'=>'required',
            'father_name'=>'nullable|min:3',
            'mother_name'=>'nullable|min:3',
            'alt_mobile'=>'nullable|min:10|max:10| regex:/^[789]\d{9}$/',
            'alt_email'=>'nullable|email',
            'date_of_birth'=>'required',
            // 'gender'=>'',
            // 'marital_status'=>'',
            // 'permanent_addr1'=>'',
            // 'permanent_addr2'=>'',
            // 'fk_country_id1'=>'',
            // 'fk_state1_id'=>'',
            // 'fk_city1_id'=>'',
            'permanent_pincode'=>'nullable|digits:6',
            'temp_pincode'=>'nullable|digits:6',
            'rel_contact_no'=>'nullable',
            'emer_contact_no'=>'nullable',
            'bank_name' =>'nullable|regex:/^[ A-Za-z- ]*$/',
            'account_no' =>'nullable|numeric',
            'branch_name' =>'nullable|regex:/^[ A-Za-z- 0-9 .]*$/',
            'ifsc_code'=>'nullable|regex:/^[ A-Za-z 0-9- .]*$/',
            'pan_no'=>'nullable|regex:/^[ A-Za-z 0-9 .]*$/',
            'adhar_no'=>'nullable|digits:12'
        ],
            [

        ]
        );
        return $validator;
    }

    private function syncPermissions(Request $request, $user)
    {
        // Get the submitted roles
        $roles = $request->get('roles', []);



        // Get the roles
        $roles = Role::find($roles);
        // check for current role changes
        if (! $user->hasAllRoles($roles)) {
            // reset all direct permissions for user
            $user->permissions()->sync([]);
        }

        $user->syncRoles($roles);
        return $user;
    }


    public function uploadProfile(Request $request ){
        $uid = Auth()->user()->id;
        // dd($uid);
        // $uname = Auth()->user()->user_first_name;

          $image = $request->file('profile_image');

          if ($request->hasFile('profile_image')) {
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
          $image->storeAs('public/profilePics/', $fileNameToStore);

          //Resize image here
          $thumbnailPath = public_path('storage/profilePics/'.$fileNameToStore);
          // dd($thumbnailPath);
          $manager = new ImageManager();

          $img = $manager->make($thumbnailPath)->resize(200, 200, function ($constraint) {
              // dd('Hi');
              $constraint->aspectRatio();
          });
          $img->save($thumbnailPath);

          }



          Employee::where('fk_user_id',$uid)
            ->update(['profile_image' => '/storage/profilePics/'.$fileNameToStore]);
          return back();
    }
    public function deletework($id)
    {
       $work = EmpWorkHistory::findOrFail($id);
       // dd($work);
       $work->delete();
       return redirect()->back();
    }

    public function deleteeducation($id)
    {
       $education = EmpEducation::findOrFail($id);
       // dd($education);
       $education->delete();
       return redirect()->back();
    }

    public function deletedependants($id)
    {
       $dependants = EmpDependant::findOrFail($id);
       // dd($dependants);
       $dependants->delete();
       return redirect()->back();
    }

    public function deleteemergency($id)
    {
       $emergency = EmpEmergencyContact::findOrFail($id);
       // dd($emergency);
       $emergency->delete();
       return redirect()->back();
    }
}
