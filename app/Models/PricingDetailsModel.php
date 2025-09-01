<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class PricingDetailsModel extends Model
{
    use HasFactory;
     protected $table = 'pricing_details';

    protected $fillable = [
        'id',
        'product_id',
        'purchase_price',
        'landing_cost',
        'mrp',
        'selling_discount',
        'selling_price',
        'selling_margin',
        'minimum_qty',
        'opening_qty',
        'membership_margin',
        'uid',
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