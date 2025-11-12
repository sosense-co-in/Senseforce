<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Account;
use App\Http\Requests\AccountStoreRequest;
use App\Permission;
use Carbon\Carbon;
use Illuminate\Support\Facades\DB;

class AccountController extends Controller
{


    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {


        // $modules = ['account', 'contacts', 'opportunity','quotation', 'contract', 'amc', 'copf', 'emails', 'call', 'task', 'meeting', 'todo', 'conveyance', 'cases', 'report','price', 'organization','setting','configuration'];

        // for ($i=0; $i < count($modules); $i++) {
        //     $actions = ['view', 'add', 'edit', 'delete'];
        //     for ($j=0; $j < count($actions); $j++) {
        //         Permission::create(['name'=> $actions[$j].'_'.$modules[$i],'guard_name'=>'web']);
        //     }
        // }

        // dd('done!');


        $user = Auth::user();
        $isManager = $this->isManager($user);
        // dd($isManager);
        if($isManager){
            $accounts = Account::orderBy('created_at', 'desc')->get();
        }else{
            $accounts = Account::orderBy('created_at', 'desc')->get();
        }
        return view('account.index', compact('accounts'));
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create()
    {
        return view('account.create');
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
 public function store(AccountStoreRequest $request)
{
    $validated = $request->validated();
    $user = Auth::user();

    // Generate customer code (case-insensitive check)
    $name = $request->name;
    $namePrefix = strtoupper(substr(preg_replace('/\s+/', '', $name), 0, 3));
    $cityPrefix = strtoupper(substr(preg_replace('/\s+/', '', $request->ship_city), 0, 3));
    
    // Check for existing name again (case-insensitive) as final validation
    $exists = Account::whereRaw('LOWER(name) = ?', [strtolower($name)])->exists();
    if ($exists) {
        return back()->withInput()->withErrors(['name' => 'This account name already exists. Please choose another.']);
    }

    // Generate serial number
    $count = Account::whereRaw('LOWER(customer_code) LIKE ?', [strtolower("%$namePrefix/$cityPrefix/%")])->count() + 1;
    $serial = str_pad($count, 3, '0', STR_PAD_LEFT);
    $customerCode = $namePrefix . '/' . $cityPrefix . '/' . $serial;

    try {
        // Create the account
        $account = Account::create([
            'name'           => $name,
            'phone'          => $request->phone,
            'fax_no'         => $request->fax_no,
            'email'          => $request->email,
            'website'        => $request->website,
            'type'           => $request->type,
            'industry'       => $request->industry,
            'no_of_emp'      => $request->employees,
            'sales_turnover' => $request->sales_turnover,
            'desc'           => $request->desc,
            'ship_addr'      => $request->ship_addr,
            'ship_city'      => $request->ship_city,
            'ship_state'     => $request->ship_state,
            'ship_country'   => $request->ship_country,
            'ship_zip'       => $request->ship_zip,
            'bill_addr'      => $request->bill_addr,
            'bill_city'      => $request->bill_city,
            'bill_state'     => $request->bill_state,
            'bill_country'   => $request->bill_country,
            'bill_zip'       => $request->bill_zip,
            'customer_code'  => $customerCode,
            'created_by'     => $user->id,
        ]);

        return redirect('/account')->with('flash_message', 'New account created successfully with Customer Code: ' . $customerCode);

    } catch (\Illuminate\Database\QueryException $e) {
        $errorCode = $e->errorInfo[1];
        if ($errorCode == 1062) {
            return back()->withInput()->withErrors(['name' => 'This account name already exists. Please choose another.']);
        }
        return back()->withInput()->withErrors(['error' => 'An error occurred while creating the account. Please try again.']);
    }
}

public function rules()
{
    return [
        'name' => 'required|unique:accounts,name',
        // ... your other validation rules
    ];
}


    /**
     * Display the specified resource.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function show($id)
    {

        $user = Auth::user();
        $account = Account::with(['contacts.calls','oppts','owner','modefied_by','quotes'])->where('id', $id)->firstOrFail();

        // dd($user['id'] );
        if ($user->id != $account->owner['id'] && $this->isManager($user) == false) {
            return abort(403,'Permission denied | You are not owner.');
        }


        //calls
        $calls = [];
        $today = Carbon::now();
        $upcomings = [];

        foreach ($account->contacts as $contact) {
           foreach ($contact->calls as $call) {
               # code...
               $calls[] = $call;
            //    dump($call);
           }
            //upcoming meetings
            foreach ($contact->meetings as $meet) {
                $start = Carbon::create($meet->start) ;
                $upcomings[] = $meet;
            }

            //upcoming tasks
            foreach ($contact->tasks as $task) {
                $due_date = Carbon::create($task->due_date) ;
                $upcomings[] = $task;
            }
        }
        $calls = collect($calls)->sortBy('created_at')->take(4);
        $upcomings = collect($upcomings)->sortBy('created_at')->take(4);

        return view('account.show',compact('account','calls','upcomings'));
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function edit($id)
    {
        $user = Auth::user();
        $account = Account::with('owner')->where('id', $id)->firstOrFail();

        if ($user->id != $account->owner['id'] && $this->isManager($user) == false) {
            return abort(403,'Permission denied | You are not owner.');
        }
        return view('account.edit', compact('account'));
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function update(AccountStoreRequest $request, $id)
    {
        // dd($request->all());

        $user = Auth::user();
        $account = Account::findOrFail($id);
        $account->update([
            'name'=>$request->name,
            'phone'=>$request->phone,
            'fax_no'=>$request->fax_no,
            'email'=>$request->email,
            'website'=>$request->website,
            'type'=>$request->type,
            'industry'=>$request->industry,
            'no_of_emp'=>$request->employees,
            'sales_turnover'=>$request->sales_turnover,
            'desc'=>$request->desc,
            'ship_addr'=>$request->ship_addr,
            'ship_city'=>$request->ship_city,
            'ship_state'=>$request->ship_state,
            'ship_country'=>$request->ship_country,
            'ship_zip'=>$request->ship_zip,
            'bill_addr'=>$request->bill_addr,
            'bill_city'=>$request->bill_city,
            'bill_state'=>$request->bill_state,
            'bill_country'=>$request->bill_country,
            'bill_zip'=>$request->bill_zip,
            'updated_by'=>$user->id,
        ]);
        return redirect('/account')->with('msg', 'Record has been Updated...!');
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function destroy($id)
    {
        DB::beginTransaction();

        try {

            $user = Auth::user();
            $account = Account::with('owner')->where('id', $id)->firstOrFail();

            if ($user->id != $account->owner['id'] && $this->isManager($user) == false) {
                return abort(403,'Permission denied | You are not owner.');
            }
            foreach ($account->contacts as $contact) {
                if (count($contact->calls) > 0) {
                    foreach ($contact->calls as $key => $value) {
                        $value->delete();
                    }
                }
                if (count($contact->meetings) > 0) {
                    foreach ($contact->meetings as $key => $value) {
                        $value->delete();
                    }
                }
                if (count($contact->tasks) > 0) {
                    foreach ($contact->tasks as $key => $value) {
                        $value->delete();
                    }
                }
            }
            $account->delete();
            DB::commit();

            return redirect('/account')->with('msg', 'Record has been Deleted...!');
            // all good
        } catch (\Exception $e) {
            DB::rollback();
            // something went wrong
            return redirect()->back()->with('msg', 'Something went wrong!');

        }
    }

    /**
     * AJAX: Check if account name exists (case-sensitive).
     *
     * @param \Illuminate\Http\Request $request
     * @return \Illuminate\Http\JsonResponse
     */
    public function checkNameExists(Request $request)
    {
        $name = $request->query('name');
        $exists = false;
        if ($name) {
            $exists = Account::where('name', $name)->exists();
        }
        return response()->json(['exists' => $exists]);
    }

    public function isManager($user){
        $isManager = $user->hasAnyRole(['Admin']);
        return $isManager;
    }
}
