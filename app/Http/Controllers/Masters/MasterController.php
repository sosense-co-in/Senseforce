<?php

namespace App\Http\Controllers\Masters;

use App\Account;
use App\City;
use App\Country;
use App\Contact;
use App\Opportunities;
use App\Customer;
use App\Employee;
use App\Http\Controllers\Controller;
use App\Location;
use App\State;
use App\User;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\Request;
use Spatie\Permission\Models\Role;
use Spatie\Permission\Models\Permission;
use Spatie\Permission\Traits\HasRoles;
use Illuminate\Support\Facades\Auth;

class MasterController extends Controller
{
    use HasRoles;
    public function getStates(Request $request)
    {
        $search = $request->get('search');
        $data = State::select(['id', 'name'])->where('name', 'like', '%' . $search . '%')->where('fk_country_id', $request->get('country_id'))->orderBy('name')->paginate(5);
        return response()->json(['items' => $data->toArray()['data'], 'pagination' => $data->nextPageUrl() ? true : false]);
    }

    public function getCity(Request $request)
    {
        $search = $request->get('search');
        $data = City::select(['id', 'name'])->where('name', 'like', '%' . $search . '%')->where('fk_state_code', $request->get('state_id'))->orderBy('name')->paginate(5);
        return response()->json(['items' => $data->toArray()['data'], 'pagination' => $data->nextPageUrl() ? true : false]);
    }

    public function getLocation(Request $request)
    {
        $search = $request->get('search');
        $data = Location::select(['id', 'name'])->where('name', 'like', '%' . $search . '%')->where('fk_city_id', $request->get('city_id'))->orderBy('name')->paginate(5);
        return response()->json(['items' => $data->toArray()['data'], 'pagination' => $data->nextPageUrl() ? true : false]);
    }

    public function getManagers(Request $request)
    {
        $search = $request->get('search');



        $data = Employee::select(['id','first_name','last_name','profile_image'])
                    ->where('first_name', 'like', '%' . $search . '%')
                    ->where('is_manager', 1)
                    ->orderBy('first_name')
                    ->paginate(5);


        return response()->json(['items' => $data->toArray()['data'], 'pagination' => $data->nextPageUrl() ? true : false]);
    }

    public function getSelectedManagers()
    {
        $emp_id = $_GET['emp_id'];
        if ($emp_id != '') {
            $data  = Employee::select('id')->where('id', $emp_id)->with('managers')->first();
            $result = [];
            foreach ($data->managers as $key => $value) {
                $result[$key] = [
                    'id'=>$value['id'],
                    'first_name'=>$value['first_name'],
                    'last_name'=>$value['last_name']
                ];
            }

            return response()->json($result);
        }
    }

    public function getCustomers(Request $request)
    {

        $search = $request->get('search');
        $uid = Auth::user()->id;
        $data = Customer::select('*')
                ->where('company_name', 'like', '%' . $search . '%')
                ->orderBy('company_name')
                ->where('created_by',$uid)
                ->paginate(5);
        return response()->json(['items' => $data->toArray()['data'], 'pagination' => $data->nextPageUrl() ? true : false]);
    }
    public function getEmailid(Request $request)
    {
        $search = $request->get('search');
        // return $search;
        $uid = Auth::user()->id;
        $data = Customer::select(['id','contact_PersonName','company_name','email_id'])
                ->where(function($query) use ($search){
                    $query->where('email_id','like','%' . $search . '%')
                          ->orWhere('company_name','like','%' . $search . '%');
                })
                ->where('created_by',$uid)
                ->orderBy('email_id')
                ->paginate(5);
        // return $data;
        return response()->json(['items' => $data->toArray()['data'],'pagination' => $data->nextPageUrl() ? true : false]);
    }

    public function getUser(Request $request)
    {
        $search = $request->get('search');
        $data = User::select(['id','first_name','last_name'])->where('first_name','like','%' . $search . '%')->orwhere('last_name','like','%' . $search . '%')->orderBy('first_name')->paginate(5);
        return response()->json(['items' => $data->toArray()['data'],'pagination' => $data->nextPageUrl() ? true : false]);

    }
    public function getAccounts(Request $request)
    {

        $search = $request->get('search');
        $uid = Auth::user()->id;
        $data = Account::select('*')
                ->where('name', 'like', '%' . $search . '%')
                ->orderBy('name')
                // ->where('created_by',$uid)
                ->paginate(5);
        return response()->json(['items' => $data->toArray()['data'], 'pagination' => $data->nextPageUrl() ? true : false]);
    }

    public function getContacts(Request $request)
    {

        $search = $request->get('search');
        $uid = Auth::user()->id;
        $data = Contact::select(['id','salutation','first_name','last_name'])
                ->where(function($query) use ($search) {
                    $query->where('first_name', 'like', '%' . $search . '%')
                        ->orWhere('last_name','like','%'.$search.'%');
                })
                ->orderBy('first_name')
                // ->where('created_by',$uid)
                ->paginate(5);
        return response()->json(['items' => $data->toArray()['data'], 'pagination' => $data->nextPageUrl() ? true : false]);
    }

    public function getOppts(Request $request)
    {

        $search = $request->get('search');
        $uid = Auth::user()->id;
        $data = Opportunities::select(['id','name'])
                ->where('name', 'like', '%' . $search . '%')
                ->orderBy('name')
                // ->where('created_by',$uid)
                ->paginate(5);
        return response()->json(['items' => $data->toArray()['data'], 'pagination' => $data->nextPageUrl() ? true : false]);
    }
}
