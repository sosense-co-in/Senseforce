<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Designation;
use App\Account;
use App\Contact;
use Carbon\Carbon;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use App\Http\Requests\ContactStoreRequest;

class ContactController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        $user = Auth::user();
        $isManager = $this->isManager($user);
        // dd($isManager);
        if($isManager){
            $contacts = Contact::with(['account'])->orderBy('created_at', 'desc')->get();
            //  dd($contacts);
        }
        else{
            $contacts = Contact::with(['account'])->where('created_by',$user->id)->orderBy('created_at', 'desc')->get();
        }
        return view('contact.index', compact('contacts'));
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create()
    {

        return view('contact.create');
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function store(ContactStoreRequest $request)
    {
        $validated = $request->validated();

        // dd($request->all());
        $user = Auth::user();
        $contact = Contact::create($request->all() + ['created_by'=>$user->id]);

        return redirect('/contact')->with('flash_message', 'New record has been Created...!');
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

        $contact = Contact::with(['account.oppts','calls','owner','quotes','modefied_by','meetings','tasks'])->where('id', $id)->first();
        // dd($contact);
        if ($user->id != $contact->owner['id'] && $this->isManager($user) == false) {
            return abort(403,'Permission denied | You are not owner.');
        }

        $today = Carbon::now();
        // dd($today);
        $upcomings = [];

        //upcoming meetings
        foreach ($contact->meetings as $meet) {
            $start = Carbon::create($meet->start) ;
            // dump($start >= $today);
            $upcomings[] = $meet;
        }

        //upcoming tasks
        foreach ($contact->tasks as $task) {
            $due_date = Carbon::create($task->due_date) ;
            // dump($due_date >= $today);
            $upcomings[] = $task;
        }
        $upcomings = collect($upcomings)->sortBy('created_at');
        // dd($upcomings);
        // dd('stop');
        return view('contact.show',compact('contact','upcomings'));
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
        $contact = Contact::where('id', $id)->first();

        if ($user->id != $contact->owner['id'] && $this->isManager($user) == false) {
            return abort(403,'Permission denied | You are not owner.');
        }

        return view('contact.edit', compact('contact'));
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function update(ContactStoreRequest $request, $id)
    {
        // dd($request->all());
        $validated = $request->validated();

        $user = Auth::user();
        $contact = Contact::findOrFail($id);
        $contact->update($request->except(['selected_account']) + ['updated_by'=>$user->id]);
        return redirect('/contact')->with('msg', 'Record has been Updated...!');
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
            $contact = Contact::with('owner')->where('id', $id)->firstOrFail();

            if ($user->id != $contact->owner['id'] && $this->isManager($user) == false) {
                return abort(403,'Permission denied | You are not owner.');
            }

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
            $contact->delete();
            DB::commit();
            return redirect()->back()->with('msg', 'Record has been Deleted...!');
            //code...

        } catch (\Exception $e) {
            DB::rollback();
            // something went wrong
            return redirect()->back()->with('msg', 'Something went wrong!');

        }

    }
    public function isManager($user){
        $isManager = $user->hasAnyRole(['Admin']);
        return $isManager;
    }
}
