<?php

namespace App\Http\Controllers\Front;

use App\Http\Controllers\Controller;
use App\Models\Cat;
use App\Models\Client;
use App\Models\Details;
use App\Models\News;
use Illuminate\Http\Request;

class Catcontroller extends Controller
{
    public function index()
    {
        // $data['details']=Details::select('id')->get();

        $data['cats']=Cat::where('status','0')->select('name','id','price','img')
        ->OrderBy('id')
        ->get();
        $data['cats_2']=Cat::where('status','1')->select('name','id','price','img','day')
        ->OrderBy('id')
        ->get();
        $data['master']=News::select('id','p_1','p_2','mail','phone','loca','img1','img2','img3')->first();
        $data['Data_count']=Client::count();
        return view('Front.Pages.index')->with($data);
    }
}
