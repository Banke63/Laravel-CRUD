@extends('layouts.app')
@section('title','Login')
@section('content')
    <!-- Login Form Centered -->
    <div class="d-flex align-items-center justify-content-center flex-grow-1">
        <div class="card shadow-lg p-4 rounded-4" style="max-width: 400px; width: 100%;">
             {{-- Custom Message --}}
        @if (session('success'))
            <div class="alert alert-success alert-dismissible fade show">
                {{ session('success') }}
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        @endif

        @if (session('error'))
            <div class="alert alert-danger alert-dismissible fade show">
                {{ session('error') }}
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        @endif
            <h3 class="text-center mb-4">Login</h3>


            <form method="POST" action="/login">
                @csrf
                <div class="mb-3">
                    <label for="email" class="form-label">Email Address</label>
                    <input type="email" name="email" id="email" class="form-control" placeholder="Enter your email" required>
                </div>

                <div class="mb-3">
                    <label for="password" class="form-label">Password</label>
                    <input type="password" name="password" id="password" class="form-control" placeholder="Enter password" required>
                </div>

                <button type="submit" class="btn btn-primary w-100">Login</button>
            </form>

            <p class="text-center mt-3">
                Don’t have an account? <a href="/register" class="text-decoration-none">Sign Up</a>
            </p>
        </div>
    </div>
@endsection
