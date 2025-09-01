<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Support\Str;

class SubcategoryModel extends Model
{
    use HasFactory;

    protected $table = 'subcategories';

    protected $fillable = [
        'id',
        'uid',
        'category_id',
        'subcategory_name',
        'status',
        'del_status',
        'created_at',
        'updated_at',
    ];

    protected static function boot()
    {
        parent::boot();

        static::creating(function ($model) {
            $model->uid = $model->uid ?? strtoupper(Str::random(4));
        });
    }

    public function category()
    {
        return $this->belongsTo(CategoryModel::class);
    }
}
