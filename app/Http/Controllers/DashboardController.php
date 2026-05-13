<?php

namespace App\Http\Controllers;

use App\Models\Payment;
use App\Models\Student;
use Illuminate\Http\Request;

class DashboardController extends Controller
{
    public function index(Request $request)
    {
        $totalStudents = Student::count();
        $totalCollected = Payment::sum('amount');
        $students = Student::with('payments')->get();

        $outstandingBalances = $students->sum(fn (Student $student) => $student->remaining_balance);
        $delinquentAccounts = $students->filter(fn (Student $student) => $student->remaining_balance > 0)->count();

        $recentTransactions = Payment::with('student')
            ->orderByDesc('payment_date')
            ->orderByDesc('id')
            ->limit(5)
            ->get();

        $highBalanceAlerts = $students
            ->filter(fn (Student $student) => $student->remaining_balance > 50000)
            ->map(fn (Student $student) => [
                'name' => $student->full_name,
                'balance' => $student->remaining_balance,
                'year_level' => $student->year_level,
                'section' => $student->section,
            ])
            ->values();

        return view('dashboard', [
            'totalStudents' => $totalStudents,
            'totalCollected' => $totalCollected,
            'outstandingBalances' => $outstandingBalances,
            'delinquentAccounts' => $delinquentAccounts,
            'recentTransactions' => $recentTransactions,
            'highBalanceAlerts' => $highBalanceAlerts,
        ]);
    }
}
