<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class CategoryModel extends Model
{
    use HasFactory;

    protected $table = 'categories'; 

    protected $fillable = [
        'id',
        'uid',
        'department',
        'category_name',
        'category_code',
        'parent_category',
        'description',
        'image',
        'status',
        'del_status',
        'created_at',
        'updated_at',
    ];
}
