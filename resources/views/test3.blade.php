<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Test edit</title>

    @include('includes.header_script')
    <link rel="stylesheet" href="{{ asset('css/style.css') }}">
    <style>
        #varient_div {
            display: none;
        }
        #myTextarea{
          height: 0px;
          width: 0px;
        }
    </style>
</head>
<body>
    <div class="d-flex min-vh-100">
        <!--<div class="sidebar bg-primary d-flex flex-column position-fixed h-100 colapse_sidebar">-->
            @include('includes.sidebar')
        <!--</div>-->


        <div class="d-flex flex-column contect-area flex-grow-1 bg-danger w-100">
            @include('includes.header')
            <div class="sss d-flex flex-grow-1 w-100">
                <div class="main-content w-100">
                    <div class="container-fluid pt-3">
                        <div class="fixed-top-bar d-flex align-items-center">
                            <span class="text-black fs-5 fw-medium">Edit Product</span>
                            @if (session('success'))
        <div style="color: green;">
            {{ session('success') }}
        </div>
    @endif

    @if (session('error'))
        <div style="color: red;">
            {{ session('error') }}
        </div>
    @endif

    @if ($errors->any())
        <div style="color: red;">
            <ul>
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif


                            <div class="divider"></div>
                            <i class="bi bi-house fs-5 text-dark"></i>
                        </div>
                        <div class="custom-wrapper-create-product mb-3">
                            <div class="container-fluid py-3">
                                <h6 class="mb-3">
                                    <i class="bi bi-gear-fill text-primary tablea"></i> General
                                    Details
                                </h6>

                              <form action="{{ route('product_update', $product->id) }}" method="POST" id="product_form">
    @csrf
    @method('PUT')

                                    <!--@csrf-->

                                    <div class="row mb-3">
                                         <div class="col-md-2">
            <label class="form-label">Item Code/Barcode</label>
            <input type="text" class="form-control" name="item_code" value="{{ old('item_code', $product->item_code) }}" />
        </div>
                                        <div class="col-md-1 d-flex align-items-end">
                                            <div class="form-check">
                <input class="form-check-input" type="checkbox" id="autoGenerate" disabled />
                <label class="form-check-label" for="autoGenerate">Auto Generate</label>
            </div>
                                        </div>
                                          <div class="col-md-3">
            <label class="form-label">Product Name</label>
            <input type="text" class="form-control" name="product_name" value="{{ old('product_name', $product->product_name) }}" />
        </div>
                                        <div class="col-md-3">
            <label class="form-label">Print Name</label>
            <input type="text" class="form-control" name="print_name" value="{{ old('print_name', $product->print_name) }}" />
        </div>
                                        <div class="col-md-3">
                                            <label class="form-label">Category</label>
                                            <select class="form-select" name="category" id="category">
                                                <option>Select Category</option>
                                                @foreach ($categories as $category)
                    <option value="{{ $category->id }}" {{ old('category', $product->category) == $category->id ? 'selected' : '' }}>
                        {{ $category->category_name }}
                    </option>
                @endforeach
                                            </select>

                                        </div>
                                    </div>

                                    <div class="row mb-3">
                                        <div class="col-md-2">
                                            <label class="form-label">Sub Category</label>
                                             <select class="form-select" name="sub_category" id="sub_category">
                <option value="">Select Sub Category</option>
                <option value="{{ $product->subcategory }}" selected>{{ $product->sub_category_name }}</option>
            </select>


                                        </div>
                                        <div class="col-md-2">
                                            <label class="form-label">Select Brand<span
                                                    class="text-danger">*</span></label>
                                            <select class="form-select" name="brand" id="brand">
                                                <option>Select Brand</option>
                                                   @foreach ($brands as $brand)
                    <option value="{{ $brand->id }}" {{ old('brand', $product->brand) == $brand->id ? 'selected' : '' }}>
                        {{ $brand->brand_name }}
                    </option>
                @endforeach
                                            </select>

                                            <small class="text-danger">Select Brand</small>
                                        </div>
                                        <div class="col-md-2">
                                            <label class="form-label" name="sub_brand">Sub Brand</label>
                                            <select class="form-select" name="sub_brand" id="sub_brand">
                                                <option>Select Sub Brand</option>
                                                @php
                                                print_r($subbrands);
                                                @endphp
                                                @foreach ($subbrands as $sub)
                    <option value="{{ $sub->id }}" {{ old('subbrand', $product->subbrand) == $sub->id ? 'selected' : '' }}>
                        {{ $sub->subbrand_name }}
                    </option>
                @endforeach
                                            </select>

                                        </div>
                                        <div class="col-md-2">
                                            <label class="form-label">Select UOM<span
                                                    class="text-danger">*</span></label>
                                            <select class="form-select" name="uom" id="uom">
                                                <option>Select UOM</option>
                                                  @foreach ($uoms as $uom)
                    <option value="{{ $uom->id }}" {{ old('uom', $product->uom) == $uom->id ? 'selected' : '' }}>
                        {{ $uom->name }}
                    </option>
                @endforeach
                                            </select>

                                        </div>
             <div class="col-md-2">
            <label class="form-label">HSN Code</label>
            <!--<input type="text" class="form-control" name="hsn_code" value="{{ old('hsn_code', $product->hsn_code) }}" />-->
                <input type="text"
       class="form-control"
       name="hsn_code"
       placeholder="HSN Code"
       minlength="4"
       maxlength="8"
       pattern="^\d{4,8}$"
       title="Enter 4 to 8 digits only"
       oninput="this.value = this.value.replace(/[^0-9]/g, '').slice(0, 8)" 
    value="{{ old('hsn_code', $product->hsn_code) }}"/>
        </div>
                            <div class="row mb-3">
    <div class="col-md-2">
        <label class="form-label">Purchase Tax<span class="text-danger">*</span></label>
        <select class="form-select" name="purchase_tax" id="purchase_tax">
            <option value="">Select Purchase Tax</option>
            @foreach ($purchaseTaxes as $tax)
                <option 
                    value="{{ $tax->id }}" 
                    data-rate="{{ $tax->rate }}"
                    {{ old('purchase_tax', $product->purchase_tax) == $tax->id ? 'selected' : '' }}>
                    {{ $tax->name }} ({{ $tax->rate }}%)
                </option>
            @endforeach
        </select>
    </div>

    <div class="col-md-2">
        <label class="form-label">Sales Tax<span class="text-danger">*</span></label>
        <select class="form-select" name="sales_tax" id="sales_tax">
            <option value="">Select Sales Tax</option>
            @foreach ($salesTaxes as $tax)
                <option 
                    value="{{ $tax->id }}" 
                    data-rate="{{ $tax->rate }}"
                    {{ old('sales_tax', $product->sales_tax) == $tax->id ? 'selected' : '' }}>
                    {{ $tax->name }} ({{ $tax->rate }}%)
                </option>
            @endforeach
        </select>
    </div>

    <div class="col-md-3 d-flex flex-column justify-content-end">
    <div class="form-check">
        <input class="form-check-input styled-checkbox" type="checkbox" id="purchaseTaxIncl" name="purchase_tax_including" {{ $product->purchase_tax_including ? 'checked' : '' }} />
        <label class="form-check-label" for="purchaseTaxIncl">Purchase Tax Including</label>
    </div>
    <div class="form-check">
        <input class="form-check-input styled-checkbox" type="checkbox" id="salesTaxIncl" name="sales_tax_including" {{ $product->sales_tax_including ? 'checked' : '' }} />
        <label class="form-check-label" for="salesTaxIncl">Sales Tax Including</label>
    </div>
</div>

</div>
                                        <div class="col-md-2 d-flex align-items-end">
                                            <div class="form-check">
                <input class="form-check-input" type="checkbox" id="cess" name="cess" {{ $product->cess_percent ? 'checked' : '' }} />
                <label class="form-check-label" for="cess">Cess %</label>
            </div>
                                        </div>
    <!--                                    <div class="col-md-2 d-flex align-items-end">-->
    <!--                                         <div class="form-check">-->
    <!--            <input class="form-check-input border-primary" type="checkbox" id="salesTaxIncl" name="sales_tax_including" {{ $product->sales_tax_including ? 'checked' : '' }} />-->
    <!--            <label class="form-check-label" for="salesTaxIncl">Sales Tax Including</label>-->
    <!--</div>-->
    <!--                                    </div>-->
                                    </div>

                                    <div class="row mb-3">
        <!--                                <div class="col-md-5">-->
        <!--    <label class="form-label">Ingredients</label>-->
        <!--    <input type="text" class="form-control" name="ingredients" value="{{ old('ingredients', $product->ingredients) }}" />-->
        <!--</div>-->
<!--        <div class="col-md-5">-->
<!--    <label class="form-label">Ingredients</label>-->
<!--    <input id="ingredientsInput" type="text" name="ingredients" class="form-control" value="{{ old('ingredients', $product->ingredients) }}">-->
<!--</div>-->

                                    </div>

                                    <div class="row mb-3">
                                        <div class="col-md-12">
            <label class="form-label">Short Description</label>
            <input type="text" class="form-control" name="short_description" value="{{ old('short_description', $product->short_description) }}" />
        </div>
                                    </div>

                                    <div class="row mb-3">
                                        <div class="col-md-12">
                                            <label class="form-label">Description</label>
                                       <!-- Toolbar -->
<div class="d-flex flex-wrap gap-2 mb-2">
    <button type="button" class="btn btn-sm btn-light" data-command="bold"><b>B</b></button>
    <button type="button" class="btn btn-sm btn-light" data-command="italic"><i>I</i></button>
    <button type="button" class="btn btn-sm btn-light" data-command="underline"><u>U</u></button>
    <button type="button" class="btn btn-sm btn-light" data-command="backColor" data-value="yellow">
        <i class="bi bi-paint-bucket"></i>
    </button>
    <button type="button" class="btn btn-sm btn-light" data-command="insertUnorderedList">
        <i class="bi bi-list-ul"></i>
    </button>
    <button type="button" class="btn btn-sm btn-light" data-command="insertOrderedList">
        <i class="bi bi-list-ol"></i>
    </button>
    <button type="button" class="btn btn-sm btn-light" data-command="formatBlock" data-value="pre">
        <i class="bi bi-code-slash"></i>
    </button>
    <button type="button" class="btn btn-sm btn-light" data-command="removeFormat">
        <i class="bi bi-three-dots-vertical"></i>
    </button>
</div>

                                                <!-- Editable Div -->
                                                <div contenteditable="true" id="descriptionEditor" class="form-control bg-white" style="min-height: 80px">{!! old('description', $product->description) !!}</div>
                <input type="hidden" name="description" id="descriptionInput" value="{{ old('description', $product->description) }}" />
            </div>
                                        </div>
                                    </div>

<!--                                    <div class="row mb-3">-->
<!--                                        <div class="col-md-3">-->
<!--            <label for="netWeight" class="form-label">Net Weight</label>-->
<!--            <input type="text" class="form-control" id="netWeight" name="net_weight" value="{{ old('net_weight', $product->net_weight) }}" placeholder="Net Weight" />-->
<!--        </div>-->
<!--        <div class="col-md-9">-->
<!--    <div class="p-3" style="background-color: #f8f9fa; border-radius: 0.25rem">-->
<!--        <label class="form-label">Nutrition</label>-->

<!--        <div id="nutritionContainer">-->
<!--            @foreach ($nutritions as $index => $nutrition)-->
<!--                <div class="row align-items-center mb-2 nutrition-row">-->
<!--                    <div class="col-auto fw-bold number-col">{{ $loop->iteration }}</div>-->

                    <!-- Hidden ID field -->
<!--                    <input type="hidden" name="nutritions[{{ $index }}][id]" value="{{ $nutrition->id }}">-->

<!--                    <div class="col">-->
<!--                        <input type="text" class="form-control"-->
<!--                            name="nutritions[{{ $index }}][name]"-->
<!--                            value="{{ $nutrition->nutrition_name }}"-->
<!--                            placeholder="Name" />-->
<!--                    </div>-->
<!--                    <div class="col">-->
<!--                        <input type="text" class="form-control"-->
<!--                            name="nutritions[{{ $index }}][value]"-->
<!--                            value="{{ $nutrition->nutrition_value }}"-->
<!--                            placeholder="Value" />-->
<!--                    </div>-->
<!--                    <div class="col-auto">-->
<!--                        <button class="btn btn-sm btn-link text-danger remove-row" type="button">-->
<!--                            <i class="bi bi-x-circle"></i>-->
<!--                        </button>-->
<!--                    </div>-->
<!--                </div>-->
<!--            @endforeach-->
<!--        </div>-->

<!--        <a href="#" id="addMore" class="text-primary d-block mt-2 tablea">-->
<!--            <i class="bi bi-plus-circle"></i> Add More-->
<!--        </a>-->
<!--    </div>-->
<!--</div>-->

<!--                                    </div>-->

                            </div>
                        </div>

                        <div class="custom-wrapper-create-product">
                            <h6 class="mb-3">
                                <i class="bi bi-gear-fill text-primary tablea"></i> Pricing Detail
                            </h6>
                            <div class="row mb-3">
                                 <div class="col-md-2">
                <label class="form-label">Purchase Price<span class="text-danger">*</span></label>
                <input type="number" class="form-control" name="purchase_price" value="{{ old('purchase_price', $product->purchase_price) }}" placeholder="0.00" />
            </div>
                                 <div class="col-md-2">
                <label class="form-label">Landing Cost<span class="text-danger">*</span></label>
                <input type="number" class="form-control" name="landing_cost" value="{{ old('landing_cost', $product->landing_cost) }}" placeholder="0" readonly/>
            </div>
                                <div class="col-md-2">
                <label class="form-label">MRP<span class="text-danger">*</span></label>
                <input type="number" class="form-control" name="mrp" value="{{ old('mrp', $product->mrp) }}" placeholder="0.00" />
            </div>
                                <div class="col-md-2">
                                    <label class="form-label">Selling Discount<span
                                            class="text-danger">*</span></label>
                                   <div class="input-group">
                    <span class="input-group-text">₹</span>
                    <input type="number" class="form-control" name="selling_discount" value="{{ old('selling_discount', $product->selling_discount) }}" placeholder="0.00" />
                </div>
                                </div>
                               <div class="col-md-2">
                <label class="form-label">Selling Price<span class="text-danger">*</span></label>
                <input type="number" class="form-control" name="selling_price" value="{{ old('selling_price', $product->selling_price) }}" placeholder="0.00" />
            </div>
                                <div class="col-md-2">
                                    <label class="form-label">Selling Margin<span class="text-danger">*</span></label>
                                    <div class="input-group">
                    <span class="input-group-text">₹</span>
                    <input type="number" class="form-control" name="selling_margin" value="{{ old('selling_margin', $product->selling_margin) }}" placeholder="0" />
                </div>
                                </div>
                            </div>

                            <div class="row">
                               <div class="col-md-2">
                <label class="form-label">Minimum Quantity<span class="text-danger">*</span></label>
                <input type="number" class="form-control" name="min_qty" value="{{ old('minimum_quantity', $product->minimum_quantity) }}" placeholder="0" />
            </div>
                                <div class="col-md-2">
                <label class="form-label">Opening Qty</label>
                <input type="number" class="form-control" name="opening_qty" value="{{ old('opening_qty', $product->opening_qty) }}" placeholder="0" />
            </div>
                                <div class="col-md-2">
                                    <label class="form-label">Membership Margin<span
                                            class="text-danger">*</span></label>
                                   <div class="input-group">
                    <span class="input-group-text">₹</span>
                    <input type="number" class="form-control" name="membership_margin" value="{{ old('membership_margin', $product->membership_margin) }}" placeholder="0.00" />
                </div>
                                </div>
                            </div>
                        </div>

                        <textarea id="myTextarea" name="myTextarea" rows="5" cols="40" placeholder="Type here..."></textarea>

                       @include('partials.edit-variants', ['variants' => $variants])
<tbody class="variant-table-body"></tbody>



    <!--<div class="text-end">-->
    <!--    <button type="submit" class="btn btn-primary">Update Product</button>-->
    <!--</div>-->
         <div class="container-fluid bg-dark py-2 px-3 border mt-2 " style="margin:-1px">
                            <div class="d-flex flex-wrap justify-content-between align-items-center">

                                <!-- Cancel & Clear -->
                                <div class="d-flex gap-2 mb-2 mb-lg-0">
                                    <button type="button" id="cancelButton"
                                        class="btn btn-danger btn-sm btn-responsive">Cancel</button>
                                    <!--<button type="button" id="clearButton"-->
                                    <!--    class="btn btn-warning text-white btn-sm btn-responsive">Clear</button>-->
                                </div>

                                <!-- Print Preview -->
                                <!--  <div class="mb-2 mb-lg-0">
                                    <button type="button" id="printPreviewButton"
                                        class="btn btn-success btn-sm btn-responsive">Save & Print
                                        Preview</button>
                                </div>-->

                                <!-- Action buttons with IDs -->
                                <div class="d-flex flex-wrap gap-2 justify-content-end">
                                    <!-- IMPORTANT: Original Save button - Its onclick="submit_form()" is preserved and will function as before. -->
                                    <!--<button type="button" class="btn btn-primary btn-sm btn-responsive"-->
                                    <!--    onclick="submit_form()">Save</button>-->

                                    <!-- Save & Create New button - Will be handled by new JavaScript -->
                                  <button type="submit" class="btn btn-primary">Save</button>
                                    <!--     <button type="button" class="btn btn-primary btn-sm btn-responsive">Save & Create
                                        New Invoice</button>-->
                                    <!-- This button's functionality is not covered here, it remains as-is. -->
                                </div>

                            </div>
                        </div>
</form>

                    

                    </div>
                </div>
            </div>






        </div>
        <!-- Modal to Add New Entry -->
        <div class="modal fade" id="addTypeModal" tabindex="-1" aria-labelledby="addTypeModalLabel"
            aria-hidden="true">
            <div class="modal-dialog modal-dialog-centered">
                <form id="addTypeForm">
                    <div class="modal-content">
                        <div class="modal-header">
                            <h5 class="modal-title" id="addTypeModalLabel">Add New <span id="modalTypeLabel"></span>
                            </h5>
                            <button type="button" class="btn-close" data-bs-dismiss="modal"
                                aria-label="Close"></button>
                        </div>
                        <div class="modal-body">
                            <input type="hidden" id="typeField" name="type">

                            <div class="mb-2">
                                <label>Enter Name</label>
                                <input type="text" class="form-control" id="typeValue" name="value"
                                    placeholder="Enter name" required>
                            </div>

                            <div class="mb-2 d-none" id="rateInputWrapper">
                                <label>Enter Rate (%)</label>
                                <input type="number" class="form-control" id="typeRate" name="rate"
                                    placeholder="Enter rate">
                            </div>
                        </div>
                        <div class="modal-footer">
                            <button type="submit" class="btn btn-primary">Add</button>
                        </div>
                    </div>
                </form>
            </div>
        </div>


</body>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.6/dist/js/bootstrap.bundle.min.js"></script>
<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>

<script src="{{ asset('js/caragory-brans.js') }}"></script>
<script src="{{ asset('js/contactpage.js') }}"></script>





<script>
$(document).ready(function () {

    function find(selList) {
        for (let s of selList) {
            const $e = $(s);
            if ($e.length) return $e;
        }
        return $();
    }

    const $purchaseSelect = find(['#purchase_tax']);
    const $salesSelect    = find(['#sales_tax']);
    const $purchasePrice  = find(['#purchase_price', 'input[name="purchase_price"]']);
    const $landingCost    = find(['#landing_cost', 'input[name="landing_cost"]']);
    const $mrp            = find(['#mrp', 'input[name="mrp"]']);
    const $sellingPrice   = find(['#selling_price', 'input[name="selling_price"]']);
    const $sellingMargin  = find(['#selling_margin', 'input[name="selling_margin"]']);

    const $purchaseCheckbox = find(['#purchaseTax','#purchaseTaxIncl','#purchase_tax_including','#purchase_tax_check','#purchase_apply']);
    const $salesCheckbox    = find(['#manageBatch','#salesTaxIncl','#sales_tax_including','#sales_tax_check','#sales_apply']);

    let purchaseTaxRate = 0;
    let salesTaxRate = 0;
    let originalEnteredPrice = parseFloat($purchasePrice.val()) || 0;
    let activeTax = null;
    let isUpdating = false;

    function safeSet($el, val) {
        isUpdating = true;
        $el.val(val);
        try { if ($el.is('select') && $.fn.select2 && $el.data('select2')) $el.trigger('change.select2'); } catch(e){}
        setTimeout(()=> isUpdating = false, 0);
    }

    function parseRate($select) {
        if (!$select.length) return 0;
        const v = parseFloat($select.find(':selected').data('rate'));
        return isNaN(v) ? 0 : v;
    }

    function updateSellingMargin() {
        const sellingPrice = parseFloat($sellingPrice.val()) || 0;
        const purchasePrice = parseFloat($purchasePrice.val()) || 0;
        const margin = sellingPrice - purchasePrice;
        safeSet($sellingMargin, margin.toFixed(2));
    }

    function updateSellingPrice() {
        const mrp = parseFloat($mrp.val()) || 0;
        safeSet($sellingPrice, mrp.toFixed(2));
        updateSellingMargin();
    }

    function updateFromPurchaseTax() {
        if (activeTax !== 'purchase') return;

        purchaseTaxRate = parseRate($purchaseSelect);

        // Always use the user-entered original price
        const taxedPrice = originalEnteredPrice * (1 - purchaseTaxRate / 100);
        safeSet($purchasePrice, taxedPrice.toFixed(2));

        // Landing & MRP reflect original value
        safeSet($landingCost, originalEnteredPrice.toFixed(2));
        safeSet($mrp, originalEnteredPrice.toFixed(2));

        updateSellingPrice();
    }

    function updateFromSalesTax() {
    if (activeTax !== 'sales') return;

    salesTaxRate = parseRate($salesSelect);

    let base = originalEnteredPrice; // Always from original purchase price

    if (salesTaxRate > 0) {
        let updatedLanding = base + (base * salesTaxRate / 100);
        safeSet($landingCost, updatedLanding.toFixed(2));
        safeSet($mrp, updatedLanding.toFixed(2));
    } else {
        safeSet($landingCost, base.toFixed(2));
        safeSet($mrp, base.toFixed(2));
    }

    // ✅ This makes sure the purchase price also updates in DB
    safeSet($purchasePrice, base.toFixed(2));

    updateSellingPrice();
}


    function resetToBase() {
        safeSet($purchasePrice, (originalEnteredPrice || 0).toFixed(2));
        safeSet($landingCost, (originalEnteredPrice || 0).toFixed(2));
        safeSet($mrp, (originalEnteredPrice || 0).toFixed(2));
        updateSellingPrice();
    }

    function activatePurchaseTax() {
        activeTax = 'purchase';
        $salesCheckbox.prop('checked', false).prop('disabled', true);
        $salesSelect.prop('disabled', true).trigger('change.select2');
        $purchaseSelect.prop('disabled', false).trigger('change.select2');
        updateFromPurchaseTax();
    }

    function activateSalesTax() {
        activeTax = 'sales';
        $purchaseCheckbox.prop('checked', false).prop('disabled', true);
        $purchaseSelect.prop('disabled', true).trigger('change.select2');
        $salesSelect.prop('disabled', false).trigger('change.select2');
        updateFromSalesTax();
    }

    function deactivateActiveTax() {
        $purchaseCheckbox.prop('disabled', false);
        $salesCheckbox.prop('disabled', false);
        $purchaseSelect.prop('disabled', false).trigger('change.select2');
        $salesSelect.prop('disabled', false).trigger('change.select2');
        activeTax = null;
        resetToBase();
    }

    // Checkbox Events
    $purchaseCheckbox.on('change', function () {
        if (isUpdating) return;
        if ($(this).is(':checked')) {
            if (!$purchaseSelect.val()) {
                alert('Please select a Purchase Tax before enabling it.');
                $(this).prop('checked', false);
                return;
            }
            activatePurchaseTax();
        } else {
            deactivateActiveTax();
        }
    });

    $salesCheckbox.on('change', function () {
        if (isUpdating) return;
        if ($(this).is(':checked')) {
            if (!$salesSelect.val()) {
                alert('Please select a Sales Tax before enabling it.');
                $(this).prop('checked', false);
                return;
            }
            activateSalesTax();
        } else {
            deactivateActiveTax();
        }
    });

    // Select Events
    $purchaseSelect.on('change', function () {
        if (isUpdating) return;
        purchaseTaxRate = parseRate($purchaseSelect);
        if ($purchaseCheckbox.is(':checked')) {
            activatePurchaseTax();
        }
    });

    $salesSelect.on('change', function () {
        if (isUpdating) return;
        salesTaxRate = parseRate($salesSelect);
        if ($salesCheckbox.is(':checked')) {
            activateSalesTax();
        }
    });

    // Purchase Price manual entry
    $purchasePrice.on('input', function () {
        if (isUpdating) return;
        originalEnteredPrice = parseFloat($(this).val()) || 0; // Only update when user types
        safeSet($landingCost, originalEnteredPrice.toFixed(2));
        safeSet($mrp, originalEnteredPrice.toFixed(2));
        if (activeTax === 'purchase') updateFromPurchaseTax();
        else if (activeTax === 'sales') updateFromSalesTax();
        else updateSellingPrice();
    });

    $purchasePrice.on('blur', function () {
        if (activeTax === 'purchase') updateFromPurchaseTax();
        else if (activeTax === 'sales') updateFromSalesTax();
    });

    $mrp.on('input', function () {
        if (isUpdating) return;
        updateSellingPrice();
    });

    // Init
    (function init() {
        originalEnteredPrice = parseFloat($purchasePrice.val()) || 0;
        if ($purchaseCheckbox.is(':checked') && $purchaseSelect.val()) {
            activatePurchaseTax();
            return;
        }
        if ($salesCheckbox.is(':checked') && $salesSelect.val()) {
            activateSalesTax();
            return;
        }
        resetToBase();
    })();

});
</script>









<script>
    // Setup CSRF token for Laravel
    $.ajaxSetup({
        headers: {
            'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
        }
    });

    $(document).ready(function() {
        const dropdownIds = [
            '#category', '#sub_category', '#brand', '#sub_brand',
            '#uom', '#sales_tax', '#purchase_tax'
        ];

        // Initialize Select2 for each dropdown with "Add New" support
        dropdownIds.forEach(function(selector) {
            $(selector).select2({
                placeholder: 'Select or Add',
                allowClear: true,
                width: '100%',
                escapeMarkup: function(markup) {
                    return markup;
                },
                language: {
                    noResults: function(params) {
                        const term = (params && params.term) ? params.term.trim() : '';
                        const type = selector.replace('#', '');

                        return `
              <div class="text-center py-2">
                <span class="select2-add-new btn btn-sm btn-outline-primary"
                      data-type="${type}" data-term="${term}">
                  + Add 
                </span>
              </div>
            `;
                    }
                }
            });
        });

        // Handle Add New click
        $(document).on('click', '.select2-add-new', function() {
            const type = $(this).data('type');
            const term = $(this).data('term');
            openAddModal(type, term);
        });

        // Fetch subcategories when category changes
        $('#category').on('change', function() {
            const categoryId = $(this).val();

            $.ajax({
                url: "{{ route('get_subcategories') }}",
                method: 'POST',
                data: {
                    category_id: categoryId
                },
                success: function(response) {
                    let subCatSelect = $('#sub_category');
                    subCatSelect.empty().append(
                        '<option value="">Select Sub Category</option>');

                    if (response.length === 0) {
                        subCatSelect.append(
                            '<option value="">No Subcategories Found</option>');
                    } else {
                        $.each(response, function(index, subcat) {
                            subCatSelect.append(
                                `<option value="${subcat.id}">${subcat.subcategory_name}</option>`
                            );
                        });
                    }

                    subCatSelect.select2(); // Reinitialize
                },
                error: function(xhr) {
                    console.error("Error fetching subcategories:", xhr.responseText);
                }
            });
        });

        // Modal Form Submit Handler
        $('#addTypeForm').on('submit', function(e) {
            e.preventDefault();

            const type = $('#typeField').val();
            const value = $('#typeValue').val();
            const rate = $('#typeRate').val();

            const formData = {
                type: type,
                value: value,
                _token: $('meta[name="csrf-token"]').attr('content')
            };

            if (type === 'sales_tax' || type === 'purchase_tax') {
                formData.rate = rate;
            }

            if (type === 'sub_category') {
                const catId = $('#category').val();
                if (!catId) {
                    alert("Please select a category first.");
                    return;
                }
                formData.category_id = catId;
            }

            $.ajax({
                url: '/add-type',
                method: 'POST',
                data: formData,
                success: function(res) {
                    if (res.success) {
                        const select = $('#' + type);
                        const newOption = new Option(res.name, res.id, true, true);
                        select.append(newOption).trigger('change');

                        $('#addTypeModal').modal('hide');
                        $('#typeValue').val('');
                        $('#typeRate').val('');
                    } else {
                        alert(res.message || "Failed to add.");
                    }
                },
                error: function(xhr) {
                    console.error("Add type error:", xhr.responseText);
                    alert("Error occurred while adding.");
                }
            });
        });

        // Reset modal on hide
        $('#addTypeModal').on('hidden.bs.modal', function() {
            $('#typeValue').val('');
            $('#typeRate').val('');
            $('#categoryHidden').remove();
            $('#rateInputWrapper').addClass('d-none');
        });
    });

    // Function to open modal with dynamic logic
    function openAddModal(type, value) {
        $('#typeField').val(type);
        $('#typeValue').val(value);
        $('#modalTypeLabel').text(type.replace('_', ' ').replace(/\b\w/g, c => c.toUpperCase()));

        if (type === 'sub_category') {
            const catId = $('#category').val();
            $('#addTypeForm').append(`<input type="hidden" name="category_id" value="${catId}" id="categoryHidden">`);
        } else {
            $('#categoryHidden').remove();
        }

        if (type === 'sales_tax' || type === 'purchase_tax') {
            $('#rateInputWrapper').removeClass('d-none');
        } else {
            $('#rateInputWrapper').addClass('d-none');
            $('#typeRate').val('');
        }

        $('#addTypeModal').modal('show');
    }
</script>


<script>
    document.addEventListener("DOMContentLoaded", function () {
        const input = document.querySelector('#ingredientsInput');

        // Get existing comma-separated ingredients from the input value
        const existingIngredients = input.value.split(',').map(s => s.trim()).filter(Boolean);

        // Create Tagify instance
        const tagify = new Tagify(input, {
            whitelist: [],
            dropdown: {
                enabled: 0
            }
        });

        // Load existing tags into Tagify
        tagify.addTags(existingIngredients);
    });
</script>

<script>
    function calculateSellingPriceAndMargin() {
        const mrp = parseFloat(document.querySelector('[name="mrp"]').value) || 0;
        const discount = parseFloat(document.querySelector('[name="selling_discount"]').value) || 0;
        const purchasePrice = parseFloat(document.querySelector('[name="purchase_price"]').value) || 0;

        // Calculate Selling Price = MRP - Discount
        let sellingPrice = mrp - discount;
        if (sellingPrice < 0) sellingPrice = 0;

        // Validate: Selling Price should not be more than MRP
        if (sellingPrice > mrp) {
            sellingPrice = mrp;
        }

        document.querySelector('[name="selling_price"]').value = sellingPrice.toFixed(2);

        // Calculate Margin = Selling Price - Purchase Price
        const margin = sellingPrice - purchasePrice;
        document.querySelector('[name="selling_margin"]').value = margin.toFixed(2);
    }

    // Add event listeners to related fields
    document.addEventListener('DOMContentLoaded', function () {
        const mrpInput = document.querySelector('[name="mrp"]');
        const discountInput = document.querySelector('[name="selling_discount"]');
        const purchasePriceInput = document.querySelector('[name="purchase_price"]');

        [mrpInput, discountInput, purchasePriceInput].forEach(input => {
            input.addEventListener('input', calculateSellingPriceAndMargin);
        });

        // Trigger once on page load for initial calculation
        calculateSellingPriceAndMargin();
    });
</script>
<script>
    document.addEventListener('DOMContentLoaded', function () {
        const editor = document.getElementById('descriptionEditor');
        const input = document.getElementById('descriptionInput');
        const buttons = document.querySelectorAll('[data-command]');

        // Formatting buttons
        buttons.forEach(button => {
            button.addEventListener('click', function () {
                const command = this.getAttribute('data-command');
                const value = this.getAttribute('data-value') || null;
                document.execCommand(command, false, value);
                editor.focus();
                updateInput();
            });
        });

        // Sync content to hidden input
        function updateInput() {
            input.value = editor.innerHTML;
        }

        // Update on manual edit
        editor.addEventListener('input', updateInput);
    });
</script>
<script>
    function add_varient_form() {
        const container = document.querySelector('.varient_form_container');

        const newRow = document.createElement('div');
        newRow.className = 'row mb-3 border py-2 pe-2 me-1';

        newRow.innerHTML = `
<div class="col-md-11">
<div class="row">
<div class="col-md-3">
<label class="form-label">Option Name<span class="text-danger">*</span></label>
<input type="text" class="form-control" placeholder="Eg. Size, Color">
</div>
<div class="col-md-9">
<label class="form-label">Option Values<span class="text-danger">*</span></label>
<input type="text" class="form-control" placeholder="Enter Option Value">
</div>
</div>
</div>
<div class="col-md-1 border d-flex justify-content-center align-items-center">
<i class="fa-regular fa-circle-xmark text-danger fs-2" onclick="delete_varient_form(this)"></i>
</div>
`;

        container.appendChild(newRow);
    }

    function delete_varient_form(element) {
        const row = element.closest('.row');
        row.remove();
    }

    function add_varient() {
        document.getElementById("add_varient_button_container").style.display = "none";
        document.getElementById("varient_div").style.display = "block";
        make_json();
    }
</script>

<script>
    function getCombinations(arr) {
        return arr.reduce((acc, val) => {
            const result = [];
            acc.forEach(a => {
                val.forEach(v => result.push([...a, v]));
            });
            return result;
        }, [
            []
        ]);
    }

   function generateVariantsTable() {
    const optionNames = document.querySelectorAll('.option-name');
    const optionValues = document.querySelectorAll('.option-values');
    const variantsTableBody = document.querySelector('.variant-table-body');

    let optionGroups = [];

    optionValues.forEach((input, i) => {
        const values = input.value.split(',').map(v => v.trim()).filter(Boolean);
        const name = optionNames[i].value.trim() || `Option${i + 1}`;

        if (values.length > 0) {
            optionGroups.push(values.map(value => ({
                name,
                value
            })));
        }
    });

    if (optionGroups.length === 0) {
        return;
    }

    const combinations = getCombinations(optionGroups);

    // Clear table body before inserting
    variantsTableBody.innerHTML = '';

    combinations.forEach((combo, index) => {
        const variantLabel = combo.map(c => c.value).join(' / ');

        const row = `
            <tr>
                <td><input type="text" class="form-control" name="variants[${index}][variant]" value="${variantLabel}" readonly></td>
                <td><input type="text" class="form-control" name="variants[${index}][item_code]" placeholder="Item code"></td>
                <td><input type="number" class="form-control" name="variants[${index}][purchase_price]" value="0"></td>
                <td><input type="number" class="form-control" name="variants[${index}][landing_cost]" value="0"></td>
                <td><input type="number" class="form-control" name="variants[${index}][mrp]" value="0.00" step="0.01"></td>
                <td>
                    <div class="input-group">
                        <span class="input-group-text">₹</span>
                        <input type="number" class="form-control" name="variants[${index}][selling_discount]" value="0.00" step="0.01">
                    </div>
                </td>
                <td><input type="number" class="form-control" name="variants[${index}][selling_price]" value="0.00" step="0.01" readonly></td>
                <td>
                    <div class="input-group">
                        <span class="input-group-text">₹</span>
                        <input type="number" class="form-control" name="variants[${index}][selling_margin]" value="0" readonly>
                    </div>
                </td>
                <td><input type="number" class="form-control" name="variants[${index}][min_qty]" value="0"></td>
                <td><input type="number" class="form-control" name="variants[${index}][opening_qty]" value="0"></td>
                <td>
                    <div class="input-group">
                        <span class="input-group-text">₹</span>
                        <input type="number" class="form-control" name="variants[${index}][membership_margin]" value="0">
                    </div>
                </td>
            </tr>
        `;

        variantsTableBody.insertAdjacentHTML('beforeend', row);
    });

    // 🔄 Call calculation logic AFTER rows are inserted
    attachVariantAutoCalculations();
}

function attachVariantAutoCalculations() {
    const rows = document.querySelectorAll('.variant-table-body tr');

    rows.forEach(row => {
        const mrpInput = row.querySelector('[name*="[mrp]"]');
        const discountInput = row.querySelector('[name*="[selling_discount]"]');
        const purchasePriceInput = row.querySelector('[name*="[purchase_price]"]');
        const sellingPriceInput = row.querySelector('[name*="[selling_price]"]');
        const marginInput = row.querySelector('[name*="[selling_margin]"]');

        if (!mrpInput || !discountInput || !purchasePriceInput || !sellingPriceInput || !marginInput) return;

        function calculateVariantFields() {
            const mrp = parseFloat(mrpInput.value) || 0;
            const discount = parseFloat(discountInput.value) || 0;
            const purchasePrice = parseFloat(purchasePriceInput.value) || 0;

            let sellingPrice = mrp - discount;
            if (sellingPrice < 0) sellingPrice = 0;
            if (sellingPrice > mrp) sellingPrice = mrp;

            sellingPriceInput.value = sellingPrice.toFixed(2);
            marginInput.value = (sellingPrice - purchasePrice).toFixed(2);
        }

        [mrpInput, discountInput, purchasePriceInput].forEach(input => {
            input.addEventListener('input', calculateVariantFields);
        });

        calculateVariantFields();
    });
}

    
    let values_Count = 0
    let values_details = {};

    function make_json() {
        let option_values_input = document.getElementById("option_values_input");

        option_values_input.addEventListener("input", option_updated);



        console.log("doneeeeeeeeeeee");

    }

    function option_updated() {
        console.log("updated");
        let option_values_input = document.getElementById("option_values_input");
        let value = option_values_input.value;
        const valuesArray = value.split(',').map(item => item.trim()).filter(item => item !== "");

        values_Count = valuesArray.length;

        // console.log("Split values:", valuesArray);
        console.log("Number of splits:", values_Count);

    }


    // This function is calles when make json button is pressed

    function make_json2() {
        
        let a = values_Count - 1; // Number of rows or tds, as per your logic
        let return_json = {};

        const rows = document.querySelectorAll("tr"); // You can narrow this if needed

        rows.forEach((row, rowIndex) => {
            const inputs = row.querySelectorAll("input");
            let rowData = {};

            inputs.forEach((input) => {
                rowData[input.name] = input.value;
            });

            return_json[`row_${rowIndex}`] = rowData;
        });

        // return return_json;
        // console.log(return_json);

        let zzz = JSON.stringify(return_json)

        console.log(zzz);

        document.getElementById("myTextarea").value = zzz;
}

// function submit_form() {
//   event.preventDefault(); // Prevent form from refreshing (optional if triggered by a button)

//   let product_form = document.getElementById("product_form");

//   const jsonData = make_json2(); // Use the result if needed
//   console.log(jsonData); // Just for checking

//   // If you still want to submit the form the normal way, do:
//   product_form.submit(); // ← You missed the parentheses
// }


//     // Auto-generate table on input
//     document.addEventListener('input', function(e) {
//         if (e.target.classList.contains('option-name') || e.target.classList.contains('option-values')) {
//             generateVariantsTable();
//         }
//     });
//     document.querySelector("form").addEventListener("submit", function(e) {
//         e.preventDefault(); // prevent default form submission
//         generateVariantsTable(); // force regenerate variant rows

//         // Wait a tick for DOM to update
//       setTimeout(() => {
//         // Debug: Show inputs just before submitting
//         const inputs = document.querySelectorAll('input[name^="nutritions"]');
//         inputs.forEach(input => console.log(input.name, input.value));

//         this.submit(); // now safely submit
//     }, 200);
//     });
</script>
<script>
document.getElementById("addMore").addEventListener("click", function (e) {
    e.preventDefault();

    const container = document.getElementById("nutritionContainer");
    const currentIndex = container.querySelectorAll(".nutrition-row").length;

    const row = document.createElement("div");
    row.className = "row align-items-center mb-2 nutrition-row";

    row.innerHTML = `
        <div class="col-auto fw-bold number-col">${currentIndex + 1}</div>

        <!-- No ID input for new rows -->

        <div class="col">
            <input type="text" class="form-control" name="nutritions[${currentIndex}][name]" placeholder="Name" />
        </div>
        <div class="col">
            <input type="text" class="form-control" name="nutritions[${currentIndex}][value]" placeholder="Value" />
        </div>
        <div class="col-auto">
            <button class="btn btn-sm btn-link text-danger remove-row" type="button">
                <i class="bi bi-x-circle"></i>
            </button>
        </div>
    `;

    container.appendChild(row);
});

document.getElementById("nutritionContainer").addEventListener("click", function (e) {
    if (e.target.closest(".remove-row")) {
        const row = e.target.closest(".nutrition-row");
        row.remove();

        // Re-index names and numbers
        const rows = document.querySelectorAll(".nutrition-row");
        rows.forEach((row, index) => {
            row.querySelector(".number-col").textContent = index + 1;
            const inputs = row.querySelectorAll("input");

            // Re-assign input names (handle both with and without hidden ID)
            let inputIndex = 0;
            inputs.forEach(input => {
                const type = input.type;
                const field = input.name.includes('[name]') ? 'name' :
                              input.name.includes('[value]') ? 'value' :
                              input.name.includes('[id]') ? 'id' : null;

                if (field) {
                    input.name = `nutritions[${index}][${field}]`;
                    inputIndex++;
                }
            });
        });
    }
});
</script>

<script>
$(document).on('input change', '.purchase-price, .purchase-tax', function () {
    const $row = $(this).closest('tr');

    // Get raw purchase price entered
    let purchasePrice = parseFloat($row.find('.purchase-price').val()) || 0;

    // Get tax percentage from dropdown
    let purchaseTax = parseFloat($row.find('.purchase-tax').val()) || 0;

    // Calculate tax amount
    let taxAmount = (purchasePrice * purchaseTax) / 100;

    // Final purchase price after applying tax
    let finalPurchasePrice = purchasePrice + taxAmount;

    // Set updated purchase price (read-only or visible elsewhere)
    $row.find('.final-purchase-price').val(finalPurchasePrice.toFixed(2)); // Add this input in HTML

    // Set landing cost (readonly)
    $row.find('.landing-cost').val(finalPurchasePrice.toFixed(2));

    // Update MRP (Optional: Add markup logic here if needed)
    let markup = 0.2; // example 20% markup
    let mrp = finalPurchasePrice + (finalPurchasePrice * markup);
    $row.find('.mrp').val(mrp.toFixed(2));
});

</script>

</html>