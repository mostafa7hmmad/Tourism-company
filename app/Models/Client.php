<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Client extends Model
{
    protected $fillable = ['name', 'email', 'phone','Packages','Arrival','Departure','Adults','child','country','cat_price'];
    protected $guarded=['id'];
    public function cats(){

        return $this->belongsToMany('App\Models\Cat');
    }
    use HasFactory;
}
