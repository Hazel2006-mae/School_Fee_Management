@extends('layouts.app')

@section('title', 'Fee Structures — School Fee Collection System')

@section('content')

        {{-- Page Header --}}
        <div class="page-header">
            <div>
                <h1 class="page-title">Fee Structures</h1>
                <p class="page-description">Configure fee types, amounts, and schedules for different grade levels and programs.</p>
            </div>
            <a href="{{ route('fees.create') }}" class="btn-primary">
                Add Fee Structure
            </a>
        </div>

        <div class="search-card">
            <form method="GET" action="{{ route('fees.index') }}" class="search-form" style="display: flex; flex-wrap: nowrap; gap: 1rem; align-items: flex-end;">
                <div style="flex: 1;">
                    <label for="grade_level" class="form-label" style="display: block; margin-bottom: 0.5rem; font-weight: 600; font-size: 0.875rem;">Grade Level</label>
                    <select id="grade_level" name="grade_level" class="search-field" style="width: 100%;">
                        <option value="">All Grades</option>
                        <option value="All level" {{ request('grade_level') === 'All level' ? 'selected' : '' }}>All level</option>
                        <option value="1st Year" {{ request('grade_level') === '1st Year' ? 'selected' : '' }}>1st Year</option>
                        <option value="2nd Year" {{ request('grade_level') === '2nd Year' ? 'selected' : '' }}>2nd Year</option>
                        <option value="3rd Year" {{ request('grade_level') === '3rd Year' ? 'selected' : '' }}>3rd Year</option>
                        <option value="4th Year" {{ request('grade_level') === '4th Year' ? 'selected' : '' }}>4th Year</option>
                    </select>
                </div>
                <div style="flex: 1;">
                    <label for="academic_year" class="form-label" style="display: block; margin-bottom: 0.5rem; font-weight: 600; font-size: 0.875rem;">Academic Year</label>
                    <input id="academic_year" name="academic_year" type="text" value="{{ request('academic_year') }}" placeholder="e.g. 2024-2025" class="search-field" style="width: 100%;" />
                </div>
                <div style="flex: 1;">
                    <label for="semester" class="form-label" style="display: block; margin-bottom: 0.5rem; font-weight: 600; font-size: 0.875rem;">Semester</label>
                    <select id="semester" name="semester" class="search-field" style="width: 100%;">
                        <option value="">All Semesters</option>
                        <option value="1st Semester" {{ request('semester') === '1st Semester' ? 'selected' : '' }}>1st Semester</option>
                        <option value="2nd Semester" {{ request('semester') === '2nd Semester' ? 'selected' : '' }}>2nd Semester</option>
                    </select>
                </div>
                <button type="submit" class="search-button">Filter</button>
            </form>
        </div>

        {{-- Results Info --}}
        <p class="text-sm text-gray-600 mb-4">Showing {{ $feeStructures->count() }} of {{ $feeStructures->total() }} fee structures.</p>

        {{-- Fee Table Card --}}
        <div class="results-card">
            <div class="table-inner">
                <table class="stu-table">
                    <thead>
                        <tr>
                            <th>Fee Type</th>
                            <th>Amount</th>
                            <th>Grade Level</th>
                            <th>Program</th>
                            <th>Academic Year</th>
                            <th>Semester</th>
                            <th>Category</th>
                            <th style="text-align: right;">Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($feeStructures as $fee)
                            <tr>
                                <td style="font-weight: 600; color: #1e293b;">{{ $fee->fee_type }}</td>
                                <td style="color: #475569;">₱{{ number_format($fee->amount, 2) }}</td>
                                <td>{{ $fee->grade_level }}</td>
                                <td>{{ $fee->program ? $fee->program->code : 'All Program' }}</td>
                                <td>{{ $fee->academic_year }}</td>
                                <td>{{ $fee->semester }}</td>
                                <td>
                                    @if($fee->category === 'mandatory')
                                        <span class="badge badge-success" style="background: #ecfdf5; color: #065f46; border: 1px solid #d1fae5;">Mandatory</span>
                                    @else
                                        <span class="badge" style="background: #f8fafc; color: #475569; border: 1px solid #e2e8f0;">Optional</span>
                                    @endif
                                </td>
                                <td class="stu-table__actions">
                                    <div class="action-group">
                                        <a href="{{ route('fees.edit', $fee) }}" class="action-button action-button--edit">Edit</a>
                                        <form action="{{ route('fees.destroy', $fee) }}" method="POST" class="inline" onsubmit="return confirm('Delete this fee structure?');">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="action-button action-button--delete">Delete</button>
                                        </form>
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="8" style="padding: 2rem; text-align: center; color: #64748b;">No fee structures match your filters.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            {{-- Pagination --}}
            <div style="padding: 1rem 1.5rem; background: #f8fafc; border-top: 1px solid #e2e8f0;">
                {{ $feeStructures->withQueryString()->links() }}
            </div>
        </div>
@endsection