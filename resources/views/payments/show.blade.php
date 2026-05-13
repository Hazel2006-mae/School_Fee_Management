@extends('layouts.app')

@section('title', 'Payment Receipt — School Fee Collection System')

@section('content')
    <style>
        @media print {
            /* Hide everything except the receipt card */
            body * {
                visibility: hidden;
            }
            .printable-receipt, .printable-receipt * {
                visibility: visible;
            }
            .printable-receipt {
                position: absolute;
                left: 0;
                top: 0;
                width: 100%;
                margin: 0 !important;
                padding: 0 !important;
                box-shadow: none !important;
                border: 1px solid #eee !important;
            }
            /* Hide UI buttons */
            .no-print {
                display: none !important;
            }
            .print-only {
                display: flex !important;
            }
            .card {
                border-radius: 0 !important;
            }
        }
    </style>

    <div class="no-print" style="display: flex; justify-content: space-between; align-items: flex-start; gap: 1rem; margin-bottom: 1.5rem;">
        <div>
            <h2 style="margin: 0; font-size: 1.75rem;">Payment Receipt</h2>
            <p style="margin: 0.35rem 0 0 0; color: #64748b;">Printable receipt for the recorded transaction with remaining balance details.</p>
        </div>
        <div style="display: flex; gap: 0.75rem; flex-wrap: wrap;">
            <a href="{{ route('payments.index') }}" class="btn btn-outline">Back to Payments</a>
            <button type="button" class="btn btn-primary" onclick="window.print();">Print Receipt</button>
        </div>
    </div>

    <div class="card printable-receipt" style="padding: 1.75rem;">
        {{-- Print-only header --}}
        <div class="print-only" style="display: none; text-align: center; margin-bottom: 2rem; border-bottom: 2px solid var(--primary); padding-bottom: 1rem;">
            <h1 style="margin: 0; font-size: 1.5rem; color: var(--primary);">UNIVERSITY OF SAN JOSE-RECOLETOS</h1>
            <p style="margin: 0.25rem 0; font-size: 0.875rem;">Salinas Drive, Lahug, Cebu City, 6000 Philippines</p>
            <p style="margin: 0; font-weight: 700; text-transform: uppercase; letter-spacing: 0.1em;">Official Payment Receipt</p>
        </div>

        <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 1.5rem; flex-wrap: wrap; gap: 1rem;">
            <div>
                <div style="font-size: 0.875rem; color: #94a3b8;">Official Receipt</div>
                <div style="font-size: 1.2rem; font-weight: 700;">{{ $payment->receipt_number }}</div>
            </div>
            <div style="text-align: right;">
                <div style="font-size: 0.875rem; color: #94a3b8;">Date</div>
                <div style="font-size: 1.1rem; font-weight: 700;">{{ $payment->payment_date->format('M d, Y') }}</div>
            </div>
        </div>

        <div style="display: grid; grid-template-columns: repeat(2, minmax(200px, 1fr)); gap: 1.25rem; margin-bottom: 1.75rem;">
            <div style="background: #f8fafc; padding: 1rem; border-radius: 1rem;">
                <div style="font-size: 0.75rem; color: #64748b; text-transform: uppercase; letter-spacing: 0.08em; margin-bottom: 0.75rem;">Student</div>
                <div style="font-weight: 700; font-size: 1rem;">{{ $payment->student->full_name }}</div>
                <div style="color: #475569;">{{ $payment->student->student_id }}</div>
                <div style="color: #64748b; margin-top: 0.5rem;">{{ $payment->student->grade_level }} · {{ $payment->student->section }}</div>
            </div>
            <div style="background: #f8fafc; padding: 1rem; border-radius: 1rem;">
                <div style="font-size: 0.75rem; color: #64748b; text-transform: uppercase; letter-spacing: 0.08em; margin-bottom: 0.75rem;">Transaction Details</div>
                <div style="display: grid; gap: 0.55rem;">
                    <div><strong>Fee Type:</strong> {{ $payment->fee_type }}</div>
                    <div><strong>Payment Method:</strong> {{ $payment->payment_method }}</div>
                    <div><strong>Installment:</strong> #{{ $payment->installment_number }}</div>
                    <div><strong>Remaining Balance:</strong> ₱{{ number_format($payment->balance_after_payment, 2) }}</div>
                </div>
            </div>
        </div>

        <div style="background: #eef2ff; padding: 1.5rem; border-radius: 1rem; display: flex; justify-content: space-between; align-items: center; flex-wrap: wrap; gap: 1rem;">
            <div>
                <div style="font-size: 0.75rem; color: #64748b; text-transform: uppercase; letter-spacing: 0.08em; margin-bottom: 0.5rem;">Amount Paid</div>
                <div style="font-size: 2rem; font-weight: 800; color: #1d4ed8;">₱{{ number_format($payment->amount, 2) }}</div>
            </div>
            <div style="text-align: right;">
                <div style="font-size: 0.75rem; color: #64748b;">Balance After Payment</div>
                <div style="font-size: 1.25rem; font-weight: 700;">₱{{ number_format($payment->balance_after_payment, 2) }}</div>
            </div>
        </div>

        <div style="margin-top: 1.75rem; color: #475569; font-size: 0.95rem; line-height: 1.6;">
            This receipt confirms that the student has made a payment against their assigned fee. Partial payments and installment tracking are recorded in the centralized ledger.
        </div>

        {{-- Print-only footer for signatures --}}
        <div class="print-only" style="display: none; margin-top: 4rem; justify-content: space-between; gap: 4rem;">
            <div style="text-align: center; flex: 1;">
                <div style="border-bottom: 1px solid #000; padding-bottom: 0.5rem; font-weight: 700;">{{ Auth::user()->name }}</div>
                <div style="font-size: 0.75rem; margin-top: 0.5rem; text-transform: uppercase;">Authorized Cashier</div>
            </div>
            <div style="text-align: center; flex: 1;">
                <div style="border-bottom: 1px solid #000; padding-bottom: 0.5rem; min-height: 1.5rem;"></div>
                <div style="font-size: 0.75rem; margin-top: 0.5rem; text-transform: uppercase;">Student / Payer Signature</div>
            </div>
        </div>
    </div>
@endsection
