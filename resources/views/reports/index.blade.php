@extends('layouts.app')

@section('title', 'Reports — School Fee Collection System')

@section('content')
    <div style="margin-bottom: 2rem;">
        <h2 style="margin: 0; font-size: 1.5rem; font-weight: 800; color: var(--primary);">Reports & Data Export</h2>
        <p style="margin: 0.25rem 0 0 0; color: var(--text-muted); font-size: 0.875rem;">Generate financial summaries and export data for analysis.</p>
    </div>

    <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(300px, 1fr)); gap: 1.5rem;">
        
        {{-- Daily Report Card --}}
        <div class="card" style="display: flex; flex-direction: column;">
            <div style="padding: 1.5rem; flex: 1;">
                <div style="width: 48px; height: 48px; background: #eff6ff; border-radius: 0.75rem; display: flex; align-items: center; justify-content: center; margin-bottom: 1rem;">
                    <i class="bi bi-calendar-day" style="font-size: 1.5rem; color: var(--accent);"></i>
                </div>
                <h3 style="margin: 0 0 0.5rem 0; font-size: 1.125rem; font-weight: 700; color: var(--primary);">Daily Collection</h3>
                <p style="margin: 0; font-size: 0.875rem; color: var(--text-muted);">View total payments collected, revenue breakdowns, and detailed transaction logs for a specific day.</p>
            </div>
            <div style="padding: 1.25rem 1.5rem; background: #f8fafc; border-top: 1px solid var(--border); display: flex; gap: 0.75rem;">
                <a href="{{ route('reports.daily') }}" class="btn btn-primary" style="flex: 1; justify-content: center;">View Report</a>
            </div>
        </div>

        {{-- Monthly Report Card --}}
        <div class="card" style="display: flex; flex-direction: column;">
            <div style="padding: 1.5rem; flex: 1;">
                <div style="width: 48px; height: 48px; background: #fef2f2; border-radius: 0.75rem; display: flex; align-items: center; justify-content: center; margin-bottom: 1rem;">
                    <i class="bi bi-calendar-month" style="font-size: 1.5rem; color: var(--danger);"></i>
                </div>
                <h3 style="margin: 0 0 0.5rem 0; font-size: 1.125rem; font-weight: 700; color: var(--primary);">Monthly Collection</h3>
                <p style="margin: 0; font-size: 0.875rem; color: var(--text-muted);">Analyze total collected per day within a given month, including overall revenue breakdown by fee type.</p>
            </div>
            <div style="padding: 1.25rem 1.5rem; background: #f8fafc; border-top: 1px solid var(--border); display: flex; gap: 0.75rem;">
                <a href="{{ route('reports.monthly') }}" class="btn btn-primary" style="flex: 1; justify-content: center; background: var(--danger); border-color: var(--danger);">View Report</a>
            </div>
        </div>

        {{-- Semester Report Card --}}
        <div class="card" style="display: flex; flex-direction: column;">
            <div style="padding: 1.5rem; flex: 1;">
                <div style="width: 48px; height: 48px; background: #fef9c3; border-radius: 0.75rem; display: flex; align-items: center; justify-content: center; margin-bottom: 1rem;">
                    <i class="bi bi-bank" style="font-size: 1.5rem; color: #ca8a04;"></i>
                </div>
                <h3 style="margin: 0 0 0.5rem 0; font-size: 1.125rem; font-weight: 700; color: var(--primary);">Semester Summary</h3>
                <p style="margin: 0; font-size: 0.875rem; color: var(--text-muted);">Comprehensive overview of the academic semester, showing enrolled students, payments, and delinquencies.</p>
            </div>
            <div style="padding: 1.25rem 1.5rem; background: #f8fafc; border-top: 1px solid var(--border); display: flex; gap: 0.75rem;">
                <a href="{{ route('reports.semester') }}" class="btn btn-primary" style="flex: 1; justify-content: center; background: #eab308; border-color: #eab308; color: white;">View Report</a>
            </div>
        </div>

        {{-- Fully Paid vs With Balance --}}
        <div class="card" style="display: flex; flex-direction: column;">
            <div style="padding: 1.5rem; flex: 1;">
                <div style="width: 48px; height: 48px; background: #dcfce7; border-radius: 0.75rem; display: flex; align-items: center; justify-content: center; margin-bottom: 1rem;">
                    <i class="bi bi-pie-chart" style="font-size: 1.5rem; color: #16a34a;"></i>
                </div>
                <h3 style="margin: 0 0 0.5rem 0; font-size: 1.125rem; font-weight: 700; color: var(--primary);">Payment Status by Section</h3>
                <p style="margin: 0; font-size: 0.875rem; color: var(--text-muted);">Report comparing the number of fully paid students versus those with outstanding balances, grouped by section.</p>
            </div>
            <div style="padding: 1.25rem 1.5rem; background: #f8fafc; border-top: 1px solid var(--border); display: flex; gap: 0.75rem;">
                <a href="{{ route('reports.semester') }}" class="btn btn-outline" style="flex: 1; justify-content: center;">View in Semester Report</a>
            </div>
        </div>

        {{-- Revenue by Fee Type --}}
        <div class="card" style="display: flex; flex-direction: column;">
            <div style="padding: 1.5rem; flex: 1;">
                <div style="width: 48px; height: 48px; background: #f3e8ff; border-radius: 0.75rem; display: flex; align-items: center; justify-content: center; margin-bottom: 1rem;">
                    <i class="bi bi-bar-chart" style="font-size: 1.5rem; color: #9333ea;"></i>
                </div>
                <h3 style="margin: 0 0 0.5rem 0; font-size: 1.125rem; font-weight: 700; color: var(--primary);">Revenue by Fee Type</h3>
                <p style="margin: 0; font-size: 0.875rem; color: var(--text-muted);">Detailed breakdown indicating which specific fees (Tuition, Lab, Misc) are generating the most revenue.</p>
            </div>
            <div style="padding: 1.25rem 1.5rem; background: #f8fafc; border-top: 1px solid var(--border); display: flex; gap: 0.75rem;">
                <a href="{{ route('reports.monthly') }}" class="btn btn-outline" style="flex: 1; justify-content: center;">View in Monthly Report</a>
            </div>
        </div>

        {{-- Master Data Registry Card --}}
        <div class="card" style="display: flex; flex-direction: column; background: var(--primary); color: white;">
            <div style="padding: 1.5rem; flex: 1;">
                <div style="width: 48px; height: 48px; background: rgba(255,255,255,0.1); border-radius: 0.75rem; display: flex; align-items: center; justify-content: center; margin-bottom: 1rem;">
                    <i class="bi bi-database-check" style="font-size: 1.5rem; color: white;"></i>
                </div>
                <h3 style="margin: 0 0 0.5rem 0; font-size: 1.125rem; font-weight: 700; color: white;">Master Data Registry</h3>
                <p style="margin: 0; font-size: 0.875rem; color: rgba(255,255,255,0.8);">Complete consolidated view of all students, fees, and payments. The definitive source of truth for the system.</p>
            </div>
            <div style="padding: 1.25rem 1.5rem; background: rgba(0,0,0,0.1); border-top: 1px solid rgba(255,255,255,0.1); display: flex; gap: 0.75rem;">
                <a href="{{ route('reports.consolidated') }}" class="btn" style="flex: 1; justify-content: center; background: white; color: var(--primary); font-weight: 700;">Access Registry</a>
            </div>
        </div>

    </div>
@endsection
