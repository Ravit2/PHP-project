@extends('layouts.app')

@section('title', 'Create Account — ShopEase')

@section('content')
    <section class="py-5" style="background: radial-gradient(circle at top right, #eef2ff 0%, #f8fafc 45%, #ffffff 100%);">
        <div class="container">
            <div class="row justify-content-center">
                <div class="col-md-9 col-lg-6">
                    <div class="card border-0 shadow-sm rounded-4 p-4 p-md-5">
                        <div class="text-center mb-4">
                            <span class="se-brand-icon mb-3"><i class="bi bi-person-plus-fill"></i></span>
                            <h1 class="h3 fw-bold mb-1">Create Your Account</h1>
                            <p class="text-secondary small mb-0">Join ShopEase for fast checkout and order tracking.</p>
                        </div>

                        <form method="POST" action="{{ route('register') }}" novalidate>
                            @csrf

                            <div class="mb-3">
                                <label for="name" class="form-label fw-semibold small">Full Name <span class="text-danger">*</span></label>
                                <input
                                    type="text"
                                    id="name"
                                    name="name"
                                    value="{{ old('name') }}"
                                    class="form-control rounded-3 @error('name') is-invalid @enderror"
                                    placeholder="e.g. Sokha Chan"
                                    required
                                    autofocus
                                >
                                @error('name')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <div class="row g-3 mb-3">
                                <div class="col-md-6">
                                    <label for="email" class="form-label fw-semibold small">Email Address <span class="text-danger">*</span></label>
                                    <input
                                        type="email"
                                        id="email"
                                        name="email"
                                        value="{{ old('email') }}"
                                        class="form-control rounded-3 @error('email') is-invalid @enderror"
                                        placeholder="you@example.com"
                                        required
                                    >
                                    @error('email')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                                <div class="col-md-6">
                                    <label for="phone" class="form-label fw-semibold small">Phone Number</label>
                                    <input
                                        type="text"
                                        id="phone"
                                        name="phone"
                                        value="{{ old('phone') }}"
                                        class="form-control rounded-3 @error('phone') is-invalid @enderror"
                                        placeholder="+855 12 345 678"
                                    >
                                    @error('phone')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>

                            <div class="mb-3">
                                <label for="shipping_address" class="form-label fw-semibold small">Shipping Address</label>
                                <textarea
                                    id="shipping_address"
                                    name="shipping_address"
                                    rows="2"
                                    class="form-control rounded-3 @error('shipping_address') is-invalid @enderror"
                                    placeholder="House/Street, District, City"
                                >{{ old('shipping_address') }}</textarea>
                                @error('shipping_address')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <div class="row g-3 mb-4">
                                <div class="col-md-6">
                                    <label for="password" class="form-label fw-semibold small">Password <span class="text-danger">*</span></label>
                                    <input
                                        type="password"
                                        id="password"
                                        name="password"
                                        class="form-control rounded-3 @error('password') is-invalid @enderror"
                                        placeholder="Minimum 8 characters"
                                        required
                                    >
                                    @error('password')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                                <div class="col-md-6">
                                    <label for="password_confirmation" class="form-label fw-semibold small">Confirm Password <span class="text-danger">*</span></label>
                                    <input
                                        type="password"
                                        id="password_confirmation"
                                        name="password_confirmation"
                                        class="form-control rounded-3"
                                        placeholder="Repeat password"
                                        required
                                    >
                                </div>
                            </div>

                            <button type="submit" class="btn btn-se-primary w-100 py-2 fs-6">
                                Create Account <i class="bi bi-check2-circle ms-1"></i>
                            </button>
                        </form>

                        <hr class="my-4">

                        <p class="text-center small text-secondary mb-0">
                            Already have an account?
                            <a href="{{ route('login') }}" class="fw-semibold text-primary text-decoration-none">Sign in here</a>
                        </p>
                    </div>
                </div>
            </div>
        </div>
    </section>
@endsection
