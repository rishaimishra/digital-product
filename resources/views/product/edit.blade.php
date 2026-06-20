@extends('layouts.app')

@section('title')
<title>Admin || Edit Product</title>
@endsection

@section('style')
@include('includes.style')
<style>
label {
    font-size: 16px;
    font-weight: bold;
    margin-bottom: 5px;
}
.required:after {
    content: " *";
    color: red;
}
.image-preview {
    margin-top: 10px;
    max-width: 200px;
}
.image-preview img {
    width: 100%;
    height: auto;
    border: 1px solid #ddd;
    border-radius: 5px;
    padding: 5px;
}
.current-image {
    max-width: 150px;
    margin-top: 10px;
}
.current-image img {
    width: 100%;
    height: auto;
    border: 1px solid #ddd;
    border-radius: 5px;
    padding: 5px;
}
</style>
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
              <h5 class="m-b-10">Edit Product</h5>
            </div>
            <ul class="breadcrumb">
              <li class="breadcrumb-item"><a href="#">Home</a></li>
              <li class="breadcrumb-item"><a href="{{ route('manage.product') }}">Products</a></li>
              <li class="breadcrumb-item active" aria-current="page">Edit</li>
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
            <h5 class="mb-0">Edit Product</h5>
            <a href="{{ route('manage.product') }}" class="btn btn-secondary btn-sm">Back</a>
          </div>

          <div class="card-body">
            <form action="{{ route('manage.product.update', $data->id) }}" method="POST" enctype="multipart/form-data">
              @csrf

              <div class="row g-3">

                <div class="col-md-12">
                  <label class="required">Product Name</label>
                  <input type="text" class="form-control" name="product_name"
                         placeholder="Enter product name" value="{{ old('product_name', $data->product_name) }}" required>
                </div>

                <div class="col-md-12">
                  <label>Slug (Optional, auto-generated if left empty)</label>
                  <input type="text" class="form-control" name="slug"
                         placeholder="Enter product-slug (e.g. my-product-name)" value="{{ old('slug', $data->slug) }}">
                </div>

                <div class="col-md-12">
                  <label class="required">Product Description</label>
                  <textarea class="form-control tinymce-editor" name="product_description"
                            placeholder="Enter product description" rows="4" required>{{ old('product_description', $data->product_description) }}</textarea>
                </div>

                <div class="col-md-6">
                  <label class="required">Product Price</label>
                  <div class="input-group">
                    <span class="input-group-text">₹</span>
                    <input type="number" step="0.01" class="form-control" name="product_price"
                           placeholder="Enter price" value="{{ old('product_price', $data->product_price) }}" required>
                  </div>
                </div>

                <div class="col-md-6">
                  <label>Important Link (Optional)</label>
                  <input type="url" class="form-control" name="important_link"
                         placeholder="https://example.com" value="{{ old('important_link', $data->important_link) }}">
                  <small class="text-muted">Enter full URL including http:// or https://</small>
                </div>

                <div class="col-md-12">
                  <label>Current Image</label>
                  <div class="current-image">
                    @if($data->product_image && file_exists("storage/app/public/product/" . $data->product_image))
                      <img src="{{ asset('storage/app/public/product/' . $data->product_image) }}" alt="Current Image">
                    @else
                      <p class="text-muted">No image available</p>
                    @endif
                  </div>
                </div>

                <div class="col-md-12">
                  <label>Change Image (Optional)</label>
                  <input type="file" class="form-control" name="image" id="image" 
                         onchange="previewImage()">
                  <small class="text-muted">Leave empty to keep current image. Allowed: jpeg, png, jpg, gif (Max: 2MB)</small>
                  <div class="image-preview" style="display: none;">
                    <img id="preview_img" alt="Preview">
                  </div>
                </div>

                <div class="col-md-12">
                  <label>Current Attachment</label>
                  <div>
                    @if($data->attachment && file_exists("storage/app/public/product/" . $data->attachment))
                      <a href="{{ asset('storage/app/public/product/' . $data->attachment) }}" target="_blank" class="btn btn-sm btn-outline-primary">
                        <i class="fas fa-paperclip"></i> View Current Attachment ({{ $data->attachment }})
                      </a>
                    @else
                      <span class="text-muted">No attachment uploaded</span>
                    @endif
                  </div>
                </div>

                <div class="col-md-12">
                  <label>Change Attachment (Optional)</label>
                  <input type="file" class="form-control" name="attachment" id="attachment">
                  <small class="text-muted">Leave empty to keep current attachment. Allowed: pdf, zip, rar, doc, docx, xls, xlsx, jpg, png (Max: 10MB)</small>
                </div>

                <div class="col-md-12 mt-3">
                  <button type="submit" class="btn btn-primary">Update Product</button>
                  <a href="{{ route('manage.product') }}" class="btn btn-secondary">Cancel</a>
                </div>

              </div>
            </form>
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
<!-- TinyMCE Script -->
<script src="https://cdnjs.cloudflare.com/ajax/libs/tinymce/7.2.1/tinymce.min.js"></script>
<script>
// Make sure jQuery is loaded first
$(document).ready(function() {
    // Initialize TinyMCE without removing required attribute issues
    if (typeof tinymce !== 'undefined') {
        tinymce.init({
            selector: 'textarea.tinymce-editor',
            license_key: 'gpl',
            plugins: 'advlist autolink lists link image charmap preview anchor searchreplace visualblocks code fullscreen insertdatetime media table help wordcount',
            toolbar: 'undo redo | blocks | bold italic backcolor | alignleft aligncenter alignright alignjustify | bullist numlist outdent indent | removeformat | help',
            height: 300,
            setup: function(editor) {
                editor.on('init', function() {
                    // Remove required attribute from hidden textarea to avoid validation issues
                    editor.getElement().removeAttribute('required');
                });
            }
        });
    }
    
    // Image preview function
    window.previewImage = function(){
        const file = document.getElementById('image').files[0];
        if(file){
            const url = URL.createObjectURL(file);
            $('#preview_img').attr('src', url);
            $('.image-preview').show();
        } else {
            $('.image-preview').hide();
        }
    }
});
</script>
@endsection