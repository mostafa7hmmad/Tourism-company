<?php

namespace App\Http\Controllers\Dashboard;

use App\Http\Controllers\Controller;
use App\Models\Gallarey;
use App\Models\Gallary;
use App\Models\Vidoes;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Facades\Storage;

class galacontroller extends Controller
{
    public function dgalarey(){
        $data['image']=Gallary::all();
        return view('Admins.galarey.galarey')->with($data);
    }
    public function delete($id)
    {
        $data=Gallary::findOrFail($id);
        $imgae_path= 'uploades/gallarey/'.$data->img;
        if(File::exists($imgae_path)){
    File::delete($imgae_path);
        }

        $data->delete();

        return redirect(route('gallarey-us'));
    }
    public function editgala($id){
        $data["Gallarey"]=Gallary::findOrFail($id);
        return view('Admins.galarey.edit')->with($data);
    }
    public function update(Request $request ,$id){
     $request->validate([
            'name'=>'required|string|max:255',
              'img' =>'nullable|image|mimes:jpeg,png,jpg,gif,svg|max:2048',
          ]);


          $gala= Gallary::findOrFail($id);
     $gala->update($request->except('img'));
     if ($request->hasFile('img')) {
         $destination= 'uploades/gallarey/'.$gala->img;
         if(File::exists($destination)){
             File::delete($destination);
         }
         $file=$request->file('img');
         $ext=$file->getClientOriginalExtension();
         $filename= time().'.'.$ext;
         $file->move('uploades/gallarey/',$filename);
         $gala->update(['img'=>$filename]);

     }


          return redirect(route('gallarey-us'));

      }


     public function gallaryadd(){
        return view('Admins.galarey.add');
    }
    public function store(Request $request){

        $data=$request->validate([
         'name'=>'required|string|max:255',
         'img' => 'nullable|image|mimes:jpeg,png,jpg,gif,svg|max:2048',
          ]);
    if ($request->has('img')) {
        $file= $request->file('img') ;
        $ext = $file->getClientOriginalExtension();
        $filename = time().'.'.$ext;
        $puth='uploades/gallarey';
        $file->move($puth,$filename);
        $data['img']=$filename;
    }
    Gallary::create([
        'img'=> $data['img'],
        'name'=> $data['name'],
    ]);

    return redirect()->route('gallarey-us');
      }


}


