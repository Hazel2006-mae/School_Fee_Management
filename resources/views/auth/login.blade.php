@extends('layouts.guest')

@section('title', 'Login — USJ-R School Fee System')

@section('content')
    <form method="POST" action="{{ route('login') }}">
        @csrf

        <!-- Email Address -->
        <div class="form-group">
            <label for="email" class="form-label">Email Address</label>
            <input id="email" class="form-input" type="email" name="email" value="{{ old('email') }}" required autofocus placeholder="admin@usjr.edu.ph">
            @error('email')
                <div class="form-error">{{ $message }}</div>
            @enderror
        </div>

        <!-- Password -->
        <div class="form-group">
            <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 0.5rem;">
                <label for="password" class="form-label" style="margin-bottom: 0;">Password</label>
                @if (Route::has('password.request'))
                    <a href="{{ route('password.request') }}" style="font-size: 0.75rem; font-weight: 600; color: var(--accent); text-decoration: none;">Forgot password?</a>
                @endif
            </div>
            <input id="password" class="form-input" type="password" name="password" required placeholder="••••••••">
            @error('password')
                <div class="form-error">{{ $message }}</div>
            @enderror
        </div>

        <!-- Remember Me -->
        <div class="form-group" style="display: flex; align-items: center; gap: 0.5rem; margin-top: 1rem;">
            <input id="remember_me" type="checkbox" name="remember" style="width: 1rem; height: 1rem; cursor: pointer;">
            <label for="remember_me" class="form-label" style="margin-bottom: 0; font-weight: 500; cursor: pointer; color: var(--text-muted);">Remember this device</label>
        </div>

        <div style="margin-top: 2rem;">
            <button type="submit" class="btn btn-primary" style="width: 100%; justify-content: center; padding: 0.875rem;">
                Sign In <i class="bi bi-arrow-right"></i>
            </button>
        </div>
    </form>
@endsection
