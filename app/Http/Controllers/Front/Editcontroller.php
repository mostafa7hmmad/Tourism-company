<?php

namespace App\Http\Controllers\Front;

use App\Http\Controllers\Controller;
use App\Models\Cat;
use App\Models\Client;
use App\Models\News;
use Illuminate\Http\Request;

class Editcontroller extends Controller
{



    public function edit($id)
    {
        $data['cats']=Cat::where('status','0')->select('name','id','price','img')
        ->OrderBy('id')
        ->get();
        $data['cats_2']=Cat::where('status','1')->select('name','id','price','img','day')
        ->OrderBy('id')
        ->get();
        $data['packages']=Cat::all();
        $data['master']=News::select('id','p_1','p_2','mail','phone','loca','img1','img2','img3')->first();
        $data['clients_data']=Client::findOrFail($id);
        return view('Edit.Edit_data')->with($data);
    }




    public function update(Request $request )
    {
        $data = $this->validate($request, [
            'name'=>'required|string|max:191',
            'email'=>'required|email|max:191',
            'Packages'=>'required|string|max:1000',
            'phone'=>'required|string|max:191',
            'Arrival'=>'required|string|max:191',
            'Departure'=>'required|string|max:191',
            'Adults'=>'required|string|max:191',
            'child'=>'required|string|max:191',
            'country'=>'required|string|max:191',
            'cat_price' => 'required|string',
        ]);
        \Illuminate\Support\Facades\Mail::to('egypttoursguiders@gmail.com')->send(new \App\Mail\Contactme($data));
        Client::where('id',$request->id)->update($data);
        return redirect(route('display-us'))->with('message','Your Package Updated');
    }
    public function display(){
   $data['cats']=Cat::where('status','0')->select('name','id','price','img')
        ->OrderBy('id')
        ->get();
        $data['cats_2']=Cat::where('status','1')->select('name','id','price','img','day')
        ->OrderBy('id')
        ->get();
        $data_client['client_data']=Client::all()->last();
        $data['master']=News::select('id','p_1','p_2','mail','phone','loca','img1','img2','img3')->first();
return view('Front.Pages.display')->with($data_client)->with($data);
    }
}
