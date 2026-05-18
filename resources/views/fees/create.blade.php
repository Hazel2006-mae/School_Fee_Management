@extends('layouts.app')

@section('title', 'Add Fee Structure — School Fee Collection System')

@section('content')
<div class="space-y-6">
    <div style="display: flex; justify-content: space-between; align-items: flex-start; gap: 1rem; margin-bottom: 2rem;">
        <div>
            <p style="text-transform: uppercase; letter-spacing: 0.1em; font-size: 0.75rem; font-weight: 700; color: var(--accent); margin: 0;">Fee Management</p>
            <h1 style="font-size: 1.875rem; font-weight: 800; color: var(--primary); margin: 0.25rem 0 0 0;">Add Fee Structure</h1>
            <p style="color: var(--text-muted); margin-top: 0.25rem;">Define a new fee type with amount, schedule, and category for specific grade levels and programs.</p>
        </div>
        <a href="{{ route('fees.index') }}" class="btn btn-outline" style="padding: 0.75rem 1.25rem;">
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
        <form method="POST" action="{{ route('fees.store') }}">
            @csrf

            <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(300px, 1fr)); gap: 1.5rem; margin-bottom: 2rem;">
                {{-- Basic Fee Info --}}
                <div class="form-group" style="margin-bottom: 0;">
                    <label for="fee_type" class="form-label">Fee Type / Description</label>
                    <input type="text" id="fee_type" name="fee_type" value="{{ old('fee_type') }}" class="form-input" placeholder="e.g., Tuition Fee" required>
                </div>

                <div class="form-group" style="margin-bottom: 0;">
                    <label for="amount" class="form-label">Amount (₱)</label>
                    <input type="number" step="0.01" id="amount" name="amount" value="{{ old('amount') }}" class="form-input" placeholder="0.00" required>
                </div>

                {{-- Targeting --}}
                <div class="form-group" style="margin-bottom: 0;">
                    <label for="grade_level" class="form-label">Grade Level / Year</label>
                    <select id="grade_level" name="grade_level" class="form-input" required>
                        <option value="">Select grade level</option>
                        <option value="All level" {{ old('grade_level') === 'All level' ? 'selected' : '' }}>All level</option>
                        <option value="1st Year" {{ old('grade_level') === '1st Year' ? 'selected' : '' }}>1st Year</option>
                        <option value="2nd Year" {{ old('grade_level') === '2nd Year' ? 'selected' : '' }}>2nd Year</option>
                        <option value="3rd Year" {{ old('grade_level') === '3rd Year' ? 'selected' : '' }}>3rd Year</option>
                        <option value="4th Year" {{ old('grade_level') === '4th Year' ? 'selected' : '' }}>4th Year</option>
                    </select>
                </div>

                <div class="form-group" style="margin-bottom: 0;">
                    <label for="program_id" class="form-label">Program</label>
                    <select id="program_id" name="program_id" class="form-input">
                        <option value="">All Program</option>
                        @foreach($programs as $program)
                            <option value="{{ $program->id }}" {{ old('program_id') == $program->id ? 'selected' : '' }}>
                                {{ $program->code }} — {{ $program->name }}
                            </option>
                        @endforeach
                    </select>
                </div>

                {{-- Schedule --}}
                <div class="form-group" style="margin-bottom: 0;">
                    <label for="academic_year" class="form-label">Academic Year</label>
                    <input type="text" id="academic_year" name="academic_year" value="{{ old('academic_year') }}" class="form-input" placeholder="e.g., 2025-2026" required>
                </div>

                <div class="form-group" style="margin-bottom: 0;">
                    <label for="semester" class="form-label">Semester</label>
                    <select id="semester" name="semester" class="form-input" required>
                        <option value="">Select semester</option>
                        <option value="1st Semester" {{ old('semester') === '1st Semester' ? 'selected' : '' }}>1st Semester</option>
                        <option value="2nd Semester" {{ old('semester') === '2nd Semester' ? 'selected' : '' }}>2nd Semester</option>
                    </select>
                </div>
            </div>

            <div style="border-top: 1px dashed var(--border); padding-top: 1.5rem; margin-top: 1.5rem; margin-bottom: 1.5rem;">
                <label class="form-label">Payment Category</label>
                <div style="display: flex; gap: 2rem; margin-top: 0.75rem;">
                    <label style="display: flex; align-items: center; gap: 0.5rem; cursor: pointer;">
                        <input type="radio" name="category" value="mandatory" {{ old('category', 'mandatory') === 'mandatory' ? 'checked' : '' }} style="width: 1.2rem; height: 1.2rem; cursor: pointer;">
                        <span style="font-size: 0.9375rem; font-weight: 500; color: var(--text-main);">Mandatory</span>
                    </label>
                    <label style="display: flex; align-items: center; gap: 0.5rem; cursor: pointer;">
                        <input type="radio" name="category" value="optional" {{ old('category') === 'optional' ? 'checked' : '' }} style="width: 1.2rem; height: 1.2rem; cursor: pointer;">
                        <span style="font-size: 0.9375rem; font-weight: 500; color: var(--text-main);">Optional</span>
                    </label>
                </div>
                <p style="font-size: 0.8125rem; color: var(--text-muted); margin-top: 0.75rem;">Mandatory fees are automatically added to student balances upon assessment.</p>
            </div>

            <div style="display: flex; justify-content: flex-end; gap: 1rem; margin-top: 2.5rem; padding-top: 1.5rem; border-top: 1px solid var(--border);">
                <a href="{{ route('fees.index') }}" class="btn btn-outline" style="min-width: 120px; justify-content: center;">Cancel</a>
                <button type="submit" class="btn btn-primary" style="min-width: 180px; justify-content: center;">
                    <i class="bi bi-check-lg"></i> Save Fee Structure
                </button>
            </div>
        </form>
    </div>
</div>
@endsection