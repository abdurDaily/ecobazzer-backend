@extends('layouts.frontendlayouts')
@section('content')
@push('css')
<link rel="stylesheet" href="{{ asset('frontend/css/checkout.css') }}">
<link rel="stylesheet" href="{{ asset('frontend/css/checkoutresponsive.css') }}">
@endpush





<div class="container">
  <div class="row">
    <div class="information col-lg-8 col-md-12 col-12">
      <div class="informationHeader">
        <h2>Billing Information</h2>
      </div>
      <div class="informationForm">
        <form action="" class="name row g-3">
          <div class="col-lg-4">
            <label for="inputEmail4" class="form-label">First Name</label>
            <input type="text" class="form-control" id="inputEmail4" placeholder="Your first name">
          </div>
          <div class="col-lg-4">
            <label for="inputEmail4" class="form-label">Last name</label>
            <input type="text" class="form-control" id="inputEmail4" placeholder="Your last name">
          </div>
          <div class="col-lg-4">
            <label for="inputEmail4" class="form-label">Company Name <span>(optional)</span></label>
            <input type="text" class="form-control" id="inputEmail4" placeholder="Company name">
          </div>
        </form>
        <form action="" class="addres row g-3">
          <div class="streetAddress">
            <label for="inputEmail4" class="form-label">Street Address</label>
            <input type="text" class="form-control" id="inputEmail4" placeholder="Your street address">
          </div>
        </form>
        <form action="" class="country row g-3">
          <div class="col-lg-4 region">
            <label for="Country" class="form-label">Country / Region</label>
            <select name="Country" id="Country">
              <option value="">Select your country</option>
              <option value="">Bangladesh</option>
              <option value="">India</option>
              <option value="">Pakistan</option>
              <option value="">Nepal</option>
            </select>
          </div>
          <div class="col-lg-4 states">
            <label for="Country" class="form-label">States</label>
            <select name="States" id="States">
              <option value="">Select your state</option>
              <option value="">Dhaka</option>
              <option value="">Chittagong</option>
              <option value="">Khulna</option>
              <option value="">Rajshahi</option>
            </select>
          </div>
          <div class="col-lg-4">
            <label for="inputEmail4" class="form-label">Zip Code</span></label>
            <input type="text" class="form-control" id="inputEmail4" placeholder="Zip Code">
          </div>
        </form>
        <form action="" class="contact row g-3">
          <div class="email">
            <label for="inputEmail4" class="form-label">Email</label>
            <input type="text" class="form-control" id="inputEmail4" placeholder="Email Address">
          </div>
          <div class="phone">
            <label for="inputEmail4" class="form-label">Phone</label>
            <input type="text" class="form-control" id="inputEmail4" placeholder="Phone number">
          </div>
        </form>
        <div class="different col-12 d-flex align-items-center">
          <input type="checkbox" id="differentAddress" placeholder="">
          <label for="differentAddress">Ship to a different address</label>
        </div>
      </div>
      <div class="additionalInfo">
        <h2>Additional Info</h2>
        <div class="textarea col-lg-12 col-12">
          <label for="notes">Order Notes (Optional)</label>
          <textarea name="" id="notes" cols="0" rows="0" class="form-control"
            placeholder="Notes about your order, e.g. special notes for delivery"></textarea>
        </div>
      </div>
    </div>
    <div class="summery col-lg-4 col-md-12 col-12">
      <div class="cart-summary">
        <div class="cart-total">
          <h3 class="">Cart Total</h3>
          @php
            $totalPrice = 0
          @endphp
          @foreach ($carts as $cart)
          <div class="orderCart d-flex justify-content-between align-items-center">
            <div class="orderImg">
              <img src="{{ title_image($cart->product->featured_img) }}" alt="Red Capsicum" class="product-img img-fluid">
              <span class="ordertext">{{ substr($cart->product->title,0,10).'...' }}<span>x{{ $cart->qty }}</span></span>
            </div>
            @php
              $price =  $cart->qty * ($cart->product->selling_price ?? $cart->product->price);
              $totalPrice += $price;
            @endphp
            <span>{{ number_format($price) }} ৳</span>
          </div>
          @endforeach
         


          <div class="subtotal">
            <p>Subtotal:</p>
            <span class="">{{ number_format($totalPrice,2) }}৳</span>
          </div>

          <div class="shipping">
            <p>Shipping:</p>
            <span>Free</span>
          </div>

          <div class=" total">
            <p>Total:</p>
           <span class="">{{ number_format($totalPrice,2) }}৳</span>
          </div>
          <h3 class="paymentHeading">Payment Method</h3>
          <div class="payment ">
            <input type="radio" name="Payment" id="Cash" checked>
            <label for="Cash">Cash on Delivery</label>
          </div>
          <div class="payment">
            <input type="radio" name="Payment" id="Paypal">
            <label for="Paypal">Paypal</label>
          </div>
          <div class="payment">
            <input type="radio" name="Payment" id="amazonPay">
            <label for="amazonPay">Amazon Pay</label>
          </div>

          <a href="./chackout.html">
            <button class=" text-center btn  ">
              Place Order
            </button>
          </a>
        </div>
      </div>
    </div>
  </div>
</div>




@push('script')
<script src="{{ asset('frontend/js/checkout.js') }}"></script>
@endpush
@endsection