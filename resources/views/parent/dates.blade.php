@extends('layouts.parent')

@section('content')
    <h2 class="text-2xl font-bold mb-6 text-slate-800">Upcoming Vaccination Dates</h2>

    <div class="bg-white rounded-xl shadow-sm border border-slate-200 overflow-hidden">
        <table class="w-full text-left text-sm">
            <thead class="bg-slate-50 border-b text-slate-500">
                <tr>
                    <th class="p-4 font-semibold">Child Name</th>
                    <th class="p-4 font-semibold">Hospital</th>
                    <th class="p-4 font-semibold">Date</th>
                    <th class="p-4 font-semibold">Status</th>
                </tr>
            </thead>
            <tbody>
                @forelse($upcomingDates as $date)
                <tr class="border-b border-slate-50 hover:bg-slate-50/50 transition">
                    <td class="p-4 font-semibold text-slate-800">{{ $date->child->name }}</td>
                    <td class="p-4 text-slate-600">{{ $date->hospital ? $date->hospital->name : 'N/A' }}</td>
                    <td class="p-4 text-indigo-600 font-bold">{{ $date->preferred_date }}</td>
                    <td class="p-4">
                        @if($date->status == 'Pending')
                            <span class="bg-yellow-100 text-yellow-700 px-2 py-1 rounded text-xs font-bold">Pending</span>
                        @else
                            <span class="bg-blue-100 text-blue-700 px-2 py-1 rounded text-xs font-bold">Approved</span>
                        @endif
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="4" class="p-8 text-center text-slate-500">No upcoming vaccination dates found.</td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>
@endsection