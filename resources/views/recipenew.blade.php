<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Recipe New</title>

@include('includes.header_script')
<link rel="stylesheet" href="{{ asset('css/style.css') }}">
</head>

<style>
    :root {
        --primary: #1f9fd3;
        --grey: rgba(161, 161, 161, 1);
    }

    .fixed-table-toolbar .btn,
    .fixed-table-toolbar .dropdown-toggle {
        background-color: #1f9fd3 !important;
        color: white !important;
        border-color: white !important;
    }

    /* Styles for the custom searchable select */
    .product-search-container {
        position: relative;
        /* Important for positioning the search input */
    }

    .product-search-input {
        width: 100%;
        padding: .375rem .75rem;
        font-size: 1rem;
        line-height: 1.5;
        color: #495057;
        background-color: #fff;
        background-clip: padding-box;
        border: 1px solid #ced4da;
        border-radius: .25rem;
        transition: border-color .15s ease-in-out, box-shadow .15s ease-in-out;
        box-sizing: border-box;
        /* Ensures padding doesn't increase total width */
        display: none;
        /* Hidden by default, shown when select is focused */
        position: absolute;
        z-index: 1001;
        /* Ensure it's above other elements */
        top: 0;
        left: 0;
    }

    .product-search-input:focus {
        color: #495057;
        background-color: #fff;
        border-color: #80bdff;
        outline: 0;
        box-shadow: 0 0 0 0.2rem rgba(0, 123, 255, .25);
    }

    /* The actual select element */
    .product-select {
        width: 100%;
        display: block;
        /* Always visible initially */
    }
</style>

<body>
    <div class="d-flex min-vh-100">
        <!--<div class="sidebar bg-primary d-flex flex-column position-fixed h-100 colapse_sidebar">-->
            @include('includes.sidebar')
        <!--</div>-->
<!---->


        <div class="d-flex flex-column contect-area flex-grow-1 bg-danger w-100">
            @include('includes.header')
            <div class="sss d-flex flex-grow-1 w-100">
                <div class="main-content w-100">
                    <div class="container-fluid pt-3">
                        <div class="fixed-top-bar d-flex align-items-center">
                            <span class="text-blue fw-medium">Recipie</span>
                            <div class="divider"></div>
                            <img src={{asset ('images/home_icon.png') }} alt="" class="pb-1">
                        </div>
                        <div class="custom-wrapper mb-3">
                            <div class="row g-3">
                                <div class="col-md-3">
                                    <label for="recipeName" class="form-label">Recipe Name <span
                                            class="text-danger">*</span></label>
                                    <input type="text" class="form-control" id="recipeName"
                                        placeholder="Recipe Name">
                                </div>

                                <div class="col-md-3">
                                    <label for="recipeDate" class="form-label">Recipe Date <span
                                            class="text-danger">*</span></label>
                                    <div class="input-group">
                                        <input type="date" class="form-control" id="recipeDate" value="2025-06-26">
                                        <span class="input-group-text"><i class="fa fa-calendar"></i></span>
                                    </div>
                                </div>

                                <div class="col-md-3">
                                    <label for="recipeNo" class="form-label">Recipe No.</label>
                                    <input type="text" class="form-control" id="recipeNo" value="RCP1">
                                </div>

                                <div class="col-md-3">
                                    <label for="recipeType" class="form-label">Recipe Type</label>
                                    <select class="form-select" id="recipeType">
                                        <option selected>ASSEMBLE</option>
                                        <option>PACK</option>
                                        <option>BLEND</option>
                                    </select>
                                </div>
                            </div>
                        </div>

                        <div class="custom-wrapper mb-3">
                            <label class=" text-primary mb-2 tablea">Raw Product</label>
                            <table class="table table-bordered align-middle text-center">
                                <thead class="table-light">
                                    <tr>
                                        <th style="width: 70px;"></th> <th style="width: 50px;">#</th> <th>Itemcode</th>
                                        <th>Product <span class="text-danger">*</span></th>
                                        <th>MRP</th>
                                        <th>Use Qty <span class="text-danger">*</span></th>
                                    </tr>
                                </thead>
                                <tbody id="productTableBody">

                                </tbody>
                            </table>
                        </div>

                        <div class="custom-wrapper">
                            <label class=" text-primary mb-2 tablea">Final Product</label>
                            <table class="table table-bordered align-middle text-center">
                                <thead class="table-light">
                                    <tr>
                                        <th style="width: 50px;">#</th>
                                        <th>Itemcode</th>
                                        <th>Product <span class="text-danger">*</span></th>
                                        <th>MRP</th>
                                        <th>Qty Generate <span class="text-danger">*</span></th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <tr>
                                        <td class="fw-bold">1</td>
                                        <td>
                                            <input type="text" class="form-control final-itemcode"
                                                placeholder="Itemcode" readonly>
                                        </td>
                                        <td>
                                            <div class="product-search-container">
                                                <input type="text" class="form-control product-search-input-final"
                                                    placeholder="Search Product">
                                               
                                            </div>
                                        </td>
                                        <td>
                                            <input type="text" class="form-control final-mrp" placeholder="MRP"
                                                readonly>
                                        </td>
                                        <td>
                                            <input type="text" class="form-control" placeholder="Qty">
                                        </td>
                                    </tr>
                                </tbody>
                            </table>
                        </div>

                    </div>
                </div>
            </div>
        </div>

        @include('includes.footer_script')
</body>

<script>
    let rowCount = 0;

    // Add a new row to the Raw Product table
    function addRow() {
        rowCount++;

        const tbody = document.getElementById("productTableBody");
        const tr = document.createElement("tr");
        tr.setAttribute("data-row", rowCount);

        tr.innerHTML = `
            <td>
                <div class="d-flex gap-1">
                    <button type="button" class="btn btn-sm btn-danger rounded-circle p-1 d-flex justify-content-center align-items-center bg-white" onclick="removeRow(this)" style="height:20px; width:20px; border: 2px solid red;">
                        <i class="fa-solid fa-xmark text-danger"></i>
                    </button>
                    <button type="button" class="btn btn-sm btn-primary rounded-circle p-2 d-flex justify-content-center align-items-center bg-white" onclick="addRow()" style="height:20px; width:20px; border: 2px solid #1f95d3;">
                       <i class="fas fa-plus" style="color: #1f95d3 !important;"></i>
                    </button>
                </div>
            </td>
            <td class="row-no fw-bold">${rowCount}</td>
            <td><input type="text" class="form-control itemcode-input" placeholder="Itemcode" readonly></td>
            <td>
                <select class="form-select product-select" style="width: 100%;"></select>
            </td>
            <td><input type="text" class="form-control mrp-input" placeholder="MRP" readonly></td>
            <td><input type="text" class="form-control qty-input" placeholder="Qty"></td>
        `;

        tbody.appendChild(tr);
        updateRowNumbers();

        // Initialize Select2 on the new product-select
        initializeSelect2Ajax($(tr).find('.product-select'));
    }

    // Remove a row from the Raw Product table
    function removeRow(button) {
        const row = button.closest("tr");
        row.remove();
        updateRowNumbers();
    }

    // Update serial numbers of rows
    function updateRowNumbers() {
        const rows = document.querySelectorAll("#productTableBody tr");
        rows.forEach((tr, index) => {
            const rowNo = tr.querySelector(".row-no");
            if (rowNo) {
                rowNo.textContent = index + 1;
            }
        });
        rowCount = rows.length;
    }

    // Initialize Select2 with AJAX search
    function initializeSelect2Ajax($select) {
        $select.select2({
            placeholder: "Search Product",
            allowClear: true,
            minimumInputLength: 1,
            ajax: {
                url: "{{ route('search_product_variants') }}", // Laravel route for searching
                dataType: 'json',
                delay: 250,
                data: function (params) {
                    return {
                        query: params.term
                    };
                },
                processResults: function (data) {
                    console.log("Server response:", data); // Debug

                    return {
                       results: data.map(item => ({
    id: item.variant,             // required by Select2
    text: item.variant,           // what to display
    item_code: item.item_code,    // custom
    mrp: item.mrp                 // custom
}))           // custom: mrp
                        
                    };
                },
                cache: true
            },
            templateResult: formatProductResult,
            templateSelection: formatProductSelection
        });

        // On product select, fill item code and MRP
        $select.on('select2:select', function (e) {
            const selected = e.params.data;
            const row = $(this).closest('tr');

            row.find('.itemcode-input').val(selected.item_code || '');
            row.find('.mrp-input').val(selected.mrp || '');
        });
    }

    // Format how product appears in dropdown
    function formatProductResult(product) {
        if (product.loading) return product.text;
        return $(`<span>${product.text} <small class="text-muted">(${product.item_code})</small></span>`);
    }

    // Format how selected product appears
    function formatProductSelection(product) {
        return product.text || product.id;
    }

    // On page load
    $(document).ready(function () {
        addRow(); // Add initial raw row
    });
</script>


</html>