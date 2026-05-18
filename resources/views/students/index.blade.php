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
                    <button type="button" onclick="openProgramModal()" class="btn btn-outline" style="white-space: nowrap; padding: 0.75rem 1.5rem; color: var(--accent); border-color: var(--accent);">
                        <i class="bi bi-plus-circle-fill"></i> Add Program
                    </button>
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
                                    <span style="font-weight: 600; color: var(--text-main);">{{ $student->program ? $student->program->code : '—' }}</span>
                                </td>
                                <td><span class="badge" style="background: #f1f5f9; color: var(--text-main);padding: 0.4rem 1rem; white-space: nowrap;">{{ $student->section }}</span></td>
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

    {{-- Add Program Modal (Admin Only) --}}
    @if(Auth::user()->role === 'admin')
    <div id="programModal" style="display: none; position: fixed; inset: 0; z-index: 1000; align-items: center; justify-content: center; padding: 1.5rem;">
        {{-- Backdrop --}}
        <div onclick="closeProgramModal()" style="position: absolute; inset: 0; background: rgba(15, 23, 42, 0.6); backdrop-filter: blur(8px); transition: all 0.3s ease;"></div>
        
        {{-- Modal Box --}}
        <div style="position: relative; background: white; width: 100%; max-width: 500px; border-radius: 1.5rem; box-shadow: 0 25px 50px -12px rgba(0, 0, 0, 0.25); overflow: hidden; transform: scale(0.95); opacity: 0; transition: all 0.3s ease; border: 1px solid rgba(226, 232, 240, 0.8);" id="programModalBox">
            {{-- Modal Header --}}
            <div style="padding: 1.5rem 2rem; border-bottom: 1px solid #f1f5f9; display: flex; align-items: center; justify-content: space-between; background: #fafafa;">
                <div>
                    <h3 style="margin: 0; font-size: 1.25rem; font-weight: 800; color: var(--primary);">Add New Program</h3>
                    <p style="margin: 0.25rem 0 0 0; font-size: 0.75rem; color: var(--text-muted);">Create a master program option for student enrollment and billing.</p>
                </div>
                <button type="button" onclick="closeProgramModal()" style="background: none; border: none; font-size: 1.5rem; cursor: pointer; color: var(--text-muted);">
                    <i class="bi bi-x-lg" style="font-size: 1.25rem;"></i>
                </button>
            </div>
            
            {{-- Modal Body --}}
            <form action="{{ route('programs.store') }}" method="POST" style="margin: 0;">
                @csrf
                <div style="padding: 2rem; display: flex; flex-direction: column; gap: 1.25rem;">
                    
                    {{-- Validation Errors inside Modal --}}
                    @if($errors->has('code') || $errors->has('name'))
                        <div style="background: #fef2f2; border: 1px solid #fca5a5; border-radius: 0.75rem; padding: 1rem; color: #b91c1c; font-size: 0.875rem;">
                            <ul style="margin: 0; padding-left: 1.25rem;">
                                @foreach($errors->all() as $error)
                                    <li>{{ $error }}</li>
                                @endforeach
                            </ul>
                        </div>
                    @endif

                    <div>
                        <label for="modal_code" style="display: block; font-size: 0.875rem; font-weight: 700; color: var(--primary); margin-bottom: 0.5rem; text-transform: uppercase; letter-spacing: 0.05em;">Program Code</label>
                        <input type="text" id="modal_code" name="code" value="{{ old('code') }}" required placeholder="e.g., BSIT" style="width: 100%; padding: 0.75rem 1rem; border: 1px solid var(--border); border-radius: 0.75rem; font-size: 1rem; transition: border-color 0.2s;" oninput="this.value = this.value.toUpperCase()">
                        <span style="font-size: 0.75rem; color: var(--text-muted); margin-top: 0.25rem; display: block;">Letters, numbers, spaces, or dashes only. Will be auto-capitalized.</span>
                    </div>

                    <div>
                        <label for="modal_name" style="display: block; font-size: 0.875rem; font-weight: 700; color: var(--primary); margin-bottom: 0.5rem; text-transform: uppercase; letter-spacing: 0.05em;">Program Name</label>
                        <input type="text" id="modal_name" name="name" value="{{ old('name') }}" required placeholder="e.g., Bachelor of Science in Information Technology" style="width: 100%; padding: 0.75rem 1rem; border: 1px solid var(--border); border-radius: 0.75rem; font-size: 1rem; transition: border-color 0.2s;">
                    </div>
                </div>

                {{-- Modal Footer --}}
                <div style="padding: 1.5rem 2rem; border-top: 1px solid #f1f5f9; display: flex; justify-content: flex-end; gap: 0.75rem; background: #fafafa;">
                    <button type="button" onclick="closeProgramModal()" class="btn btn-outline" style="padding: 0.5rem 1.25rem;">Cancel</button>
                    <button type="submit" class="btn btn-primary" style="padding: 0.5rem 1.5rem;">Save Program</button>
                </div>
            </form>
        </div>
    </div>

    <script>
        function openProgramModal() {
            const modal = document.getElementById('programModal');
            const box = document.getElementById('programModalBox');
            modal.style.display = 'flex';
            setTimeout(() => {
                box.style.transform = 'scale(1)';
                box.style.opacity = '1';
            }, 10);
        }

        function closeProgramModal() {
            const modal = document.getElementById('programModal');
            const box = document.getElementById('programModalBox');
            box.style.transform = 'scale(0.95)';
            box.style.opacity = '0';
            setTimeout(() => {
                modal.style.display = 'none';
            }, 300);
        }

        @if($errors->has('code') || $errors->has('name'))
            window.addEventListener('DOMContentLoaded', () => {
                openProgramModal();
            });
        @endif
    </script>
    @endif
@endsection