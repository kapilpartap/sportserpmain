<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class ProductVariantModel extends Model
{
    use HasFactory;

    protected $table = 'product_variants';

    protected $primaryKey = 'id';

    public $incrementing = true;

    protected $keyType = 'int';

    public $timestamps = true;

    protected $fillable = [
        'id',
        'p_uid',
        'product_id',
        'variant',
        'item_code',
        'purchase_price',
        'landing_cost',
        'mrp',
        'selling_discount',
        'selling_price',
        'selling_margin',
        'minimum_qty',
        'opening_qty',
        'membership_margin',
        'status',
        'del_status',
        'created_at',
        'updated_at',
    ];

    /**
     * Optional: Define relationship to Product model (if it exists)
     */
    public function product()
    {
        return $this->belongsTo(ProductModel::class, 'product_id');
    }
}
