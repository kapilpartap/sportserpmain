<!DOCTYPE html>
<html lang="en">

<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Contact Address</title>
  @include('includes.header_script')
  <link rel="stylesheet" href="{{ asset('css/style.css') }}">
  <!-- <link rel="stylesheet" href="menu.css"> -->
</head>

<style>
  p {
    margin-bottom: 0;
  }

  .bg-group {
    background: #e6e6e6;
  }

  .variant-table td:first-child,
  .variant-table th:first-child {
    width: 42px;
  }

  .table th{
    font-size: 12px;
    /* display: flex; */
    align-items: flex-end;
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
                  <a href="contactaddressdetails.html" class="tableagen">Address Ledger</a>
                  <a href="contactinvoice.html">Invoice</a>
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

              <div class="table-responsive mb-4">
                <div class="w-100 row justify-content-start">
                    <div class="col-sm-6 col-md-5 col-lg-4 ms-3 p-0">
                        <div class="border rounded overflow-hidden"> <table class="table table-bordered mb-0">
                                <thead>
                                    <tr>
                                        <td colspan="2" class="text-start bg-light fw-bold text-dark py-2 px-2 rounded-top">
                                            Default Address
                                        </td>
                                    </tr>
                                </thead>
                                <tbody>
                                    <tr>
                                        <td class="text-start fw-medium">First Name</td>
                                        <td class="text-start">Walk in RISHIKA</td>
                                    </tr>
                                    <tr>
                                        <td class="text-start fw-medium">Last Name</td>
                                        <td class="text-start"></td>
                                    </tr>
                                    <tr>
                                        <td class="text-start fw-medium">Company Name</td>
                                        <td class="text-start"></td>
                                    </tr>
                                    <tr>
                                        <td class="text-start fw-medium">Mobile No.</td>
                                        <td class="text-start">+91-9086514621</td>
                                    </tr>
                                    <tr>
                                        <td class="text-start fw-medium">Email</td>
                                        <td class="text-start">Email is Not Provided</td>
                                    </tr>
                                    <tr>
                                        <td class="text-start fw-medium">GST Type</td>
                                        <td class="text-start">UnRegistered</td>
                                    </tr>
                                    <tr>
                                        <td class="text-start fw-medium">GSTIN</td>
                                        <td class="text-start">N/A</td>
                                    </tr>
                                    <tr>
                                        <td class="text-start fw-medium">Address Line 1</td>
                                        <td class="text-start"></td>
                                    </tr>
                                    <tr>
                                        <td class="text-start fw-medium">Address Line 2</td>
                                        <td class="text-start"></td>
                                    </tr>
                                    <tr>
                                        <td class="text-start fw-medium">Country</td>
                                        <td class="text-start">India</td>
                                    </tr>
                                    <tr>
                                        <td class="text-start fw-medium">State</td>
                                        <td class="text-start">Haryana</td>
                                    </tr>
                                    <tr>
                                        <td class="text-start fw-medium">City</td>
                                        <td class="text-start">Kurukshetra</td>
                                    </tr>
                                    <tr>
                                        <td class="text-start fw-medium">ZIP/Postal Code</td>
                                        <td class="text-start"></td>
                                    </tr>
                                </tbody>
                            </table>
                        </div> </div>
                </div>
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

<script>
  document.addEventListener('DOMContentLoaded', () => {
    const buttons = document.querySelectorAll('.toggle-batch-btn');
    const rows = document.querySelectorAll('.batch-row');
    buttons.forEach((btn, i) => {
      btn.addEventListener('click', () => {
        const batch = rows[i];
        batch.style.display = batch.style.display === 'table-row' ? 'none' : 'table-row';
      });
    });
  });
</script>

</html>