<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class RequestData extends Model
{
    use HasFactory;

    public $table = 'request_datas';
    public $fillable = ['first_name','email','destination','subject','inquiry'];

}
