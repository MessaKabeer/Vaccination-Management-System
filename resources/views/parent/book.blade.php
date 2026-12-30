@extends('layouts.parent')

@section('content')
<div class="max-w-3xl mx-auto bg-white p-8 rounded-2xl shadow-sm border border-slate-200">
    <h2 class="text-2xl font-bold mb-6 text-slate-800">Book Vaccination Appointment</h2>

    <form action="{{ route('parent.book.store') }}" method="POST">
        @csrf

        <div class="mb-5">
            <label class="block text-sm font-semibold text-slate-700 mb-2">Select Child</label>
            <div class="relative">
                <select name="child_id" required
                    class="w-full border border-slate-300 rounded-lg px-4 py-3 appearance-none focus:outline-none focus:border-brand-teal bg-white text-slate-700">
                    @foreach($children as $child)
                    <option value="{{ $child->id }}" {{ request('child_id') == $child->id ? 'selected' : '' }}>
                        {{ $child->name }} (CH-{{ 1000 + $child->id }})
                    </option>
                    @endforeach
                </select>
                <div class="pointer-events-none absolute inset-y-0 right-0 flex items-center px-3 text-slate-500">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"></path>
                    </svg>
                </div>
            </div>
        </div>

        <div class="mb-5">
            <label class="block text-sm font-semibold text-slate-700 mb-2">Select Hospital</label>
            <div class="relative">
                <select name="hospital_id" required
                    class="w-full border border-slate-300 rounded-lg px-4 py-3 appearance-none focus:outline-none focus:border-brand-teal bg-white text-slate-700">
                    @foreach($hospitals as $hospital)
                    <option value="{{ $hospital->id }}">{{ $hospital->name }} - {{ $hospital->city }}</option>
                    @endforeach
                </select>
                <div class="pointer-events-none absolute inset-y-0 right-0 flex items-center px-3 text-slate-500">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"></path>
                    </svg>
                </div>
            </div>
        </div>

        <div class="mb-5">
            <label class="block text-sm font-semibold text-slate-700 mb-2">Select Vaccine</label>
            <div class="relative">
                <select name="vaccine_id" required
                    class="w-full border border-slate-300 rounded-lg px-4 py-3 appearance-none focus:outline-none focus:border-brand-teal bg-white text-slate-700">
                    @foreach($vaccines as $vaccine)
                    <option value="{{ $vaccine->id }}">{{ $vaccine->name }}</option>
                    @endforeach
                </select>
                <div class="pointer-events-none absolute inset-y-0 right-0 flex items-center px-3 text-slate-500">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"></path>
                    </svg>
                </div>
            </div>
        </div>

        <div class="mb-6">
            <label class="block text-sm font-semibold text-slate-700 mb-2">Preferred Date</label>
            <input type="date" name="preferred_date" required
                class="w-full border border-slate-300 rounded-lg px-4 py-3 focus:outline-none focus:border-brand-teal text-slate-700">
        </div>

        <button type="submit"
            class="w-full bg-brand-teal hover:bg-teal-700 text-white font-bold py-3 rounded-lg transition duration-200 shadow-md">
            Send Booking Request to Admin
        </button>
    </form>
</div>
@endsection