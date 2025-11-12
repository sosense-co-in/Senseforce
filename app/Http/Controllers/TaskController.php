<?php

namespace App\Http\Controllers;

use App\Task;
use App\Contact;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Validator;
use App\Http\Requests\TaskStoreRequest;

class TaskController extends Controller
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
            $task = Task::with('taskable')->orderBy('created_at','desc')->get();
            // dd($task);
        }
        else{
            $task = Task::with('taskable')->where('created_by',$user->id)->orderBy('created_at','desc')->get();
        }
        return view('tasks.index',compact('task'));
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create()
    {
        // provide the contact list so the view's compact('contact') has a value
        $contact = Contact::pluck('first_name', 'id');
        return view('tasks.create', compact('contact'));
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function store(TaskStoreRequest $request)
    {
        $validated = $request->validated();

        $user = Auth::user();
        $task = Task::create([
            'subject'=>$request->subject,
            'status'=>$request->status,
            'taskable_id'=>$request->contact,
            'taskable_type' =>'App\Contact',
            'priority'=>$request->priority,
            'due_date'=>$request->dua_date,
            'description'=>$request->description,
            'reminder'=>$request->reminder,
            'date'=>$request->rem_date,
            'time'=>$request->rem_time,
            'created_by'=>$user->id,
        ]);

       // dd($task);

        return redirect('/tasks')->with('msg', 'New record has been Created...!');

    }

    /**
     * Display the specified resource.
     *
     * @param  \App\Task  $task
     * @return \Illuminate\Http\Response
     */
    public function show($id)
    {
        $user = Auth::user();

        $task = Task::with(['taskable','owner','modefied_by'])->where('id',$id)->first();
        //dd($task);

        if ($user->id != $task->owner['id'] && $this->isManager($user) == false) {
            return abort(403,'Permission denied | You are not owner.');
        }
        return view('tasks.show',compact('task'));
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param  \App\Task  $task
     * @return \Illuminate\Http\Response
     */
    public function edit($id)
    {
        $user = Auth::user();
        $task = Task::where('id', $id)->first();

        if ($user->id != $task->owner['id'] && $this->isManager($user) == false) {
            return abort(403,'Permission denied | You are not owner.');
        }

        //dd($task);
        $contacts = Contact::all();
        return view('tasks.edit',compact('task','contacts'));
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  \App\Task  $task
     * @return \Illuminate\Http\Response
     */
    public function update(TaskStoreRequest $request, $id)
    {
        $validated = $request->validated();

        $user = Auth::user();
        $data_1 = Task::findOrFail($id);

        $data_1->update([
            'subject'=>$request->subject,
            'status'=>$request->status,
            'taskable_id'=>$request->contact,
            'priority'=>$request->priority,
            'due_date'=>$request->dua_date,
            'description'=>$request->description,
            'reminder'=>$request->reminder,
            'date'=>$request->rem_date,
            'time'=>$request->rem_time,

            'updated_by'=>$user->id,
        ]);

        return redirect('/tasks')->with('msg', 'Record has been Updated...!');

    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  \App\Task  $task
     * @return \Illuminate\Http\Response
     */
    public function destroy($id)
    {
        $task = Task::findOrFail($id);
        $task->delete();
        return redirect('/tasks')->with('msg', 'Record has been Deleted...!');


    }

    public function submitTask(Request $request)
    {
       // console.log('hiii');
        // return $request->all();
        $user = Auth::user();
        $validator = Validator::make($request->all(), [
            'task_subject'=>'required',
            'task_contact_id'=>'required',
            'task_status'=>'required'
        ]);
        if($validator->passes()){

            $task = Task::create([
                'subject'=>$request->task_subject,
                'status'=>$request->task_status,
                'taskable_id'=>$request->task_contact_id,
                'taskable_type'=>($request->task_to_lead == null)? 'App\Contact' : 'App\Lead',
                'priority'=>$request->priority,
                'due_date'=>$request->dua_date,
                'description'=>$request->task_description,
                'reminder'=>$request->reminder,
                'date'=>$request->rem_date,
                'time'=>$request->rem_time,
                'created_by'=>$user->id,
            ]);
            return response(['success'=>'success'],200);
        }else{
            return response()->json($validator->errors());

        }
    }
    public function isManager($user){
        $isManager = $user->hasAnyRole(['Admin']);
        return $isManager;
    }

    public function changeTaskStatus($id)
    {
        $task = Task::findOrFail($id);
        $task->status = ($task->status == 'Open') ? 'Complete' : 'Open';
        $task->save();

        return back();
    }
}
