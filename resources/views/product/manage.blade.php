@extends('layouts.app')

@section('title')
<title>Admin || Manage Products</title>
@endsection

@section('style')
@include('includes.style')
@endsection

@section('body')
@include('includes.sidebar')

<div class="pc-container">
  <div class="pc-content">

    <!-- Breadcrumb -->
    <div class="page-header">
      <div class="page-block">
        <div class="row align-items-center">
          <div class="col-md-12">
            <div class="page-header-title">
              <h5 class="m-b-10">Manage Products</h5>
            </div>
            <ul class="breadcrumb">
              <li class="breadcrumb-item"><a href="#">Home</a></li>
              <li class="breadcrumb-item active" aria-current="page">Products</li>
            </ul>
          </div>
        </div>
      </div>
    </div>
    <!-- End Breadcrumb -->

    <div class="row">
      <div class="col-sm-12">
        <div class="card">

          <div class="card-header d-flex justify-content-between align-items-center">
            <h5 class="mb-0">Manage Products</h5>
            <a href="{{ route('manage.product.add') }}" class="btn btn-primary btn-sm">+ Add Product</a>
          </div>

          <div class="card-body">
            @include('includes.message')

            <div class="table-responsive">
              <table class="table table-bordered" id="table_id">
                <thead>
                  <tr>
                    <th width="5%">ID</th>
                    <th width="15%">Product Name</th>
                    <th width="10%">Slug</th>
                    <th width="15%">Description</th>
                    <th width="10%">Price</th>
                    <th width="10%">Image</th>
                    <th width="10%">Attachment</th>
                    <th width="10%">Important Link</th>
                    <th width="5%">Status</th>
                    <th width="10%">Action</th>
                  </tr>
                </thead>
                <tbody>
                  @foreach(@$data as $value)
                  <tr>
                    <td>{{ @$loop->iteration }}</td>
                    <td>{{ @$value->product_name }}</td>
                    <td><code>{{ @$value->slug }}</code></td>
                    <td>{!! Str::limit(@$value->product_description, 60) !!}</td>
                    <td>₹ {{ number_format(@$value->product_price, 2) }}</td>
                    <td>
                      @if(@$value->product_image && file_exists("storage/app/public/product/" . $value->product_image))
                        <img src="{{ asset('storage/app/public/product/' . $value->product_image) }}" 
                             style="width: 50px; height: 50px; object-fit: cover; border-radius: 5px;">
                      @else
                        <span class="text-muted">No Image</span>
                      @endif
                    </td>
                    <td>
                      @if(@$value->attachment && file_exists("storage/app/public/product/" . $value->attachment))
                        <a href="{{ asset('storage/app/public/product/' . $value->attachment) }}" target="_blank" class="btn btn-sm btn-secondary" title="View Attachment">
                          <i class="fas fa-paperclip"></i> View
                        </a>
                      @else
                        <span class="text-muted">N/A</span>
                      @endif
                    </td>
                    <td>
                      @if(@$value->important_link)
                        <a href="{{ $value->important_link }}" target="_blank" class="btn btn-sm btn-info">
                          <i class="fas fa-external-link-alt"></i> View
                        </a>
                      @else
                        <span class="text-muted">N/A</span>
                      @endif
                    </td>
                    <td>
                      @if(@$value->status == 'A')
                        <span class="badge bg-success">Active</span>
                      @else
                        <span class="badge bg-danger">Inactive</span>
                      @endif
                    </td>
                    <td>
                      <a href="{{ route('manage.product.edit', @$value->id) }}" 
                         class="btn btn-primary btn-sm" title="Edit">
                        <i class="fas fa-edit"></i>
                      </a>
                      <a href="{{ route('manage.product.change.status', @$value->id) }}" 
                         class="btn btn-warning btn-sm" title="Change Status">
                        <i class="fas fa-toggle-{{ @$value->status == 'A' ? 'off' : 'on' }}"></i>
                      </a>
                      <a href="{{ route('manage.product.delete', @$value->id) }}" 
                         onclick="return confirm('Are you sure you want to delete this product?')" 
                         class="btn btn-danger btn-sm" title="Delete">
                        <i class="fas fa-trash"></i>
                      </a>
                    </td>
                  </tr>
                  @endforeach
                </tbody>
              </table>
            </div>

          </div>

        </div>
      </div>
    </div>

  </div>
</div>

@endsection

@section('script')
@include('includes.script')
<script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
<!-- DataTables -->
<link rel="stylesheet" type="text/css" href="https://cdn.datatables.net/v/bs4/dt-1.10.20/datatables.min.css"/>
<script type="text/javascript" src="https://cdn.datatables.net/v/bs4/dt-1.10.20/datatables.min.js"></script>

<script>
$(document).ready(function() {
    $('#table_id').DataTable({
        "order": [[0, "desc"]]
    });
});
</script>
@endsection