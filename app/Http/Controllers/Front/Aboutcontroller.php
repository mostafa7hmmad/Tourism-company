<?php

namespace App\Http\Controllers\Front;

use App\Http\Controllers\Controller;
use App\Models\News;
use App\Models\Cat;
use Illuminate\Http\Request;

class Aboutcontroller extends Controller
{
    public function about(){
$data['cats']=Cat::where('status','0')->select('name','id','price','img')
        ->OrderBy('id')
        ->get();
        $data['cats_2']=Cat::where('status','1')->select('name','id','price','img','day')
        ->OrderBy('id')
        ->get();

        $data['master']=News::select('id','p_1','p_2','mail','phone','loca','img1','img2','img3')->first();
        return view('Front.Pages.About')->with($data);
    }
}
