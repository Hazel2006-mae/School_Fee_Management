@extends('layouts.app')

@section('title', 'Student Balance Detail — School Fee Collection System')

@section('content')
    <div style="margin-bottom: 2rem; display: flex; justify-content: space-between; align-items: flex-start;">
        <div>
            <div style="display: flex; align-items: center; gap: 1rem; margin-bottom: 0.5rem;">
                <a href="{{ route('balances.index') }}" class="btn btn-outline" style="padding: 0.5rem; height: auto;">
                    <i class="bi bi-arrow-left"></i>
                </a>
                <h2 style="margin: 0; font-size: 1.5rem; font-weight: 800; color: var(--primary);">Student Balance Profile</h2>
            </div>
            <p style="margin: 0; color: var(--text-muted); font-size: 0.875rem; padding-left: 3.5rem;">View detailed fee breakdown and payment history.</p>
        </div>
        <div style="display: flex; gap: 0.75rem;">
            <button class="btn btn-outline">
                <i class="bi bi-printer"></i> Print Statement
            </button>
            <button class="btn btn-primary">
                <i class="bi bi-credit-card"></i> Add Payment
            </button>
        </div>
    </div>

    {{-- Student Info Header --}}
    <div class="card" style="margin-bottom: 2rem; padding: 1.5rem; display: flex; justify-content: space-between; align-items: center; background: linear-gradient(to right, white, #f8fafc);">
        <div style="display: flex; gap: 1.5rem; align-items: center;">
            <div style="width: 64px; height: 64px; border-radius: 50%; background: var(--primary); color: white; display: flex; align-items: center; justify-content: center; font-size: 1.5rem; font-weight: 700;">
                {{ substr($student->name, 0, 1) }}
            </div>
            <div>
                <h3 style="margin: 0 0 0.25rem 0; font-size: 1.25rem; font-weight: 800; color: var(--primary);">{{ $student->name }}</h3>
                <div style="display: flex; gap: 1rem; color: var(--text-muted); font-size: 0.875rem;">
                    <span><i class="bi bi-person-badge"></i> {{ $student->student_number }}</span>
                    <span><i class="bi bi-mortarboard"></i> {{ $student->year_level }}</span>
                    <span><i class="bi bi-bookmark"></i> {{ $student->section }}</span>
                </div>
            </div>
        </div>
        <div style="text-align: right;">
            <div style="font-size: 0.875rem; color: var(--text-muted); margin-bottom: 0.25rem; text-transform: uppercase; letter-spacing: 0.05em; font-weight: 700;">Total Outstanding</div>
            <div style="font-size: 2rem; font-weight: 800; color: {{ $student->remaining_balance > 0 ? 'var(--danger)' : 'var(--success)' }}; line-height: 1;">
                ₱{{ number_format($student->remaining_balance, 2) }}
            </div>
            <div style="margin-top: 0.5rem;">
                @if($student->status === 'Settled')
                    <span class="badge badge-success" style="font-size: 0.875rem; padding: 0.375rem 1rem;">Settled</span>
                @else
                    <span class="badge badge-warning" style="font-size: 0.875rem; padding: 0.375rem 1rem;">Pending</span>
                    <button class="btn btn-outline" style="padding: 0.25rem 0.75rem; font-size: 0.75rem; margin-left: 0.5rem;">
                        <i class="bi bi-check2-circle"></i> Mark Settled
                    </button>
                @endif
            </div>
        </div>
    </div>

    <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 2rem;">
        {{-- Fee Breakdown --}}
        <div class="card">
            <div class="card-header">
                <div class="card-title">Fee Breakdown</div>
            </div>
            <div style="overflow-x: auto;">
                <table class="data-table">
                    <thead>
                        <tr>
                            <th>Fee Type</th>
                            <th style="text-align: right;">Paid Amount</th>
                            <th style="text-align: right;">Share</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($feeBreakdown as $fee)
                            <tr>
                                <td style="font-weight: 600; color: var(--primary);">{{ $fee['fee_type'] }}</td>
                                <td style="text-align: right; color: var(--success);">₱{{ number_format($fee['paid_amount'], 2) }}</td>
                                <td style="text-align: right; font-weight: 700;">{{ $fee['percentage'] }}%</td>
                            </tr>
                        @endforeach
                    </tbody>
                    <tfoot>
                        <tr style="background: #f8fafc;">
                            <td style="font-weight: 800; color: var(--primary);">TOTAL</td>
                            <td style="text-align: right; font-weight: 700; color: var(--success);">₱{{ number_format(collect($feeBreakdown)->sum('paid_amount'), 2) }}</td>
                            <td></td>
                        </tr>
                    </tfoot>
                </table>
            </div>
        </div>

        {{-- Payment History --}}
        <div class="card">
            <div class="card-header">
                <div class="card-title">Payment History</div>
            </div>
            <div style="overflow-x: auto;">
                <table class="data-table">
                    <thead>
                        <tr>
                            <th>Date</th>
                            <th>Receipt No.</th>
                            <th>Applied To</th>
                            <th>Method</th>
                            <th style="text-align: right;">Amount</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($paymentHistory as $payment)
                            <tr>
                                <td style="white-space: nowrap;">{{ date('M d, Y', strtotime($payment['date'])) }}</td>
                                <td style="font-family: monospace; font-weight: 600;">{{ $payment['receipt_no'] }}</td>
                                <td>{{ $payment['fee_type'] }}</td>
                                <td><span class="badge" style="background: #e2e8f0; color: var(--text-main);">{{ $payment['method'] }}</span></td>
                                <td style="text-align: right; font-weight: 700; color: var(--success);">₱{{ number_format($payment['amount'], 2) }}</td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="5" style="text-align: center; padding: 2rem; color: var(--text-muted);">
                                    No payment history found.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
@endsection
