<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class NutritionModel extends Model
{
    use HasFactory;
     protected $table = 'nutritions';

    protected $fillable = [
        'product_id',
        'id',
        'uid',
        'nutrition_name',
        'nutrition_value',
        'status',
        'del_status',
        'created_at',
        'updated_at',
    ];

    public function product()
    {
        return $this->belongsTo(ProductModel::class);
    }
}
?>