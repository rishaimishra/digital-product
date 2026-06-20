@php
  $cartCount = count(session()->get('cart', []));
@endphp
<header>
  <nav class="navbar navbar-expand-lg fixed-top py-3" id="main-nav" aria-label="Main navigation">
    <div class="container">
      <!-- Brand Logo -->
      <a class="navbar-brand" href="{{ route('home.page') }}">
        <span>&lt;/&gt;</span> DevStore
      </a>
      
      <!-- Mobile Toggler -->
      <button class="navbar-toggler border-0 shadow-none" type="button" data-bs-toggle="collapse" data-bs-target="#navbar-content" aria-controls="navbar-content" aria-expanded="false" aria-label="Toggle navigation">
        <span class="navbar-toggler-icon"></span>
      </button>
      
      <!-- Navbar Collapse links -->
      <div class="collapse navbar-collapse" id="navbar-content">
        <ul class="navbar-nav mx-auto mb-2 mb-lg-0">
          <li class="nav-item">
            <a class="nav-link active" aria-current="page" href="{{ route('home.page') }}#home">Home</a>
          </li>
          <li class="nav-item">
            <a class="nav-link" href="{{ route('home.page') }}#products">Products</a>
          </li>
          <li class="nav-item">
            <a class="nav-link" href="{{ route('home.page') }}#about">About Us</a>
          </li>
          <li class="nav-item">
            <a class="nav-link" href="{{ route('home.page') }}#testimonials">Testimonials</a>
          </li>
          <li class="nav-item">
            <a class="nav-link" href="{{ route('home.page') }}#contact">Contact</a>
          </li>
        </ul>
        
        <!-- Navigation actions -->
        <div class="d-flex align-items-center gap-4">
          <a href="#" class="nav-action-btn" aria-label="Search products" id="search-trigger">
            <i class="bi bi-search"></i>
          </a>
          <a href="{{ route('cart.index') }}" class="nav-action-btn" aria-label="Shopping Cart" id="cart-trigger">
            <i class="bi bi-cart"></i>
            @if($cartCount > 0)
              <span class="cart-badge">{{ $cartCount }}</span>
            @endif
          </a>
          <a href="#" class="btn btn-primary px-4 py-2" id="login-button">Login</a>
        </div>
      </div>
    </div>
  </nav>
</header>
