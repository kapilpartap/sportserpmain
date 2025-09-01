<!DOCTYPE html>
<html lang="en">

<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>View Branch</title>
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
          <div class="container mt-5">
    <span class="text-blue fw-medium fs-4 mb-3 d-block">View Branch</span>

    <div class="row">
        {{-- Profile Details --}}
        <div class="col-md-4">
            <div class="card mb-4">
                <div class="card-header bg-primary text-white">Profile Details</div>
                <div class="card-body">
                    <p><strong>Name:</strong> {{ $branch->name }}</p>
                    <p><strong>Display Name:</strong> {{ $branch->display_name }}</p>
                    <p><strong>Contact Name:</strong> {{ $branch->contact_name }}</p>
                    <p><strong>Email:</strong> {{ $branch->email }}</p>
                    <p><strong>Mobile No.:</strong> {{ $branch->mobile_no }}</p>
                    <p><strong>Telephone No.:</strong> {{ $branch->telephone }}</p>
                    <p><strong>Website:</strong> {{ $branch->website }}</p>
                    <p><strong>Created On:</strong> {{ $branch->created_at->format('d–m–Y H:i:s') }}</p>
                </div>
            </div>
        </div>

        {{-- Address Details --}}
        <div class="col-md-4">
            <div class="card mb-4">
                <div class="card-header bg-primary text-white">Address Details</div>
                <div class="card-body">
                    <p><strong>Address:</strong> {{ $branch->address }}</p>
                    <p><strong>City:</strong> {{ $branch->city }}</p>
                    <p><strong>State:</strong> {{ $branch->state }}</p>
                    <p><strong>Country:</strong> {{ $branch->country }}</p>
                    <p><strong>Pin Code:</strong> {{ $branch->postal_code }}</p>
                </div>
            </div>
        </div>

        {{-- Bank Details --}}
        <div class="col-md-4">
            <div class="card mb-4">
                <div class="card-header bg-primary text-white">Bank Details</div>
                <div class="card-body">
                    <p><strong>Bank Name:</strong> {{ $branch->bank_name }}</p>
                    <p><strong>Branch Name:</strong> {{ $branch->branch_name }}</p>
                    <p><strong>Account Holder Name:</strong> {{ $branch->account_holder }}</p>
                    <p><strong>Account No.:</strong> {{ $branch->account_no }}</p>
                    <p><strong>IFSC Code:</strong> {{ $branch->ifsc }}</p>
                    <p><strong>Swift Code:</strong> {{ $branch->swift_code }}</p>
                </div>
            </div>
        </div>
    </div>

    {{-- Other Details --}}
    <div class="row">
        <div class="col-md-12">
            <div class="card mb-4">
                <div class="card-header bg-primary text-white">Other Details</div>
                <div class="card-body row">
                    <div class="col-md-3"><p><strong>User Name:</strong> {{ $branch->username }}</p></div>
                    <div class="col-md-3"><p><strong>PAN No.:</strong> {{ $branch->pan_no }}</p></div>
                    <div class="col-md-3"><p><strong>GST Registration Type:</strong> {{ $branch->gst_type }}</p></div>
                    <div class="col-md-3"><p><strong>GSTIN:</strong> {{ $branch->gstin }}</p></div>

                    <div class="col-md-3"><p><strong>Financial Month Interval:</strong> April - March</p></div>
                    <div class="col-md-3"><p><strong>Default Financial Year:</strong> {{ $branch->year_interval }}</p></div>
                    <div class="col-md-3"><p><strong>TAN No.:</strong> {{ $branch->tan_no }}</p></div>
                    <div class="col-md-3"><p><strong>Outlet Type:</strong> {{ $branch->outlet_type }}</p></div>
                    <div class="col-md-3"><p><strong>Outlet Size (sq.ft.):</strong> {{ $branch->outlet_size }}</p></div>
                </div>
            </div>
        </div>
    </div>

    {{-- Back Button --}}
    <div class="text-end">
        <a href="{{ route('branches') }}" class="btn btn-secondary">Back to List</a>
    </div>
</div>
        </div>
      </div>
    </div>
  </div>

@include('includes.footer_script')
</body>

</html>
