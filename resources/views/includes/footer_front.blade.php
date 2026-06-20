<footer class="footer">
  
  <!-- Footer Link lists -->
  <div class="footer-top">
    <div class="container">
      <div class="row g-4">
        
        <!-- Column 1: Info and Socials -->
        <div class="col-lg-4 col-md-6 text-start">
          <a class="footer-logo" href="{{ route('home.page') }}">
            <span>&lt;/&gt;</span> DevStore
          </a>
          <p class="footer-desc">
            Premium digital products for developers.<br>Build better. Ship faster.
          </p>
          <div class="footer-socials" aria-label="Social media links">
            <a href="#" class="social-link" aria-label="Facebook"><i class="bi bi-facebook"></i></a>
            <a href="#" class="social-link" aria-label="Twitter"><i class="bi bi-twitter-x"></i></a>
            <a href="#" class="social-link" aria-label="GitHub"><i class="bi bi-github"></i></a>
            <a href="#" class="social-link" aria-label="LinkedIn"><i class="bi bi-linkedin"></i></a>
          </div>
        </div>
        
        <!-- Column 2: Quick Links -->
        <div class="col-lg-2 col-md-6 text-start">
          <h4 class="footer-title">Quick Links</h4>
          <ul class="footer-links">
            <li><a href="{{ route('home.page') }}#home" class="footer-link">Home</a></li>
            <li><a href="{{ route('home.page') }}#products" class="footer-link">Products</a></li>
            <li><a href="{{ route('home.page') }}#about" class="footer-link">About Us</a></li>
            <li><a href="{{ route('home.page') }}#testimonials" class="footer-link">Testimonials</a></li>
            <li><a href="{{ route('home.page') }}#contact" class="footer-link">Contact</a></li>
          </ul>
        </div>
        
        <!-- Column 3: Company -->
        <div class="col-lg-3 col-md-6 text-start">
          <h4 class="footer-title">Company</h4>
          <ul class="footer-links">
            <li><a href="{{ route('home.page') }}#about" class="footer-link">About Us</a></li>
            <li><a href="#" class="footer-link">Blog</a></li>
            <li><a href="#" class="footer-link">Privacy Policy</a></li>
            <li><a href="#" class="footer-link">Terms & Conditions</a></li>
            <li><a href="#" class="footer-link">License</a></li>
          </ul>
        </div>
        
        <!-- Column 4: Contact info -->
        <div class="col-lg-3 col-md-6 text-start">
          <h4 class="footer-title">Contact Us</h4>
          
          <div class="footer-contact-item">
            <span class="footer-contact-icon" aria-hidden="true"><i class="bi bi-envelope"></i></span>
            <span class="text-break">hello@devstore.com</span>
          </div>
          
          <div class="footer-contact-item">
            <span class="footer-contact-icon" aria-hidden="true"><i class="bi bi-telephone"></i></span>
            <span>+1 (234) 567-8900</span>
          </div>
          
          <div class="footer-contact-item">
            <span class="footer-contact-icon" aria-hidden="true"><i class="bi bi-geo-alt"></i></span>
            <span>123 Developer Street, Code City, Webland 12345</span>
          </div>
        </div>
        
      </div>
    </div>
  </div>
  
  <!-- Footer Bottom rights -->
  <div class="footer-bottom">
    <div class="container">
      <div class="row align-items-center">
        <div class="col-md-6 text-center text-md-start">
          <p class="m-0 text-muted">&copy; {{ date('Y') }} DevStore. All rights reserved.</p>
        </div>
        <div class="col-md-6">
          <div class="footer-bottom-links">
            <a href="#" class="footer-bottom-link">Privacy Policy</a>
            <a href="#" class="footer-bottom-link">Terms & Conditions</a>
          </div>
        </div>
      </div>
    </div>
  </div>
  
</footer>