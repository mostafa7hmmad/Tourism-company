<?php

namespace App\Http\Controllers;

use App\Models\News;
use App\Models\Siting;
use Illuminate\Foundation\Auth\Access\AuthorizesRequests;
use Illuminate\Foundation\Validation\ValidatesRequests;
use Illuminate\Routing\Controller as BaseController;

class Controller extends BaseController
{
    public function master(){


        $data['master']=News::select('id','p_1','p_2','mail','phone','loca','img1','img2','img3')->first();
return view('Master.layout')->with($data);
    }
    use AuthorizesRequests, ValidatesRequests;
}
