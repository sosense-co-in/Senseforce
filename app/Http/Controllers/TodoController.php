<?php

namespace App\Http\Controllers;

use App\Todo;
use Illuminate\Auth\Events\Validated;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

use function Ramsey\Uuid\v1;

class TodoController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        $user = Auth::user();
        $todos = Todo::with('owner')->where('created_by', $user->id)->orderBy('created_at', 'desc')->get();
        // dd($todos);
        return view('todo.index', compact('todos'));
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create()
    {
        return view('todo.create');
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function store(Request $request)
    {

        $request->validate([
            'subject' => 'required',
        ]);
        $user = Auth::user();
        $todo = new Todo();
        $todo->subject = $request->subject;
        $todo->due_date = $request->dueDate;
        $todo->created_by = $user->id;
        $todo->save();
        return redirect()->route('todo.index')->with('msg', "new Record added succesfully");
    }

    /**
     * Display the specified resource.
     *
     * @param  \App\Todo  $todo
     * @return \Illuminate\Http\Response
     */
    public function show(Todo $todo)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param  \App\Todo  $todo
     * @return \Illuminate\Http\Response
     */
    public function edit($id)

    {
        // dd($id);
        $todo = Todo::find($id);
        return view('todo.edit', compact('todo'));
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  \App\Todo  $todo
     * @return \Illuminate\Http\Response
     */
    public function update(Request $request, Todo $todo)
    {
        // dd($request->all());
        $request->validate([
            'subject' => 'required',
        ]);
        // $todo = new Todo();
        $todo->subject = $request->subject;
        $todo->due_date = $request->dueDate;
        $todo->save();
        return redirect()->route('todo.index')->with('msg', "new Record Updated succesfully");
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  \App\Todo  $todo
     * @return \Illuminate\Http\Response
     */
    public function destroy($id)
    {
        $todo = Todo::Find($id);
        $todo->delete();
        return redirect()->route('todo.index')->with('msg', 'Todo Deleted Succesfully');
    }
    public function status(Request $request, $id)
    {
        $todo = Todo::find($id);
        $status = $request->status;
        $todo->is_complete = (int) $status;
        $todo->save();

        return response(['message' => 'Todo updated successfully', 'success' => true, 'todo' => $todo]);
    }
}
