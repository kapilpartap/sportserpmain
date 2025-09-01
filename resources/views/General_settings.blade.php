<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.7.2/css/all.min.css">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.6/dist/css/bootstrap.min.css">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link
        href="https://fonts.googleapis.com/css2?family=Crimson+Pro:ital,wght@0,200..900;1,200..900&family=IBM+Plex+Mono:ital,wght@0,100;0,200;0,300;0,400;0,500;0,600;0,700;1,100;1,200;1,300;1,400;1,500;1,600;1,700&family=Inter:ital,opsz,wght@0,14..32,100..900;1,14..32,100..900&family=Jost:ital,wght@0,100..900;1,100..900&family=Lora:ital,wght@0,400..700;1,400..700&family=Montserrat:ital,wght@0,100..900;1,100..900&family=Onest:wght@100..900&family=Outfit:wght@100..900&family=Roboto:ital,wght@0,100..900;1,100..900&family=VT323&display=swap"
        rel="stylesheet">
    <link rel="stylesheet" href="{{ asset('css/style.css') }}">
    <title>General Settings</title>
</head>

<style>
    * {
        font-size: 14px;
    }
</style>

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
                        <h1 class="fs-5 text- mt-2">General Setting | <img src="{{ asset('images/home_icon.png') }}"
                                alt="" class="pb-1">
                        </h1>
                    </div>
                    <div class="row">
                        <div class="col-2 p-2">
                            <ul class="list-group rounded-3" style="max-width: 300px;">
                                <li>
                                    <a href="#" class="list-group-item list-group-item-action active rounded"
                                        id="ProfileMenuItem">Profile</a>
                                </li>
                                <li>
                                    <a href="#" class="list-group-item list-group-item-action rounded"
                                        id="taxesMenuItem">Taxes</a>
                                </li>
                                <li>
                                    <a href="#" class="list-group-item list-group-item-action rounded">Report
                                        Formats</a>
                                </li>
                                <li>
                                    <a href="#" class="list-group-item list-group-item-action rounded">User
                                        Roles</a>
                                </li>
                                <li>
                                    <a href="#" class="list-group-item list-group-item-action rounded">Prefix</a>
                                </li>
                                <li>
                                    <a href="#" class="list-group-item list-group-item-action rounded"
                                        id="PaymentTermsMenuItem">Payment Terms</a>
                                </li>
                                <li>
                                    <a href="#" class="list-group-item list-group-item-action rounded"
                                        id="AdditionalChargesMenuItem">Additional Charges</a>
                                </li>
                                <li>
                                    <a href="#"
                                        class="list-group-item list-group-item-action rounded">Consumption</a>
                                </li>
                                <li>
                                    <a href="#"
                                        class="list-group-item list-group-item-action rounded">Hardware</a>
                                </li>
                                <li>
                                    <a href="#" class="list-group-item list-group-item-action rounded">Manage
                                        Account</a>
                                </li>
                            </ul>

                        </div>
                        <div class="col-8 p-2">

                            <div class="container">

                                <div class="profile-card mx-auto" style="max-width: 1140px;">
                                    <div class="profile-header pb-0">
                                        <!-- <i class="fas fa-user me-3" style="font-size: 1.5rem;"></i> -->
                                        <img src="{{ asset('images/Profile.png') }}" alt="">
                                        <h1 class="h4 mb-0 text-black">Profile</h1>
                                    </div>

                                    <div class="p-4">
                                        <div class="row g-4">
                                            <div class="col-12 border p-0 mt-3">
                                                <div class="card h-100 border-0 shadow-sm">
                                                    <div class="card-section-header">
                                                        <!-- <i class="fas fa-clipboard-list me-2 text-secondary"></i> -->
                                                        <img src="{{ asset('images/gear.png') }}" alt=""
                                                            class="me-2">
                                                        <h2 class="h6 mb-0 text-dark">General Details</h2>
                                                    </div>
                                                    <div class="card-body p-0">
                                                        <div class="row g-0">
                                                            <div class="col-12 col-md-6">
                                                                <table
                                                                    class="table table-borderless mb-0 table-details">
                                                                    <tbody>
                                                                        <tr>
                                                                            <th>Accounting Type</th>
                                                                            <td>Decentralized</td>
                                                                        </tr>
                                                                        <tr>
                                                                            <th>Name</th>
                                                                            <td>Swimming Pool Kurukshetra</td>
                                                                        </tr>
                                                                        <tr>
                                                                            <th>Display Name</th>
                                                                            <td>Swimming Pool Kurukshetra</td>
                                                                        </tr>
                                                                        <tr>
                                                                            <th>Contact Name</th>
                                                                            <td>Sunil Kumar</td>
                                                                        </tr>
                                                                        <tr>
                                                                            <th>Owner No</th>
                                                                            <td>+91-9988226680, +91-9729336491</td>
                                                                        </tr>
                                                                    </tbody>
                                                                </table>
                                                            </div>
                                                            <div class="col-12 col-md-6">
                                                                <table
                                                                    class="table table-borderless mb-0 table-details">
                                                                    <tbody>
                                                                        <tr>
                                                                            <th>Support Email</th>
                                                                            <td>nspswimmingpool@gmail.com</td>
                                                                        </tr>
                                                                        <tr>
                                                                            <th>Email</th>
                                                                            <td>nspswimmingpool@gmail.com</td>
                                                                        </tr>
                                                                        <tr>
                                                                            <th>Mobile No.</th>
                                                                            <td>+91-9729336491</td>
                                                                        </tr>
                                                                        <tr>
                                                                            <th>Customer Care No.</th>
                                                                            <td>9988226680</td>
                                                                        </tr>
                                                                    </tbody>
                                                                </table>
                                                            </div>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>

                                            <div class="col-12 border p-0 ">
                                                <div class="card h-100 border-0 shadow-sm">
                                                    <div class="card-section-header">
                                                        <!-- <i class="fas fa-map-marker-alt me-2 text-secondary"></i> -->
                                                        <img src={{ asset('images/gear.png') }} alt=""
                                                            class="me-2">
                                                        <h2 class="h6 mb-0 text-dark">Communication Details</h2>
                                                    </div>
                                                    <div class="card-body p-0">
                                                        <div class="row g-0">
                                                            <div class="col-12 col-md-6">
                                                                <table
                                                                    class="table table-borderless mb-0 table-details">
                                                                    <tbody>
                                                                        <tr>
                                                                            <th>Address</th>
                                                                            <td>Sector 10, Kurukshetra, Haryana 136118
                                                                            </td>
                                                                        </tr>
                                                                        <tr>
                                                                            <th>City</th>
                                                                            <td>Kurushetra</td>
                                                                        </tr>
                                                                        <tr>
                                                                            <th>State</th>
                                                                            <td>Haryana</td>
                                                                        </tr>
                                                                    </tbody>
                                                                </table>
                                                            </div>
                                                            <div class="col-12 col-md-6">
                                                                <table
                                                                    class="table table-borderless mb-0 table-details">
                                                                    <tbody>
                                                                        <tr>
                                                                            <th>Country</th>
                                                                            <td>India</td>
                                                                        </tr>
                                                                        <tr>
                                                                            <th>Pin Code</th>
                                                                            <td>136118</td>
                                                                        </tr>
                                                                        <tr>
                                                                            <th>Web Site</th>
                                                                            <td><a href="#"
                                                                                    class="text-decoration-none text-primary"></a>
                                                                            </td>
                                                                        </tr>
                                                                    </tbody>
                                                                </table>
                                                            </div>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>

                                            <div class="col-12 border p-0 ">
                                                <div class="card h-100 border-0 shadow-sm">
                                                    <div class="card-section-header">
                                                        <!-- <i class="fas fa-university me-2 text-secondary"></i> -->
                                                        <img src={{ asset('images/gear.png') }} alt=""
                                                            class="me-2">
                                                        <h2 class="h6 mb-0 text-dark">Bank Details</h2>
                                                    </div>
                                                    <div class="card-body p-0">
                                                        <div class="row g-0">
                                                            <div class="col-12 col-md-6">
                                                                <table
                                                                    class="table table-borderless mb-0 table-details">
                                                                    <tbody>
                                                                        <tr>
                                                                            <th>Bank Name</th>
                                                                            <td>YES BANK</td>
                                                                        </tr>
                                                                        <tr>
                                                                            <th>Bank IFSC</th>
                                                                            <td>YESB0000168</td>
                                                                        </tr>
                                                                        <tr>
                                                                            <th>UPI</th>
                                                                            <td></td>
                                                                        </tr>
                                                                    </tbody>
                                                                </table>
                                                            </div>
                                                            <div class="col-12 col-md-6">
                                                                <table
                                                                    class="table table-borderless mb-0 table-details">
                                                                    <tbody>
                                                                        <tr>
                                                                            <th>Branch Name</th>
                                                                            <td>SECTOR 8</td>
                                                                        </tr>
                                                                        <tr>
                                                                            <th>Account Holder Name</th>
                                                                            <td>PARVEEN</td>
                                                                        </tr>
                                                                        <tr>
                                                                            <th>Bank Account No.</th>
                                                                            <td>**********4460</td>
                                                                        </tr>
                                                                    </tbody>
                                                                </table>
                                                            </div>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>

                                            <div class="col-12 border p-0 ">
                                                <div class="card h-100 border-0 shadow-sm">
                                                    <div class="card-section-header">
                                                        <!-- <i class="fas fa-info-circle me-2 text-secondary"></i> -->
                                                        <img src={{ asset('images/gear.png') }} alt=""
                                                            class="me-2">
                                                        <h2 class="h6 mb-0 text-dark">Additional Details</h2>
                                                    </div>
                                                    <div class="card-body p-0">
                                                        <div class="row g-0">
                                                            <div class="col-12 col-md-6">
                                                                <table
                                                                    class="table table-borderless mb-0 table-details">
                                                                    <tbody>
                                                                        <tr>
                                                                            <th>User Name</th>
                                                                            <td>nspswimmingpool@gmail.com</td>
                                                                        </tr>
                                                                        <tr>
                                                                            <th>PAN No.</th>
                                                                            <td></td>
                                                                        </tr>
                                                                        <tr>
                                                                            <th>GST Registration Type</th>
                                                                            <td>UnRegistered</td>
                                                                        </tr>
                                                                    </tbody>
                                                                </table>
                                                            </div>
                                                            <div class="col-12 col-md-6">
                                                                <table
                                                                    class="table table-borderless mb-0 table-details">
                                                                    <tbody>
                                                                        <tr>
                                                                            <th>GSTIN</th>
                                                                            <td></td>
                                                                        </tr>
                                                                        <tr>
                                                                            <th>Financial Month Interval</th>
                                                                            <td>April - March</td>
                                                                        </tr>
                                                                        <tr>
                                                                            <th>Default Financial Year</th>
                                                                            <td>2025-2026</td>
                                                                        </tr>
                                                                    </tbody>
                                                                </table>
                                                            </div>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>

                                            <div class="col-12 border p-0 ">
                                                <div class="card h-100 border-0 shadow-sm">
                                                    <div class="card-section-header">
                                                        <!-- <i class="fas fa-list-check me-2 text-secondary"></i> -->
                                                        <img src={{ asset('images/gear.png') }} alt=""
                                                            class="me-2">
                                                        <h2 class="h6 mb-0 text-dark">Other Details</h2>
                                                    </div>
                                                    <div class="card-body p-0">
                                                        <div class="row g-0">
                                                            <div class="col-12 col-md-6">
                                                                <table
                                                                    class="table table-borderless mb-0 table-details">
                                                                    <tbody>
                                                                        <tr>
                                                                            <th>CIN No.</th>
                                                                            <td></td>
                                                                        </tr>
                                                                        <tr>
                                                                            <th>LUT No.</th>
                                                                            <td></td>
                                                                        </tr>
                                                                        <tr>
                                                                            <th>TAN No.</th>
                                                                            <td></td>
                                                                        </tr>
                                                                        <tr>
                                                                            <th>IEC No.</th>
                                                                            <td></td>
                                                                        </tr>
                                                                        <tr>
                                                                            <th>Outlet Size (sq.ft.)</th>
                                                                            <td></td>
                                                                        </tr>
                                                                    </tbody>
                                                                </table>
                                                            </div>
                                                            <div class="col-12 col-md-6">
                                                                <div class="other-details-checkbox-row">
                                                                    <div class="form-check form-switch w-100">
                                                                        <input class="form-check-input"
                                                                            type="checkbox" id="enableFeedbackModule">
                                                                        <label class="form-check-label"
                                                                            for="enableFeedbackModule">Enable Feedback
                                                                            Module</label>
                                                                    </div>
                                                                </div>
                                                                <div class="other-details-checkbox-row">
                                                                    <div class="form-check form-switch w-100">
                                                                        <input class="form-check-input"
                                                                            type="checkbox" id="allowRoundOff">
                                                                        <label class="form-check-label"
                                                                            for="allowRoundOff">Allow RoundOff</label>
                                                                    </div>
                                                                </div>
                                                            </div>
                                                        </div>
                                                    </div>
                                                    <div
                                                        class="card-footer bg-white border-top d-flex flex-column flex-sm-row align-items-center justify-content-between gap-3 p-3">
                                                        <div class="d-flex align-items-center gap-2 w-100 w-sm-auto">
                                                            <label for="financialYear"
                                                                class="form-label mb-0 text-secondary text-nowrap">
                                                                <i
                                                                    class="fas fa-calendar-alt me-1 text-muted"></i>Financial
                                                                Year*
                                                            </label>
                                                            <select class="form-select" id="financialYear">
                                                                <option value="2023-2024" selected>2023-2024</option>
                                                                <option value="2024-2025">2024-2025</option>
                                                                <option value="2025-2026">2025-2026</option>
                                                            </select>
                                                        </div>

                                                        <div class="d-flex align-items-center gap-2 w-100 w-sm-auto">
                                                            <label for="decimalPoint"
                                                                class="form-label mb-0 text-secondary text-nowrap">
                                                                <i class="fas fa-print me-1 text-muted"></i>Decimal
                                                                Point*
                                                            </label>
                                                            <select class="form-select" id="decimalPoint">
                                                                <option value="DD/MM/YYYY" selected>DD/MM/YYYY</option>
                                                                <option value="MM/DD/YYYY">MM/DD/YYYY</option>
                                                                <option value="YYYY-MM-DD">YYYY-MM-DD</option>
                                                            </select>
                                                        </div>

                                                        <div class="d-flex align-items-center gap-2 w-100 w-sm-auto">
                                                            <label for="printDateFormat"
                                                                class="form-label mb-0 text-secondary text-nowrap">
                                                                <i class="fas fa-print me-1 text-muted"></i>Print Date
                                                                Format
                                                            </label>
                                                            <select class="form-select" id="printDateFormat">
                                                                <option value="DD/MM/YYYY" selected>DD/MM/YYYY</option>
                                                                <option value="MM/DD/YYYY">MM/DD/YYYY</option>
                                                                <option value="YYYY-MM-DD">YYYY-MM-DD</option>
                                                            </select>
                                                        </div>

                                                        <button type="button"
                                                            class="btn btn-primary mt-3 mt-sm-0 w-100 w-sm-auto">Update</button>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>


                                    <div class="m-3" id="taxMasterTable" style="display: none;">


                                        <h4 class="mb-3">Tax Master</h4>
                                        <div
                                            class="d-flex flex-wrap align-items-center justify-content-between gap-2 impbtns">
                                            <div class="dropdown">
                                            </div>

                                            <div class="d-flex flex-wrap align-items-center gap-2">
                                                <div class="d-flex gap-2">
                                                    <!--  <div class="dropdown">
                                                <button class="btn btn-light dropdown-toggle bg-primary-custom"
                                                    type="button" data-bs-toggle="dropdown" aria-expanded="false">
                                                    <i class="bi bi-box-arrow-down"></i>
                                                </button>
                                                <ul class="dropdown-menu">
                                                    <li>
                                                        <a class="dropdown-item d-flex align-items-center"
                                                            href="#" onclick="exportExcel()">
                                                            <i class="bi bi-file-earmark-excel me-2 text-success"></i>
                                                            Excel
                                                        </a>
                                                    </li>
                                                    <li>
                                                        <a class="dropdown-item d-flex align-items-center"
                                                            href="#" onclick="exportPdf()">
                                                            <i class="bi bi-file-earmark-pdf me-2 text-danger"></i> PDF
                                                        </a>
                                                    </li>
                                                    <li>
                                                        <a class="dropdown-item d-flex align-items-center"
                                                            href="#" onclick="exportAllExcel()">
                                                            <i
                                                                class="bi bi-file-earmark-arrow-down me-2 text-primary"></i>
                                                            All data excel
                                                        </a>
                                                    </li>
                                                </ul>
                                            </div>-->

                                                </div>

                                                <!--       <button class="btn btn-primary bg-primary-custom" onclick="toggleFilters()">
                                            <i class="bi bi-funnel me-1"></i> Filter
                                        </button>-->



                                                <button class="btn btn-primary bg-primary-custom "
                                                    data-bs-toggle ="modal" data-bs-target="#taxModal">
                                                    Create New
                                                </button>


                                            </div>
                                        </div>
        <button type="button" class="btn btn-danger mb-2" id="deleteSelected" style="display: none;">
    Delete Selected
</button>

<div class="table-responsive">
    <table class="table table-bordered table-striped align-middle">
        <thead class="table-light">
            <tr>
                <th><input type="checkbox" id="selectAll" /></th>
                <th>#</th>
                <th>Name</th>
                <th>Rate</th>
                <th>Created By</th>
                <th>Actions</th>
            </tr>
        </thead>
        <tbody>
            @foreach ($taxes as $index => $tax)
                <tr data-id="{{ $tax->id }}">
                    <td><input type="checkbox" class="selectBox" value="{{ $tax->id }}" /></td>
                    <td>{{ $index + 1 }}</td>
                    <td>{{ $tax->name }}</td>
                    <td>{{ $tax->rate }}</td>
                    <td>{{ $tax->created_by ?? 'System Generated' }}</td>
                    <td>--</td>
                </tr>
            @endforeach
        </tbody>
    </table>
</div>





                                        <p>Showing 1 to 7 of 7 entries</p>
                                    </div>
                                    <!-- Payment Terms Table (Hidden by Default) -->
                                    <div class="m-3" id="paymentTermsTable" style="display: none;">
                                        <h4 class="mb-3">Payment Terms</h4>
                                        <div
                                            class="d-flex flex-wrap align-items-center justify-content-between gap-2 impbtns">
                                            <div class="dropdown">
                                            </div>

                                            <div class="d-flex flex-wrap align-items-center gap-2">
                                                <div class="d-flex gap-2">
                                                    <!--  <div class="dropdown">
                                                <button class="btn btn-light dropdown-toggle bg-primary-custom"
                                                    type="button" data-bs-toggle="dropdown" aria-expanded="false">
                                                    <i class="bi bi-box-arrow-down"></i>
                                                </button>
                                                <ul class="dropdown-menu">
                                                    <li>
                                                        <a class="dropdown-item d-flex align-items-center"
                                                            href="#" onclick="exportExcel()">
                                                            <i class="bi bi-file-earmark-excel me-2 text-success"></i>
                                                            Excel
                                                        </a>
                                                    </li>
                                                    <li>
                                                        <a class="dropdown-item d-flex align-items-center"
                                                            href="#" onclick="exportPdf()">
                                                            <i class="bi bi-file-earmark-pdf me-2 text-danger"></i> PDF
                                                        </a>
                                                    </li>
                                                    <li>
                                                        <a class="dropdown-item d-flex align-items-center"
                                                            href="#" onclick="exportAllExcel()">
                                                            <i
                                                                class="bi bi-file-earmark-arrow-down me-2 text-primary"></i>
                                                            All data excel
                                                        </a>
                                                    </li>
                                                </ul>
                                            </div>-->

                                                </div>

                                                <!--       <button class="btn btn-primary bg-primary-custom" onclick="toggleFilters()">
                                            <i class="bi bi-funnel me-1"></i> Filter
                                        </button>-->



                                                <button class="btn btn-primary bg-primary-custom "
                                                   data-bs-toggle="modal" data-bs-target="#addModal">
                                                    Create New
                                                </button>


                                            </div>
                                        </div>
                                        <div class="table-responsive">
                                            <table class="table table-bordered table-striped align-middle">
                                                <thead class="table-light">
                                                    <tr>
                                                        <th>#</th>
                                                        <th>Payment Term</th>
                                                        <th>Payment Term Day</th>
                                                        <th>Created By</th>
                                                        <th>Actions</th>
                                                    </tr>
                                                </thead>
                                                <tbody>
                                                    @foreach ($paymentterms as $index => $term)
                                                        <tr>
                                                            <td>{{ $index + 1 }}</td>
                                                            <td>{{ $term->payment_term }}</td>
                                                            <td>{{ $term->payment_term_day }}</td>
                                                            <td>{{ $term->created_by ?? 'System Generated' }}</td>
                                                            <td>
          <button class="btn btn-sm me-1" data-bs-toggle="modal" data-bs-target="#editModal{{ $term->id }}">
    <i class="fas fa-edit"></i>
</button>

            <form action="{{ route('paymentterms_destroy', $term->id) }}" method="POST" class="d-inline" onsubmit="return confirm('Are you sure you want to delete this term?');">
  @csrf
  @method('DELETE')
  <button type="submit" class="btn btn-sm">
    <i class="fas fa-trash"></i>
  </button>
</form>
</td>
                                                        </tr>
                                                        <div class="modal fade" id="editModal{{ $term->id }}" tabindex="-1" aria-labelledby="editModalLabel{{ $term->id }}" aria-hidden="true">
  <div class="modal-dialog">
    <form method="POST" action="{{ route('paymentterms_update', $term->id) }}">
      @csrf
      <div class="modal-content">
        <div class="modal-header">
          <h5 class="modal-title">Edit Payment Term</h5>
          <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
        </div>
        <div class="modal-body">
          <div class="mb-3">
            <label class="form-label">Payment Term</label>
            <input type="text" name="payment_term" class="form-control" value="{{ $term->payment_term }}" required />
          </div>
          <div class="mb-3">
            <label class="form-label">Payment Term Day</label>
            <input type="number" name="payment_term_day" class="form-control" value="{{ $term->payment_term_day }}" required />
          </div>
          <div class="mb-3">
            <label class="form-label">Status</label>
            <select name="status" class="form-select">
              <option value="1" {{ $term->status == 1 ? 'selected' : '' }}>Active</option>
              <option value="0" {{ $term->status == 0 ? 'selected' : '' }}>Inactive</option>
            </select>
          </div>
        </div>
        <div class="modal-footer">
          <button type="submit" class="btn btn-primary">Update</button>
          <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
        </div>
      </div>
    </form>
  </div>
</div>
                                                    @endforeach
                                                </tbody>

                                            </table>
                                        </div>
                                        <p>Showing 1 to 5 of 5 entries</p>
                                    </div>
                                    <!-- Additional Charges Table (Hidden by Default) -->
                                    <div class="m-3" id="AdditionalChargesTable" style="display: none;">
                                        <h4 class="mb-3">Additional Charges</h4>
                                        <div
                                            class="d-flex flex-wrap align-items-center justify-content-between gap-2 impbtns">
                                            <div class="dropdown">
                                            </div>

                                            <div class="d-flex flex-wrap align-items-center gap-2">
                                                <div class="d-flex gap-2">
                                                    <!--  <div class="dropdown">
                                                <button class="btn btn-light dropdown-toggle bg-primary-custom"
                                                    type="button" data-bs-toggle="dropdown" aria-expanded="false">
                                                    <i class="bi bi-box-arrow-down"></i>
                                                </button>
                                                <ul class="dropdown-menu">
                                                    <li>
                                                        <a class="dropdown-item d-flex align-items-center"
                                                            href="#" onclick="exportExcel()">
                                                            <i class="bi bi-file-earmark-excel me-2 text-success"></i>
                                                            Excel
                                                        </a>
                                                    </li>
                                                    <li>
                                                        <a class="dropdown-item d-flex align-items-center"
                                                            href="#" onclick="exportPdf()">
                                                            <i class="bi bi-file-earmark-pdf me-2 text-danger"></i> PDF
                                                        </a>
                                                    </li>
                                                    <li>
                                                        <a class="dropdown-item d-flex align-items-center"
                                                            href="#" onclick="exportAllExcel()">
                                                            <i
                                                                class="bi bi-file-earmark-arrow-down me-2 text-primary"></i>
                                                            All data excel
                                                        </a>
                                                    </li>
                                                </ul>
                                            </div>-->

                                                </div>

                                                <!--       <button class="btn btn-primary bg-primary-custom" onclick="toggleFilters()">
                                            <i class="bi bi-funnel me-1"></i> Filter
                                        </button>-->



                                                <button class="btn btn-primary bg-primary-custom "
                                                   data-bs-toggle="modal" data-bs-target="#createChargeModal">
                                                    Create New
                                                </button>


                                            </div>
                                        </div>
                                        <div class="table-responsive">
                                            <table class="table table-bordered table-striped align-middle">
                                                <thead class="table-light">
                                                    <tr>
                                                        <th>#</th>
                                                        <th>Additional Charge</th>
                                                        <th>Default Value</th>
                                                        <th>Tax</th>
                                                        <th>Account Group</th>
                                                        <th>HSN Code</th>
                                                        <th>Created By</th>
                                                        <th>Actions</th>
                                                    </tr>
                                                </thead>
                                               <tbody>
    @foreach ($charges as $index => $charge)
        <tr>
            <td>{{ $index + 1 }}</td>
            <td>{{ $charge->charge_name }}</td>
             <td>₹ {{ number_format($charge->default_value,2) }}</td>
           <td>
                  {{ $charge->tax->name ?? '—' }}
                  @if($charge->tax) ({{ $charge->tax->rate }}%) @endif
                </td>
            <td>{{ $charge->group->name ?? $charge->group->title ?? '—' }}</td>
            <td>{{ $charge->hsn_sac ?? '—' }}</td>
            <td>{{ $charge->created_by ?? 'System Generated' }}</td>
            <td class="d-flex justify-content-center gap-2">
      
  <button type="submit" class="btn btn-link text-secondary p-0">
    <i class="fas fa-edit"></i>
  </button>
</form>

<form action="{{ route('additional-charges_destroy', $charge->id) }}"
      method="POST"
      onsubmit="return confirm('Delete this charge?')">
  @csrf
  @method('DELETE')
  <button class="btn btn-link p-0 m-0 text-secondary">
    <i class="fas fa-trash"></i>
  </button>
</form>

                </td>
        </tr>
    @endforeach
</tbody>
                                            </table>
                                        </div>
                                        <p>Showing 1 to 4 of 4 entries</p>
                                    </div>




                                </div>
                            </div>
                        </div>
                        <div class="col-2 p-2 bg-gray-100   ">
                            <div class="card shadow-lg p-4">
                                <div class="d-flex align-items-center text-secondary mb-4">
                                    <img src={{ asset('images/gear.png') }} alt="" class="me-2">
                                    <h2 class="h5 mb-0 text-primary">Logo</h2>
                                </div>

                                <div class="d-grid gap-4">
                                    <div class="d-flex flex-column align-items-center">
                                        <div class="bg-light d-flex align-items-center justify-content-center mb-2"
                                            style="width: 128px; height: 128px;"> <svg
                                                xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24"
                                                fill="currentColor" class="gallery-icon">
                                                <path fill-rule="evenodd"
                                                    d="M1.5 6a2.25 2.25 0 012.25-2.25h16.5A2.25 2.25 0 0122.5 6v12a2.25 2.25 0 01-2.25 2.25H3.75A2.25 2.25 0 011.5 18V6zM3 16.06V18c0 .414.336.75.75.75h16.5A.75.75 0 0021 18v-1.94l-2.69-2.69a1.5 1.5 0 00-2.12 0l-.88.879.97.97a.75.75 0 11-1.06 1.06l-5.16-5.159a1.5 1.5 0 00-2.12 0L3 16.061zm10.125-7.81a1.125 1.125 0 112.25 0 1.125 1.125 0 01-2.25 0z"
                                                    clip-rule="evenodd" />
                                            </svg>
                                        </div>
                                        <a href="#" class="text-primary text-decoration-none small mb-1">Change
                                            Logo</a>
                                        <a href="#" class="text-primary text-decoration-none small">Remove</a>
                                    </div>

                                    <div class="d-flex flex-column align-items-center">
                                        <div class="bg-light d-flex align-items-center justify-content-center mb-2"
                                            style="width: 128px; height: 128px;"> <svg
                                                xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24"
                                                fill="currentColor" class="gallery-icon">
                                                <path fill-rule="evenodd"
                                                    d="M1.5 6a2.25 2.25 0 012.25-2.25h16.5A2.25 2.25 0 0122.5 6v12a2.25 2.25 0 01-2.25 2.25H3.75A2.25 2.25 0 011.5 18V6zM3 16.06V18c0 .414.336.75.75.75h16.5A.75.75 0 0021 18v-1.94l-2.69-2.69a1.5 1.5 0 00-2.12 0l-.88.879.97.97a.75.75 0 11-1.06 1.06l-5.16-5.159a1.5 1.5 0 00-2.12 0L3 16.061zm10.125-7.81a1.125 1.125 0 112.25 0 1.125 1.125 0 01-2.25 0z"
                                                    clip-rule="evenodd" />
                                            </svg>
                                        </div>
                                        <a href="#" class="text-primary text-decoration-none small">Change
                                            Watermark</a>
                                    </div>

                                    <div class="d-flex flex-column align-items-center">
                                        <div class="bg-light d-flex align-items-center justify-content-center mb-2"
                                            style="width: 128px; height: 128px;"> <svg
                                                xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24"
                                                fill="currentColor" class="gallery-icon">
                                                <path fill-rule="evenodd"
                                                    d="M1.5 6a2.25 2.25 0 012.25-2.25h16.5A2.25 2.25 0 0122.5 6v12a2.25 2.25 0 01-2.25 2.25H3.75A2.25 2.25 0 011.5 18V6zM3 16.06V18c0 .414.336.75.75.75h16.5A.75.75 0 0021 18v-1.94l-2.69-2.69a1.5 1.5 0 00-2.12 0l-.88.879.97.97a.75.75 0 11-1.06 1.06l-5.16-5.159a1.5 1.5 0 00-2.12 0L3 16.061zm10.125-7.81a1.125 1.125 0 112.25 0 1.125 1.125 0 01-2.25 0z"
                                                    clip-rule="evenodd" />
                                            </svg>
                                        </div>
                                        <a href="#" class="text-primary text-decoration-none small mb-1">Change
                                            Report formats Logo</a>
                                        <a href="#" class="text-primary text-decoration-none small">Remove</a>
                                    </div>

                                    <div class="d-flex flex-column align-items-center">
                                        <div class="bg-light d-flex align-items-center justify-content-center mb-2"
                                            style="width: 128px; height: 128px;"> <svg
                                                xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24"
                                                fill="currentColor" class="gallery-icon">
                                                <path fill-rule="evenodd"
                                                    d="M1.5 6a2.25 2.25 0 012.25-2.25h16.5A2.25 2.25 0 0122.5 6v12a2.25 2.25 0 01-2.25 2.25H3.75A2.25 2.25 0 011.5 18V6zM3 16.06V18c0 .414.336.75.75.75h16.5A.75.75 0 0021 18v-1.94l-2.69-2.69a1.5 1.5 0 00-2.12 0l-.88.879.97.97a.75.75 0 11-1.06 1.06l-5.16-5.159a1.5 1.5 0 00-2.12 0L3 16.061zm10.125-7.81a1.125 1.125 0 112.25 0 1.125 1.125 0 01-2.25 0z"
                                                    clip-rule="evenodd" />
                                            </svg>
                                        </div>
                                        <a href="#" class="text-primary text-decoration-none small">Change
                                            Authorised Signature</a>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                </div>
            </div>
        </div>





    </div>
    </div>
    {{-- tax model --}}
    <div class="modal fade" id="taxModal" tabindex="-1">
        <div class="modal-dialog">
            <form id="taxForm" action="{{ route('taxes_store') }}" method="POST">
                @csrf
                <div class="modal-content">
                    <div class="modal-header">
                        <h5 class="modal-title">New Tax</h5>
                        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                    </div>
                    <div class="modal-body">
                        <div class="mb-2">
                            <label class="form-label">Tax Name <span class="text-danger">*</span></label>
                            <input type="text" name="tax_name" class="form-control" placeholder="Enter Tax Name"
                                required>
                        </div>
                        <div class="mb-2">
                            <label class="form-label">Tax Rate <span class="text-danger">*</span></label>
                            <input type="number" name="tax_rate" class="form-control" placeholder="Enter Tax Rate"
                                required>
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                        <button type="submit" class="btn btn-primary">Save</button>
                    </div>
                </div>
            </form>
        </div>
    </div>

    {{-- payment add model --}}
    <div class="modal fade" id="addModal" tabindex="-1" aria-labelledby="addModalLabel" aria-hidden="true">
  <div class="modal-dialog">
   <form action="{{ route('paymentterms_store') }}" method="POST">
  @csrf
  <div class="modal-content">
    <div class="modal-header">
      <h5 class="modal-title">Add Payment Term</h5>
      <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
    </div>
    <div class="modal-body">
      <div class="mb-3">
        <label class="form-label">Payment Term <span class="text-danger">*</span></label>
        <input type="text" name="payment_term" class="form-control" required />
      </div>
      <div class="mb-3">
        <label class="form-label">Payment Term Day <span class="text-danger">*</span></label>
        <input type="number" name="payment_term_day" class="form-control" required />
      </div>
    </div>
    <div class="modal-footer">
      <button type="submit" class="btn btn-primary">Add</button>
      <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
    </div>
  </div>
</form>

  </div>
</div>
{{-- additional charges modal --}}
<div class="modal fade" id="createChargeModal" tabindex="-1" aria-labelledby="createChargeModalLabel" aria-hidden="true">
  <div class="modal-dialog modal-md">
    <div class="modal-content">
      <form method="POST" action="{{ route('additional-charges_store') }}">
        @csrf
        <div class="modal-header">
          <h5 class="modal-title">New Additional Charge</h5>
          <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
        </div>
        <div class="modal-body">
          <div class="mb-3">
            <label class="form-label">Charge Name</label>
            <input type="text" class="form-control" name="charge_name" required>
          </div>
          <div class="mb-3">
            <label class="form-label">Default Value</label>
            <input type="number" class="form-control" name="default_value" required>
          </div>
          <div class="mb-3">
            <label class="form-label">Select Tax</label>
            <select name="tax_id" class="form-select" required>
              <option disabled selected>Select Tax</option>
              @foreach($taxes as $item)
                <option value="{{ $item->id }}">{{ $item->name }} ({{ $item->rate }}%)</option>
              @endforeach
            </select>
          </div>
          <div class="mb-3">
            <label class="form-label">Account Group</label>
            <select name="group_id" class="form-select" required>
              <option disabled selected>Select Group</option>
              @foreach($groups as $group)
                <option value="{{ $group->id }}">{{ $group->title }}</option>
              @endforeach
            </select>
          </div>
          <div class="mb-3">
            <label class="form-label">HSN/SAC</label>
            <input type="text" class="form-control" name="hsn_sac">
          </div>
        </div>
        <div class="modal-footer">
          <button class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
          <button type="submit" class="btn btn-primary">Save</button>
        </div>
      </form>
    </div>
  </div>
</div>



</body>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.6/dist/js/bootstrap.bundle.min.js"></script>
<script src="{{ asset('js/caragory-brans.js') }}"></script>
<script src="{{ asset('js/contactpage.js') }}"></script>
<script>
    function hideAllSections() {
        document.getElementById('taxMasterTable').style.display = 'none';
        document.getElementById('paymentTermsTable').style.display = 'none';
        document.getElementById('AdditionalChargesTable').style.display = 'none';

        document.querySelectorAll('.p-4').forEach(el => el.style.display = 'none');
        document.querySelectorAll('.profile-header.pb-0').forEach(el => el.style.display = 'none');
    }

    function setActiveMenuItem(itemId) {
        document.querySelectorAll('.list-group-item').forEach(item => {
            item.classList.remove('active');
        });

        const activeItem = document.getElementById(itemId);
        if (activeItem) {
            activeItem.classList.add('active');
        }
    }

    document.getElementById('taxesMenuItem').addEventListener('click', function(e) {
        e.preventDefault();
        hideAllSections();
        setActiveMenuItem('taxesMenuItem');
        document.getElementById('taxMasterTable').style.display = 'block';
    });

    document.getElementById('ProfileMenuItem').addEventListener('click', function(e) {
        e.preventDefault();
        hideAllSections();
        setActiveMenuItem('ProfileMenuItem');
        document.querySelectorAll('.p-4').forEach(el => el.style.display = 'block');
        document.querySelectorAll('.profile-header.pb-0').forEach(el => el.style.display = 'block');
    });

    document.getElementById('PaymentTermsMenuItem').addEventListener('click', function(e) {
        e.preventDefault();
        hideAllSections();
        setActiveMenuItem('PaymentTermsMenuItem');
        document.getElementById('paymentTermsTable').style.display = 'block';
    });

    document.getElementById('AdditionalChargesMenuItem').addEventListener('click', function(e) {
        e.preventDefault();
        hideAllSections();
        setActiveMenuItem('AdditionalChargesMenuItem');
        document.getElementById('AdditionalChargesTable').style.display = 'block';
    });
</script>
<!-- jQuery (Must come before script) -->


<!-- jQuery (Must come before script) -->
<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>














</html>
