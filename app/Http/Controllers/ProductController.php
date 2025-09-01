<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\SubcategoryModel;
use App\Models\CategoryModel;
use App\Models\BrandModel;
use App\Models\SubbrandModel;
use App\Models\UomModel;
use App\Models\MasterTaxModel;
use Illuminate\Support\Facades\DB;
use App\Models\NutritionModel;
use App\Models\ProductVariantModel;
use App\Models\ProductModel;
use App\Models\PricingDetailsModel;
use App\Models\ProductItemcodeModel;
use Illuminate\Support\Str;


class ProductController extends Controller
{
    //Generate Unique Id
     private function generateUid($length = 10)
    {
        $characters = 'ABCDEFGHIJKLMNOPQRSTUVWXYZ0123456789';
        $uid = '';
        for ($i = 0; $i < $length; $i++) {
            $uid .= $characters[random_int(0, strlen($characters) - 1)];
        }
        return $uid;
    }

//Want Subcatgeories from Catgeories
    public function getSubcategories(Request $request)
    {
        $subcategories = SubcategoryModel::where('category_id', $request->category_id)
            ->where('status', 1)
            ->where('del_status', 0)
            ->get();

        return response()->json($subcategories);
    }
//     public function getSubbrands(Request $request)
// {
//     $subbrands = SubBrand::where('brand_id', $request->brand_id)->get();
//     return response()->json($subbrands);
// }
    

//For Product Detail Page
   public function details($id)
    {
        $product = DB::table('product')
            ->leftJoin('categories', 'categories.id', '=', 'product.category')
            ->leftJoin('brands', 'brands.id', '=', 'product.brand')
            ->leftJoin('master_taxes', 'master_taxes.id', '=', 'product.purchase_tax')
            ->leftJoin('uoms', 'uoms.id', '=', 'product.uom')
            ->select(
                'product.*',
                'categories.category_name',
                'brands.brand_name',
                'categories.department',
                'master_taxes.name as tax_name',
                'uoms.name as uom_name'
            )
            ->where('product.id', $id)
            ->first();
    
        if (!$product) {
            abort(404);
        }
    
        $nutritions = NutritionModel::where('product_id', $product->id)->get();
        $variants = DB::table('product_variants')
            ->where('product_id', $product->id)
            ->get()
            ->map(function ($variant) {
                // Assign batches dynamically using the same logic you mentioned
                $variant->batches = collect([
                    (object)[
                        'created_at' => $variant->created_at ?? now(),
                        // 'batch_no' => 'AUTO-' . strtoupper(Str::random(5)),
                        'purchase_price' => $variant->purchase_price,
                        'landing_cost' => $variant->landing_cost,
                        'mrp' => $variant->mrp,
                        'discount' => 0, // or use your custom logic here
                        'selling_price' => $variant->selling_price,
                        'normal_margin' => $variant->selling_margin,
                        'normal_selling_price' => $variant->selling_price,
                        'membership_margin' => $variant->membership_margin,
                        'membership_selling_price' => $variant->purchase_price + $variant->membership_margin,
                        'margin' => $variant->selling_margin,
                        'qty' => $variant->opening_qty,
                        'is_disabled' => 0
                    ]
                ]);
                return $variant;
            });
    
        $whereitemcode = ['product_id' => $product->id, 'del_status' => 0];
        $itemcode = ProductItemcodeModel::where($whereitemcode)->get();
    
        return view('inventory_productdetails', compact('product', 'nutritions', 'variants', 'itemcode'));
    }

    public function updateVariantPrice(Request $request)
    {
        $request->validate([
            'variant_id' => 'required|integer',
            'mrp' => 'required|numeric',
            'selling_price' => 'required|numeric'
        ]);
    
        DB::table('product_variants')
            ->where('id', $request->variant_id)
            ->update([
                'mrp' => $request->mrp,
                'selling_price' => $request->selling_price,
                'updated_at' => now()
            ]);
    
        return response()->json(['message' => 'Variant price updated']);
    }

    //AddType for ADD catgeory,SubCategory,UOM,Brand,TAXES
     public function addType(Request $request)
    {
        try {
            $type = $request->type;
            $value = $request->value;
    
            if (!$type || !$value) {
                return response()->json(['success' => false, 'message' => 'Missing type or value.']);
            }
    
            switch ($type) {
                case 'category':
                    $item = CategoryModel::create([
                        'category_name' => $value,
                        'uid' => $this->generateUid(),
                        'category_code' => strtoupper(substr($value, 0, 3)) . rand(100, 999),
                    ]);
                    break;
    
                case 'sub_category':
                    $categoryId = $request->category_id;
                    if (!$categoryId) {
                        return response()->json(['success' => false, 'message' => 'Category ID required for subcategory.']);
                    }
                    $item = SubcategoryModel::create([
                        'subcategory_name' => $value,
                        'category_id' => $categoryId,
                        'uid' => $this->generateUid(),
                    ]);
                    break;
    
                case 'brand':
                    $item = BrandModel::create([
                        'brand_name' => $value,
                        'uid' => $this->generateUid(),
                    ]);
                    break;
    
                case 'sub_brand':
                    $brandId = $request->brand_id;
                    if (!$brandId) {
                        return response()->json(['success' => false, 'message' => 'Brand ID required for sub brand.']);
                    }
                    $item = SubBrandModel::create([
                        'subbrand_name' => $value,
                        'brand_id' => $brandId,
                        'uid' => $this->generateUid(),
                    ]);
                    break;
    
                case 'uom':
                    $item = UomModel::create([
                        'name' => $value,
                        'uid' => $this->generateUid(),
                    ]);
                    break;
    
                case 'sales_tax':
                case 'purchase_tax':
                    $item = MasterTaxModel::create([
                        'name' => $value,
                        'rate' => 0, // default 0%
                        'uid' => $this->generateUid(),
                    ]);
                    break;
    
                default:
                    return response()->json(['success' => false, 'message' => 'Invalid type.']);
            }
    
            return response()->json(['success' => true, 'id' => $item->id, 'name' => $value]);
    
        } catch (\Exception $e) {
            \Log::error("AddType Error: " . $e->getMessage());
            return response()->json(['success' => false, 'message' => $e->getMessage()]);
        }
    }

    //Destroy Any Product
    public function destroy($id)
    {
        $product = ProductModel::findOrFail($id);
        $product->del_status = 1;
        $product->save();

        if($product)
        {
        return redirect()->back()->with('success', 'Product marked as deleted.');
    }
    else{
        return redirect()->back()->with('error', 'Something went wrong.');
    }
    }

//Edit Product
    public function edit($id)
    {
        $product = DB::table('product')
            ->leftJoin('categories', 'categories.id', '=', 'product.category')
            ->leftJoin('brands', 'brands.id', '=', 'product.brand')
            ->leftJoin('master_taxes', 'master_taxes.id', '=', 'product.purchase_tax')
            ->leftJoin('uoms', 'uoms.id', '=', 'product.uom')
            ->select(
                'product.*',
                'categories.category_name',
                'brands.brand_name',
                'categories.department',
                'master_taxes.name as tax_name',
                'uoms.name as uom_name',
                 'product.subcategory',
                 DB::raw('(SELECT subcategory_name FROM subcategories WHERE subcategories.id = product.subcategory) as sub_category_name')
            )
            ->where('product.id', $id)
            ->first();

        if (!$product) {
            abort(404);
        }

        $nutritions = NutritionModel::where('product_id', $product->id)->get();
    $variants = DB::table('product_variants')->where('product_id', $product->id)->get();
    $pricing = DB::table('pricing_details')->where('product_id', $product->id)->first();

        $categories = CategoryModel::where('status', 1)->where('del_status', 0)->get();
        $brands = BrandModel::where('status', 1)->where('del_status', 0)->get();
        $subbrands = SubbrandModel::where('status', 1)->where('del_status', 0)->get();
        $uoms = UomModel::where('status', 1)->where('del_status', 0)->get();
        $purchaseTaxes = MasterTaxModel::where('status', 1)->where('del_status', 0)->get();
        $salesTaxes = MasterTaxModel::where('status', 1)->where('del_status', 0)->get();

        // return view('inventory_productedit', compact(
        //     'product', 'nutritions', 'variants', 'categories', 'brands', 'subbrands', 'uoms', 'purchaseTaxes', 'salesTaxes','pricing'
        // ));
         return view('test3', compact(
            'product', 'nutritions', 'variants', 'categories', 'brands', 'subbrands', 'uoms', 'purchaseTaxes', 'salesTaxes','pricing'
        ));
    }

//Update Product
    public function update(Request $request)
    {
        // Step 1: Validate inputs
        $validated = $request->validate([
            'product_name' => 'required|string|max:255',
            'category' => 'nullable|integer',
            'brand' => 'required|integer',
            'uom' => 'required|integer',
            'purchase_tax' => 'nullable|integer',
            'sales_tax' => 'nullable|integer',
             'nutritions.*.name' => 'nullable|string|max:255',
        'nutritions.*.value' => 'nullable|string|max:255',
            // Add other validation rules as needed...
        ]);
   
        // Step 2: Update the product
        $product = ProductModel::findOrFail($request->id);
    
        $product->update([
            'item_code' => $request->item_code,
            'product_name' => $request->product_name,
            'print_name' => $request->print_name,
            'category' => $request->category,
            'subcategory' => $request->sub_category,
            'brand' => $request->brand,
            'sub_brand' => $request->sub_brand,
            'uom' => $request->uom,
            'hsn_code' => $request->hsn_code,
            'purchase_tax' => $request->purchase_tax,
            'sales_tax' => $request->sales_tax,
            'purchase_tax_including' => $request->has('purchase_tax_including'),
            'sales_tax_including' => $request->has('sales_tax_including'),
            'cess_percent' => $request->has('cess'),
            'ingredients' => $request->ingredients,
            'short_description' => $request->short_description,
            'description' => $request->description,
            'net_weight' => $request->net_weight,
            'purchase_price' => $request->purchase_price,
            'landing_cost' => $request->landing_cost,
            'mrp' => $request->mrp,
            'selling_discount' => $request->selling_discount,
            'selling_price' => $request->selling_price,
            'selling_margin' => $request->selling_margin,
            'minimum_quantity' => $request->min_qty,
            'opening_qty' => $request->opening_qty,
            'membership_margin' => $request->membership_margin,
        ]);
    
        // // Step 3: Update pricing (assumes 1:1 relationship)
        // $pricing = PricingDetailsModel::where('product_id', $product->id)->first();
        // if ($pricing) {
        //     $pricing->update([
        //         'purchase_price' => $request->purchase_price,
        //         'landing_cost' => $request->landing_cost,
        //         'mrp' => $request->mrp,
        //         'selling_discount' => $request->selling_discount,
        //         'selling_price' => $request->selling_price,
        //         'selling_margin' => $request->selling_margin,
        //         'min_qty' => $request->min_qty,
        //         'opening_qty' => $request->opening_qty,
        //         'membership_margin' => $request->membership_margin,
        //     ]);
        // }
    
//         // Step 4: Update nutritions
//         NutritionModel::where('product_id', $product->id)->delete(); // Clear old entries
// //         dd($request->nutritions);
// // die();
//         if ($request->has('nutritions')) {
//             foreach ($request->nutritions as $nutrition) {
//                 if (!empty($nutrition['name']) && !empty($nutrition['value'])) {
//                     NutritionModel::create([
//                         'uid' =>$product->product_uid,
//                         'product_id' => $product->id,
//                         'nutrition_name' => $nutrition['name'],
//                         'nutrition_value' => $nutrition['value'],
//                     ]);
//                 }
//             }
//         }

// Step 4: Update or insert nutritions without duplicating
// dd($request->nutritions);
// die();
// if ($request->has('nutritions')) {
//     foreach ($request->nutritions as $nutrition) {
//         $name = trim($nutrition['name'] ?? '');
//         $value = trim($nutrition['value'] ?? '');
//         $id = $nutrition['id'] ?? null;

//         // Ignore blank rows
//         if (empty($name) && empty($value)) {
//             continue;
//         }

//         if (!empty($id)) {
//             // Try to update existing record
//             $existing = NutritionModel::where('id', $id)
//                 ->where('product_id', $product->id)
//                 ->first();

//             if ($existing) {
//                 // Only update if values changed
//                 if ($existing->nutrition_name !== $name || $existing->nutrition_value !== $value) {
//                     $existing->update([
//                         'nutrition_name' => $name,
//                         'nutrition_value' => $value,
//                     ]);
//                 }
//             }
//         } else {
//     // Only insert if name and value are present
//     if (!empty($name) && !empty($value)) {
//         // Check for duplicate (optional but safe)
//         $duplicate = NutritionModel::where('product_id', $product->id)
//             ->where('nutrition_name', $name)
//             ->where('nutrition_value', $value)
//             ->first();

//         if (!$duplicate) {
//             NutritionModel::create([
//                 'uid' => $product->product_uid,
//                 'product_id' => $product->id,
//                 'nutrition_name' => $name,
//                 'nutrition_value' => $value,
//             ]);
//         }
//     }
// }

//     }
// }
if ($request->has('nutritions')) {
    $incomingNutritionIds = [];

    foreach ($request->nutritions as $nutrition) {
        // Existing: Update
        if (!empty($nutrition['id'])) {
            $existing = NutritionModel::find($nutrition['id']);
            if ($existing) {
                $existing->nutrition_name = $nutrition['name'];
                $existing->nutrition_value = $nutrition['value'];
                $existing->save();

                $incomingNutritionIds[] = $existing->id;
            }
        }
        // New: Insert
        elseif (!empty($nutrition['name']) || !empty($nutrition['value'])) {
            $new = new NutritionModel();
            $new->uid = generate_uid(); // your own UID function
            $new->product_id = $product->id;
            $new->nutrition_name = $nutrition['name'];
            $new->nutrition_value = $nutrition['value'];
            $new->save();

            $incomingNutritionIds[] = $new->id;
        }
    }

    // Optionally delete removed entries
    NutritionModel::where('product_id', $product->id)
        ->whereNotIn('id', $incomingNutritionIds)
        ->delete();
}


    
        // Step 5: Update or insert variants
        if ($request->has('variants')) {
            foreach ($request->variants as $variant) {
                $variantData = [
                    'product_id' => $product->id,
                    'variant' => $variant['variant'] ?? 'Guest Entry',
                    'item_code' => $variant['item_code'] ?? null,
                    'purchase_price' => $variant['purchase_price'] ?? 0,
                    'landing_cost' => $variant['landing_cost'] ?? 0,
                    'mrp' => $variant['mrp'] ?? 0,
                    'selling_discount' => $variant['discount'] ?? 0,
                    'selling_price' => $variant['selling_price'] ?? 0,
                    'selling_margin' => $variant['selling_margin'] ?? 0,
                    'minimum_qty' => $variant['min_qty'] ?? 0,
                    'membership_margin' => $variant['membership_margin'] ?? 0,
                    'updated_at' => now(),
                ];
    
                if (!empty($variant['id'])) {
                    // Update existing
                    DB::table('product_variants')
                        ->where('id', $variant['id'])
                        ->update($variantData);
                } else {
                    // Insert new
                    $variantData['uid'] = $this->generateUid(); // only for new records
        $variantData['created_at'] = now();
                }
            }
        }
    
        return redirect()->back()->with('success', 'Product updated successfully.');
    }


//Search Variant Of Product
    public function searchProductVariants(Request $request)
    {
        $query = $request->input('query');
    
        if ($query) {
            $variants = ProductVariantModel::where('variant', 'LIKE', '%' . $query . '%')
                ->select('variant', 'item_code', 'mrp')
                ->limit(10)
                ->get();
    
            return response()->json($variants);
        }
    
        return response()->json([]);
    }
    public function barcodeutility()
    {
        return view('barcodeutility'); 
    }
    
    public function add_variant_itemcode(Request $request)
    {
        $itemcode = ProductItemcodeModel::create([
            'product_id' => $request->product_id,
            'product_uid' => $request->product_unique_id,
            'product_variant_id' =>$request->product_variant_id,
            'itemcode' => $request->barcodes
            ]);
        if($itemcode){
            return response()->json(['success' => true, 'mssg' => 'Added Successfully !']);
        }else{
            return response()->json(['error' => true, 'mssg' => 'Something Went Wrong!']);
        }
    }
    
    public function delete_variant_itemcode(Request $request)
    {
        $product = ProductItemcodeModel::findOrFail($request->id);
        $result =  $product->update([
            'del_status' => 1,
        ]);
        if($result){
            return response()->json(['success' => true, 'mssg' => 'Deleted Successfully !']);
        }else{
            return response()->json(['error' => true, 'mssg' => 'Something Went Wrong!']);
        }
    }
}
