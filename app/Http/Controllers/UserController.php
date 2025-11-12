<?php

namespace App\Http\Controllers;

use App\Authorizable;

use App\Employee;
use App\Events\InviteUser;
use App\Permission;
use App\Role;
use App\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\Hash;

class UserController extends Controller
{
    use Authorizable;
    public function __construct()
    {
        $this->middleware(['permission:view_users|delete_users articles']);
    }
    public function index()
    {
        $result = User::with('employee')->get();
        // dd($result);
        return view('user.index', compact('result'));
    }

    public function create()
    {
        $roles = Role::pluck('name', 'id');
        return view('user.new', compact('roles'));
    }

    public function store(Request $request)
    {
        // dd($request->all());
        $this->validate(
            $request,
            [
            'first_name' => 'bail|required|min:2',
            'middle_name' => '',
            'last_name' => 'bail|required|min:2',
            'mobile' =>'bail|required|min:10|max:10| regex:/^[789]\d{9}$/|unique:users',
            'email' => 'required|email|unique:users',
            'password' => 'required|min:6',
            'roles' => 'required'
        ],
            [
            'mobile.required'=>'Mobile Number is required.'
        ]
        );

        //  Create the user
        $user = new User();

        $user->first_name = $request->first_name;
        $user->middle_name = $request->middle_name;
        $user->last_name = $request->last_name;
        $user->slug = $request->first_name.'-'.mt_rand(1000, 9999);
        $user->mobile = $request->mobile;
        $user->email = $request->email;
        $user->password = bcrypt($request->password);
        $user->save();

        // dd($user->id);
        //create employee_details
        if ($user->exists) {
            $this->syncPermissions($request, $user);
            flash('User has been created.');
        } else {
            flash()->error('Unable to create user.');
        }

        $is_manager = 0;
        if ($user->hasRole('Manager')) {
            $is_manager = 1;
            // dump($is_manager);
        }
        Employee::create([
            'first_name'=> $request->first_name,
            'last_name'=> $request->last_name,
            'middle_name'=> $request->middle_name,
            'email'=> $request->email,
            'mobile'=> $request->mobile,
            'fk_user_id'=> $user->id,
            'roles'=>implode(',', $request->get('roles', [])),
            'is_manager'=>$is_manager,
        ]);

        // dd($user->exists);

        return redirect()->route('users.index');
    }

    public function edit(User $user) // Automatically fetches user by ID
{
    $roles = Role::pluck('name', 'id');
    $permissions = Permission::all('name', 'id');
    return view('user.edit', compact('user', 'roles', 'permissions'));
}

    public function update(Request $request, $id)
    {
        $this->validate(
            $request,
            [
            'first_name' => 'bail|required|min:2',
            'middle_name' => '',
            'last_name' => 'bail|required|min:2',
            'mobile' =>'required|min:10|max:10| regex:/^[789]\d{9}$/',
            'email' => 'required|email',
            'password' => '',
            'roles' => 'required'
        ],
            [
            'mobile.required'=>'Mobile Number is required.'
        ]
        );

        // Get the user
        $user = User::findOrFail($id);

        // Update user
        $user->fill($request->except('roles', 'permissions', 'password'));

        // check for password change
        if ($request->get('password')) {
            $user->password = bcrypt($request->get('password'));
        }

        // Handle the user roles
        $this->syncPermissions($request, $user);

        $user->save();
        $is_manager = 0;
        if ($user->hasRole('Manager')) {
            $is_manager = 1;
            // dump($is_manager);
        }
        if ($user->employee != null) {
            $user->employee->update([
                'first_name'=> $request->first_name,
                'last_name'=> $request->last_name,
                'middle_name'=> $request->middle_name,
                'email'=> $request->email,
                'mobile'=> $request->mobile,
                'fk_user_id'=> $user->id,
                'roles'=>implode(',', $request->get('roles', [])),
                'is_manager'=>$is_manager,
            ]);
        }

        flash()->success('User has been updated.');
        return redirect()->route('users.index');
    }

    public function destroy($id)
    {
        $user = User::where('slug', $id)->first();
        if (Auth::user()->id == $user->id) {
            flash()->warning('Deletion of currently logged in user is not allowed :(')->important();
            return redirect()->back();
        }
        if ($user->delete() != null) {
            flash()->success('User has been deleted');
        } else {
            flash()->success('User not deleted');
        }

        return redirect()->back();
    }

    private function syncPermissions(Request $request, $user)
    {
        // Get the submitted roles
        $roles = $request->get('roles', []);

        $permissions = $request->get('permissions', []);

        // Get the roles
        $roles = Role::find($roles);

        // check for current role changes
        if (! $user->hasAllRoles($roles)) {
            // reset all direct permissions for user
            $user->permissions()->sync([]);
        } else {
            // handle permissions
            $user->syncPermissions($permissions);
        }

        $user->syncRoles($roles);
        return $user;
    }

    public function inviteUser($slug)
    {
        $user = User::where('slug', $slug)->first();
        $user->update([
            'is_active'=>1,
            'is_invited'=>1
            ]);

        $user->employee()->update(['is_active'=>1]);

        event(new InviteUser($user));
        flash()->success('invitation sent to user');

        return back();
    }

    public function changeStatus($slug)
    {
        $user = User::where('slug', $slug)->first();

        if (!$user->hasRole('Admin')) {
            if ($user->is_active == 1) {
                $user->is_active = 0;
                $user->save();
                $user->employee()->update(['is_active'=>0]);

                flash()->success('User Status Changed');
            } elseif ($user->is_active == 0) {
                $user->is_active = 1;
                $user->save();
                $user->employee()->update(['is_active'=>1]);

                flash()->success('User Status Changed');
            }
        } else {
            flash()->warning('Can not change status for admin');
        }


        // return "success";
        return back();
    }

    //update password from my profile

    public function updatepassword(Request $request)
    {

       // return $request->all();
        $user = Auth::user();
        $test = strcmp('abc','abc');

        if (strcmp($user->password,$request->newpass) == 0) {
            $result = [
                'same'=> 'The password you have entered is same as old !'
            ];
            return $result;
        }
        if($request->newpass == null && $request->confirmpass == null)
        {
            $result = [
                'null'=> 'Please Enter  password'
            ];
            return $result;
        }

        if( (Hash::check($request->password, $user->password)))
        {

            // $this->validate($request,[
            //     'newpass'=>'required|confirmed'
            // ]);

            $user->password = bcrypt($request->newpass);
            $user->save();
            $result = [
                'success'=> 'Password has been changed !'
            ];
            return $result;

        }else{
            $result = [
                'msg'=> 'The password you have entered is incorrect !'
            ];
            return $result;
        }


    }

}
