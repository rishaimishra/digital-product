<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Your Cart - DevStore</title>
  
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
    .cart-wrapper {
      padding: 9rem 0 6rem 0;
      min-height: 70vh;
    }
    .cart-card {
      border: 1px solid var(--border-color);
      border-radius: 16px;
      box-shadow: var(--card-shadow);
      background-color: var(--bg-white);
      overflow: hidden;
    }
    .cart-table th {
      background-color: var(--bg-light);
      border-bottom: 2px solid var(--border-color);
      font-weight: 700;
      color: var(--text-dark);
      padding: 1rem;
    }
    .cart-table td {
      padding: 1.25rem 1rem;
      vertical-align: middle;
      border-bottom: 1px solid var(--border-color);
    }
    .cart-thumb {
      width: 70px;
      height: 48px;
      object-fit: cover;
      border-radius: 8px;
      border: 1px solid var(--border-color);
    }
    .cart-item-title {
      font-weight: 700;
      color: var(--text-dark);
      text-decoration: none;
    }
    .cart-item-title:hover {
      color: var(--primary-color);
    }
    .btn-remove {
      color: #ef4444;
      background: none;
      border: none;
      font-size: 1.2rem;
      transition: color 0.2s ease;
      padding: 0;
    }
    .btn-remove:hover {
      color: #b91c1c;
    }
    .summary-card {
      border: 1px solid var(--border-color);
      border-radius: 16px;
      box-shadow: var(--card-shadow);
      background-color: var(--bg-light);
      padding: 2rem;
    }
    .summary-title {
      font-size: 1.25rem;
      font-weight: 800;
      color: var(--text-dark);
      margin-bottom: 1.5rem;
      border-bottom: 1px solid var(--border-color);
      padding-bottom: 0.75rem;
    }
    .summary-row {
      display: flex;
      justify-content: space-between;
      margin-bottom: 1rem;
      font-weight: 500;
    }
    .summary-row.total {
      font-size: 1.25rem;
      font-weight: 800;
      color: var(--text-dark);
      border-top: 1px dashed var(--border-color);
      padding-top: 1rem;
      margin-top: 1rem;
    }
    .empty-cart-state {
      text-align: center;
      padding: 4rem 2rem;
    }
    .empty-cart-icon {
      font-size: 4rem;
      color: var(--text-light);
      margin-bottom: 1.5rem;
    }
  </style>
</head>
<body>

  <!-- Navbar -->
  @include('includes.navbar_front')

  <main class="cart-wrapper">
    <div class="container">
      
      <div class="row mb-4">
        <div class="col-12">
          @include('includes.message')
        </div>
      </div>

      <h1 class="mb-5 text-start font-weight-900">Your Shopping Cart</h1>

      @if(count($cart) > 0)
        <div class="row g-5">
          <!-- Cart Table Left -->
          <div class="col-lg-8">
            <div class="cart-card">
              <div class="table-responsive">
                <table class="table cart-table mb-0 text-start">
                  <thead>
                    <tr>
                      <th width="15%">Image</th>
                      <th width="50%">Product</th>
                      <th width="20%">Price</th>
                      <th width="15%" class="text-center">Remove</th>
                    </tr>
                  </thead>
                  <tbody>
                    @foreach($cart as $id => $item)
                      <tr>
                        <td>
                          @if($item['image'] && file_exists("storage/app/public/product/" . $item['image']))
                            <img src="{{ asset('storage/app/public/product/' . $item['image']) }}" alt="{{ $item['name'] }}" class="cart-thumb">
                          @else
                            <img src="assets/img/landing-page-mockup.png" alt="No image" class="cart-thumb">
                          @endif
                        </td>
                        <td>
                          <a href="{{ route('product.details', $item['slug']) }}" class="cart-item-title">{{ $item['name'] }}</a>
                          <div class="text-muted font-size-sm mt-1">Digital Download</div>
                        </td>
                        <td class="font-weight-700 text-dark">₹{{ number_format($item['price'], 2) }}</td>
                        <td class="text-center">
                          <form action="{{ route('cart.remove') }}" method="POST">
                            @csrf
                            <input type="hidden" name="product_id" value="{{ $id }}">
                            <button type="submit" class="btn-remove" title="Remove item">
                              <i class="bi bi-trash3-fill"></i>
                            </button>
                          </form>
                        </td>
                      </tr>
                    @endforeach
                  </tbody>
                </table>
              </div>
            </div>
          </div>

          <!-- Summary Right -->
          <div class="col-lg-4 text-start">
            <div class="summary-card">
              <h2 class="summary-title">Order Summary</h2>
              <div class="summary-row">
                <span class="text-muted">Items ({{ count($cart) }})</span>
                <span>₹{{ number_format($total, 2) }}</span>
              </div>
              <div class="summary-row">
                <span class="text-muted">Taxes</span>
                <span>₹0.00</span>
              </div>
              <div class="summary-row total">
                <span>Total</span>
                <span>₹{{ number_format($total, 2) }}</span>
              </div>
              
              <a href="{{ route('checkout.index') }}" class="btn btn-primary w-100 py-3 mt-4 text-center">
                Proceed to Checkout <i class="bi bi-arrow-right-short ms-1" style="font-size: 1.15rem;"></i>
              </a>
              <div class="text-center mt-3">
                <a href="{{ route('home.page') }}#products" class="text-muted font-size-sm text-decoration-none">
                  <i class="bi bi-chevron-left me-1"></i> Continue Shopping
                </a>
              </div>
            </div>
          </div>
        </div>
      @else
        <!-- Empty Cart State -->
        <div class="row">
          <div class="col-md-8 mx-auto">
            <div class="cart-card empty-cart-state">
              <div class="empty-cart-icon">
                <i class="bi bi-cart-x"></i>
              </div>
              <h2 class="font-weight-800 text-dark mb-2">Your Cart is Empty</h2>
              <p class="text-muted mb-4">Looks like you haven't added any products to your cart yet. Explore our high-quality templates and digital assets to get started.</p>
              <a href="{{ route('home.page') }}#products" class="btn btn-primary px-5 py-3">Explore Products</a>
            </div>
          </div>
        </div>
      @endif

    </div>
  </main>

  <!-- Footer -->
  @include('includes.footer_front')

  <!-- Bootstrap 5 Bundle JS CDN -->
  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js" integrity="sha384-YvpcrYf0tY3lHB60NNkmXc5s9fDVZLESaAA55NDzOxhy9GkcIdslK1eN7N6jIeHz" crossorigin="anonymous"></script>

</body>
</html>
