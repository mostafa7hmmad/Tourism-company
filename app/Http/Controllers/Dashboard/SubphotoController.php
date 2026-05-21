<?php

namespace App\Http\Controllers\Dashboard;

use App\Http\Controllers\Controller;
use App\Models\Gallary;
use App\Models\Photo;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\File;

class SubphotoController extends Controller
{

public function subphots(){
$data['subphoto']=Photo::all();
    return view('Admins.galarey.subphoto')->with($data);
}
public function subphotcreat(){
$data['Gallary']=Gallary::select('id','name')->get();
    return view('Admins.galarey.subphotoadd')->with($data);
}
public function storesubphoto(Request $request){

    $data=$request->validate([
        'name' =>'nullable|string|max:255',
        'gallery_id'=>'required|exists:gallaries,id',
         'img' =>'nullable|image|mimes:jpeg,png,jpg,gif,svg|max:2048',
      ]);
if ($request->has('img')) {
    $file= $request->file( 'img') ;
    $ext = $file->getClientOriginalExtension();
    $filename = time().'.'.$ext;
    $puth='uploades/gallarey/photo';
    $file->move($puth,$filename);
    $data['img']=$filename;
}
Photo::create($data);

return redirect()->route('subphoto-us');
  }
  public function delete($id)
  {
      $data=Photo::findOrFail($id);
      $imgae_path= 'uploades/gallarey/photo/'.$data->img;
      if(File::exists($imgae_path)){
  File::delete($imgae_path);
      }

      $data->delete();

      return redirect(route('subphoto-us'));
  }
  public function edit($id){
$data['Gallary']=Gallary::select('id','name')->get();

    $data["Photos"]=Photo::findOrFail($id);
    return view('Admins.galarey.subphotoedit')->with($data);
}
public function update(Request $request ,$id){
    $request->validate([
        'name' => 'nullable|string|max:255',
        'gallery_id'=>'required|exists:gallaries,id',
          'img' =>'nullable|image|mimes:jpeg,png,jpg,gif,svg|max:2048',
      ]);


      $gala= Photo::findOrFail($id);
     $gala->update($request->except('img'));

 if ($request->hasFile('img')) {
     $destination= 'uploades/gallarey/photo/'.$gala->img;
     if(File::exists($destination)){
         File::delete($destination);
     }
     $file=$request->file('img');
     $ext=$file->getClientOriginalExtension();
     $filename= time().'.'.$ext;
     $file->move('uploades/gallarey/photo/',$filename);
     $gala->update(['img'=>$filename]);

 }


      return redirect(route('subphoto-us'));

  }


}
