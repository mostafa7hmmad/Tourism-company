<?php

namespace App\Http\Controllers\Front;

use App\Http\Controllers\Controller;
use App\Models\Cat;
use App\Models\City;
use App\Models\Details;
use App\Models\News;
use App\Models\PLace_city;
use Illuminate\Http\Request;

class Detailscontroller extends Controller
{
    public function details($id)
    {
        $data['cats']=Cat::where('status','0')->select('name','id','price','img')
        ->OrderBy('id')
        ->get();
        $data['cats_2']=Cat::where('status','1')->select('name','id','price','img','day')
        ->OrderBy('id')
        ->get();

        $data['details']=Details::where('cat_id',$id)->get();
        $data['city']=City::where('cat_id',$id)->get();
        $data['places']=PLace_city::where('citie_id',$id)->get();
        $data['master']=News::select('id','p_1','p_2','mail','phone','loca','img1','img2','img3')->first();
        return view('Front.Pages.Details')->with($data);
    }
}
