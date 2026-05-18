<?php

namespace App\Http\Controllers;

use App\Models\Payment;
use App\Models\Student;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class ReportController extends Controller
{
    public function index()
    {
        $totalPayments = Payment::count();
        $totalRevenue = Payment::sum('amount');
        $distinctDays = Payment::selectRaw('DATE(payment_date) as date')->distinct()->count();

        return view('reports.index', [
            'totalPayments' => $totalPayments,
            'totalRevenue' => $totalRevenue,
            'distinctDays' => $distinctDays,
        ]);
    }

    public function daily(Request $request)
    {
        $selectedDate = $request->query('date', now()->toDateString());

        $collections = Payment::with('student')
            ->whereDate('payment_date', $selectedDate)
            ->orderByDesc('payment_date')
            ->get();

        $feeBreakdown = $collections->groupBy('fee_type')->map(function ($group, $feeType) {
            return [
                'type' => $feeType,
                'amount' => $group->sum('amount'),
            ];
        })->values();

        return view('reports.daily', [
            'selectedDate' => $selectedDate,
            'collections' => $collections->map(function ($payment) {
                return [
                    'receipt_no' => $payment->receipt_number,
                    'student_name' => $payment->student->name,
                    'year_section' => trim($payment->student->year_level . ' - ' . $payment->student->section),
                    'fee_type' => $payment->fee_type,
                    'method' => $payment->payment_method,
                    'amount' => $payment->amount,
                ];
            }),
            'feeBreakdown' => $feeBreakdown,
            'totalCollection' => $collections->sum('amount'),
        ]);
    }

    public function monthly(Request $request)
    {
        $selectedMonth = $request->query('month', now()->format('Y-m'));
        [$year, $month] = explode('-', $selectedMonth);

        $payments = Payment::with('student')
            ->whereYear('payment_date', $year)
            ->whereMonth('payment_date', $month)
            ->get();

        $dailyCollections = $payments->groupBy(fn ($payment) => $payment->payment_date->toDateString())
            ->map(function ($group, $date) {
                return [
                    'date' => $date,
                    'transactions' => $group->count(),
                    'amount' => $group->sum('amount'),
                ];
            })
            ->sortBy('date')
            ->values();

        $feeBreakdown = $payments->groupBy('fee_type')->map(function ($group, $feeType) use ($payments) {
            return [
                'type' => $feeType,
                'amount' => $group->sum('amount'),
                'percentage' => $payments->sum('amount') > 0
                    ? round($group->sum('amount') / $payments->sum('amount') * 100)
                    : 0,
            ];
        })->values();

        return view('reports.monthly', [
            'selectedMonth' => $selectedMonth,
            'dailyCollections' => $dailyCollections,
            'feeBreakdown' => $feeBreakdown,
            'totalCollection' => $payments->sum('amount'),
            'totalTransactions' => $payments->count(),
        ]);
    }

    public function semester(Request $request)
    {
        $sectionSummary = Student::with('payments')
            ->get()
            ->groupBy(fn (Student $student) => trim($student->year_level . ' - ' . $student->section))
            ->map(function ($group, $section) {
                $enrolled = $group->count();
                $fullyPaid = $group->filter(fn (Student $student) => $student->remaining_balance <= 0)->count();
                $withBalance = $group->filter(fn (Student $student) => $student->remaining_balance > 0)->count();

                return [
                    'section' => $section,
                    'enrolled' => $enrolled,
                    'fully_paid' => $fullyPaid,
                    'with_balance' => $withBalance,
                ];
            })
            ->values();

        $feeBreakdown = Payment::select('fee_type', DB::raw('SUM(amount) as amount'))
            ->groupBy('fee_type')
            ->get()
            ->map(function ($payment) {
                return [
                    'type' => $payment->fee_type,
                    'amount' => $payment->amount,
                    'percentage' => 0,
                ];
            });

        $totalRevenue = $feeBreakdown->sum('amount');
        $feeBreakdown = $feeBreakdown->map(function ($item) use ($totalRevenue) {
            $item['percentage'] = $totalRevenue > 0
                ? round($item['amount'] / $totalRevenue * 100)
                : 0;
            return $item;
        });

        return view('reports.semester', [
            'sectionSummary' => $sectionSummary,
            'feeBreakdown' => $feeBreakdown,
            'totalRevenue' => $totalRevenue,
            'totalEnrolled' => $sectionSummary->sum('enrolled'),
            'totalFullyPaid' => $sectionSummary->sum('fully_paid'),
            'totalWithBalance' => $sectionSummary->sum('with_balance'),
        ]);
    }

    public function consolidated()
    {
        $students = Student::with(['payments' => function ($query) {
            $query->orderByDesc('payment_date');
        }])->get();

        $data = $students->map(function (Student $student) {
            $lastPayment = $student->payments->first();
            
            return [
                'id' => $student->student_id,
                'name' => $student->full_name,
                'year_level' => $student->grade_level,
                'section' => $student->section,
                'total_assessment' => $student->total_due,
                'total_paid' => $student->amount_paid,
                'balance' => $student->remaining_balance,
                'last_payment_date' => $lastPayment ? $lastPayment->payment_date->format('M d, Y') : 'N/A',
                'status' => $student->status,
            ];
        });

        $perPage = 10;
        $page = \Illuminate\Pagination\Paginator::resolveCurrentPage('page') ?: 1;
        $pagedData = $data->slice(($page - 1) * $perPage, $perPage)->values();
        $paginatedData = new \Illuminate\Pagination\LengthAwarePaginator(
            $pagedData, 
            $data->count(), 
            $perPage, 
            $page, 
            ['path' => \Illuminate\Pagination\Paginator::resolveCurrentPath(), 'query' => request()->query()]
        );

        return view('reports.consolidated', [
            'students' => $paginatedData,
            'totalStudents' => $students->count(),
            'totalAssessment' => $students->sum('total_due'),
            'totalCollected' => $students->sum(fn($s) => $s->amount_paid),
            'totalBalance' => $students->sum(fn($s) => $s->remaining_balance),
        ]);
    }

    public function exportDaily(Request $request)
    {
        $date = $request->query('date', now()->toDateString());
        $payments = Payment::with('student')->whereDate('payment_date', $date)->get();
        $filename = "daily_report_$date.csv";

        $headers = ["Content-type" => "text/csv", "Content-Disposition" => "attachment; filename=$filename"];
        $columns = ['Receipt #', 'Student ID', 'Name', 'Year & Section', 'Fee Type', 'Method', 'Amount'];

        $callback = function() use ($payments, $columns) {
            $file = fopen('php://output', 'w');
            fputcsv($file, $columns);
            foreach ($payments as $p) {
                fputcsv($file, [$p->receipt_number, $p->student->student_id, $p->student->full_name, "$p->student->grade_level - $p->student->section", $p->fee_type, $p->payment_method, $p->amount]);
            }
            fclose($file);
        };
        return response()->stream($callback, 200, $headers);
    }

    public function exportMonthly(Request $request)
    {
        $selectedMonth = $request->query('month', now()->format('Y-m'));
        [$year, $month] = explode('-', $selectedMonth);
        $payments = Payment::whereYear('payment_date', $year)->whereMonth('payment_date', $month)->get();
        
        $daily = $payments->groupBy(fn ($p) => $p->payment_date->toDateString())->map(fn($g, $d) => ['date' => $d, 'count' => $g->count(), 'total' => $g->sum('amount')])->sortBy('date');
        $filename = "monthly_report_$selectedMonth.csv";

        $headers = ["Content-type" => "text/csv", "Content-Disposition" => "attachment; filename=$filename"];
        $columns = ['Date', 'Transactions', 'Total Amount'];

        $callback = function() use ($daily, $columns) {
            $file = fopen('php://output', 'w');
            fputcsv($file, $columns);
            foreach ($daily as $d) { fputcsv($file, [$d['date'], $d['count'], $d['total']]); }
            fclose($file);
        };
        return response()->stream($callback, 200, $headers);
    }

    public function exportSemester()
    {
        $summary = Student::all()->groupBy(fn($s) => "$s->grade_level - $s->section")->map(fn($g, $sec) => [
            'section' => $sec,
            'enrolled' => $g->count(),
            'fully_paid' => $g->filter(fn($s) => $s->remaining_balance <= 0)->count(),
            'with_balance' => $g->filter(fn($s) => $s->remaining_balance > 0)->count(),
        ])->values();

        $filename = "semester_summary_" . now()->format('Y-m-d') . ".csv";
        $headers = ["Content-type" => "text/csv", "Content-Disposition" => "attachment; filename=$filename"];
        $columns = ['Section', 'Total Enrolled', 'Fully Paid', 'With Balance'];

        $callback = function() use ($summary, $columns) {
            $file = fopen('php://output', 'w');
            fputcsv($file, $columns);
            foreach ($summary as $s) { fputcsv($file, [$s['section'], $s['enrolled'], $s['fully_paid'], $s['with_balance']]); }
            fclose($file);
        };
        return response()->stream($callback, 200, $headers);
    }

    public function exportConsolidated()
    {
        $students = Student::orderBy('full_name')->get();
        $filename = "consolidated_ledger_" . now()->format('Y-m-d') . ".csv";
        $headers = ["Content-type" => "text/csv", "Content-Disposition" => "attachment; filename=$filename"];
        $columns = ['Student ID', 'Name', 'Year', 'Section', 'Total Assessment', 'Amount Paid', 'Remaining Balance', 'Status'];

        $callback = function() use ($students, $columns) {
            $file = fopen('php://output', 'w');
            fputcsv($file, $columns);
            foreach ($students as $s) {
                fputcsv($file, [$s->student_id, $s->full_name, $s->grade_level, $s->section, $s->total_due, $s->amount_paid, $s->remaining_balance, $s->status]);
            }
            fclose($file);
        };
        return response()->stream($callback, 200, $headers);
    }
}
