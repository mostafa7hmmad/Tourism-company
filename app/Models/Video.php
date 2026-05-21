<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Video extends Model
{
    protected $guarded=['id'];
    protected $fillable = [
        'name','vid','gallery_id'
    ];
    public function gallaries()
    {
        return $this->belongsTo(Gallary::class);
    }
    use HasFactory;
}
