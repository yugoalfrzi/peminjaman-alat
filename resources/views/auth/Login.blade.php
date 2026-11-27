@extends('layouts.app')

@section('title', 'Login')

@section('content')
<style>
    .login-wrapper {
        min-height: 80vh;
        display: flex;
        align-items: center;
    }
    .login-card {
        background: rgba(255, 255, 255, 0.92);
        backdrop-filter: blur(12px);
        border-radius: 2rem;
        border: 1px solid rgba(255,255,255,0.5);
        box-shadow: 0 20px 35px -12px rgba(0,0,0,0.1);
        transition: transform 0.2s;
    }
    .login-card:hover {
        transform: translateY(-4px);
    }
    .login-title {
        font-size: 1.8rem;
        font-weight: 800;
        background: linear-gradient(135deg, #1e40af, #3b82f6);
        background-clip: text;
        -webkit-background-clip: text;
        color: transparent;
        letter-spacing: -0.02em;
    }
    .form-control-login {
        border: 1px solid #e2e8f0;
        border-radius: 2rem;
        padding: 0.7rem 1.2rem;
        font-size: 0.9rem;
        transition: all 0.2s;
        background: #ffffff;
    }
    .form-control-login:focus {
        border-color: #3b82f6;
        box-shadow: 0 0 0 3px rgba(59,130,246,0.15);
        outline: none;
    }
    .btn-login {
        background: linear-gradient(135deg, #2563eb, #1d4ed8);
        border: none;
        border-radius: 2rem;
        padding: 0.7rem 1.5rem;
        font-weight: 600;
        font-size: 1rem;
        color: white;
        transition: all 0.2s;
    }
    .btn-login:hover {
        transform: translateY(-2px);
        box-shadow: 0 8px 18px rgba(37,99,235,0.3);
        background: linear-gradient(135deg, #1d4ed8, #1e40af);
    }
    .register-link {
        color: #2563eb;
        text-decoration: none;
        font-weight: 500;
        transition: 0.2s;
    }
    .register-link:hover {
        color: #1d4ed8;
        text-decoration: underline;
    }
    .input-icon {
        position: relative;
    }
    .input-icon i {
        position: absolute;
        left: 1rem;
        top: 50%;
        transform: translateY(-50%);
        color: #94a3b8;
        font-size: 1rem;
        pointer-events: none;
    }
    .input-icon .form-control-login {
        padding-left: 2.5rem;
    }
</style>

<div class="container login-wrapper">
    <div class="row justify-content-center w-100">
        <div class="col-md-6 col-lg-5 col-xl-4">
            <div class="card login-card">
                <div class="card-body p-4 p-md-5">
                    <div class="text-center mb-4">
                        <div class="login-title mb-2">SIPINJAM</div>
                        <p class="text-muted small">Silakan masuk ke akun Anda</p>
                    </div>

                    <form action="{{ route('login') }}" method="POST">
                        @csrf
                        <div class="mb-3">
                            <label class="form-label fw-semibold small">Alamat Email</label>
                            <div class="input-icon">
                                <i class="fas fa-envelope"></i>
                                <input type="email" name="email" class="form-control-login w-100" 
                                       placeholder="nama@email.com" value="{{ old('email') }}" required autofocus>
                            </div>
                            @error('email')
                                <small class="text-danger mt-1 d-block">{{ $message }}</small>
                            @enderror
                        </div>

                        <div class="mb-4">
                            <label class="form-label fw-semibold small">Kata Sandi</label>
                            <div class="input-icon">
                                <i class="fas fa-lock"></i>
                                <input type="password" name="password" class="form-control-login w-100" 
                                       placeholder="********" required>
                            </div>
                            @error('password')
                                <small class="text-danger mt-1 d-block">{{ $message }}</small>
                            @enderror
                        </div>

                        <div class="d-grid">
                            <button type="submit" class="btn btn-login">
                                <i class="fas fa-arrow-right-to-bracket me-2"></i> Masuk
                            </button>
                        </div>

                        <div class="text-center mt-4">
                            <span class="text-muted small">Belum punya akun?</span>
                            <a href="{{ route('register') }}" class="register-link ms-1 small">Daftar sekarang</a>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection