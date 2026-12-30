@extends('layouts.parent')

@section('content')
<div class="flex justify-between items-center mb-6">
    <h2 class="text-2xl font-bold text-slate-800">Child Profiles</h2>
    <a href="{{ route('parent.child.create') }}"
        class="bg-blue-600 hover:bg-blue-700 text-white font-bold py-2 px-4 rounded-lg shadow transition text-sm flex items-center gap-2">
        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"></path>
        </svg>
        Register New Child
    </a>
</div>

@if(session('success'))
<div class="bg-green-100 text-green-700 p-3 rounded mb-4">{{ session('success') }}</div>
@endif

<div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
    @forelse($children as $child)
    <div class="bg-white p-6 rounded-2xl shadow-sm border border-slate-200 hover:shadow-md transition">
        <div class="flex justify-between items-start mb-4">
            <div>
                <h3 class="text-lg font-bold text-slate-800">{{ $child->name }}</h3>
                <p class="text-sm text-slate-500">ID: CH-{{ 1000 + $child->id }}</p>
            </div>
            <span class="bg-teal-100 text-teal-700 text-xs px-2 py-1 rounded-full font-semibold">Active</span>
        </div>
        <div class="text-sm text-slate-600 space-y-1 mb-4">
            <p><strong>DOB:</strong> {{ $child->dob }}</p>
            <p><strong>Gender:</strong> {{ $child->gender }}</p>
            <p><strong>Blood Group:</strong> {{ $child->blood_group ?? 'N/A' }}</p>
        </div>
        <div class="mt-4 border-t border-slate-100 pt-4 flex gap-2">
            <a href="{{ route('parent.child.edit', $child->id) }}"
                class="block text-center w-full bg-white border border-brand-teal text-brand-teal hover:bg-teal-50 font-bold py-2 rounded-lg transition">Edit</a>
            <form action="{{ route('parent.child.delete', $child->id) }}" method="POST"
                onsubmit="return confirm('Kya aap waqai is bache ko delete karna chahte hain?');" class="w-full">
                @csrf
                <button type="submit"
                    class="w-full bg-red-500 hover:bg-red-600 text-white font-bold py-2 rounded-lg transition">Delete</button>
            </form>
        </div>
    </div>
    @empty
    <div class="col-span-3 bg-white p-8 text-center rounded-2xl border border-slate-200">
        <p class="text-slate-500">No children registered yet. Click "+ Register New Child" to add one.</p>
    </div>
    @endforelse
</div>
@endsection