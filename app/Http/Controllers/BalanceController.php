<?php

namespace App\Http\Controllers;

use App\Models\Student;
use Illuminate\Http\Request;

class BalanceController extends Controller
{
    public function index(Request $request)
    {
        $students = Student::with('payments')->get();

        $balances = $students->map(function (Student $student) {
            $feeTypes = $student->payments->pluck('fee_type')->unique();

            return [
                'id' => $student->id,
                'name' => $student->full_name,
                'fee_type' => $feeTypes->count() === 0 ? 'No Payments' : ($feeTypes->count() === 1 ? $feeTypes->first() : 'Mixed Fees'),
                'total_fee' => $student->total_due,
                'amount_paid' => $student->amount_paid,
                'balance' => $student->remaining_balance,
                'status' => $student->status,
                'year_level' => $student->year_level,
                'section' => $student->section,
            ];
        });

        if ($request->filled('search')) {
            $search = strtolower($request->input('search'));
            $balances = $balances->filter(fn ($item) => stripos($item['name'], $search) !== false);
        }

        if ($request->filled('year_level')) {
            $balances = $balances->filter(fn ($item) => $item['year_level'] === $request->input('year_level'));
        }

        if ($request->filled('section')) {
            $section = strtolower($request->input('section'));
            $balances = $balances->filter(fn ($item) => stripos($item['section'], $section) !== false);
        }

        if ($request->filled('status')) {
            $balances = $balances->filter(fn ($item) => $item['status'] === $request->input('status'));
        }

        $balances = $balances->values();

        $perPage = 10;
        $page = \Illuminate\Pagination\Paginator::resolveCurrentPage('page') ?: 1;
        $pagedBalances = $balances->slice(($page - 1) * $perPage, $perPage)->values();
        $paginatedBalances = new \Illuminate\Pagination\LengthAwarePaginator(
            $pagedBalances, 
            $balances->count(), 
            $perPage, 
            $page, 
            ['path' => \Illuminate\Pagination\Paginator::resolveCurrentPath(), 'query' => $request->query()]
        );

        $highBalanceAlerts = $balances
            ->filter(fn ($item) => $item['balance'] > 10000)
            ->take(10)
            ->map(fn ($item) => [
                'name' => $item['name'],
                'balance' => $item['balance'],
                'year_level' => $item['year_level'],
                'section' => $item['section'],
            ])
            ->all();

        return view('balances.index', [
            'balances' => $paginatedBalances,
            'highBalanceAlerts' => $highBalanceAlerts,
        ]);
    }

    public function show(Student $student)
    {
        $payments = $student->payments()->orderByDesc('payment_date')->get();

        $totalPaid = $payments->sum('amount');

        $feeBreakdown = $payments->groupBy('fee_type')->map(function ($group, $feeType) use ($totalPaid) {
            $paid = $group->sum('amount');

            return [
                'fee_type' => $feeType,
                'paid_amount' => $paid,
                'percentage' => $totalPaid > 0 ? round($paid / $totalPaid * 100) : 0,
            ];
        })->values();

        $paymentHistory = $payments->map(function ($payment) {
            return [
                'date' => $payment->payment_date->toDateString(),
                'receipt_no' => $payment->receipt_number,
                'fee_type' => $payment->fee_type,
                'amount' => $payment->amount,
                'method' => $payment->payment_method,
            ];
        });

        return view('balances.show', [
            'student' => $student,
            'feeBreakdown' => $feeBreakdown,
            'paymentHistory' => $paymentHistory,
        ]);
    }

    public function export()
    {
        $students = Student::orderBy('full_name')->get();
        $filename = "delinquency_report_" . now()->format('Y-m-d') . ".csv";
        
        $headers = [
            "Content-type" => "text/csv",
            "Content-Disposition" => "attachment; filename=$filename",
            "Pragma" => "no-cache",
            "Cache-Control" => "must-revalidate, post-check=0, pre-check=0",
            "Expires" => "0"
        ];

        $columns = ['Student ID', 'Full Name', 'Grade Level', 'Section', 'Total Due', 'Amount Paid', 'Balance', 'Status'];

        $callback = function() use ($students, $columns) {
            $file = fopen('php://output', 'w');
            fputcsv($file, $columns);

            foreach ($students as $student) {
                fputcsv($file, [
                    $student->student_id,
                    $student->full_name,
                    $student->grade_level,
                    $student->section,
                    $student->total_due,
                    $student->amount_paid,
                    $student->remaining_balance,
                    $student->status,
                ]);
            }

            fclose($file);
        };

        return response()->stream($callback, 200, $headers);
    }
}
