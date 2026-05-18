@extends('layouts.app')

@section('title', 'Student Profile — School Fee Collection System')

@section('content')
<div class="space-y-6">
    <div class="flex flex-col gap-4 md:flex-row md:items-center md:justify-between">
        <div>
            <p class="text-sm uppercase tracking-[0.2em] text-sky-500 font-semibold">Student Management</p>
            <h1 class="mt-2 text-3xl font-bold text-slate-900">Student Profile</h1>
            <p class="mt-2 max-w-2xl text-sm text-slate-600">Review student account details and navigate to linked fee assessment records.</p>
        </div>
        <div class="flex flex-wrap items-center gap-3">
            @if(Auth::user()->role === 'admin')
                <a href="{{ route('students.edit', $student) }}" class="inline-flex items-center justify-center rounded-2xl bg-sky-700 px-5 py-3 text-sm font-semibold text-white hover:bg-sky-800">Edit Student</a>
            @endif
            <a href="{{ route('balances.show', $student) }}" class="inline-flex items-center justify-center rounded-2xl border border-slate-300 bg-white px-5 py-3 text-sm font-semibold text-slate-900 hover:bg-slate-50">View Fee Assessments</a>
        </div>
    </div>

    <div class="grid gap-6 xl:grid-cols-[1.3fr_0.9fr]">
        <section class="rounded-3xl border border-slate-200 bg-white p-6 shadow-sm">
            <h2 class="text-xl font-semibold text-slate-900">Student information</h2>
            <div class="mt-6 grid gap-5 sm:grid-cols-2">
                <div class="rounded-3xl bg-slate-50 p-5">
                    <p class="text-xs uppercase tracking-[0.2em] text-slate-500">Student ID</p>
                    <p class="mt-3 text-lg font-semibold text-slate-900">{{ $student->student_id }}</p>
                </div>
                <div class="rounded-3xl bg-slate-50 p-5">
                    <p class="text-xs uppercase tracking-[0.2em] text-slate-500">Full Name</p>
                    <p class="mt-3 text-lg font-semibold text-slate-900">{{ $student->full_name }}</p>
                </div>
                <div class="rounded-3xl bg-slate-50 p-5">
                    <p class="text-xs uppercase tracking-[0.2em] text-slate-500">Grade Level</p>
                    <p class="mt-3 text-lg font-semibold text-slate-900">{{ $student->grade_level }}</p>
                </div>
                <div class="rounded-3xl bg-slate-50 p-5">
                    <p class="text-xs uppercase tracking-[0.2em] text-slate-500">Program</p>
                    <p class="mt-3 text-lg font-semibold text-slate-900">{{ $student->program ? $student->program->code : '—' }}</p>
                </div>
                <div class="rounded-3xl bg-slate-50 p-5">
                    <p class="text-xs uppercase tracking-[0.2em] text-slate-500">Section</p>
                    <p class="mt-3 text-lg font-semibold text-slate-900">{{ $student->section }}</p>
                </div>
                <div class="sm:col-span-2 rounded-3xl bg-slate-50 p-5">
                    <p class="text-xs uppercase tracking-[0.2em] text-slate-500">Parent / Guardian</p>
                    <p class="mt-3 text-lg font-semibold text-slate-900">{{ $student->guardian_name }}</p>
                </div>
                <div class="sm:col-span-2 rounded-3xl bg-slate-50 p-5">
                    <p class="text-xs uppercase tracking-[0.2em] text-slate-500">Contact Information</p>
                    <p class="mt-3 text-lg font-semibold text-slate-900">{{ $student->guardian_contact }}</p>
                </div>
            </div>
        </section>

        <aside class="rounded-3xl border border-slate-200 bg-slate-950 p-6 text-slate-100 shadow-sm">
            <h2 class="text-xl font-semibold text-white">Fee assessment link</h2>
            <p class="mt-3 text-sm leading-6 text-slate-300">Keep this student record connected to fee summaries, payments, and balance tracking in the system.</p>
            <div class="mt-8 space-y-4">
                <div class="rounded-3xl bg-slate-900 p-4">
                    <p class="text-xs uppercase tracking-[0.2em] text-sky-300">Assessment access</p>
                    <p class="mt-2 text-lg font-semibold text-white">Fee summaries by student</p>
                </div>
                <div class="rounded-3xl bg-slate-900 p-4">
                    <p class="text-xs uppercase tracking-[0.2em] text-sky-300">Navigation</p>
                    <p class="mt-2 text-sm text-slate-300">Click the button above to open the linked fee assessment details and balance breakdown for this student.</p>
                </div>
            </div>
        </aside>
    </div>
</div>
@endsection
