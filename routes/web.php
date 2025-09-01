<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ContactController;
use App\Http\Controllers\MasterDataController;
use App\Http\Controllers\ManageBranchController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\EmployeeController;
use App\Http\Controllers\InventoryController;
use App\Http\Controllers\POSController;
use App\Http\Controllers\SettingsController;
use App\Http\Controllers\Auth\AuthController;
use App\Http\Controllers\MasterMembershipController;
use App\Http\Controllers\ProductController;
use App\Http\Controllers\PurchaseController;


// Auth Routes
Route::controller(AuthController::class)->group(function () {
    Route::get('/login', 'login')->name('login');
    Route::post('/login', 'loginAction')->name('loginsubmit');
    Route::post('/logout', 'logout')->name('logout');
    Route::get('/forgotpassword', 'forgotpassword')->name('forgotpassword');
});

// Protected Routes (Authenticated Admin)
// Route::middleware(['auth:admin'])->group(function () {
    Route::get('/', [DashboardController::class, 'index'])->name('index');


    //Contact Routes
    Route::get('contactpage', [ContactController::class, 'viewcontacts'])->name('contactpage');
    Route::get('contactpage/create', [ContactController::class, 'create'])->name('createcontactpage');
    Route::post('/contacts/store', [ContactController::class, 'store'])->name('contacts_store');
    Route::post('/contacts_destroy', [ContactController::class, 'destroy'])->name('contacts_destroy');
    Route::post('/contacts_deactivate', [ContactController::class, 'deactivate'])->name('contacts_deactivate');
    Route::post('/contacts_activate', [ContactController::class, 'activate'])->name('contacts_activate');
    Route::get('/contacts/{id}/edit', [ContactController::class, 'edit'])->name('contacts_edit');
    Route::post('/contacts/{id}/update', [ContactController::class, 'update'])->name('contacts_update');
    Route::get('/contacts/view/{id}', [ContactController::class, 'viewdetail'])->name('contact_view');
    Route::post('/import-contacts', [ContactController::class, 'import'])->name('import_contacts');
    Route::post('/account-group/store', [ContactController::class,'accountgroups'])->name('account-group_store');
    Route::post('/payment-term/store', [ContactController::class,'paymentterms'])->name('payment-term_store');


    // Branches Routes
    Route::prefix('branches')->group(function () {
    Route::get('/create', [ManageBranchController::class, 'create'])->name('branches_create');
    Route::post('/store', [ManageBranchController::class, 'store'])->name('branches_store');
    Route::get('/', [ManageBranchController::class, 'index'])->name('branches');
    Route::get('/{id}/edit', [ManageBranchController::class, 'edit'])->name('edit_branches');
    Route::put('/{id}/update', [ManageBranchController::class, 'update'])->name('update_branches');
    Route::delete('/{id}', [ManageBranchController::class, 'destroy'])->name('destroy_branches');
    Route::get('/view/{id}', [ManageBranchController::class, 'show'])->name('view_branches');
    });

    Route::prefix('masterdata')->group(function () {
      //MasterData AccountGroups Routes
        Route::get('/accountgroups', [MasterDataController::class, 'accountgroups'])->name('accountgroups');
        Route::post('/accountgroups', [MasterDataController::class, 'storeaccountgroups'])->name('accountgroups_store');
        Route::put('/accountgroups/{id}', [MasterDataController::class, 'updateaccountgroups'])->name('accountgroups_update');
        Route::delete('/accountgroups/{id}', [MasterDataController::class, 'destroyaccountgroups'])->name('accountgroups_destroy');
        
        //MasterData PaymentTerms Routes
        Route::get('/paymentterms', [MasterDataController::class, 'paymentterms'])->name('paymentterms');
        Route::post('/paymentterms', [MasterDataController::class, 'storepaymentterms'])->name('paymentterms_store');
        Route::post('/masterdata/paymentterms/{id}', [MasterDataController::class, 'updatepaymentterms'])->name('paymentterms_update');
        Route::delete('/paymentterms/{id}', [MasterDataController::class, 'destroypaymentterms'])->name('paymentterms_destroy');
 
        //MasterData EmployeeType Routes
        Route::get('/employeetype', [MasterDataController::class, 'employeestype'])->name('employeestype');
        Route::post('/employeetype', [MasterDataController::class, 'storeemployeetype'])->name('employeetype_store');
        Route::put('/employeetype/{id}', [MasterDataController::class, 'updateemployeetype'])->name('employeetype_update');
        Route::delete('/employeetype/{id}', [MasterDataController::class, 'destroyemployeetype'])->name('employeetype_destroy');

        //MasterData Taxes Routes
        Route::get('/taxes', [MasterDataController::class, 'taxes'])->name('taxes');
        Route::post('/taxes', [MasterDataController::class, 'taxesstore'])->name('taxes_store');
        Route::delete('/taxes/{id}', [MasterDataController::class, 'destroytax'])->name('taxes_delete');
        Route::post('/taxes/{id}', [MasterDataController::class, 'updatetax'])->name('taxes_update');


        //MasterData AdditionalCharges Routes
        Route::get('/additionalcharges',[MasterDataController::class,'additionalcharges'])->name('additionalcharges');
        Route::post('/additional-charges/store', [MasterDataController::class, 'storeadditionalcharges'])->name('additional-charges_store');
        Route::get('/masterdata/additional-charges/edit/{id}', [MasterDataController::class, 'edit'])->name('additional-charges_edit');
        Route::put('/masterdata/additional-charges/update/{id}', [MasterDataController::class, 'updateadditionalcharges'])->name('additional-charges_update');
        Route::delete('/additional-charges/delete/{id}',[MasterDataController::class, 'destroyadditionalcharges'])->name('additional-charges_destroy');

        //MasterData Membership Routes
        Route::get('/membership', [MasterMembershipController::class, 'index'])->name('membership');
        Route::post('/membership/store', [MasterMembershipController::class, 'store'])->name('membership_store');
        Route::put('/membership/{id}', [MasterMembershipController::class, 'update'])->name('membership_update');
        Route::delete('/membership/{id}', [MasterMembershipController::class, 'destroy'])->name('membership_destroy');

    });

    //Employee Routes
    Route::get('employee', [EmployeeController::class, 'index'])->name('employee');
    Route::get('employee/create', [EmployeeController::class, 'create'])->name('createemployee');
    Route::post('/employee/store', [EmployeeController::class, 'store'])->name('employee_store');
    Route::get('/employees/{id}', [EmployeeController::class, 'show'])->name('employees_show');
    Route::get('/employees/edit/{id}', [EmployeeController::class, 'edit'])->name('employees_edit');
    Route::post('/employees_destroy', [EmployeeController::class, 'destroy'])->name('employees_destroy');
    Route::put('/employees/{id}/update', [EmployeeController::class, 'update'])->name('employees_update');
    Route::post('/employee/add-type', [EmployeeController::class, 'addType'])->name('employee_addType');


  //Inventory Routes
    Route::get('product', [InventoryController::class, 'product'])->name('productpage');
        // Route::get('test', [InventoryController::class, 'product'])->name('test');

    Route::get('product/create', [InventoryController::class, 'productcreate'])->name('productpagecreate');
    //  Route::get('test/create', [InventoryController::class, 'productcreate'])->name('productpagecreate');
    
    Route::get('stock', [InventoryController::class, 'stock'])->name('stock');
    Route::get('categories-brand', [InventoryController::class, 'categoriesbrand'])->name('categoriesbrand');
    Route::post('categories/store', [InventoryController::class, 'categorystore'])->name('categories_store');
    Route::put('categories/update/{id}', [InventoryController::class, 'updateCategory'])->name('categories_update');
    Route::delete('categories/delete/{id}', [InventoryController::class, 'destroycatgeory'])->name('categories_delete');
    Route::post('/brands/store', [InventoryController::class, 'brandstore'])->name('brands_store');
    Route::post('/brands/update/{id}', [InventoryController::class, 'updatebrand']);
    Route::delete('/brands/delete/{id}', [InventoryController::class, 'destroybrand']);
    // Route::post('product/store', [InventoryController::class, 'storeProduct'])->name('product_store');
        Route::post('product/store', [InventoryController::class, 'storeProducttest'])->name('product_store');

    Route::get('department', [InventoryController::class, 'department'])->name('department');
    Route::post('/department/store', [InventoryController::class, 'storeDepartment'])->name('department_store');
    Route::delete('/departments/{department}', [InventoryController::class, 'destroy'])->name('department_destroy');
    Route::put('/department/{id}', [InventoryController::class, 'updateDepartment'])->name('department_update');
    Route::get('productb2bmapping', [InventoryController::class, 'productb2bmapping'])->name('productb2bmapping');
    Route::get('stocktransfer', [InventoryController::class, 'stocktransfer'])->name('stocktransfer');
    Route::get('stocktransfer/new', [InventoryController::class, 'stocktransfernew'])->name('stocktransfernew');
    Route::get('recipe', [InventoryController::class, 'recipe'])->name('recipe');
    Route::get('recipe\new', [InventoryController::class, 'recipenew'])->name('recipenew');

    //Product Roues
    Route::post('/get-subcategories', [ProductController::class, 'getSubcategories'])->name('get_subcategories');
    // Route::post('/get-subbrands', [ProductController::class, 'getSubbrands'])->name('get_subbrands');
    Route::get('/barcodeutility', [ProductController::class, 'barcodeutility'])->name('barcodeutility');
    Route::get('/product-details/{id}', [ProductController::class, 'details'])->name('product_details');
    Route::delete('/products/{id}', [ProductController::class, 'destroy'])->name('product_destroy');
    Route::get('/products/edit/{id}', [ProductController::class, 'edit'])->name('product_edit');
    Route::put('/products/{id}', [ProductController::class, 'update'])->name('product_update');
    Route::get('recipie/search-product-variants', [ProductController::class, 'searchProductVariants'])->name('search_product_variants');
    Route::post('product/add_item_code', [ProductController::class, 'add_variant_itemcode'])->name('add_variant_itemcode');
    Route::post('product/delete_item_code', [ProductController::class, 'delete_variant_itemcode'])->name('delete_variant_itemcode');
    Route::post('product/update-variant-price', [ProductController::class, 'updateVariantPrice'])->name('update_variant_price');


//Purchase Routes
    Route::get('purchase/order', [PurchaseController::class, 'purchase_order'])->name('purchase_order');
    Route::get('test', [PurchaseController::class, 'test'])->name('test');
    Route::get('purchase/order_create', [PurchaseController::class, 'purchase_order_create'])->name('purchase_order_create');
    Route::post('purchase/order_create', [PurchaseController::class, 'purchase_order_store'])->name('purchase_order_store');
    Route::post('purchase/store', [ContactController::class, 'storeSupplier'])->name('storeSupplier');
    Route::get('purchase/get-supplier-address', [PurchaseController::class, 'getSupplierAddress'])->name('get_supplier_address');
    Route::post('purchase/create', [PurchaseController::class, 'storeProducttest'])->name('storeProduct');
    Route::post('/purchaseorder_destroy', [PurchaseController::class, 'purchaseorder_destroy'])->name('purchaseorder_destroy');
    Route::post('/purchaseorder_cancel', [PurchaseController::class, 'purchaseorder_cancel'])->name('purchaseorder_cancel');
    Route::post('/purchaseorder_duplicate', [PurchaseController::class, 'purchaseorder_duplicate'])->name('purchaseorder_duplicate');
    Route::get('purchase/order_edit/{id}', [PurchaseController::class, 'purchase_order_edit'])->name('purchase_order_edit');
    Route::post('purchase/order_edit/{id}', [PurchaseController::class, 'purchase_order_update'])->name('purchase_order_update');
    Route::get('purchase/check-item-code/{code}', [PurchaseController::class, 'checkItemCode'])->name('check.item.code');
    Route::get('/purchase/check-product-name/{name}', [PurchaseController::class, 'checkProductName']);

    Route::get('purchase/order/{id}', [PurchaseController::class, 'purchase_order_view'])->name('purchase_order_view');
  
Route::post('purchase/update-supplier-address', [PurchaseController::class, 'updateSupplierAddress'])->name('update_supplier_address');

//POS Routes
    Route::get('POSOrder', [POSController::class, 'index'])->name('pos');
    Route::get('POSOrder/create', [POSController::class, 'create'])->name('pos_create');
    // Route::post('/POSOrder/create', [POSController::class, 'pos_store'])->name('pos_store');
    Route::match(['get', 'post'], '/test4', [POSController::class, 'pos_store'])->name('pos_store');
    Route::get('/test-search', [POSController::class, 'search'])->name('test_search');
    Route::post('/pos/store-contact', [POSController::class, 'storecontact'])->name('pos_storecontact');
    Route::get('/charges/search', [POSController::class, 'searchcharges'])->name('charges_search');
    Route::get('/get-products/{id}', [POSController::class, 'getProductsByCategory']);
    Route::get('test4', [POSController::class, 'create'])->name('pos_create');

//Settings Routes
    Route::get('settings/general', [SettingsController::class, 'general'])->name('settings_general');
    Route::get('settings/inventory', [SettingsController::class, 'Inventory'])->name('settings_inventory');
    Route::get('settings/pos', [SettingsController::class, 'PosSettings'])->name('settings_pos');
    Route::get('settings/notification', [SettingsController::class, 'Notification'])->name('settings_notification');
    Route::get('settings/purchase', [SettingsController::class, 'Purchase'])->name('settings_purchase');
    Route::get('settings/sales', [SettingsController::class, 'Sales'])->name('settings_sales');
    Route::get('settings/integration', [SettingsController::class, 'Integration'])->name('settings_integration');
    Route::post('/pos-settings/update', [SettingsController::class, 'updatePosSettings'])->name('settings_pos_update');


    Route::prefix('admin')->group(function () {
        Route::post('/add-type', [ProductController::class, 'addType'])->name('add_type');
    });
    

Route::view('/try', 'try');


// });
