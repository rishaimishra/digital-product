@extends('layouts.app')

@section('title')
<title>Admin || Manage Orders</title>
@endsection

@section('style')
@include('includes.style')
<!-- DataTables CSS -->
<link rel="stylesheet" href="https://cdn.datatables.net/1.13.6/css/jquery.dataTables.min.css">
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
              <h5 class="m-b-10">Manage Orders</h5>
            </div>
            <ul class="breadcrumb">
              <li class="breadcrumb-item"><a href="#">Home</a></li>
              <li class="breadcrumb-item" aria-current="page">Orders</li>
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
            <div class="dt-responsive table-responsive">
              <table id="orderTable" class="table table-striped table-bordered nowrap">
                <thead>
                  <tr>
                    <th>Order ID</th>
                    <th>Customer Name</th>
                    <th>Email</th>
                    <th>Phone</th>
                    <th>Items Qty</th>
                    <th>Total Amount</th>
                    <th>Action</th>
                  </tr>
                </thead>
                <tbody>
                  @foreach($orders as $order)
                  <tr>
                    <td>#{{ $order->id }}</td>
                    <td>{{ $order->name }}</td>
                    <td>{{ $order->email }}</td>
                    <td>{{ $order->phone }}</td>
                    <td>
                      @php
                        // Safely parse items
                        $items = [];
                        if ($order->items) {
                          if (is_array($order->items)) {
                            $items = $order->items;
                          } else {
                            $items = json_decode($order->items, true);
                          }
                        }
                        
                        $totalQty = 0;
                        if ($items && is_array($items)) {
                          foreach ($items as $item) {
                            // Count each product as 1, or if you have quantity field
                            $totalQty += isset($item['quantity']) ? $item['quantity'] : 1;
                          }
                        }
                      @endphp
                      {{ $totalQty }}
                    </td>
                    <td>₹{{ number_format($order->amount, 2) }}</td>
                    <td>
                      <a href="{{ route('manage.operations.order.view', $order->id) }}" 
                         class="btn btn-info btn-sm" title="View Details">
                        <i class="fas fa-eye"></i>
                      </a>
                      
                      <a href="{{ route('manage.operations.order.delete', $order->id) }}" 
                         class="btn btn-danger btn-sm" 
                         onclick="return confirm('Delete this order?')" 
                         title="Delete">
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

<!-- JS -->
<script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@4.6.2/dist/js/bootstrap.bundle.min.js"></script>
<script src="https://cdn.datatables.net/1.13.6/js/jquery.dataTables.min.js"></script>
@include('includes.script')

<script>
$(document).ready(function () {
  $('#orderTable').DataTable({
    order: [[0, 'desc']]
  });
});
</script>
@endsection