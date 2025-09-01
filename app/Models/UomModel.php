<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Support\Str;

class UomModel extends Model
{
    use HasFactory;

    protected $table = 'uoms';

    protected $fillable = [
        'id',
        'uid',
        'name',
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
}
