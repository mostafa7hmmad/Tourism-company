<?php

namespace App\Http\Controllers\Dashboard;

use App\Http\Controllers\Controller;
use App\Models\Gallary;
use App\Models\Video;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\File;

class Subvideocontroller extends Controller
{

    public function subvideos(){
    $data['subvideo']=Video::all();
        return view('Admins.Subvideo.subvideo')->with($data);
    }
    public function subvieoreat(){
    $data['gallary']=Gallary::select('id','name')->get();
        return view('Admins.Subvideo.create')->with($data);
    }
    public function storesubvideo(Request $request){

        $data=$request->validate([
            'name' =>'nullable|string|max:255',
            'gallery_id'=>'required|exists:gallaries,id',
            'vid' => 'required|mimes:mp4,mov,ogg,qt|max:20000'
          ]);
    if ($request->has('vid')) {
        $file= $request->file('vid') ;
        $ext = $file->getClientOriginalExtension();
        $filename = time().'.'.$ext;
        $puth='uploades/gallarey/photo/';
        $file->move($puth,$filename);
        $data['vid']=$filename;
    }
    Video::create($data);

    return redirect()->route('subvideo-us');
      }
      public function delete($id)
      {
          $data=Video::findOrFail($id);
          $imgae_path= 'uploades/gallarey/photo/'.$data->vid;
          if(File::exists($imgae_path)){
      File::delete($imgae_path);
          }

          $data->delete();

          return redirect(route('subvideo-us'));
      }
      public function edit($id){
    $data['gallary']=Gallary::select('id','name')->get();
        $data['vid']=Video::findOrFail($id);
        return view('Admins.Subvideo.edit')->with($data);
    }
    public function update(Request $request ,$id){
        $request->validate([
            'name' =>'nullable|string|max:255',
            'gallery_id'=>'required|exists:gallaries,id',
            'vid' => 'required|mimes:mp4,mov,ogg,qt|max:20000'

          ]);


          $gala= Video::findOrFail($id);
     $gala->update($request->except('vid'));
     if ($request->hasFile('vid')) {
         $destination= 'uploades/gallarey/photo/'.$gala->vid;
         if(File::exists($destination)){
             File::delete($destination);
         }
         $file=$request->file('vid');
         $ext=$file->getClientOriginalExtension();
         $filename= time().'.'.$ext;
         $file->move('uploades/gallarey/photo/',$filename);
         $gala->update(['vid'=>$filename]);
     }



          return redirect(route('subvideo-us'));

      }


    }
