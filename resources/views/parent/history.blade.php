@extends('layouts.parent')

@section('content')
<h2 class="text-2xl font-bold mb-6 text-slate-800">Vaccination History Report</h2>

<div class="bg-white rounded-xl shadow-sm border border-slate-200 overflow-hidden">
    <table class="w-full text-left text-sm">
        <thead class="bg-slate-50 border-b text-slate-500">
            <tr>
                <th class="p-4 font-semibold">Child Name</th>
                <th class="p-4 font-semibold">Vaccine ID</th>
                <th class="p-4 font-semibold">Hospital</th>
                <th class="p-4 font-semibold">Completion Date</th>
                <th class="p-4 font-semibold">Status</th>
            </tr>
        </thead>
        <tbody>
            @forelse($history as $record)
            <tr class="border-b border-slate-50 hover:bg-slate-50/50 transition">
                <td class="p-4 font-semibold text-slate-800">{{ $record->child->name }}</td>
                <td class="p-4 text-slate-600">{{ $record->vaccine_id }}</td>
                <td class="p-4 text-slate-600">{{ $record->hospital ? $record->hospital->name : 'N/A' }}</td>
                <td class="p-4 text-slate-600">{{ $record->preferred_date }}</td>
                <td class="p-4">
                    <span class="bg-green-100 text-green-700 px-2 py-1 rounded text-xs font-bold">Vaccinated</span>
                </td>
            </tr>
            @empty
            <tr>
                <td colspan="5" class="p-8 text-center text-slate-500">No vaccination history found yet.</td>
            </tr>
            @endforelse
        </tbody>
    </table>
</div>
@endsection