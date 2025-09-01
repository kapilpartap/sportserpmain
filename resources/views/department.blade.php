<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Department</title>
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
            <div class="sss d-flex flex-grow-1 w-100">
                <div class="main-content w-100">
                    <div class="container-fluid pt-3">
                        <div class="fixed-top-bar d-flex align-items-center">
                            <span class="text-black fs-5 fw-medium">Department</span>
                            <div class="divider"></div>
                            <i class="bi bi-house fs-5 text-dark"></i>
                        </div>
                        <div class="custom-wrapper">
                            <div class="container my-3 p-0">
                                <div class="d-flex flex-wrap align-items-center justify-content-between gap-2 impbtns">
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
                                            <select class="form-select custom-select border-primary" id="recordsPerPage">
                                                <option value="10" selected>10</option>
                                                <option value="25">25</option>
                                                <option value="50">50</option>
                                                <option value="100">100</option>
                                            </select>
                                        </div>

                                 <!--       <button class="btn btn-primary bg-primary-custom" onclick="toggleFilters()">
                                            <i class="bi bi-funnel me-1"></i> Filter
                                        </button>-->

                                        <div class="input-group search-input">
                                            <input type="text" id="searchInput" class="form-control border-end-0"
                                                placeholder="Search by Name..." />
                                            <span class="input-group-text bg-white border-start-0">
                                                <i class="bi bi-search text-muted"></i>
                                            </span>
                                        </div>

                                        <button class="btn btn-primary bg-primary-custom " onclick="showModal1()">
                                            Create New
                                        </button>


                                    </div>
                                </div>

                                <div class="filter-section d-none mb-3" id="filterSection">
                                    <div class="row g-2">
                                        <div class="col-md-2">
                                            <label class="form-label">Category</label>
                                            <select class="form-select">
                                                <option>All</option>
                                            </select>
                                        </div>
                                        <div class="col-md-2">
                                            <label class="form-label">Location</label>
                                            <select class="form-select">
                                                <option selected>Select Location</option>
                                            </select>
                                        </div>
                                        <div class="col-md-2">
                                            <label class="form-label">Sub Category</label>
                                            <select class="form-select">
                                                <option>Select Sub Category</option>
                                            </select>
                                        </div>

                                        <div class="col-md-2">
                                            <label class="form-label">Brand</label>
                                            <select class="form-select">
                                                <option>All</option>
                                            </select>
                                        </div>
                                        <div class="col-md-2">
                                            <label class="form-label">Sub Brand</label>
                                            <select class="form-select">
                                                <option>Select Sub Brand</option>
                                            </select>
                                        </div>
                                        <div class="col-md-2">
                                            <label class="form-label">HSN Code</label>
                                            <select class="form-select">
                                                <option>All</option>
                                            </select>
                                        </div>
                                        <div class="col-md-2">
                                            <label class="form-label">Purchase Tax</label>
                                            <select class="form-select">
                                                <option>All</option>
                                            </select>
                                        </div>
                                        <div class="col-md-2">
                                            <label class="form-label">Sales Tax</label>
                                            <select class="form-select">
                                                <option>All</option>
                                            </select>
                                        </div>
                                        <div class="col-md-2">
                                            <label class="form-label">Department</label>
                                            <select class="form-select">
                                                <option>All</option>
                                            </select>
                                        </div>
                                        <div class="col-md-2">
                                            <label class="form-label d-flex align-items-center">
                                                Stock Quantity Level
                                                <i class="bi bi-info-circle ms-1 text-primary tablea"
                                                    title="Tooltip info"></i>
                                            </label>
                                            <div class="d-flex align-items-center gap-2">
                                                <input type="number" class="form-control" placeholder="From" />
                                                <span class="mx-1">-</span>
                                                <input type="number" class="form-control" placeholder="To" />
                                            </div>
                                        </div>

                                    </div>
                                </div>
                                <div class="card">
                                    <div class="card-body p-0">
                                        <div class="table-responsive">
<table id="departmentTable" class="table table-striped" data-toggle="table" data-toolbar="#toolbar" data-search="true" data-show-refresh="true" data-show-toggle="true" data-show-fullscreen="false" data-show-columns="true" data-show-columns-toggle-all="true" data-detail-view="false" data-show-export="true" data-click-to-select="true" data-detail-formatter="detailFormatter" data-minimum-count-columns="2" data-show-pagination-switch="true" data-pagination="true" data-id-field="id" data-page-list="[10, 25, 50, 100, 500, 1000 ,all]" data-show-footer="true" data-response-handler="responseHandler">
 

                                                <thead class="table-light">
                                                    <tr>
                                                        <th><input type="checkbox"></th>
                                                        <th>#</th>
                                                        <th>Image</th>
                                                        <th>Name</th>
                                                        <th>Created By</th>
                                                        <th>Actions</th>
                                                    </tr>
                                                </thead>
                                                <tbody>
                                                    @forelse ($departments as $index => $department)
                                                        <tr>
                                                            <td><input type="checkbox"></td>
                                                            <td>{{ $departments->firstItem() + $index }}</td>
                                                            <td>
                                                                @if ($department->image)
                                                                    <img src="{{ asset('storage/' . $department->image) }}"
                                                                        class="img-thumbnail"
                                                                        style="width: 50px; height: 50px;"
                                                                        alt="Image">
                                                                @else
                                                                    <img src="https://via.placeholder.com/50"
                                                                        class="img-thumbnail"
                                                                        style="width: 50px; height: 50px;"
                                                                        alt="No Image">
                                                                @endif
                                                            </td>
                                                            <td class="department-name">{{ $department->department_name }}</td>
                                                            <td>Swimming Pool Kurukshetra</td>
                                                            <td>
                                                                <button class="btn btn-sm"
                                                                    onclick="showModal2({{ $department->id }}, '{{ $department->department_name }}', '{{ asset('storage/' . $department->image) }}')">
                                                                    <i class="fas fa-edit"></i>
                                                                </button>
                                                                <form action="{{ route('department_destroy', $department->id) }}" method="POST" style="display:inline;" onsubmit="return confirm('Are you sure you want to delete this department?');">
                                                                    @csrf
                                                                    @method('DELETE')
                                                                    <button type="submit" class="btn btn-sm ">
                                                                        <i class="fas fa-trash"></i>
                                                                    </button>
                                                                </form>
                                                            </td>
                                                        </tr>
                                                    @empty
                                                        <tr>
                                                            <td colspan="6">No Departments Found.</td>
                                                        </tr>
                                                    @endforelse
                                                </tbody>
                                            </table>
                                        </div>

                                    </div>
                                </div>

                              <!--  <div
                                    class="p-3 d-flex justify-content-between align-items-center flex-wrap paginationpartstock">
                                    <small>Showing {{ $departments->firstItem() ?? 0 }} to {{ $departments->lastItem() ?? 0 }} of {{ $departments->total() }} entries</small>
                                    <nav>
                                        {{ $departments->links('pagination::bootstrap-5') }}
                                    </nav>
                                </div>-->
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>


        <div id="newDepartmentModal" class="modal d-none" tabindex="-1">
            <div class="modal-dialog modal-dialog-centered">
                <div class="modal-content">
                    <div class="modal-header py-2">
                        <h6 class="modal-title">New Department</h6>
                        <button type="button" class="btn-close" onclick="hideModal1()" aria-label="Close"></button>
                    </div>

                    <div class="modal-body">
                        <form id="departmentForm" method="POST" action="{{ route('department_store') }}"
                            enctype="multipart/form-data">
                            @csrf
                            <div class="mb-3">
                                <label class="form-label fw-bold">Department Name<span
                                        class="text-danger">*</span></label>
                                <input type="text" name="department_name" class="form-control"
                                    placeholder="Enter Category Name" required>
                            </div>
                            <div class="mb-1">
                                <label class="form-label fw-bold">Upload Image</label>
                                <input type="file" name="image" class="form-control"
                                    accept=".jpg,.jpeg,.png,.bmp">
                            </div>
                            <div class="form-text text-danger">Accepted Formats: JPG, JPEG, PNG, BMP</div>
                            <div class="modal-footer">
                                <button type="button" class="btn btn-light border" onclick="hideModal1()">Close</button>
                                <button type="submit" class="btn btn-primary">Save</button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>

        <div id="EditDepartmentModal" class="modal d-none" tabindex="-1">
            <div class="modal-dialog modal-dialog-centered">
                <div class="modal-content">
                    <div class="modal-header py-2">
                        <h6 class="modal-title">Edit Department</h6>
                        <button type="button" class="btn-close" onclick="hideModal2()" aria-label="Close"></button>
                    </div>

                    <div class="modal-body">
                        <form id="editDepartmentForm" method="POST" enctype="multipart/form-data">
                            @csrf
                            @method('PUT') {{-- Use PUT method for updates --}}
                            <input type="hidden" id="editDepartmentId" name="department_id">
                            <div class="mb-3">
                                <label class="form-label fw-bold">Department Name<span
                                        class="text-danger">*</span></label>
                                <input type="text" id="editDepartmentName" name="department_name" class="form-control"
                                    placeholder="Enter Department Name" required>
                            </div>
                            <div class="mb-1">
                                <label class="form-label fw-bold">Upload Image</label>
                                <input type="file" name="image" class="form-control"
                                    accept=".jpg,.jpeg,.png,.bmp">
                                <img id="currentDepartmentImage" src="" class="img-thumbnail mt-2" style="width: 50px; height: 50px; display: none;" alt="Current Image">
                            </div>
                            <div class="form-text text-danger">Accepted Formats: JPG, JPEG, PNG, BMP</div>
                            <div class="modal-footer">
                                <button type="button" class="btn btn-light border" onclick="hideModal2()">Close</button>
                                <button type="submit" class="btn btn-primary">Save Changes</button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>

@include('includes.footer_script')
</body>
<script>
    function showModal1() {
        const modal = document.getElementById('newDepartmentModal');
        modal.classList.remove('d-none');
        modal.classList.add('d-block', 'show');
    }

    function hideModal1() {
        const modal = document.getElementById('newDepartmentModal');
        modal.classList.remove('d-block', 'show');
        modal.classList.add('d-none');
    }

    // Modified showModal2 to populate data for editing
    function showModal2(id, name, imageUrl) {
        const modal = document.getElementById('EditDepartmentModal');
        const form = document.getElementById('editDepartmentForm');
        const departmentIdInput = document.getElementById('editDepartmentId');
        const departmentNameInput = document.getElementById('editDepartmentName');
        const currentDepartmentImage = document.getElementById('currentDepartmentImage');

        // Populate the form fields
        departmentIdInput.value = id;
        departmentNameInput.value = name;
        form.action = `/department/${id}`; // Set the form action for update

        if (imageUrl && imageUrl.includes('storage')) { // Check if a valid image URL exists
            currentDepartmentImage.src = imageUrl;
            currentDepartmentImage.style.display = 'block';
        } else {
            currentDepartmentImage.style.display = 'none';
        }

        modal.classList.remove('d-none');
        modal.classList.add('d-block', 'show');
    }

    function hideModal2() {
        const modal = document.getElementById('EditDepartmentModal');
        modal.classList.remove('d-block', 'show');
        modal.classList.add('d-none');
    }

    // Function to toggle filters (already present, keeping it for completeness)
    function toggleFilters() {
        const filterSection = document.getElementById('filterSection');
        filterSection.classList.toggle('d-none');
    }

    // Search functionality
    $(document).ready(function() {
        $('#searchInput').on('keyup', function() {
            const searchText = $(this).val().toLowerCase();
            $('#departmentTable tbody tr').each(function() {
                const departmentName = $(this).find('.department-name').text().toLowerCase();
                if (departmentName.includes(searchText)) {
                    $(this).show();
                } else {
                    $(this).hide();
                }
            });
        });

        // Handle records per page dropdown change
        $('#recordsPerPage').on('change', function() {
            const recordsToShow = parseInt($(this).val());
            const totalRows = $('#departmentTable tbody tr').length;

            $('#departmentTable tbody tr').each(function(index) {
                if (index < recordsToShow) {
                    $(this).show();
                } else {
                    $(this).hide();
                }
            });

            // Update pagination display (if you're using custom pagination)
            updatePagination(recordsToShow);
        });

        // Initial call to hide extra rows if default recordsPerPage is less than total rows
        $('#recordsPerPage').trigger('change');

        // Function to update pagination information (customize as per your actual pagination logic)
        function updatePagination(recordsPerPage) {
            const totalRows = $('#departmentTable tbody tr:visible').length; // Count only visible rows
            const firstItem = totalRows > 0 ? 1 : 0;
            const lastItem = Math.min(recordsPerPage, totalRows);

            // Update the "Showing X of Y entries" text
            $('.paginationpartstock small').text(`Showing ${firstItem} to ${lastItem} of ${totalRows} entries`);

            // This part is for dynamic pagination links, which usually requires server-side handling.
            // If you have a custom client-side pagination, you'll need more logic here.
            // For now, it will just show "1" as active if less than recordsPerPage, or more pages if many records.
            const totalPages = Math.ceil(totalRows / recordsPerPage);
            const paginationUl = $('.paginationpartstock .pagination');
            paginationUl.empty(); // Clear existing pagination

            if (totalPages > 0) {
                // Add previous button
                paginationUl.append('<li class="page-item disabled"><a class="page-link" href="#">‹</a></li>');

                // Add page 1 (assuming only page 1 is shown for client-side filtering)
                paginationUl.append('<li class="page-item active"><a class="page-link bg-primary-custom" href="#">1</a></li>');

                // Add next button (disabled if only one page)
                paginationUl.append(`<li class="page-item ${totalPages === 1 ? 'disabled' : ''}"><a class="page-link" href="#">›</a></li>`);
            }
        }
    });
</script>

</html>