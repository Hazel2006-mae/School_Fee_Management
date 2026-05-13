@extends('layouts.app')

@section('title', 'Semester Collection Report — School Fee Collection System')

@section('content')
    <div style="margin-bottom: 2rem; display: flex; justify-content: space-between; align-items: flex-start;">
        <div>
            <div style="display: flex; align-items: center; gap: 1rem; margin-bottom: 0.5rem;">
                <a href="{{ route('reports.index') }}" class="btn btn-outline" style="padding: 0.5rem; height: auto;">
                    <i class="bi bi-arrow-left"></i>
                </a>
                <h2 style="margin: 0; font-size: 1.5rem; font-weight: 800; color: var(--primary);">Semester Collection Report</h2>
            </div>
            <p style="margin: 0; color: var(--text-muted); font-size: 0.875rem; padding-left: 3.5rem;">Comprehensive overview of the academic semester, enrollments, and payments.</p>
        </div>
        <div style="display: flex; gap: 0.5rem;">
            <a href="{{ route('balances.export') }}" class="btn btn-outline" style="color: var(--primary); border-color: var(--primary);">
                <i class="bi bi-file-earmark-person"></i> Export Balances
            </a>
            <a href="{{ route('reports.export.semester') }}" class="btn btn-primary" style="background: var(--success); border-color: var(--success);">
                <i class="bi bi-filetype-csv"></i> Export Summary
            </a>
        </div>
    </div>

    {{-- Filter & Summary Cards --}}
    <div style="display: grid; grid-template-columns: 1fr 2fr; gap: 1.5rem; margin-bottom: 2rem;">
        
        {{-- Semester Filter --}}
        <div class="card" style="padding: 1.5rem;">
            <div style="font-weight: 700; color: var(--primary); margin-bottom: 1rem;">Select Term</div>
            <form style="display: flex; flex-direction: column; gap: 1rem;">
                <div class="form-group" style="margin: 0;">
                    <label class="form-label" style="font-size: 0.75rem;">Academic Year</label>
                    <select class="form-input">
                        <option>2025-2026</option>
                        <option>2024-2025</option>
                    </select>
                </div>
                <div class="form-group" style="margin: 0;">
                    <label class="form-label" style="font-size: 0.75rem;">Semester</label>
                    <select class="form-input">
                        <option>1st Semester</option>
                        <option>2nd Semester</option>
                        <option>Summer</option>
                    </select>
                </div>
                <button type="button" class="btn btn-primary" style="justify-content: center; margin-top: 0.5rem;">
                    Generate Report
                </button>
            </form>
        </div>

        {{-- Semester Top Level Stats --}}
        <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 1.5rem;">
            <div class="card" style="padding: 1.5rem; background: linear-gradient(135deg, #ca8a04, #854d0e); color: white; display: flex; flex-direction: column; justify-content: center;">
                <div style="font-size: 0.875rem; color: #fef08a; font-weight: 600; text-transform: uppercase; letter-spacing: 0.05em; margin-bottom: 0.5rem;">Total Semester Revenue</div>
                <div style="font-size: 2.5rem; font-weight: 800; line-height: 1; color: white;">
                    ₱{{ number_format($totalRevenue, 2) }}
                </div>
                <div style="margin-top: 0.5rem; font-size: 0.875rem; color: #fef9c3;">
                    <i class="bi bi-graph-up-arrow"></i> Target: ₱2,000,000.00
                </div>
            </div>

            <div class="card" style="padding: 1.5rem; display: flex; flex-direction: column; justify-content: center;">
                <div style="font-size: 0.875rem; color: var(--text-muted); font-weight: 600; text-transform: uppercase; letter-spacing: 0.05em; margin-bottom: 0.5rem;">Enrollment Overview</div>
                <div style="display: flex; gap: 1.5rem; align-items: baseline;">
                    <div>
                        <div style="font-size: 2rem; font-weight: 800; color: var(--primary); line-height: 1;">{{ $totalEnrolled }}</div>
                        <div style="font-size: 0.75rem; color: var(--text-muted);">Enrolled</div>
                    </div>
                    <div>
                        <div style="font-size: 1.5rem; font-weight: 800; color: var(--success); line-height: 1;">{{ $totalFullyPaid }}</div>
                        <div style="font-size: 0.75rem; color: var(--success);">Fully Paid</div>
                    </div>
                    <div>
                        <div style="font-size: 1.5rem; font-weight: 800; color: var(--danger); line-height: 1;">{{ $totalWithBalance }}</div>
                        <div style="font-size: 0.75rem; color: var(--danger);">With Balance</div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div style="display: grid; grid-template-columns: 2fr 1fr; gap: 1.5rem;">
        
        {{-- Section Breakdown Table --}}
        <div class="card">
            <div class="card-header">
                <div class="card-title">Payment Status by Section</div>
            </div>
            <div style="overflow-x: auto;">
                <table class="data-table">
                    <thead>
                        <tr>
                            <th>Program & Section</th>
                            <th style="text-align: center;">Total Enrolled</th>
                            <th style="text-align: center;">Fully Paid</th>
                            <th style="text-align: center;">With Balance</th>
                            <th>Collection Rate</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($sectionSummary as $section)
                            @php
                                $collectionRate = round(($section['fully_paid'] / $section['enrolled']) * 100);
                            @endphp
                            <tr>
                                <td style="font-weight: 600; color: var(--primary);">{{ $section['section'] }}</td>
                                <td style="text-align: center;">
                                    <span class="badge" style="background: #e2e8f0; color: var(--text-main);">{{ $section['enrolled'] }}</span>
                                </td>
                                <td style="text-align: center; font-weight: 700; color: var(--success);">{{ $section['fully_paid'] }}</td>
                                <td style="text-align: center; font-weight: 700; color: var(--danger);">{{ $section['with_balance'] }}</td>
                                <td>
                                    <div style="display: flex; align-items: center; gap: 0.5rem;">
                                        <div style="flex: 1; background: #e2e8f0; border-radius: 999px; height: 6px; overflow: hidden;">
                                            <div style="background: {{ $collectionRate >= 80 ? 'var(--success)' : 'var(--warning)' }}; height: 100%; width: {{ $collectionRate }}%;"></div>
                                        </div>
                                        <span style="font-size: 0.75rem; font-weight: 700; min-width: 30px;">{{ $collectionRate }}%</span>
                                    </div>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>

        {{-- Revenue Breakdown --}}
        <div class="card">
            <div class="card-header">
                <div class="card-title">Revenue by Fee Type</div>
            </div>
            <div style="padding: 1.5rem;">
                @foreach($feeBreakdown as $fee)
                    <div style="margin-bottom: 1.5rem;">
                        <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 0.5rem;">
                            <div style="font-weight: 600; color: var(--text-main);">{{ $fee['type'] }}</div>
                            <div style="font-weight: 700; color: var(--primary);">₱{{ number_format($fee['amount']/1000, 1) }}k</div>
                        </div>
                        <div style="width: 100%; background: #e2e8f0; border-radius: 999px; height: 8px; overflow: hidden;">
                            <div style="background: #ca8a04; height: 100%; width: {{ $fee['percentage'] }}%;"></div>
                        </div>
                        <div style="font-size: 0.75rem; color: var(--text-muted); text-align: right; margin-top: 0.25rem;">{{ $fee['percentage'] }}% of total</div>
                    </div>
                @endforeach
            </div>
        </div>
    </div>
@endsection
