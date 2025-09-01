<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\MasterTaxModel;
use App\Models\POSSettingModel;
use App\Models\MasterPaymentTerms;
use App\Models\MasterAdditionalCharges;
use App\Models\MasterAccountGroup;
use App\Models\CategoryModel;
use App\Models\BrandModel;
use App\Models\PurchaseOrderProductsModel;

use Illuminate\Support\Str;
use App\Models\ProductModel;
use App\Models\PricingDetailsModel;
use App\Models\NutritionModel;
use App\Models\SubcategoryModel;
use App\Models\SubbrandModel;
use App\Models\UomModel;

use App\Models\ProductVariantModel;

use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;

class PurchaseController extends Controller
{
    
    //Generate Unique id 
    private function generateUid($length = 10)
    {
        $characters = 'ABCDEFGHIJKLMNOPQRSTUVWXYZ0123456789';
        $uid = '';
        for ($i = 0; $i < $length; $i++) {
            $uid .= $characters[random_int(0, strlen($characters) - 1)];
        }
        return $uid;
    }

    public function purchase_order()
    {
        $total_odrs = DB::table('purchase_order')
            ->where('del_status', 0)
            ->count();
        
        $inprogress = DB::table('purchase_order')
            ->where('status', 1)
            ->where('del_status', 0)
            ->count();
            
        $cancel = DB::table('purchase_order')
            ->where('status', 0)
            ->where('del_status', 0)
            ->count();
            
        $delivered = DB::table('purchase_order')
            ->where('status', 2)
            ->where('del_status', 0)
            ->count();
            
        $purchase_orders = DB::table('purchase_order')
            ->join('contacts', 'purchase_order.supplier_id', '=', 'contacts.id')
            ->where('contacts.contact_type', 2)
            ->where('purchase_order.del_status', 0)
            ->select('contacts.*','purchase_order.*')
            ->orderBy('purchase_order.id','desc')
            ->get();

        return view('purchase_purchaseorder', compact('total_odrs','inprogress','cancel','delivered','purchase_orders'));
    }
    
    // public function purchaseorder_destroy(Request $request)
    // {
       
    //   $result=  DB::table('purchase_order')->where('id', $request->id)->update([
    
    //             'del_status' => 1,
    //         ]);
    //         if($result){
    //             return response()->json(['success' => true, 'mssg' => 'Purchase Order Deleted Successfully !']);
    //         }else{
    //             return response()->json(['error' => true, 'mssg' => 'Something Went Wrong!']);
    //         }
            
    // }



public function purchaseorder_destroy(Request $request)
{
    try {
        $id = $request->id ?? null;
        if (!$id) {
            return response()->json(['error' => true, 'mssg' => 'Invalid request: id missing']);
        }

        // Fetch PO
        $purchaseOrder = DB::table('purchase_order')->where('id', $id)->first();
        if (!$purchaseOrder) {
            return response()->json(['error' => true, 'mssg' => 'Purchase Order not found']);
        }

        // Get linked products
        $productIds = DB::table('po_products')
            ->where('po_id', $purchaseOrder->id)
            ->pluck('p_id');

        if (!$productIds->isEmpty()) {
            $products = DB::table('product')
                ->whereIn('id', $productIds)
                ->select('id', 'product_name', 'sale_qty')
                ->get();

            $hasSales = $products->filter(fn($p) => intval($p->sale_qty) > 0)->isNotEmpty();

            if ($hasSales) {
                return response()->json([
                    'error' => true,
                    'mssg' => 'Cannot delete! Some products have been sold'
                ]);
            }
        }

        // Simple soft delete
        DB::table('purchase_order')
            ->where('id', $purchaseOrder->id)
            ->update(['del_status' => 1, 'updated_at' => now()]);

        DB::table('po_products')
            ->where('po_id', $purchaseOrder->id)
            ->update(['del_status' => 1, 'updated_at' => now()]);

        return response()->json([
            'success' => true,
            'mssg' => 'Purchase Order Deleted Successfully!'
        ]);
    } catch (\Exception $e) {
        return response()->json([
            'error' => true,
            'mssg' => 'Exception occurred: ' . $e->getMessage()
        ]);
    }
}

    // public function purchaseorder_cancel(Request $request)
    // {
    //   $result=  DB::table('purchase_order')->where('id', $request->id)->update([
    //             'status' => 0,
    //         ]);
    //     if($result){
    //         return response()->json(['success' => true, 'mssg' => 'Purchase Order Cancel Successfully !']);
    //     }else{
    //         return response()->json(['error' => true, 'mssg' => 'Something Went Wrong!']);
    //     }
    // }
    public function purchaseorder_cancel(Request $request)
    {
        $ids = $request->ids; // always array
    
        if (is_array($ids) && count($ids) > 0) {
            $result = DB::table('purchase_order')
                ->whereIn('id', $ids)
                ->update(['status' => 0]);

        if ($result) {
            return response()->json([
                'success' => true,
                'mssg' => 'Selected Purchase Order(s) cancelled successfully!'
            ]);
        }
    }

    return response()->json([
        'error' => true,
        'mssg' => 'Something went wrong!'
    ]);
}

    public function purchaseorder_duplicate(Request $request)
    {
        $purchase_orders = DB::table('purchase_order')
            ->where('id', $request->id)
            ->select('*')
            ->first();
          
        $result = DB::table('purchase_order')->insertGetId([
            'po_uid' => $this->generateUid(),
            'supplier_id' => $purchase_orders->supplier_id,
            'order_date' => $purchase_orders->order_date,
            'order_no' => 'BIL'.$purchase_orders->id,
            'shipping_date' => $purchase_orders->shipping_date,
            'shipping_note' =>$purchase_orders->shipping_note,
            'tax_type' => $purchase_orders->tax_type,
            'note' => $purchase_orders->note,
            'flat_dis' => $purchase_orders->flat_dis,
            'total_qty' => $purchase_orders->total_qty,
            'status' => $purchase_orders->status,
            'created_at' => now(),
            ]);
        if($result){
            return response()->json(['success' => true, 'mssg' => 'Purchase Order Created Successfully !']);
        }else{
            return response()->json(['error' => true, 'mssg' => 'Something Went Wrong!']);
        }
    }
    
    public function purchase_order_create()
    {
        $categories = CategoryModel::where('status', 1)->where('del_status', 0)->get();
        $brands = BrandModel::where('status', 1)->where('del_status', 0)->get();
        $subbrands = SubbrandModel::where('status', 1)->where('del_status', 0)->get();
        $uoms = UomModel::where('status', 1)->where('del_status', 0)->get();
        $purchaseTaxes = MasterTaxModel::where('status', 1)->where('del_status', 0)->get();
        $salesTaxes = MasterTaxModel::where('status', 1)->where('del_status', 0)->get();
        $lastpurchaseorder = DB::table('purchase_order')->orderBy('id', 'desc')->first();
    
        $suppliers = DB::table('contacts')
            ->where('status', 1)
            ->where('del_status', 0)
            ->where('contact_type', 2)
            ->select('id', 'company_name')
            ->get();
    
        return view('purchase_purchaseordercreate', compact(
            'categories',
            'brands',
            'subbrands',
            'uoms',
            'purchaseTaxes',
            'salesTaxes',
            'suppliers',
            'lastpurchaseorder'
        ));
    }
    
    public function purchase_order_store(Request $request)
    { 
        $footer_total_qty = $request->input('footer.total_qty', 0);
        $footer_total_tax = $request->input('footer.total_tax', 0);
        $footer_grand_total = $request->input('footer.grand_total', 0);
        $footer_gross_amount = $request->input('footer.gross_amount', 0);
         
            $purchaseorder = DB::table('purchase_order')->insertGetId([
                'po_uid' => $this->generateUid(),
                'supplier_id' => $request->supplier_id,
                'order_date' => $request->order_date,
                'order_no' => $request->order_no,
                'shipping_date' => $request->shipping_date,
                'shipping_note' =>$request->shipping_note,
                'tax_type' => $request->tax_type,
                'note' => $request->note,
                'flat_dis' => $request->flat_dis,
                'net_amt' => $footer_grand_total,
                'total_qty'     => $footer_total_qty,
                'taxable_amt'     => $footer_total_tax,
                'gross_amt'  => $footer_gross_amount,
                'created_at' => now(),
                ]);
                
                $productdetails = $request->input('rows');
                foreach($productdetails as $product_details){
                    
                    $sanitized = [
                        'purchase_price' => is_numeric($product_details['purchase_price'] ?? null) ? $product_details['purchase_price'] : 0,
                        'landing_cost' => is_numeric($product_details['landing_cost'] ?? null) ? $product_details['landing_cost'] : 0,
                        'selling_margin' => is_numeric($product_details['selling_margin'] ?? null) ? $product_details['selling_margin'] : 0,
                    ];
                    
                    $po_products[]= [
                        'po_id' => $purchaseorder,
                        'p_id' =>  $product_details['id'],
                        'qty' => $product_details['qty'],
                        'unit_cost' => $sanitized['purchase_price'],
                        'tax' => $product_details['purchase_tax'],
                        'landing_cost' => $sanitized['landing_cost'],
                        'margin' => $sanitized['selling_margin'],
                        'total' => $product_details['total'],
                        'created_at' => now()
                        ];
                }
                 PurchaseOrderProductsModel::insert($po_products);
       
        if($purchaseorder){
            // echo 'done';
            return redirect()->route('purchase_order_create')->with('success', 'Purchase Order created successfully.');
        }else{
            // echo 'error';
            return redirect()->back()->with('error', "Something went wrong: {$e->getMessage()}");
        }
    }
    
     public function getSupplierAddress(Request $request)
    {
        $supplierId = $request->supplier_id;
    
     
    
        $address = DB::table('contact_addresses')
            ->where('contact_id', $supplierId)
            ->where('status', 1)
            ->where('del_status', 0)
            ->first();
    
        if ($address) {
            return response()->json([
                'success' => true,
                'address' => $address
            ]);
        }
    
        return response()->json([
            'success' => false,
            'address' => null
        ]);
    }

    public function checkItemCode($code)
    {
        $product =  ProductModel::where('item_code', $code)
            ->where('status', 1)
            ->where('del_status', 0)
            ->first();
    
        if ($product) {
            return response()->json([
                'exists' => true,
                'product' => [
                    'id' => $product->id,
                    'item_code' => $product->item_code,
                    'product_name' => $product->product_name,
                    'uom' => $product->uom,
                    'purchase_price' => $product->purchase_price,
                    'purchase_tax' => $product->purchase_tax,
                    'landing_cost' => $product->landing_cost,
                    'selling_margin' => $product->selling_margin,
                    'selling_price'   => $product->selling_price,
                     'opening_qty'     => $product->opening_qty,
                    
                ]
            ]);
        }
    
        return response()->json(['exists' => false]);
    }
  public function checkProductName($name)
{
    $product = ProductModel::where('product_name', 'like', $name)
        ->where('status', 1)
        ->where('del_status', 0)
        ->first();

    if ($product) {
        return response()->json([
            'exists' => true,
            'product' => [
                'id'             => $product->id,
                'item_code'      => $product->item_code,      // ✅ added
                'product_name'   => $product->product_name,
                'uom'            => $product->uom,
                'purchase_price' => $product->purchase_price,
                'purchase_tax'   => $product->purchase_tax,
                'landing_cost'   => $product->landing_cost,
                'selling_margin' => $product->selling_margin,
                'selling_price'  => $product->selling_price,
                'opening_qty'    => $product->opening_qty,
            ]
        ]);
    }

    return response()->json(['exists' => false]);
}



    public function test()
    {
        $categories = CategoryModel::where('status', 1)->where('del_status', 0)->get();
        $brands = BrandModel::where('status', 1)->where('del_status', 0)->get();
        $subbrands = SubbrandModel::where('status', 1)->where('del_status', 0)->get();
        $uoms = UomModel::where('status', 1)->where('del_status', 0)->get();
        $purchaseTaxes = MasterTaxModel::where('status', 1)->where('del_status', 0)->get();
        $salesTaxes = MasterTaxModel::where('status', 1)->where('del_status', 0)->get();
        $lastpurchaseorder = DB::table('purchase_order')->orderBy('id', 'desc')->first();
    
        $suppliers = DB::table('contacts')
            ->where('status', 1)
            ->where('del_status', 0)
            ->where('contact_type', 2) // 2 for suppliers
            ->select('id', 'company_name')
            ->get();
    
        return view('test', compact(
            'categories',
            'brands',
            'subbrands',
            'uoms',
            'purchaseTaxes',
            'salesTaxes',
            'suppliers',
            'lastpurchaseorder'
        ));
    }
    
    public function purchase_order_edit($id)
    {
        // Fetch the Purchase Order
        $purchaseOrder = DB::table('purchase_order')->where('id', $id)->first();
    
        // Fetch PO products
        $products = DB::table('po_products as pop')
            ->join('product as p', 'pop.p_id', '=', 'p.id')
            ->leftJoin('uoms as u', 'p.uom', '=', 'u.id')
            ->leftJoin('master_taxes as t', 'pop.tax', '=', 't.id')
            ->select(
                'pop.*',
                'p.item_code',
                'p.product_name',
                'u.name as uom_name',
                't.name as tax_name',
                't.rate as tax_rate'
            )
            ->where('pop.po_id', $id)
            ->get();
    
        // Fetch other static data
        $categories = CategoryModel::where('status', 1)->where('del_status', 0)->get();
        $brands = BrandModel::where('status', 1)->where('del_status', 0)->get();
        $subbrands = SubbrandModel::where('status', 1)->where('del_status', 0)->get();
        $uoms = UomModel::where('status', 1)->where('del_status', 0)->get();
        $purchaseTaxes = MasterTaxModel::where('status', 1)->where('del_status', 0)->get();
        $salesTaxes = MasterTaxModel::where('status', 1)->where('del_status', 0)->get();
        $suppliers = DB::table('contacts')
            ->where('status', 1)
            ->where('del_status', 0)
            ->where('contact_type', 2)
            ->select('id', 'company_name')
            ->get();
    
        return view('purchase_purchaseorderedit', compact(
            'purchaseOrder', 'products',
            'categories', 'brands', 'subbrands', 'uoms',
            'purchaseTaxes', 'salesTaxes', 'suppliers'
        ));
    }
    
    public function purchase_order_update()
    {
        
    }

    
    public function storeProducttest(Request $request)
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
        return redirect()->route('purchase_order_create')->with('success', 'Product created successfully.');

    } catch (\Exception $e) {
        DB::rollBack();
        Log::error('Product store error: ' . $e->getMessage(), [
            'trace' => $e->getTraceAsString(),
            'request_data' => $request->all()
        ]);

        return redirect()->back()->with('error', "Something went wrong: {$e->getMessage()}");
    }
}

    public function purchase_order_view($id)
    {
        // Get purchase order
        $purchaseOrder = DB::table('purchase_order')
            ->where('id', $id)
            ->first();
    
        if (!$purchaseOrder) {
            abort(404, 'Purchase Order not found');
        }
    
        // Supplier details
        $supplier = DB::table('contacts')
            ->where('id', $purchaseOrder->supplier_id)
            ->first();
    
        // Supplier address
        $supplierAddress = DB::table('contact_addresses')
            ->where('contact_id', $purchaseOrder->supplier_id)
            ->where('status', 1)
            ->where('del_status', 0)
            ->first();
    
        // PO products with product info, UOM, and tax
        $products = DB::table('po_products as pop')
            ->join('product as p', 'pop.p_id', '=', 'p.id')
            ->leftJoin('uoms as u', 'p.uom', '=', 'u.id')
            ->leftJoin('master_taxes as t', 'pop.tax', '=', 't.id')
            ->select(
                'pop.*',
                'p.product_name',
                'p.item_code',
                'u.name as uom_name',
                't.name as tax_name',
                't.rate as tax_rate'
            )
            ->where('pop.po_id', $id)
            ->get();
    
        return view('purchase_purchaseorderview', compact(
            'purchaseOrder',
            'supplier',
            'supplierAddress',
            'products'
        ));
    }

public function updateSupplierAddress(Request $request)
{
    $request->validate([
        'supplier_id'   => 'required|integer',
        'company_name'  => 'nullable|string|max:255',
        'mobile_no'     => 'nullable|string|max:20',
        'address1'      => 'nullable|string|max:255',
        'address2'      => 'nullable|string|max:255',
        'city'          => 'nullable|string|max:100',
        'state'         => 'nullable|string|max:100',
        'country'       => 'nullable|string|max:100',
        'pincode'       => 'nullable|string|max:20',
    ]);

    $supplierId = $request->supplier_id;

    // ✅ Update contacts table (company name)
    DB::table('contacts')
        ->where('id', $supplierId)
        ->update([
            'company_name' => $request->company_name,
            'updated_at'   => now(),
        ]);

    // ✅ Update contact_addresses table
    $address = DB::table('contact_addresses')
        ->where('contact_id', $supplierId)
        ->where('status', 1)
        ->where('del_status', 0)
        ->first();

    if ($address) {
        DB::table('contact_addresses')
            ->where('id', $address->id)
            ->update([
                'address_line1'     => $request->address1,
                'address_line2'     => $request->address2,
                'city'              => $request->city,
                'state'             => $request->state,
                'country'           => $request->country,
                'pincode'           => $request->pincode,
                'contact_mobile_no' => $request->mobile_no,
                'updated_at'        => now()
            ]);
    } else {
        // if no address exists, create one
        DB::table('contact_addresses')->insert([
            'contact_id'        => $supplierId,
            'address_line1'     => $request->address1,
            'address_line2'     => $request->address2,
            'city'              => $request->city,
            'state'             => $request->state,
            'country'           => $request->country,
            'pincode'           => $request->pincode,
            'contact_mobile_no' => $request->mobile_no,
            'status'            => 1,
            'del_status'        => 0,
            'created_at'        => now(),
            'updated_at'        => now()
        ]);
    }

    return response()->json([
        'success' => true,
        'message' => 'Supplier details updated successfully!'
    ]);
}

}

