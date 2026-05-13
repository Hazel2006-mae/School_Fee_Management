@extends('layouts.app')

@section('title', 'User Management — School Fee Collection System')

@section('content')
    <div style="display: flex; justify-content: space-between; align-items: flex-start; gap: 1rem; margin-bottom: 1.5rem;">
        <div>
            <h2>User Management</h2>
            <p style="margin: 0.35rem 0 0 0; color: #64748b;">Manage administrator and cashier accounts for the fee collection system.</p>
        </div>
        <a href="{{ route('users.create') }}" class="btn btn-primary">Add New User</a>
    </div>

    <div class="card" style="padding: 1.5rem; margin-bottom: 1.5rem;">
        <form method="GET" action="{{ route('users.index') }}" style="display: flex; flex-wrap: wrap; gap: 1rem; align-items: flex-end;">
            <div style="flex: 1 1 240px; display: grid; gap: 0.5rem;">
                <label for="search" style="font-weight: 700;">Search users</label>
                <input id="search" name="search" value="{{ request('search') }}" placeholder="Name or email" style="padding: 0.85rem; border-radius: 0.75rem; border: 1px solid #d1d5db; width: 95%;">
            </div>

            <div style="flex: 1 1 220px; display: grid; gap: 0.5rem;">
                <label for="role" style="font-weight: 700;">Role</label>
                <select id="role" name="role" style="padding: 0.85rem; border-radius: 0.75rem; border: 1px solid #d1d5db; width: 95%;">
                    <option value="">All roles</option>
                    @foreach($roles as $value => $label)
                        <option value="{{ $value }}" {{ request('role') === $value ? 'selected' : '' }}>{{ $label }}</option>
                    @endforeach
                </select>
            </div>

            <button type="submit" class="btn btn-outline" style="min-height: 46px; align-self: flex-end; width:10%">Filter</button>
        </form>
    </div>

    <div class="card" style="padding: 1.5rem;">
        @if($users->count())
            <table style="width: 100%; border-collapse: collapse;">
                <thead>
                    <tr style="text-align: left; color: #334155; border-bottom: 1px solid #e2e8f0;">
                        <th style="padding: 0.85rem 0;">Name</th>
                        <th style="padding: 0.85rem 0;">Email</th>
                        <th style="padding: 0.85rem 0;">Role</th>
                        <th style="padding: 0.85rem 0;">Created</th>
                        <th style="padding: 0.85rem 0; width: 210px;">Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($users as $user)
                        <tr style="border-bottom: 1px solid #e2e8f0;">
                            <td style="padding: 1rem 0; vertical-align: top;">{{ $user->name }}</td>
                            <td style="padding: 1rem 0; vertical-align: top;">{{ $user->email }}</td>
                            <td style="padding: 1rem 0; vertical-align: top; text-transform: capitalize;">{{ $roles[$user->role] ?? ucfirst($user->role) }}</td>
                            <td style="padding: 1rem 0; vertical-align: top;">{{ $user->created_at->format('M d, Y') }}</td>
                            <td style="padding: 1rem 0; vertical-align: top; display: flex; gap: 0.75rem; flex-wrap: wrap;">
                                <a href="{{ route('users.edit', $user) }}" class="btn btn-outline">Edit</a>
                                <form method="POST" action="{{ route('users.destroy', $user) }}" onsubmit="return confirm('Delete this user?');" style="margin: 0;">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn btn-danger" {{ auth()->id() === $user->id ? 'disabled' : '' }}>Delete</button>
                                </form>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>

            @if($users->hasPages())
                <div style="margin-top: 1.5rem; display: flex; justify-content: flex-end;">
                    {{ $users->withQueryString()->links() }}
                </div>
            @endif
        @else
            <p style="margin: 0; color: #475569;">No users found. Use the button above to add a new system user.</p>
        @endif
    </div>
@endsection
