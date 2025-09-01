<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class MasterEmployeeType extends Model
{
    protected $table = 'master_employees_type';

    protected $fillable = [
        'id',
        'role',
        'status',
        'del_status',
        'created_at',
        'updated_at',
        'created_by',
    ];

  
}
