<?php

namespace App\Http\Controllers;

use App\Models\Program;
use Illuminate\Http\Request;

class ProgramController extends Controller
{
    public function store(Request $request)
    {
        $validated = $request->validate([
            'code' => ['required', 'string', 'max:64', 'unique:programs,code', 'regex:/^[a-zA-Z0-9\s\-]+$/'],
            'name' => ['required', 'string', 'max:255'],
        ], [
            'code.required' => 'Please enter a program code.',
            'code.unique' => 'This program code is already registered.',
            'code.regex' => 'The program code must contain letters, numbers, spaces, or dashes only.',
            'name.required' => 'Please enter a program name.',
        ]);

        Program::create($validated);

        return redirect()->route('students.index')
            ->with('success', 'Program created successfully.');
    }
}
