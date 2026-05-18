<?php

namespace App\Http\Controllers;

use App\Models\Student;
use App\Models\Program;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class StudentController extends Controller
{
    public function index(Request $request)
    {
        $search = trim($request->query('search', ''));

        $students = Student::query()
            ->with('program')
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
        $programs = Program::orderBy('code')->get();
        return view('students.create', compact('programs'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'student_id' => ['required', 'string', 'max:32', 'unique:students,student_id', 'regex:/^[\d\-]+$/'],
            'full_name' => ['required', 'string', 'max:255', 'regex:/^[a-zA-Z\s\.\,\'\-]+$/'],
            'grade_level' => ['required', 'string', 'max:64'],
            'program_id' => ['required', 'exists:programs,id'],
            'section' => ['required', 'string', 'max:64'],
            'guardian_name' => ['required', 'string', 'max:255', 'regex:/^[a-zA-Z\s\.\,\'\-]+$/'],
            'guardian_contact' => ['required', 'string', 'max:255', 'regex:/^[0-9]+$/'],
        ], [
            'student_id.regex' => 'The student ID must not contain letters.',
            'full_name.regex' => 'The student name must not contain numbers.',
            'guardian_name.regex' => 'The guardian name must not contain numbers.',
            'guardian_contact.regex' => 'The guardian contact must contain numbers only.',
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
        $programs = Program::orderBy('code')->get();
        return view('students.edit', compact('student', 'programs'));
    }

    public function update(Request $request, Student $student)
    {
        $validated = $request->validate([
            'student_id' => ['required', 'string', 'max:32', Rule::unique('students', 'student_id')->ignore($student->id), 'regex:/^[\d\-]+$/'],
            'full_name' => ['required', 'string', 'max:255', 'regex:/^[a-zA-Z\s\.\,\'\-]+$/'],
            'grade_level' => ['required', 'string', 'max:64'],
            'program_id' => ['required', 'exists:programs,id'],
            'section' => ['required', 'string', 'max:64'],
            'guardian_name' => ['required', 'string', 'max:255', 'regex:/^[a-zA-Z\s\.\,\'\-]+$/'],
            'guardian_contact' => ['required', 'string', 'max:255', 'regex:/^[0-9]+$/'],
        ], [
            'student_id.regex' => 'The student ID must not contain letters.',
            'full_name.regex' => 'The student name must not contain numbers.',
            'guardian_name.regex' => 'The guardian name must not contain numbers.',
            'guardian_contact.regex' => 'The guardian contact must contain numbers only.',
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
        $students = Student::with('program')->orderBy('full_name')->get();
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
                    $student->program ? $student->program->code : '—',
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
