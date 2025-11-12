<?php

namespace App\Http\Controllers;
use App\Email;
use App\User;
use App\Quotation;
use App\Customer;
use App\QuotationEmail;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Validation\Validator;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Support\Carbon;

class EmailController extends Controller
{
    public function getUserProfile()
    {
        $user = Auth::user();
        return response()->json([
            'name' => $user->first_name . ' ' . $user->last_name,
            'designation' => $user->employee->designation->name ?? '',
            'company' => config('app.name')
        ]);
    }

    public function index()
    {
        $uid = Auth::user()->id;
        if (Auth::user()->hasAnyRole(['Admin'])) {
            $emails = QuotationEmail::with(['quotation','account','sentBy'])->orderBy('created_at','desc')->get();

        } else {

            $emails = QuotationEmail::with(['quotation','account','sentBy'])->where('created_by',$uid)->orderBy('created_at','desc')->get();
        }
        // dd($emails);
        $users = User::select(['id','first_name','last_name'])
                        ->whereHas('employee')->get();
        return view('quotationEmail.index',compact('emails','users'));
    }
    public function show($id)
    {
        $email = QuotationEmail::where('id',$id)->with(['account','quotation'])->first();
        // dd($email);
        return view('quotationEmail.emailread',compact('email'));
    }
    public function compose(Request $request)
    {
    //     if(Auth::user()->hasAnyRole(['Admin','Manager']))
    //     {
    //          $data=Customer::all();
    //     }
    //     else
    //     {
    //         $data=Customer::
    //     }
    //    dd($data);
        return view('quotationEmail.compose');
    }

    public function filterEmails(Request $request)
    {
        $uid = Auth::user()->id;

        if (Auth::user()->hasAnyRole(['Admin'])) {
            $emails = QuotationEmail::query();

        }else{
            $emails = QuotationEmail::query();

            $emails->where('created_by',$uid);

        }

        // return $calls;
        if ($request->salesPerson != null) {
            $emails->where('created_by',$request->salesPerson);

        }

        if ($request->period != null) {
            // return $request->period;
            if ($request->period == 'today') {
                $emails->whereDate('created_at', Carbon::today());
            }elseif($request->period == 'yesterday'){
                $emails->whereDate('created_at', Carbon::yesterday());

            }elseif($request->period == 'week'){
                $emails->whereDate('created_at', '>', Carbon::now()->startOfWeek())
                        ->whereDate('created_at', '<', Carbon::now()->endOfWeek());
            }else{
                $emails->whereMonth('created_at', date('m'))
                ->whereYear('created_at', date('Y'));
            }

        }


        // if ($request->has('created_at')) {
        //     $users->where('created_at','>=', $request->created_at);
        // }
        $emails = $emails->with(['quotation','customer','sentBy'])->get();
        return view('quotationEmail.filter_result', compact('emails'));
    }



}
