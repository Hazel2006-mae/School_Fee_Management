@extends('layouts.app')

@section('title', 'Balances & Delinquency — School Fee Collection System')

@section('content')
    <div style="margin-bottom: 2rem; display: flex; justify-content: space-between; align-items: center;">
        <div>
            <h2 style="margin: 0; font-size: 1.5rem; font-weight: 800; color: var(--primary);">Balance & Delinquency Tracking</h2>
            <p style="margin: 0.25rem 0 0 0; color: var(--text-muted); font-size: 0.875rem;">Manage student outstanding balances and delinquencies.</p>
        </div>
        <a href="{{ route('balances.export') }}" class="btn btn-primary">
            <i class="bi bi-file-earmark-arrow-down"></i> Export CSV
        </a>
    </div>

    {{-- High Outstanding Amount Alerts --}}
    @if(count($highBalanceAlerts) > 0)
        <div style="background: #fef2f2; border-left: 4px solid var(--danger); padding: 1.25rem; border-radius: 0.5rem; margin-bottom: 2rem; box-shadow: 0 1px 3px rgba(0,0,0,0.1);">
            <div style="display: flex; align-items: center; gap: 0.75rem; margin-bottom: 0.5rem;">
                <i class="bi bi-exclamation-triangle-fill" style="color: var(--danger); font-size: 1.25rem;"></i>
                <h3 style="margin: 0; font-size: 1rem; font-weight: 700; color: #991b1b;">High Outstanding Balance Alerts</h3>
            </div>
            <p style="margin: 0 0 1rem 0; font-size: 0.875rem; color: #b91c1c;">The following students have balances exceeding ₱10,000. Immediate follow-up is recommended.</p>
            
            <div style="display: flex; flex-wrap: wrap; gap: 1rem;">
                @foreach($highBalanceAlerts as $alert)
                    <div style="background: white; border: 1px solid #fca5a5; padding: 0.75rem 1rem; border-radius: 0.5rem; flex: 1; min-width: 250px;">
                        <div style="font-weight: 700; color: var(--primary); margin-bottom: 0.25rem;">{{ $alert['name'] }}</div>
                        <div style="font-size: 0.75rem; color: var(--text-muted); margin-bottom: 0.5rem;">{{ $alert['year_level'] }} - {{ $alert['section'] }}</div>
                        <div style="font-size: 1.125rem; font-weight: 800; color: var(--danger);">₱{{ number_format($alert['balance'], 2) }}</div>
                    </div>
                @endforeach
            </div>
        </div>
    @endif

    {{-- Filters --}}
    <div class="card" style="margin-bottom: 2rem; padding: 1.5rem;">
        <form method="GET" action="{{ route('balances.index') }}" style="display: grid; grid-template-columns: 2fr 1fr 1fr 1fr auto auto; gap: 1rem; align-items: flex-end;">
            <div class="form-group" style="margin-bottom: 0;">
                <label class="form-label" for="search">Search Student</label>
                <div style="position: relative;">
                    <i class="bi bi-search" style="position: absolute; left: 1rem; top: 50%; transform: translateY(-50%); color: var(--text-muted);"></i>
                    <input type="text" class="form-input" id="search" name="search" placeholder="Student name..." value="{{ request('search') }}" style="padding-left: 2.5rem;">
                </div>
            </div>
            <div class="form-group" style="margin-bottom: 0;">
                <label class="form-label" for="year_level">Year Level</label>
                <select class="form-input" id="year_level" name="year_level">
                    <option value="">All Years</option>
                    <option value="1st Year" {{ request('year_level') === '1st Year' ? 'selected' : '' }}>1st Year</option>
                    <option value="2nd Year" {{ request('year_level') === '2nd Year' ? 'selected' : '' }}>2nd Year</option>
                    <option value="3rd Year" {{ request('year_level') === '3rd Year' ? 'selected' : '' }}>3rd Year</option>
                    <option value="4th Year" {{ request('year_level') === '4th Year' ? 'selected' : '' }}>4th Year</option>
                </select>
            </div>
            <div class="form-group" style="margin-bottom: 0;">
                <label class="form-label" for="section">Section</label>
                <input type="text" class="form-input" id="section" name="section" placeholder="e.g. BSCS-B" value="{{ request('section') }}">
            </div>
            <div class="form-group" style="margin-bottom: 0;">
                <label class="form-label" for="status">Status</label>
                <select class="form-input" id="status" name="status">
                    <option value="">All Status</option>
                    <option value="Pending" {{ request('status') === 'Pending' ? 'selected' : '' }}>Pending</option>
                    <option value="Settled" {{ request('status') === 'Settled' ? 'selected' : '' }}>Settled</option>
                </select>
            </div>
            <button type="submit" class="btn btn-primary" style="white-space: nowrap;">
                <i class="bi bi-funnel"></i> Filter
            </button>
            <a href="{{ route('balances.index') }}" class="btn btn-outline" style="white-space: nowrap;">
                Clear
            </a>
        </form>
    </div>

    {{-- Data Table --}}
    <div class="card">
        <div class="card-header">
            <div class="card-title">Student Balances ({{ $balances->count() }} results)</div>
        </div>
        <div style="overflow-x: auto;">
            <table class="data-table">
                <thead>
                    <tr>
                        <th>Student Name</th>
                        <th>Year & Section</th>
                        <th>Fee Type</th>
                        <th>Total Fee</th>
                        <th>Amount Paid</th>
                        <th>Outstanding Balance</th>
                        <th>Status</th>
                        <th style="text-align: right;">Action</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($balances as $balance)
                        <tr>
                            <td style="font-weight: 600; color: var(--primary);">{{ $balance['name'] }}</td>
                            <td>
                                <div style="font-size: 0.875rem;">{{ $balance['year_level'] }}</div>
                                <div style="font-size: 0.75rem; color: var(--text-muted);">{{ $balance['section'] }}</div>
                            </td>
                            <td>{{ $balance['fee_type'] }}</td>
                            <td>₱{{ number_format($balance['total_fee'], 2) }}</td>
                            <td>₱{{ number_format($balance['amount_paid'], 2) }}</td>
                            <td style="font-weight: 700; color: {{ $balance['balance'] > 0 ? 'var(--danger)' : 'var(--text-main)' }};">
                                ₱{{ number_format($balance['balance'], 2) }}
                            </td>
                            <td>
                                @if($balance['status'] === 'Settled')
                                    <span class="badge badge-success">Settled</span>
                                @else
                                    <span class="badge badge-warning">Pending</span>
                                @endif
                            </td>
                            <td style="text-align: right;">
                                @if($balance['status'] === 'Pending')
                                    <button class="btn btn-outline" style="padding: 0.375rem 0.75rem; font-size: 0.75rem;" onclick="alert('Marking account as settled for {{ $balance['name'] }}')">
                                        <i class="bi bi-check2-circle"></i> Settle
                                    </button>
                                @else
                                    <button class="btn btn-outline" style="padding: 0.375rem 0.75rem; font-size: 0.75rem; opacity: 0.5; cursor: not-allowed;" disabled>
                                        <i class="bi bi-check2-circle"></i> Settled
                                    </button>
                                @endif
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
        
        {{-- Results Summary --}}
        <div style="padding: 1rem 1.5rem; border-top: 1px solid var(--border); display: flex; justify-content: space-between; align-items: center;">
            <div style="font-size: 0.875rem; color: var(--text-muted);">
                Showing {{ $balances->count() }} of {{ $balances->count() }} results
            </div>
        </div>
    </div>
@endsection
