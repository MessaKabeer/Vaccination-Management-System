@extends('layouts.admin')

@section('content')
<div class="max-w-6xl mx-auto mt-6">
    <h2 class="text-2xl font-bold mb-4">Upcoming Vaccination Schedule</h2>

    <div class="bg-white rounded-xl shadow-sm border border-slate-200 overflow-hidden">
        <table class="w-full text-left">
            <thead class="bg-slate-50 border-b">
                <tr>
                    <th class="p-4">Child Name</th>
                    <th class="p-4">Hospital</th>
                    <th class="p-4">Vaccine ID</th>
                    <th class="p-4">Scheduled Date</th>
                    <th class="p-4">Current Status</th>
                </tr>
            </thead>
            <tbody>
                @forelse($upcomingDates as $date)
                <tr class="border-b">
                    <td class="p-4 font-semibold">{{ $date->child->name }}</td>
                    <td class="p-4">{{ $date->hospital ? $date->hospital->name : 'N/A' }}</td>
                    <td class="p-4">{{ $date->vaccine_id }}</td>
                    <td class="p-4 text-indigo-600 font-bold">{{ $date->preferred_date }}</td>
                    <td class="p-4">
                        @if($date->status == 'Pending')
                        <span
                            class="bg-yellow-100 text-yellow-700 px-3 py-1 rounded-full text-xs font-bold">Pending</span>
                        @else
                        <span class="bg-blue-100 text-blue-700 px-3 py-1 rounded-full text-xs font-bold">Approved</span>
                        @endif
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="5" class="p-8 text-center text-slate-500">No upcoming vaccination dates found.</td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection