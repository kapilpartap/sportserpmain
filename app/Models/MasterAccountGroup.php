<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class MasterAccountGroup extends Model
{
    use HasFactory;

    protected $table = 'master_account_group'; 

    protected $fillable = [
        'id',
        'title',
        'status',        // 1 = Active, 0 = Inactive
        'del_status',    // 0 = Exists, 1 = Temp Deleted
        'created_at',
        'updated_at',
        'created_by',
    ];
}
