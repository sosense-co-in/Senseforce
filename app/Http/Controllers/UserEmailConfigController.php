<?php

namespace App\Http\Controllers;

use App\UserEmailConfig;
use App\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Crypt;
use Illuminate\Support\Facades\Session;

class UserEmailConfigController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        $accounts = UserEmailConfig::all();
        return view('userEmailConfig.index',compact('accounts'));
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create()
    {

        return view('userEmailConfig.create');
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function store(Request $request)
    {
        // dd($request->all());
         $is_exist = UserEmailConfig::where('user_id',$request->user)->first();
        if ($is_exist == null) {
            $this->validate($request, [
                'user'=>'required',
                'email'=> 'required',
                'password' => 'required',
                'host' => 'required',
                'port' => 'required',
                'encryption' => '',
            ]);

            $uid = Auth::user()->id;

            $plain = $request->password;
            $encrypted = Crypt::encrypt($plain);
            // dd($encrypted);
            UserEmailConfig::create([
                'user_id'=>$request->user,
                'username'=>$request->email,
                'password'=>$encrypted,
                'host'=>$request->host,
                'port'=>$request->port,
                'encryption'=>$request->encryption,

                'created_by'=>$uid
                ]);
            Session::flash('flash_message', 'Email Configuration has been Created.!');
            return redirect()->route('user-email-config.index');
        }else{
            Session::flash('flash_message', 'Email Configuration Already Exist.!');
            return redirect()->route('user-email-config.index');
        }

    }

    /**
     * Display the specified resource.
     *
     * @param  \App\CustEmailConfig  $custEmailConfig
     * @return \Illuminate\Http\Response
     */
    public function show(UserEmailConfig $userEmailConfig)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param  \App\CustEmailConfig  $userEmailConfig
     * @return \Illuminate\Http\Response
     */
    public function edit($id)
    {
        // dd($id);
        $accounts = UserEmailConfig::where('id',$id)->with('user')->first();
        return view('userEmailConfig.edit', compact('accounts'))->render();
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  \App\CustEmailConfig  $userEmailConfig
     * @return \Illuminate\Http\Response
     */
    public function update(Request $request, $id)
    {
        $this->validate($request,[
            'email'=> 'required',
            'password' => 'required',
            'host' => 'required',
            'port' => 'required',
            'encryption' => '',
        ]);
        $accounts = UserEmailConfig::findOrFail($id);

        $plain = $request->password;
        $encrypted = Crypt::encrypt($plain);

        $accounts->update([
            'username'=>$request->email,
            'password'=>$encrypted,
            'host'=>$request->host,
            'port'=>$request->port,
            'encryption'=>$request->encryption,

            'updated_by'=>Auth::user()->id]);
        Session::flash('flash_message', 'Email Configuration has been Updated.!');
        // flash()->success('Employee Status has been Updated.');
        return redirect()->route('user-email-config.index');
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  \App\CustEmailConfig  $userEmailConfig
     * @return \Illuminate\Http\Response
     */
    public function destroy(UserEmailConfig $userEmailConfig)
    {
        //
    }
}
