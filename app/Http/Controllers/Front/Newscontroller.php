<?php

namespace App\Http\Controllers\Front;

use App\Http\Controllers\Controller;
use App\Models\News;
use App\Models\Siting;
use Illuminate\Http\Request;

class Newscontroller extends Controller
{
    public function news(Request $request){
        $data=$request->validate([
            'email'=>'required|email'
        ]);
Siting::create($data);
return back()->with('message','Successfull');
    }
}


