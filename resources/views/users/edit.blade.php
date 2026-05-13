@extends('layouts.app')

@section('title', 'Edit User — School Fee Collection System')

@section('content')
    <div style="display: flex; justify-content: space-between; align-items: flex-start; gap: 1rem; margin-bottom: 1.5rem;">
        <div>
            <h2 style="margin: 0; font-size: 1.75rem;">Edit System User</h2>
            <p style="margin: 0.35rem 0 0 0; color: #64748b;">Update account details or change the role of this user.</p>
        </div>
        <a href="{{ route('users.index') }}" class="btn btn-outline">Back to users</a>
    </div>

    <div class="card" style="padding: 1.75rem; max-width: 640px;">
        <form method="POST" action="{{ route('users.update', $user) }}" style="display: grid; gap: 1.25rem;">
            @csrf
            @method('PUT')

            <div style="display: grid; gap: 0.5rem;">
                <label for="name" style="font-weight: 700;">Name</label>
                <input id="name" type="text" name="name" value="{{ old('name', $user->name) }}" style="padding: 0.85rem; border-radius: 0.75rem; border: 1px solid #d1d5db;" required>
                @error('name')
                    <span class="text-danger">{{ $message }}</span>
                @enderror
            </div>

            <div style="display: grid; gap: 0.5rem;">
                <label for="email" style="font-weight: 700;">Email</label>
                <input id="email" type="email" name="email" value="{{ old('email', $user->email) }}" style="padding: 0.85rem; border-radius: 0.75rem; border: 1px solid #d1d5db;" required>
                @error('email')
                    <span class="text-danger">{{ $message }}</span>
                @enderror
            </div>

            <div style="display: grid; gap: 0.5rem;">
                <label for="role" style="font-weight: 700;">Role</label>
                <select id="role" name="role" style="padding: 0.85rem; border-radius: 0.75rem; border: 1px solid #d1d5db;" required {{ $user->id === auth()->id() ? 'disabled' : '' }}>
                    @foreach($roles as $value => $label)
                        <option value="{{ $value }}" {{ old('role', $user->role) === $value ? 'selected' : '' }}>{{ $label }}</option>
                    @endforeach
                </select>
                @if($user->id === auth()->id())
                    <span style="font-size: 0.875rem; color: #64748b;">You cannot change your own role.</span>
                @endif
                @error('role')
                    <span class="text-danger">{{ $message }}</span>
                @enderror
            </div>

            <div style="display: grid; gap: 0.5rem;">
                <label for="password" style="font-weight: 700;">New Password</label>
                <input id="password" type="password" name="password" style="padding: 0.85rem; border-radius: 0.75rem; border: 1px solid #d1d5db;">
                @error('password')
                    <span class="text-danger">{{ $message }}</span>
                @enderror
                <span style="font-size: 0.875rem; color: #64748b;">Leave blank to keep the existing password.</span>
            </div>

            <div style="display: grid; gap: 0.5rem;">
                <label for="password_confirmation" style="font-weight: 700;">Confirm New Password</label>
                <input id="password_confirmation" type="password" name="password_confirmation" style="padding: 0.85rem; border-radius: 0.75rem; border: 1px solid #d1d5db;">
            </div>

            <button type="submit" class="btn btn-primary" style="padding: 0.95rem 1.5rem;">Update User</button>
        </form>
    </div>
@endsection
