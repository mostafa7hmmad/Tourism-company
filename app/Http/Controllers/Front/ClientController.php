<?php

namespace App\Http\Controllers\Front;

use App\Http\Controllers\Controller;
use App\Models\Cat;
use App\Models\Client;
use App\Models\News;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use PhpParser\Node\Expr\Cast\Array_;

class ClientController extends Controller
{
    public function book(Request $request){
        $data = $request->validate([
            'name' => 'required|string|max:191',
            'email' => 'required|email|max:191',
            'Packages' => 'required|string|max:1000',
            'phone' => 'required|string|max:191',
            'Arrival' => 'required|string|max:191',
            'Departure' => 'required|string|max:191',
            'Adults' => 'required|string|max:191',
            'child' => 'required|string|max:191',
            'country' => 'required|string|max:191',
            'cat_price' => 'required|string',
        ]);
        \Illuminate\Support\Facades\Mail::to('mhfarag938@gmail.com')->send(new \App\Mail\Contactme($data));

$client=Client::create([
'name'=>$data['name'],
'email'=>$data['email'],
'cat_price'=>$data['cat_price'],
'Packages'=>$data['Packages'],
'phone'=> $data['phone'],
'Arrival'=>$data['Arrival'],
'Departure'=>$data['Departure'],
'Adults'=>$data['Adults'],
'child'=>$data['child'],
'country'=>$data['country'],
]);
$client_id=$client->id;


DB::table('cat__clients')->insert([
    'cat_id'=>rand(1,8),
    'client_id'=>$client_id,
    'created_at'=>now(),
    'updated_at'=>now(),
]);
 $data['cats']=Cat::where('status','0')->select('name','id','price','img')
        ->OrderBy('id')
        ->get();
        $data['cats_2']=Cat::where('status','1')->select('name','id','price','img','day')
        ->OrderBy('id')
        ->get();
$data_master['master']=News::select('id','p_1','p_2','mail','phone','loca','img1','img2','img3')->first();

$data_client['client_data']=Client::all()->last();
return view('Front.Pages.display')->with($data_client)->with($data_master)->with($data);
    }

    public function client()
    {
        $data['cats']=Cat::where('status','0')->select('name','id','price','img')
        ->OrderBy('id')
        ->get();
        $data['cats_2']=Cat::where('status','1')->select('name','id','price','img','day')
        ->OrderBy('id')
        ->get();
$data['packages']=Cat::all();
        $data['master']=News::select('id','p_1','p_2','mail','phone','loca','img1','img2','img3')->first();
        return view('Front.Pages.clients')->with($data);
    }


}
