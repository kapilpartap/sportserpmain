<!DOCTYPE html>

<html lang="en">



<head>

    <meta charset="UTF-8">

    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <meta name="csrf-token" content="{{ csrf_token() }}">

    <script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>





    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.7.2/css/all.min.css">

    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.6/dist/css/bootstrap.min.css">

    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css" rel="stylesheet" />

    <link href="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/css/select2.min.css" rel="stylesheet" />

    <script src="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/js/select2.min.js"></script>

    <link rel="preconnect" href="https://fonts.googleapis.com">

    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>

    <link

        href="https://fonts.googleapis.com/css2?family=Crimson+Pro:ital,wght@0,200..900;1,200..900&family=IBM+Plex+Mono:ital,wght@0,100;0,200;0,300;0,400;0,500;0,600;0,700;1,100;1,200;1,300;1,400;1,500;1,600;1,700&family=Inter:ital,opsz,wght@0,14..32,100..900;1,14..32,100..900&family=Jost:ital,wght@0,100..900;1,100..900&family=Lora:ital,wght@0,400..700;1,400..700&family=Montserrat:ital,wght@0,100..900;1,100..900&family=Onest:wght@100..900&family=Outfit:wght@100..900&family=Roboto:ital,wght@0,100..900;1,100..900&family=VT323&display=swap"

        rel="stylesheet">

    <!-- Add this in your <head> or before </body> -->

    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>



    <link rel="stylesheet" href="{{ asset('css/style.css') }}">


    <!-- Tagify CSS -->
    <link rel="stylesheet" href="https://unpkg.com/@yaireo/tagify/dist/tagify.css">

    <!-- Tagify JS -->
    <script src="https://unpkg.com/@yaireo/tagify"></script>

    <!-- <link rel="stylesheet" href="dashborad.css">

  <link rel="stylesheet" href="menu.css"> -->

    <title>Create Product</title>

    <style>
        #varient_div {

            display: none;

        }



        #myTextarea {

            height: 0px;

            width: 0px;

        }



        /* Basic styling for the custom modal */

        .modal {

            display: none;

            /* Hidden by default */

            position: fixed;

            /* Stay in place */

            z-index: 1050;

            /* Sit on top, above bootstrap modals */

            left: 0;

            top: 0;

            width: 100%;

            /* Full width */

            height: 100%;

            /* Full height */

            overflow: auto;

            /* Enable scroll if needed */

            background-color: rgba(0, 0, 0, 0.4);

            /* Black w/ opacity */

            justify-content: center;

            /* Center horizontally */

            align-items: center;

            /* Center vertically */

            padding: 1rem;

            /* Add some padding for smaller screens */

            box-sizing: border-box;

            /* Include padding in element's total width and height */

        }





        .modal-content {

            background-color: #fefefe;

            margin: auto;

            /* Centering for older browsers */

            padding: 20px;

            border: 1px solid #888;

            width: 90%;

            /* Responsive width */

            max-width: 500px;

            /* Max width for larger screens */

            border-radius: 8px;

            box-shadow: 0 4px 8px rgba(0, 0, 0, 0.2);

            text-align: center;

            display: flex;

            /* Use flex for content layout */

            flex-direction: column;

            gap: 15px;

        }

        #descriptionEditor {

            min-height: 80px;

            max-height: 200px;

            overflow-y: auto;

            padding: 8px;

            box-sizing: border-box;

        }

        .ingredient-wrapper {

            min-height: 38px;

            overflow-x: auto;

        }



        .modal-footer {

            display: flex;

            justify-content: center;

            gap: 10px;

        }



        @media (max-width: 576px) {



            /* Small devices (landscape phones, 576px and down) */

            .modal-content {

                width: 95%;

                padding: 15px;

            }



            .modal-footer button {

                flex-grow: 1;

                /* Make buttons fill available space */

            }

        }



        .modal-backdrop.show {

            z-index: -1;

        }

        input::-webkit-outer-spin-button,
        input::-webkit-inner-spin-button {
            -webkit-appearance: none;
            margin: 0;
        }

        .tagify__tag {
            --tag-bg: red !important;
            --tag-text-color: white !important;
            /* so text is visible */
        }


        /* For Firefox */
        input[type=number] {
            -moz-appearance: textfield;
        }


        /* Full red tag including the remove button */
        .tagify__tag {
            background-color: #1F95D3 !important;
            color: white !important;
            border: none !important;
            border-radius: 4px;
        }

        /* Make the inner div also red */
        .tagify__tag>div {
            background-color: #1F95D3 !important;
            color: white !important;
        }

        .tagify__tag>div::before {
            box-shadow: none !important;
        }

        /* Remove button inside tag */
        .tagify__tag__removeBtn {
            color: white !important;
            background: rgba(0, 0, 0, 0.201) !important;
            border-left: 1px solid rgba(255, 255, 255, 0.3);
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

                            <span class="text-black fs-5 fw-medium">Create New Product</span>



                            <div class="divider"></div>

                            <i class="bi bi-house fs-5 text-dark"></i>

                        </div>







                        @if (session('success'))

                        <div class="alert alert-success">

                            {{ session('success') }}

                        </div>

                        @endif







                        @if (session('error'))

                        <div class="alert alert-danger">

                            {{ session('error') }}

                        </div>

                        @endif



                        @if ($errors->any())

                        <div class="alert alert-danger">

                            <ul>

                                @foreach ($errors->all() as $error)

                                <li>{{ $error }}</li>

                                @endforeach

                            </ul>

                        </div>

                        @endif



                        <div class="custom-wrapper-create-product mb-3">

                            <div class="container-fluid py-3">

                                <h6 class="mb-3">

                                    <i class="bi bi-gear-fill text-primary tablea"></i> General

                                    Details

                                </h6>



                                <form action="{{ route('product_store') }}" method="POST" id="product_form">



                                    @csrf

                                    <!-- Hidden input to determine form action for backend -->

                                    <input type="hidden" name="action_type" id="actionTypeInput" value="save">



                                    <div class="row mb-3">

                                        <!--<div class="col-md-3">-->

                                        <!--    <div class="d-flex justify-content-between align-items-center mb-1">-->

                                        <!--        <label class="form-label m-0">Item Code/Barcode <span class="text-danger">*</span></label>-->

                                        <!--        <div class="form-check m-0">-->

                                        <!--            <input class="form-check-input" type="checkbox" id="autoGenerate"  required />-->

                                        <!--            <label class="form-check-label" for="autoGenerate">Auto-->

                                        <!--                Generate</label>-->

                                        <!--        </div>-->

                                        <!--    </div>-->

                                        <!--    <input type="text" class="form-control" style="width: 100%;"-->

                                        <!--        placeholder="Item Code/Barcode" name="item_code"    />-->

                                        <!--</div>-->

                                        <div class="col-md-3">

                                            <div class="d-flex justify-content-between align-items-center mb-1">

                                                <label class="form-label m-0">Item Code/Barcode <span class="text-danger">*</span></label>

                                                <div class="form-check m-0">

                                                    <input class="form-check-input" type="checkbox" id="autoGenerate" {{ $nextItemCode ? 'disabled' : '' }} />

                                                    <label class="form-check-label" for="autoGenerate">Auto Generate</label>

                                                </div>

                                            </div>



                                            <input type="text" class="form-control" style="width: 100%;"

                                                placeholder="Item Code/Barcode"

                                                name="item_code"

                                                id="item_code"

                                                value="{{ old('item_code', $nextItemCode) }}" />

                                        </div>





                                        <div class="col-md-3">

                                            <label class="form-label">Product Name <span class="text-danger">*</span></label>

                                            <input type="text" class="form-control" placeholder="Product Name" name="product_name" id="productNameInput" required />

                                        </div>



                                        <div class="col-md-3">

                                            <label class="form-label">Print Name</label>

                                            <input type="text" class="form-control" placeholder="Print Name"

                                                name="print_name" id="printNameInput" />

                                        </div>



                                        <div class="col-md-3">

                                            <label class="form-label">Category</label>

                                            <select class="form-select" name="category" id="category">

                                                <option value="" selected disabled hidden> select category</option>

                                                @foreach ($categories as $category)

                                                <option value="{{ $category->id }}">{{ $category->category_name }}

                                                </option>

                                                @endforeach

                                            </select>

                                        </div>

                                    </div>





                                    <div class="row mb-3">

                                        <div class="col-md-2">

                                            <label class="form-label">Sub Category</label>

                                            <select class="form-select" name="sub_category" id="sub_category">

                                                <option value="" selected disabled hidden>Sub Category</option>

                                            </select>





                                        </div>

                                        <div class="col-md-2">

                                            <label class="form-label">Select Brand<span

                                                    class="text-danger">*</span></label>

                                            <select class="form-select" name="brand" id="brand">

                                                <option value="" selected disabled hidden>Brand</option>

                                                @foreach ($brands as $brand)

                                                <option value="{{ $brand->id }}">{{ $brand->brand_name }}

                                                </option>

                                                @endforeach

                                            </select>



                                        </div>

                                        <div class="col-md-2">

                                            <label class="form-label" for="sub_brand">Sub Brand</label>

                                            <select class="form-select" name="sub_brand" id="sub_brand">

                                                <option value="" selected disabled hidden>Select Sub Brand</option>

                                                @foreach ($subbrands as $sub)

                                                <option value="{{ $sub->id }}">{{ $sub->subbrand_name }}

                                                </option>

                                                @endforeach

                                            </select>



                                        </div>

                                        <div class="col-md-2">

                                            <label class="form-label">Select UOM<span

                                                    class="text-danger">*</span></label>

                                            <select class="form-select" name="uom" id="uom">

                                                <option value"" selected disabled hidden>Select UOM</option>

                                                @foreach ($uoms as $uom)

                                                <option value="{{ $uom->id }}">{{ $uom->name }}</option>

                                                @endforeach

                                            </select>



                                        </div>

                                        <div class="col-md-2">

                                            <label class="form-label">HSN Code</label>

                                            <input type="text"

                                                class="form-control"

                                                name="hsn_code"

                                                placeholder="HSN Code"

                                                minlength="4"

                                                maxlength="8"

                                                pattern="^\d{4,8}$"

                                                title="Enter 4 to 8 digits only"

                                                oninput="this.value = this.value.replace(/[^0-9]/g, '').slice(0, 8)" />

                                        </div>

                                        <div class="col-md-2">

                                            <label class="form-label">Purchase Tax<span

                                                    class="text-danger">*</span></label>

                                            <select class="form-select" name="purchase_tax" id="purchase_tax" disabled>

                                                <option value="">Select Purchase Tax</option>

                                                @foreach ($purchaseTaxes as $tax)

                                                <option value="{{ $tax->id }}"

                                                    data-rate="{{ $tax->rate }}">

                                                    {{ $tax->name }} ({{ $tax->rate }}%)

                                                </option>

                                                @endforeach

                                            </select>

                                        </div>



                                    </div>



                                    <div class="row mb-3">

                                        <!--<div class="col-md-2">-->

                                        <!--    <label class="form-label">Sales Tax<span class="text-danger">*</span></label>-->

                                        <!--    <select class="form-select" name="sales_tax" id="sales_tax">-->

                                        <!--        <option>Select Sales Tax</option>-->

                                        <!--        @foreach ($salesTaxes as $tax)-->

                                        <!--            <option value="{{ $tax->id }}">{{ $tax->name }}</option>-->

                                        <!--        @endforeach-->

                                        <!--    </select>-->



                                        <!--</div>-->



                                        <div class="col-md-2">

                                            <label class="form-label">Sales Tax<span class="text-danger">*</span></label>

                                            <select class="form-select" name="sales_tax" id="sales_tax">

                                                <option value="">Select Sales Tax</option>

                                                @foreach ($salesTaxes as $tax)

                                                <option value="{{ $tax->rate }}">{{ $tax->name }} - {{ $tax->rate }}%</option>

                                                @endforeach

                                            </select>

                                        </div>





                                        <div class="col-md-3 d-flex flex-column justify-content-end">

                                            <div class="form-check">

                                                <input class="form-check-input" type="checkbox" id="purchase_tax_including"

                                                    name="purchase_tax_including" />

                                                <label class="form-check-label" for="purchase_tax_including">Purchase Tax Including</label>

                                            </div>

                                            <div class="form-check">

                                                <input class="form-check-input" type="checkbox" id="sales_tax_including"

                                                    name="sales_tax_including" checked />

                                                <label class="form-check-label" for="sales_tax_including">Sales Tax Including</label>

                                            </div>





                                            <!--<div class="form-check mb-2">-->

                                            <!--    <input class="form-check-input styled-radio" type="radio"-->

                                            <!--        id="option1" name="purchase_tax_including" value="1">-->

                                            <!--    <label class="form-check-label" for="option1">-->

                                            <!--        Purchase Tax Including-->

                                            <!--    </label>-->

                                            <!--</div>-->

                                            <!--<div class="form-check">-->

                                            <!--    <input class="form-check-input styled-radio" type="radio"-->

                                            <!--        id="option2" name="sales_tax_including" value="1" checked>-->

                                            <!--    <label class="form-check-label" for="option2">-->

                                            <!--        Sales Tax Including-->

                                            <!--    </label>-->

                                            <!--</div>-->



                                        </div>

                                        <div class="col-md-2 d-flex align-items-end">

                                            <div class="form-check">

                                                <input class="form-check-input" type="checkbox" id="cess"

                                                    name="cess" />

                                                <label class="form-check-label" for="cess">Cess %</label>

                                            </div>

                                        </div>

                                        <div class="col-md-2 d-flex align-items-end">

                                            <div class="form-check">

                                                <input class="form-check-input border-primary" type="checkbox"

                                                    id="multi_batch" checked name="multi_batch" />

                                                <label class="form-check-label" for="multi_batch">Manage

                                                    MultiBatch</label>



                                            </div>

                                        </div>

                                    </div>



                                    <!--<div class="row mb-3">-->

                                    <!--    <div class="col-md-5">-->

                                    <!--        <label class="form-label">Ingredients</label>-->

                                    <!--        <div class="ingredient-wrapper border rounded d-flex align-items-center"-->

                                    <!--            style=" padding: 0 8px;">-->

                                    <!-- Tags will be added here dynamically -->

                                    <!--            <input type="text" class="form-control border-0"-->

                                    <!--                id="ingredientInput" placeholder="Type & press Enter"-->

                                    <!--                style="flex: 1; min-width: 100px; height: 38px;">-->

                                    <!--        </div>-->

                                    <!--        <input type="hidden" name="ingredients" id="ingredientsHidden" />-->

                                    <!--    </div>-->

                                    <!--</div>-->



                                    <div class="row mb-3">

                                        <div class="col-md-12">

                                            <label class="form-label">Short Description</label>

                                            <input type="text" class="form-control"

                                                placeholder="Enter Short Description" name="short_description" />

                                        </div>

                                    </div>



                                    <div class="row mb-3">

                                        <div class="col-md-12">

                                            <label class="form-label">Description</label>

                                            <div class="border p-2 rounded bg-light" style="min-height: 150px">

                                                <!-- Toolbar -->

                                                <div class="d-flex flex-wrap gap-2 mb-2">

                                                    <button type="button" class="btn btn-sm btn-light" onclick="formatText('bold')"><b>B</b></button>

                                                    <button type="button" class="btn btn-sm btn-light" onclick="formatText('italic')"><i>I</i></button>

                                                    <button type="button" class="btn btn-sm btn-light" onclick="formatText('underline')"><u>U</u></button>

                                                    <button type="button" class="btn btn-sm btn-light" onclick="formatText('foreColor', 'red')"><i class="bi bi-paint-bucket"></i></button>

                                                    <button type="button" class="btn btn-sm btn-light" onclick="formatText('insertUnorderedList')"><i class="bi bi-list-ul"></i></button>

                                                    <button type="button" class="btn btn-sm btn-light" onclick="formatText('insertOrderedList')"><i class="bi bi-list-ol"></i></button>

                                                    <button type="button" class="btn btn-sm btn-light" onclick="formatText('formatBlock', 'pre')"><i class="bi bi-code-slash"></i></button>

                                                    <button type="button" class="btn btn-sm btn-light" onclick="saveDescription()"><i class="bi bi-save"></i></button>

                                                </div>



                                                <!-- Editable Div -->

                                                <div contenteditable="true" id="descriptionEditor" class="form-control bg-white" style="min-height: 120px;"></div>



                                                <!-- Hidden input to hold the value -->

                                                <input type="hidden" name="description" id="descriptionInput" />

                                            </div>

                                        </div>

                                    </div>



                                    <!--<div class="row mb-3">-->

                                    <!--    <div class="col-md-3">-->

                                    <!--        <label for="netWeight" class="form-label">Net Weight</label>-->

                                    <!--        <input type="text" class="form-control" id="netWeight"-->

                                    <!--            placeholder="Net Weight" name="net_weight" />-->

                                    <!--    </div>-->

                                    <!--    <div class="col-md-9">-->

                                    <!--        <div class="p-3"-->

                                    <!--            style="background-color: #f8f9fa; border-radius: 0.25rem">-->

                                    <!--            <label class="form-label">Nutrition</label>-->

                                    <!--            <div id="nutritionContainer">-->

                                    <!--                <div class="row align-items-center g-2 mb-2 nutrition-row">-->

                                    <!--                    <div class="col-auto d-flex align-items-center fw-bold"-->

                                    <!--                        style="min-width: 30px">1</div>-->

                                    <!--                    <div class="col">-->

                                    <!--                        <input type="text" class="form-control"-->

                                    <!--                            placeholder="Nutrition Name"-->

                                    <!--                            name="nutritions[0][name]" />-->

                                    <!--                    </div>-->

                                    <!--                    <div class="col">-->

                                    <!--                        <input type="text" class="form-control"-->

                                    <!--                            placeholder="Nutrition Value"-->

                                    <!--                            name="nutritions[0][value]" />-->

                                    <!--                    </div>-->

                                    <!--                    <div class="col-auto">-->

                                    <!-- Click to remove this row -->

                                    <!--                        <a href="javascript:void(0);"-->

                                    <!--                            class="text-danger fs-7 remove-nutrition"-->

                                    <!--                            title="Remove">-->

                                    <!--                            <i class="bi bi-x-circle"></i>-->

                                    <!--                        </a>-->

                                    <!--                    </div>-->

                                    <!--                </div>-->

                                    <!--            </div>-->

                                    <!--            <a href="#" class="text-primary d-inline-block mt-2 tablea"-->

                                    <!--                id="addMore">-->

                                    <!--                <i class="bi bi-plus-circle"></i> Add More Nutrition-->

                                    <!--            </a>-->

                                    <!--        </div>-->

                                    <!--    </div>-->



                                    <!--</div>-->



                            </div>

                        </div>



                        <div class="custom-wrapper-create-product">

                            <h6 class="mb-3">

                                <i class="bi bi-gear-fill text-primary tablea"></i> Pricing Detail

                            </h6>

                            <div class="row mb-3">


                                <div class="col-md-2">

                                    <label class="form-label">Purchase Price<span class="text-danger">*</span></label>

                                    <input type="number" class="form-control" placeholder="0.00"

                                        name="purchase_price" id="purchase_price" />

                                </div>

                                <div class="col-md-2">

                                    <label class="form-label">Landing Cost<span class="text-danger">*</span></label>

                                    <input type="number" class="form-control" placeholder="0"

                                        name="landing_cost" id="landing_cost" readonly />

                                </div>

                                <div class="col-md-2">

                                    <label class="form-label">MRP<span class="text-danger">*</span></label>

                                    <input type="number" class="form-control" placeholder="0.00" name="mrp" id="mrp" />

                                </div>

                                <div class="col-md-2">

                                    <label class="form-label">Selling Discount<span

                                            class="text-danger">*</span></label>

                                    <div class="input-group">

                                        <span class="input-group-text">₹</span>

                                        <input type="number" class="form-control" placeholder="0.00"

                                            name="selling_discount" id="selling_discount" />

                                    </div>

                                </div>

                                <div class="col-md-2">

                                    <label class="form-label">Selling Price<span class="text-danger">*</span></label>

                                    <input type="number" class="form-control" placeholder="0.00"

                                        name="selling_price" id="selling_price" />

                                </div>

                                <div class="col-md-2">

                                    <label class="form-label">Selling Margin<span class="text-danger">*</span></label>

                                    <div class="input-group">

                                        <span class="input-group-text">₹</span>

                                        <input type="number" class="form-control" placeholder="0"

                                            name="selling_margin" id="selling_margin" />

                                    </div>

                                </div>

                            </div>



                            <div class="row">

                                <div class="col-md-2">

                                    <label class="form-label">Minimum Quantity<span

                                            class="text-danger">*</span></label>

                                    <input type="number" class="form-control" placeholder="0" name="min_qty" />

                                </div>

                                <div class="col-md-2">

                                    <label class="form-label">Opening Qty</label>

                                    <input type="number" class="form-control" placeholder="0" name="opening_qty" />

                                </div>

                                <div class="col-md-2">

                                    <label class="form-label">Membership Margin<span

                                            class="text-danger">*</span></label>

                                    <div class="input-group">

                                        <span class="input-group-text">₹</span>

                                        <input type="number" class="form-control" placeholder="0.00"

                                            name="membership_margin" />

                                    </div>

                                </div>

                            </div>

                        </div>



                        <textarea id="myTextarea" name="myTextarea" rows="5" cols="40" placeholder="Type here..."></textarea>



                        <div class="custom-wrapper-create-product variant mt-3">

                            <!-- Add Variant Section -->

                            <div class="card p-3" id="varient_div">

                                <div class="mb-3">

                                    <h6>Variants <small class="text-muted">product comes in multiple versions, like

                                            different sizes or

                                            colors.</small></h6>

                                </div>



                                <div class="varient_form_container">







                                    <div class="row mb-3 border py-2 pe-2 me-1">

                                        <div class="col-md-11">

                                            <div class="row">

                                                <div class="col-md-3">

                                                    <label class="form-label">Option Name<span

                                                            class="text-danger">*</span></label>

                                                    <input type="text" class="form-control option-name"

                                                        name="variant_options[][name]" placeholder="Eg. Size, Color">

                                                </div>



                                                <div class="col-md-9">

                                                    <label class="form-label">Option Values<span

                                                            class="text-danger">*</span></label>

                                                    <input type="text" class="option-values"

                                                        id="option_values_input" name="variant_options[][values]"

                                                        placeholder="Enter Option Value (comma-separated)" style="width:0px; height:0px; border:none;">
                                                    <input type="text" class="form-control option_value_input">

                                                </div>





                                                <!-- <div class="col-md-9">-->

                                                <!--    <label class="form-label">Option Values<span class="text-danger">*</span></label>-->

                                                <!--    <div class="form-control d-flex flex-wrap align-items-start gap-1 option-values-container" style="min-height:38px;">-->

                                                <!--        <input type="text" class="border-0 flex-grow-1 option-values-input" placeholder="Type and press Enter" style="outline:none;min-width:100px;">-->

                                                <!--    </div>-->

                                                <!--    <input type="hidden" class="option-values-hidden" name="variant_options[][values]">-->

                                                <!--</div>-->



                                            </div>

                                        </div>

                                        <div class="col-md-1 border d-flex justify-content-center align-items-center">

                                            <i class="fa-regular fa-circle-xmark text-danger fs-5"

                                                onclick="delete_varient_form(this)"></i>

                                        </div>

                                    </div>



                                </div>

                                <button type="button" class="btn btn-primary mt-2 mb-2" id="addNewVariant">Add

                                    New</button>

                                <div class="table-responsive variant-table-wrapper">

                                    <table class="table table-bordered">

                                        <thead class="table-light">

                                            <tr>

                                                <th>Variant</th>

                                                <th>Item Code/Barcode<span class="text-danger">*</span></th>

                                                <th>Purchase Price<span class="text-danger">*</span></th>

                                                <th>Landing Cost<span class="text-danger">*</span></th>

                                                <th>MRP<span class="text-danger">*</span></th>

                                                <th>Selling Discount<span class="text-danger">*</span></th>

                                                <th>Selling Price<span class="text-danger">*</span></th>

                                                <th>Selling Margin</th>

                                                <th>Minimum Qty<span class="text-danger">*</span></th>

                                                <th>Opening Qty<span class="text-danger">*</span></th>

                                                <th>Membership Margin<span class="text-danger">*</span></th>

                                            </tr>

                                        </thead>

                                        <tbody class="variant-table-body">

                                            <tr>

                                                <td><input type="text" class="form-control"

                                                        name="variants[0][variant]" value="" readonly></td>

                                                <td><input type="text" class="form-control"

                                                        name="variants[0][item_code]" placeholder="Item code" /></td>

                                                <td><input type="number" class="form-control"

                                                        name="variants[0][purchase_price]" placeholder="0.00" /></td>

                                                <td><input type="number" class="form-control"

                                                        name="variants[0][landing_cost]" placeholder="0.00" /></td>

                                                <td><input type="number" class="form-control"

                                                        name="variants[0][mrp]" placeholder="0.00" /></td>

                                                <td>

                                                    <div class="input-group">

                                                        <span class="input-group-text">₹</span>

                                                        <input type="number" class="form-control"

                                                            name="variants[0][selling_discount]" placeholder="0.00" />

                                                    </div>

                                                </td>

                                                <td><input type="number" class="form-control"

                                                        name="variants[0][selling_price]" placeholder="0.00" /></td>

                                                <td><input type="number" class="form-control"

                                                        name="variants[0][selling_price]" placeholder="0.00" /></td>

                                                <td><input type="number" class="form-control"

                                                        name="variants[0][min_qty]" placeholder="0.00" /></td>

                                                <td><input type="number" class="form-control"

                                                        name="variants[0][opening_qty]" placeholder="0.00" /></td>

                                                <td>

                                                    <div class="input-group">

                                                        <span class="input-group-text">₹</span>

                                                        <input type="number" class="form-control"

                                                            name="variants[0][membership_margin]" placeholder="0" />

                                                    </div>

                                                </td>

                                            </tr>

                                        </tbody>



                                    </table>

                                </div>

                            </div>





                            <div class="custom-wrapper-create-product variant mt-3">

                                <!-- Add Variant Section -->

                                <div class="text-center mt-4" id="add_varient_button_container">

                                    <button type="button" class="btn btn-primary px-4 bg-primary-custom"

                                        onclick="add_varient()">

                                        Add Variant

                                    </button>

                                    <p class="pt-2">

                                        Add Variants If This Product Comes In Multiple Versions, Like

                                        Different Sizes or Colors.

                                    </p>

                                </div>

                            </div>



                        </div>



                        </form>



                        <div class="container-fluid bg-dark py-2 px-3 border mt-2 " style="margin:-1px">

                            <div class="d-flex flex-wrap justify-content-between align-items-center">



                                <!-- Cancel & Clear -->

                                <div class="d-flex gap-2 mb-2 mb-lg-0">

                                    <button type="button" id="cancelButton"

                                        class="btn btn-danger btn-sm btn-responsive">Cancel</button>

                                    <button type="button" id="clearButton"

                                        class="btn btn-warning text-white btn-sm btn-responsive">Clear</button>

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

                                    <button type="button" class="btn btn-primary btn-sm btn-responsive"

                                        onclick="submit_form()">Save</button>



                                    <!-- Save & Create New button - Will be handled by new JavaScript -->

                                    <button type="button" id="saveAndNewButton"

                                        class="btn btn-primary btn-sm btn-responsive">Save & Create

                                        New</button>

                                    <!--     <button type="button" class="btn btn-primary btn-sm btn-responsive">Save & Create

                                        New Invoice</button>-->

                                    <!-- This button's functionality is not covered here, it remains as-is. -->

                                </div>



                            </div>

                        </div>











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



        <!-- Universal Message/Confirmation Modal - START -->

        <div id="messageModal" class="modal">

            <div class="modal-content">

                <p id="modalMessage"></p>

                <div class="modal-footer">

                    <button type="button" class="btn btn-primary" id="modalConfirmBtn">OK</button>

                    <button type="button" class="btn btn-secondary" id="modalCancelBtn">Cancel</button>

                </div>

            </div>

        </div>

        <div class="modal fade" id="autoGenerateModal" tabindex="-1" aria-labelledby="autoGenerateModalLabel"

            aria-hidden="true">

            <div class="modal-dialog modal-dialog-centered">

                <div class="modal-content">

                    <div class="modal-header">

                        <h5 class="modal-title" id="autoGenerateModalLabel">Auto Generate ItemCode/Barcode Details

                        </h5>

                        <button type="button" class="btn-close" data-bs-dismiss="modal"

                            aria-label="Close"></button>

                    </div>

                    <div class="modal-body">

                        <div class="mb-3">

                            <label for="barcodePrefix" class="form-label">Barcode Prefix</label>

                            <input type="text" class="form-control" id="barcodePrefix">

                        </div>

                        <div class="mb-3">

                            <label for="barcodeSeries" class="form-label">Barcode Series</label>

                            <input type="number" class="form-control" id="barcodeSeries">

                        </div>

                        <div class="mb-3">

                            <label for="barcodeLength" class="form-label">Barcode Length</label>

                            <select class="form-select" id="barcodeLength">

                                <option value="">Select Length</option>

                                <option value="1">1</option>

                                <option value="2">2</option>

                                <option value="3">3</option>

                                <option value="4">4</option>

                            </select>

                        </div>



                    </div>

                    <div class="modal-footer">

                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>

                        <button type="button" class="btn btn-primary">Save</button>

                    </div>

                </div>

            </div>

        </div>

        <!-- Universal Message/Confirmation Modal - END -->

</body>

<script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>



<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.6/dist/js/bootstrap.bundle.min.js"></script>

<script src="{{ asset('js/caragory-brans.js') }}"></script>

<script src="{{ asset('js/contactpage.js') }}"></script>

<script>
    $(document).ready(function() {



        // Function to generate variant form HTML

        function getVariantFormHtml() {

            return `

                <div class="row mb-3 border py-2 pe-2 me-1 variant-block">

                    <div class="col-md-11">

                        <div class="row">

                            <div class="col-md-3">

                                <label class="form-label">Option Name<span class="text-danger">*</span></label>

                                <input type="text" class="form-control option-name" name="variant_options[][name]" placeholder="Eg. Size, Color">

                            </div>

                            <!--<div class="col-md-9">

                                <label class="form-label">Option Values<span class="text-danger">*</span></label>

                                <input type="text" class="form-control option-values" name="variant_options[][values]" placeholder="Enter Option Value (comma-separated)">

                            </div>-->

                            <div class="col-md-9">

                                <label class="form-label">Option Values<span

                                        class="text-danger">*</span></label>

                                <input type="text" class="option-values"

                                    id="option_values_input" name="variant_options[][values]"

                                    placeholder="Enter Option Value (comma-separated)">
                                <input type="text" class="form-control option_value_input">

                            </div>

                        </div>

                    </div>

                    <div class="col-md-1 d-flex justify-content-center align-items-center">

                        <i class="fa-regular fa-circle-xmark text-danger fs-5 delete-variant" style="cursor:pointer;"></i>

                    </div>

                </div>

            `;

        }


        let current_varient_index = 1;

        document.getElementById("addNewVariant").addEventListener("click", function() {
            current_varient_index++;

            let newDiv = document.createElement('div');
            newDiv.className = "row mb-3 border py-2 pe-2 me-1 variant-block";
            newDiv.dataset.index = current_varient_index;

            let variant_innerhtml = `

                <div class="col-md-11">

                    <div class="row">

                        <div class="col-md-3">

                            <label class="form-label">Option Name<span class="text-danger">*</span></label>

                            <input type="text" class="form-control option-name" name="variant_options[][name]" placeholder="Eg. Size, Color">

                        </div>

                        <!--<div class="col-md-9">

                            <label class="form-label">Option Values<span class="text-danger">*</span></label>

                            <input type="text" class="form-control option-values" name="variant_options[][values]" placeholder="Enter Option Value (comma-separated)">

                        </div>-->

                        <div class="col-md-9">

                            <label class="form-label">Option Values<span

                                    class="text-danger">*</span></label>

                            <input type="text" class="option-values option_fill_input_${current_varient_index}"

                                id="option_values_input" name="variant_options[][values]"

                                placeholder="Enter Option Value (comma-separated)"
                                
                                style="width:0px; height:0px; border:none;">
                            <input type="text" class="form-control" id="option_value_input_${current_varient_index}">

                        </div>

                    </div>

                </div>

                <div class="col-md-1 d-flex justify-content-center align-items-center">

                    <i class="fa-regular fa-circle-xmark text-danger fs-5 delete-variant" style="cursor:pointer;"></i>

                </div>`;

            newDiv.innerHTML = variant_innerhtml;



            document.querySelector('.varient_form_container').appendChild(newDiv);

            console.log(`#option_value_input_${current_varient_index}`);



            let input = document.querySelector(`#option_value_input_${current_varient_index}`);
            let tagify = new Tagify(input, {
                delimiters: ",",
                whitelist: [],
                dropdown: {
                    enabled: 0
                }
            });


            // A reusable function to update tags
            function updateTags() {
                // Get all current tags
                const allTags = tagify.value.map(tag => tag.value);

                // Join them with commas
                const tagsString = allTags.join(',');

                // Update hidden input (based on current variant index)
                document.querySelector(`.option_fill_input_${current_varient_index}`).value = tagsString;

                // Regenerate table
                generateVariantsTable();
            }

            // Listen for both adding and removing tags
            tagify.on('add', updateTags);
            tagify.on('remove', updateTags);
            tagify.on('change', updateTags);

            newDiv.querySelector('.delete-variant').addEventListener('click', function(e) {

                if (e.target.closest('.variant-block')) {

                    const row = e.target.closest('.variant-block');

                    if (row) row.remove();

                    generateVariantsTable();

                }

            });




        })





        // document.querySelector(`#option_value_input_${current_varient_index}`).addEventListener("input", function() {
        //     console.log(this.value);
        //     document.querySelector(`.option_fill_input_${current_varient_index}`).value = this.value;
        //     generateVariantsTable();
        // })






    });
</script>

<script>
    $(document).ready(function() {

        const ingredients = [];



        $('#ingredientInput').on('keydown', function(e) {

            if (e.key === 'Enter') {

                e.preventDefault();

                const value = $(this).val().trim();



                if (value === '') return;



                // Add to array

                ingredients.push(value);



                // Render tag

                const tag = $(`

                    <span class="badge bg-primary me-1 mb-1">

                        ${value} <span class="ms-1" style="cursor:pointer;">&times;</span>

                    </span>

                `);



                // Handle remove

                tag.find('span').on('click', function() {

                    const index = ingredients.indexOf(value);

                    if (index > -1) ingredients.splice(index, 1);

                    tag.remove();

                    $('#ingredientsHidden').val(ingredients.join(','));

                });



                $('.ingredient-wrapper').prepend(tag);



                // Update hidden input

                $('#ingredientsHidden').val(ingredients.join(','));



                // Clear input

                $(this).val('');

            }

        });

    });
</script>

<script>
    $(document).ready(function() {

        $('#autoGenerate').change(function() {

            if ($(this).is(':checked')) {

                // Show the modal

                var autoGenerateModal = new bootstrap.Modal(document.getElementById(

                    'autoGenerateModal'));

                autoGenerateModal.show();

            } else {

                // Optionally hide the modal if unchecked, or do other actions

                var autoGenerateModal = bootstrap.Modal.getInstance(document.getElementById(

                    'autoGenerateModal'));

                if (autoGenerateModal) {

                    autoGenerateModal.hide();

                }

            }

        });



        // Optional: If you want to uncheck the checkbox when the modal is closed manually

        $('#autoGenerateModal').on('hidden.bs.modal', function() {

            $('#autoGenerate').prop('checked', false);

        });

    });
</script>

<script>
    document.addEventListener('DOMContentLoaded', function() {

        const productNameInput = document.getElementById('productNameInput');

        const printNameInput = document.getElementById('printNameInput');



        if (productNameInput && printNameInput) {

            productNameInput.addEventListener('input', function() {

                printNameInput.value = this.value;

            });

        }

    });
</script>

<script>
    // document.getElementById("addMore").addEventListener("click", function(e) {

    //     e.preventDefault();



    //     const container = document.getElementById("nutritionContainer");



    //     const row = document.createElement("div");

    //     row.className = "row align-items-center mb-2 nutrition-row";



    //     // Count current rows to set correct number

    //     const currentCount = container.querySelectorAll(".nutrition-row").length + 1;



    //     row.innerHTML = `

    //   <div class="col-auto fw-bold number-col">${currentCount}</div>  

    //   <div class="col">

    //     <input type="text" class="form-control" placeholder="Nutrition Name">

    //   </div>

    //   <div class="col">

    //     <input type="text" class="form-control" placeholder="Nutrition Value">

    //   </div>

    //   <div class="col-auto">

    //     <button class="btn btn-sm btn-link text-danger remove-row" type="button">

    //       <i class="bi bi-x-circle"></i>

    //     </button>

    //   </div>

    // `;



    //     container.appendChild(row);

    // });



    document.getElementById("addMore").addEventListener("click", function(e) {

        e.preventDefault();



        const container = document.getElementById("nutritionContainer");



        const currentCount = container.querySelectorAll(".nutrition-row").length;



        const row = document.createElement("div");

        row.className = "row align-items-center mb-2 nutrition-row";



        row.innerHTML = `

        <div class="col-auto fw-bold number-col">${currentCount + 1}</div>  

        <div class="col">

            <input type="text" class="form-control" placeholder="Nutrition Name" name="nutritions[${currentCount}][name]">

        </div>

        <div class="col">

            <input type="text" class="form-control" placeholder="Nutrition Value" name="nutritions[${currentCount}][value]">

        </div>

        <div class="col-auto">

            <button class="btn btn-sm btn-link text-danger remove-row" type="button">

                <i class="bi bi-x-circle"></i>

            </button>

        </div>

    `;



        container.appendChild(row);

    });





    document.getElementById("nutritionContainer").addEventListener("click", function(e) {

        if (e.target.closest(".remove-row")) {

            const row = e.target.closest(".nutrition-row");

            row.remove();



            // Renumber remaining rows

            const rows = document.querySelectorAll(".nutrition-row");

            rows.forEach((row, index) => {

                row.querySelector(".number-col").textContent = index + 1;

            });

        }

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



        // Function to handle AJAX addition

        function addNewType(term, type) {

            const formData = {

                type: type,

                value: term,

                _token: $('meta[name="csrf-token"]').attr('content')

            };



            if (type === 'sub_category') {

                const catId = $('#category').val();

                if (!catId) {

                    alert("Please select a category first.");

                    return;

                }

                formData.category_id = catId;

            }



            if (type === 'sub_brand') {

                const brandId = $('#brand').val();

                if (!brandId) {

                    alert("Please select a brand first.");

                    return;

                }

                formData.brand_id = brandId;

            }



            if (type === 'sales_tax' || type === 'purchase_tax') {

                formData.rate = 0;

            }



            $.ajax({

                url: "{{ route('add_type') }}",

                method: 'POST',

                data: formData,

                success: function(res) {

                    if (res.success) {

                        const select = $('#' + type);

                        const newOption = new Option(res.name, res.id, true, true);

                        select.append(newOption).trigger('change');

                    } else {

                        alert(res.message || "Failed to add.");

                    }

                },

                error: function(xhr) {

                    console.error("Add type error:", xhr.responseText);

                    alert("Error occurred while adding.");

                }

            });

        }



        // Initialize Select2 with +Add and Enter support

        dropdownIds.forEach(function(selector) {

            $(selector).select2({

                placeholder: 'Select or Add',

                allowClear: true,

                width: '100%',

                escapeMarkup: function(markup) {

                    return markup;

                },

                // language: {

                //     noResults: function(params) {

                //         const term = (params && params.term) ? params.term.trim() : '';

                //         const type = selector.replace('#', '');



                //         return `

                //             <div class="text-center py-2">

                //                 <span class="select2-add-new btn btn-sm btn-outline-primary"

                //                       data-type="${type}" data-term="${term}">

                //                     + Add

                //                 </span>

                //             </div>

                //         `;

                //     }

                // }

                language: {

                    noResults: function(params) {

                        const term = (params && params.term) ? params.term.trim() : '';

                        const type = selector.replace('#', '');



                        // Skip "+ Add" for sub_category and sub_brand

                        if (type === 'sub_category' || type === 'sub_brand') {

                            return "No results found";

                        }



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

            // data-type="${type}" data-term="${term}">

            // Handle Enter Key for adding new item

            // $(selector).on('select2:open', function() {

            //     setTimeout(() => {

            //         let searchBox = $(

            //             '.select2-container--open .select2-search__field');

            //         searchBox.off('keydown.addOnEnter').on('keydown.addOnEnter',

            //             function(e) {

            //                 if (e.key === 'Enter') {

            //                     e.preventDefault();



            //                     const term = searchBox.val().trim();

            //                     const type = selector.replace('#', '');



            //                     if (!term) {

            //                         alert("Please enter a value to add.");

            //                         return;

            //                     }



            //                     // addNewType(term, type);

            //                 }

            //             });

            //     }, 100);

            // });



            $(selector).on('select2:open', function() {

                const type = selector.replace('#', '');



                // Skip Enter add functionality for sub_category and sub_brand

                if (type === 'sub_category' || type === 'sub_brand') {

                    return;

                }



                setTimeout(() => {

                    let searchBox = $('.select2-container--open .select2-search__field');

                    searchBox.off('keydown.addOnEnter').on('keydown.addOnEnter', function(e) {

                        if (e.key === 'Enter') {

                            e.preventDefault();

                            const term = searchBox.val().trim();

                            if (!term) {

                                alert("Please enter a value to add.");

                                return;

                            }

                            addNewType(term, type);

                        }

                    });

                }, 100);

            });





        });



        // Handle "+ Add" click directly

        // $(document).on('click', '.select2-add-new', function() {

        //     const type = $(this).data('type');

        //     let term = $(this).data('term');



        //     if (!term || term.trim() === "") {

        //         term = $('.select2-container--open .select2-search__field').val();

        //     }



        //     if (!term || term.trim() === "") {

        //         alert("Please enter a value to add.");

        //         return;

        //     }



        //     addNewType(term, type);

        // });

        $(document).on('click', '.select2-add-new', function() {

            const type = $(this).data('type');



            if (type === 'sub_category' || type === 'sub_brand') {

                return; // Do nothing

            }



            let term = $(this).data('term');

            if (!term || term.trim() === "") {

                term = $('.select2-container--open .select2-search__field').val();

            }



            if (!term || term.trim() === "") {

                alert("Please enter a value to add.");

                return;

            }



            addNewType(term, type);

        });





        // Handle subcategory change (dynamic dropdown with Enter support again)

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



                    subCatSelect.select2('destroy').select2({

                        placeholder: 'Select or Add',

                        allowClear: true,

                        width: '100%',

                        escapeMarkup: function(markup) {

                            return markup;

                        },

                        language: {

                            noResults: function(params) {

                                const term = (params && params.term) ? params

                                    .term.trim() : '';

                                return `

                                  

                                `;

                            }

                        }

                    }).on('select2:open', function() {

                        setTimeout(() => {

                            let searchBox = $(

                                '.select2-container--open .select2-search__field'

                            );

                            searchBox.off('keydown.addOnEnter').on(

                                'keydown.addOnEnter',

                                function(e) {

                                    if (e.key === 'Enter') {

                                        e.preventDefault();



                                        const term = searchBox.val()

                                            .trim();

                                        if (!term) {

                                            alert(

                                                "Please enter a value to add."

                                            );

                                            return;

                                        }



                                        addNewType(term,

                                            'sub_category');

                                    }

                                });

                        }, 100);

                    });



                },

                error: function(xhr) {

                    console.error("Error fetching subcategories:", xhr.responseText);

                }

            });

        });



    });

    // <div class="text-center py-2">

    //                                     <span class="select2-add-new btn btn-sm btn-outline-primary"

    //                                           data-type="sub_category" data-term="${term}">

    //                                         + Add

    //                                     </span>

    //                                 </div>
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

    <i class="btn btn-sm btn-link text-danger d-none remove-row" onclick="delete_varient_form(this)"></i>

</div>



`;



        container.appendChild(newRow);

    }



    /* function delete_varient_form(element) {

        // 1. Remove the closest .row

        const row = element.closest('.row');

        if (row) {

            row.remove();

        }



        // 2. Remove the closest table wrapper

        const tableWrapper = document.querySelector('.variant-table-wrapper');

       

    if (tableWrapper) {

        tableWrapper.innerHTML = ''; // or hide if needed

    }



        // 3. Remove the closest #varient_div (search upward from button)

        const varientDiv = document.getElementById('varient_div');

       if (varientDiv) {

        varientDiv.style.display = 'none';

    }



        // 4. Remove the nearest custom wrapper related to this variant

        const variantWrapper = element.closest('.custom-wrapper-create-product.variant');

        if (variantWrapper) {

            variantWrapper.remove();

        }

        const addVariantButtonContainer = document.getElementById('add_varient_button_container');

        if (addVariantButtonContainer) {

            addVariantButtonContainer.style.display = 'block';

            

            

         

        }

    }*/

    function delete_varient_form(element) {

        const row = element.closest('.row');

        if (row) row.remove();



        // Clear variant table rows instead of removing the table

        const tableBody = document.querySelector('.variant-table-body');

        if (tableBody) {

            tableBody.innerHTML = '';

        }



        // Optionally hide the variant table wrapper

        const tableWrapper = document.querySelector('.variant-table-wrapper');

        if (tableWrapper) {

            tableWrapper.style.display = 'none';

        }



        // Hide the main variant div instead of removing it

        const varientDiv = document.getElementById('varient_div');

        if (varientDiv) {

            varientDiv.style.display = 'none';

        }



        // Show the add variant button again

        const addVariantButtonContainer = document.getElementById('add_varient_button_container');

        if (addVariantButtonContainer) {

            addVariantButtonContainer.style.display = 'block';

        }

    }







    /*function add_varient() {

        document.getElementById("add_varient_button_container").style.display = "none";



        let varientDiv = document.getElementById("varient_div");

        

        // If the varient_div was removed, recreate it

        if (!varientDiv) {

            varientDiv = document.createElement('div');

            varientDiv.id = 'varient_div';

            varientDiv.innerHTML = `

                <div class="variant-table-wrapper">

                    <table class="table table-bordered">

                        <thead>

                            <tr>

                                <th>Variant</th>

                                <th>Item Code</th>

                                <th>Purchase Price</th>

                                <th>Landing Cost</th>

                                <th>MRP</th>

                                <th>Selling Discount</th>

                                <th>Selling Price</th>

                                <th>Selling Margin</th>

                                <th>Min Qty</th>

                                <th>Opening Qty</th>

                                <th>Membership Margin</th>

                            </tr>

                        </thead>

                        <tbody class="variant-table-body"></tbody>

                    </table>

                </div>

            `;

            document.querySelector('.custom-wrapper-create-product').appendChild(varientDiv);

        } else {

            varientDiv.style.display = "block";

        }



        make_json();

    }*/

    function add_varient() {

        document.getElementById("add_varient_button_container").style.display = "none";



        const varientDiv = document.getElementById("varient_div");

        if (varientDiv) {

            varientDiv.style.display = "block";

        }



        const tableWrapper = document.querySelector('.variant-table-wrapper');

        if (tableWrapper) {

            tableWrapper.style.display = 'block';

        }



        make_json(); // this listens for input changes

        generateVariantsTable(); // this rebuilds the table

    }
</script>
<!-- 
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



        variantsTableBody.innerHTML = '';



        const combinations = getCombinations(optionGroups);

        const baseItemCode = document.querySelector('input[name="item_code"]').value.trim();



        combinations.forEach((combo, index) => {

            const variantLabel = combo.map(c => c.value).join(' / ');



            // Handle auto-increment item codes like abc12, xyz007, etc.

            const match = baseItemCode.match(/^([a-zA-Z]*)(\d+)$/);

            let fullItemCode = baseItemCode;



            if (match) {

                const prefix = match[1];

                const baseNumber = parseInt(match[2]);

                const totalDigits = match[2].length;

                const newNumber = (baseNumber + index).toString().padStart(totalDigits, '0');

                fullItemCode = prefix + newNumber;

            }



            const row = `

  <tr>

    <td><input type="text" class="form-control" name="variants[${index}][variant]" value="${variantLabel}" readonly></td>

    <td><input type="text" class="form-control" name="variants[${index}][item_code]" value="${fullItemCode}" placeholder="Item code"></td>

    <td><input type="number" class="form-control" name="variants[${index}][purchase_price]" placeholder="0"></td>

    <td><input type="number" class="form-control" name="variants[${index}][landing_cost]" placeholder="0"></td>

    <td><input type="number" class="form-control" name="variants[${index}][mrp]" placeholder="0.00"></td>

    <td>

      <div class="input-group">

        <span class="input-group-text">₹</span>

        <input type="number" class="form-control" name="variants[${index}][selling_discount]" placeholder="0.00">

      </div>

    </td>

    <td><input type="number" class="form-control" name="variants[${index}][selling_price]" placeholder="0.00"></td>

    <td><input type="number" class="form-control" name="variants[${index}][selling_price]" placeholder="0.00"></td>

    <td><input type="number" class="form-control" name="variants[${index}][min_qty]" placeholder="0"></td>

    <td><input type="number" class="form-control" name="variants[${index}][opening_qty]" placeholder="0"></td>

    <td>

      <div class="input-group">

        <span class="input-group-text">₹</span>

        <input type="number" class="form-control" name="variants[${index}][membership_margin]" placeholder="0">

      </div>

    </td>

  </tr>

`;



            variantsTableBody.insertAdjacentHTML('beforeend', row);

        });

    }









    // Auto-generate table on input

    document.addEventListener('input', function(e) {

        if (e.target.classList.contains('option-name') || e.target.classList.contains('option-values')) {

            generateVariantsTable();

        }

    });

    document.querySelector("form").addEventListener("submit", function(e) {

        e.preventDefault(); // prevent default form submission

        generateVariantsTable(); // force regenerate variant rows



        // Wait a tick for DOM to update

        setTimeout(() => {

            this.submit(); // now submit with variant fields

        }, 50);

    });
</script>
 -->

<script>
    let usePurchaseTax = false;

    /**
     * Cross-product helper (unchanged)
     */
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


    function calculateRow(newRow) { // marked

        let variant_purchase_price = newRow.querySelector(".varient_purchase_price");
        let variant_landing_cost = newRow.querySelector(".varient_landing_cost");
        let variant_mrp = newRow.querySelector(".varient_mrp");
        let variant_selling_discount = newRow.querySelector(".varient_selling_discount");
        let variant_selling_price = newRow.querySelector(".varient_selling_price");
        let variant_selling_margin = newRow.querySelector(".varient_membership_margin");

        // Global state (scoped per row now)
        let variant_purchase_price_value = 0;
        let variant_landing_cost_value = 0;
        let variant_mrp_value = 0;
        let variant_selling_discount_value = 0;
        let variant_selling_price_value = 0;
        let variant_selling_margin_value = 0;

        // ✅ Purchase price keydown trigger
        variant_purchase_price.addEventListener("keydown", (event) => {
            if (event.key === "Enter") {
                event.preventDefault();
                full_evaluate_calculations();
            }
        });

        // Sales tax change → store value + set flag
        sales_tax.addEventListener("change", function() {
            sales_tax_value = parseFloat(this.value) || 0;
            usePurchaseTax = false;
            full_evaluate_calculations();
        });

        purchase_tax.addEventListener("change", () => {
            let selectedOption = purchase_tax.options[purchase_tax.selectedIndex];
            purchase_tax_value = parseFloat(selectedOption.dataset.rate) || 0;
            usePurchaseTax = true;
            full_evaluate_calculations();
        });



        function full_evaluate_calculations() {
            if (usePurchaseTax && purchase_tax_value == null) {
                alert("Please select purchase tax");
                return;
            } else if (!usePurchaseTax && sales_tax_value == null) {
                alert("Please select sales tax");
                return;
            }

            // 1. Purchase price
            variant_purchase_price_value = parseFloat(variant_purchase_price.value) || 0;

            // 2. Landing cost = purchase price + tax (based on flag)
            if (usePurchaseTax) {
                variant_landing_cost_value = variant_purchase_price_value;
                variant_purchase_price_value =
                    variant_landing_cost_value - (variant_landing_cost_value * purchase_tax_value / 100);
            } else {
                variant_landing_cost_value =
                    variant_purchase_price_value + (variant_purchase_price_value * sales_tax_value / 100);
            }

            // 3. MRP (default to landing cost unless user overrides)
            variant_mrp_value = variant_landing_cost_value;

            // 4. Discount
            variant_selling_discount_value = parseFloat(variant_selling_discount.value) || 0;

            // 5. Selling price = MRP - discount
            variant_selling_price_value = variant_mrp_value - variant_selling_discount_value;

            // 6. Margin = Selling price - Landing cost
            variant_selling_margin_value = variant_selling_price_value - variant_landing_cost_value;

            console.log(`
FLAG usePurchaseTax: ${usePurchaseTax}
variant_purchase_price_value: ${variant_purchase_price_value}
variant_landing_cost_value: ${variant_landing_cost_value}
variant_mrp_value: ${variant_mrp_value}
variant_selling_discount_value: ${variant_selling_discount_value}
variant_selling_price_value: ${variant_selling_price_value}
variant_selling_margin_value: ${variant_selling_margin_value}
    `);

            update_changes();

            variant_mrp.addEventListener("input", step2);
            variant_selling_discount.addEventListener("input", step2);
        }

        function evaluate_calculations() {
            if (variant_mrp_value != variant_landing_cost_value || variant_selling_discount_value != 0) {
                return;
            }

            if (usePurchaseTax && purchase_tax_value == null) {
                alert("Please select purchase tax");
                return;
            } else if (!usePurchaseTax && sales_tax_value == null) {
                alert("Please select sales tax");
                return;
            }

            // 1. Purchase price
            variant_purchase_price_value = parseFloat(variant_purchase_price.value) || 0;

            // 2. Landing cost = purchase price + tax (based on flag)
            if (usePurchaseTax) {
                variant_landing_cost_value = variant_purchase_price_value;
                variant_purchase_price_value =
                    variant_landing_cost_value - (variant_landing_cost_value * purchase_tax_value / 100);
            } else {
                variant_landing_cost_value =
                    variant_purchase_price_value + (variant_purchase_price_value * sales_tax_value / 100);
            }

            step2();
        }

        function step2() {
            // 3. MRP (default to landing cost unless user overrides)
            variant_mrp_value = parseFloat(variant_mrp.value) || variant_landing_cost_value;
            console.log("step 2");

            step3();
        }

        function step3() {
            // 4. Discount
            variant_selling_discount_value = parseFloat(variant_selling_discount.value) || 0;

            // 5. Selling price = MRP - discount
            variant_selling_price_value = variant_mrp_value - variant_selling_discount_value;

            // 6. Margin = Selling price - Landing cost
            variant_selling_margin_value = variant_selling_price_value - variant_landing_cost_value;
            // if (variant_landing_cost_value > variant_selling_price_value) {
            //     alert("Landing cost smaller then selling price")
            // }

            // console.log(`
            //     FLAG usePurchaseTax: ${usePurchaseTax}
            //     variant_purchase_price_value: ${variant_purchase_price_value}
            //     variant_landing_cost_value: ${variant_landing_cost_value}
            //     variant_mrp_value: ${variant_mrp_value}
            //     variant_selling_discount_value: ${variant_selling_discount_value}
            //     variant_selling_price_value: ${variant_selling_price_value}
            //     variant_selling_margin_value: ${variant_selling_margin_value}
            // `);

            update_changes();
        }

        variant_mrp.addEventListener("change", step2);
        variant_selling_discount.addEventListener("change", step2);

        function update_changes() {
            variant_purchase_price.value = variant_purchase_price_value.toFixed(2);
            variant_landing_cost.value = variant_landing_cost_value.toFixed(2);
            variant_mrp.value = variant_mrp_value;
            variant_selling_price.value = variant_selling_price_value;
            variant_selling_margin.value = variant_selling_margin_value;
        }
    }



    /**
     * Recalculate all variant rows on the page
     */
    // function recalcAllVariantRows() {
    //     document.querySelectorAll('.variant-table-body tr').forEach(row => {
    //         calculateRow(row);
    //     });
    // }

    /**
     * Generate variants table.
     * - preserves previously entered values (keyed by variant label like "Red / M")
     * - gives each input a stable ID using the row index
     * - wires per-row calculation listeners
     */
    function generateVariantsTable() {
        const optionNames = document.querySelectorAll('.option-name');
        const optionValues = document.querySelectorAll('.option-values');
        const variantsTableBody = document.querySelector('.variant-table-body');

        if (!variantsTableBody) return;

        // build option groups
        let optionGroups = [];
        optionValues.forEach((input, i) => {
            const values = input.value.split(',').map(v => v.trim()).filter(Boolean);
            const name = (optionNames[i] && optionNames[i].value.trim()) || `Option${i + 1}`;
            if (values.length > 0) {
                optionGroups.push(values.map(value => ({
                    name,
                    value
                })));
            }
        });

        if (optionGroups.length === 0) {
            // nothing to do — clear table
            variantsTableBody.innerHTML = '';
            return;
        }

        // preserve existing values keyed by the variant label (not by index)
        const existingValues = {};
        variantsTableBody.querySelectorAll('tr').forEach(row => {
            const variantInput = row.querySelector('input[name*="[variant]"]');
            if (!variantInput) return;
            const key = (variantInput.value || '').trim();
            if (!key) return;
            existingValues[key] = existingValues[key] || {};
            row.querySelectorAll('input').forEach(input => {
                const nameAttr = input.getAttribute('name') || '';
                const m = nameAttr.match(/variants\[\d+\]\[([^\]]+)\]/);
                const field = m ? m[1] : null;
                if (field) {
                    existingValues[key][field] = input.value;
                }
            });
        });

        // clear and rebuild
        variantsTableBody.innerHTML = '';

        const combinations = getCombinations(optionGroups);
        const baseItemCode = (document.querySelector('input[name="item_code"]') || {}).value || '';

        combinations.forEach((combo, index) => {
            const variantLabel = combo.map(c => c.value).join(' / ');
            const saved = existingValues[variantLabel] || {};

            // auto-increment item code if base matches prefix+number
            let fullItemCode = baseItemCode;
            const match = baseItemCode.match(/^([a-zA-Z]*)(\d+)$/);
            if (match) {
                const prefix = match[1];
                const baseNumber = parseInt(match[2], 10);
                const totalDigits = match[2].length;
                const newNumber = (baseNumber + index).toString().padStart(totalDigits, '0');
                fullItemCode = prefix + newNumber;
            }
            //marked
            // construct row HTML (no duplicate names) - stable field names
            const rowHtml = `
            <tr id="variant-row-${index}">
                <td>
                    <input type="text" class="form-control" 
                           name="variants[${index}][variant]" 
                           value="${variantLabel}" readonly>
                </td>

                <td>
                    <input type="text" id="item_code_${index}" class="form-control varientitemcode"
                           name="variants[${index}][item_code]"
                           value="${escapeHtml(saved['item_code'] || fullItemCode)}"
                           placeholder="Item code">
                </td>

                <td>
                    <input type="number" id="purchase_price_${index}" class="form-control varient_purchase_price"
                           name="variants[${index}][purchase_price]"
                           value="${escapeHtml(saved['purchase_price'] || '')}"
                           placeholder="0">
                </td>

                <td>
                    <input type="number" id="landing_cost_${index}" class="form-control varient_landing_cost"
                           name="variants[${index}][landing_cost]"
                           value="${escapeHtml(saved['landing_cost'] || '')}"
                           placeholder="0">
                </td>

                <td>
                    <input type="number" id="mrp_${index}" class="form-control varient_mrp"
                           name="variants[${index}][mrp]"
                           value="${escapeHtml(saved['mrp'] || '')}"
                           placeholder="0.00">
                </td>

                <td>
                    <div class="input-group">
                        <span class="input-group-text">₹</span>
                        <input type="number" id="selling_discount_${index}" class="form-control varient_selling_discount"
                               name="variants[${index}][selling_discount]"
                               value="${escapeHtml(saved['selling_discount'] || '')}"
                               placeholder="0.00">
                    </div>
                </td>

                <td>
                    <input type="number" id="selling_price_${index}" class="form-control varient_selling_price"
                           name="variants[${index}][selling_price]"
                           value="${escapeHtml(saved['selling_price'] || '')}"
                           placeholder="0.00">
                </td>

                <td>
                    <div class="input-group">
                        <span class="input-group-text">₹</span>
                        <input type="number" id="membership_margin_${index}" class="form-control varient_membership_margin"
                               name="variants[${index}][membership_margin]"
                               value="${escapeHtml(saved['membership_margin'] || '')}"
                               placeholder="0.00">
                    </div>
                </td>

                <td>
                    <input type="number" id="min_qty_${index}" class="form-control varient_min_qty"
                           name="variants[${index}][]"
                           value="${escapeHtml(saved['min_qty'] || '')}"
                           placeholder="0">
                </td>

                <td>
                    <input type="number" id="opening_qty_${index}" class="form-control varient_opening_qty"
                           name="variants[${index}][opening_qty]"
                           value="${escapeHtml(saved['opening_qty'] || '')}"
                           placeholder="0">
                </td>

                <td>
                    <input type="number" id="membership_margin_${index}" class="form-control varient_membership_margin"
                           name="variants[${index}][membership_margin]"
                           value="${escapeHtml(saved['membership_margin'] || '')}"
                           placeholder="0">
                </td>

                
            </tr>
        `;



            variantsTableBody.insertAdjacentHTML('beforeend', rowHtml);

            // attach listeners to this new row so row-level calculations run when user types
            const newRow = document.getElementById(`variant-row-${index}`);
            calculateRow(newRow);

        });
    }

    /**
     * Small helper to avoid XSS when injecting earlier-saved strings back into HTML
     * (we only used it for values restored from existing inputs — defensive)
     */
    function escapeHtml(str) {
        if (str === null || str === undefined) return '';
        return String(str)
            .replace(/&/g, '&amp;')
            .replace(/"/g, '&quot;')
            .replace(/'/g, '&#39;')
            .replace(/</g, '&lt;')
            .replace(/>/g, '&gt;');
    }

    /* -------------------- event wiring -------------------- */

    // when options change, regenerate variants (preserves row data)
    document.addEventListener('input', function(e) {
        if (e.target.classList.contains('option-name') || e.target.classList.contains('option-values')) {
            // regenerate table — existing inputs are preserved
            generateVariantsTable();
        }
    });

    // When the form is submitted, ensure rows exist and then submit
    const form = document.querySelector('form');
    if (form) {
        form.addEventListener('submit', function(ev) {
            ev.preventDefault();
            generateVariantsTable();
            // short delay so DOM updates; then actual submit
            setTimeout(() => this.submit(), 50);
        });
    }

    // when tax dropdowns change, recalc all rows
    const salesEl = document.getElementById('sales_tax');
    const purchaseEl = document.getElementById('purchase_tax');

    // also expose recalc function for debugging if needed
    window.generateVariantsTable = generateVariantsTable;

    /* --- Generate initially if options already present on page load --- */
    document.addEventListener('DOMContentLoaded', () => {
        // small safety: only run if option fields exist
        if (document.querySelectorAll('.option-values').length > 0) {
            generateVariantsTable();
        }
    });
</script>



<script>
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





    function submit_form() {

        event.preventDefault(); // Prevent form from refreshing (optional if triggered by a button)



        let product_form = document.getElementById("product_form");

        //  if (!product_form.checkValidity()) {

        //         product_form.reportValidity(); // Show browser validation messages

        //         return;

        //     }



        const jsonData = make_json2(); // Use the result if needed

        console.log(jsonData); // Just for checking

        // alert(jsonData);

        //  alert("Description: " + document.getElementById("descriptionInput").value);



        // If you still want to submit the form the normal way, do:

        product_form.submit(); // ← You missed the parentheses

    }
</script>

<script>
    // Global utility function to display a custom modal for alerts or confirmations

    function showModal(message, type = 'alert', onConfirm = null, onCancel = null) {

        const modal = document.getElementById('messageModal');

        const modalMessage = document.getElementById('modalMessage');

        const modalConfirmBtn = document.getElementById('modalConfirmBtn');

        const modalCancelBtn = document.getElementById('modalCancelBtn');



        modalMessage.textContent = message; // Set the message in the modal



        if (type === 'confirm') {

            modalConfirmBtn.style.display = 'inline-block'; // Show OK button

            modalCancelBtn.style.display = 'inline-block'; // Show Cancel button

        } else { // Default to 'alert' behavior

            modalConfirmBtn.style.display = 'inline-block'; // Show OK button

            modalCancelBtn.style.display = 'none'; // Hide Cancel button for alerts

        }



        // Clear previous event listeners to prevent multiple calls

        modalConfirmBtn.onclick = null;

        modalCancelBtn.onclick = null;



        // Assign new event listeners based on modal type

        modalConfirmBtn.onclick = function() {

            modal.style.display = 'none'; // Hide the modal

            if (onConfirm) onConfirm(); // Execute the confirm callback if provided

        };



        modalCancelBtn.onclick = function() {

            modal.style.display = 'none'; // Hide the modal

            if (onCancel) onCancel(); // Execute the cancel callback if provided

        };



        modal.style.display = 'flex'; // Display the modal using flexbox for centering

    }
</script>

<script>
    // --- New Button Functionality Implementations ---



    // Cancel Button: Redirects to a specified page after confirmation

    if (document.getElementById('cancelButton')) {

        document.getElementById('cancelButton').addEventListener('click', function() {

            showModal('Are you sure you want to cancel? Any unsaved changes will be lost.', 'confirm',

                function() {

                    // User confirmed, redirect to dashboard or previous page

                    window.location.href =

                        '/dashboard'; // IMPORTANT: Change this URL to your actual dashboard or product list page

                });

        });

    }



    // Clear Button: Resets all form fields after confirmation

    if (document.getElementById('clearButton')) {

        document.getElementById('clearButton').addEventListener('click', function() {

            showModal('Are you sure you want to clear the form? All entered data will be lost.', 'confirm',

                function() {

                    const productForm = document.getElementById('product_form');

                    if (productForm) {

                        productForm.reset(); // Reset the main form inputs

                    }



                    // Clear contenteditable div and its hidden input

                    const descriptionEditor = document.getElementById('descriptionEditor');

                    const descriptionInput = document.getElementById('descriptionInput');

                    if (descriptionEditor) {

                        descriptionEditor.innerHTML = '';

                    }

                    if (descriptionInput) {

                        descriptionInput.value = '';

                    }



                    // Reset dynamically added nutrition rows to their initial state

                    const nutritionContainer = $('#nutritionContainer');

                    if (nutritionContainer.length) {

                        nutritionContainer.html(
                            `
                            <
                            div class = "row align-items-center mb-2 nutrition-row" >

                            <
                            div class = "col-auto fw-bold" > 1 < /div>

                            <
                            div class = "col" >

                            <
                            input type = "text"
                            class = "form-control"
                            placeholder = "Nutrition Name"
                            name = "nutritions[0][name]" / >

                            <
                            /div>

                            <
                            div class = "col" >

                            <
                            input type = "text"
                            class = "form-control"
                            placeholder = "Nutrition Value"
                            name = "nutritions[0][value]" / >

                            <
                            /div>

                            <
                            div class = "col-auto" >

                            <
                            button class = "btn btn-sm btn-link text-danger d-none remove-row"
                            type = "button" >

                            <
                            i class = "bi bi-x-circle" > < /i>

                            <
                            /button>

                            <
                            /div>

                            <
                            /div>`

                        );

                        // Reset nutritionCount and updateRemoveButtons if they are globally accessible or in the same scope

                        if (typeof nutritionCount !==

                            'undefined') { // Assuming nutritionCount is defined elsewhere in your script

                            nutritionCount = 1;

                        }

                        if (typeof updateRemoveButtons ===

                            'function') { // Assuming updateRemoveButtons is defined elsewhere

                            updateRemoveButtons();

                        }

                    }



                    // Reset Select2 elements (if initialized by Select2, they need specific reset)

                    $('#category').val('').trigger('change');

                    $('#sub_category').empty().append(

                        '<option value="">Select Sub Category</option>'); // Re-add default option

                    $('#brand').val('').trigger('change');

                    $('#sub_brand').val('').trigger('change');

                    $('#uom').val('').trigger('change');

                    $('#purchase_tax').val('').trigger('change');

                    $('#sales_tax').val('').trigger('change');



                    // Uncheck checkboxes that might not be reset by form.reset()

                    $('#autoGenerate').prop('checked', false);

                    $('input[name="item_code"]').prop('readonly', false).val(

                        ''); // Also clear and enable item code input

                    $('#purchaseTax').prop('checked', false);

                    $('#manageBatch').prop('checked', true); // Assuming this checkbox defaults to checked

                    $('#cess').prop('checked', false);

                    $('#salesTaxIncl').prop('checked', true); // Assuming this checkbox defaults to checked

                });

        });

    }



    // Print Preview Button: Triggers the browser's print dialog

    if (document.getElementById('printPreviewButton')) {

        document.getElementById('printPreviewButton').addEventListener('click', function() {

            window.print();

        });

    }



    // Save and Create New Button: Sets action_type and submits the form

    if (document.getElementById('saveAndNewButton')) {

        document.getElementById('saveAndNewButton').addEventListener('click', function(event) {

            const actionTypeInput = document.getElementById('actionTypeInput');

            const productForm = document.getElementById('product_form');

            if (actionTypeInput) {

                actionTypeInput.value = 'save_and_new';

            }

            if (productForm) {

                // Manually trigger form submission since this button is now type="button"

                productForm.submit();

            }

        });

    }



    // The original 'Save' button is handled by onclick="submit_form()" as per your existing code.

    // No new JavaScript is added for the 'Save' button here.
</script>





<script>
    function formatText(command, value = null) {

        document.execCommand(command, false, value);

    }



    function saveDescription() {

        const content = document.getElementById("descriptionEditor").innerHTML;

        document.getElementById("descriptionInput").value = content;





    }



    // Optionally update hidden input on blur (or form submit)

    document.getElementById("descriptionEditor").addEventListener("blur", saveDescription);
</script>

<script>
    document.addEventListener('click', function(e) {

        if (e.target.closest('.remove-nutrition')) {

            const row = e.target.closest('.nutrition-row');

            if (row) row.remove();

        }

    });
</script>

<!-- <script>
    $(document).ready(function() {

        function clearIfSalesTaxSelected() {

            const selected = $('input[name="feature_selection"]:checked').val();



            if (selected === 'sales_tax_including') {

                $('input[name="purchase_price"]').val('');

                $('input[name="landing_cost"]').val('');

            }

        }



        // Run on radio change

        $('input[name="feature_selection"]').on('change', function() {

            clearIfSalesTaxSelected();

        });



        // Also clear when user clicks anywhere else

        $(document).on('click', function(e) {

            if (!$('input[name="feature_selection"]').is(':focus')) {

                clearIfSalesTaxSelected();

            }

        });

    });
</script>

<script>
    $(document).ready(function() {

        $('input[name="mrp"]').on('input', function() {

            const mrpValue = $(this).val();



            $('input[name="selling_price"]').val(mrpValue);

            $('input[name="selling_margin"]').val(mrpValue);

        });

    });
</script> -->

<!-- <script>

    let purchaseTaxWarningShown = false;

    let purchaseTaxSelected = false;



    $(document).ready(function() {

        // When purchase tax dropdown is selected

        $('#purchase_tax').on('select2:select', function() {

            purchaseTaxSelected = true; // don't show alert if tax is selected



            const selectedRadio = $('input[name="feature_selection"]:checked').val();



        });



        // Reset flags when radio changes

        $('input[name="feature_selection"]').on('change', function() {

            purchaseTaxWarningShown = false;

            purchaseTaxSelected = false;

        });



        // Alert only if "purchase tax including" is selected and dropdown is NOT used

        $('input[name="purchase_price"], input[name="landing_cost"]').on('input', function() {

            const selectedRadio = $('input[name="feature_selection"]:checked').val();



            if (selectedRadio === 'purchase_tax_including' && !purchaseTaxWarningShown && !

                purchaseTaxSelected) {

                purchaseTaxWarningShown = true;



                Swal.fire({

                    icon: 'warning', // <-- FIXED here

                    title: 'Warning!',

                    text: 'Please select Purchase Tax.',

                    confirmButtonText: 'OK',

                });

            }

        });

    });





    $(document).ready(function() {

        let purchaseTaxRate = 0;

        let originalEnteredPrice = 0;

        let inputTimeout;



        // Get tax rate on change

        $('#purchase_tax').on('change', function() {

            const selected = $(this).find(':selected');

            purchaseTaxRate = parseFloat(selected.data('rate')) || 0;

            updatePricing();

        });



        // Recalculate if tax mode changed

        $('input[name="feature_selection"]').on('change', function() {

            updatePricing();

        });



        // Handle typing with debounce

        $('input[name="purchase_price"]').on('input', function() {

            clearTimeout(inputTimeout);



            originalEnteredPrice = parseFloat($(this).val()) || 0;



            // Copy to other fields immediately

            $('input[name="landing_cost"]').val(originalEnteredPrice);

            $('input[name="mrp"]').val(originalEnteredPrice);

            $('input[name="selling_price"]').val(originalEnteredPrice);



            // Wait for user to pause typing before adjusting purchase price

            inputTimeout = setTimeout(function() {

                updatePricing();

            }, 500); // 500ms delay after typing stops

        });



        function updatePricing() {

            const taxMode = $('input[name="feature_selection"]:checked').val();



            let basePrice = originalEnteredPrice;



            if (taxMode === 'purchase_tax_including' && purchaseTaxRate > 0) {

                basePrice = +(originalEnteredPrice / (1 + purchaseTaxRate / 100)).toFixed(2);

            }



            $('input[name="purchase_price"]').val(basePrice);

        }

    });

</script> -->

<!-- <script>
    $(document).ready(function() {

        let purchaseTaxRate = 0;

        let salesTaxRate = 0;

        let originalEnteredPrice = 0;



        // Handle Purchase Tax selection

        // $('#purchase_tax').on('change', function() {

        //     const selected = $(this).find(':selected');

        //     purchaseTaxRate = parseFloat(selected.data('rate')) || 0;

        //     updatePurchasePrice();

        // });



        // Handle Sales Tax selection

        $('#sales_tax').on('change', function() {

            const selected = $(this).find(':selected');

            salesTaxRate = parseFloat(selected.data('rate')) || 0;

            updateSellingPrice();

        });







        // Update Purchase Price based on entered value and selected tax

        // function updatePurchasePrice() {

        //     // Use the original entered price (before tax)

        //     originalEnteredPrice = parseFloat($('input[name="purchase_price"]').val()) || 0;



        //     // Set Landing Cost and MRP as entered value

        //     $('input[name="landing_cost"]').val(originalEnteredPrice.toFixed(2)).prop('readonly', true);

        //     $('input[name="mrp"]').val(originalEnteredPrice.toFixed(2));



        //     // Deduct tax from purchase price field

        //     const taxedPrice = originalEnteredPrice * (1 - purchaseTaxRate / 100);

        //     $('input[name="purchase_price"]').val(taxedPrice.toFixed(2));



        //     updateSellingPrice(); // Continue chain

        // }



        // Update Selling Price based on MRP and sales tax

        // function updateSellingPrice() {

        //     const mrp = parseFloat($('input[name="mrp"]').val()) || 0;

        //     const sellingPrice = salesTaxRate > 0 ? mrp * (1 + salesTaxRate / 100) : mrp;

        //     $('input[name="selling_price"]').val(sellingPrice.toFixed(2));

        //     updateSellingMargin();

        // }



        // Update Selling Margin

        // function updateSellingMargin() {

        //     const sellingPrice = parseFloat($('input[name="selling_price"]').val()) || 0;

        //     const purchasePrice = parseFloat($('input[name="purchase_price"]').val()) || 0;

        //     const margin = sellingPrice - purchasePrice;

        //     $('input[name="selling_margin"]').val(margin.toFixed(2));

        // }



        // When user enters new purchase price

        $('input[name="purchase_price"]').on('input', function() {

            // Store the latest entered value (before tax deduction)

            originalEnteredPrice = parseFloat($(this).val()) || 0;

        });



        // Update all when user finishes input (blur)

        // $('input[name="purchase_price"]').on('blur', function() {

        //     updatePurchasePrice();

        // });



        // When MRP is manually changed

        $('input[name="mrp"]').on('input', function() {

            updateSellingPrice();

        });

    });
</script> -->
<!-- 
 <script>
    //     $(document).ready(function() {

    //         // When MRP input is changed in any variant row

    //         $(document).on('input', 'input[name^="variants"][name$="[mrp]"]', function() {

    //             const input = $(this);

    //             const mrpValue = input.val();

    //             const row = input.closest('tr');



    //             // Set MRP to selling_price and selling_margin in the same row

    //             row.find('input[name$="[selling_price]"]').val(mrpValue);

    //             row.find('input[name$="[selling_margin]"]').val(mrpValue);

    //         });

    //     });

    // 
</script> -->

<!-- // <script>
    //     $(document).ready(function () {

    //         let purchaseTaxRate = 0;

    //         let salesTaxRate = 0;

    //         let variantInputTimers = {}; // Track debounce per row



    //         // Get tax rates

    //         $('#purchase_tax').on('change', function () {

    //             const selected = $(this).find(':selected');

    //             purchaseTaxRate = parseFloat(selected.data('rate')) || 0;

    //         });



    //         $('#sales_tax').on('change', function () {

    //             const selected = $(this).find(':selected');

    //             salesTaxRate = parseFloat(selected.data('rate')) || 0;

    //         });



    //         // Handle feature selection change

    //         $('input[name="feature_selection"]').on('change', function () {

    //             updateAllVariantRows();

    //         });



    //         // Debounced variant price input

    //         $(document).on('input', 'input[name^="variants"][name$="[purchase_price]"]', function () {

    //             const input = $(this);

    //             const row = input.closest('tr');

    //             const rowId = row.index(); // Unique row reference

    //             const enteredValue = parseFloat(input.val()) || 0;



    //             row.find('input[name$="[landing_cost]"]').val(enteredValue);

    //             row.find('input[name$="[mrp]"]').val(enteredValue);

    //             row.find('input[name$="[selling_price]"]').val(enteredValue);



    //             clearTimeout(variantInputTimers[rowId]);



    //             variantInputTimers[rowId] = setTimeout(() => {

    //                 applyTaxAdjustmentToVariantRow(row, enteredValue);

    //                 updateSellingMargin(row);

    //             }, 500);

    //         });



    //         function updateAllVariantRows() {

    //             $('.variant-table-body tr').each(function () {

    //                 const row = $(this);

    //                 const landingValue = parseFloat(row.find('input[name$="[landing_cost]"]').val()) || 0;

    //                 applyTaxAdjustmentToVariantRow(row, landingValue);

    //                 updateSellingMargin(row);

    //             });

    //         }



    //         function applyTaxAdjustmentToVariantRow(row, grossPrice) {

    //             const taxMode = $('input[name="feature_selection"]:checked').val();

    //             let basePrice = grossPrice;



    //             if (taxMode === 'purchase_tax_including' && purchaseTaxRate > 0) {

    //                 basePrice = +(grossPrice / (1 + purchaseTaxRate / 100)).toFixed(2);

    //             } else if (taxMode === 'sales_tax_including' && salesTaxRate > 0) {

    //                 basePrice = +(grossPrice / (1 + salesTaxRate / 100)).toFixed(2);

    //             }



    //             row.find('input[name$="[purchase_price]"]').val(basePrice);

    //         }



    //         // MRP input change — auto fill selling price and margin

    //         $(document).on('input', 'input[name^="variants"][name$="[mrp]"]', function () {

    //             const input = $(this);

    //             const mrpValue = parseFloat(input.val()) || 0;

    //             const row = input.closest('tr');



    //             row.find('input[name$="[selling_price]"]').val(mrpValue);

    //             row.find('input[name$="[selling_margin]"]').val(mrpValue);



    //             enforceSellingPriceRules(row);

    //             updateSellingMargin(row);

    //         });



    //         // Selling price input validations

    //         $(document).on('input', 'input[name^="variants"][name$="[selling_price]"]', function () {

    //             const row = $(this).closest('tr');

    //             enforceSellingPriceRules(row);

    //             updateSellingMargin(row);

    //         });



    //         // Selling discount input triggers selling price recalculation

    //         $(document).on('input', 'input[name^="variants"][name$="[selling_discount]"]', function () {

    //             const input = $(this);

    //             const discount = parseFloat(input.val()) || 0;

    //             const row = input.closest('tr');



    //             const mrp = parseFloat(row.find('input[name$="[mrp]"]').val()) || 0;

    //             let newSellingPrice = mrp - discount;

    //             row.find('input[name$="[selling_price]"]').val(newSellingPrice);



    //             enforceSellingPriceRules(row);

    //             updateSellingMargin(row);

    //         });



    //         // 🔒 Rule 1 & 2 — Enforce selling price between landing and MRP

    //         function enforceSellingPriceRules(row) {

    //             const mrp = parseFloat(row.find('input[name$="[mrp]"]').val()) || 0;

    //             const landing = parseFloat(row.find('input[name$="[landing_cost]"]').val()) || 0;

    //             let selling = parseFloat(row.find('input[name$="[selling_price]"]').val()) || 0;



    //             if (selling > mrp) selling = mrp;

    //             if (selling < landing) selling = landing;



    //             row.find('input[name$="[selling_price]"]').val(selling.toFixed(2));

    //         }



    //         // 🔄 Rule 4 — Update Selling Margin

    // //       function updateSellingMargin(row) {

    // //     const sellingPrice = parseFloat(row.find('input[name$="[selling_price]"]').val()) || 0;

    // //     const purchasePrice = parseFloat(row.find('input[name$="[purchase_price]"]').val()) || 0;



    // //     // Fix: selling margin should be selling price - purchase price

    // //     const margin =  purchasePrice;

    // //     row.find('input[name$="[selling_margin]"]').val(margin.toFixed(2));

    // // }

    //     });

    // 
</script> -->



<script>
    $(document).on('keydown', '.option-values', function(e) {

        if (e.key === 'Enter') {

            e.preventDefault(); // Prevent form submit



            let input = $(this);

            let currentVal = input.val().trim();



            // Split existing by comma

            let existingValues = currentVal.split(',').map(val => val.trim()).filter(val => val !== '');



            // Get last typed word (after last comma)

            let parts = currentVal.split(',');

            let lastValue = parts[parts.length - 1].trim();



            if (lastValue !== '' && !existingValues.includes(lastValue)) {

                existingValues.push(lastValue);

            }



            // Remove duplicates & clean values

            let uniqueValues = [...new Set(existingValues)];



            // Rejoin into comma-separated string

            input.val(uniqueValues.join(', ') + ', ');

        }

    });
</script>



<script>
    $(document).ready(function() {

        const nextItemCode = `{{ $nextItemCode }}`.trim();



        // If item code already auto-filled, disable modal opening

        if (!nextItemCode) {

            $('#autoGenerate').on('change', function() {

                if (this.checked) {

                    $('#autoGenerateModal').modal('show');

                }

            });

        } else {

            $('#autoGenerate').prop('disabled', true);

        }



        $('.modal-footer .btn.btn-primary').on('click', function() {

            const prefix = $('#barcodePrefix').val().trim();

            const series = $('#barcodeSeries').val().trim();

            const length = $('#barcodeLength').val().trim();



            if (prefix === '' || series === '') {

                alert('Please enter both Barcode Prefix and Barcode Series.');

                return;

            }



            const paddedSeries = series.padStart(length || 2, '0');

            const barcode = prefix + paddedSeries;



            $('#item_code').val(barcode);

            $('#autoGenerateModal').modal('hide');

        });

    });
</script>



<!-- Tax Calcualiton Scripts -->


<script>
    let sales_tax = document.getElementById("sales_tax");
    let purchase_tax = document.getElementById("purchase_tax");
    let pricing_form = document.getElementById("pricing_detail_form");

    let purchase_tax_value = null;
    let sales_tax_value = null;



    let purchase_price = document.getElementById("purchase_price");
    let landing_cost = document.getElementById("landing_cost");
    let mrp = document.getElementById("mrp");
    let selling_discount = document.getElementById("selling_discount");
    let selling_price = document.getElementById("selling_price");
    let selling_margin = document.getElementById("selling_margin");

    // Global state
    let purchase_price_value = 0;
    let landing_cost_value = 0;
    let mrp_value = 0;
    let selling_discount_value = 0;
    let selling_price_value = 0;
    let selling_margin_value = 0;

    // ✅ Flag: true = use purchase tax, false = use sales tax


    purchase_price.addEventListener("keydown", (event) => {
        if (event.key === "Enter") {
            event.preventDefault();
            full_evaluate_calculations();
        }
    });


    // Sales tax change → store value + set flag
    sales_tax.addEventListener("change", function() {
        sales_tax_value = parseFloat(this.value) || 0;
        usePurchaseTax = false;
        full_evaluate_calculations();
    });

    purchase_tax.addEventListener("change", () => {
        let selectedOption = purchase_tax.options[purchase_tax.selectedIndex];
        purchase_tax_value = selectedOption.dataset.rate;
        // console.log(purchase_tax_value);
        usePurchaseTax = true;
        full_evaluate_calculations();
    });



    pricing_form.addEventListener("submit", function(e) {
        e.preventDefault(); // prevent page reload

        // get purchase tax if used
        // let selectedOption = purchase_tax.options[purchase_tax.selectedIndex];
        // purchase_tax_value = parseFloat(selectedOption.dataset.rate) || 0;

        // calculate now
        full_evaluate_calculations();
    });


    function full_evaluate_calculations() {

        // if (mrp_value != landing_cost_value || selling_discount_value != 0) {
        //   return;

        // }

        console.log("full_evaluate_calculations");


        if (usePurchaseTax && purchase_tax_value == null) {
            alert("Please select purchase tax");
            return;
        } else if (!usePurchaseTax && sales_tax_value == null) {
            alert("Please select sales tax");
            return;
        }


        // 1. Purchase price
        purchase_price_value = parseFloat(purchase_price.value) || 0;

        // 2. Landing cost = purchase price + tax (based on flag)
        if (usePurchaseTax) {
            landing_cost_value = purchase_price_value;
            purchase_price_value = landing_cost_value - (landing_cost_value * purchase_tax_value / 100);
        } else {
            landing_cost_value = purchase_price_value + (purchase_price_value * sales_tax_value / 100);
        }




        // 3. MRP (default to landing cost unless user overrides)
        mrp_value = landing_cost_value;
        // mrp_value = landing_cost_value;



        // 4. Discount
        selling_discount_value = parseFloat(selling_discount.value) || 0;

        // 5. Selling price = MRP - discount
        selling_price_value = mrp_value - selling_discount_value;

        // 6. Margin = Selling price - Landing cost
        selling_margin_value = selling_price_value - landing_cost_value;

        console.log(`
  FLAG usePurchaseTax: ${usePurchaseTax}
  purchase_price_value: ${purchase_price_value}
  landing_cost_value: ${landing_cost_value}
  mrp_value: ${mrp_value}
  selling_discount_value: ${selling_discount_value}
  selling_price_value: ${selling_price_value}
  selling_margin_value: ${selling_margin_value}
`);

        update_changes();
        mrp.addEventListener("input", step2);
        selling_discount.addEventListener("input", step2);


    }



    function evaluate_calculations() {

        if (mrp_value != landing_cost_value || selling_discount_value != 0) {
            return;

        }

        if (usePurchaseTax && purchase_tax_value == null) {
            alert("Please select purchase tax");
            return;
        } else if (!usePurchaseTax && sales_tax_value == null) {
            alert("Please select sales tax");
            return;
        }


        // 1. Purchase price
        purchase_price_value = parseFloat(purchase_price.value) || 0;

        // 2. Landing cost = purchase price + tax (based on flag)
        if (usePurchaseTax) {
            landing_cost_value = purchase_price_value;
            purchase_price_value = landing_cost_value - (landing_cost_value * purchase_tax_value / 100);
        } else {
            landing_cost_value = purchase_price_value + (purchase_price_value * sales_tax_value / 100);
        }

        step2();
    }


    function step2() {
        // 3. MRP (default to landing cost unless user overrides)
        mrp_value = parseFloat(mrp.value) || landing_cost_value;
        // mrp_value = landing_cost_value;
        console.log("step 2");


        step3();
    }

    function step3() {
        // 4. Discount
        selling_discount_value = parseFloat(selling_discount.value) || 0;

        // 5. Selling price = MRP - discount
        selling_price_value = mrp_value - selling_discount_value;

        // 6. Margin = Selling price - Landing cost
        selling_margin_value = selling_price_value - landing_cost_value;

        console.log(`
      FLAG usePurchaseTax: ${usePurchaseTax}
      purchase_price_value: ${purchase_price_value}
      landing_cost_value: ${landing_cost_value}
      mrp_value: ${mrp_value}
      selling_discount_value: ${selling_discount_value}
      selling_price_value: ${selling_price_value}
      selling_margin_value: ${selling_margin_value}
    `);

        update_changes();
    }

    mrp.addEventListener("input", step2);
    selling_discount.addEventListener("input", step2);

    function update_changes() {
        purchase_price.value = purchase_price_value.toFixed(2);
        landing_cost.value = landing_cost_value.toFixed(2);
        mrp.value = mrp_value;
        selling_price.value = selling_price_value;
        selling_margin.value = selling_margin_value;
    }
</script>



<!-- <script>
    let sales_tax = document.getElementById("sales_tax");
    let purchase_tax = document.getElementById("purchase_tax");
    let pricing_form = document.getElementById("pricing_detail_form");

    let purchase_tax_value = null;
    let sales_tax_value = null;

    let purchase_price = document.getElementById("purchase_price");
    let landing_cost = document.getElementById("landing_cost");
    let mrp = document.getElementById("mrp");
    let selling_discount = document.getElementById("selling_discount");
    let selling_price = document.getElementById("selling_price");
    let selling_margin = document.getElementById("selling_margin");

    // Global state
    let purchase_price_value = 0;
    let landing_cost_value = 0;
    let mrp_value = 0;
    let selling_discount_value = 0;
    let selling_price_value = 0;
    let selling_margin_value = 0;

    // ✅ Flag: true = use purchase tax, false = use sales tax
    let usePurchaseTax = false;

    purchase_price.addEventListener("keydown", (event) => {
        if (event.key === "Enter") {
            event.preventDefault();
            full_evaluate_calculations();
        }
    });

    // Sales tax change → store value + set flag
    sales_tax.addEventListener("change", function() {
        sales_tax_value = parseFloat(this.value) || 0;
        usePurchaseTax = false;
        full_evaluate_calculations();
    });

    purchase_tax.addEventListener("change", () => {
        let selectedOption = purchase_tax.options[purchase_tax.selectedIndex];
        purchase_tax_value = parseFloat(selectedOption.dataset.rate) || 0;
        usePurchaseTax = true;
        full_evaluate_calculations();
    });

    pricing_form.addEventListener("submit", function(e) {
        e.preventDefault(); // prevent page reload
        full_evaluate_calculations();
    });

    function full_evaluate_calculations() {
        console.log("full_evaluate_calculations");

        if (usePurchaseTax && purchase_tax_value == null) {
            alert("Please select purchase tax");
            return;
        } else if (!usePurchaseTax && sales_tax_value == null) {
            alert("Please select sales tax");
            return;
        }

        // 1. Purchase price
        purchase_price_value = parseFloat(purchase_price.value) || 0;

        // 2. Landing cost = purchase price + tax (based on flag)
        if (usePurchaseTax) {
            landing_cost_value = purchase_price_value;
            purchase_price_value =
                landing_cost_value / (1 + purchase_tax_value / 100);
        } else {
            landing_cost_value =
                purchase_price_value * (1 + sales_tax_value / 100);
        }

        // 3. MRP (if user typed, keep it — otherwise use landing cost)
        let typedMrp = parseFloat(mrp.value);
        if (!isNaN(typedMrp) && typedMrp > 0) {
            mrp_value = typedMrp;
        } else {
            mrp_value = landing_cost_value;
        }

        // 4. Discount
        selling_discount_value = parseFloat(selling_discount.value) || 0;

        // 5. Selling price = MRP - discount
        selling_price_value = mrp_value - selling_discount_value;

        // 6. Margin = Selling price - Landing cost
        selling_margin_value = selling_price_value - landing_cost_value;

        console.log(`
  FLAG usePurchaseTax: ${usePurchaseTax}
  purchase_price_value: ${purchase_price_value}
  landing_cost_value: ${landing_cost_value}
  mrp_value: ${mrp_value}
  selling_discount_value: ${selling_discount_value}
  selling_price_value: ${selling_price_value}
  selling_margin_value: ${selling_margin_value}
`);

        update_changes();
    }

    function step2() {
        // 3. MRP (default to landing cost unless user overrides)
        mrp_value = parseFloat(mrp.value) || landing_cost_value;
        console.log("step 2");
        step3();
    }

    function step3() {
        // 4. Discount
        selling_discount_value = parseFloat(selling_discount.value) || 0;

        // 5. Selling price = MRP - discount
        selling_price_value = mrp_value - selling_discount_value;

        // 6. Margin = Selling price - Landing cost
        selling_margin_value = selling_price_value - landing_cost_value;

        console.log(`
      FLAG usePurchaseTax: ${usePurchaseTax}
      purchase_price_value: ${purchase_price_value}
      landing_cost_value: ${landing_cost_value}
      mrp_value: ${mrp_value}
      selling_discount_value: ${selling_discount_value}
      selling_price_value: ${selling_price_value}
      selling_margin_value: ${selling_margin_value}
    `);

        update_changes();
    }

    // Keep MRP and discount editable afterwards
    mrp.addEventListener("input", step2);
    selling_discount.addEventListener("input", step2);

    function update_changes() {
        purchase_price.value = purchase_price_value.toFixed(2);
        landing_cost.value = landing_cost_value.toFixed(2);
        mrp.value = mrp_value.toFixed(2);
        selling_price.value = selling_price_value.toFixed(2);
        selling_margin.value = selling_margin_value.toFixed(2);
    }
</script> -->





<script>
    document.addEventListener("DOMContentLoaded", function() {
        const purchaseTax = document.getElementById("purchase_tax_including");
        const salesTax = document.getElementById("sales_tax_including");

        if (purchaseTax) {
            purchaseTax.addEventListener("change", function() {


                if (this.checked) {

                    if (salesTax) {
                        salesTax.checked = false;
                        // Fire change event so its listeners also run
                        salesTax.dispatchEvent(new Event("change"));
                        document.getElementById("sales_tax").disabled = true;
                        document.getElementById("purchase_tax").disabled = false;
                        usePurchaseTax = true;

                    }
                }
            });
        }

        if (salesTax) {
            salesTax.addEventListener("change", function() {


                if (this.checked) {

                    if (purchaseTax) {
                        purchaseTax.checked = false;
                        // Fire change event so its listeners also run
                        purchaseTax.dispatchEvent(new Event("change"));

                        document.getElementById("sales_tax").disabled = false;
                        document.getElementById("purchase_tax").disabled = true;
                        usePurchaseTax = false;
                    }
                }
            });
        }
    });
</script>




<!-- Varient Calculations -->





<!-- Tagify Script -->

<script>
    document.querySelector(".option_value_input").addEventListener("input", function() {
        console.log(this.value);
        document.querySelector(".option-values").value = this.value;
        generateVariantsTable();
    })

    const input = document.querySelector('.option_value_input');
    const tagify_0 = new Tagify(input, {
        delimiters: ",",
        whitelist: [],
        dropdown: {
            enabled: 0
        }
    });


    // tagify_0.on('add', (e) => {
    //     // Get all current tags
    //     const allTags = tagify_0.value.map(tag => tag.value);

    //     // Join them with commas
    //     const tagsString = allTags.join(',');

    //     // console.log('All tags:', tagsString);
    //     document.getElementById("option_values_input").value = tagsString;
    //     generateVariantsTable();
    // });

    tagify_0.on('change', () => {
        // Get all current tags
        const allTags = tagify_0.value.map(tag => tag.value);

        // Join them with commas
        const tagsString = allTags.join(',');

        // Update hidden input
        document.getElementById("option_values_input").value = tagsString;

        // Rebuild variants
        generateVariantsTable();
    });






    // variant-block

    // document.querySelector('.delete-variant').addEventListener('click', function(e) {

    //     if (e.target.closest('.variant-block')) {

    //         const row = e.target.closest('.variant-block');

    //         if (row) row.remove();

    //     }

    // });
</script>









</html>