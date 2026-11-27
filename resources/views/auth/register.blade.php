@extends('layouts.app')

@section('title', 'Register')

@section('content')
<style>
    .register-wrapper {
        min-height: 80vh;
        display: flex;
        align-items: center;
    }
    .register-card {
        background: rgba(255, 255, 255, 0.92);
        backdrop-filter: blur(12px);
        border-radius: 2rem;
        border: 1px solid rgba(255,255,255,0.5);
        box-shadow: 0 20px 35px -12px rgba(0,0,0,0.1);
        transition: transform 0.2s;
    }
    .register-card:hover {
        transform: translateY(-4px);
    }
    .register-title {
        font-size: 1.8rem;
        font-weight: 800;
        background: linear-gradient(135deg, #1e40af, #3b82f6);
        background-clip: text;
        -webkit-background-clip: text;
        color: transparent;
        letter-spacing: -0.02em;
    }
    .form-control-register {
        border: 1px solid #e2e8f0;
        border-radius: 2rem;
        padding: 0.7rem 1.2rem;
        font-size: 0.9rem;
        transition: all 0.2s;
        background: #ffffff;
    }
    .form-control-register:focus {
        border-color: #3b82f6;
        box-shadow: 0 0 0 3px rgba(59,130,246,0.15);
        outline: none;
    }
    .btn-register {
        background: linear-gradient(135deg, #2563eb, #1d4ed8);
        border: none;
        border-radius: 2rem;
        padding: 0.7rem 1.5rem;
        font-weight: 600;
        font-size: 1rem;
        color: white;
        transition: all 0.2s;
    }
    .btn-register:hover {
        transform: translateY(-2px);
        box-shadow: 0 8px 18px rgba(37,99,235,0.3);
        background: linear-gradient(135deg, #1d4ed8, #1e40af);
    }
    .login-link {
        color: #2563eb;
        text-decoration: none;
        font-weight: 500;
        transition: 0.2s;
    }
    .login-link:hover {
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
    .input-icon .form-control-register {
        padding-left: 2.5rem;
    }
</style>

<div class="container register-wrapper">
    <div class="row justify-content-center w-100">
        <div class="col-md-6 col-lg-5 col-xl-4">
            <div class="card register-card">
                <div class="card-body p-4 p-md-5">
                    <div class="text-center mb-4">
                        <div class="register-title mb-2">Daftar Akun</div>
                        <p class="text-muted small">Buat akun sebagai peminjam</p>
                    </div>

                    <form method="POST" action="{{ route('register') }}">
                        @csrf

                        <div class="mb-3">
                            <label class="form-label fw-semibold small">Nama Lengkap</label>
                            <div class="input-icon">
                                <i class="fas fa-user"></i>
                                <input type="text" class="form-control-register w-100 @error('name') is-invalid @enderror" 
                                       name="name" value="{{ old('name') }}" placeholder="Nama lengkap" required autofocus>
                            </div>
                            @error('name')
                                <div class="invalid-feedback d-block">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="mb-3">
                            <label class="form-label fw-semibold small">Email</label>
                            <div class="input-icon">
                                <i class="fas fa-envelope"></i>
                                <input type="email" class="form-control-register w-100 @error('email') is-invalid @enderror" 
                                       name="email" value="{{ old('email') }}" placeholder="nama@email.com" required>
                            </div>
                            @error('email')
                                <div class="invalid-feedback d-block">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="mb-3">
                            <label class="form-label fw-semibold small">Password</label>
                            <div class="input-icon">
                                <i class="fas fa-lock"></i>
                                <input type="password" class="form-control-register w-100 @error('password') is-invalid @enderror" 
                                       name="password" placeholder="Minimal 8 karakter" required>
                            </div>
                            @error('password')
                                <div class="invalid-feedback d-block">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="mb-4">
                            <label class="form-label fw-semibold small">Konfirmasi Password</label>
                            <div class="input-icon">
                                <i class="fas fa-check-circle"></i>
                                <input type="password" class="form-control-register w-100" 
                                       name="password_confirmation" placeholder="Ulangi password" required>
                            </div>
                        </div>

                        <div class="d-grid">
                            <button type="submit" class="btn btn-register">
                                <i class="fas fa-user-plus me-2"></i> Daftar
                            </button>
                        </div>

                        <div class="text-center mt-4">
                            <span class="text-muted small">Sudah punya akun?</span>
                            <a href="{{ route('login') }}" class="login-link ms-1 small">Masuk sekarang</a>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection