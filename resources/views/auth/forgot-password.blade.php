@extends('layouts.guest')

@section('title', 'Forgot Password — USJ-R School Fee System')

@section('content')
    <div style="margin-bottom: 1.5rem; font-size: 0.9rem; color: #64748b; line-height: 1.5;">
        {{ __('Forgot your password? No problem. Just let us know your email address and we will email you a password reset link that will allow you to choose a new one.') }}
    </div>

    <!-- Session Status -->
    @if (session('status'))
        <div style="margin-bottom: 1.5rem; color: #059669; background-color: #d1fae5; padding: 0.75rem; border-radius: 0.5rem; font-weight: 600; font-size: 0.875rem;">
            {{ session('status') }}
        </div>
    @endif

    <form method="POST" action="{{ route('password.email') }}">
        @csrf

        <!-- Email Address -->
        <div class="form-group">
            <label for="email" class="form-label">Email Address</label>
            <input id="email" class="form-input" type="email" name="email" value="{{ old('email') }}" required autofocus placeholder="admin@usjr.edu.ph">
            @error('email')
                <div class="form-error">{{ $message }}</div>
            @enderror
        </div>

        <div style="margin-top: 2rem; display: flex; align-items: center; justify-content: space-between;">
            <a href="{{ route('login') }}" style="font-size: 0.875rem; color: #64748b; text-decoration: none; font-weight: 500;">Back to Login</a>
            <button type="submit" class="btn btn-primary">
                {{ __('Email Reset Link') }}
            </button>
        </div>
    </form>
@endsection
