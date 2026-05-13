@extends('layouts.app')

@section('title', 'Process Payment — School Fee Collection System')

@section('content')
    <div style="display: flex; justify-content: space-between; align-items: flex-start; gap: 1rem; margin-bottom: 1.5rem;">
        <div>
            <h2 style="margin: 0; font-size: 1.75rem;">Process Payment</h2>
            <p style="margin: 0.35rem 0 0 0; color: #64748b;">Record partial payments, track installments, and print transaction receipts.</p>
        </div>
        <a href="{{ route('payments.index') }}" class="btn btn-outline" style="white-space: nowrap;">View Payment Records</a>
    </div>

    <div class="card" style="padding: 1.75rem;">
        <form method="POST" action="{{ route('payments.store') }}" style="display: grid; gap: 1.25rem;">
            @csrf

            <div style="display: grid; gap: 0.5rem;">
                <label for="student_id" style="font-weight: 700;">Student</label>
                <select id="student_id" name="student_id" style="padding: 0.85rem; border-radius: 0.75rem; border: 1px solid #d1d5db;" required>
                    <option value="">Select a student</option>
                    @foreach($students as $student)
                        <option value="{{ $student->id }}" data-balance="{{ $student->remaining_balance }}" {{ old('student_id') == $student->id ? 'selected' : '' }}>
                            {{ $student->name }} — {{ $student->student_number }}
                        </option>
                    @endforeach
                </select>
                @error('student_id')
                    <span class="text-danger">{{ $message }}</span>
                @enderror
            </div>

            <div style="display: grid; gap: 0.5rem;">
                <label for="fee_type" style="font-weight: 700;">Fee Type</label>
                <select id="fee_type" name="fee_type" style="padding: 0.85rem; border-radius: 0.75rem; border: 1px solid #d1d5db;" required>
                    <option value="">Choose fee type</option>
                    @foreach($feeTypes as $feeType)
                        <option value="{{ $feeType }}" {{ old('fee_type') === $feeType ? 'selected' : '' }}>{{ $feeType }}</option>
                    @endforeach
                </select>
                @error('fee_type')
                    <span class="text-danger">{{ $message }}</span>
                @enderror
            </div>

            <div style="display: grid; gap: 0.5rem;">
                <label for="payment_method" style="font-weight: 700;">Payment Method</label>
                <select id="payment_method" name="payment_method" style="padding: 0.85rem; border-radius: 0.75rem; border: 1px solid #d1d5db;" required>
                    <option value="">Choose payment method</option>
                    @foreach($methods as $method)
                        <option value="{{ $method }}" {{ old('payment_method') === $method ? 'selected' : '' }}>{{ $method }}</option>
                    @endforeach
                </select>
                @error('payment_method')
                    <span class="text-danger">{{ $message }}</span>
                @enderror
            </div>

            <div style="display: grid; gap: 0.5rem;">
                <label for="payment_date" style="font-weight: 700;">Payment Date</label>
                <input id="payment_date" type="date" name="payment_date" value="{{ old('payment_date', now()->toDateString()) }}" style="padding: 0.85rem; border-radius: 0.75rem; border: 1px solid #d1d5db;" required>
                @error('payment_date')
                    <span class="text-danger">{{ $message }}</span>
                @enderror
            </div>

            <div style="display: grid; gap: 0.5rem;">
                <label for="amount" style="font-weight: 700;">Amount Paid</label>
                <input id="amount" type="number" step="0.01" name="amount" value="{{ old('amount') }}" placeholder="Enter payment amount" style="padding: 0.85rem; border-radius: 0.75rem; border: 1px solid #d1d5db;" required>
                @error('amount')
                    <span class="text-danger">{{ $message }}</span>
                @enderror
            </div>

            <div style="background: #f8fafc; border: 1px solid #e2e8f0; border-radius: 1rem; padding: 1rem;">
                <p style="margin: 0 0 0.75rem 0; font-weight: 700;">Remaining Balance</p>
                <div id="remaining-balance-text" style="font-size: 1.25rem; font-weight: 700; color: #0f172a;">Select a student to view remaining balance.</div>
                <div id="balance-after-text" style="margin-top: 0.5rem; color: #475569;">Balance after this payment will appear here.</div>
            </div>

            <button type="submit" class="btn btn-primary" style="padding: 0.95rem 1.5rem;">Record Payment</button>
        </form>
    </div>
@endsection

@push('scripts')
<script>
    const studentBalances = {
        @foreach($students as $student)
            {{ $student->id }}: {{ $student->remaining_balance }},
        @endforeach
    };

    const studentSelect = document.getElementById('student_id');
    const amountInput = document.getElementById('amount');
    const remainingText = document.getElementById('remaining-balance-text');
    const balanceAfterText = document.getElementById('balance-after-text');

    function formatCurrency(value) {
        return new Intl.NumberFormat('en-PH', { style: 'currency', currency: 'PHP' }).format(value);
    }

    function updateBalanceDisplay() {
        const studentId = parseInt(studentSelect.value, 10);
        const amount = parseFloat(amountInput.value) || 0;
        const remaining = studentBalances[studentId] ?? 0;

        if (!studentId) {
            remainingText.textContent = 'Select a student to view remaining balance.';
            balanceAfterText.textContent = 'Balance after this payment will appear here.';
            return;
        }

        remainingText.textContent = formatCurrency(remaining);
        const after = Math.max(remaining - amount, 0);
        balanceAfterText.textContent = 'Remaining balance after payment: ' + formatCurrency(after);
    }

    studentSelect.addEventListener('change', updateBalanceDisplay);
    amountInput.addEventListener('input', updateBalanceDisplay);
    document.addEventListener('DOMContentLoaded', updateBalanceDisplay);
</script>
@endpush
