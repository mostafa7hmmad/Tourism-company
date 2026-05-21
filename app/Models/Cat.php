<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Cat extends Model
{
    protected $guarded=['id'];
    public function details(){

        return $this->hasOne('App\Models\Details');
    }
    public function clients(){

        return $this->hasMany('App\Models\Client');
    }
    public function city(){

        return $this->hasMany('App\Models\City');
    }
    use HasFactory;
}
