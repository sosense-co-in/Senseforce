<?php

namespace App\Http\Controllers;

use App\Account;
use App\Call;
use App\Contact;
use App\Country;
use App\Customer;
use App\Employee;
use App\Meeting;
use App\NewCall;
use App\FollowupCall;
use App\Notifications\MyFirstNotification;
use App\Opportunities;
use App\Organization;
use App\Quotation;
use App\Task;
use App\Todo;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Arr;
use Notification;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class HomeController extends Controller
{
    /**
     * Create a new controller instance.
     *
     * @return void
     */
    public function __construct()
    {
        $this->middleware('auth');
    }

    /**
     * Show the application dashboard.
     *
     * @return \Illuminate\Contracts\Support\Renderable
     */
    public function index()
    {
        $uid = Auth::user()->id;
        // check if organization exist or create
        $org = Organization::all()->count();
        $countries = Country::pluck('name', 'id');

        // dashboard data
        $employees = Employee::count();

        $allAccounts = Account::count();
        $myAccount = Account::where('created_by', $uid)->count();

        $myQuotes = Quotation::where('created_by', $uid)->count();
        $allQuotes = Quotation::count();

        $allContacts = Contact::count();
        $myContacts = Contact::where('created_by', $uid)->count();

        $allOppts = Opportunities::count();
        $myOppts = Opportunities::where('created_by', $uid)->count();

        $emp = Employee::where('fk_user_id', $uid)->with('managees')->first();

        if ($org == 0) {
            return view('masters.organization.first_create', compact('countries'));
        }
        $opptsToClose = Opportunities::with('owner')->where('stage','Working')->orderBy('updated_at', 'asc')->take(5)->get();
        // dd($opptsToClose);

        $today = Carbon::today()->format('Y-m-d');
        // dd($today);
        $myFollowups = FollowupCall::with('contact')
            ->where('created_by', $uid)
            // ->where('followup_date', $today)
            ->orderBy('followup_date', 'desc')
            ->limit(3)
            ->get();

        $todos = Todo::whereDate('due_date', '>=', $today)
            // ->where('is_complete', false)
            ->where('created_by', $uid)
            ->orderBy('due_date', 'asc')
            ->get();

        $statusCounts = Quotation::select('status', DB::raw('count(*) as total'))
        ->groupBy('status')
        ->pluck('total', 'status')
        ->toArray();

    return view('home', compact(
        'employees', 'allAccounts', 'allContacts', 'allOppts',
        'myAccount', 'myContacts', 'myOppts', 'emp',
        'allQuotes', 'myQuotes', 'opptsToClose',
        'myFollowups', 'todos', 'statusCounts'
    ));
    }

    public function sendNotification()
    {
        $user = Auth::user();

        $managers = $user->employee->managers;
        // dd($managers);
        $message = 'Hi this is gajanan';
        // Notification::send($managers, new MyFirstNotification($message));
        foreach ($user->notifications as $notification) {
            echo $notification->data['message'];
        }
        dd('sent');
    }
    public function markNotification()
    {
        $user = Auth::user()->employee;
        $user->unreadNotifications->markAsRead();

        return back();
    }
    public function config()
    {
        return view('configuration');
    }

    public function getFunnelData(){

        $oppts = Opportunities::groupBy('stage')
        ->selectRaw('stage as name, sum(amount) as value')
        ->orderBy('value','desc')
        ->get()->toArray();

        return $oppts;

    }
    public function getCallReport(){
        $uid = Auth::user()->id;

        $data = NewCall::selectRaw('count(*) as calls')->selectRaw("DATE_FORMAT(created_at,'%M-%Y') month")->where('created_by',$uid)
                ->groupBy('month')
                ->get();
        return response($data);

    }

    public function getOpptReport(){
        $uid = Auth::user()->id;

        $data =  Opportunities::selectRaw("count(*) as universe")
                ->selectRaw("DATE_FORMAT(created_at,'%M-%Y') month")
                ->groupBy('month')
                ->get();
        // data = DB::table('opportunities')
        //             ->select(
        //                 DB::raw("DATE_FORMAT(created_at,'%M-%Y') month"),
        //                 DB::raw('(SELECT count(*) FROM opportunities WHERE stage = "Working") as universe' ))
        //             // DB::raw('count(stage = "Market") market'),
        //             // DB::raw('count(stage = "Working") working'),
        //             // DB::raw('count(stage = "Buying") buying'),
        //             ->groupBy('month')
        //             ->get();
        // $data = DB::table('opportunities')
        //             ->select(
        //             DB::raw('count(stage = "Universe") uiverse'),
        //             DB::raw("DATE_FORMAT(created_at,'%M-%Y') month"))
        //             ->groupBy('month')
        //             ->get();

        // $response = [];

        // foreach ($oppts as $key => $oppt) {
        //     $data =
        // }
                // {
                //     month: 'Jan',
                //     universe: 40,
                //     market: 55,
                //     working: 6,
                //     buying: 1
                // },
        return response($data);

    }
    public function getMeetings()
    {
        $user = Auth::user();
        $today = Carbon::now();

        $meetings = Meeting::with(['meetingable', 'account'])
            ->where('created_by', $user->id)
            ->where('start', '>=', $today)
            ->orderBy('created_at', 'desc')
            ->take(5)
            ->get();
        return response($meetings);
    }
    public function getTasks()
    {
        $user = Auth::user();
        $today = Carbon::now()->format('Y-m-d');
        $tasks = Task::with(['taskable.account'])
            ->where('created_by', $user->id)
            ->whereDate('due_date', '>=', $today)
            ->orderBy('created_at', 'desc')
            ->take(5)
            ->get();
        return response($tasks);
    }
    public function myprofile()
    {
        $empId = Auth::user()->employee->id;
        $emp = Employee::where('id', $empId)->with(['organization', 'workHistories', 'dependants', 'education', 'emergency', 'user', 'managers', 'managees', 'designation', 'department'])->first();
        // dd($empId);
        return view('employee.show', compact('emp'));
    }

    

}
