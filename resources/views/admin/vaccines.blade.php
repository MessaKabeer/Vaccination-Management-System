@extends('layouts.admin')

@section('content')
<div class="max-w-5xl mx-auto mt-6">
    <h2 class="text-2xl font-bold mb-4">Add New Vaccine</h2>

    @if(session('success'))
    <div class="bg-green-100 text-green-700 p-3 rounded mb-4">{{ session('success') }}</div>
    @endif

    <form action="{{ route('admin.vaccines.store') }}" method="POST"
        class="bg-white p-6 rounded-xl shadow-sm border border-slate-200 mb-8 flex gap-4 items-end">
        @csrf
        <div class="flex-1">
            <label class="block text-sm font-semibold mb-1">Vaccine Name</label>
            <input type="text" name="name" placeholder="e.g. BCG (Tuberculosis)" required
                class="w-full border rounded-lg px-3 py-2">
        </div>
        <div class="flex-1">
            <label class="block text-sm font-semibold mb-1">Target Age</label>
            <input type="text" name="target_age" placeholder="e.g. At Birth" required
                class="w-full border rounded-lg px-3 py-2">
        </div>
        <button type="submit" class="bg-brand-teal text-white px-6 py-2 rounded-lg font-bold">Add Vaccine</button>
    </form>

    <h2 class="text-2xl font-bold mb-4">Available Vaccines</h2>
    <div class="bg-white rounded-xl shadow-sm border border-slate-200 overflow-hidden">
        <table class="w-full text-left">
            <thead class="bg-slate-50 border-b">
                <tr>
                    <th class="p-4">Vaccine Name</th>
                    <th class="p-4">Target Age</th>
                    <th class="p-4">Availability</th>
                    <th class="p-4">Actions</th>
                </tr>
            </thead>
            <tbody>
                @foreach($vaccines as $vac)
                <tr class="border-b">
                    <td class="p-4 font-semibold">{{ $vac->name }}</td>
                    <td class="p-4">{{ $vac->target_age }}</td>
                    <td class="p-4">
                        @if($vac->availability == 'Available')
                        <span class="bg-green-100 text-green-700 px-2 py-1 rounded text-xs font-bold">Available</span>
                        @else
                        <span class="bg-red-100 text-red-700 px-2 py-1 rounded text-xs font-bold">Unavailable</span>
                        @endif
                    </td>
                    <td class="p-4 flex gap-2">
                        <form action="{{ route('admin.vaccines.toggle', $vac->id) }}" method="POST">
                            @csrf
                            <button type="submit"
                                class="bg-yellow-500 text-white px-3 py-1 rounded text-sm font-bold hover:bg-yellow-600">Toggle
                                Stock</button>
                        </form>
                        <form action="{{ route('admin.vaccines.delete', $vac->id) }}" method="POST"
                            onsubmit="return confirm('Kya aap waqai is vaccine ko delete karna chahte hain?');">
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