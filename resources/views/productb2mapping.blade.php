<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>B2B Mapping</title>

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
                            <span class="text-black fs-5 fw-medium">Product B2B Mapping</span>
                            <div class="divider"></div>
                            <i class="bi bi-house fs-5 text-dark"></i>
                        </div>
                        <div class="custom-wrapper">
                            <div class="container my-3 p-0">
                                <div class="d-flex flex-wrap align-items-center justify-content-between gap-2 impbtns">
                                    <div class="dropdown">
                                        </div>

                                    <div class="d-flex flex-wrap align-items-center gap-2">


                                        <button id="filterBtn" class="btn btn-primary bg-primary-custom"
                                            data-bs-toggle="collapse" data-bs-target="#filterPanel"
                                            aria-expanded="false">
                                            <i class="bi bi-funnel me-1"></i> Filter
                                        </button>

                                        <div class="input-group search-input">
                                            <input type="text" class="form-control border-end-0"
                                                placeholder="Search List..." id="searchInput" />
                                            <span class="input-group-text bg-white border-start-0">
                                                <i class="bi bi-search text-muted"></i>
                                            </span>
                                        </div>


                                    </div>

                                </div>
                            </div>


                            <div class="card mb-3">
                                <div class="card-body p-0">
                                    <div class="table-responsive">
                                        <table class="table table-bordered table-striped text-center mb-0" id="variantsTable">
                                            <thead class="table-light">
                                                <tr>
                                                    <th>Item Code</th>
                                                    <th>Product Name</th>
                                                </tr>
                                            </thead>
                                            <tbody>
                                                @forelse($variants as $variant)
                                                    <tr>
                                                        <td>{{ $variant->item_code }}</td>
                                                        <td class="product-name-search">{{ $variant->variant }}</td>
                                                    </tr>
                                                @empty
                                                    <tr>
                                                        <td colspan="2">No variants found.</td>
                                                    </tr>
                                                @endforelse
                                            </tbody>
                                        </table>
                                    </div>

                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

@include('includes.footer_script')
    <script>
        // Search functionality
        $(document).ready(function() {
            $('#searchInput').on('keyup', function() {
                const searchText = $(this).val().toLowerCase();
                $('#variantsTable tbody tr').each(function() {
                    
                    const itemCode = $(this).find('td:eq(0)').text().toLowerCase(); 
                    const productName = $(this).find('.product-name-search').text().toLowerCase(); 

                    
                    if (itemCode.includes(searchText) || productName.includes(searchText)) {
                        $(this).show(); 
                    } else {
                        $(this).hide(); 
                    }
                });
            });
        });
    </script>

</html>