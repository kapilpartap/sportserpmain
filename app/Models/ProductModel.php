<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use App\Models\NutritionModel;
use App\Models\PricingDetailsModel;
use App\Models\CategoryModel;
use App\Models\BrandModel;

class ProductModel extends Model
{
    use HasFactory;
      protected $table = 'product';

    // These are the columns that can be mass assigned (fillable using create() or update())
  protected $fillable = [
   'id','product_uid','item_code', 'product_name', 'print_name', 'category', 'subcategory', 'brand',
    'subbrand', 'uom', 'hsn_code', 'purchase_tax', 'sales_tax',
    'purchase_tax_including', 'sales_tax_including','manage_multiple_batch', 'cess_percent', 
    'ingredients', 'short_description', 'description', 'net_weight','purchase_tax','purchase_price','landing_cost','mrp','selling_discount',
    'selling_price','selling_margin','minimum_qunatity','opening_qty','aval_qty','sale_qty','membership_margin',
     'status', 'del_status', 'created_at', 'updated_at',
];


    /**
     * A product has many nutrition entries.
     */
    public function nutritions()
    {
        return $this->hasMany(NutritionModel::class, 'product_id', 'id');
    }

public function productVariants()
{
    return $this->hasMany(ProductVariantModel::class, 'product_id','id');
}
}