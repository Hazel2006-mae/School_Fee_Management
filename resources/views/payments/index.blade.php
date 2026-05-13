@extends('layouts.app')

@section('title', 'Payments — School Fee Collection System')

@section('content')
    <div style="display: flex; justify-content: space-between; align-items: flex-start; gap: 1rem; margin-bottom: 1.5rem;">
        <div>
            <h2 style="margin: 0; font-size: 1.75rem;">Payment Records</h2>
            <p style="margin: 0.35rem 0 0 0; color: #64748b;">Review recorded payments, filter by student, fee type, or payment method, and generate receipts.</p>
        </div>
        <div style="display: flex; gap: 0.75rem;">
            <a href="{{ route('payments.export') }}" class="btn btn-outline" style="white-space: nowrap; padding: 0.75rem 1.25rem;">
                <i class="bi bi-file-earmark-arrow-down"></i> Export CSV
            </a>
            <a href="{{ route('payments.create') }}" class="btn btn-primary" style="white-space: nowrap; padding: 0.75rem 1.25rem;">Record New Payment</a>
        </div>
    </div>

    <div class="card" style="padding: 1.5rem; margin-bottom: 1.5rem;">
        <form method="GET" action="{{ route('payments.index') }}" style="display: flex; flex-wrap: wrap; gap: 1rem; align-items: flex-end;">
            <div style="display: grid; gap: 0.5rem; min-width: 240px; flex: 1;">
                <label for="student" style="font-weight: 700;">Student</label>
                <input id="student" name="student" type="text" value="{{ request('student') }}" placeholder="Search by student name" style="padding: 0.85rem; border-radius: 0.75rem; border: 1px solid #d1d5db;">
            </div>

            <div style="display: grid; gap: 0.5rem; min-width: 180px;">
                <label for="fee_type" style="font-weight: 700;">Fee Type</label>
                <select id="fee_type" name="fee_type" style="padding: 0.85rem; border-radius: 0.75rem; border: 1px solid #d1d5db;">
                    <option value="">All fee types</option>
                    @foreach($feeTypes as $feeType)
                        <option value="{{ $feeType }}" {{ request('fee_type') === $feeType ? 'selected' : '' }}>{{ $feeType }}</option>
                    @endforeach
                </select>
            </div>

            <div style="display: grid; gap: 0.5rem; min-width: 180px;">
                <label for="method" style="font-weight: 700;">Payment Method</label>
                <select id="method" name="method" style="padding: 0.85rem; border-radius: 0.75rem; border: 1px solid #d1d5db;">
                    <option value="">All methods</option>
                    @foreach($methods as $method)
                        <option value="{{ $method }}" {{ request('method') === $method ? 'selected' : '' }}>{{ $method }}</option>
                    @endforeach
                </select>
            </div>

            <button type="submit" class="btn btn-outline" style="padding: 0.9rem 1.3rem;">Filter</button>
        </form>
    </div>

    <div class="card" style="padding: 1.5rem; overflow-x: auto;">
        <table style="width: 100%; border-collapse: collapse; min-width: 880px;">
            <thead>
                <tr style="text-align: left; color: #475569; border-bottom: 1px solid #e2e8f0;">
                    <th style="padding: 0.95rem 0;">Receipt</th>
                    <th style="padding: 0.95rem 0;">Student</th>
                    <th style="padding: 0.95rem 0;">Fee Type</th>
                    <th style="padding: 0.95rem 0;">Method</th>
                    <th style="padding: 0.95rem 0;">Date</th>
                    <th style="padding: 0.95rem 0; text-align: right;">Amount</th>
                    <th style="padding: 0.95rem 0; text-align: right;">Balance After</th>
                    <th style="padding: 0.95rem 0; text-align: right;">Installment</th>
                </tr>
            </thead>
            <tbody>
                @forelse($payments as $payment)
                    <tr style="border-bottom: 1px solid #f1f5f9;">
                        <td style="padding: 1rem 0;"><a href="{{ route('payments.show', $payment) }}" style="color: #1d4ed8; text-decoration: none; font-weight: 700;">{{ $payment->receipt_number }}</a></td>
                        <td style="padding: 1rem 0;">
                            <div style="font-weight: 700;">{{ $payment->student->name }}</div>
                            <div style="font-size: 0.85rem; color: #64748b;">{{ $payment->student->student_number }}</div>
                        </td>
                        <td style="padding: 1rem 0;">{{ $payment->fee_type }}</td>
                        <td style="padding: 1rem 0;"><span style="background: #f1f5f9; padding: 0.35rem 0.65rem; border-radius: 999px; font-size: 0.85rem;">{{ $payment->payment_method }}</span></td>
                        <td style="padding: 1rem 0;">{{ $payment->payment_date->format('M d, Y') }}</td>
                        <td style="padding: 1rem 0; text-align: right; font-weight: 700; color: #0f766e;">₱{{ number_format($payment->amount, 2) }}</td>
                        <td style="padding: 1rem 0; text-align: right;">₱{{ number_format($payment->balance_after_payment, 2) }}</td>
                        <td style="padding: 1rem 0; text-align: right; font-weight: 600;">#{{ $payment->installment_number }}</td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="8" style="padding: 1.5rem 0; color: #475569;">No payments found for the current filters.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>

        @if($payments->hasPages())
            <div style="margin-top: 1.25rem; display: flex; justify-content: flex-end;">
                {{ $payments->links() }}
            </div>
        @endif
    </div>
@endsection
