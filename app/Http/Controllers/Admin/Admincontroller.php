<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class Admincontroller extends Controller
{
    public function login()
    {

        return view('Admins.login');
    }
    public function dashboard()
    {

        return view('Admins.Dashboard.Dashboard');
    }

    public function dologin(Request $request )
    {
        $data=$request->validate([
            'email'=>'required|email|max:191',
            'password'=>'required|string',

                    ]);
if (!auth('admin')->attempt(['password'=>$data['password'],'email'=>$data['email']])) {
    return back();
} else {
    return redirect(route('Dashboard-us'));

}


    }
    public function logout()
    {
        auth('admin')->logout();
        return redirect(route('login-us'));
    }

}
