<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class DepartmentModel extends Model
{
    use HasFactory;

    protected $table = 'departments';

    protected $fillable = [
        'id',
        'uid',
        'department_name',
        'image',
        'status',
        'created_at',
        'updated_at'
    ];

    public $timestamps = true; 
}
