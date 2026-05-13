@extends('layouts.app')

@section('title', 'Daily Collection Report — School Fee Collection System')

@section('content')
    <div style="margin-bottom: 2rem; display: flex; justify-content: space-between; align-items: flex-start;">
        <div>
            <h2 style="margin: 0; font-size: 1.5rem; font-weight: 800; color: var(--primary);">Daily Collection Report</h2>
            <p style="margin: 0.25rem 0 0 0; color: var(--text-muted); font-size: 0.875rem;">View and export payments collected for a specific date.</p>
        </div>
        <a href="{{ route('reports.export.daily', ['date' => $selectedDate]) }}" class="btn btn-outline" style="color: var(--success); border-color: var(--success);">
            <i class="bi bi-filetype-csv"></i> Export CSV
        </a>
    </div>

    {{-- Filter & Summary Card --}}
    <div style="display: grid; grid-template-columns: 1fr 2fr; gap: 1.5rem; margin-bottom: 2rem;">
        
        {{-- Date Filter --}}
        <div class="card" style="padding: 1.5rem;">
            <div style="font-weight: 700; color: var(--primary); margin-bottom: 1rem;">Select Date</div>
            <form method="GET" action="{{ route('reports.daily') }}" style="display: flex; flex-direction: column; gap: 1rem;">
                <div class="form-group" style="margin: 0;">
                    <input type="date" class="form-input" id="date" name="date" value="{{ $selectedDate }}">
                </div>
                <button type="submit" class="btn btn-primary" style="justify-content: center;">
                    Generate Report
                </button>
            </form>
        </div>

        {{-- Daily Summary --}}
        <div class="card" style="padding: 1.5rem; display: flex; align-items: center; justify-content: space-between; background: linear-gradient(135deg, #0f172a, #1e293b); color: white;">
            <div>
                <div style="font-size: 0.875rem; color: #94a3b8; font-weight: 600; text-transform: uppercase; letter-spacing: 0.05em; margin-bottom: 0.5rem;">Total Collection for {{ date('F j, Y', strtotime($selectedDate)) }}</div>
                <div style="font-size: 2.5rem; font-weight: 800; line-height: 1; color: #10b981;">
                    ₱{{ number_format($totalCollection, 2) }}
                </div>
                <div style="margin-top: 0.5rem; font-size: 0.875rem; color: #cbd5e1;">
                    <i class="bi bi-receipt"></i> {{ count($collections) }} Transactions Recorded
                </div>
            </div>
            <div style="width: 48px; height: 48px; background: rgba(16, 185, 129, 0.2); border-radius: 50%; display: flex; align-items: center; justify-content: center;">
                <i class="bi bi-wallet2" style="font-size: 1.5rem; color: #10b981;"></i>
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
                    <div style="display: flex; justify-content: space-between; align-items: center; padding-bottom: 1rem; margin-bottom: 1rem; border-bottom: 1px dashed var(--border);">
                        <div style="font-weight: 600; color: var(--text-main);">{{ $fee['type'] }}</div>
                        <div style="font-weight: 700; color: var(--success);">₱{{ number_format($fee['amount'], 2) }}</div>
                    </div>
                @endforeach
                <div style="display: flex; justify-content: space-between; align-items: center; padding-top: 0.5rem;">
                    <div style="font-weight: 800; color: var(--primary);">TOTAL</div>
                    <div style="font-weight: 800; color: var(--success); font-size: 1.125rem;">₱{{ number_format($totalCollection, 2) }}</div>
                </div>
            </div>
        </div>

        {{-- Transactions Table --}}
        <div class="card">
            <div class="card-header">
                <div class="card-title">Detailed Transactions</div>
            </div>
            <div style="overflow-x: auto;">
                <table class="data-table">
                    <thead>
                        <tr>
                            <th>Receipt No.</th>
                            <th>Student</th>
                            <th>Fee Type</th>
                            <th>Method</th>
                            <th style="text-align: right;">Amount</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($collections as $collection)
                            <tr>
                                <td style="font-family: monospace; font-weight: 600;">{{ $collection['receipt_no'] }}</td>
                                <td>
                                    <div style="font-weight: 600; color: var(--primary);">{{ $collection['student_name'] }}</div>
                                    <div style="font-size: 0.75rem; color: var(--text-muted);">{{ $collection['year_section'] }}</div>
                                </td>
                                <td>{{ $collection['fee_type'] }}</td>
                                <td><span class="badge" style="background: #e2e8f0; color: var(--text-main);">{{ $collection['method'] }}</span></td>
                                <td style="text-align: right; font-weight: 700; color: var(--success);">₱{{ number_format($collection['amount'], 2) }}</td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="5" style="text-align: center; padding: 2rem; color: var(--text-muted);">
                                    No collections recorded for this date.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
@endsection
