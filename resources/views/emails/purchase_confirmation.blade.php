<!DOCTYPE html>
<html>
<head>
  <meta charset="utf-8">
  <title>Your DevStore Purchase Confirmation</title>
  <style>
    body {
      font-family: 'Outfit', 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
      line-height: 1.6;
      background-color: #f8fafc;
      color: #334155;
      margin: 0;
      padding: 0;
    }
    .wrapper {
      width: 100%;
      background-color: #f8fafc;
      padding: 2.5rem 0;
    }
    .container {
      max-width: 600px;
      margin: 0 auto;
      background-color: #ffffff;
      border: 1px solid #f1f5f9;
      border-radius: 16px;
      overflow: hidden;
      box-shadow: 0 4px 12px rgba(0, 0, 0, 0.03);
    }
    .header {
      background-color: #2563eb;
      color: #ffffff;
      padding: 2.5rem 2rem;
      text-align: center;
    }
    .header h1 {
      margin: 0;
      font-size: 1.75rem;
      font-weight: 800;
    }
    .header p {
      margin: 0.5rem 0 0 0;
      font-size: 1rem;
      opacity: 0.9;
    }
    .content {
      padding: 2.5rem 2rem;
    }
    .content h2 {
      color: #0f172a;
      font-size: 1.25rem;
      margin-top: 0;
      margin-bottom: 1.5rem;
    }
    .order-info {
      background-color: #f8fafc;
      border-radius: 8px;
      padding: 1rem 1.25rem;
      margin-bottom: 2rem;
      font-size: 0.9rem;
    }
    .order-info table {
      width: 100%;
    }
    .order-info td {
      padding: 0.25rem 0;
    }
    .order-info td.label {
      font-weight: 600;
      color: #64748b;
      width: 35%;
    }
    .order-info td.val {
      color: #0f172a;
      text-align: right;
    }
    .products-table {
      width: 100%;
      border-collapse: collapse;
      margin-bottom: 2rem;
    }
    .products-table th {
      background-color: #f1f5f9;
      color: #475569;
      font-weight: 600;
      font-size: 0.85rem;
      text-transform: uppercase;
      text-align: left;
      padding: 0.75rem 1rem;
      border-bottom: 1px solid #e2e8f0;
    }
    .products-table td {
      padding: 1rem;
      border-bottom: 1px solid #f1f5f9;
      font-size: 0.95rem;
    }
    .product-title {
      font-weight: 600;
      color: #0f172a;
      margin-bottom: 0.25rem;
    }
    .product-links {
      font-size: 0.85rem;
    }
    .btn-download {
      display: inline-block;
      background-color: #2563eb;
      color: #ffffff !important;
      text-decoration: none;
      font-weight: 600;
      padding: 0.4rem 0.8rem;
      border-radius: 4px;
      margin-right: 0.5rem;
      font-size: 0.8rem;
    }
    .btn-download:hover {
      background-color: #1d4ed8;
    }
    .btn-demo {
      display: inline-block;
      background-color: #ffffff;
      color: #2563eb !important;
      border: 1px solid #2563eb;
      text-decoration: none;
      font-weight: 600;
      padding: 0.4rem 0.8rem;
      border-radius: 4px;
      font-size: 0.8rem;
    }
    .btn-demo:hover {
      background-color: #eff6ff;
    }
    .footer {
      background-color: #0f172a;
      color: #94a3b8;
      text-align: center;
      padding: 2rem;
      font-size: 0.8rem;
    }
    .footer a {
      color: #ffffff;
      text-decoration: none;
    }
  </style>
</head>
<body>
  <div class="wrapper">
    <div class="container">
      
      <!-- Email Header -->
      <div class="header">
        <h1>DevStore</h1>
        <p>Your Digital Products Purchase Confirmation</p>
      </div>
      
      <!-- Email Content -->
      <div class="content">
        <h2>Thank you for your order, {{ $order->name }}!</h2>
        <p>We are excited to confirm your payment has been processed successfully. Below you'll find the details of your purchase along with links to download your products.</p>
        
        <!-- Order Summary Details -->
        <div class="order-info">
          <table>
            <tr>
              <td class="label">Order ID:</td>
              <td class="val">#{{ $order->id }}</td>
            </tr>
            <tr>
              <td class="label">Payment ID:</td>
              <td class="val"><code>{{ $order->payment_id }}</code></td>
            </tr>
            <tr>
              <td class="label">Total Paid:</td>
              <td class="val"><strong>₹{{ number_format($order->amount, 2) }}</strong></td>
            </tr>
            <tr>
              <td class="label">Date:</td>
              <td class="val">{{ $order->created_at->format('M d, Y h:i A') }}</td>
            </tr>
          </table>
        </div>
        
        <!-- Products & Downloads -->
        <h2>Purchased Items</h2>
        <table class="products-table">
          <thead>
            <tr>
              <th width="60%">Product</th>
              <th width="40%">Links / Actions</th>
            </tr>
          </thead>
          <tbody>
            @foreach($order->items as $item)
              @php
                // Fetch product from DB to ensure freshest download links
                $product = \App\Models\Product::find($item['id']);
                $attachmentFile = $product ? $product->attachment : ($item['attachment'] ?? null);
                $demoLink = $product ? $product->important_link : ($item['important_link'] ?? null);
                $name = $product ? $product->product_name : $item['name'];
              @endphp
              <tr>
                <td>
                  <div class="product-title">{{ $name }}</div>
                </td>
                <td>
                  <div class="product-links">
                    @if($attachmentFile && file_exists(base_path("storage/app/public/product/" . $attachmentFile)))
                      <a href="{{ asset('storage/app/public/product/' . $attachmentFile) }}" class="btn-download" target="_blank">Download Files</a>
                    @else
                      <span style="color: #94a3b8; font-size: 0.8rem; display: block; margin-bottom: 0.25rem;">No attachment available</span>
                    @endif
                    
                    @if($demoLink)
                      <a href="{{ $demoLink }}" class="btn-demo" target="_blank">Demo Link</a>
                    @endif
                  </div>
                </td>
              </tr>
            @endforeach
          </tbody>
        </table>
        
        <p>If you have any questions or need technical support with your purchase, feel free to reply to this email.</p>
        
      </div>
      
      <!-- Email Footer -->
      <div class="footer">
        <p>&copy; {{ date('Y') }} DevStore. All rights reserved.</p>
        <p>123 Developer Street, Code City, Webland 12345</p>
      </div>
      
    </div>
  </div>
</body>
</html>
