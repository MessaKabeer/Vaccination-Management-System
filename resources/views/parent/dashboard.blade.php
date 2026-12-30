@extends('layouts.parent')

@section('content')
<div class="bg-cyan-50 border-l-4 border-cyan-500 text-cyan-800 p-4 rounded-r-lg mb-8 flex items-start gap-3">
    <svg class="w-5 h-5 mt-0.5 text-cyan-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
            d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path>
    </svg>
    <div>
        <p class="font-bold">Vaccination Alert!</p>
        <p class="text-sm">Check upcoming schedules and book approved hospitals for your child's vaccinations.</p>
    </div>
</div>

<div class="grid grid-cols-1 md:grid-cols-3 gap-6 mb-8">
    <div
        class="bg-white p-6 rounded-2xl shadow-sm border border-slate-100 flex items-center gap-4 hover:shadow-md transition">
        <div class="bg-blue-50 p-3 rounded-full text-blue-600">
            <svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                    d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197M13 7a4 4 0 11-8 0 4 4 0 018 0z">
                </path>
            </svg>
        </div>
        <div>
            <p class="text-sm text-slate-500 font-semibold">Registered Children</p>
            <h3 class="text-3xl font-bold text-slate-800">{{ $totalChildren }}</h3>
        </div>
    </div>
    <div
        class="bg-white p-6 rounded-2xl shadow-sm border border-slate-100 flex items-center gap-4 hover:shadow-md transition">
        <div class="bg-orange-50 p-3 rounded-full text-orange-600">
            <svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                    d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"></path>
            </svg>
        </div>
        <div>
            <p class="text-sm text-slate-500 font-semibold">Active Requests</p>
            <h3 class="text-3xl font-bold text-slate-800">{{ $activeRequests }}</h3>
        </div>
    </div>
    <div
        class="bg-white p-6 rounded-2xl shadow-sm border border-slate-100 flex items-center gap-4 hover:shadow-md transition">
        <div class="bg-green-50 p-3 rounded-full text-green-600">
            <svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                    d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path>
            </svg>
        </div>
        <div>
            <p class="text-sm text-slate-500 font-semibold">Vaccines Completed</p>
            <h3 class="text-3xl font-bold text-slate-800">{{ $vaccinesCompleted }}</h3>
        </div>
    </div>
</div>

<div class="bg-white rounded-xl shadow-sm border border-slate-200 overflow-hidden">
    <div class="p-5 border-b border-slate-100 flex justify-between items-center bg-slate-50/50">
        <h3 class="font-bold text-slate-800">My Children's Current Status</h3>
        <a href="{{ route('parent.children') }}" class="text-xs text-brand-teal font-bold hover:underline">View All</a>
    </div>
    <div class="p-0 overflow-x-auto">
        <table class="w-full text-sm text-left">
            <thead class="bg-white text-slate-500 border-b">
                <tr>
                    <th class="px-6 py-4 font-semibold">Child Name</th>
                    <th class="px-6 py-4 font-semibold">Age / DOB</th>
                    <th class="px-6 py-4 font-semibold text-right">Action</th>
                </tr>
            </thead>
            <tbody>
                @forelse($children as $child)
                <tr class="border-b border-slate-50 hover:bg-slate-50/50 transition">
                    <td class="px-6 py-4 font-semibold text-slate-800">{{ $child->name }}</td>
                    <td class="px-6 py-4">
                        <span
                            class="font-semibold text-slate-700">{{ \Carbon\Carbon::parse($child->dob)->format('d M Y') }}</span>
                        <br>
                        <span
                            class="text-xs text-slate-500">({{ \Carbon\Carbon::parse($child->dob)->diffForHumans(null, true) }}
                            old)</span>
                    </td>
                    <td class="px-6 py-4 text-right">
                        <a href="{{ route('parent.book', ['child_id' => $child->id]) }}"
                            class="inline-block bg-blue-600 hover:bg-blue-700 text-white font-bold py-1.5 px-4 rounded-md text-xs transition shadow-sm">Book
                            Slot</a>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="3" class="px-6 py-8 text-center text-slate-500">No children registered yet.</td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection