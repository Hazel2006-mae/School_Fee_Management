<?php

namespace App\Http\Controllers;

use App\Http\Requests\StorePaymentRequest;
use App\Models\Payment;
use App\Models\Student;
use App\Models\FeeStructure;
use Illuminate\Http\Request;

class PaymentController extends Controller
{
    public function index(Request $request)
    {
        $query = Payment::with('student')->orderByDesc('payment_date');

        if ($request->filled('method')) {
            $query->where('payment_method', $request->method);
        }

        if ($request->filled('fee_type')) {
            $query->where('fee_type', $request->fee_type);
        }

        if ($request->filled('student')) {
            $query->whereHas('student', fn ($q) => $q->where('full_name', 'like', '%'.$request->student.'%'));
        }

        $payments = $query->paginate(10)->withQueryString();

        return view('payments.index', [
            'payments' => $payments,
            'methods' => Payment::PAYMENT_METHODS,
            'feeTypes' => FeeStructure::distinct()->pluck('fee_type'),
        ]);
    }

    public function create()
    {
        return view('payments.create', [
            'students' => Student::orderBy('full_name')->get(),
            'methods' => Payment::PAYMENT_METHODS,
            'feeTypes' => FeeStructure::distinct()->pluck('fee_type'),
        ]);
    }

    public function store(StorePaymentRequest $request)
    {
        $student = Student::findOrFail($request->student_id);
        $paid = $student->payments()->sum('amount');
        $remaining = max($student->total_due - $paid, 0);

        if ($request->amount > $remaining) {
            return back()
                ->withInput()
                ->withErrors(['amount' => 'Amount cannot exceed remaining balance (₱'.number_format($remaining, 2).').']);
        }

        $payment = $student->payments()->create([
            'fee_type' => $request->fee_type,
            'payment_method' => $request->payment_method,
            'amount' => $request->amount,
            'payment_date' => $request->payment_date,
            'receipt_number' => Payment::generateReceiptNumber(),
            'balance_after_payment' => max($remaining - $request->amount, 0),
        ]);

        return redirect()->route('payments.show', $payment)
            ->with('success', 'Payment recorded successfully.');
    }

    public function show(Payment $payment)
    {
        $payment->load('student');

        return view('payments.show', [
            'payment' => $payment,
        ]);
    }

    public function export()
    {
        $payments = Payment::with('student')->orderByDesc('payment_date')->get();
        $filename = "payments_" . now()->format('Y-m-d') . ".csv";
        
        $headers = [
            "Content-type" => "text/csv",
            "Content-Disposition" => "attachment; filename=$filename",
            "Pragma" => "no-cache",
            "Cache-Control" => "must-revalidate, post-check=0, pre-check=0",
            "Expires" => "0"
        ];

        $columns = ['Receipt #', 'Date', 'Student ID', 'Student Name', 'Fee Type', 'Method', 'Amount', 'Installment #', 'Balance After'];

        $callback = function() use ($payments, $columns) {
            $file = fopen('php://output', 'w');
            fputcsv($file, $columns);

            foreach ($payments as $payment) {
                fputcsv($file, [
                    $payment->receipt_number,
                    $payment->payment_date->format('Y-m-d'),
                    $payment->student->student_id,
                    $payment->student->full_name,
                    $payment->fee_type,
                    $payment->payment_method,
                    $payment->amount,
                    $payment->installment_number,
                    $payment->balance_after_payment,
                ]);
            }

            fclose($file);
        };

        return response()->stream($callback, 200, $headers);
    }
}
