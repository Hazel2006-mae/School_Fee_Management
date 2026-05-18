@extends('layouts.app')

@section('title', 'Master Data Registry — School Fee Collection System')

@section('content')
    <div style="margin-bottom: 2rem; display: flex; justify-content: space-between; align-items: flex-start;">
        <div>
            <div style="display: flex; align-items: center; gap: 1rem; margin-bottom: 0.5rem;">
                <a href="{{ route('reports.index') }}" class="btn btn-outline" style="padding: 0.5rem; height: auto;">
                    <i class="bi bi-arrow-left"></i>
                </a>
                <h2 style="margin: 0; font-size: 1.5rem; font-weight: 800; color: var(--primary);">Master Data Registry</h2>
            </div>
            <p style="margin: 0; color: var(--text-muted); font-size: 0.875rem; padding-left: 3.5rem;">Consolidated overview of all student accounts, fees, and payment status across all modules.</p>
        </div>
        <div style="display: flex; gap: 0.5rem;">
            <button onclick="window.print()" class="btn btn-outline">
                <i class="bi bi-printer"></i> Print Registry
            </button>
            <a href="{{ route('reports.export.consolidated') }}" class="btn btn-primary">
                <i class="bi bi-download"></i> Export CSV
            </a>
        </div>
    </div>

    {{-- Master Stats --}}
    <div class="stats-grid" style="margin-bottom: 2rem;">
        <div class="stat-card">
            <div class="stat-label">Total Enrolled</div>
            <div class="stat-value">{{ number_format($totalStudents) }}</div>
            <div class="stat-trend">Active Students</div>
        </div>
        <div class="stat-card">
            <div class="stat-label">Total Assessment</div>
            <div class="stat-value">₱{{ number_format($totalAssessment, 2) }}</div>
            <div class="stat-trend" style="color: var(--primary)">Expected Revenue</div>
        </div>
        <div class="stat-card">
            <div class="stat-label">Total Collected</div>
            <div class="stat-value" style="color: var(--success)">₱{{ number_format($totalCollected, 2) }}</div>
            <div class="stat-trend trend-up">Current Collections</div>
        </div>
        <div class="stat-card">
            <div class="stat-label">Total Receivables</div>
            <div class="stat-value" style="color: var(--danger)">₱{{ number_format($totalBalance, 2) }}</div>
            <div class="stat-trend trend-down">Outstanding Balance</div>
        </div>
    </div>

    {{-- Consolidated Table --}}
    <div class="card">
        <div class="card-header" style="justify-content: space-between; align-items: center;">
            <h3 class="card-title">Student Financial Ledger</h3>
            <div style="display: flex; gap: 0.5rem;">
                <input type="text" placeholder="Filter by name or ID..." style="padding: 0.5rem; border: 1px solid var(--border); border-radius: 0.5rem; font-size: 0.875rem; min-width: 250px;">
            </div>
        </div>
        <div style="overflow-x: auto;">
            <table class="data-table">
                <thead>
                    <tr>
                        <th>Student Details</th>
                        <th>Year & Section</th>
                        <th>Assessment</th>
                        <th>Paid</th>
                        <th>Balance</th>
                        <th>Last Payment</th>
                        <th>Status</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($students as $student)
                        <tr>
                            <td>
                                <div style="font-weight: 700; color: var(--primary);">{{ $student['name'] }}</div>
                                <div style="font-size: 0.75rem; color: var(--text-muted);">ID: {{ $student['id'] }}</div>
                            </td>
                            <td>
                                <div style="font-weight: 600;">{{ $student['year_level'] }}</div>
                                <div style="font-size: 0.75rem; color: var(--text-muted);">{{ $student['section'] }}</div>
                            </td>
                            <td style="font-weight: 600;">₱{{ number_format($student['total_assessment'], 2) }}</td>
                            <td style="font-weight: 600; color: var(--success);">₱{{ number_format($student['total_paid'], 2) }}</td>
                            <td style="font-weight: 700; color: {{ $student['balance'] > 0 ? 'var(--danger)' : 'var(--success)' }}">
                                ₱{{ number_format($student['balance'], 2) }}
                            </td>
                            <td>{{ $student['last_payment_date'] }}</td>
                            <td>
                                @if($student['status'] === 'Settled')
                                    <span class="badge badge-success">Settled</span>
                                @else
                                    <span class="badge badge-warning">Pending</span>
                                @endif
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7" style="text-align: center; padding: 3rem; color: var(--text-muted);">
                                <i class="bi bi-inbox" style="font-size: 2rem; display: block; margin-bottom: 1rem;"></i>
                                No student data found.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        <div style="padding: 1rem 1.5rem; border-top: 1px solid var(--border);">
            {{ $students->links() }}
        </div>
    </div>
@endsection
