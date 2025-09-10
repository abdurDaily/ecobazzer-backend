@extends('layouts.frontendlayouts')
@section('title', 'Customer Login')
@section('content')

@push('css')
<style>
    .socialLogin {
        display: flex;
        align-items: center;
        justify-content: center;
        gap: 10px;
        border: 1px solid #ddd;
        padding: 10px;
        border-radius: 5px;
        margin-top: 20px;
        text-decoration: none;
        color: #000;
        font-weight: 500;
    }

    .socialLogin:hover {
        box-shadow: 0 0 10px rgba(0, 0, 0, 0.1);
        transition: all 0.3s ease-in-out;
    }
</style>
@endpush


<div class="my-5">
    <div class="col-lg-5 mx-auto">
        <div class="card">
            <div class="card-body">
                @error('name')
                <div class="text-danger">{{ $message }}</div>
                @enderror
                @error('phone')
                <div class="text-danger">{{ $message }}</div>
                @enderror
                @error('email')
                <div class="text-danger">{{ $message }}</div>
                @enderror
                @error('address')
                <div class="text-danger">{{ $message }}</div>
                @enderror
                @error('password')
                <div class="text-danger">{{ $message }}</div>
                @enderror
                <form action="{{ route('customer.register.confirm') }}" method="POST">
                    @csrf
                    <div class="form-group my-3">
                        <label for="name">Your Name <b class="text-danger">*</b></label>
                        <input type="text" name="name" class="form-control" placeholder="Enter Your Name" required>
                    </div>
                    
                    <div class="form-group my-3">
                        <label for="phone">Your Phone <b class="text-danger">*</b></label>
                        <input type="text" name="phone" class="form-control" placeholder="Enter Your Phone" required>
                    </div>
                    <div class="form-group my-3">
                        <label for="email">Your Email <b class="text-danger">*</b></label>
                        <input type="email" name="email" class="form-control" placeholder="Enter Your Email" required>
                    </div>
                    <div class="form-group my-3">
                        <label for="address">Address <b class="text-danger">*</b></label>
                        <input type="text" name="address" class="form-control" placeholder="Enter Your address" required>
                    </div>
                    <div class="form-group my-3">
                        <label for="password">Your Password <b class="text-danger">*</b></label>
                        <input type="password" name="password" class="form-control" placeholder="********" required>

                        <a href="#" class="text-secondary">Forget Password!</a>

                    </div>

                    <button class="btn btn-primary"
                        style="width: 100%; justify-content:center;padding:14px; border-radius:5px;">Login</button>

                    <div class="row">
                        <div class="col-lg-6">
                            <a href="#" class="socialLogin">
                                <img width="30px"
                                    src="https://upload.wikimedia.org/wikipedia/commons/thumb/c/c1/Google_%22G%22_logo.svg/768px-Google_%22G%22_logo.svg.png"
                                    alt="">
                                <span>Continue with Google</span>
                            </a>
                        </div>
                        <div class="col-lg-6">
                            <a href="#" class="socialLogin">
                                <img width="30px"
                                    src="https://cdn1.iconfinder.com/data/icons/social-networks-15/512/facebook_network_logo-512.png"
                                    alt="">
                                <span>Continue with Facebook</span>
                            </a>
                        </div>

                        <div class="col-lg-12 text-center mt-3">
                            <a href="{{ route('customer.login') }}" class="text-success">Already have an account?
                                Please Sign In!</a>
                        </div>


                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection