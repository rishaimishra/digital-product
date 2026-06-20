<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>{{ $product->product_name }} - DevStore</title>
  <meta name="description" content="Get details and download resources for {{ $product->product_name }} on DevStore.">
  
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
    .breadcrumb-wrapper {
      background-color: var(--bg-light);
      padding: 1.25rem 0;
      margin-top: 5.4rem;
      border-bottom: 1px solid var(--border-color);
    }
    .breadcrumb {
      margin: 0;
    }
    .breadcrumb-item a {
      color: var(--text-color);
      font-weight: 500;
    }
    .breadcrumb-item a:hover {
      color: var(--primary-color);
    }
    .breadcrumb-item.active {
      color: var(--text-dark);
      font-weight: 600;
    }
    .details-section {
      padding: 5rem 0;
    }
    .product-image-container {
      position: relative;
      background: var(--bg-light);
      border: 1px solid var(--border-color);
      border-radius: 24px;
      padding: 1rem;
      box-shadow: var(--card-shadow);
      display: inline-block;
      width: 100%;
    }
    .product-image-container::before {
      content: '';
      position: absolute;
      width: 80%;
      height: 80%;
      top: 10%;
      left: 10%;
      background: radial-gradient(circle, rgba(var(--primary-rgb), 0.08) 0%, rgba(255,255,255,0) 70%);
      z-index: -1;
      border-radius: 50%;
      filter: blur(25px);
    }
    .product-details-img {
      width: 100%;
      height: auto;
      border-radius: 16px;
      object-fit: cover;
      transition: transform 0.5s ease;
    }
    .product-details-img:hover {
      transform: scale(1.02);
    }
    .product-details-name {
      font-size: 2.75rem;
      font-weight: 800;
      line-height: 1.2;
      margin-bottom: 1rem;
      color: var(--text-dark);
    }
    .product-details-price {
      font-size: 2.25rem;
      font-weight: 800;
      color: var(--text-dark);
      margin-bottom: 2rem;
      display: inline-block;
      padding-bottom: 0.25rem;
      border-bottom: 3px solid var(--primary-color);
    }
    .product-details-desc {
      font-size: 1.1rem;
      line-height: 1.8;
      color: var(--text-color);
      margin-bottom: 3rem;
    }
    .product-details-actions {
      display: flex;
      gap: 1.25rem;
      margin-bottom: 3rem;
      flex-wrap: wrap;
    }
    .btn-action-primary {
      padding: 0.9rem 2rem;
      font-size: 1.05rem;
      font-weight: 600;
      border-radius: 50px;
    }
    .btn-action-secondary {
      padding: 0.9rem 2rem;
      font-size: 1.05rem;
      font-weight: 600;
      border-radius: 50px;
    }
    .meta-badge {
      display: inline-flex;
      align-items: center;
      gap: 0.5rem;
      background-color: var(--primary-light);
      color: var(--primary-color);
      padding: 0.5rem 1.25rem;
      border-radius: 50px;
      font-weight: 600;
      font-size: 0.85rem;
      margin-bottom: 1.5rem;
    }
  </style>
</head>
<body>

  <!-- Header / Navbar Include -->
  @include('includes.navbar_front')

  <!-- Breadcrumbs -->
  <div class="breadcrumb-wrapper" aria-label="Breadcrumb">
    <div class="container">
      <ol class="breadcrumb">
        <li class="breadcrumb-item"><a href="{{ route('home.page') }}">Home</a></li>
        <li class="breadcrumb-item"><a href="{{ route('home.page') }}#products">Products</a></li>
        <li class="breadcrumb-item active" aria-current="page">{{ $product->product_name }}</li>
      </ol>
    </div>
  </div>

  <!-- Product Details Section -->
  <main class="details-section">
    <div class="container">
      <div class="row g-5 align-items-center">
        
        <!-- Left: Image Preview -->
        <div class="col-lg-6">
          <div class="product-image-container text-center">
            @if($product->product_image && file_exists("storage/app/public/product/" . $product->product_image))
              <img src="{{ asset('storage/app/public/product/' . $product->product_image) }}" alt="{{ $product->product_name }}" class="product-details-img">
            @else
              <img src="{{ asset('public/assets/img/landing-page-mockup.png') }}" alt="Default Product Image" class="product-details-img">
            @endif
          </div>
        </div>
        
        <!-- Right: Meta Content & Actions -->
        <div class="col-lg-6 text-start">
          <div class="meta-badge">
            <i class="bi bi-shield-check"></i> Verified Digital Asset
          </div>
          
          <h1 class="product-details-name">{{ $product->product_name }}</h1>
          
          <div class="product-details-price">
            ₹{{ number_format($product->product_price, 2) }}
          </div>
          
          <!-- Product Description (HTML rendered safely) -->
          <div class="product-details-desc">
            {!! $product->product_description !!}
          </div>
          
          <!-- Actions & Downloads -->
          <div class="product-details-actions">
            <form action="{{ route('cart.add') }}" method="POST" class="d-inline">
              @csrf
              <input type="hidden" name="product_id" value="{{ $product->id }}">
              <button type="submit" class="btn btn-primary btn-action-primary d-inline-flex align-items-center gap-2">
                <i class="bi bi-cart-plus-fill"></i> Add to Cart
              </button>
            </form>
            
            @if($product->important_link)
              <a href="{{ $product->important_link }}" target="_blank" class="btn btn-outline-primary btn-action-secondary d-inline-flex align-items-center gap-2">
                <i class="bi bi-box-arrow-up-right"></i> Live Demo
              </a>
            @endif
          </div>
          
          <!-- Additional trust factors -->
          <div class="row g-3 border-top pt-4">
            <div class="col-sm-6">
              <div class="d-flex align-items-center gap-2">
                <i class="bi bi-check-circle-fill text-success"></i>
                <span class="text-muted font-size-sm">Instant Download Delivery</span>
              </div>
            </div>
            <div class="col-sm-6">
              <div class="d-flex align-items-center gap-2">
                <i class="bi bi-shield-lock-fill text-success"></i>
                <span class="text-muted font-size-sm">100% Safe & Secure Files</span>
              </div>
            </div>
          </div>
          
        </div>
        
      </div>
    </div>
  </main>

  <!-- Footer Include -->
  @include('includes.footer_front')

  <!-- Bootstrap 5 Bundle JS CDN -->
  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js" integrity="sha384-YvpcrYf0tY3lHB60NNkmXc5s9fDVZLESaAA55NDzOxhy9GkcIdslK1eN7N6jIeHz" crossorigin="anonymous"></script>

</body>
</html>
