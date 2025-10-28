<?php

namespace App\Http\Controllers;
use App\Models\CategoryModel;
use App\Models\BrandModel;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use App\Models\ProductModel;
use App\Models\PricingDetailsModel;
use App\Models\NutritionModel;
use App\Models\SubcategoryModel;
use App\Models\SubbrandModel;
use App\Models\UomModel;
use App\Models\MasterTaxModel;
use App\Models\ProductVariantModel;
use App\Models\DepartmentModel;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;


class InventoryController extends Controller
{

    // Genrate Unique Id
    private function generateUid($length = 10)
    {
        $characters = 'ABCDEFGHIJKLMNOPQRSTUVWXYZ0123456789';
        $uid = '';
        for ($i = 0; $i < $length; $i++) {
            $uid .= $characters[random_int(0, strlen($characters) - 1)];
        }
        return $uid;
    }

//View Product Page
// public function product()
// {
//     $products = DB::table('product')
//     ->where('product.del_status', 0)
//         ->leftJoin('categories', 'product.category', '=', 'categories.id')
//         ->leftJoin('brands', 'product.brand', '=', 'brands.id')
//         ->leftjoin('pricing_details','product.id','=','pricing_details.product_id')
//         ->select(
//             'product.*',
//             'categories.category_name',
//             'brands.brand_name',
//             'pricing_details.opening_qty'
//         )
//         ->get();

//     return view('inventory_product', compact('products'));
// }
    public function product()
    {
        $products = DB::table('product')
        ->where('product.del_status', 0)
            ->leftJoin('categories', 'product.category', '=', 'categories.id')
            ->leftJoin('brands', 'product.brand', '=', 'brands.id')
            ->leftjoin('pricing_details','product.id','=','pricing_details.product_id')
            ->select(
                'product.*',
                'categories.category_name',
                'brands.brand_name',
                'pricing_details.opening_qty'
            )
            ->get();
    
        return view('inventory_product', compact('products'));
    }
//Create Product
    // public function productcreate()
    // {
    //     $categories = CategoryModel::where('status', 1)->where('del_status', 0)->get();
    //     $brands = BrandModel::where('status', 1)->where('del_status', 0)->get();
    //     $subbrands = SubbrandModel::where('status', 1)->where('del_status', 0)->get();
    //     $uoms = UomModel::where('status', 1)->where('del_status', 0)->get();
    //     $purchaseTaxes = MasterTaxModel::where('status', 1)->where('del_status', 0)->get();
    //     $salesTaxes = MasterTaxModel::where('status', 1)->where('del_status', 0)->get();
        
    //      $lastProduct = ProductModel::whereNotNull('item_code')->orderBy('id', 'desc')->first();
    //       dd($lastProduct?->item_code);
    // $nextItemCode = null;

    // if ($lastProduct && preg_match('/^item(\d+)$/i', $lastProduct->item_code, $matches)) {
    //     $nextNumber = str_pad($matches[1] + 1, 2, '0', STR_PAD_LEFT); // ensures like item04
    //     $nextItemCode = 'item' . $nextNumber;
    // }
    
    //     return view('inventory_productcreate', compact(
    //         'categories',
    //         'brands',
    //         'subbrands',
    //         'uoms',
    //         'purchaseTaxes',
    //         'salesTaxes',
    //          'nextItemCode'
    //     ));
    // }
    public function productcreate()
    {
        $categories = CategoryModel::where('status', 1)->where('del_status', 0)->get();
        $brands = BrandModel::where('status', 1)->where('del_status', 0)->get();
        $subbrands = SubbrandModel::where('status', 1)->where('del_status', 0)->get();
        $uoms = UomModel::where('status', 1)->where('del_status', 0)->get();
        $purchaseTaxes = MasterTaxModel::where('status', 1)->where('del_status', 0)->get();
        $salesTaxes = MasterTaxModel::where('status', 1)->where('del_status', 0)->get();
    
        $nextItemCode = null;
    
        $lastProduct = ProductModel::whereNotNull('item_code')
            ->orderBy('id', 'desc')
            ->first();
    
        if ($lastProduct && preg_match('/^([a-zA-Z\-]*)(\d+)$/', $lastProduct->item_code, $matches)) {
            $prefix = $matches[1]; // any alphabetic or dash prefix (e.g., abc, nsp, PRD-)
            $number = (int)$matches[2]; // numeric part (e.g., 00123)
    
            // Preserve leading zeros
            $numLength = strlen($matches[2]);
            $nextNumber = str_pad($number + 1, $numLength, '0', STR_PAD_LEFT);
    
            $nextItemCode = $prefix . $nextNumber;
        }
        
        //  return view('test2', compact(
        //     'categories',
        //     'brands',
        //     'subbrands',
        //     'uoms',
        //     'purchaseTaxes',
        //     'salesTaxes',
        //     'nextItemCode'
        // ));
    
        return view('inventory_productcreate', compact(
            'categories',
            'brands',
            'subbrands',
            'uoms',
            'purchaseTaxes',
            'salesTaxes',
            'nextItemCode'
        ));
    }

    
    //Store Product
    public function storeProducttest(Request $request)
    {
        try {
    // dd($request->all());
            foreach (['category', 'sub_category', 'brand', 'sub_brand', 'uom', 'sales_tax', 'purchase_tax'] as $field) {
                if (!is_numeric($request->$field)) {
                    $request->merge([$field => null]);
                }
            }
    
            $validated = $request->validate([
                'item_code' => 'nullable|string',
                'product_name' => 'nullable|string|max:255',
                'print_name' => 'nullable|string|max:255',
                'hsn_code' => 'nullable|string|max:50',
                'ingredients' => 'nullable|string',
                'short_description' => 'nullable|string',
                'description' => 'nullable|string',
                'net_weight' => 'nullable|string',
                'nutritions' => 'nullable|array',
                'nutritions.*.name' => 'nullable|string',
                'nutritions.*.value' => 'nullable|string',
                'purchase_price' => 'nullable|numeric',
                'landing_cost' => 'nullable|numeric',
                'mrp' => 'nullable|numeric',
                'selling_discount' => 'nullable|numeric',
                'selling_price' => 'nullable|numeric',
                'selling_margin' => 'nullable|numeric',
                'min_qty' => 'nullable|integer',
                'opening_qty' => 'nullable|numeric',
                'membership_margin' => 'nullable|numeric',
                'myTextarea' => 'nullable|string',
                'variant_options' => 'nullable|array',
                'variant_options.*.name' => 'nullable|string',
                'variant_options.*.values' => 'nullable|string',
                'tax_including' => 'nullable|in:0,1',
    
                'sub_category' => [
                    'nullable',
                    'integer',
                    function ($attribute, $value, $fail) {
                        if ($value != 0 && !DB::table('subcategories')->where('id', $value)->exists()) {
                            $fail('The selected sub category is invalid.');
                        }
                    },
                ],
                'sub_brand' => [
                    'nullable',
                    'integer',
                    function ($attribute, $value, $fail) {
                        if ($value != 0 && !DB::table('subbrands')->where('id', $value)->exists()) {
                            $fail('The selected sub brand is invalid.');
                        }
                    },
                ],
                'brand' => 'nullable|integer|exists:brands,id',
                'uom' => 'nullable|integer|exists:uoms,id',
                'sales_tax' => 'nullable|integer|exists:master_taxes,id',
                'category' => 'nullable|integer|exists:categories,id'
            ]);
    
            DB::beginTransaction();
    
            $product = ProductModel::create([
                'item_code' => $request->item_code,
                'product_name' => $request->product_name,
                'print_name' => $request->print_name,
                'category' => $request->category,
                'subcategory' => !empty($request->sub_category) ? $request->sub_category : 0,
                'brand' => $request->brand,
                'subbrand' => !empty($request->sub_brand) ? $request->sub_brand : 0,
                'uom' => $request->uom,
                'hsn_code' => $request->hsn_code,
                'purchase_tax' => $request->purchase_tax,
                'sales_tax' => $request->sales_tax,
                'manage_multiple_batch' => $request->has('manage_multiple_batch') ? 1 : 0,
                'cess_percent' => $request->has('cess') ? 1 : 0,
                'ingredients' => $request->ingredients,
                'short_description' => $request->short_description,
                'description' => $request->description,
                'net_weight' => $request->net_weight,
                'product_uid' => $this->generateUid(),
                'purchase_price' => $request->purchase_price,
                'landing_cost' => $request->landing_cost,
                'mrp' => $request->mrp,
                'selling_discount' => $request->selling_discount,
                'selling_price' => $request->selling_price,
                'selling_margin' => $request->selling_margin,
                'minimum_quantity' => $request->min_qty,
                'opening_qty' => $request->opening_qty,
                'membership_margin' => $request->membership_margin,
                'tax_including' => $request->tax_including,
            ]);
    
            // Safety Check: If product not created, rollback
            if (!$product || !$product->id) {
                DB::rollBack();
                return redirect()->back()->with('error', 'Product creation failed.');
            }
    
            // Process Variants from myTextarea
            $textareaContent = $request->input('myTextarea');
            $decodedTextarea = [];
    
            if ($textareaContent) {
                try {
                    $decodedTextarea = json_decode($textareaContent, true);
                } catch (\Exception $e) {
                    Log::error('Failed to decode myTextarea JSON: ' . $e->getMessage());
                }
            }
    
            $variantsToProcess = [];
            if ($decodedTextarea) {
                foreach ($decodedTextarea as $rowKey => $rowData) {
                    if (str_starts_with($rowKey, 'row_') && !empty($rowData)) {
                        foreach ($rowData as $nestedKey => $nestedValue) {
                            if (preg_match('/^(\w+)\[(\d+)\]\[(\w+)\]$/', $nestedKey, $matches)) {
                                $mainKey = $matches[1];
                                $index = (int)$matches[2];
                                $field = $matches[3];
                                if ($mainKey === 'variants') {
                                    if (!isset($variantsToProcess[$index])) {
                                        $variantsToProcess[$index] = [];
                                    }
                                    $variantsToProcess[$index][$field] = $nestedValue;
                                }
                            }
                        }
                    }
                }
            }
    
            $variantsToProcess = array_values($variantsToProcess);
    
            foreach ($variantsToProcess as $variant) {
                if (!isset($variant['variant']) || !isset($variant['item_code'])) {
                    continue;
                }
    
                $sanitized = [
                    'purchase_price' => is_numeric($variant['purchase_price'] ?? null) ? $variant['purchase_price'] : 0,
                    'landing_cost' => is_numeric($variant['landing_cost'] ?? null) ? $variant['landing_cost'] : 0,
                    'mrp' => is_numeric($variant['mrp'] ?? null) ? $variant['mrp'] : 0,
                    'selling_discount' => is_numeric($variant['selling_discount'] ?? null) ? $variant['selling_discount'] : 0,
                    'selling_price' => is_numeric($variant['selling_price'] ?? null) ? $variant['selling_price'] : 0,
                    'selling_margin' => is_numeric($variant['selling_margin'] ?? null) ? $variant['selling_margin'] : 0,
                    'minimum_qty' => is_numeric($variant['min_qty'] ?? null) ? $variant['min_qty'] : 0,
                    'opening_qty' => is_numeric($variant['opening_qty'] ?? null) ? $variant['opening_qty'] : 0,
                    'membership_margin' => is_numeric($variant['membership_margin'] ?? null) ? $variant['membership_margin'] : 0,
                ];
    
                ProductVariantModel::create([
                    'uid' => $this->generateUid(),
                    'product_id' => $product->id,
                    'variant' => $variant['variant'],
                    'item_code' => $variant['item_code'],
                    'purchase_price' => $sanitized['purchase_price'],
                    'landing_cost' => $sanitized['landing_cost'],
                    'mrp' => $sanitized['mrp'],
                    'selling_discount' => $sanitized['selling_discount'],
                    'selling_price' => $sanitized['selling_price'],
                    'selling_margin' => $sanitized['selling_margin'],
                    'minimum_qty' => $sanitized['minimum_qty'],
                    'opening_qty' => $sanitized['opening_qty'],
                    'membership_margin' => $sanitized['membership_margin'],
                ]);
            }
    
            // --- Nutrition Part (Unchanged as you requested) ---
            if ($request->nutritions && is_array($request->nutritions)) {
                Log::debug('Nutritions received:', $request->nutritions);
                foreach ($request->nutritions as $nutri) {
                    if (!empty($nutri['name']) && !empty($nutri['value'])) {
                        NutritionModel::create([
                            'product_id' => $product->id,
                            'uid' => $this->generateUid(),
                            'nutrition_name' => $nutri['name'],
                            'nutrition_value' => $nutri['value'],
                            'created_at' => now(),
                            'updated_at' => now(),
                        ]);
                        Log::debug('Nutrition created:', ['name' => $nutri['name'], 'value' => $nutri['value']]);
                    } else {
                        Log::warning('Skipping empty nutrition row:', $nutri);
                    }
                }
            }
    
            DB::commit();
            return redirect()->route('productpagecreate')->with('success', 'Product created successfully.');
    
        } catch (\Exception $e) {
            DB::rollBack();
            Log::error('Product store error: ' . $e->getMessage(), [
                'trace' => $e->getTraceAsString(),
                'request_data' => $request->all()
            ]);
    
            return redirect()->back()->with('error', "Something went wrong: {$e->getMessage()}");
        }
    }

    private function generateNextItemCode()
    {
        $lastItem = DB::table('product')
            ->select('item_code')
            ->whereNotNull('item_code')
            ->orderBy('id', 'desc') // or orderByRaw if you prefer
            ->first();
    
        if ($lastItem && preg_match('/([a-zA-Z]+)(\d+)/', $lastItem->item_code, $matches)) {
            $prefix = $matches[1];
            $number = (int)$matches[2];
            $nextNumber = str_pad($number + 1, strlen($matches[2]), '0', STR_PAD_LEFT);
            return $prefix . $nextNumber;
        }
    
        return 'ABC01'; // default starting code
    }

    public function storeProduct(Request $request)
    {
        try {
    
            foreach (['category', 'sub_category', 'brand', 'sub_brand', 'uom', 'sales_tax', 'purchase_tax'] as $field) {
                if (!is_numeric($request->$field)) {
                    $request->merge([$field => null]);
                }
            }
    
            $validated = $request->validate([
                'item_code' => 'nullable|string',
                'product_name' => 'nullable|string|max:255',
                'print_name' => 'nullable|string|max:255',
                'hsn_code' => 'nullable|string|max:50',
                'ingredients' => 'nullable|string',
                'short_description' => 'nullable|string',
                'description' => 'nullable|string',
                'net_weight' => 'nullable|string',
                'nutritions' => 'nullable|array',
                'nutritions.*.name' => 'nullable|string',
                'nutritions.*.value' => 'nullable|string',
                'purchase_price' => 'nullable|numeric',
                'landing_cost' => 'nullable|numeric',
                'mrp' => 'nullable|numeric',
                'selling_discount' => 'nullable|numeric',
                'selling_price' => 'nullable|numeric',
                'selling_margin' => 'nullable|numeric',
                'min_qty' => 'nullable|integer',
                'opening_qty' => 'nullable|numeric',
                'membership_margin' => 'nullable|numeric',
                'myTextarea' => 'nullable|string',
                'variant_options' => 'nullable|array',
                'variant_options.*.name' => 'nullable|string',
                'variant_options.*.values' => 'nullable|string',
                'tax_including' => 'nullable|in:0,1',
    
                'sub_category' => [
                    'nullable',
                    'integer',
                    function ($attribute, $value, $fail) {
                        if ($value != 0 && !DB::table('subcategories')->where('id', $value)->exists()) {
                            $fail('The selected sub category is invalid.');
                        }
                    },
                ],
                'sub_brand' => [
                    'nullable',
                    'integer',
                    function ($attribute, $value, $fail) {
                        if ($value != 0 && !DB::table('subbrands')->where('id', $value)->exists()) {
                            $fail('The selected sub brand is invalid.');
                        }
                    },
                ],
                'brand' => 'nullable|integer|exists:brands,id',
                'uom' => 'nullable|integer|exists:uoms,id',
                'sales_tax' => 'nullable|integer|exists:master_taxes,id',
                'category' => 'nullable|integer|exists:categories,id'
            ]);
    
            DB::beginTransaction();
    
            $product = ProductModel::create([
                // 'item_code' => $request->item_code,
                'item_code' => $request->filled('item_code') ? $request->item_code : $this->generateNextItemCode(),
    
                'product_name' => $request->product_name,
                'print_name' => $request->print_name,
                'category' => $request->category,
                'subcategory' => !empty($request->sub_category) ? $request->sub_category : 0,
                'brand' => $request->brand,
                'subbrand' => !empty($request->sub_brand) ? $request->sub_brand : 0,
                'uom' => $request->uom,
                'hsn_code' => $request->hsn_code,
                'purchase_tax' => $request->purchase_tax,
                'sales_tax' => $request->sales_tax,
                'manage_multiple_batch' => $request->has('manage_multiple_batch') ? 1 : 0,
                'cess_percent' => $request->has('cess') ? 1 : 0,
                'ingredients' => $request->ingredients,
                'short_description' => $request->short_description,
                'description' => $request->description,
                'net_weight' => $request->net_weight,
                'product_uid' => $this->generateUid(),
                'purchase_price' => $request->purchase_price,
                'landing_cost' => $request->landing_cost,
                'mrp' => $request->mrp,
                'selling_discount' => $request->selling_discount,
                'selling_price' => $request->selling_price,
                'selling_margin' => $request->selling_margin,
                'minimum_quantity' => $request->min_qty,
                'opening_qty' => $request->opening_qty,
                'membership_margin' => $request->membership_margin,
                'purchase_tax_including' => $request->has('purchase_tax_including') ? 1 : 0,
                'sales_tax_including' => $request->has('sales_tax_including') ? 1 : 0,
            ]);
    
            // Safety Check: If product not created, rollback
            if (!$product || !$product->id) {
                DB::rollBack();
                return redirect()->back()->with('error', 'Product creation failed.');
            }
    
            // Process Variants from myTextarea
            $textareaContent = $request->input('myTextarea');
            $decodedTextarea = [];
    
            if ($textareaContent) {
                try {
                    $decodedTextarea = json_decode($textareaContent, true);
                } catch (\Exception $e) {
                    Log::error('Failed to decode myTextarea JSON: ' . $e->getMessage());
                }
            }
    
            $variantsToProcess = [];
            if ($decodedTextarea) {
                foreach ($decodedTextarea as $rowKey => $rowData) {
                    if (str_starts_with($rowKey, 'row_') && !empty($rowData)) {
                        foreach ($rowData as $nestedKey => $nestedValue) {
                            if (preg_match('/^(\w+)\[(\d+)\]\[(\w+)\]$/', $nestedKey, $matches)) {
                                $mainKey = $matches[1];
                                $index = (int)$matches[2];
                                $field = $matches[3];
                                if ($mainKey === 'variants') {
                                    if (!isset($variantsToProcess[$index])) {
                                        $variantsToProcess[$index] = [];
                                    }
                                    $variantsToProcess[$index][$field] = $nestedValue;
                                }
                            }
                        }
                    }
                }
            }
    
            $variantsToProcess = array_values($variantsToProcess);
            $variantData = [];
            foreach ($variantsToProcess as $variant) {
                if (!isset($variant['variant']) || !isset($variant['item_code'])) {
                    continue;
                }
    
                $sanitized = [
                    'purchase_price' => is_numeric($variant['purchase_price'] ?? null) ? $variant['purchase_price'] : 0,
                    'landing_cost' => is_numeric($variant['landing_cost'] ?? null) ? $variant['landing_cost'] : 0,
                    'mrp' => is_numeric($variant['mrp'] ?? null) ? $variant['mrp'] : 0,
                    'selling_discount' => is_numeric($variant['selling_discount'] ?? null) ? $variant['selling_discount'] : 0,
                    'selling_price' => is_numeric($variant['selling_price'] ?? null) ? $variant['selling_price'] : 0,
                    'selling_margin' => is_numeric($variant['selling_margin'] ?? null) ? $variant['selling_margin'] : 0,
                    'minimum_qty' => is_numeric($variant['min_qty'] ?? null) ? $variant['min_qty'] : 0,
                    'opening_qty' => is_numeric($variant['opening_qty'] ?? null) ? $variant['opening_qty'] : 0,
                    'membership_margin' => is_numeric($variant['membership_margin'] ?? null) ? $variant['membership_margin'] : 0,
                ];
    
               $variantData[] = [
                    'p_uid' => $product->product_uid,
                    'product_id' => $product->id,
                    'variant' => $variant['variant'],
                    'item_code' => $variant['item_code'],
                    'purchase_price' => $sanitized['purchase_price'],
                    'landing_cost' => $sanitized['landing_cost'],
                    'mrp' => $sanitized['mrp'],
                    'selling_discount' => $sanitized['selling_discount'],
                    'selling_price' => $sanitized['selling_price'],
                    'selling_margin' => $sanitized['selling_margin'],
                    'minimum_qty' => $sanitized['minimum_qty'],
                    'opening_qty' => $sanitized['opening_qty'],
                    'membership_margin' => $sanitized['membership_margin'],
                    'created_at' => now()
                ];
            }
            
            if (!empty($variantData)) {
                ProductVariantModel::insert($variantData);
            }
    
            // --- Nutrition Part (Unchanged as you requested) ---
            if ($request->nutritions && is_array($request->nutritions)) {
                Log::debug('Nutritions received:', $request->nutritions);
                $nutritionData = [];
                foreach ($request->nutritions as $nutri) {
                    if (!empty($nutri['name']) && !empty($nutri['value'])) {
                        $nutritionData[] = [
                            'product_id' => $product->id,
                            'uid' =>$product->product_uid,
                            'nutrition_name' => $nutri['name'],
                            'nutrition_value' => $nutri['value'],
                            'created_at' => now(),
                        ];
                    } 
                }
                if (!empty($nutritionData)) {
                    NutritionModel::insert($nutritionData);
                }
            }
    
            DB::commit();
            // echo 'done';
            return redirect()->route('productpagecreate')->with('success', 'Product created successfully.');
    
        } catch (\Exception $e) {
            DB::rollBack();
            Log::error('Product store error: ' . $e->getMessage(), [
                'trace' => $e->getTraceAsString(),
                'request_data' => $request->all()
            ]);
    
            return redirect()->back()->with('error', "Something went wrong: {$e->getMessage()}");
        }
    }


    //View StockPage
    public function stock()
    {
        return view('stockpage');
    }


    //View Category-Brand Page
    public function categoriesbrand()
    {
        $brands = BrandModel::where('del_status', 0)
        ->where('status', 1)
        ->get();

        $categories = CategoryModel::where('del_status', 0)
               ->where('status', 1)
               ->get();

        return view('categories-brand', compact('categories','brands'));
    }


    //Store Category
    public function categorystore(Request $request)
    {
        $request->validate([
            'department' => 'nullable|string|max:255',
            'category_name' => 'required|string|max:255',
            'category_code' => 'required|string|max:100',
            'parent_category' => 'nullable|string|max:255',
            'description' => 'nullable|string',
            'image' => 'nullable|image|mimes:jpeg,png,jpg,bmp|max:2048'
        ]);
    
        $category = new CategoryModel();
        $category->uid = $this->generateUid();
        $category->department = $request->department;
        $category->category_name = $request->category_name;
        $category->category_code = $request->category_code;
        $category->parent_category = $request->parent_category;
        $category->description = $request->description;
    
        if ($request->hasFile('image')) {
            $imagePath = $request->file('image')->store('categories', 'public');
            $category->image = $imagePath;
        }
    
        $category->save();
    
        return response()->json([
            'success' => true,
            'message' => 'Category added successfully!',
            'category' => $category
        ]);
}

//Update Category
public function updatecategory(Request $request, $id)
{
    $request->validate([
        'category_name' => 'required|string|max:255',
        'category_code' => 'nullable|string|max:100',
        'description' => 'nullable|string',
        'parent_category' => 'nullable|string|max:255',
        'image' => 'nullable|image|mimes:jpeg,png,jpg,bmp|max:2048'
    ]);

    $category = CategoryModel::findOrFail($id);
    
    $category->category_name = $request->category_name;
    $category->category_code = $request->category_code;
    $category->description = $request->description;
    $category->parent_category = $request->parent_category;

    if ($request->hasFile('image')) {
        $path = $request->file('image')->store('categories', 'public');
        $category->image = $path;
    }

   $result= $category->save();

   if($result)
   {
    return response()->json(['message' => 'Category updated successfully.']);
   }
   else{
    return redirect()->back()->with('error', 'Something went wrong');
 } 
}

//Destroy Category
public function destroycatgeory($id)
{
    $category = CategoryModel::findOrFail($id);
    $category->del_status = 1; 
    $result=$category->save();

    if($result)
    {
    return response()->json(['message' => 'Category deleted successfully.']);
    }
    else{
        return redirect()->back()->with('error', 'Something went wrong');
     } 
}

//Store Brand
public function brandstore(Request $request)
{
    $request->validate([
        'brand_name' => 'required|string|max:255',
        'brand_code' => 'nullable|string|max:100',
        'parent_brand' => 'nullable|string|max:255',
        'description' => 'nullable|string',
        'image' => 'nullable|image|mimes:jpeg,png,jpg,bmp|max:2048',
    ]);

    $brand = new BrandModel();
    $brand->uid = $this->generateUid();
    $brand->brand_name = $request->brand_name;
    $brand->brand_code = $request->brand_code;
    $brand->parent_brand = $request->parent_brand;
    $brand->description = $request->description;

    if ($request->hasFile('image')) {
        $path = $request->file('image')->store('brands', 'public');
        $brand->image = $path;
    }

    $brand->save();

    return response()->json([
        'success' => true,
        'message' => 'Brand added successfully!',
        'brand' => $brand
    ]);
}

//Destroy Brand
public function destroybrand($id)
{
    $brand = BrandModel::findOrFail($id);
    $brand->del_status = 1;
   $result= $brand->save();

   if($result)
   {
    return response()->json(['message' => 'Brand deleted successfully.']);
   }
   else{
    return redirect()->back()->with('error', 'Something went wrong');
 } 
}


//Update Brand
public function updatebrand(Request $request, $id)
{
    $brand = BrandModel::findOrFail($id);
    $brand->brand_name = $request->brand_name;
    $brand->brand_code = $request->brand_code;
    $brand->parent_brand = $request->parent_brand;
    $brand->description = $request->description;

    if ($request->hasFile('image')) {
        $path = $request->file('image')->store('brands', 'public');
        $brand->image = $path;
    }

    $result=$brand->save();

    if($result)
    {
    return response()->json(['message' => 'Brand updated successfully.']);
    }
    else{
        return redirect()->back()->with('error', 'Something went wrong');
     } 
}

//View Department Page
public function department()
{
    $departments = DepartmentModel::orderBy('created_at', 'desc')->paginate(10); // 10 per page
    return view('department', compact('departments'));
}


//Destroy Department
   public function destroy(DepartmentModel $department)
    {
      $result=  $department->update([
            'del_status' => 1,
        ]);

        if($result)
        {
        return redirect()->route('department')->with('success', 'Department deleted successfully.');
        }
        else{
            return redirect()->back()->with('error', 'Something went wrong');
         } 
    }


    //Store Department
    public function storeDepartment(Request $request)
    {
        $request->validate([
            'department_name' => 'required|string|max:100',
            'image' => 'nullable|image|mimes:jpg,jpeg,png,bmp|max:2048',
        ]);

        $imagePath = null;

        if ($request->hasFile('image')) {
            $imagePath = $request->file('image')->store('departments', 'public');
        }

        $result=DepartmentModel::create([
            'uid' => $this->generateUid(),
            'department_name' => $request->department_name,
            'image' => $imagePath,
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        if($result)
        {
        return redirect()->route('department')->with('success', 'department created successfully.');
        }
        else{
            return redirect()->back()->with('error', 'Something went wrong');
         } 
    }


//Update Department
    public function updateDepartment(Request $request, $id)
{
    $request->validate([
        'department_name' => 'required|string|max:100',
        'image' => 'nullable|image|mimes:jpg,jpeg,png,bmp|max:2048',
    ]);

    $department = DepartmentModel::findOrFail($id);

    if ($request->hasFile('image')) {
        $imagePath = $request->file('image')->store('departments', 'public');
        $department->image = $imagePath;
    }

    $department->department_name = $request->department_name;
    $department->updated_at = now();
    $result=$department->save();

    if($result)
    {
    return redirect()->route('department')->with('success', 'Department updated successfully.');
    }
    else{
        return redirect()->back()->with('error', 'Something went wrong');
     } 
}


// View ProductB2B Mapping Page
public function productb2bmapping()
{
    $variants = DB::table('product_variants')->where('del_status',0)->select('variant', 'item_code')->get();

    return view('productb2mapping', compact('variants'));
}

//View StockTransfer Page
public function stocktransfer()
{
    return view('stocktransfer');
}

//Create StockTransfer
public function stocktransfernew()
{
    return view('stockpagenew');
}

//View Recipe Page
public function recipe()
{
    return view('recipe');
}

//Create New Recipe
public function recipenew()
{
    return view('recipenew');
}

}
