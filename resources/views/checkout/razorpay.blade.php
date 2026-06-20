<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Processing Payment - DevStore</title>
  
  <!-- Favicon -->
  <link rel="icon" type="image/svg+xml" href="data:image/svg+xml,<svg xmlns=%22http://www.w3.org/2000/svg%22 viewBox=%220 0 100 100%22><text y=%22.9em%22 font-size=%2290%22>⚡</text></svg>">

  <!-- Google Fonts -->
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=Outfit:wght@300;400;500;600;700;800;900&display=swap" rel="stylesheet">
  
  <!-- Bootstrap 5 CSS -->
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-QWTKZyjpPEjISv5WaRU9OFeRpok6YctnYmDr5pNlyT2bRjXh0JMhjY6hW+ALEwIH" crossorigin="anonymous">
  
  <!-- Custom Stylesheet -->
  <link rel="stylesheet" href="{{ asset('public/css/style.css') }}">

  <style>
    .loading-wrapper {
      min-height: 100vh;
      display: flex;
      align-items: center;
      justify-content: center;
      background-color: var(--bg-light);
      text-align: center;
      font-family: var(--font-family);
    }
    .spinner-border {
      width: 4rem;
      height: 4rem;
      color: var(--primary-color);
      margin-bottom: 2rem;
    }
    .status-text {
      font-size: 1.5rem;
      font-weight: 800;
      color: var(--text-dark);
      margin-bottom: 0.5rem;
    }
    .sub-text {
      color: var(--text-color);
      margin-bottom: 2rem;
    }
  </style>
</head>
<body>

  <div class="loading-wrapper">
    <div>
      <div class="spinner-border" role="status">
        <span class="visually-hidden">Loading...</span>
      </div>
      <div class="status-text">Redirecting to Secure Payment Gateway</div>
      <div class="sub-text">Please do not refresh the page or click back.</div>
      
      <button onclick="rzp1.open()" class="btn btn-primary px-5 py-3">Click here if payment modal doesn't open</button>
      
      <!-- Hidden Success Callback Form -->
      <form action="{{ route('checkout.callback') }}" method="POST" id="payment-callback-form">
        @csrf
        <input type="hidden" name="razorpay_payment_id" id="razorpay_payment_id">
        <input type="hidden" name="razorpay_order_id" id="razorpay_order_id">
        <input type="hidden" name="razorpay_signature" id="razorpay_signature">
        <input type="hidden" name="our_order_id" value="{{ $order->id }}">
      </form>
    </div>
  </div>

  <!-- Razorpay SDK -->
  <script src="https://checkout.razorpay.com/v1/checkout.js"></script>
  <script>
    var options = {
      "key": "{{ $key }}",
      "amount": "{{ $amount }}", // in paise
      "currency": "INR",
      "name": "DevStore",
      "description": "Digital Products Order #{{ $order->id }}",
      "image": "data:image/svg+xml,<svg xmlns=%22http://www.w3.org/2000/svg%22 viewBox=%220 0 100 100%22><text y=%22.9em%22 font-size=%2290%22>⚡</text></svg>",
      "order_id": "{{ $razorpayOrderId }}",
      "handler": function (response) {
        document.getElementById('razorpay_payment_id').value = response.razorpay_payment_id;
        document.getElementById('razorpay_order_id').value = response.razorpay_order_id;
        document.getElementById('razorpay_signature').value = response.razorpay_signature;
        document.getElementById('payment-callback-form').submit();
      },
      "prefill": {
        "name": "{{ $order->name }}",
        "email": "{{ $order->email }}",
        "contact": "{{ $order->phone }}"
      },
      "theme": {
        "color": "#2563eb"
      },
      "modal": {
        "ondismiss": function() {
          if(confirm("Are you sure you want to cancel the payment process?")) {
            window.location.href = "{{ route('cart.index') }}";
          }
        }
      }
    };
    
    var rzp1 = new Razorpay(options);
    
    rzp1.on('payment.failed', function (response){
      alert("Payment Failed: " + response.error.description);
      window.location.href = "{{ route('cart.index') }}";
    });

    // Auto open checkout popup when document is ready
    window.onload = function() {
      rzp1.open();
    };
  </script>

</body>
</html>
