<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class BrandModel extends Model
{
    use HasFactory;

    protected $table = 'brands';

    protected $fillable = [
        'id',
        'uid',
        'brand_name',
        'brand_code',
        'parent_brand',
        'description',
        'image',
        'status',
        'del_status',
        'created_at',
        'updated_at',
    ];
}
