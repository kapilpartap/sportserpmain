<div class="custom-wrapper-create-product mt-3">
    <div class="card p-3" id="variant_table_section">
        <div class="mb-3">
            <h6 class="text-primary">Variants <small class="text-muted">product comes in multiple versions, like different sizes or colors.</small></h6>
            <p class="mb-0">Modify the Variants to be Created:</p>
        </div>

        <div class="table-responsive">
            <table class="table table-bordered align-middle text-center">
                <thead class="table-light">
                    <tr>
                        <th>Variant*</th>
                        <th>Item Code/Barcode*</th>
                        <th>Purchase Price*</th>
                        <th>Landing Cost*</th>
                        <th>MRP*</th>
                        <th>Selling Discount*</th>
                        <th>Selling Price*</th>
                        <th>Selling Margin*</th>
                        <th>Minimum Qty</th>
                        <th>Membership Margin</th>
                        <th>Action</th>
                    </tr>
                </thead>
                <tbody id="variantRows">
                    @foreach($variants as $i => $variant)
                    <tr>
<input type="hidden" name="variants[{{ $i }}][id]" value="{{ $variant->id }}">

                        <td><input type="text" class="form-control" name="variants[{{ $i }}][variant]" value="{{ $variant->variant}}" ></td>
                        <td><input type="text" class="form-control" name="variants[{{ $i }}][item_code]" value="{{ $variant->item_code }}"></td>
                        <td><input type="number" class="form-control" name="variants[{{ $i }}][purchase_price]" value="{{ $variant->purchase_price }}"></td>
                        <td><input type="number" class="form-control" name="variants[{{ $i }}][landing_cost]" value="{{ $variant->landing_cost }}"></td>
                        <td><input type="number" class="form-control" name="variants[{{ $i }}][mrp]" value="{{ $variant->mrp }}"></td>
                        <td><input type="number" class="form-control" name="variants[{{ $i }}][selling_discount]" value="{{ $variant->selling_discount }}"></td>
                        <td><input type="number" class="form-control" name="variants[{{ $i }}][selling_price]" value="{{ $variant->selling_price }}"></td>
                        <td><input type="number" class="form-control" name="variants[{{ $i }}][selling_margin]" value="{{ $variant->selling_margin }}"></td>
                        <td><input type="number" class="form-control" name="variants[{{ $i }}][minimum_qty]" value="{{ $variant->minimum_qty }}"></td>
                        <td><input type="number" class="form-control" name="variants[{{ $i }}][membership_margin]" value="{{ $variant->membership_margin }}"></td>
                        <td>
                            <button type="button" class="btn btn-sm btn-danger" onclick="this.closest('tr').remove();">
                                <i class="bi bi-x-circle"></i>
                            </button>
                        </td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>

        <!--<button type="button" class="btn btn-primary mt-2 d-inline" onclick="addVariantRow()">Add Another Option</button>-->
    </div>
            <button type="button" class="btn btn-primary mt-2 d-inline" onclick="addVariantRow()">Add Another Option</button>

</div>

<script>
    let variantIndex = {{ count($variants) }};
    function addVariantRow() {
        const row = `<tr>
            <td><input type="text" class="form-control" name="variants[${variantIndex}][variant]"></td>
            <td><input type="text" class="form-control" name="variants[${variantIndex}][item_code]" /></td>
            <td><input type="number" class="form-control" name="variants[${variantIndex}][purchase_price]" /></td>
            <td><input type="number" class="form-control" name="variants[${variantIndex}][landing_cost]" /></td>
            <td><input type="number" class="form-control" name="variants[${variantIndex}][mrp]" /></td>
            <td><input type="number" class="form-control" name="variants[${variantIndex}][selling_discount]" /></td>
            <td><input type="number" class="form-control" name="variants[${variantIndex}][selling_price]" /></td>
            <td><input type="number" class="form-control" name="variants[${variantIndex}][selling_margin]" /></td>
            <td><input type="number" class="form-control" name="variants[${variantIndex}][min_qty]" /></td>
            <td><input type="number" class="form-control" name="variants[${variantIndex}][membership_margin]" /></td>
            <td>
                <button type="button" class="btn btn-sm btn-danger" onclick=\"this.closest('tr').remove();\">
                    <i class=\"bi bi-x-circle\"></i>
                </button>
            </td>
        </tr>`;
        document.getElementById('variantRows').insertAdjacentHTML('beforeend', row);
        variantIndex++;
    }
</script>
