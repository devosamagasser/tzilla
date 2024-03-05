<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Notifications\Notifiable;

class RequestData extends Model
{
    use HasFactory , Notifiable;

    public $table = 'request_datas';
    public $fillable = ['first_name','email','destination','subject','inquiry'];

}
