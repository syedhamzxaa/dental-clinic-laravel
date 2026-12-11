@extends('layouts.app')
@section('title','Sign In')
@section('content')
<div style="min-height:100vh;display:flex;align-items:center;justify-content:center;padding:1.5rem;position:relative;z-index:2;">
    <div style="width:100%;max-width:420px;">

        {{-- Logo area --}}
        <div class="text-center mb-4">
            <div style="width:64px;height:64px;background:linear-gradient(135deg,#2563eb,#3b82f6);border-radius:12px;display:flex;align-items:center;justify-content:center;font-size:1.6rem;color:#fff;margin:0 auto 1rem;box-shadow:0 8px 32px 0 rgba(37,99,235,0.15);">
                <i class="bi bi-tooth"></i>
            </div>
            <h3 style="color:#0f172a;font-weight:700;margin:0;letter-spacing:-0.01em;">Dental Clinic</h3>
            <p style="color:#64748b;font-size:.84rem;margin:.25rem 0 0;">Group 9 — UET Peshawar</p>
        </div>

        {{-- Glass Card --}}
        <div style="background:rgba(255, 255, 255, 0.75);backdrop-filter:blur(12px);-webkit-backdrop-filter:blur(12px);border:1px solid rgba(255, 255, 255, 0.5);border-radius:12px;padding:2.25rem 2rem;box-shadow:0 8px 32px 0 rgba(31, 38, 135, 0.035);">
            <h4 style="font-weight:700;margin-bottom:.25rem;font-size:1.25rem;color:#0f172a;">Sign In</h4>
            <p style="color:#475569;margin-bottom:1.5rem;font-size:.84rem;">Please enter your credentials to access the clinic portal</p>

            @if($errors->any())
                <div style="background:rgba(239,68,68,0.08);border:1px solid rgba(239,68,68,0.15);border-radius:8px;padding:.65rem .85rem;margin-bottom:1.25rem;font-size:.84rem;color:#ef4444;">
                    <i class="bi bi-exclamation-circle me-1"></i>{{ $errors->first() }}
                </div>
            @endif

            <form method="POST" action="{{ route('login.post') }}">@csrf
                <div class="mb-3">
                    <label style="font-weight:500;font-size:.84rem;color:#475569;margin-bottom:.35rem;display:block;">Username</label>
                    <div class="input-group">
                        <span class="input-group-text" style="border-radius:8px 0 0 8px;background:rgba(255, 255, 255, 0.4);border-color:#cbd5e1;color:#475569;">
                            <i class="bi bi-person"></i>
                        </span>
                        <input name="Username" type="text"
                            class="form-control @error('Username') is-invalid @enderror"
                            style="border-radius:0 8px 8px 0;border-left:none;background:rgba(255, 255, 255, 0.6);border-color:#cbd5e1;color:#0f172a;"
                            value="{{ old('Username') }}" placeholder="Enter your username" required autofocus>
                    </div>
                </div>

                <div class="mb-3">
                    <label style="font-weight:500;font-size:.84rem;color:#475569;margin-bottom:.35rem;display:block;">Password</label>
                    <div class="input-group">
                        <span class="input-group-text" style="border-radius:8px 0 0 8px;background:rgba(255, 255, 255, 0.4);border-color:#cbd5e1;color:#475569;">
                            <i class="bi bi-lock"></i>
                        </span>
                        <input name="password" type="password"
                            class="form-control"
                            style="border-radius:0 8px 8px 0;border-left:none;background:rgba(255, 255, 255, 0.6);border-color:#cbd5e1;color:#0f172a;"
                            placeholder="Enter your password" required>
                    </div>
                </div>

                <div class="mb-4 form-check d-flex align-items-center gap-2">
                    <input type="checkbox" name="remember" id="remember" class="form-check-input" style="border-color:#cbd5e1;cursor:pointer;">
                    <label class="form-check-label" for="remember" style="font-size:.82rem;color:#475569;cursor:pointer;user-select:none;margin-bottom:0;">Remember me</label>
                </div>

                <button type="submit" class="btn w-100 py-2 fw-semibold" style="background:linear-gradient(135deg,#2563eb,#1d4ed8);border:none;border-radius:8px;font-size:.92rem;color:#fff;box-shadow:0 3px 10px rgba(37,99,235,0.25);transition:all .2s ease;">
                    <i class="bi bi-box-arrow-in-right me-2"></i>Sign In
                </button>
            </form>

            <hr style="border-color:rgba(255, 255, 255, 0.5);margin:1.5rem 0;opacity:0.8;">
            <p class="text-center mb-3" style="font-size:.84rem;color:#475569;">
                New patient? <a href="{{ route('register') }}" class="fw-semibold text-decoration-none" style="color:#2563eb;">Create account</a>
            </p>

            {{-- Demo Hint --}}
            <div style="background:rgba(255, 255, 255, 0.4);border:1px solid rgba(255, 255, 255, 0.5);border-radius:8px;padding:.8rem 1rem;font-size:.78rem;color:#475569;">
                <div class="fw-semibold mb-1" style="color:#2563eb;"><i class="bi bi-info-circle me-1"></i>Demo credentials (password: <code style="background:rgba(37,99,235,0.04);color:#2563eb;padding:.1em .35em;border-radius:4px;">pass123</code>)</div>
                <div style="line-height:1.4;">Patient: <code style="background:rgba(37,99,235,0.04);color:#2563eb;padding:.1em .35em;border-radius:4px;">ali.raza</code> &nbsp;|&nbsp; Dentist: <code style="background:rgba(37,99,235,0.04);color:#2563eb;padding:.1em .35em;border-radius:4px;">dr.tariq</code> &nbsp;|&nbsp; Admin: <code style="background:rgba(37,99,235,0.04);color:#2563eb;padding:.1em .35em;border-radius:4px;">admin.john</code></div>
            </div>
        </div>
    </div>
</div>
@endsection
