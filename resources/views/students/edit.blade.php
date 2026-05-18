@extends('layouts.app')

@section('title', 'Edit Student — School Fee Collection System')

@section('content')
<div class="space-y-6">
    <div style="display: flex; justify-content: space-between; align-items: flex-start; gap: 1rem; margin-bottom: 2rem;">
        <div>
            <p style="text-transform: uppercase; letter-spacing: 0.1em; font-size: 0.75rem; font-weight: 700; color: var(--accent); margin: 0;">Student Management</p>
            <h1 style="font-size: 1.875rem; font-weight: 800; color: var(--primary); margin: 0.25rem 0 0 0;">Edit Student</h1>
            <p style="color: var(--text-muted); margin-top: 0.25rem;">Update the student account details and keep the fee assessment link current.</p>
        </div>
        <a href="{{ route('students.index') }}" class="btn btn-outline" style="padding: 0.75rem 1.25rem;">
            <i class="bi bi-arrow-left"></i> Back to List
        </a>
    </div>

    @if($errors->any())
        <div class="rounded-3xl border border-red-200 bg-red-50 p-4 text-sm text-red-700">
            <p class="font-semibold">Please fix the following issues:</p>
            <ul class="mt-2 list-disc space-y-1 pl-5">
                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <div class="card" style="padding: 2rem;">
        <form method="POST" action="{{ route('students.update', $student) }}">
            @csrf
            @method('PUT')

            <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(300px, 1fr)); gap: 1.5rem; margin-bottom: 2rem;">
                {{-- Student Identification --}}
                <div class="form-group" style="margin-bottom: 0;">
                    <label for="student_id" class="form-label">Student ID</label>
                    <input type="text" id="student_id" name="student_id" value="{{ old('student_id', $student->student_id) }}" class="form-input" placeholder="e.g., 2026-001" required>
                </div>

                <div class="form-group" style="margin-bottom: 0;">
                    <label for="full_name" class="form-label">Full Name</label>
                    <input type="text" id="full_name" name="full_name" value="{{ old('full_name', $student->full_name) }}" class="form-input" placeholder="e.g., Juan Dela Cruz" required>
                </div>

                {{-- Academic Info --}}
                <div class="form-group" style="margin-bottom: 0;">
                    <label for="grade_level" class="form-label">Grade Level / Year</label>
                    <select id="grade_level" name="grade_level" class="form-input" required>
                        <option value="">Select grade level</option>
                        <option value="1st Year" {{ old('grade_level', $student->grade_level) === '1st Year' ? 'selected' : '' }}>1st Year</option>
                        <option value="2nd Year" {{ old('grade_level', $student->grade_level) === '2nd Year' ? 'selected' : '' }}>2nd Year</option>
                        <option value="3rd Year" {{ old('grade_level', $student->grade_level) === '3rd Year' ? 'selected' : '' }}>3rd Year</option>
                        <option value="4th Year" {{ old('grade_level', $student->grade_level) === '4th Year' ? 'selected' : '' }}>4th Year</option>
                    </select>
                </div>

                <div class="form-group" style="margin-bottom: 0;">
                    <label for="program_id" class="form-label">Program / Course</label>
                    <select id="program_id" name="program_id" class="form-input" required>
                        <option value="">Select program</option>
                        @foreach($programs as $program)
                            <option value="{{ $program->id }}" {{ old('program_id', $student->program_id) == $program->id ? 'selected' : '' }}>
                                {{ $program->code }} — {{ $program->name }}
                            </option>
                        @endforeach
                    </select>
                </div>

                <div class="form-group" style="margin-bottom: 0;">
                    <label for="section" class="form-label">Section</label>
                    <input type="text" id="section" name="section" value="{{ old('section', $student->section) }}" class="form-input" placeholder="e.g., BSIT-3A" required>
                </div>
            </div>

            <div style="border-top: 1px dashed var(--border); padding-top: 1.5rem; margin-top: 1.5rem; margin-bottom: 1.5rem;">
                <h3 style="font-size: 1rem; font-weight: 700; color: var(--primary); margin-bottom: 1.25rem; display: flex; align-items: center; gap: 0.5rem;">
                    <i class="bi bi-person-lines-fill"></i> Parent / Guardian Information
                </h3>
                
                <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(300px, 1fr)); gap: 1.5rem;">
                    <div class="form-group" style="margin-bottom: 0;">
                        <label for="guardian_name" class="form-label">Full Name</label>
                        <input type="text" id="guardian_name" name="guardian_name" value="{{ old('guardian_name', $student->guardian_name) }}" class="form-input" placeholder="e.g., Maria Dela Cruz" required>
                    </div>

                    <div class="form-group" style="margin-bottom: 0;">
                        <label for="guardian_contact" class="form-label">Contact Number</label>
                        <input type="number" id="guardian_contact" name="guardian_contact" value="{{ old('guardian_contact', $student->guardian_contact) }}" class="form-input" placeholder="e.g., 09171234567" required>
                    </div>
                </div>
            </div>

            <div style="display: flex; justify-content: flex-end; gap: 1rem; margin-top: 2.5rem; padding-top: 1.5rem; border-top: 1px solid var(--border);">
                <a href="{{ route('students.index') }}" class="btn btn-outline" style="min-width: 120px; justify-content: center;">Cancel</a>
                <button type="submit" class="btn btn-primary" style="min-width: 160px; justify-content: center;">
                    <i class="bi bi-check-lg"></i> Save Changes
                </button>
            </div>
        </form>
    </div>
</div>
@endsection