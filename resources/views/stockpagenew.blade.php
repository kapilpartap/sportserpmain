<!DOCTYPE html>
<html lang="en">

<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Stock Page New</title> 
  
  @include('includes.header_script')
  <link rel="stylesheet" href="{{ asset('css/style.css') }}">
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
              <span class="text-blue fw-medium">New bill OF Materials</span>
              <div class="divider"></div>
              <img src={{asset ('images/home_icon.png') }}alt="" class="pb-1">
            </div>
            <div class="custom-wrapper ">
              <div class="container p-0">
                <!-- Bootstrap CSS + Icons -->
                <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
                <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css"
                  rel="stylesheet">

                <div class="container w-100 p-0">
                  <div class="p-0 rounded-3" style="background-color: #f8f9fc;">
                    <div class="row g-3 align-items-center">

                      <!-- From Location -->
                      <div class="col-md-3">
                        <label class="form-label">From Location</label>
                        <select class="form-select">
                          <option selected>Swimming Pool Kurukshetra - nspswimmingpool@...</option>
                        </select>
                      </div>

                      <!-- To Location -->
                      <div class="col-md-3">
                        <label class="form-label">To Location <span class="text-danger">*</span></label>
                        <select class="form-select">
                          <option selected>To Location</option>
                        </select>
                      </div>

                      <!-- Transfer Date -->
                      <div class="col-md-2">
                        <label class="form-label">Transfer Date <span class="text-danger">*</span></label>
                        <div class="input-group">
                          <input type="text" class="form-control" value="25/06/2025" id="transferDate" />
                          <span class="input-group-text" id="transfer_date_icon" style="cursor: pointer;">
                            <i class="bi bi-calendar3"></i>
                          </span>
                        </div>
                      </div>

                      <!-- Transfer No. -->
                      <div class="col-md-4">
                        <label class="form-label">Transfer No. <span class="text-danger">*</span></label>
                        <div class="d-flex gap-2">
                          <input type="text" class="form-control" value="STF" style="max-width: 80px;">
                          <input type="text" class="form-control" value="1">
                        </div>
                      </div>

                      <!-- Focus On -->
                      <div class="col-md-3">
                        <label class="form-label">Focus On</label>
                        <select class="form-select">
                          <option selected>Item Code</option>
                        </select>
                      </div>

                    </div>

                  </div>
                </div>

              </div>
            </div>

            <div class="custom-wrapper mt-4 ">
              <!-- Tabs -->
              <div class="tabs d-flex justify-content-between">
                <div class="col-12 col-md d-flex flex-wrap align-items-center custom-tabs mb-2 mb-md-0">
                  <a href="guestentrymultibarcode.html" class="tableagen">Product Details</a>
                  <a href="guestentrymultibarcode.html">Shipping Details</a>
                </div>
                <a href="" class="bg-primary p-2 rounded text-white px-3 text-decoration-none">Upload Products</a>
              </div>
              <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">

              <div class="container-fluid pt-3 border-top mt-3">
                <div class="row g-2">
                  <div class="col-md-3">
                    <label class="form-label">Shipping Type</label>
                    <select class="form-select">
                      <option>Delivery</option>
                    </select>
                  </div>
                  <div class="col-md-3">
                    <label class="form-label">Shipping Date</label>
                    <input type="date" class="form-control" value="2025-06-25">
                  </div>
                  <div class="col-md-3">
                    <label class="form-label">Reference No.</label>
                    <input type="text" class="form-control" placeholder="Reference No">
                  </div>
                  <div class="col-md-3">
                    <label class="form-label">Transport Date</label>
                    <input type="date" class="form-control" value="2025-06-25">
                  </div>
                  <div class="col-md-3">
                    <label class="form-label">Mode of Transport</label>
                    <input type="text" class="form-control" placeholder="Mode of Transport">
                  </div>
                  <div class="col-md-3">
                    <label class="form-label">Transporter Name</label>
                    <select class="form-select">
                      <option>Select Transporter Name</option>
                    </select>
                  </div>
                  <div class="col-md-3">
                    <label class="form-label">Vehicle No.</label>
                    <input type="text" class="form-control" placeholder="Vehicle No">
                  </div>
                  <div class="col-md-3">
                    <label class="form-label">Weight</label>
                    <input type="text" class="form-control" placeholder="Weight">
                  </div>
                </div>
              </div>


            </div>



            <div class="custom-wrapper px-3 py-3 bg-white rounded-3 my-3 mb-5  ">
              <div class="row g-0">
                <!-- Note and Additional Charges Section -->
                <div class="col-md-9 p-0 pe-3">
                  <div class="border rounded p-3 bg-white">
                    <div class="mb-2 text-primary fw-semibold" style="cursor: pointer;">
                      <i class="bi bi-plus-circle"></i> Add Additional Charges
                    </div>
                    <label class="form-label">Note</label>
                    <textarea class="form-control" rows="3" maxlength="200"
                      placeholder="Enter a note (max 200 characters)"></textarea>
                    <small class="text-muted d-block mt-1">0/200 characters</small>
                  </div>
                </div>

                <!-- Summary Section -->
                <div class="col-md-3 p-0">
                  <div class="border rounded bg-light p-3">
                    <div class="d-flex align-items-center mb-2">
                      <div class="me-auto fw-semibold">Flat Discount</div>
                      <input type="number" class="form-control form-control-sm w-50 me-1" value="0">
                      <button class="btn btn-sm btn-primary px-2">%</button>
                    </div>
                    <div class="d-flex justify-content-between py-1">
                      <span>Total Amount</span>
                      <span>0</span>
                    </div>
                    <div class="d-flex justify-content-between py-1">
                      <span>Discount Amount</span>
                      <span>0</span>
                    </div>
                    <div class="d-flex justify-content-between py-1">
                      <span>Gross Amount</span>
                      <span>0</span>
                    </div>
                    <div class="d-flex justify-content-between py-1">
                      <span class="text-primary">Tax Amount</span>
                      <span>0</span>
                    </div>
                    <div class="d-flex justify-content-between py-1">
                      <span class="text-primary">Roundoff</span>
                      <span>0.0</span>
                    </div>
                    <hr class="my-2">
                    <div class="d-flex justify-content-between fw-bold fs-5">
                      <span>Net Amount</span>
                      <span>0</span>
                    </div>
                  </div>
                </div>
              </div>
            </div>

            


          </div>

          <div class="container-fluid bg-dark py-2 px-3 border mt-2 " style="margin:-1px">
            <div class="d-flex flex-wrap justify-content-between align-items-center">

                <!-- Cancel & Clear -->
                <div class="d-flex gap-2 mb-2 mb-lg-0">
                    <button type="button"
                        class="btn btn-danger btn-sm btn-responsive">Cancel</button>
                    <button type="button"
                        class="btn btn-warning text-white btn-sm btn-responsive">Clear</button>
                </div>

                <!-- Save & Print -->
                <div class="mb-2 mb-lg-0">
                    <button type="button" class="btn btn-success btn-sm btn-responsive">Save & Print
                        Preview</button>
                </div>

                <!-- markedSave buttons -->
                <div class="d-flex flex-wrap gap-2 justify-content-end">
                    <button class="btn btn-primary btn-sm btn-responsive" onclick="submit_form()">Save</button>
                   
                    <button type="button" class="btn btn-primary btn-sm btn-responsive">Save & Create
                        New</button>
                    <button type="button" class="btn btn-primary btn-sm btn-responsive">Save & Create
                        New Invoice</button>
                </div>

            </div>
            


        </div>
        </div>
      </div>





    </div>
  </div>

  <script>
    function toggleFilters() {
      document.getElementById("filterSection").classList.toggle("d-none");
    }
  </script>


@include('includes.footer_script')
</body>

<script>
  $(function () {
    $('#transferDate').daterangepicker({
      singleDatePicker: true,
      locale: { format: 'DD/MM/YYYY' }
    });

    $('#transfer_date_icon').on('click', function () {
      $('#transferDate').trigger('click');
    });
  });
</script>



</html>