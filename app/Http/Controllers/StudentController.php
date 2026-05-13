<?php

namespace App\Http\Controllers;

use App\Models\Student;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class StudentController extends Controller
{
    public function index(Request $request)
    {
        $search = trim($request->query('search', ''));

        $students = Student::query()
            ->when($search, function ($query, $search) {
                $query->where('full_name', 'LIKE', "%{$search}%")
                    ->orWhere('student_id', 'LIKE', "%{$search}%")
                    ->orWhere('grade_level', 'LIKE', "%{$search}%");
            })
            ->orderBy('full_name')
            ->paginate(10);

        return view('students.index', compact('students', 'search'));
    }

    public function create()
    {
        return view('students.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'student_id' => ['required', 'string', 'max:32', 'unique:students,student_id'],
            'full_name' => ['required', 'string', 'max:255'],
            'grade_level' => ['required', 'string', 'max:64'],
            'program' => ['required', 'string', 'max:64'],
            'section' => ['required', 'string', 'max:64'],
            'guardian_name' => ['required', 'string', 'max:255'],
            'guardian_contact' => ['required', 'string', 'max:255'],
        ]);

        $student = Student::create($validated);
        $student->calculateTotalDue();

        return redirect()->route('students.index')
            ->with('success', 'Student account created and fees assessed successfully.');
    }

    public function show(Student $student)
    {
        return view('students.show', compact('student'));
    }

    public function edit(Student $student)
    {
        return view('students.edit', compact('student'));
    }

    public function update(Request $request, Student $student)
    {
        $validated = $request->validate([
            'student_id' => ['required', 'string', 'max:32', Rule::unique('students', 'student_id')->ignore($student->id)],
            'full_name' => ['required', 'string', 'max:255'],
            'grade_level' => ['required', 'string', 'max:64'],
            'program' => ['required', 'string', 'max:64'],
            'section' => ['required', 'string', 'max:64'],
            'guardian_name' => ['required', 'string', 'max:255'],
            'guardian_contact' => ['required', 'string', 'max:255'],
        ]);

        $student->update($validated);
        $student->calculateTotalDue();

        return redirect()->route('students.index')
            ->with('success', 'Student account updated and fees recalculated successfully.');
    }

    public function destroy(Student $student)
    {
        $student->delete();

        return redirect()->route('students.index')
            ->with('success', 'Student account removed successfully.');
    }

    public function export()
    {
        $students = Student::orderBy('full_name')->get();
        $filename = "students_" . now()->format('Y-m-d') . ".csv";
        
        $headers = [
            "Content-type" => "text/csv",
            "Content-Disposition" => "attachment; filename=$filename",
            "Pragma" => "no-cache",
            "Cache-Control" => "must-revalidate, post-check=0, pre-check=0",
            "Expires" => "0"
        ];

        $columns = ['Student ID', 'Full Name', 'Grade Level', 'Program', 'Section', 'Guardian Name', 'Contact', 'Total Assessment', 'Amount Paid', 'Remaining Balance'];

        $callback = function() use ($students, $columns) {
            $file = fopen('php://output', 'w');
            fputcsv($file, $columns);

            foreach ($students as $student) {
                fputcsv($file, [
                    $student->student_id,
                    $student->full_name,
                    $student->grade_level,
                    $student->program,
                    $student->section,
                    $student->guardian_name,
                    $student->guardian_contact,
                    $student->total_due,
                    $student->amount_paid,
                    $student->remaining_balance,
                ]);
            }

            fclose($file);
        };

        return response()->stream($callback, 200, $headers);
    }
}
