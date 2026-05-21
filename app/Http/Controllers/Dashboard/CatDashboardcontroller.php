<?php

namespace App\Http\Controllers\Dashboard;

use App\Http\Controllers\Controller;
use App\Models\Cat;
use App\Models\Gallarey;
// use Faker\Core\File;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Facades\Storage;
use Intervention\Image\File as ImageFile;

use function PHPUnit\Framework\fileExists;

class CatDashboardcontroller extends Controller
{
public function cat(){



$data['cats']=Cat::all();
return view('Admins.Cats.cat')->with($data);
}



public function delete($id)
{
    $data=Cat::findOrFail($id);
    $imgae_path= 'uploades/cats/'.$data->img;
    if(File::exists($imgae_path)){
File::delete($imgae_path);
    }

    $data->delete();

    return redirect(route('Dashboard.cast'));
}
public function edit($id){
    $data["cat"]=Cat::findOrFail($id);
    return view('Admins.Cats.Edit')->with($data);
}

public function update(Request $request ,$id){
   $request->validate([
         'name'=>'required|string|max:255',
         'price'=>'required|string|max:255',
         'day'=>'required|string|max:255',
         'img' =>'nullable|image|mimes:jpeg,png,jpg,gif,svg|max:2048',
     ]);



     $cat= Cat::findOrFail($id);
     $cat->update($request->except('img'));
if ($request->hasFile('img')) {
    $destination= 'uploades/cats/'.$cat->img;
    if(File::exists($destination)){
        File::delete($destination);
    }
    $file=$request->file('img');
    $ext=$file->getClientOriginalExtension();
    $filename= time().'.'.$ext;
    $file->move('uploades/cats/',$filename);
    $cat->update(['img'=>$filename]);
}



     return redirect(route('Dashboard.cast'));

 }


public function catadd(){
    return view('Admins.Cats.add');
}

 public function store(Request $request){

    $data=$request->validate([
        'name'=>'required|string|max:255',
         'price'=>'required|string|max:255',
         'day'=>'required|string|max:255',
         'img' => 'nullable|image|mimes:jpeg,png,jpg,gif,svg|max:2048',
      ]);
if ($request->has('img')) {
    $file= $request->file( 'img') ;
    $ext = $file->getClientOriginalExtension();
    $filename = time().'.'.$ext;
    $puth='uploades/cats';
    $file->move($puth,$filename);
    $data['img']=$filename;
}
Cat::create([
    'name'=> $request->name,
    'price'=> $request->price,
    'day'=> $request->day,
    'img'=> $data['img'],
]);

return redirect()->route('Dashboard.cast');
  }




}
