<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>POS Settings</title>
   @include('includes.header_script')
<link rel="stylesheet" href="{{ asset('css/style.css') }}">

  
  <style>
    body {
      background-color: #f8f9fa;
      font-family: 'Segoe UI', sans-serif;
    }
    .card-header {
      font-size: 1.1rem;
    }
    .form-check-label {
      font-size: 0.95rem;
    }
    .form-switch .form-check-input {
      cursor: pointer;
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
        <div class="container-fluid">
          <div class="heading_container d-flex justify-content-start align-items-center">
            <h1 class="fs-5 text-black mt-2 ">POS Settings |  <i class="bi bi-house fs-5 text-dark"></i>
            </h1>
          </div>
          <div class="card_container p-1 row ">
  <form id="posSettingsForm">
    
    <!-- BASIC SETTINGS -->
    <div class="card mb-4 shadow-sm">
      <div class="card-header bg-primary text-white fw-semibold">Basic Settings</div>
      <div class="card-body">
        <div class="row g-4">
          <!-- Toggle -->
          <div class="col-md-4">
            <div class="form-check form-switch">
              <input class="form-check-input" type="checkbox" id="change_discount">
              <label class="form-check-label fw-medium" for="change_discount">Allow User to Change Discount of Product</label>
            </div>
          </div>
          <div class="col-md-4">
            <div class="form-check form-switch">
              <input class="form-check-input" type="checkbox" id="bxgy_product">
              <label class="form-check-label fw-medium" for="bxgy_product">BXGY – Free Product Set</label>
            </div>
          </div>
          <div class="col-md-4">
            <div class="form-check form-switch">
              <input class="form-check-input" type="checkbox" id="change_mrp">
              <label class="form-check-label fw-medium" for="change_mrp">Allow User to Change MRP of Product</label>
            </div>
          </div>
          <!-- More -->
          <div class="col-md-4">
            <div class="form-check form-switch">
              <input class="form-check-input" type="checkbox" id="accept_exchange">
              <label class="form-check-label fw-medium" for="accept_exchange">Allow User to Accept Exchange of Product</label>
            </div>
          </div>
          <div class="col-md-4">
            <div class="form-check form-switch">
              <input class="form-check-input" type="checkbox" id="send_otp_advance">
              <label class="form-check-label fw-medium" for="start_pos">Start POS with</label>
            </div>
          </div>
              <div class="col-md-4">
            <div class="form-check form-switch">
              <input class="form-check-input" type="checkbox" id="tender_cash_print">
              <label class="form-check-label fw-medium" for="tender_cash_print">Tender Model on Cash & Print</label>
            </div>
          </div>
          <div class="col-md-4">
            <div class="form-check form-switch">
              <input class="form-check-input" type="checkbox" id="voice_after_billing">
              <label class="form-check-label fw-medium" for="voice_after_billing">Voice Message After Billing</label>
            </div>
          </div>
          <div class="col-md-4">
            <div class="form-check form-switch">
              <input class="form-check-input" type="checkbox" id="allow_send_otp">
              <label class="form-check-label fw-medium" for="allow_send_otp">Allow Send OTP For Advance Payment</label>
            </div>
          </div>
        </div>
      </div>
    </div>

    <!-- ADVANCED SETTINGS -->
    <div class="card mb-4 shadow-sm">
      <div class="card-header bg-success text-white fw-semibold">Advanced Settings</div>
      <div class="card-body">
        <div class="row g-4">
          <div class="col-md-3">
            <div class="form-check form-switch">
              <input class="form-check-input" type="checkbox" id="sales_man">
              <label class="form-check-label fw-medium" for="sales_man">SalesMan</label>
            </div>
          </div>
          <div class="col-md-3">
            <div class="form-check form-switch">
              <input class="form-check-input" type="checkbox" id="qty">
              <label class="form-check-label fw-medium" for="qty">Qty</label>
            </div>
          </div>
           <div class="col-md-3">
            <div class="form-check form-switch">
              <input class="form-check-input" type="checkbox" id="mrp">
              <label class="form-check-label fw-medium" for="mrp">MRP</label>
            </div>
          </div>
          <div class="col-md-3">
            <div class="form-check form-switch">
              <input class="form-check-input" type="checkbox" id="tax_amount">
              <label class="form-check-label fw-medium" for="tax_amount">TaxAmount</label>
            </div>
          </div>
        </div>
        <hr>
        <div class="row g-4">
          <div class="col-md-3">
            <div class="form-check form-switch">
              <input class="form-check-input" type="checkbox" id="additional_charge">
              <label class="form-check-label fw-medium" for="additional_charge">AdditionalCharge</label>
            </div>
          </div>
          <div class="col-md-3">
            <div class="form-check form-switch">
              <input class="form-check-input" type="checkbox" id="flat_discount">
              <label class="form-check-label fw-medium" for="flat_discount">FlatDiscount</label>
            </div>
          </div>
           <div class="col-md-3">
            <div class="form-check form-switch">
              <input class="form-check-input" type="checkbox" id="roundoff">
              <label class="form-check-label fw-medium" for="roundoff">RoundOff</label>
            </div>
          </div>
          <div class="col-md-3">
            <div class="form-check form-switch">
              <input class="form-check-input" type="checkbox" id="multipay">
              <label class="form-check-label fw-medium" for="multipay">Multipay</label>
            </div>
          </div>
  </div>
          <hr>
           <div class="row g-4">
          <div class="col-md-3">
            <div class="form-check form-switch">
              <input class="form-check-input" type="checkbox" id="redeemcredit">
              <label class="form-check-label fw-medium" for="redeemcredit">RedeemCredit</label>
            </div>
          </div>
          <div class="col-md-3">
            <div class="form-check form-switch">
              <input class="form-check-input" type="checkbox" id="upi">
              <label class="form-check-label fw-medium" for="upi">UPI</label>
            </div>
          </div>
           <div class="col-md-3">
            <div class="form-check form-switch">
              <input class="form-check-input" type="checkbox" id="card">
              <label class="form-check-label fw-medium" for="card">Card</label>
            </div>
          </div>
          <div class="col-md-3">
            <div class="form-check form-switch">
              <input class="form-check-input" type="checkbox" id="cash">
              <label class="form-check-label fw-medium" for="cash">Cash</label>
            </div>
          </div>
        </div>
        <hr>
         <div class="row g-4">
          <div class="col-md-3">
            <div class="form-check form-switch">
              <input class="form-check-input" type="checkbox" id="applycoupon">
              <label class="form-check-label fw-medium" for="applycoupon">ApplyCoupon</label>
            </div>
          </div>
          <div class="col-md-3">
            <div class="form-check form-switch">
              <input class="form-check-input" type="checkbox" id="paylater">
              <label class="form-check-label fw-medium" for="paylater">PayLater</label>
            </div>
          </div>
           <div class="col-md-3">
            <div class="form-check form-switch">
              <input class="form-check-input" type="checkbox" id="hold&print">
              <label class="form-check-label fw-medium" for="hold&print">Hold&Print</label>
            </div>
          </div>
          <div class="col-md-3">
            <div class="form-check form-switch">
              <input class="form-check-input" type="checkbox" id="upi&print">
              <label class="form-check-label fw-medium" for="upi&print">UPI&Print</label>
            </div>
          </div>
        </div>
        <hr>
         <div class="row g-4">
          <div class="col-md-3">
            <div class="form-check form-switch">
              <input class="form-check-input" type="checkbox" id="card&print">
              <label class="form-check-label fw-medium" for="card&print">Card&Print</label>
            </div>
          </div>
          <div class="col-md-3">
            <div class="form-check form-switch">
              <input class="form-check-input" type="checkbox" id="cash&print">
              <label class="form-check-label fw-medium" for="cash&print">Cash&Print</label>
            </div>
          </div>
           <div class="col-md-3">
            <div class="form-check form-switch">
              <input class="form-check-input" type="checkbox" id="holdbill">
              <label class="form-check-label fw-medium" for="holdbill">HoldBill</label>
            </div>
          </div>
          <div class="col-md-3">
            <div class="form-check form-switch">
              <input class="form-check-input" type="checkbox" id="reedemloyalty">
              <label class="form-check-label fw-medium" for="reedemloyalty">ReedemLoyalty</label>
            </div>
          </div>
        </div>
        <hr>
         <div class="row g-4">
          <div class="col-md-3">
            <div class="form-check form-switch">
              <input class="form-check-input" type="checkbox" id="addpayment">
              <label class="form-check-label fw-medium" for="addpayment">AddPayment</label>
            </div>
          </div>
          <div class="col-md-3">
            <div class="form-check form-switch">
              <input class="form-check-input" type="checkbox" id="creditnote">
              <label class="form-check-label fw-medium" for="creditnote">CreditNote</label>
            </div>
          </div>
           <div class="col-md-3">
            <div class="form-check form-switch">
              <input class="form-check-input" type="checkbox" id="orders">
              <label class="form-check-label fw-medium" for="orders">Orders</label>
            </div>
          </div>
          <div class="col-md-3">
            <div class="form-check form-switch">
              <input class="form-check-input" type="checkbox" id="customerdetails">
              <label class="form-check-label fw-medium" for="customerdetails">CustomerDetails</label>
            </div>
          </div>
        </div>
        <hr>
         <div class="row g-4">
          <div class="col-md-3">
            <div class="form-check form-switch">
              <input class="form-check-input" type="checkbox" id="additionaldiscount">
              <label class="form-check-label fw-medium" for="additionaldiscount">AdditionalDiscount</label>
            </div>
          </div>
          <div class="col-md-3">
            <div class="form-check form-switch">
              <input class="form-check-input" type="checkbox" id="billdiscount">
              <label class="form-check-label fw-medium" for="billdiscount">BillDiscount</label>
            </div>
          </div>
           <div class="col-md-3">
            <div class="form-check form-switch">
              <input class="form-check-input" type="checkbox" id="itemcode">
              <label class="form-check-label fw-medium" for="itemcode">ItemCode</label>
            </div>
          </div>
          <div class="col-md-3">
            <div class="form-check form-switch">
              <input class="form-check-input" type="checkbox" id="lastbill">
              <label class="form-check-label fw-medium" for="lastbill">LastBill</label>
            </div>
          </div>
        </div>
        <hr>
         <div class="row g-4">
          <div class="col-md-3">
            <div class="form-check form-switch">
              <input class="form-check-input" type="checkbox" id="ordertype">
              <label class="form-check-label fw-medium" for="ordertype">OrderType</label>
            </div>
          </div>
          <div class="col-md-3">
            <div class="form-check form-switch">
              <input class="form-check-input" type="checkbox" id="otpverification">
              <label class="form-check-label fw-medium" for="otpverification">OTPVerification on PayLater</label>
            </div>
  </div>
        </div>
      </div>
    </div>

    <!-- MISC SETTINGS -->
    <div class="card mb-4 shadow-sm">
      <div class="card-header bg-secondary text-white fw-semibold">Additional Options</div>
      <div class="card-body">
        <div class="row g-4">
          <div class="col-md-4">
            <div class="form-check form-switch">
              <input class="form-check-input" type="checkbox" id="view_all_terminal_orders">
              <label class="form-check-label fw-medium" for="view_all_terminal_orders">View All Terminal/User Orders</label>
            </div>
          </div>
          <div class="col-md-4">
            <div class="form-check form-switch">
              <input class="form-check-input" type="checkbox" id="allow_cash_flow">
              <label class="form-check-label fw-medium" for="allow_cash_flow">Allow Manager Cash Flow</label>
            </div>
          </div>
          <div class="col-md-4">
            <div class="form-check form-switch">
              <input class="form-check-input" type="checkbox" id="coupon_show">
              <label class="form-check-label fw-medium" for="coupon_show">Coupon Show</label>
            </div>
          </div>
        </div>
      </div>
    </div>

    <div class="text-end">
      <button type="submit" class="btn btn-primary px-4 py-2">Save Settings</button>
    </div>
  </form>
</div>

<!-- Bootstrap JS -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>

<!-- JavaScript to collect settings -->
<script>
document.getElementById('posSettingsForm').addEventListener('submit', function (e) {
  e.preventDefault(); // Prevent actual submission
  const formData = {};
  document.querySelectorAll('#posSettingsForm input[type=checkbox]').forEach(input => {
    formData[input.id] = input.checked ? 1 : 0;
  });
  console.log('Collected POS Settings:', formData);
  alert('Settings saved (console log only)');
});
</script>

 @include('includes.footer_script')
</body>
</html>
