<?php

namespace App\Http\Controllers;

use App\Contact;
use App\Meeting;
use App\NewCall;
use App\Task;
use Illuminate\Database\Eloquent\Relations\MorphTo;
use Illuminate\Http\Request;
use Illuminate\Support\Collection;
use Carbon\Carbon;
use App\User;
use Illuminate\Support\Facades\DB;
use App\Opportunities;

class ReportController extends Controller
{
    public function dcr()
    {

        $call = NewCall::with(['new_callable' => function(MorphTo $morphTo){
            $morphTo->morphWith([
                Contact::class => ['account']
            ]);
        }])->first();
        // dd($call->new_callable->account['name']);
        //calls
        $calls = NewCall::with(['new_callable' => function(MorphTo $morphTo){
            $morphTo->morphWith([
                Contact::class => ['account']
            ]);
        },'owner'])->get();
        // dump($calls);

        //tasks
        $tasks = Task::with(['taskable'=> function(MorphTo $morphTo){
            $morphTo->morphWith([
                Contact::class => ['account']
            ]);
        },'owner'])->get();
        // dump($tasks);

        //meetings
        $meetings = Meeting::with(['meetingable'=> function(MorphTo $morphTo){
            $morphTo->morphWith([
                Contact::class => ['account']
            ]);
        },'owner'])->get();
        // dump($meetings);

        $newCollection = new Collection();
        $records = $newCollection->merge($tasks)->merge($calls)->merge($meetings)->sortBy('created_at');

        $users = User::select(['id', 'first_name', 'last_name'])
            ->whereHas('employee')->get();

        return view('report.dcr', compact('records','users'));

    }

    public function dcrFilter(Request $request){

        $calls = NewCall::query();
        $tasks = Task::query();
        $meetings = Meeting::query();

        if ($request->salesPerson != null) {
            $calls->where('created_by', $request->salesPerson);
            $tasks->where('created_by', $request->salesPerson);
            $meetings->where('created_by', $request->salesPerson);
        }
        
        if ($request->period != null) {
            // return $request->period;
            if ($request->period == 'today') {
                $calls->whereDate('created_at', Carbon::today());
                $tasks->whereDate('created_at', Carbon::today());
                $meetings->whereDate('created_at', Carbon::today());
            } elseif ($request->period == 'yesterday') {
                $calls->whereDate('created_at', Carbon::yesterday());
                $tasks->whereDate('created_at', Carbon::yesterday());
                $meetings->whereDate('created_at', Carbon::yesterday());
            } elseif ($request->period == 'week') {
                $calls->whereDate('created_at', '>', Carbon::now()->startOfWeek())
                    ->whereDate('created_at', '<', Carbon::now()->endOfWeek());
                $tasks->whereDate('created_at', '>', Carbon::now()->startOfWeek())
                    ->whereDate('created_at', '<', Carbon::now()->endOfWeek());
                $meetings->whereDate('created_at', '>', Carbon::now()->startOfWeek())
                    ->whereDate('created_at', '<', Carbon::now()->endOfWeek());
            } elseif($request->period == 'month') {
                $calls->whereMonth('created_at', date('m'))
                    ->whereYear('created_at', date('Y'));
                $tasks->whereMonth('created_at', date('m'))
                    ->whereYear('created_at', date('Y'));
                $meetings->whereMonth('created_at', date('m'))
                    ->whereYear('created_at', date('Y'));
            }else{
                if ($request->customDate != null) {
                    $calls->whereDate('created_at', $request->customDate);
                    $tasks->whereDate('created_at', $request->customDate);
                    $meetings->whereDate('created_at', $request->customDate);
                }
            }
        }

        $calls = $calls->with(['new_callable' => function (MorphTo $morphTo) {
            $morphTo->morphWith([
                Contact::class => ['account']
            ]);
        }, 'owner'])->get();
        // dump($calls);

        //tasks
        $tasks = $tasks->with(['taskable' => function (MorphTo $morphTo) {
            $morphTo->morphWith([
                Contact::class => ['account']
            ]);
        }, 'owner'])->get();
        // dump($tasks);

        //meetings
        $meetings = $meetings->with(['meetingable' => function (MorphTo $morphTo) {
            $morphTo->morphWith([
                Contact::class => ['account']
            ]);
        }, 'owner'])->get();
        // dump($meetings);

        $newCollection = new Collection();
        $records = $newCollection->merge($tasks)->merge($calls)->merge($meetings)->sortBy('created_at');

        return view('report.dcr_filter_result', compact('records'));
    }
    public function platform()
    {
        //opportunities

        $oppts = Opportunities::with(['owner', 'account'])->orderBy('created_at', 'desc')->get();

        $users = User::select(['id', 'first_name', 'last_name'])
            ->whereHas('employee')->get();

        return view('report.platform', compact('oppts', 'users'));
    }
    public function platformFilter(Request $request)
    {


        $oppts = Opportunities::query();


        // return $oppts;
        if ($request->salesPerson != null) {
            $oppts->where('created_by', $request->salesPerson);
        }
        if ($request->status != null) {
            $oppts->where('stage', $request->status);
        }
        if ($request->period != null) {
            // return $request->period;
            if ($request->period == 'today') {
                $oppts->whereDate('created_at', Carbon::today());
            } elseif ($request->period == 'yesterday') {
                $oppts->whereDate('created_at', Carbon::yesterday());
            } elseif ($request->period == 'week') {
                $oppts->whereDate('created_at', '>', Carbon::now()->startOfWeek())
                    ->whereDate('created_at', '<', Carbon::now()->endOfWeek());
            } else {
                $oppts->whereMonth('created_at', date('m'))
                    ->whereYear('created_at', date('Y'));
            }
        }
        $data = $oppts->with(['owner', 'account'])->get();

        return view('report.platform_filter_result', compact('data'));
    }

    public function getPlatformTotalAmount(Request $request){

        $oppts = Opportunities::query();

        if ($request->salesPerson != null) {
            $oppts->where('created_by', $request->salesPerson);
        }


        $opptsAmount = $oppts->groupBy('stage')
            ->selectRaw('stage, sum(amount) as sum')
            ->get();


        $result = [];
            # code...
            foreach ($opptsAmount as $key => $oppt) {
                if ($oppt['stage'] == 'Universe') {
                    $result['universe'] = $oppt['sum'] ?? 00;
                }elseif ($oppt['stage'] == 'Market'){
                    $result['market'] = $oppt['sum'] ?? 00;

                }elseif ($oppt['stage'] == 'Working'){
                    $result['working'] = $oppt['sum'] ?? 00;

                }else{
                    $result['buying'] = $oppt['sum'] ?? 00;

                }
            }
            $checkUniverse = key_exists('universe',$result);
            if (!$checkUniverse) {
                $result['universe'] =  00;
            }
            $checkMarket = key_exists('market',$result);
            if (!$checkMarket) {
                $result['market'] =  00;
            }
            $checkWorking = key_exists('working',$result);
            if (!$checkWorking) {
                $result['working'] =  00;
            }
            $checkBuying = key_exists('buying',$result);
            if (!$checkBuying) {
                $result['buying'] =  00;
            }

            // dd($result);
        return response($result);
    }

    function reportBySalsePerson(){
        $salesPersons = User::whereHas('employee.designation')->with(['employee','oppts'=>function($query){
            $query->where('stage','Buying');

        }])->withCount(['calls','accounts','oppts'])->get();
        // dd($salesPersons);
        return view('report.salesPerson',compact('salesPersons'));
    }

    function salsePersonReport($id){
        $user = User::findOrFail($id);
        // dd($user);
        return view('report.salesPersonReport');
    }
}
