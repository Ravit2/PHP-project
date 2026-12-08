@extends('layouts.app')

@section('title', 'Sign In — ShopEase')

@section('content')
    <section class="py-5" style="background: radial-gradient(circle at top right, #eef2ff 0%, #f8fafc 45%, #ffffff 100%);">
        <div class="container">
            <div class="row justify-content-center">
                <div class="col-md-8 col-lg-5">
                    <div class="card border-0 shadow-sm rounded-4 p-4 p-md-5">
                        <div class="text-center mb-4">
                            <span class="se-brand-icon mb-3"><i class="bi bi-shield-lock-fill"></i></span>
                            <h1 class="h3 fw-bold mb-1">Welcome Back</h1>
                            <p class="text-secondary small mb-0">Sign in to your ShopEase account to continue shopping.</p>
                        </div>

                        <form method="POST" action="{{ route('login') }}" novalidate>
                            @csrf

                            <div class="mb-3">
                                <label for="email" class="form-label fw-semibold small">Email Address</label>
                                <input
                                    type="email"
                                    id="email"
                                    name="email"
                                    value="{{ old('email') }}"
                                    class="form-control form-control-lg rounded-3 @error('email') is-invalid @enderror"
                                    placeholder="you@example.com"
                                    required
                                    autofocus
                                >
                                @error('email')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <div class="mb-3">
                                <label for="password" class="form-label fw-semibold small">Password</label>
                                <input
                                    type="password"
                                    id="password"
                                    name="password"
                                    class="form-control form-control-lg rounded-3 @error('password') is-invalid @enderror"
                                    placeholder="Enter your password"
                                    required
                                >
                                @error('password')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <div class="d-flex justify-content-between align-items-center mb-4">
                                <div class="form-check">
                                    <input class="form-check-input" type="checkbox" id="remember" name="remember" value="1" {{ old('remember') ? 'checked' : '' }}>
                                    <label class="form-check-label small text-secondary" for="remember">
                                        Keep me signed in
                                    </label>
                                </div>
                            </div>

                            <button type="submit" class="btn btn-se-primary w-100 py-2 fs-6">
                                Sign In <i class="bi bi-arrow-right ms-1"></i>
                            </button>
                        </form>

                        <hr class="my-4">

                        <div class="bg-light rounded-3 p-3 small text-secondary mb-3">
                            <div class="fw-bold text-dark mb-1"><i class="bi bi-info-circle text-primary me-1"></i> Demo Accounts</div>
                            <div><strong>Admin:</strong> admin@shopease.local / <code>password</code></div>
                            <div><strong>Customer:</strong> customer@shopease.local / <code>password</code></div>
                        </div>

                        <p class="text-center small text-secondary mb-0">
                            New to ShopEase?
                            <a href="{{ route('register') }}" class="fw-semibold text-primary text-decoration-none">Create an account</a>
                        </p>
                    </div>
                </div>
            </div>
        </div>
    </section>
@endsection
