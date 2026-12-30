@extends('layouts.admin')

@section('content')
<div class="flex justify-between items-center mb-6">
    <h2 class="text-2xl font-bold text-slate-800">Central Control Dashboard</h2>
    <span class="bg-slate-800 text-slate-300 text-xs px-3 py-1 rounded-full border border-slate-600">Super Admin
        Access</span>
</div>

<!-- Cards -->
<div class="grid grid-cols-1 md:grid-cols-4 gap-6 mb-8">
    <div class="bg-white p-6 rounded-2xl shadow-sm border border-slate-100 hover:shadow-md transition">
        <p class="text-sm text-slate-500 font-semibold mb-2">Total Children</p>
        <h3 class="text-4xl font-bold text-slate-800">{{ $totalChildren }}</h3>
    </div>
    <div class="bg-white p-6 rounded-2xl shadow-sm border border-slate-100 hover:shadow-md transition">
        <p class="text-sm text-slate-500 font-semibold mb-2">Pending Requests</p>
        <h3 class="text-4xl font-bold text-orange-500">{{ $pendingRequests }}</h3>
    </div>
    <div class="bg-white p-6 rounded-2xl shadow-sm border border-slate-100 hover:shadow-md transition">
        <p class="text-sm text-slate-500 font-semibold mb-2">Active Hospitals</p>
        <h3 class="text-4xl font-bold text-brand-teal">{{ $activeHospitals }}</h3>
    </div>
    <div class="bg-white p-6 rounded-2xl shadow-sm border border-slate-100 hover:shadow-md transition">
        <p class="text-sm text-slate-500 font-semibold mb-2">Vaccinations Done</p>
        <h3 class="text-4xl font-bold text-green-600">{{ $vaccinationsDone }}</h3>
    </div>
</div>

<!-- Recent Requests & Vaccine Stock -->
<div class="grid grid-cols-1 md:grid-cols-2 gap-6">

    <!-- Box 1 -->
    <div class="bg-white rounded-xl shadow-sm border border-slate-200 overflow-hidden hover:shadow-md transition">
        <div class="p-4 border-b border-slate-100 flex justify-between items-center">
            <h3 class="font-bold text-slate-800">Recent Booking Requests</h3>
            <a href="{{ route('admin.requests') }}" class="text-xs text-brand-teal font-semibold hover:underline">View
                All</a>
        </div>
        <div class="p-4">
            <table class="w-full text-sm text-left">
                <thead class="text-slate-500">
                    <tr>
                        <th class="pb-2">Child</th>
                        <th class="pb-2">Hospital</th>
                        <th class="pb-2">Status</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($recentRequests as $req)
                    <tr class="border-t border-slate-50">
                        <td class="py-2 font-semibold">{{ $req->child->name }}</td>
                        <td class="py-2">{{ $req->hospital->name }}</td>
                        <td class="py-2">
                            @if($req->status == 'Pending')
                            <span
                                class="bg-yellow-100 text-yellow-700 px-2 py-1 rounded text-xs font-bold">Pending</span>
                            @elseif($req->status == 'Approved')
                            <span class="bg-blue-100 text-blue-700 px-2 py-1 rounded text-xs font-bold">Approved</span>
                            @else
                            <span
                                class="bg-green-100 text-green-700 px-2 py-1 rounded text-xs font-bold">{{ $req->status }}</span>
                            @endif
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="3" class="py-2 text-center text-slate-500">No recent requests.</td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    <!-- Box 2 -->
    <div class="bg-white rounded-xl shadow-sm border border-slate-200 overflow-hidden hover:shadow-md transition">
        <div class="p-4 border-b border-slate-100 flex justify-between items-center">
            <h3 class="font-bold text-slate-800">Vaccine Stock Summary</h3>
            <a href="{{ route('admin.vaccines') }}"
                class="text-xs text-brand-teal font-semibold hover:underline">Manage</a>
        </div>
        <div class="p-4 space-y-3">
            @forelse($vaccinesList as $vac)
            <div class="flex justify-between items-center text-sm">
                <div>
                    <p class="font-semibold text-slate-700">{{ $vac->name }}</p>
                    <p class="text-xs text-slate-500">{{ $vac->target_age }}</p>
                </div>
                @if($vac->availability == 'Available')
                <span class="bg-green-100 text-green-700 px-2 py-1 rounded text-xs font-bold">Available</span>
                @else
                <span class="bg-red-100 text-red-700 px-2 py-1 rounded text-xs font-bold">Unavailable</span>
                @endif
            </div>
            @empty
            <p class="text-sm text-slate-500">No vaccines found.</p>
            @endforelse
        </div>
    </div>

</div>
@endsection