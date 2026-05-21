<?php

namespace App\Http\Controllers\Front;

use App\Http\Controllers\Controller;
use App\Models\Gallarey;
use App\Models\Gallary;
use App\Models\News;
use App\Models\Photo;
use App\Models\Video;
use App\Models\Cat;
use Illuminate\Http\Request;

class Gallareycontroller extends Controller
{
    public function photos()
    {
        $data['cats']=Cat::where('status','0')->select('name','id','price','img')
        ->OrderBy('id')
        ->get();
        $data['cats_2']=Cat::where('status','1')->select('name','id','price','img','day')
        ->OrderBy('id')
        ->get();
        $data['gallarey']=Gallary::select('id','name','img')->get();
        $data['master']=News::select('id','p_1','p_2','mail','phone','loca','img1','img2','img3')->first();
        return view('Front.Pages.galarey')->with($data);
    }
    public function subgallary($id)
    {
        $data['subgallary']=Photo::where('gallery_id',$id)->get();
        $data['subgvideo']=Video::where('gallery_id',$id)->get();

        $data['master']=News::select('id','p_1','p_2','mail','phone','loca','img1','img2','img3')->first();
        return view('Front.Pages.subgallary')->with($data);
    }
}
