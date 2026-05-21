<?php

namespace App\Http\Controllers\Front;

use App\Http\Controllers\Controller;
use App\Models\Contact;
use App\Models\News;
use App\Models\Cat;
use Illuminate\Http\Request;

class Contactcontroller extends Controller
{
    public function contact(){


$data['cats']=Cat::where('status','0')->select('name','id','price','img')
        ->OrderBy('id')
        ->get();
        $data['cats_2']=Cat::where('status','1')->select('name','id','price','img','day')
        ->OrderBy('id')
        ->get();

        $data['master']=News::select('id','p_1','p_2','mail','phone','loca','img1','img2','img3')->first();

        return view('Front.Pages.contact')->with($data);
    }
    public function service(Request $request){

        $data=$request->validate([
            'name'=>'required|string|max:191',
            'phone'=>'required|string|max:191',
            'email'=>'required|email'
        ]);


Contact::create($data);
        return back()->with('message','Successfull');
    }
}
