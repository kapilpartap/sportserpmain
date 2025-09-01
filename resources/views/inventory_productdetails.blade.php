<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
     @include('includes.header_script')
    <title>Inventory Table</title>
    <link rel="stylesheet" href="{{ asset('css/style.css') }}">
</head>

<style>
    p {
        margin-bottom: 0;
    }
     .fixed-table-toolbar .btn,
  .fixed-table-toolbar .dropdown-toggle {
    background-color: #1f9fd3 !important;
    color: white !important;
    border-color: white !important;
  }
    /* Remove green background and set clean active style */
.custom-tabs .tableagen {
  padding: 6px 10px;
  border-radius: 4px;
  color: #000;
  text-decoration: none;
  position: relative;
}

.custom-tabs .tableagen.active {
  background-color: transparent !important;
  color: #1f95d3; /* Bootstrap's primary color */
  border-bottom: 2px solid #1f95d3;
  font-weight: 500;
}
.tab-icons .btn {
  height: 32px;
  min-width: 32px;
  padding: 0.375rem 0.75rem;
  display: flex;
  align-items: center;
  justify-content: center;
}

.custom-swal-popup {
      width: 300px !important;
      min-height: 200px; /* minimum height */
      padding: 1rem 1.2rem !important;
      box-sizing: border-box;
      display: flex;
      flex-direction: column;
      justify-content: space-between; /* distribute content vertically */
      font-family: Arial, sans-serif;
      font-size: 0.9rem;
    }

    /* Title styles */
    .custom-swal-title {
      font-size: 1.15rem !important;
      font-weight: 500;
      text-transform: capitalize;
      margin: 0 0 0.3rem 0 !important;
      text-align: center;
      flex-shrink: 0;
    }

    /* Content text */
    .custom-swal-content {
      font-size: 0.8rem !important;
      text-transform: capitalize;
      text-align: center;
      /*flex-grow: 1; */
      margin-bottom: 1rem !important;
      display: flex;
      align-items: center;
      justify-content: center;
      padding: 0 0.5rem;
      color: #6f727d;
    }

    /* Buttons row */
    .custom-swal-footer {
      display: flex !important;
      justify-content: center;
      /*gap: 10px;*/
      flex-shrink: 0;
    }

    /* Button styles */
    .custom-swal-confirm-btn,
    .custom-swal-cancel-btn {
      font-size: 0.85rem !important;
      padding: 0.3rem 0.9rem !important;
      min-width: 90px;
    }

    /* Smaller icon, centered */
    .swal2-icon.swal2-warning {
      font-size: 10px !important;
      line-height: 10px !important;
      width: 3.5em !important;        /* Optional: reduce width */
      height: 3.5em !important; 
      margin: 0 auto 10px auto;
      display: block;
    }

</style>

<body>
    <div class="d-flex min-vh-100">

        <!--<div class="sidebar bg-primary d-flex flex-column position-fixed h-100 colapse_sidebar">-->
            @include('includes.sidebar')
        <!--</div>-->

        <div class="d-flex flex-column contect-area flex-grow-1 bg-danger w-100">
            @include('includes.header')
            <div class="sss d-flex flex-grow-1 w-100 justify-content-center w-100">
                <div class="main-content w-100">
                    <div class="container-fluid pt-3">
                        <div class="fixed-top-bar d-flex align-items-center">
                            <span class="text-black fw-medium fs-5">{{ $product->print_name ?? '-' }}</span>
                            <div class="divider"></div>
                            <i class="bi bi-house fs-5 text-dark"></i>
                        </div>
                        <div class="custom-wrapper">
                            <div class="row">
  <!-- Tabs -->
  <div class="col-12 col-md d-flex flex-wrap align-items-center custom-tabs mb-2 mb-md-0"><!-- marked -->
    <a href="javascript:void(0)" class="tableagen" onclick="showTab('productdetails', this)">Product Details</a>
    <a href="javascript:void(0)" class="tableagen " onclick="showTab('productledger',this)">Product Ledger</a>
    <a href="javascript:void(0)" class="tableagen" onclick="showTab('variantdetails',this)">Variants Details</a>
    <a href="javascript:void(0)" class="tableagen" onclick="showTab('multibarcode',this)">Multi Barcode</a>
    <a href="javascript:void(0)" class="tableagen" onclick="showTab('stockdetails',this)">Stock Details</a>
  </div>

  <!-- Action Icons -->
  <div class="col-12 col-md-auto d-flex justify-content-md-end gap-2 tab-icons">
  
  <!-- Barcode Icon with Black Tooltip -->
  <a href="{{ route('barcodeutility') }}" class="btn btn-outline-primary btn-sm" data-bs-toggle="tooltip" data-bs-placement="top" title="Barcode">
    <i class="bi bi-upc-scan"></i> </a>

  <!-- Edit Button -->
  <a href="{{ route('product_edit', $product->id) }}" class="btn btn-outline-info btn-sm">
    <i class="fas fa-edit"></i>
  </a>

  <!-- Delete Button -->
  <form action="{{ route('product_destroy', $product->id) }}" method="POST" onsubmit="return confirm('Are you sure you want to delete this product?');">
    @csrf
    @method('DELETE')
    <button type="submit" class="btn btn-outline-danger btn-sm">
      <i class="fas fa-trash"></i>
    </button>
  </form>

</div>

</div>

                            <div class="tab-line mb-3"></div> 
                            <div id="productdetails" class="tab-content">
  <div class="form-section p-2">
            <div class="row align-items-stretch">
              <!-- Image box -->
              <div class="col-auto">
               <div class="image-box border text-center p-2" style="cursor: pointer;" data-bs-toggle="modal" data-bs-target="#uploadModal">
    <img src={{asset ('images/placeholder.png') }} alt="Click to Upload" style="width: 100px; opacity: 0.5;" />
    <p class="text-muted mt-2">Click to Upload</p>
  </div>
              </div>

              

<!-- Upload Modal -->
<div class="modal fade" id="uploadModal" tabindex="-1" aria-labelledby="uploadModalLabel" aria-hidden="true">
  <div class="modal-dialog">
    <div class="modal-content">

      <div class="modal-header">
        <h5 class="modal-title" id="uploadModalLabel">Add New Image</h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
      </div>

      <div class="modal-body">
        <p class="text-danger small">*Set default image is only for the VasyERP system not for any other 3rd party like Shopify, WooCommerce, etc.</p>

        <div class="border border-primary border-dashed  text-center" style="border-style: dashed; cursor: pointer;" onclick="document.getElementById('imageInput').click()">
          <p class="mb-0 text-muted">Drop Files here or Click to Upload.<br><small>We recommend adding up to 10 files at a time.</small></p>
          <input type="file" id="imageInput" accept="image/*" multiple style="display: none;" onchange="handleImageUpload(event)" />
        </div>

        <div id="previewArea" class="mt-3 text-center"></div>
      </div>

      <div class="modal-footer">
        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
      </div>

    </div>
  </div>
</div>

              <!-- Guest Entry -->
              <div class="col">
                <div
                  class="border p-2 rounded h-100 d-flex flex-column justify-content-between"
                >
                  <div class="form-heading">{{ $product->print_name ?? '-' }}</div>

                  <!-- Unified Box for Short Description and Description -->
                  <div class="border mt-2">
  <div class="row g-0 border-bottom ">
    <div class="col-md-2 form-label-col  ">
      Short Description
    </div>
    <div class="col-md-9 ">
      <input
        type="text"
        class="col-md-8 form-control form-control-sm w-100"
        value="{{ $product->short_description ?? '-' }}"
        readonly
      />
    </div>
  </div>

  <div class="row g-0">
    <div class="col-md-2 form-label-col ">
      Description
    </div>
    <div class="col-md-9  ">
      <textarea
        class="col-md-8 form-control form-control-sm w-100"
        rows="2"
        readonly
      >{{ $product->description ?? '-' }}</textarea>
    </div>
  </div>
</div>

                </div>
              </div>
            </div>
          </div>

          <!-- Info Tables -->
          <div class="table-container">
            <!-- Left Table -->
            <div class="table-box">
              <table class="table info-table mb-0">
                <tr>
                  <td class="info-label">Print Name</td>
                  <td>{{ $product->print_name ?? '-' }}</td>
                </tr>
                <tr>
                  <td class="info-label">Multiple Batch</td>
                  <td>{{ $product->manage_multiple_batch == 1 ? 'Yes' : 'No' }}</td>
                </tr>
                <tr>
                  <td class="info-label">Department</td>
                  <td>{{ $product->department ?? 'Other' }}</td>
                </tr>
                <tr>
                  <td class="info-label">Category</td>
                  <td>{{ $product->category_name ?? '-' }}</td>
                </tr>
                <tr>
                  <td class="info-label">Sub Category</td>
                  <td></td>
                </tr>
                <tr>
                  <td class="info-label">Purchase Tax</td>
                  <td>{{ $product->tax_name ?? '-' }}</td>
                </tr>
                <tr>
                  <td class="info-label">Purchase Tax Including</td>
                  <td>{{ $product->purchase_tax_including == 1 ? 'Yes' : 'No' }}</td>
                </tr>
                <tr>
                  <td class="info-label">Net Weight</td>
                  <td>{{ $product->net_weight ?? '-' }}</td>
                </tr>
              </table>
            </div>

            <!-- Middle Table -->
            <div class="table-box">
              <table class="table info-table mb-0">
                <tr>
                  <td class="info-label">Unit of Measurement</td>
                  <td>{{ $product->uom_name ?? '-' }}</td>
                </tr>
                <tr>
                  <td class="info-label">HSN Code</td>
                 <td>{{ $product->hsn_code ?? '-' }}</td>
                </tr>
                <tr>
                  <td class="info-label">Brand</td>
                  <td>{{ $product->brand_name ?? '-' }}</td>
                </tr>
                <tr>
                  <td class="info-label">Sub Brand</td>
                  <td></td>
                </tr>
                <tr>
                  <td class="info-label">Sales Tax</td>
                  <td>{{ $product->tax_name ?? '-' }}</td>
                </tr>
                <tr>
                  <td class="info-label">Sales Tax Including</td>
                  <td>{{ $product->sales_tax_including == 1 ? 'Yes' : 'No' }}</td>
                </tr>
                <!--<tr>-->
                <!--  <td class="info-label">Ingredients</td>-->
                <!-- <td>{{ $product->ingredients ?? '-' }}</td>-->
                <!--</tr>-->
                <tr>
                  <td class="info-label">Cess</td>
                  <td>{{ $product->cess_percent == 1 ? 'Yes' : 'No' }}</td>
                </tr>
                <tr>
                  <td class="info-label">Created On</td>
                 <td>{{ $product->created_at ?? '-' }}</td>
                </tr>
                <tr>
                  <td class="info-label">Created By</td>
                  <td>Swimming Pool Kukukshetra</td>
                </tr>
              </table>
            </div>

            <!-- Right Table -->
            <div class="table-box">
<!--              <table class="table  mb-0">-->
                <!--<thead>-->
                <!--  <tr>-->
                <!--    <th class="info-label">Nutrition Name</th>-->
                <!--    <th>Nutrition Value</th>-->
                <!--  </tr>-->
                <!--</thead>-->
<!--               <tbody>-->
<!--  @if(!empty($nutritions) && count($nutritions) > 0)-->
<!--    @foreach($nutritions as $nutrition)-->
<!--      <tr>-->
<!--        <td class="info-label">{{ $nutrition->nutrition_name ?? '-' }}</td>-->
<!--        <td>{{ $nutrition->nutrition_value ?? '-' }}</td>-->
<!--      </tr>-->
<!--    @endforeach-->
<!--  @else-->
<!--    <tr>-->
<!--      <td>Data Not Available</td>-->
<!--      <td>-</td>-->
<!--    </tr>-->
<!--  @endif-->



<!--</tbody>-->

              </table>
              <table class="table mb-0">
                <thead>
                  <tr>
                    <th class="info-label">Total Qty</th>
</tr>
</thead>
<tbody>
    <tr>
        <td>
            @php
                $total_opening_qty = 0;
            @endphp

            @foreach ($variants as $index => $variant)
                @php
                    $total_opening_qty += $variant->opening_qty;
                @endphp
            @endforeach

<strong class="text-primary">{{ number_format($total_opening_qty ?? 0,2) }}</strong>

        </td>
</tr>
</tbody>
</table>
            </div>
          </div>
</div>

<div id="productledger" class="tab-content d-none">
 <div class="card">
            <div class="card-body p-0">
              <div class="table-responsive">
                <table
                  class="table table-bordered text-center mb-0 custom-table"
                >
                  <thead class="table-light">
                    <tr>
                      <th>#</th>
                      <th>Name</th>
                      <th>Date</th>
                      <th>Voucher Type</th>
                      <th>Invoice No</th>
                      <th>Price</th>
                      <th>In Qty</th>
                      <th>Out Qty</th>
                      <th>Created By</th>
                      <th>Created On</th>
                      <th>Closing</th>
                    </tr>
                  </thead>
                  <tbody>
                    <tr>
                      <td>1</td>
                      <td>Walk in aryam</td>
                      <td>02/06/2025</td>
                      <td>Sales</td>
                      <td><a href="#" class="tablea">ORD489</a></td>
                      <td>200.00</td>
                      <td>0</td>
                      <td>3</td>
                      <td>Swimming Pool Kurukshetra</td>
                      <td>02/06/2025, 5:25:09 pm</td>
                      <td>-925</td>
                    </tr>
                    <tr>
                      <td>2</td>
                      <td>Walk in ashok</td>
                      <td>02/06/2025</td>
                      <td>Sales</td>
                      <td><a href="#" class="tablea">ORD488</a></td>
                      <td>200.00</td>
                      <td>0</td>
                      <td>2</td>
                      <td>Swimming Pool Kurukshetra</td>
                      <td>02/06/2025, 5:01:03 pm</td>
                      <td>-922</td>
                    </tr>
                    <tr>
                      <td>3</td>
                      <td>Walk in abhinav</td>
                      <td>02/06/2025</td>
                      <td>Sales</td>
                      <td><a href="#" class="tablea">ORD486</a></td>
                      <td>200.00</td>
                      <td>0</td>
                      <td>2</td>
                      <td>Swimming Pool Kurukshetra</td>
                      <td>02/06/2025, 4:21:55 pm</td>
                      <td>-922</td>
                    </tr>
                  </tbody>
                </table>
              </div>
            </div>
          </div>
          <div
            class="p-3 d-flex justify-content-between align-items-center flex-wrap paginationpartstock"
          >
            <small>Showing 1 to 10 of 348 entries</small>
            <nav aria-label="Page navigation">
              <ul class="pagination pagination-sm mb-0">
                <!-- Previous Arrow -->
                <li class="page-item disabled">
                  <a
                    class="page-link"
                    href="#"
                    tabindex="-1"
                    aria-disabled="true"
                    >‹</a
                  >
                </li>

                <!-- Page Numbers -->
                <li class="page-item active">
                  <a class="page-link bg-primary-custom" href="#">1</a>
                </li>
                <li class="page-item">
                  <a class="page-link furtherlink" href="#">2</a>
                </li>
                <li class="page-item">
                  <a class="page-link furtherlink" href="#">3</a>
                </li>
                <li class="page-item">
                  <a class="page-link furtherlink" href="#">4</a>
                </li>
                <li class="page-item">
                  <a class="page-link furtherlink" href="#">5</a>
                </li>

                <!-- Ellipsis -->
                <li class="page-item disabled">
                  <a class="page-link" href="#">...</a>
                </li>

                <!-- Last Page -->
                <li class="page-item">
                  <a class="page-link furtherlink" href="#">35</a>
                </li>

                <!-- Next Arrow -->
                <li class="page-item">
                  <a class="page-link" href="#">›</a>
                </li>
              </ul>
            </nav>
          </div>
</div>

<div id="variantdetails" class="tab-content">
    <div class="table-responsive variant-table mb-4">
        <table class="table table-bordered table-sm align-middle mb-0">
            <thead class="text-center">
                <tr>
                    <th></th>
                    <th></th>
                    <th></th>
                    <th></th>
                    <th></th>
                    <th></th>
                    <th colspan="3" class="bg-secondary gentableth">Selling</th>
                    <th class="bg-secondary gentableth">Membership</th>
                    <th></th>
                </tr>
                <tr class="small">
                    <th style="width:42px;"></th>
                    <th>Variant</th>
                    <th>Item Code / Barcode</th>
                    <th>Purchase Price</th>
                    <th>Landing Cost</th>
                    <th>MRP</th>
                    <th>Discount</th>
                    <th>Selling Price</th>
                    <th>Margin</th>
                    <th>Membership Price</th>
                    <th>Minimum Qty</th>
                    <th>Batch Price</th>
                </tr>
            </thead>

            <tbody>
            @foreach($variants as $variant)
                <tr>
                    <td><img src="{{ $variant->image ?? 'https://via.placeholder.com/30' }}" class="bg-light rounded" width="30" height="30"></td>
                    <td>{{ $variant->variant }}</td>
                    <td>{{ $variant->item_code }}</td>
                    <td>{{ number_format($variant->purchase_price, 2) }}</td>
                    <td>{{ number_format($variant->landing_cost, 2) }}</td>
                    <td>{{ number_format($variant->mrp, 2) }}</td>
                    <td>₹0.0</td>
                    <td>{{ number_format($variant->selling_price, 2) }}</td>
                    <td>₹{{ number_format($variant->selling_margin, 2) }}</td>
                    <td>{{ number_format($variant->membership_margin, 2) }}</td>
                    <td>{{ $variant->minimum_qty }}</td>
                    <td>
                        <button class="btn btn-primary btn-sm toggle-batch-btn">
                            Batch <i class="bi bi-caret-down-fill ms-1"></i>
                        </button>
                    </td>
                </tr>

                <tr class="batch-row" style="display: none;">
                    <td colspan="13">
                        @if(!empty($variant->batches) && count($variant->batches))
    
                        <table class="table table-bordered table-sm mb-0 text-center">
                            <thead class="table-light">
                                <tr>
                                    <th>#</th>
                                    <th>Created Date</th>
                                    <th>Batch Details</th>
                                    <th>Purchase Price</th>
                                    <th>Landing Cost</th>
                                    <th>MRP</th>
                                    <th>Discount</th>
                                    <th>Selling Price</th>
                                    <th>Normal Margin</th>
                                    <th>Normal Selling Price</th>
                                    <th>Membership Margin</th>
                                    <th>Membership Selling Price</th>
                                    <th>Margin</th>
                                    <th>Qty</th>
                                    <th>Batch Disable</th>
                                </tr>
                            </thead>
                            <tbody>
                                 
                                @foreach($variant->batches as $batch)
                                <tr>
                                    <td>{{ $loop->iteration }}</td>
                                    <td>{{ \Carbon\Carbon::parse($batch->created_at)->format('M d, Y h:i:s A') }}</td>
                                    <td>{{ $batch->batch_no ?? 'N/A' }}</td>
                                    <td>{{ number_format($batch->purchase_price, 2) }}</td>
                                    <td>{{ number_format($batch->landing_cost, 2) }}</td>
                                    <td>
<input type="text" class="form-control form-control-sm border-pri batch-mrp-input"
    value="{{ $batch->mrp }}"
    data-batch-id="{{ $variant->id }}"
    data-discount="{{ $batch->discount }}"
    data-type="mrp" />
                                        </td>
                                    <td>₹{{ number_format($batch->discount, 2) }}</td>
                                    <td>
<input type="text" class="form-control form-control-sm batch-selling-input"
    value="{{ $batch->selling_price }}"
    data-batch-id="{{ $variant->id }}"
    data-type="selling" />
                                        </td>
                                    <td>₹{{ number_format($batch->normal_margin, 2) }}</td>
                                    <td>{{ number_format($batch->normal_selling_price, 2) }}</td>
                                    <td>₹{{ number_format($batch->membership_margin, 2) }}</td>
                                    <td>{{ number_format($batch->membership_selling_price, 2) }}</td>
                                    <td>₹{{ number_format($batch->margin, 2) }}</td>
                                    <td>{{ $batch->qty }}</td>
                                    <td><input type="checkbox" class="form-check-input" {{ $batch->is_disabled ? 'checked' : '' }}></td>
                                </tr>
                                @endforeach
                            </tbody>
                        </table>
                        @else
                            <div class="text-center text-muted">No batch data available.</div>
                        @endif
                    </td>
                </tr>
            @endforeach
            </tbody>
        </table>
    </div>
</div>

<div id="multibarcode" class="tab-content d-none">
  <table class="table table-bordered mb-0">
    <thead class="bg-light text-dark">
      <tr>
        <th class="col-num" style="width: 8px;">#</th>
        <th colspan="4">Variant</th>
      </tr>
    </thead>
    <tbody>
      @foreach($variants as $index => $variant)
        <!-- Row showing Variant Name -->
        <tr>
          <td>{{ $index + 1 }}</td>
          <td colspan="4" class="multibar">
           {{$product->product_name}} - {{ $variant->variant }}
          </td>
        </tr>

        <!-- Row with Input Field + Add Button -->
        <tr class="align-middle">
          <td>
             </td>
          <td class="col-labels">
            <div class="d-flex justify-content-between">
                <table class="table table-sm table-bordered mb-0">
                    <thead>
                        <tr>
                            <th>ItemCode</th>
                            <th>Action</th>
                        </tr>
                    </thead>
                    <tbody>
                        <tr>
                            <td>{{ $variant->item_code ?? '' }}</td>
                            <td></td>
                        </tr>
                        @foreach($itemcode as $item_code)
                            @if($item_code->product_variant_id == $variant->id)
                            <tr>
                                <td>{{$item_code->itemcode}}</td>
                                <td><button type="submit" class="btn btn-sm btn-outline-danger" id="{{ $item_code->id }}" onclick="DeleteItemcode(this.id)"><i class="bi bi-trash"></i></button></td></td>
                            </tr>
                            @endif
                         @endforeach
                    </tbody>
              </table>
            </div>
          </td>
          
         <td class="col-input">
        <form class="add_itemcode">
             @csrf
            <input type="text"  class="form-control barcodes" placeholder="ItemCode"  name="barcodes">
            <input type="hidden" value="{{ $variant->id }}" name="product_variant_id" class="product_variant_id">
            <input type="hidden" value="{{ $variant->product_id }}" name="product_id" class="product_id">
            <input type="hidden" value="{{ $variant->p_uid }}" name="product_unique_id" class="product_unique_id">
        </td>
          <td class="col-add">
            <button type="submit" class="btn btn-primary btn-sm w-50">Add</button>
            </form>
          </td>
           
        </tr>
       
      @endforeach
    </tbody>
  </table>
</div>


<div id="stockdetails" class="tab-content d-none">
  <div class="container">
    <div class="row col-6">
      <div class="col-md-6">
        <div class="mb-3">
          <label for="selectLocation" class="form-label mb-1">Select Location</label>
          <select class="form-select py-0" id="selectLocation" aria-label="Select Location" disabled>
            <option selected value="Swimming Pool Karnal">Swimming Pool Karnal</option>
          </select>
        </div>
      </div>
      <div class="col-md-6">
        <div class="mb-3">
          <label for="productVariant" class="form-label mb-1">Product Variant</label>
          <input type="text" class="form-control py-0" id="productVariant" placeholder="Search Variant">
        </div>
      </div>
    </div>
  </div>

  <div class="card">
    <div class="card-body p-0">
      <div class="table-responsive">
        <table class="table table-bordered text-center mb-0 custom-table" id="stockTable">
          <thead class="table-light">
            <tr>
              <th>#</th>
              <th>Item Code</th>
              <th>Variant Name</th>
              <th>Location</th>
              <th>Available Quantity</th>
            </tr>
          </thead>
          <tbody>
            @foreach ($variants as $index => $variant)
              <tr>
                <td>{{ $index + 1 }}</td>
                <td>{{ $variant->item_code }}</td>
                <td>{{ $variant->variant }}</td>
                <td>Swimming Pool Karnal</td>
                <td>{{ number_format($variant->opening_qty ?? 0, 2) }}</td>
              </tr>
            @endforeach
          </tbody>
        </table>
      </div>
    </div>
  </div>
    
  <div class="p-3 d-flex justify-content-between align-items-center flex-wrap paginationpartstock">
    <small>Showing 1 to {{ count($variants) }} of {{ count($variants) }} entries</small>
    <nav aria-label="Page navigation">
      <ul class="pagination pagination-sm mb-0">
        <li class="page-item disabled">
          <a class="page-link" href="#" tabindex="-1" aria-disabled="true">‹</a>
        </li>
        <li class="page-item active">
          <a class="page-link bg-primary-custom" href="#">1</a>
        </li>
        <li class="page-item">
          <a class="page-link" href="#">›</a>
        </li>
      </ul>
    </nav>
  </div>
</div>


                        </div>
                    </div>
                </div>
            </div>
        </div>





    </div>
    </div>
</body>

@include('includes.footer_script')
<script src="{{ asset('js/caragory-brans.js') }}"></script>
<script>
document.addEventListener("DOMContentLoaded", function () {
  // ========== TAB FUNCTION ==========
  const defaultTabId = 'productdetails';
  const defaultTab = document.querySelector(`.tableagen[onclick*="${defaultTabId}"]`);
  if (defaultTab) {
    showTab(defaultTabId, defaultTab);
  }


  // ========== TOGGLE BATCH ROWS ==========
  const buttons = document.querySelectorAll('.toggle-batch-btn');
  const rows = document.querySelectorAll('.batch-row');
  buttons.forEach((btn, i) => {
    btn.addEventListener('click', () => {
      const batch = rows[i];
      batch.style.display = batch.style.display === 'table-row' ? 'none' : 'table-row';
    });
  });
});

// REUSABLE TAB FUNCTION
function showTab(tabId, clickedLink = null) {
  // Hide all tabs
  document.querySelectorAll('.tab-content').forEach(tab => {
    tab.classList.add('d-none');
  });

  // Show selected tab
  const activeContent = document.getElementById(tabId);
  if (activeContent) activeContent.classList.remove('d-none');

  // Remove active class from all links
  document.querySelectorAll('.tableagen').forEach(link => {
    link.classList.remove('active');
  });

  // Add active class to clicked link
  if (clickedLink) {
    clickedLink.classList.add('active');
  }
}

$(document).on('submit', '.add_itemcode', function(e) {
    e.preventDefault();

    let form = $(this); 
    let barcodes = form.find('.barcodes').val();
    let product_variant_id = form.find('.product_variant_id').val();
    let product_id = form.find('.product_id').val();
    let product_unique_id = form.find('.product_unique_id').val();
        
    $.ajax({
        url: "{{ route('add_variant_itemcode') }}",
        method:"POST",
        data: {
            _token: '{{ csrf_token() }}',  
            product_variant_id: product_variant_id,
            product_id: product_id,
            product_unique_id: product_unique_id,
            barcodes: barcodes
        },
        success: function(response) {
           
          window.location.reload();
          
        },
        error: function(xhr) {
            console.error(xhr.responseText);
        }
    });
});

function DeleteItemcode(itemid) {
  Swal.fire({
    title: 'Are you sure?',
    text: 'You won’t be able to revert this!',
    icon: 'warning',
    width: 340, 
    showCancelButton: true,
    confirmButtonColor: 'rgb(40, 167, 69)',
    cancelButtonColor: '#d33',
    confirmButtonText: 'Yes, delete it!',
    cancelButtonText: 'Cancel',
    customClass: {
       popup: 'custom-swal-popup',
        title: 'custom-swal-title',
        content: 'custom-swal-content',
        confirmButton: 'custom-swal-confirm-btn',
        cancelButton: 'custom-swal-cancel-btn',
        footer: 'custom-swal-footer'
    }
  }).then((result) => {
    if (result.isConfirmed) {
      $.ajax({
        url: "{{ route('delete_variant_itemcode') }}",
        method:"POST",
        data: {
            _token: '{{ csrf_token() }}',  
            id: itemid
        },
        success: function(response) {
          
          window.location.reload();
          
        },
        error: function(xhr) {
            Swal.fire('Error', 'Something went wrong!', 'error');
        console.error(err);
        }
    });
    }
  });
}
</script>

<script>
$(document).ready(function () {
  // Recalculate selling price when MRP changes
  $(document).on('input', '.batch-mrp-input', function () {
    const mrpInput = $(this);
    const variantId = mrpInput.data('batch-id');
    const discount = parseFloat(mrpInput.data('discount')) || 0;
    const mrp = parseFloat(mrpInput.val()) || 0;
    const selling = mrp - discount;

    // Update related selling price field
    const sellingInput = $(`.batch-selling-input[data-batch-id="${variantId}"]`);
    sellingInput.val(selling.toFixed(2));
  });

  // Submit on Enter key
  $(document).on('keypress', '.batch-mrp-input, .batch-selling-input', function (e) {
    if (e.which === 13) { // Enter key
      e.preventDefault();

      const input = $(this);
      const variantId = input.data('batch-id');

      const newMrp = parseFloat($(`.batch-mrp-input[data-batch-id="${variantId}"]`).val()) || 0;
      const newSelling = parseFloat($(`.batch-selling-input[data-batch-id="${variantId}"]`).val()) || 0;

      $.ajax({
        url: '{{ route("update_variant_price") }}',
        method: 'POST',
        data: {
          _token: '{{ csrf_token() }}',
          variant_id: variantId,
          mrp: newMrp,
          selling_price: newSelling
        },
        success: function (response) {
          console.log("Updated successfully");
          // Optionally show toast or reload
        },
        error: function (xhr) {
          console.error("Update failed", xhr.responseText);
          alert("Failed to update. Check console.");
        }
      });
    }
  });
});
</script>

</html>