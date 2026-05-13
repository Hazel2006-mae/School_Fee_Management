@extends('layouts.app')

@section('title', 'Student Accounts — School Fee Collection System')

@section('content')
        {{-- Page Header --}}
        <div style="display: flex; justify-content: space-between; align-items: flex-start; gap: 1rem; margin-bottom: 2rem;">
            <div>
                <h1 style="font-size: 1.875rem; font-weight: 800; color: var(--primary); margin: 0;">Student Accounts</h1>
                <p style="color: var(--text-muted); margin-top: 0.25rem;">Search, review, and manage student records linked to fee assessment details.</p>
            </div>
            @if(Auth::user()->role === 'admin')
                <div style="display: flex; gap: 0.75rem;">
                    <a href="{{ route('students.export') }}" class="btn btn-outline" style="white-space: nowrap; padding: 0.75rem 1.5rem;">
                        <i class="bi bi-file-earmark-arrow-down"></i> Export CSV
                    </a>
                    <a href="{{ route('students.create') }}" class="btn btn-primary" style="white-space: nowrap; padding: 0.75rem 1.5rem;">
                        <i class="bi bi-person-plus-fill"></i> Add New Student
                    </a>
                </div>
            @endif
        </div>

        {{-- Search/Filter Card --}}
        <div class="card" style="padding: 1.5rem; margin-bottom: 2rem;">
            <form method="GET" action="{{ route('students.index') }}" style="display: flex; gap: 1rem;">
                <div style="flex: 1; position: relative;">
                    <i class="bi bi-search" style="position: absolute; left: 1rem; top: 50%; transform: translateY(-50%); color: var(--text-muted);"></i>
                    <input id="search" name="search" type="search" value="{{ $search ?? '' }}" 
                           placeholder="Search by student name, ID, or grade level..." 
                           class="form-input" style="padding-left: 2.75rem;">
                </div>
                <button type="submit" class="btn btn-primary" style="padding: 0.75rem 2rem;">Search</button>
            </form>
        </div>

        {{-- Results Table --}}
        <div class="card">
            <div style="overflow-x: auto;">
                <table class="data-table">
                    <thead>
                        <tr>
                            <th>Student ID</th>
                            <th>Full Name</th>
                            <th>Grade Level</th>
                            <th>Program</th>
                            <th>Section</th>
                            <th>Guardian</th>
                            <th style="text-align: right;">Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($students as $student)
                            <tr>
                                <td style="font-family: monospace; font-weight: 600; color: var(--primary);">{{ $student->student_id }}</td>
                                <td>
                                    <a href="{{ route('students.show', $student) }}" style="font-weight: 700; color: var(--accent); text-decoration: none;">
                                        {{ $student->full_name }}
                                    </a>
                                </td>
                                <td>{{ $student->grade_level }}</td>
                                <td>
                                    <span style="font-weight: 600; color: var(--text-main);">{{ $student->program ?: '—' }}</span>
                                </td>
                                <td><span class="badge" style="background: #f1f5f9; color: var(--text-main);">{{ $student->section }}</span></td>
                                <td>
                                    <div style="font-size: 0.875rem; font-weight: 600;">{{ $student->guardian_name }}</div>
                                    <div style="font-size: 0.75rem; color: var(--text-muted);">{{ $student->guardian_contact }}</div>
                                </td>
                                <td style="text-align: right;">
                                    <div style="display: flex; gap: 0.5rem; justify-content: flex-end;">
                                        <a href="{{ route('balances.show', $student) }}" class="btn btn-outline" style="padding: 0.4rem; border-radius: 0.5rem;" title="Fee Summary">
                                            <i class="bi bi-wallet2" style="color: var(--success);"></i>
                                        </a>
                                        @if(Auth::user()->role === 'admin')
                                            <a href="{{ route('students.edit', $student) }}" class="btn btn-outline" style="padding: 0.4rem; border-radius: 0.5rem;" title="Edit Student">
                                                <i class="bi bi-pencil-square" style="color: var(--accent);"></i>
                                            </a>
                                            <form action="{{ route('students.destroy', $student) }}" method="POST" class="inline" onsubmit="return confirm('Delete this student account?');">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit" class="btn btn-outline" style="padding: 0.4rem; border-radius: 0.5rem;" title="Delete Student">
                                                    <i class="bi bi-trash3" style="color: var(--danger);"></i>
                                                </button>
                                            </form>
                                        @endif
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="7" style="text-align: center; padding: 3rem; color: var(--text-muted);">
                                    <i class="bi bi-people" style="font-size: 2rem; display: block; margin-bottom: 1rem; opacity: 0.5;"></i>
                                    No student records found matching your search.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            @if($students->hasPages())
                <div style="padding: 1.25rem; border-top: 1px solid var(--border); display: flex; justify-content: flex-end;">
                    {{ $students->withQueryString()->links() }}
                </div>
            @endif
        </div>
@endsection