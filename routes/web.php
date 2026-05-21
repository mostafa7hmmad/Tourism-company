<?php

use App\Http\Controllers\Admin\Admincontroller;
use App\Http\Controllers\Admin\gallareycontroller as AdminGallareycontroller;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Controller;
use App\Http\Controllers\Dashboard\CatDashboardcontroller;
use App\Http\Controllers\Dashboard\galacontroller;
use App\Http\Controllers\Dashboard\SubphotoController;
use App\Http\Controllers\Dashboard\Subvideocontroller;
use App\Http\Controllers\Front\Aboutcontroller;
use App\Http\Controllers\Front\Catcontroller;
use App\Http\Controllers\Front\ClientController;
use App\Http\Controllers\Front\Contactcontroller;
use App\Http\Controllers\Front\Detailscontroller;
use App\Http\Controllers\Front\Editcontroller;
use App\Http\Controllers\Front\Gallareycontroller;
use App\Http\Controllers\Front\Newscontroller;
use App\Models\Admin;
use App\Http\Middleware\Auth;
use App\Http\Controllers\Front\TourController;
use App\Http\Controllers\Front\VidoeController;
use App\Models\News;
use Illuminate\Support\Facades\Artisan;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application. These
| routes are loaded by the RouteServiceProvider and all of them will
| be assigned to the "web" middleware group. Make something great!
|
*/

Route::get('/tours',[TourController::class,'tour'])->name('tours-us');
Route::get('/master/layout',[Controller::class,'master']);
Route::get('/contact',[Contactcontroller::class,'contact'])->name('contact-us');
Route::get('/About',[Aboutcontroller::class,'about'])->name('about-us');
Route::post('/index/service',[Contactcontroller::class,'service'])->name('service-us');
Route::get('/',[Catcontroller::class,'index'])->name('home-us');
Route::get('/clients',[ClientController::class,'client'])->name('client-us');
Route::get('/cat/details/{id}',[Detailscontroller::class,'details'])->name('details-us');
Route::get('/index/display',[Editcontroller::class,'display'])->name('display-us');
Route::post('/booking',[ClientController::class,'book'])->name('Booking-us');
Route::get('/photo',[Gallareycontroller::class,'photos'])->name('photos-us');
Route::get('/subgalary/{id}',[Gallareycontroller::class,'subgallary'])->name('subgallary');
Route::post('/news',[Newscontroller::class,'news'])->name('news-us');
Route::get('/index/edit/{id}',[Editcontroller::class,'edit'])->name('index.book.edit');
Route::post('/index/booking/update',[Editcontroller::class,'update'])->name('index.book.update');

Route::namespace('Admin')->group(function(){
    Route::get('/login',[Admincontroller::class,'login'])->name('login-us');
    Route::post('/dologin',[Admincontroller::class,'dologin'])->name('dologin-us');
//middleware start
    Route::middleware('adminAuth:admin')->group(function(){
        Route::get('/Dashboard',[Admincontroller::class,'dashboard'])->name('Dashboard-us');
        Route::get('/Dashborad/logout/',[Admincontroller::class,'logout'])->name('logout');

        Route::get('/Dashboard/galarey/',[galacontroller::class,'dgalarey'])->name('gallarey-us');
        //sub photo start

Route::get('/Dashboard/Subphoto/',[SubphotoController::class,'subphots'])->name('subphoto-us');
Route::get('Subphoto/creat',[SubphotoController::class,'subphotcreat'])->name('subphotocreat-us');
Route::post('/subphoto/store',[SubphotoController::class,'storesubphoto'])->name('Dashboard.subphoto.store');
Route::get('/subphoto/delete/{id}',[SubphotoController::class,'delete'])->name('Dashboard.subphoto.delete');
Route::get('/subphoto/edit/{id}',[SubphotoController::class,'edit'])->name('Dashboard.subphoto.edit');
Route::post('/subphoto/update/{id}',[SubphotoController::class,'update'])->name('Dashboard.subphoto.update');

        //sub photo end

        //sub Video start

Route::get('subvideo/',[Subvideocontroller::class,'subvideos'])->name('subvideo-us');
Route::get('subvideo/creat',[Subvideocontroller::class,'subvieoreat'])->name('subvideocreat-us');
Route::post('/subvideo/store',[Subvideocontroller::class,'storesubvideo'])->name('Dashboard.subvideo.store');
Route::get('/subvideo/delete/{id}',[Subvideocontroller::class,'delete'])->name('Dashboard.subvideo.delete');
Route::get('/subvideo/edit/{id}',[Subvideocontroller::class,'edit'])->name('Dashboard.subvideo.edit');
Route::post('/subvideo/update/{id}',[Subvideocontroller::class,'update'])->name('Dashboard.subvideo.update');

        //sub Video end

        Route::get('/Dashborad/gallary/edit/{id}',[galacontroller::class,'editgala'])->name('Dashboard.gallary.edit');
        Route::post('/Dashborad/gallary/update/{id}',[galacontroller::class,'update'])->name('Dashboard.gallary.update');
        Route::post('/Dashborad/vid/store',[galacontroller::class,'store'])->name('Dashboard.gallary.store');

        Route::get('/Dashborad/gallary/add',[galacontroller::class,'gallaryadd'])->name('Dashboard.gallaryadd');
              Route::get('/Dashboard/gallary/delete/{id}',[galacontroller::class,'delete'])->name('Dashboard.gallary.delete');

        Route::get('/Dashboard/cats/',[CatDashboardcontroller::class,'cat'])->name('Dashboard.cast');
        Route::get('/Dashboard/cats/delete/{id}',[CatDashboardcontroller::class,'delete'])->name('Dashboard.cast.delete');
        Route::get('/Dashborad/cats/edit/{id}',[CatDashboardcontroller::class,'edit'])->name('Dashboard.cat.edit');
        Route::post('/Dashborad/cats/update/{id}',[CatDashboardcontroller::class,'update'])->name('Dashboard.cats.update');
        Route::post('Dashborad/cats/store',[CatDashboardcontroller::class,'store'])->name('Dashboard.cats.store');
        Route::get('/Dashborad/cats/add',[CatDashboardcontroller::class,'catadd'])->name('Dashboard.catadd');
    });
});

// clear cach
Route::get('/clear', function() {
    Artisan::call('optimize:clear');
    return 'Done';
});
Route::get('/acounts', function() {
    $data['master']=News::select('id','p_1','p_2','mail','phone','loca','img1','img2','img3')->first();

    return view('my_accounts')->with($data);
});
