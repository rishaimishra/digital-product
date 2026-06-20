<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>DevStore - Premium Digital Products for Developers</title>
  <meta name="description" content="Explore high-quality HTML templates, admin dashboards, UI kits, and full stack developer tools on DevStore. Build faster and launch successfully.">
  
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
  <link rel="stylesheet" href="{{asset('public/css/style.css')}}">
</head>
<body>

  <!-- ==========================================
       Header / Navbar
       ========================================== -->
  @include('includes.navbar_front')

  <!-- ==========================================
       Main Content Container
       ========================================== -->
  <main id="home">
    
    <!-- Hero Section -->
    <section class="hero-section" aria-labelledby="hero-heading">
      <div class="container">
        <div class="row align-items-center">
          
          <!-- Hero Text Content -->
          <div class="col-lg-6 text-start">
            <span class="badge-custom mb-3">Premium Digital Products</span>
            <h1 class="hero-heading" id="hero-heading">Build. Launch. Succeed.<br>Digital Products for Developers</h1>
            <p class="hero-subheading">
              High-quality code, templates, UI kits, and tools to accelerate your development and bring your ideas to life.
            </p>
            
            <!-- Hero CTA Buttons -->
            <div class="d-flex gap-3 mb-5 flex-wrap">
              <a href="#products" class="btn btn-primary px-4 py-3">Explore Products</a>
              <a href="#products" class="btn btn-outline-primary px-4 py-3">View All Products</a>
            </div>
            
            <!-- Trust Markers Row -->
            <div class="row g-3 hero-trust-list">
              <div class="col-sm-4">
                <div class="hero-trust-item">
                  <div class="hero-trust-icon" aria-hidden="true">
                    <i class="bi bi-patch-check"></i>
                  </div>
                  <div>
                    <div class="hero-trust-title">Premium Quality</div>
                    <div class="hero-trust-desc">Tested & Trusted</div>
                  </div>
                </div>
              </div>
              <div class="col-sm-4">
                <div class="hero-trust-item">
                  <div class="hero-trust-icon" aria-hidden="true">
                    <i class="bi bi-cloud-arrow-down"></i>
                  </div>
                  <div>
                    <div class="hero-trust-title">Instant Download</div>
                    <div class="hero-trust-desc">Get Access Immediately</div>
                  </div>
                </div>
              </div>
              <div class="col-sm-4">
                <div class="hero-trust-item">
                  <div class="hero-trust-icon" aria-hidden="true">
                    <i class="bi bi-headset"></i>
                  </div>
                  <div>
                    <div class="hero-trust-title">24/7 Support</div>
                    <div class="hero-trust-desc">We're Here to Help</div>
                  </div>
                </div>
              </div>
            </div>
          </div>
          
          <!-- Hero Illustration Graphic -->
          <div class="col-lg-6 text-center mt-5 mt-lg-0">
            <div class="hero-illustration-wrapper">
              <img src="{{asset('public/banner.jpg')}}" alt="DevStore Laptop code mockup showing high fidelity coding environment with plant and mug elements" class="hero-illustration" loading="eager">
            </div>
          </div>
          
        </div>
      </div>
    </section>

    <!-- Featured Products Section -->
    <section class="py-5" id="products" aria-labelledby="featured-products-title">
      <div class="container">
        
        <!-- Section Title -->
        <div class="text-center section-title-wrapper">
          <h2 class="section-title" id="featured-products-title">Featured Products</h2>
          <div class="section-underline"></div>
        </div>
        
        <!-- Products Grid -->
        <div class="row g-4">
          @forelse($products as $value)
          <div class="col-lg-4 col-md-6">
            <article class="product-card">
              <div class="product-img-wrapper">
                @if($value->product_image && file_exists("storage/app/public/product/" . $value->product_image))
                  <img src="{{ asset('storage/app/public/product/' . $value->product_image) }}" alt="{{ $value->product_name }}" class="product-img" loading="lazy">
                @else
                  <img src="assets/img/landing-page-mockup.png" alt="No image available" class="product-img" loading="lazy">
                @endif
              </div>
              <div class="product-body">
                <span class="product-tag">Digital Product</span>
                <h3 class="product-title">{{ $value->product_name }}</h3>
                <div class="product-rating">
                  <span class="star" aria-hidden="true"><i class="bi bi-star-fill"></i></span>
                  <span class="star" aria-hidden="true"><i class="bi bi-star-fill"></i></span>
                  <span class="star" aria-hidden="true"><i class="bi bi-star-fill"></i></span>
                  <span class="star" aria-hidden="true"><i class="bi bi-star-fill"></i></span>
                  <span class="star" aria-hidden="true"><i class="bi bi-star-fill"></i></span>
                  <span class="rating-count">(99+)</span>
                </div>
                <div class="product-footer">
                  <div class="product-price">₹{{ number_format($value->product_price, 2) }}</div>
                  <div class="product-actions">
                    <a href="{{ route('product.details', $value->slug) }}" class="btn btn-sm btn-outline-primary px-3 py-2 rounded-pill" style="font-size: 0.8rem; border-radius: 50px;">Details</a>
                    <form action="{{ route('cart.add') }}" method="POST" class="d-inline">
                      @csrf
                      <input type="hidden" name="product_id" value="{{ $value->id }}">
                      <button type="submit" class="btn btn-sm btn-primary px-3 py-2 rounded-pill" style="font-size: 0.8rem; border-radius: 50px;">+ Cart</button>
                    </form>
                  </div>
                </div>
              </div>
            </article>
          </div>
          @empty
          <div class="col-12 text-center py-5">
            <p class="text-muted">No products available at the moment.</p>
          </div>
          @endforelse
        </div>
      </div>
    </section>

    <!-- About Us Section -->
    <section class="about-section" id="about" aria-labelledby="about-heading">
      <div class="container">
        <div class="row align-items-center">
          
          <!-- About Illustration -->
          <div class="col-lg-5 text-center mb-5 mb-lg-0">
            <div class="about-illustration-wrapper">
              <img src="{{asset('public/why.jpg')}}" alt="3D character of developer working on laptop" class="about-illustration" loading="lazy">
            </div>
          </div>
          
          <!-- About Text Content -->
          <div class="col-lg-7 text-start ps-lg-5">
            <span class="badge-custom mb-3">About Us</span>
            <h2 class="section-title mb-4" id="about-heading">We Build Digital Solutions<br>That Empower Developers</h2>
            <p class="mb-4">
              DevStore is a marketplace for high-quality digital products crafted by developers, for developers. Our mission is to save your time and help you build better products faster.
            </p>
            
            <!-- Features List -->
            <div class="about-list">
              <!-- Feature Item 1 -->
              <div class="about-item">
                <div class="about-icon" aria-hidden="true">
                  <i class="bi bi-patch-check"></i>
                </div>
                <div>
                  <h3 class="about-item-title">Quality Products</h3>
                  <p class="about-item-desc">Each product is carefully crafted and tested.</p>
                </div>
              </div>
              
              <!-- Feature Item 2 -->
              <div class="about-item">
                <div class="about-icon" aria-hidden="true">
                  <i class="bi bi-lightning-charge"></i>
                </div>
                <div>
                  <h3 class="about-item-title">Instant Access</h3>
                  <p class="about-item-desc">Download instantly and start building right away.</p>
                </div>
              </div>
              
              <!-- Feature Item 3 -->
              <div class="about-item">
                <div class="about-icon" aria-hidden="true">
                  <i class="bi bi-people"></i>
                </div>
                <div>
                  <h3 class="about-item-title">Customer First</h3>
                  <p class="about-item-desc">We're committed to your success and satisfaction.</p>
                </div>
              </div>
            </div>
            
            <a href="#about" class="btn btn-primary px-4 py-3 mt-2">Learn More About Us</a>
          </div>
          
        </div>
      </div>
    </section>

    <!-- Testimonials Section -->
    <section class="testimonials-section bg-light-custom" id="testimonials" aria-labelledby="testimonials-heading">
      <div class="container">
        
        <!-- Section Title -->
        <div class="text-center section-title-wrapper">
          <h2 class="section-title" id="testimonials-heading">What Our Customers Say</h2>
          <div class="section-underline"></div>
        </div>
        
        <!-- Testimonials Cards Grid -->
        <div class="row g-4">
          
          <!-- Testimonial 1 -->
          <div class="col-lg-4 col-md-6">
            <div class="testimonial-card">
              <span class="testimonial-quote-icon" aria-hidden="true"><i class="bi bi-quote"></i></span>
              <div class="testimonial-stars" aria-label="5 stars rating">
                <i class="bi bi-star-fill"></i>
                <i class="bi bi-star-fill"></i>
                <i class="bi bi-star-fill"></i>
                <i class="bi bi-star-fill"></i>
                <i class="bi bi-star-fill"></i>
              </div>
              <p class="testimonial-text">
                "Amazing templates and clean code! Saved me hours of development time."
              </p>
              <div class="testimonial-profile">
                <img src="assets/img/avatar-male-1.png" alt="John Doe Portrait" class="testimonial-avatar" loading="lazy">
                <div>
                  <h3 class="testimonial-name">John Doe</h3>
                  <div class="testimonial-role">Senior Developer</div>
                </div>
              </div>
            </div>
          </div>
          
          <!-- Testimonial 2 -->
          <div class="col-lg-4 col-md-6">
            <div class="testimonial-card">
              <span class="testimonial-quote-icon" aria-hidden="true"><i class="bi bi-quote"></i></span>
              <div class="testimonial-stars" aria-label="5 stars rating">
                <i class="bi bi-star-fill"></i>
                <i class="bi bi-star-fill"></i>
                <i class="bi bi-star-fill"></i>
                <i class="bi bi-star-fill"></i>
                <i class="bi bi-star-fill"></i>
              </div>
              <p class="testimonial-text">
                "Top-notch quality and excellent support. Highly recommended!"
              </p>
              <div class="testimonial-profile">
                <img src="assets/img/avatar-female-1.png" alt="Sarah Johnson Portrait" class="testimonial-avatar" loading="lazy">
                <div>
                  <h3 class="testimonial-name">Sarah Johnson</h3>
                  <div class="testimonial-role">Tech Lead</div>
                </div>
              </div>
            </div>
          </div>
          
          <!-- Testimonial 3 -->
          <div class="col-lg-4 col-md-12">
            <div class="testimonial-card">
              <span class="testimonial-quote-icon" aria-hidden="true"><i class="bi bi-quote"></i></span>
              <div class="testimonial-stars" aria-label="5 stars rating">
                <i class="bi bi-star-fill"></i>
                <i class="bi bi-star-fill"></i>
                <i class="bi bi-star-fill"></i>
                <i class="bi bi-star-fill"></i>
                <i class="bi bi-star-fill"></i>
              </div>
              <p class="testimonial-text">
                "The best marketplace for developer resources. I always find what I need here."
              </p>
              <div class="testimonial-profile">
                <img src="assets/img/avatar-male-2.png" alt="Michael Brown Portrait" class="testimonial-avatar" loading="lazy">
                <div>
                  <h3 class="testimonial-name">Michael Brown</h3>
                  <div class="testimonial-role">Frontend Engineer</div>
                </div>
              </div>
            </div>
          </div>
          
        </div>
      </div>
    </section>

    <!-- Feature Ribbon Section -->
    <section class="feature-ribbon-section bg-white" aria-label="Key features summary">
      <div class="container">
        <div class="row g-4">
          
          <!-- Feature Item 1 -->
          <div class="col-lg-3 col-sm-6">
            <div class="ribbon-item">
              <div class="ribbon-icon" aria-hidden="true">
                <i class="bi bi-download"></i>
              </div>
              <div>
                <h3 class="ribbon-title">Instant Download</h3>
                <p class="ribbon-desc">Get your files immediately after purchase.</p>
              </div>
            </div>
          </div>
          
          <!-- Feature Item 2 -->
          <div class="col-lg-3 col-sm-6">
            <div class="ribbon-item">
              <div class="ribbon-icon" aria-hidden="true">
                <i class="bi bi-shield-check"></i>
              </div>
              <div>
                <h3 class="ribbon-title">Secure Payment</h3>
                <p class="ribbon-desc">100% secure payment processed by trusted partners.</p>
              </div>
            </div>
          </div>
          
          <!-- Feature Item 3 -->
          <div class="col-lg-3 col-sm-6">
            <div class="ribbon-item">
              <div class="ribbon-icon" aria-hidden="true">
                <i class="bi bi-arrow-repeat"></i>
              </div>
              <div>
                <h3 class="ribbon-title">Regular Updates</h3>
                <p class="ribbon-desc">All products receive regular updates and improvements.</p>
              </div>
            </div>
          </div>
          
          <!-- Feature Item 4 -->
          <div class="col-lg-3 col-sm-6">
            <div class="ribbon-item">
              <div class="ribbon-icon" aria-hidden="true">
                <i class="bi bi-currency-dollar"></i>
              </div>
              <div>
                <h3 class="ribbon-title">Money Back Guarantee</h3>
                <p class="ribbon-desc">7-day money back guarantee for your peace of mind.</p>
              </div>
            </div>
          </div>
          
        </div>
      </div>
    </section>

    <!-- Newsletter Section -->
    <section class="newsletter-section bg-white" id="contact" aria-labelledby="newsletter-title">
      <div class="container">
        <div class="newsletter-card">
          <div class="row align-items-center g-4">
            
            <!-- Heading on Left -->
            <div class="col-lg-7 d-flex align-items-center gap-4 flex-column flex-sm-row text-center text-sm-start">
              <div class="newsletter-icon" aria-hidden="true">
                <i class="bi bi-envelope-open"></i>
              </div>
              <div>
                <h2 class="newsletter-title" id="newsletter-title">Subscribe to Our Newsletter</h2>
                <p class="newsletter-desc">Get the latest products, updates, and exclusive offers.</p>
              </div>
            </div>
            
            <!-- Form on Right -->
            <div class="col-lg-5">
              <form class="newsletter-form" aria-label="Newsletter subscription form">
                <div class="newsletter-form-wrapper">
                  <input type="email" class="newsletter-input" placeholder="Enter your email address" required aria-label="Email address for newsletter subscription">
                  <button type="submit" class="btn btn-primary px-4 py-2">Subscribe</button>
                </div>
              </form>
            </div>
            
          </div>
        </div>
      </div>
    </section>

  </main>

  <!-- ==========================================
       Footer Section
       ========================================== -->
  @include('includes.footer_front')

  <!-- Bootstrap 5 Bundle JS CDN (including Popper) -->
  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js" integrity="sha384-YvpcrYf0tY3lHB60NNkmXc5s9fDVZLESaAA55NDzOxhy9GkcIdslK1eN7N6jIeHz" crossorigin="anonymous"></script>

  <!-- Interactive Logic Script -->
  <script>
    // Smooth scrolling for links
    document.querySelectorAll('a[href^="#"]').forEach(anchor => {
      anchor.addEventListener('click', function (e) {
        e.preventDefault();
        const target = document.querySelector(this.getAttribute('href'));
        if (target) {
          // Adjust scroll position due to fixed header height
          const headerHeight = document.getElementById('main-nav').offsetHeight;
          const targetPosition = target.getBoundingClientRect().top + window.pageYOffset - headerHeight;
          window.scrollTo({
            top: targetPosition,
            behavior: 'smooth'
          });
          
          // Manage active link states
          document.querySelectorAll('.nav-link').forEach(link => link.classList.remove('active'));
          if (this.classList.contains('nav-link')) {
            this.classList.add('active');
          }
        }
      });
    });

    // Simple scroll highlight navbar scrollspy
    window.addEventListener('scroll', function() {
      const sections = document.querySelectorAll('section, main');
      const navLinks = document.querySelectorAll('.nav-link');
      const headerHeight = document.getElementById('main-nav').offsetHeight;
      let currentSectionId = 'home';
      
      sections.forEach(section => {
        const sectionTop = section.offsetTop - headerHeight - 100;
        if (pageYOffset >= sectionTop) {
          currentSectionId = section.getAttribute('id') || 'home';
        }
      });

      navLinks.forEach(link => {
        link.classList.remove('active');
        if (link.getAttribute('href') === '#' + currentSectionId) {
          link.classList.add('active');
        }
      });
    });
  </script>
</body>
</html>
