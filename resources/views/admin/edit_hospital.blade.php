@extends('layouts.admin')

@section('content')
<div class="max-w-2xl mx-auto mt-6">
    <a href="{{ route('admin.hospitals') }}" class="text-brand-teal font-bold mb-4 inline-block">&larr; Back to
        Hospitals</a>

    <h2 class="text-2xl font-bold mb-4">Edit Hospital: {{ $hospital->name }}</h2>

    <form action="{{ route('admin.hospitals.update', $hospital->id) }}" method="POST"
        class="bg-white p-6 rounded-xl shadow-sm border border-slate-200 grid grid-cols-2 gap-4">
        @csrf
        <div>
            <label class="block text-sm font-semibold mb-1">Hospital Name</label>
            <input type="text" name="name" value="{{ $hospital->name }}" required
                class="w-full border rounded-lg px-3 py-2">
        </div>
        <div>
            <label class="block text-sm font-semibold mb-1">City</label>
            <input type="text" name="city" value="{{ $hospital->city }}" required
                class="w-full border rounded-lg px-3 py-2">
        </div>
        <div>
            <label class="block text-sm font-semibold mb-1">Address</label>
            <input type="text" name="address" value="{{ $hospital->address }}" required
                class="w-full border rounded-lg px-3 py-2">
        </div>
        <div>
            <label class="block text-sm font-semibold mb-1">Phone</label>
            <input type="text" name="phone" value="{{ $hospital->phone }}" required
                class="w-full border rounded-lg px-3 py-2">
        </div>
        <div class="col-span-2">
            <button type="submit" class="bg-brand-teal text-white px-6 py-2 rounded-lg font-bold w-full">Update Hospital
                Details</button>
        </div>
    </form>
</div>
@endsection