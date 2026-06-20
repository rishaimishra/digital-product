<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Checkout - DevStore</title>
  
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
    .checkout-wrapper {
      padding: 9rem 0 6rem 0;
      min-height: 70vh;
    }
    .checkout-card {
      border: 1px solid var(--border-color);
      border-radius: 16px;
      box-shadow: var(--card-shadow);
      background-color: var(--bg-white);
      padding: 2.5rem;
    }
    .checkout-title {
      font-size: 1.5rem;
      font-weight: 800;
      color: var(--text-dark);
      margin-bottom: 2rem;
      border-bottom: 1px solid var(--border-color);
      padding-bottom: 0.75rem;
    }
    .form-label {
      font-weight: 600;
      color: var(--text-dark);
      margin-bottom: 0.5rem;
    }
    .form-control {
      padding: 0.8rem 1.2rem;
      border-radius: 8px;
      border: 1px solid var(--border-color);
      background-color: #f8fafc;
      transition: all 0.2s ease;
    }
    .form-control:focus {
      background-color: var(--bg-white);
      border-color: var(--primary-color);
      box-shadow: 0 0 0 4px rgba(var(--primary-rgb), 0.1);
    }
    .order-summary-card {
      border: 1px solid var(--border-color);
      border-radius: 16px;
      box-shadow: var(--card-shadow);
      background-color: var(--bg-light);
      padding: 2rem;
    }
    .summary-item {
      display: flex;
      gap: 1rem;
      align-items: center;
      margin-bottom: 1.25rem;
      border-bottom: 1px solid rgba(0,0,0,0.03);
      padding-bottom: 1rem;
    }
    .summary-thumb {
      width: 60px;
      height: 40px;
      object-fit: cover;
      border-radius: 6px;
      border: 1px solid var(--border-color);
      flex-shrink: 0;
    }
    .summary-name {
      font-weight: 700;
      color: var(--text-dark);
      font-size: 0.95rem;
      white-space: nowrap;
      overflow: hidden;
      text-overflow: ellipsis;
    }
    .summary-price {
      font-weight: 700;
      color: var(--text-dark);
      margin-left: auto;
      flex-shrink: 0;
    }
    .total-row {
      display: flex;
      justify-content: space-between;
      font-size: 1.25rem;
      font-weight: 800;
      color: var(--text-dark);
      border-top: 1px dashed var(--border-color);
      padding-top: 1.25rem;
      margin-top: 1.25rem;
    }
  </style>
</head>
<body>

  <!-- Navbar -->
  @include('includes.navbar_front')

  <main class="checkout-wrapper">
    <div class="container">
      
      <div class="row mb-4">
        <div class="col-12 text-start">
          @include('includes.message')
        </div>
      </div>

      <h1 class="mb-5 text-start font-weight-900">Checkout</h1>

      <div class="row g-5">
        <!-- Billing Details Left -->
        <div class="col-lg-7 text-start">
          <div class="checkout-card">
            <h2 class="checkout-title">Billing & Contact Information</h2>
            
            <form action="{{ route('checkout.process') }}" method="POST">
              @csrf
              
              <div class="mb-4">
                <label for="name" class="form-label">Full Name</label>
                <input type="text" class="form-control @error('name') is-invalid @enderror" id="name" name="name" 
                       placeholder="Enter your full name" value="{{ old('name') }}" required>
                @error('name')
                  <div class="invalid-feedback">{{ $message }}</div>
                @enderror
              </div>
              
              <div class="mb-4">
                <label for="email" class="form-label">Email Address</label>
                <input type="email" class="form-control @error('email') is-invalid @enderror" id="email" name="email" 
                       placeholder="Enter your email (e.g. name@example.com)" value="{{ old('email') }}" required>
                <small class="text-muted mt-1 d-block">All digital files and purchase details will be sent to this email address.</small>
                @error('email')
                  <div class="invalid-feedback">{{ $message }}</div>
                @enderror
              </div>
              
              <div class="mb-5">
                <label for="phone" class="form-label">Phone Number</label>
                <input type="text" class="form-control @error('phone') is-invalid @enderror" id="phone" name="phone" 
                       placeholder="Enter your phone number" value="{{ old('phone') }}" required>
                @error('phone')
                  <div class="invalid-feedback">{{ $message }}</div>
                @enderror
              </div>
              
              <button type="submit" class="btn btn-primary w-100 py-3 d-inline-flex align-items-center justify-content-center gap-2">
                <i class="bi bi-wallet2"></i> Pay with Razorpay
              </button>
              
            </form>
          </div>
        </div>

        <!-- Order Summary Right -->
        <div class="col-lg-5 text-start">
          <div class="order-summary-card">
            <h2 class="checkout-title">Your Order Summary</h2>
            
            @foreach($cart as $item)
              <div class="summary-item">
                @if($item['image'] && file_exists("storage/app/public/product/" . $item['image']))
                  <img src="{{ asset('storage/app/public/product/' . $item['image']) }}" alt="{{ $item['name'] }}" class="summary-thumb">
                @else
                  <img src="assets/img/landing-page-mockup.png" alt="No image" class="summary-thumb">
                @endif
                <div>
                  <div class="summary-name">{{ $item['name'] }}</div>
                  <div class="text-muted font-size-xs">Digital Download</div>
                </div>
                <div class="summary-price">₹{{ number_format($item['price'], 2) }}</div>
              </div>
            @endforeach
            
            <div class="total-row">
              <span>Total Amount</span>
              <span>₹{{ number_format($total, 2) }}</span>
            </div>
            
            <div class="text-center mt-4">
              <a href="{{ route('cart.index') }}" class="text-muted font-size-sm text-decoration-none">
                <i class="bi bi-chevron-left me-1"></i> Return to Cart
              </a>
            </div>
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
