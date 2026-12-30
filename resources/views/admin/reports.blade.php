@extends('layouts.admin')

@section('content')
<div class="max-w-6xl mx-auto mt-6">
    <h2 class="text-2xl font-bold mb-4">Completed Vaccination Reports</h2>

    <div class="bg-white rounded-xl shadow-sm border border-slate-200 overflow-hidden">
        <table class="w-full text-left">
            <thead class="bg-slate-50 border-b">
                <tr>
                    <th class="p-4">Completion Date</th>
                    <th class="p-4">Child Name</th>
                    <th class="p-4">Hospital</th>
                    <th class="p-4">Vaccine ID</th>
                    <th class="p-4">Status</th>
                </tr>
            </thead>
            <tbody>
                @forelse($reports as $report)
                <tr class="border-b">
                    <td class="p-4 font-bold text-slate-700">{{ $report->preferred_date }}</td>
                    <td class="p-4 font-semibold">{{ $report->child->name }}</td>
                    <td class="p-4">{{ $report->hospital ? $report->hospital->name : 'N/A' }}</td>
                    <td class="p-4">{{ $report->vaccine_id }}</td>
                    <td class="p-4">
                        <span
                            class="bg-green-100 text-green-700 px-3 py-1 rounded-full text-xs font-bold">Vaccinated</span>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="5" class="p-8 text-center text-slate-500">No vaccination reports found.</td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection