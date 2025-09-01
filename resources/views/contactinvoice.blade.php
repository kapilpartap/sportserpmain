<!DOCTYPE html>
<html lang="en">

<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Contact Invoice</title>
 @include('includes.header_script')
 <link rel="stylesheet" href="{{ asset('css/style.css') }}">
</head>

<style>
  p{
    margin-bottom: 0;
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
          <span class="text-black fs-5 fw-medium">Walk in Rishika</span>
          <div class="divider"></div>
          <i class="bi bi-house fs-5 text-dark"></i>
        </div>
            <div class="custom-wrapper">
              <div class="row">
  <!-- Tabs -->
  <div class="col-12 col-md d-flex flex-wrap align-items-center custom-tabs mb-2 mb-md-0">
   <a href="contactdetails.html">General Details</a>
                  <a href="contactaddressdetails.html" >Address Ledger</a>
                  <a href="contactinvoice.html" class="tableagen">Invoice</a>
                  <a href="">Credit Note</a>
                  <a href="">Recipt</a>
                  <a href="">Payment</a>
  </div>

  <!-- Action Icons -->
  <div class="col-12 col-md-auto d-flex justify-content-md-end gap-2 tab-icons">
    <button class="btn btn-outline-primary btn-sm">
      <i class="bi bi-bar-chart"></i>
    </button>
    <button class="btn btn-outline-info btn-sm bg-primary-custom">
      <i class="bi bi-pencil-square"></i>
    </button>
    <button class="btn btn-outline-danger btn-sm trash text-white">
      <i class="bi bi-trash"></i>
    </button>
  </div>
</div>

          <div class="tab-line mb-3"></div>

       <div class="card">
  <div class="card-body p-0">
    <div class="table-responsive">
      <table class="table table-bordered text-center mb-0 custom-table">
        <thead class="table-light">
          <tr>
            <th>#</th>
            <th>Invoice No.</th>
            <th>Date</th>
            <th>Total Amount</th>
            <th>Paid Amount</th>
            <th>Due Amount</th>
            <th>Feedback</th>
            <th>Branch Name</th>
            <th>Created By</th>
            <th>Action</th>
          </tr>
        </thead>
        <tbody>
          <tr>
            <td>1</td>
            <td><a href="#" class="tablea text-primary">ORD1256</a></td>
            <td>17/06/2025</td>
            <td>200.00</td>
            <td>200.00</td>
            <td>0.00</td>
            <td>-</td>
            <td>Swimming Pool Kurukshetra</td>
            <td>Swimming Pool Kurukshetra</td>
            <td>1</td>
          </tr>
        </tbody>
      </table>
    </div>
  </div>
</div>
<div
            class="p-3 d-flex justify-content-between align-items-center flex-wrap paginationpartstock"
          >
            <small>Showing 1 to 10 of 697 entries</small>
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
                

               

                <!-- Next Arrow -->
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
  @include('includes.footer_script')
</body>


</html>