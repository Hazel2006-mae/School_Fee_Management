@extends('layouts.app')

@section('title', 'Monthly Collection Report — School Fee Collection System')

@section('content')
    <div style="margin-bottom: 2rem; display: flex; justify-content: space-between; align-items: flex-start;">
        <div>
            <div style="display: flex; align-items: center; gap: 1rem; margin-bottom: 0.5rem;">
                <a href="{{ route('reports.index') }}" class="btn btn-outline" style="padding: 0.5rem; height: auto;">
                    <i class="bi bi-arrow-left"></i>
                </a>
                <h2 style="margin: 0; font-size: 1.5rem; font-weight: 800; color: var(--primary);">Monthly Collection Report</h2>
            </div>
            <p style="margin: 0; color: var(--text-muted); font-size: 0.875rem; padding-left: 3.5rem;">Analyze revenue and daily trends for the selected month.</p>
        </div>
        <a href="{{ route('reports.export.monthly', ['month' => $selectedMonth]) }}" class="btn btn-outline" style="color: var(--success); border-color: var(--success);">
            <i class="bi bi-filetype-csv"></i> Export CSV
        </a>
    </div>

    {{-- Filter & Summary Card --}}
    <div style="display: grid; grid-template-columns: 1fr 2fr; gap: 1.5rem; margin-bottom: 2rem;">
        
        {{-- Month Filter --}}
        <div class="card" style="padding: 1.5rem;">
            <div style="font-weight: 700; color: var(--primary); margin-bottom: 1rem;">Select Month</div>
            <form method="GET" action="{{ route('reports.monthly') }}" style="display: flex; flex-direction: column; gap: 1rem;">
                <div class="form-group" style="margin: 0;">
                    <input type="month" class="form-input" id="month" name="month" value="{{ $selectedMonth }}">
                </div>
                <button type="submit" class="btn btn-primary" style="justify-content: center;">
                    Generate Report
                </button>
            </form>
        </div>

        {{-- Monthly Summary --}}
        <div class="card" style="padding: 1.5rem; display: flex; align-items: center; justify-content: space-between; background: linear-gradient(135deg, #7f1d1d, #991b1b); color: white;">
            <div>
                <div style="font-size: 0.875rem; color: #fca5a5; font-weight: 600; text-transform: uppercase; letter-spacing: 0.05em; margin-bottom: 0.5rem;">Total Collection for {{ date('F Y', strtotime($selectedMonth . '-01')) }}</div>
                <div style="font-size: 2.5rem; font-weight: 800; line-height: 1; color: white;">
                    ₱{{ number_format($totalCollection, 2) }}
                </div>
                <div style="margin-top: 0.5rem; font-size: 0.875rem; color: #fecaca;">
                    <i class="bi bi-receipt"></i> {{ $totalTransactions }} Total Transactions
                </div>
            </div>
            <div style="width: 48px; height: 48px; background: rgba(255, 255, 255, 0.2); border-radius: 50%; display: flex; align-items: center; justify-content: center;">
                <i class="bi bi-calendar-month" style="font-size: 1.5rem; color: white;"></i>
            </div>
        </div>
    </div>

    <div style="display: grid; grid-template-columns: 1fr 2fr; gap: 1.5rem;">
        
        {{-- Revenue Breakdown --}}
        <div class="card">
            <div class="card-header">
                <div class="card-title">Revenue by Fee Type</div>
            </div>
            <div style="padding: 1.5rem;">
                @foreach($feeBreakdown as $fee)
                    <div style="margin-bottom: 1.5rem;">
                        <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 0.5rem;">
                            <div style="font-weight: 600; color: var(--text-main);">{{ $fee['type'] }}</div>
                            <div style="font-weight: 700; color: var(--primary);">₱{{ number_format($fee['amount'], 2) }}</div>
                        </div>
                        <div style="width: 100%; background: #e2e8f0; border-radius: 999px; height: 8px; overflow: hidden;">
                            <div style="background: var(--danger); height: 100%; width: {{ $fee['percentage'] }}%;"></div>
                        </div>
                        <div style="font-size: 0.75rem; color: var(--text-muted); text-align: right; margin-top: 0.25rem;">{{ $fee['percentage'] }}% of total</div>
                    </div>
                @endforeach
            </div>
        </div>

        {{-- Daily Breakdown Table --}}
        <div class="card">
            <div class="card-header">
                <div class="card-title">Daily Collection Breakdown</div>
            </div>
            <div style="overflow-x: auto;">
                <table class="data-table">
                    <thead>
                        <tr>
                            <th>Date</th>
                            <th style="text-align: center;">Transactions</th>
                            <th style="text-align: right;">Total Amount</th>
                            <th style="text-align: right;">Action</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($dailyCollections as $day)
                            <tr>
                                <td style="font-weight: 600; color: var(--primary);">{{ date('M d, Y', strtotime($day['date'])) }}</td>
                                <td style="text-align: center;">
                                    <span class="badge" style="background: #e2e8f0; color: var(--text-main);">{{ $day['transactions'] }}</span>
                                </td>
                                <td style="text-align: right; font-weight: 700; color: var(--success);">₱{{ number_format($day['amount'], 2) }}</td>
                                <td style="text-align: right;">
                                    <a href="{{ route('reports.daily') }}?date={{ $day['date'] }}" class="btn btn-outline" style="padding: 0.25rem 0.75rem; font-size: 0.75rem;">
                                        View Details
                                    </a>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="4" style="text-align: center; padding: 2rem; color: var(--text-muted);">
                                    No collections recorded for this month.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                    <tfoot>
                        <tr style="background: #f8fafc;">
                            <td style="font-weight: 800; color: var(--primary);">MONTHLY TOTAL</td>
                            <td style="text-align: center; font-weight: 700;">{{ $totalTransactions }}</td>
                            <td style="text-align: right; font-weight: 800; color: var(--danger);">₱{{ number_format($totalCollection, 2) }}</td>
                            <td></td>
                        </tr>
                    </tfoot>
                </table>
            </div>
        </div>
    </div>
@endsection
