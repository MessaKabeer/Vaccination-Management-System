@extends('layouts.admin')

@section('content')
<div class="max-w-5xl mx-auto mt-6">
    <h2 class="text-2xl font-bold mb-4">Add New Hospital</h2>

    @if(session('success'))
    <div class="bg-green-100 text-green-700 p-3 rounded mb-4">{{ session('success') }}</div>
    @endif

    <form action="{{ route('admin.hospitals.store') }}" method="POST"
        class="bg-white p-6 rounded-xl shadow-sm border border-slate-200 mb-8 grid grid-cols-2 gap-4">
        @csrf
        <div>
            <label class="block text-sm font-semibold mb-1">Hospital Name</label>
            <input type="text" name="name" required class="w-full border rounded-lg px-3 py-2">
        </div>
        <div>
            <label class="block text-sm font-semibold mb-1">City</label>
            <input type="text" name="city" required class="w-full border rounded-lg px-3 py-2">
        </div>
        <div>
            <label class="block text-sm font-semibold mb-1">Address</label>
            <input type="text" name="address" required class="w-full border rounded-lg px-3 py-2">
        </div>
        <div>
            <label class="block text-sm font-semibold mb-1">Phone</label>
            <input type="text" name="phone" required class="w-full border rounded-lg px-3 py-2">
        </div>
        <div class="col-span-2">
            <button type="submit" class="bg-brand-teal text-white px-6 py-2 rounded-lg font-bold w-full">Add
                Hospital</button>
        </div>
    </form>

    <h2 class="text-2xl font-bold mb-4">Registered Hospitals</h2>
    <div class="bg-white rounded-xl shadow-sm border border-slate-200 overflow-hidden">
        <table class="w-full text-left">
            <thead class="bg-slate-50 border-b">
                <tr>
                    <th class="p-4">Name</th>
                    <th class="p-4">City</th>
                    <th class="p-4">Phone</th>
                    <th class="p-4">Status</th>
                    <th class="p-4">Actions</th>
                </tr>
            </thead>
            <tbody>
                @foreach($hospitals as $hosp)
                <tr class="border-b">
                    <td class="p-4 font-semibold">{{ $hosp->name }}</td>
                    <td class="p-4">{{ $hosp->city }}</td>
                    <td class="p-4">{{ $hosp->phone }}</td>
                    <td class="p-4"><span
                            class="bg-green-100 text-green-700 px-2 py-1 rounded text-xs font-bold">{{ $hosp->status }}</span>
                    </td>
                    <td class="p-4 flex gap-2">
                        <a href="{{ route('admin.hospitals.edit', $hosp->id) }}"
                            class="bg-blue-500 text-white px-3 py-1 rounded text-sm font-bold hover:bg-blue-600">Edit</a>
                        <form action="{{ route('admin.hospitals.delete', $hosp->id) }}" method="POST"
                            onsubmit="return confirm('Kya aap waqai is hospital ko delete karna chahte hain?');">
                            @csrf
                            <button type="submit"
                                class="bg-red-500 text-white px-3 py-1 rounded text-sm font-bold hover:bg-red-600">Delete</button>
                        </form>
                    </td>
                </tr>
                @endforeach
            </tbody>
        </table>
    </div>
</div>
@endsection