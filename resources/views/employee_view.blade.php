<!DOCTYPE html>
<html lang="en">

<head>
@include('includes.header_script')
<link rel="stylesheet" href="{{ asset('css/style.css') }}">
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Employee Table</title>

<style>
  p{
    margin-bottom: 0;
  }
  .fixed-table-toolbar .btn,
  .fixed-table-toolbar .dropdown-toggle {
    background-color: #1f9fd3 !important;
    color: white !important;
    border-color: white !important;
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
              <span class="text-blue fw-medium">Employee</span>
              <div class="divider"></div>
              <i class="bi bi-house fs-5 text-dark"></i>
            </div>

    <!-- Main Content -->
    <div class="main-content container-fluid">
      <div class="d-flex justify-content-between align-items-center mb-3">
        <h4 class="text-primary">Employee Details</h4>
        <div>
          <a href="{{ route('employees_edit', $employee->id) }}" class="btn btn-sm btn-warning">
            <i class="bi bi-pencil"></i> Edit
          </a>
          <form action="{{ route('employees_destroy', $employee->id) }}" method="POST" class="d-inline" onsubmit="return confirm('Are you sure you want to delete this employee?')">
            @csrf
            @method('DELETE')
            <button class="btn btn-sm btn-danger"><i class="bi bi-trash"></i> Delete</button>
          </form>
        </div>
      </div>

      <div class="row g-3">
        <!-- General Details -->
        <div class="col-md-4">
          <div class="card">
            <div class="card-header bg-light fw-bold">General Details</div>
            <div class="card-body">
              <p><strong>Name:</strong> {{ $employee->name }}</p>
              <p><strong>Mobile No.:</strong> <a href="tel:{{ $employee->mobile_no }}">{{ $employee->mobile_no }}</a></p>
              <p><strong>Email:</strong> <a href="mailto:{{ $employee->email }}">{{ $employee->email }}</a></p>
              <p><strong>PAN No.:</strong> {{ $employee->pan_no }}</p>
              <p><strong>Manager:</strong> {{ $employee->is_manager ? 'Yes' : 'No' }}</p>
              <p><strong>Created By:</strong> {{ Auth::user()->name }}</p>
              <p><strong>Created On:</strong> {{ $employee->created_at }}</p>
            </div>
          </div>
        </div>

        <!-- Address Details -->
        <div class="col-md-4">
          <div class="card">
            <div class="card-header bg-light fw-bold">Address Details</div>
            <div class="card-body">
              <p><strong>Address:</strong> {{ $employee->address }}</p>
              <p><strong>Country:</strong> {{ $employee->country }}</p>
              <p><strong>State:</strong> {{ $employee->state }}</p>
              <p><strong>City:</strong> {{ $employee->city }}</p>
              <p><strong>ZIP Code:</strong> {{ $employee->zip_code }}</p>
            </div>
          </div>
        </div>

        <!-- Bank Details -->
        <div class="col-md-4">
          <div class="card">
            <div class="card-header bg-light fw-bold">Bank Details</div>
            <div class="card-body">
              <p><strong>Bank Name:</strong> {{ $employee->bank_name }}</p>
              <p><strong>Branch Name:</strong> {{ $employee->branch_name }}</p>
              <p><strong>Account No.:</strong> ***********{{ substr($employee->account_no, -4) }}</p>
              <p><strong>IFSC Code:</strong> {{ $employee->ifsc_code }}</p>
              <p><strong>Account Holder:</strong> {{ $employee->account_holder_name }}</p>
              <p><strong>Swift Code:</strong> {{ $employee->swift_code }}</p>
            </div>
          </div>
        </div>

        <!-- Payroll Details -->
        <div class="col-md-12">
          <div class="card">
            <div class="card-header bg-light fw-bold">Payroll Details</div>
            <div class="card-body">
              <p><strong>Wages:</strong> {{ $employee->wages }}</p>
              <p><strong>Extra Wages:</strong> {{ $employee->extra_wages }}</p>
              <p><strong>Commission:</strong> {{ $employee->commission_percent }}</p>
              <p><strong>Target:</strong> {{ $employee->target }}</p>
              <p><strong>Salary Account:</strong> @if($employee->group == 1) Salary Payable @else - @endif</p>
            </div>
          </div>
        </div>
      </div>
    </div>
  </div>

@include('includes.footer_script')
</body>
</html>
