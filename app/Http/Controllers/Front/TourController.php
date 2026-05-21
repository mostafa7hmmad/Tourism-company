<?php

namespace App\Http\Controllers\Front;

use App\Http\Controllers\Controller;
use App\Models\Cat;
use App\Models\News;
use Illuminate\Http\Request;

class TourController extends Controller
{
    public function tour(){
        $data['cats']=Cat::where('status','0')->select('name','id','price','img')
        ->OrderBy('id')
        ->get();
        $data['cats_2']=Cat::where('status','1')->select('name','id','price','img','day')
        ->OrderBy('id')
        ->get();
        $data['master']=News::select('id','p_1','p_2','mail','phone','loca','img1','img2','img3')->first();
        $data['tours']=Cat::all();
        return view('Front.Pages.tours')->with($data);
    }
}
