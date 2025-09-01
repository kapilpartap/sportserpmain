<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Categories-Brand</title>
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
        <div class="container-fluid">
          <div class="heading_container d-flex justify-content-start align-items-center">
            <h1 class="fs-5 text-black mt-2 ">Category/Brand |  <i class="bi bi-house fs-5 text-dark"></i>
            </h1>
          </div>
          <div class="card_container p-1 row ">


            <div class="col-6 p-1">
              <div class="card p-0">
                <div class="card-header d-flex justify-content-between p-0">
                  <div class="card_header_left d-flex align-items-center p-2">
                    <img src={{asset ('images/gear.png') }} alt="" class="p-2">
                    <h2 class="text-primary fs-7 mb-0 tablea">Category</h2>
                  </div>
                  <div class="card_header_right d-flex align-items-center">
                    <select name="category_quantity" id="category_quantity" class="p-1 rounded category_quantity m-1">
                      <option value="10">10</option>
                      <option value="20">20</option>
                      <option value="30">30</option>
                      <option value="40">40</option>
                    </select>
                  <!--  <input type="text" class="card_search_list fs-6 p-1 rounded" placeholder="Search List...">-->
                    <button class="bg-primary text-white rounded border-0 p-1 m-1" onclick="showModal1()">Create
                      New</button>
                    <div id="newCategoryModal" class="modal d-none" tabindex="-1">
                      <div class="modal-dialog modal-dialog-centered">
                        <div class="modal-content">
                          <div class="modal-header py-2">
                            <h6 class="modal-title">New Category</h6>
                            <button type="button" class="btn-close" onclick="hideModal1()" aria-label="Close"></button>
                          </div>

                          <div class="modal-body">
                          <form id="categoryForm" method="POST" action="{{ route('categories_store') }}" enctype="multipart/form-data">
  @csrf
  <!-- Department -->
  <div class="mb-3">
    <label class="form-label fw-bold">Department<span class="text-danger">*</span></label>
    <select name="department" class="form-select">
      <option value="" selected>Select Department</option>
      <option value="Other">Other</option>
      
    </select>
  </div>

  <!-- Category Name -->
  <div class="mb-3">
    <label class="form-label fw-bold">Category Name<span class="text-danger">*</span></label>
    <input type="text" name="category_name" class="form-control" placeholder="Enter Category Name" required>
  </div>

  <!-- Category Code -->
  <div class="mb-3">
    <label class="form-label fw-bold">Category Code</label>
    <input type="text" name="category_code" class="form-control" placeholder="Enter Category Code">
  </div>

  <!-- Parent Category -->
  <div class="mb-3">
    <label class="form-label fw-bold mb-0">Parent Category</label>
    <small class="text-muted d-block mb-1">(Category & Subcategory Selection)</small>
    <select name="parent_category" class="form-select">
      <option value="" selected>Select Parent Category</option>
      <option value="Membership">Membership</option>
      <option value="Guest Entry">Guest Entry</option>
    </select>
  </div>

  <!-- Description -->
  <div class="mb-3">
    <label class="form-label fw-bold">Description</label>
    <textarea name="description" class="form-control" rows="2" placeholder="Enter Description"></textarea>
  </div>

  <!-- Upload Image -->
  <div class="mb-1">
    <label class="form-label fw-bold">Upload Image</label>
    <input type="file" name="image" class="form-control" accept=".jpg,.jpeg,.png,.bmp">
  </div>
  <div class="form-text text-danger">Accepted Formats: JPG, JPEG, PNG, BMP</div>

  <!-- Submit Button -->
  <div class="modal-footer">
                            {{-- <button class="btn btn-light border" onclick="hideModal()">Close</button> --}}
                            <button class="btn btn-primary">Save</button>
                          </div>
</form>

                          </div>

                        
                        </div>
                      </div>
                    </div>
                  </div>
                </div>
                <div class="card-body p-0">
      <table id="categoryTable" class="table table-striped" data-toggle="table" data-toolbar="#toolbar" data-search="true" data-show-refresh="true" data-show-toggle="true" data-show-fullscreen="false" data-show-columns="true" data-show-columns-toggle-all="true" data-detail-view="false" data-show-export="true" data-click-to-select="true" data-detail-formatter="detailFormatter" data-minimum-count-columns="2" data-show-pagination-switch="true" data-pagination="true" data-id-field="id" data-page-list="[10, 25, 50, 100, 500, 1000 ,all]" data-show-footer="true" data-response-handler="responseHandler">
  <thead>
    <tr>
      <th><input type="checkbox" id="selectAll"></th>
      <th>#</th>
      <th>Image</th>
      <th>Name</th>
      <th>Code</th>
      <th>Description</th>
      <th>Parent Category</th>
      <th>Actions</th>
    </tr>
  </thead>
  <tbody>
    @foreach($categories as $index => $category)
    <tr>
      <td><input type="checkbox" class="row-checkbox" data-id="{{ $category->id }}"></td>
      <td>{{ $index + 1 }}</td>
      <td><img src="{{ asset('storage/'.$category->image) }}" width="40" /></td>
      <td>{{ $category->category_name }}</td>
      <td>{{ $category->category_code }}</td>
      <td>{{ $category->description }}</td>
      <td>{{ $category->parent_category }}</td>
      <td>
      <button class="btn btn-sm me-1" 
  onclick="showEditModal(event, {{ $category->id }})"
  data-id="{{ $category->id }}"
  data-name="{{ $category->category_name }}"
  data-code="{{ $category->category_code }}"
  data-desc="{{ $category->description }}"
  data-parent="{{ $category->parent_category }}">

  <i class="fas fa-edit"></i>
</button>
<button class="btn btn-sm" onclick="deleteCategory({{ $category->id }})">
  <i class="fas fa-trash"></i>
</button>

      </td>
    </tr>
    @endforeach
  </tbody>
</table>


              <!--    <div class="d-flex justify-content-between align-items-center p-2">
                    <small class="text-muted">Showing 1 to 10 of 12 entries</small>
                    <div aria-label="Page navigation example">
                      <ul class="pagination pagination-sm mb-0">
                        <li class="page-item disabled">
                          <a class="page-link" href="#" aria-label="Previous">
                            <span aria-hidden="true">&lt;</span>
                          </a>
                        </li>
                        <li class="page-item active"><a class="page-link bg-primary" href="#">1</a></li>
                        <li class="page-item">
                          <a class="page-link" href="#" aria-label="Next">
                            <span aria-hidden="true">&gt;</span>
                          </a>
                        </li>
                      </ul>
                    </div>
                  </div>-->
                </div>
              </div>
            </div>


            <div class="col-6 p-1">
              <div class="card p-0">
                <div class="card-header d-flex justify-content-between p-0">
                  <div class="card_header_left d-flex align-items-center p-2">
                    <img src={{asset ('images/gear.png') }} alt="" class="p-2">
                    <h2 class="text-primary fs-7 mb-0 tablea">Brand</h2>
                  </div>
                  <div class="card_header_right d-flex align-items-center">
                    <select name="category_quantity" id="category_quantity" class="p-1 rounded category_quantity m-1">
                      <option value="10">10</option>
                      <option value="20">20</option>
                      <option value="30">30</option>
                      <option value="40">40</option>
                    </select>
                <!--    <input type="text" class="card_search_list fs-6 p-1 rounded" placeholder="Search List...">-->
                    <button class="bg-primary text-white rounded border-0 p-1 m-1" onclick="showModal()">Create
                      New</button>

                    <!-- Modal (Initially Hidden) -->
                    <div id="brandModal" class="modal d-none" tabindex="-1">
                      <div class="modal-dialog modal-dialog-centered">
                        <div class="modal-content">
                          <div class="modal-header py-2">
                            <h6 class="modal-title">New Brand</h6>
                            <button type="button" class="btn-close" onclick="hideModal()" aria-label="Close"></button>
                          </div>

                          <div class="modal-body">
                          <form id="brandForm" method="POST" enctype="multipart/form-data">
  @csrf

  <!-- Brand Name -->
  <div class="mb-3">
    <label class="form-label fw-bold">Brand Name<span class="text-danger">*</span></label>
    <input type="text" name="brand_name" class="form-control" placeholder="Enter Brand Name" required>
  </div>

  <!-- Brand Code -->
  <div class="mb-3">
    <label class="form-label fw-bold">Brand Code<span class="text-danger">*</span></label>
    <input type="text" name="brand_code" class="form-control" placeholder="Enter Brand Code">
  </div>

  <!-- Parent Brand -->
  <div class="mb-3">
    <label class="form-label fw-bold">Parent Brand</label>
    <select name="parent_brand" class="form-select">
      <option value="">Select Parent Brand</option>
      <option value="swimkuk">Swim Kuk</option>
    </select>
  </div>

  <!-- Description -->
  <div class="mb-3">
    <label class="form-label fw-bold">Description</label>
    <textarea name="description" class="form-control" rows="2" placeholder="Enter Description"></textarea>
  </div>

  <!-- Upload Image -->
  <div class="mb-1">
    <label class="form-label fw-bold">Upload Image</label>
    <input type="file" name="image" class="form-control" accept=".jpg,.jpeg,.png,.bmp">
  </div>
  <div class="form-text text-danger">Accepted Formats: JPG, JPEG, PNG, BMP</div>

  <!-- Submit Button -->
  <div class="modal-footer">
    {{-- <button class="btn btn-light border" onclick="hideModal()">Close</button> --}}
    <button type="submit" class="btn btn-primary">Save</button>
  </div>
</form>

                          </div>
                        </div>
                      </div>
                    </div>
                  </div>
                </div>
                <div class="card-body p-0">
                  <table id="brandTable" class="table table-striped" data-toggle="table" data-toolbar="#toolbar" data-search="true" data-show-refresh="true" data-show-toggle="true" data-show-fullscreen="false" data-show-columns="true" data-show-columns-toggle-all="true" data-detail-view="false" data-show-export="true" data-click-to-select="true" data-detail-formatter="detailFormatter" data-minimum-count-columns="2" data-show-pagination-switch="true" data-pagination="true" data-id-field="id" data-page-list="[10, 25, 50, 100, 500, 1000 ,all]" data-show-footer="true" data-response-handler="responseHandler">
                    <thead>
                      <tr>
                        <th scope="col"><input type="checkbox" aria-label="Select all rows" class="invisible"></th>
                        <th scope="col" class="fs-7">#</th>
                        <th scope="col" class="fs-7">Image</th>
                        <th scope="col" class="fs-7">Name</th>
                        <th scope="col" class="fs-7">Code</th>
                        <th scope="col" class="fs-7">Description</th>
                        <th scope="col" class="fs-7">Parent Category</th>
                        <th scope="col" class="fs-7">Actions</th>
                      </tr>
                    </thead>
                    <tbody>
                    @foreach($brands as $index => $brand)
    <tr>
      <td><input type="checkbox" class="row-checkbox" data-id="{{ $brand->id }}"></td>
      <td>{{ $index + 1 }}</td>
      <td><img src="{{ asset('storage/'.$brand->image) }}" width="40" /></td>
      <td>{{ $brand->brand_name }}</td>
      <td>{{ $brand->brand_code }}</td>
      <td>{{ $brand->description }}</td>
      <td>{{ $brand->parent_brand }}</td>
      <td>
      <button class="btn btn-sm me-1" 
    onclick="showEditBrandModal({{ $brand->id }}, this)"
    data-id="{{ $brand->id }}"
    data-name="{{ $brand->brand_name }}"
    data-code="{{ $brand->brand_code }}"
    data-desc="{{ $brand->description }}"
    data-parent="{{ $brand->parent_brand }}">
  <i class="fas fa-edit"></i>
</button>

<button class="btn btn-sm" onclick="deleteBrand({{ $brand->id }})">
  <i class="fas fa-trash"></i>
</button>

      </td>
    </tr>
    @endforeach
                    </tbody>
                  </table>

              <!--    <div class="d-flex justify-content-between align-items-center p-2">
                    <small class="text-muted">Showing 1 to 10 of 12 entries</small>
                    <div aria-label="Page navigation example">
                      <ul class="pagination pagination-sm mb-0">
                        <li class="page-item disabled">
                          <a class="page-link" href="#" aria-label="Previous">
                            <span aria-hidden="true">&lt;</span>
                          </a>
                        </li>
                        <li class="page-item active"><a class="page-link bg-primary" href="#">1</a></li>
                        <li class="page-item">
                          <a class="page-link" href="#" aria-label="Next">
                            <span aria-hidden="true">&gt;</span>
                          </a>
                        </li>
                      </ul>
                    </div>
                  </div>-->
                </div>
              </div>

            </div>



          </div>

        </div>
      </div>
    </div>





  </div>
  </div>
  <!-- modals edit category -->
  <div id="editCategoryModal" class="modal d-none" tabindex="-1">
    <div class="modal-dialog modal-dialog-centered">
      <div class="modal-content">
        <div class="modal-header py-2">
          <h6 class="modal-title">Edit Category</h6>
          <button type="button" class="btn-close" onclick="hideEditModal()" aria-label="Close"></button>
        </div>

        <div class="modal-body">
        <form id="editCategoryForm" enctype="multipart/form-data" method="POST">
  <!-- Category Name -->
  <div class="mb-3">
    <label class="form-label fw-bold">Category Name<span class="text-danger">*</span></label>
    <input type="text" name="category_name" class="form-control" placeholder="Enter Category Name" required>
  </div>

  <!-- Category Code -->
  <div class="mb-3">
    <label class="form-label fw-bold">Category Code</label>
    <input type="text" name="category_code" class="form-control" placeholder="Enter Category Code">
  </div>

  <!-- Description -->
  <div class="mb-3">
    <label class="form-label fw-bold">Description</label>
    <textarea name="description" class="form-control" rows="2" placeholder="Enter Description"></textarea>
  </div>

  <!-- Parent Category -->
  <div class="mb-3">
    <label class="form-label fw-bold">Parent Category</label>
    <select name="parent_category" class="form-select">
      <option value="">Select Parent Category</option>
      <option value="Membership">Membership</option>
      <option value="Guest Entry">Guest Entry</option>
    </select>
  </div>

  <!-- Image -->
  <div class="mb-3">
    <label class="form-label fw-bold">Upload Image</label>
    <input type="file" name="image" class="form-control" accept=".jpg,.jpeg,.png,.bmp">
  </div>

  <div class="modal-footer">
    {{-- <button class="btn btn-light border" onclick="hideEditModal()">Close</button> --}}
    <button type="submit" class="btn btn-primary">Save</button>
  </div>
</form>

      </div>
    </div>
  </div>
  <!-- modal1 end -->
  <!-- Edit Brand Modal -->
  <div id="editBrandModal" class="modal d-none" tabindex="-1">
    <div class="modal-dialog modal-dialog-centered">
      <div class="modal-content">
        <div class="modal-header py-2">
          <h6 class="modal-title">Edit Brand</h6>
          <button type="button" class="btn-close" onclick="hideEditBrandModal()" aria-label="Close"></button>
        </div>

        <div class="modal-body">
        <form id="editBrandForm" enctype="multipart/form-data" method="POST">
  @csrf
  <!-- Brand Name -->
  <div class="mb-3">
    <label class="form-label fw-bold">Brand Name<span class="text-danger">*</span></label>
    <input type="text" name="brand_name" class="form-control" placeholder="Enter Brand Name" required>
  </div>

  <!-- Brand Code -->
  <div class="mb-3">
    <label class="form-label fw-bold">Brand Code<span class="text-danger">*</span></label>
    <input type="text" name="brand_code" class="form-control" placeholder="Enter Brand Code">
  </div>

  <!-- Parent Brand -->
  <div class="mb-3">
    <label class="form-label fw-bold">Parent Brand</label>
    <select name="parent_brand" class="form-select">
      <option value="">Select Parent Brand</option>
      <option value="swimkuk">Swim Kuk</option>
    </select>
  </div>

  <!-- Description -->
  <div class="mb-3">
    <label class="form-label fw-bold">Description</label>
    <textarea name="description" class="form-control" rows="2" placeholder="Enter Description"></textarea>
  </div>

  <!-- Upload Image -->
  <div class="mb-1">
    <label class="form-label fw-bold">Upload Image</label>
    <input type="file" name="image" class="form-control" accept=".jpg,.jpeg,.png,.bmp">
  </div>
  <div class="form-text text-danger">Accepted Formats: JPG, JPEG, PNG, BMP</div>

  <div class="modal-footer">
    {{-- <button type="button" class="btn btn-light border" onclick="hideEditBrandModal()">Close</button> --}}
    <button type="submit" class="btn text-white" style="background-color: #1F95D3;">Save</button>
  </div>
</form>

        </div>
      </div>
    </div>
  </div>
  <!-- modal2 end -->
  @include('includes.footer_script')
</body>

<script>
  function showModal1() {
    const modal = document.getElementById('newCategoryModal');
    modal.classList.remove('d-none');
    modal.classList.add('d-block', 'show');
  }

  function hideModal1() {
    const modal = document.getElementById('newCategoryModal');
    modal.classList.remove('d-block', 'show');
    modal.classList.add('d-none');
  }
  function showModal() {
    const modal = document.getElementById('brandModal');
    modal.classList.remove('d-none');
    modal.classList.add('d-block', 'show');
  }

  function hideModal() {
    const modal = document.getElementById('brandModal');
    modal.classList.remove('d-block', 'show');
    modal.classList.add('d-none');
  }
  function showEditModal(id) {
  const button = event.currentTarget;
  const modal = document.getElementById('editCategoryModal');

  modal.querySelector('input[name="category_name"]').value = button.getAttribute('data-name') || '';
  modal.querySelector('input[name="category_code"]').value = button.getAttribute('data-code') || '';
  modal.querySelector('textarea[name="description"]').value = button.getAttribute('data-desc') || '';
  modal.querySelector('select[name="parent_category"]').value = button.getAttribute('data-parent') || '';

  modal.setAttribute('data-id', id);
  modal.classList.remove('d-none');
  modal.classList.add('d-block', 'show');
}
 function hideEditModal() {
    const modal = document.getElementById('editCategoryModal');
    modal.classList.remove('d-block', 'show');
    modal.classList.add('d-none');
  }
  function showEditBrandModal(id, button) {
    console.log('Opening Edit Brand Modal for ID:', id); // ✅ Debug check

    const modal = document.getElementById('editBrandModal');
    if (!modal) return alert('Modal not found');

    // Fill modal inputs with button's data attributes
    modal.querySelector('input[name="brand_name"]').value = button.getAttribute('data-name') || '';
    modal.querySelector('input[name="brand_code"]').value = button.getAttribute('data-code') || '';
    modal.querySelector('textarea[name="description"]').value = button.getAttribute('data-desc') || '';
    modal.querySelector('select[name="parent_brand"]').value = button.getAttribute('data-parent') || '';

    modal.setAttribute('data-id', id);
    modal.classList.remove('d-none');
    modal.classList.add('d-block', 'show');
  }
 function hideEditBrandModal() {
    const modal = document.getElementById('editBrandModal');
    modal.classList.remove('d-block', 'show');
    modal.classList.add('d-none');
  }
</script>
<script>
  $('#categoryForm').on('submit', function (e) {
  e.preventDefault();

  let formData = new FormData(this);
  
  $.ajax({
    url: "{{ route('categories_store') }}",
    type: "POST",
    data: formData,
    processData: false,
    contentType: false,
    success: function (res) {
      alert(res.message);
      $('#newCategoryModal').removeClass('show d-block').addClass('d-none');
      $('#categoryForm')[0].reset();
      location.reload();
    },
    error: function (xhr) {
      alert("Error: " + (xhr.responseJSON?.message || "Failed to save category."));
    }
  });
});

  </script>
  <script>
$('#editCategoryForm').on('submit', function (e) {
  e.preventDefault();
  const form = this;
  const id = $('#editCategoryModal').attr('data-id');
  const formData = new FormData(form);

  $.ajax({
    url: `/categories/update/${id}`,
    type: 'POST',
    data: formData,
    processData: false,
    contentType: false,
    headers: {
      'X-CSRF-TOKEN': '{{ csrf_token() }}',
      'X-HTTP-Method-Override': 'PUT'
    },
    success: function (res) {
      alert(res.message || 'Updated!');
      $('#editCategoryModal').removeClass('d-block show').addClass('d-none');
      $('#editCategoryForm')[0].reset();
      location.reload();
    },
    error: function (xhr) {
      alert("Error: " + (xhr.responseJSON?.message || "Validation failed."));
    }
  });
});

function deleteCategory(id) {
  if (!confirm("Are you sure you want to delete this category?")) return;

  $.ajax({
    url: `/categories/delete/${id}`,
    type: 'POST',
    data: {
      _method: 'DELETE',
      _token: '{{ csrf_token() }}'
    },
    success: function (res) {
      alert(res.message || "Category deleted successfully!");
      location.reload();
    },
    error: function (xhr) {
      alert("Error: " + (xhr.responseJSON?.message || "Failed to delete category."));
    }
  });
}

</script>

<script>
  $('#brandForm').on('submit', function (e) {
  e.preventDefault();

  const formData = new FormData(this);

  $.ajax({
    url: "{{ route('brands_store') }}", // Define this route in your web.php
    type: "POST",
    data: formData,
    processData: false,
    contentType: false,
    success: function (res) {
      alert(res.message || 'Brand added!');
      $('#brandModal').removeClass('d-block show').addClass('d-none');
      $('#brandForm')[0].reset();
      location.reload();
    },
    error: function (xhr) {
      alert("Error: " + (xhr.responseJSON?.message || "Failed to save brand."));
    }
  });
});

function deleteBrand(id) {
  if (!confirm("Are you sure you want to delete this brand?")) return;

  $.ajax({
    url: `/brands/delete/${id}`,
    type: 'POST',
    data: {
      _method: 'DELETE',
      _token: '{{ csrf_token() }}'
    },
    success: function (res) {
      alert(res.message || "Brand deleted successfully!");
      location.reload();
    },
    error: function (xhr) {
      alert("Error: " + (xhr.responseJSON?.message || "Failed to delete brand."));
    }
  });
}


  </script>
  <script>
  $(document).ready(function () {
    // Handle category table page size change
    $('#category_quantity').on('change', function () {
      const limit = parseInt($(this).val());
      $('#categoryTable').bootstrapTable('refreshOptions', {
        pageSize: limit
      });
    });

    // Handle brand table page size change
    $('#brand_quantity').on('change', function () {
      const limit = parseInt($(this).val());
      $('#brandTable').bootstrapTable('refreshOptions', {
        pageSize: limit
      });
    });
  });
</script>

</html>