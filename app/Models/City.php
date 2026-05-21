<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class City extends Model
{
    protected $guarded=['id'];
    public function place_city(){

        return $this->hasMany('App\Models\PLace_city');
    }
    public function cats(){
        return $this->belongsTo('App\Models\Cat');
    }
    use HasFactory;
}
