<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class POSSettingModel extends Model
{
    protected $table = 'pos_settings'; 

    protected $fillable = ['id','key', 'value', 'del_status','created_at','updated_at'];
}
