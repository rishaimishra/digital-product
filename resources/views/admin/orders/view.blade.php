@extends('layouts.app')

@section('title')
<title>Admin || Order Details #{{ $order->id }}</title>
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
              <h5 class="m-b-10">Order Details</h5>
            </div>
            <ul class="breadcrumb">
              <li class="breadcrumb-item"><a href="#">Home</a></li>
              <li class="breadcrumb-item"><a href="{{ route('manage.operations.order.list') }}">Orders</a></li>
              <li class="breadcrumb-item" aria-current="page">Order #{{ $order->id }}</li>
            </ul>
          </div>
        </div>
      </div>
    </div>
    <!-- End Breadcrumb -->

    <div class="row">
      <div class="col-sm-12">
        <div class="card">
          @include('includes.message')

          <div class="card-body">
            <!-- Order Summary -->
            <div class="row mb-4">
              <div class="col-md-4">
                <div class="border p-3 rounded">
                  <h6 class="text-muted">Order ID</h6>
                  <h5>#{{ $order->id }}</h5>
                </div>
              </div>
              <div class="col-md-4">
                <div class="border p-3 rounded">
                  <h6 class="text-muted">Total Amount</h6>
                  <h5>₹{{ number_format($order->amount, 2) }}</h5>
                </div>
              </div>
              <div class="col-md-4">
                <div class="border p-3 rounded">
                  <h6 class="text-muted">Payment ID</h6>
                  <h5>{{ $order->payment_id ?? 'N/A' }}</h5>
                </div>
              </div>
            </div>

            <!-- Customer Details -->
            <div class="row mb-4">
              <div class="col-md-12">
                <div class="border p-3 rounded">
                  <h5 class="mb-3">Customer Details</h5>
                  <div class="row">
                    <div class="col-md-4">
                      <label class="text-muted">Name</label>
                      <p><strong>{{ $order->name }}</strong></p>
                    </div>
                    <div class="col-md-4">
                      <label class="text-muted">Email</label>
                      <p><strong>{{ $order->email }}</strong></p>
                    </div>
                    <div class="col-md-4">
                      <label class="text-muted">Phone</label>
                      <p><strong>{{ $order->phone }}</strong></p>
                    </div>
                  </div>
                </div>
              </div>
            </div>

            <!-- Order Items -->
            <div class="row">
              <div class="col-md-12">
                <div class="border p-3 rounded">
                  <h5 class="mb-3">Order Items</h5>
                  <div class="table-responsive">
                    <table class="table table-bordered">
                      <thead class="table-light">
                        <tr>
                          <th>#</th>
                          <th>Product Image</th>
                          <th>Product Name</th>
                          <th>Price</th>
                          <th>Quantity</th>
                          <th>Subtotal</th>
                        </tr>
                      </thead>
                      <tbody>
                        @php $total = 0; @endphp
                        @if(!empty($items) && is_array($items))
                          @foreach($items as $key => $item)
                          <tr>
                            <td>{{ $loop->iteration }}</td>
                            <td>
                              @if(isset($item['image']) && !empty($item['image']))
                                <img src="{{ asset('storage/app/public/product/' . $item['image']) }}" 
                                     alt="{{ $item['name'] ?? 'Product' }}" 
                                     style="width: 50px; height: 50px; object-fit: cover;">
                              @else
                                <span class="text-muted">No image</span>
                              @endif
                            </td>
                            <td>{{ $item['name'] ?? 'Unknown Product' }}</td>
                            <td>₹{{ number_format($item['price'] ?? 0, 2) }}</td>
                            <td>{{ $item['quantity'] ?? 1 }}</td>
                            <td>
                              @php
                                $price = $item['price'] ?? 0;
                                $qty = $item['quantity'] ?? 1;
                                $subtotal = $price * $qty;
                                $total += $subtotal;
                              @endphp
                              ₹{{ number_format($subtotal, 2) }}
                            </td>
                          </tr>
                          @endforeach
                        @else
                          <tr>
                            <td colspan="6" class="text-center">No items found</td>
                          </tr>
                        @endif
                      </tbody>
                      <tfoot>
                        <tr>
                          <td colspan="5" class="text-end"><strong>Grand Total:</strong></td>
                          <td><strong>₹{{ number_format($total > 0 ? $total : $order->amount, 2) }}</strong></td>
                        </tr>
                      </tfoot>
                    </table>
                  </div>
                </div>
              </div>
            </div>

            <!-- Action Buttons -->
            <div class="row mt-4">
              <div class="col-md-12">
                <a href="{{ route('manage.operations.order.list') }}" class="btn btn-secondary">
                  <i class="fas fa-arrow-left"></i> Back to Orders
                </a>
                <a href="{{ route('manage.operations.order.delete', $order->id) }}" 
                   class="btn btn-danger" 
                   onclick="return confirm('Delete this order?')">
                  <i class="fas fa-trash"></i> Delete Order
                </a>
              </div>
            </div>

          </div>
        </div>
      </div>
    </div>

  </div>
</div>

@include('includes.script')

<script>
$(document).ready(function () {
  // Any additional JavaScript
});
</script>
@endsection