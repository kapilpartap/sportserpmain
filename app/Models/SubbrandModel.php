<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Support\Str;

class SubbrandModel extends Model
{
    use HasFactory;

    protected $table = 'subbrands';

    protected $fillable = [
        'id',
        'uid',
        'brand_id',
        'subbrand_name',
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

    public function brand()
    {
        return $this->belongsTo(BrandModel::class);
    }
}
