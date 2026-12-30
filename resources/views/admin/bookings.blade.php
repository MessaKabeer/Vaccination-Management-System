@extends('layouts.admin')

@section('content')
<div class="max-w-6xl mx-auto mt-6">
    <h2 class="text-2xl font-bold mb-4">All Hospital Bookings</h2>

    <div class="bg-white rounded-xl shadow-sm border border-slate-200 overflow-hidden">
        <table class="w-full text-left">
            <thead class="bg-slate-50 border-b">
                <tr>
                    <th class="p-4">Booking ID</th>
                    <th class="p-4">Child Name</th>
                    <th class="p-4">Hospital</th>
                    <th class="p-4">Date</th>
                    <th class="p-4">Status</th>
                </tr>
            </thead>
            <tbody>
                @forelse($appointments as $app)
                <tr class="border-b">
                    <td class="p-4 text-slate-500">BK-{{ 900 + $app->id }}</td>
                    <td class="p-4 font-semibold">{{ $app->child->name }}</td>
                    <td class="p-4">{{ $app->hospital ? $app->hospital->name : 'N/A' }}</td>
                    <td class="p-4">{{ $app->preferred_date }}</td>
                    <td class="p-4">
                        @if($app->status == 'Pending')
                        <span
                            class="bg-yellow-100 text-yellow-700 px-3 py-1 rounded-full text-xs font-bold">Pending</span>
                        @elseif($app->status == 'Approved')
                        <span class="bg-blue-100 text-blue-700 px-3 py-1 rounded-full text-xs font-bold">Approved</span>
                        @elseif($app->status == 'Vaccinated')
                        <span
                            class="bg-green-100 text-green-700 px-3 py-1 rounded-full text-xs font-bold">Vaccinated</span>
                        @else
                        <span
                            class="bg-red-100 text-red-700 px-3 py-1 rounded-full text-xs font-bold">{{ $app->status }}</span>
                        @endif
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="5" class="p-8 text-center text-slate-500">No bookings found.</td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection