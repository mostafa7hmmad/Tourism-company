<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Details extends Model
{
    protected $guarded=['id'];
    public function cats(){
        return $this->belongsTo('App\Models\Cat');
    }
    use HasFactory;
}
