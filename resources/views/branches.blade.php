<!DOCTYPE html>
<html lang="en">

<head>

  <meta charset="UTF-8">
  <meta name="csrf-token" content="{{ csrf_token() }}">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">

  <title>Branch Table</title>
 @include('includes.header_script')
 <link rel="stylesheet" href="{{ asset('css/style.css') }}">
</head>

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
           
            <div class="custom-wrapper">
              <div class="row">
               <div class="container-fluid pt-3">
  <div class="fixed-top-bar d-flex align-items-center mb-3">
    <span class="text-black fs-5 fw-medium">Branches List</span>
    <div class="divider mx-3"></div>
    <i class="bi bi-house fs-5 text-dark"></i>
  </div>
  
  <div class="card">
    <div class="card-header bg-primary text-white d-flex justify-content-between align-items-center">
      <h5 class="mb-0">Branches List</h5>
      <a href="{{route('branches_create')}}" class="btn btn-light btn-sm " >+ Add New</a>
    </div>
    <div class="card-body p-0">
      <div class="table-responsive">
        <table id="contact-table" class="table table-striped" data-toggle="table" data-toolbar="#toolbar" data-search="true" data-show-refresh="true" data-show-toggle="true" data-show-fullscreen="false" data-show-columns="true" data-show-columns-toggle-all="true" data-detail-view="false" data-show-export="true" data-click-to-select="true" data-detail-formatter="detailFormatter" data-minimum-count-columns="2" data-show-pagination-switch="true" data-pagination="true" data-id-field="id" data-page-list="[10, 25, 50, 100, 500, 1000 ,all]" data-show-footer="true" data-response-handler="responseHandler">
          <thead class="table-primary">
            <tr>
            <th><input type="checkbox" /></th>
              <th>Sr. No.</th>
              <th data-sortable="true">Branch Name</th>
              <th data-sortable="true">Address</th>
              <th data-sortable="true">City</th>
              <th data-visible="false" data-sortable="true">State</th>
              <th data-visible="false" data-sortable="true">Pincode</th>
              <th data-sortable="true">Name</th>
              <th data-sortable="true">Contact No.</th>
              <th data-sortable="true">Email</th>
              <th data-visible="false" data-sortable="true">Latitude</th>
              <th data-visible="false" data-sortable="true">Longtitude</th>
              <th data-sortable="true">Opening Time</th>
              <th data-sortable="true">Closing Time</th>
              <th>Actions</th>
            </tr>
          </thead>
          <tbody>
         
 @foreach ($branches as $key => $branch)
 <tr>
       <td><input type="checkbox" /></td>
        <td>{{ $key + 1 }}</td>
        <td>{{$branch->name}}</td>
        <td>{{$branch->address}}</td>
        <td>{{$branch->city}}</td>
        <td>{{$branch->state}}</td>
        <td>{{$branch->pincode}}</td>
        <td>{{$branch->contact_name}}</td>
        <td>{{$branch->mobile_no}}</td>
        <td>{{$branch->email}}</td>
        <td>{{$branch->latitude}}</td>
        <td>{{$branch->longitude}}</td>
        <td>{{$branch->opening_time}}</td>
        <td>{{$branch->closing_time}}</td>
          <td>
            <div class="btn-group" role="group">
                <a href="{{route('view_branches', $branch->id)}}" class="btn btn-sm me-1" title="View">
                    <i class="bi bi-eye"></i>
                </a>
                <a href="{{route('edit_branches', $branch->id)}}" class="btn btn-sm me-1" title="Edit">
                    <i class="fas fa-edit"></i>
                </a>
                <form action="{{ route('destroy_branches', $branch->id) }}" method="POST" onsubmit="return confirm('Are you sure?')" style="display:inline;">
    @csrf
    @method('DELETE')
    <button type="submit" class="btn btn-sm me-1" title="Delete">
        <i class="fas fa-trash"></i>
    </button>
</form>

            </div>
        </td>
</tr>
 @endforeach

</tbody>
        </table>
      </div>
    </div>
  </div>



<!-- Add Modal -->
@include('includes.footer_script')

</body>
</html>