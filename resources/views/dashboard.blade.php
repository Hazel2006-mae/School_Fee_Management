@extends('layouts.app')

@section('title', 'Dashboard — School Fee Collection System')

@section('content')
    <div style="margin-bottom: 2rem;">
        <h1 style="font-weight: 800; font-size: 1.875rem; color: var(--primary); margin: 0;">Dashboard Overview</h1>
        <p style="color: var(--text-muted); margin-top: 0.25rem;">Welcome back! Here's what's happening with the school fees today.</p>
    </div>

    {{-- Summary Cards --}}
    <div class="stats-grid">
        <div class="stat-card">
            <div class="stat-label">Total Students</div>
            <div class="stat-value">{{ number_format($totalStudents) }}</div>
            <div class="stat-trend trend-up">
                <i class="bi bi-arrow-up-short"></i> Real-time student count
            </div>
        </div>
        <div class="stat-card">
            <div class="stat-label">Total Collected</div>
            <div class="stat-value">₱{{ number_format($totalCollected, 2) }}</div>
            <div class="stat-trend trend-up">
                <i class="bi bi-arrow-up-short"></i> Total payments collected
            </div>
        </div>
        <div class="stat-card">
            <div class="stat-label">Outstanding Balances</div>
            <div class="stat-value">₱{{ number_format($outstandingBalances, 2) }}</div>
            <div class="stat-trend trend-down">
                <i class="bi bi-arrow-down-short"></i> Total unpaid balance
            </div>
        </div>
        <div class="stat-card">
            <div class="stat-label">Delinquent Accounts</div>
            <div class="stat-value">{{ number_format($delinquentAccounts) }}</div>
            <div class="stat-trend" style="color: var(--warning)">
                <i class="bi bi-exclamation-triangle"></i> Review overdue accounts
            </div>
        </div>
    </div>

    <div style="display: grid; grid-template-columns: 2fr 1fr; gap: 1.5rem;">
        {{-- Recent Transactions --}}
        <div class="card">
            <div class="card-header">
                <h3 class="card-title">Recent Transactions</h3>
                <a href="{{ route('payments.index') }}" class="btn btn-outline" style="padding: 0.4rem 0.8rem; font-size: 0.875rem;">View All</a>
            </div>
            <table class="data-table">
                <thead>
                    <tr>
                        <th>Student Name</th>
                        <th>Fee Type</th>
                        <th>Amount</th>
                        <th>Date</th>
                        <th>Status</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($recentTransactions as $payment)
                        <tr>
                            <td style="font-weight: 600;">{{ $payment->student->name }}</td>
                            <td>{{ $payment->fee_type }}</td>
                            <td>₱{{ number_format($payment->amount, 2) }}</td>
                            <td>{{ $payment->payment_date->format('M d, Y') }}</td>
                            <td>
                                <span class="badge badge-success">Completed</span>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" style="text-align: center; padding: 2rem; color: var(--text-muted);">
                                No recent transactions available.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        {{-- Quick Actions & Alerts --}}
        <div style="display: flex; flex-direction: column; gap: 1.5rem;">
            <div class="card" style="padding: 1.5rem;">
                <h3 class="card-title" style="margin-bottom: 1.25rem;">Quick Actions</h3>
                <div style="display: flex; flex-direction: column; gap: 0.75rem;">
                    @if(Auth::user()->role === 'admin')
                    <a href="{{ route('students.create') }}" class="btn btn-primary" style="justify-content: center;">
                        <i class="bi bi-person-plus"></i> Add New Student
                    </a>
                    @endif
                    <a href="{{ route('payments.create') }}" class="btn btn-outline" style="justify-content: center;">
                        <i class="bi bi-plus-circle"></i> Record Payment
                    </a>
                    @if(Auth::user()->role === 'admin')
                    <a href="{{ route('reports.daily') }}" class="btn btn-outline" style="justify-content: center;">
                        <i class="bi bi-file-earmark-pdf"></i> Daily Report
                    </a>
                    @endif
                </div>
            </div>

            <div class="card" style="padding: 1.5rem; background: #fff7ed; border-color: #ffedd5;">
                <h3 class="card-title" style="color: #9a3412;">System Alert</h3>
                <p style="font-size: 0.875rem; color: #c2410c; margin-top: 0.5rem;">
                    There are <strong>{{ number_format($highBalanceAlerts->count()) }} students</strong> with outstanding balances above ₱50,000. Please review the delinquent accounts list.
                </p>
                <a href="{{ route('balances.index') }}" style="display: inline-block; margin-top: 0.75rem; font-weight: 700; font-size: 0.875rem; color: #9a3412; text-decoration: none;">
                    Review Now <i class="bi bi-arrow-right"></i>
                </a>
            </div>
        </div>
    </div>
@endsection
