<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Payment Successful - DevStore</title>
  
  <!-- Favicon -->
  <link rel="icon" type="image/svg+xml" href="data:image/svg+xml,<svg xmlns=%22http://www.w3.org/2000/svg%22 viewBox=%220 0 100 100%22><text y=%22.9em%22 font-size=%2290%22>⚡</text></svg>">

  <!-- Google Fonts -->
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=Outfit:wght@300;400;500;600;700;800;900&display=swap" rel="stylesheet">
  
  <!-- Bootstrap 5 CSS -->
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-QWTKZyjpPEjISv5WaRU9OFeRpok6YctnYmDr5pNlyT2bRjXh0JMhjY6hW+ALEwIH" crossorigin="anonymous">
  
  <!-- Bootstrap Icons -->
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
  
  <!-- Custom Stylesheet -->
  <link rel="stylesheet" href="{{ asset('public/css/style.css') }}">

  <style>
    .success-wrapper {
      padding: 9rem 0 6rem 0;
      min-height: 70vh;
    }
    .success-card {
      border: 1px solid var(--border-color);
      border-radius: 20px;
      box-shadow: var(--card-shadow);
      background-color: var(--bg-white);
      padding: 3.5rem 2.5rem;
      text-align: center;
    }
    .success-icon-wrapper {
      width: 80px;
      height: 80px;
      background-color: #d1fae5;
      color: #10b981;
      border-radius: 50%;
      display: inline-flex;
      align-items: center;
      justify-content: center;
      font-size: 3rem;
      margin-bottom: 2rem;
    }
    .success-title {
      font-size: 2.25rem;
      font-weight: 800;
      color: var(--text-dark);
      margin-bottom: 1rem;
    }
    .success-desc {
      color: var(--text-color);
      font-size: 1.1rem;
      margin-bottom: 3rem;
      max-width: 500px;
      margin-left: auto;
      margin-right: auto;
    }
    .receipt-details {
      background-color: var(--bg-light);
      border: 1px solid var(--border-color);
      border-radius: 12px;
      padding: 1.5rem;
      margin-bottom: 3rem;
    }
    .receipt-row {
      display: flex;
      justify-content: space-between;
      margin-bottom: 0.75rem;
      font-size: 0.95rem;
    }
    .receipt-row:last-child {
      margin-bottom: 0;
    }
    .receipt-row .label {
      color: var(--text-light);
      font-weight: 500;
    }
    .receipt-row .val {
      color: var(--text-dark);
      font-weight: 700;
    }
    .purchased-items-card {
      border: 1px solid var(--border-color);
      border-radius: 16px;
      background-color: var(--bg-white);
      overflow: hidden;
      margin-bottom: 3rem;
    }
    .item-row {
      display: flex;
      justify-content: space-between;
      align-items: center;
      padding: 1.25rem 1.5rem;
      border-bottom: 1px solid var(--border-color);
    }
    .item-row:last-child {
      border-bottom: none;
    }
    .item-name {
      font-weight: 700;
      color: var(--text-dark);
      font-size: 1.05rem;
    }
    .item-actions {
      display: flex;
      gap: 0.75rem;
    }
  </style>
</head>
<body>

  <!-- Navbar -->
  @include('includes.navbar_front')

  <main class="success-wrapper">
    <div class="container">
      <div class="row">
        <div class="col-lg-8 mx-auto">
          
          <div class="success-card">
            
            <!-- Icon -->
            <div class="success-icon-wrapper">
              <i class="bi bi-check-circle-fill"></i>
            </div>
            
            <h1 class="success-title">Payment Successful!</h1>
            <p class="success-desc">
              Thank you, <strong>{{ $order->name }}</strong>, for shopping with DevStore! Your payment was verified successfully and a copy of your purchase receipt with download credentials has been dispatched to <strong>{{ $order->email }}</strong>.
            </p>
            
            <!-- Receipt Card -->
            <div class="receipt-details text-start">
              <div class="receipt-row">
                <span class="label">Order ID:</span>
                <span class="val">#{{ $order->id }}</span>
              </div>
              <div class="receipt-row">
                <span class="label">Razorpay Transaction ID:</span>
                <span class="val"><code>{{ $order->payment_id }}</code></span>
              </div>
              <div class="receipt-row">
                <span class="label">Amount Paid:</span>
                <span class="val">₹{{ number_format($order->amount, 2) }}</span>
              </div>
              <div class="receipt-row">
                <span class="label">Date & Time:</span>
                <span class="val">{{ $order->created_at->format('M d, Y h:i A') }}</span>
              </div>
            </div>
            
            <!-- Download Section -->
            <h2 class="text-start font-weight-800 mb-3" style="font-size: 1.35rem;">Your Downloads</h2>
            <div class="purchased-items-card text-start">
              @foreach($order->items as $item)
                @php
                  // Fetch fresh fields from DB
                  $product = \App\Models\Product::find($item['id']);
                  $attachmentFile = $product ? $product->attachment : ($item['attachment'] ?? null);
                  $demoLink = $product ? $product->important_link : ($item['important_link'] ?? null);
                  $name = $product ? $product->product_name : $item['name'];
                @endphp
                <div class="item-row">
                  <div>
                    <div class="item-name">{{ $name }}</div>
                    <span class="text-muted font-size-xs">Digital Download Asset</span>
                  </div>
                  <div class="item-actions">
                    @if($attachmentFile && file_exists(base_path("storage/app/public/product/" . $attachmentFile)))
                      <a href="{{ asset('storage/app/public/product/' . $attachmentFile) }}" class="btn btn-sm btn-primary px-3 py-2 rounded-pill d-inline-flex align-items-center gap-1" style="font-size: 0.85rem;" target="_blank">
                        <i class="bi bi-cloud-arrow-down-fill"></i> Download Files
                      </a>
                    @else
                      <span class="text-muted font-size-sm align-self-center">No files to download</span>
                    @endif
                    
                    @if($demoLink)
                      <a href="{{ $demoLink }}" class="btn btn-sm btn-outline-primary px-3 py-2 rounded-pill d-inline-flex align-items-center gap-1" style="font-size: 0.85rem;" target="_blank">
                        <i class="bi bi-box-arrow-up-right"></i> Live Demo
                      </a>
                    @endif
                  </div>
                </div>
              @endforeach
            </div>
            
            <!-- Actions -->
            <a href="{{ route('home.page') }}" class="btn btn-primary px-5 py-3 rounded-pill">
              Continue Shopping <i class="bi bi-arrow-right-short ms-1" style="font-size: 1.15rem;"></i>
            </a>
            
          </div>
          
        </div>
      </div>
    </div>
  </main>

  <!-- Footer -->
  @include('includes.footer_front')

  <!-- Bootstrap 5 Bundle JS CDN -->
  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js" integrity="sha384-YvpcrYf0tY3lHB60NNkmXc5s9fDVZLESaAA55NDzOxhy9GkcIdslK1eN7N6jIeHz" crossorigin="anonymous"></script>

</body>
</html>
