<?php

namespace App\Http\Controllers;

use App\Models\FeeStructure;
use App\Models\Program;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class FeeStructureController extends Controller
{
    public function index(Request $request)
    {
        $query = FeeStructure::query()->with('program');

        if ($request->filled('grade_level')) {
            $query->where('grade_level', $request->grade_level);
        }

        if ($request->filled('academic_year')) {
            $query->where('academic_year', $request->academic_year);
        }

        if ($request->filled('semester')) {
            $query->where('semester', $request->semester);
        }

        $feeStructures = $query->orderBy('fee_type')->paginate(10);

        $filters = $request->only(['grade_level', 'academic_year', 'semester']);

        return view('fees.index', compact('feeStructures', 'filters'));
    }

    public function create()
    {
        $programs = Program::orderBy('code')->get();
        return view('fees.create', compact('programs'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'fee_type' => ['required', 'string', 'max:255'],
            'amount' => ['required', 'numeric', 'min:0'],
            'grade_level' => ['required', 'string', 'max:64'],
            'program_id' => ['nullable', 'exists:programs,id'],
            'academic_year' => ['required', 'string', 'max:64'],
            'semester' => ['required', 'string', 'max:64'],
            'category' => ['required', Rule::in(['optional', 'mandatory'])],
        ]);

        FeeStructure::create($validated);

        return redirect()->route('fees.index')
            ->with('success', 'Fee structure created successfully.');
    }

    public function show(FeeStructure $fee)
    {
        return view('fees.show', compact('fee'));
    }

    public function edit(FeeStructure $fee)
    {
        $programs = Program::orderBy('code')->get();
        return view('fees.edit', compact('fee', 'programs'));
    }

    public function update(Request $request, FeeStructure $fee)
    {
        $validated = $request->validate([
            'fee_type' => ['required', 'string', 'max:255'],
            'amount' => ['required', 'numeric', 'min:0'],
            'grade_level' => ['required', 'string', 'max:64'],
            'program_id' => ['nullable', 'exists:programs,id'],
            'academic_year' => ['required', 'string', 'max:64'],
            'semester' => ['required', 'string', 'max:64'],
            'category' => ['required', Rule::in(['optional', 'mandatory'])],
        ]);

        $fee->update($validated);

        return redirect()->route('fees.index')
            ->with('success', 'Fee structure updated successfully.');
    }

    public function destroy(FeeStructure $fee)
    {
        $fee->delete();

        return redirect()->route('fees.index')
            ->with('success', 'Fee structure removed successfully.');
    }
}