<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ProductItemcodeModel extends Model
{
    use HasFactory;
     protected $table = 'product_itemcode';

    protected $fillable = [
        'id',
        'product_id',
        'product_uid',
        'product_variant_id',
        'itemcode',
        'del_status',
        'created_at',
        'updated_at'
    ];

    public function product()
    {
        return $this->belongsTo(ProductModel::class);
    }
}
?>