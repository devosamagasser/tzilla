<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class SaharinaActivity extends Model
{
    use HasFactory;


    public function bahariyas(){
        return $this->hasMany(Bahariya::class,'saharina_activities_id','id')->where('type','Bahariya');
    }
     public function fayoums(){
        return $this->hasMany(Bahariya::class,'saharina_activities_id','id')->where('type','Fayoum');
    }
}
