@extends('layouts.admin')

@section('content')
<div class="max-w-6xl mx-auto mt-6">
    <h2 class="text-2xl font-bold mb-4">Pending Booking Requests</h2>

    @if(session('success'))
    <div class="bg-green-100 text-green-700 p-3 rounded mb-4">{{ session('success') }}</div>
    @endif

    <div class="bg-white rounded-xl shadow-sm border border-slate-200 overflow-hidden">
        <table class="w-full text-left">
            <thead class="bg-slate-50 border-b">
                <tr>
                    <th class="p-4">Child Name</th>
                    <th class="p-4">Hospital</th>
                    <th class="p-4">Date</th>
                    <th class="p-4">Actions</th>
                </tr>
            </thead>
            <tbody>
                @forelse($appointments as $app)
                <tr class="border-b">
                    <td class="p-4 font-semibold">{{ $app->child->name }}</td>
                    <td class="p-4">{{ $app->hospital->name }}</td>
                    <td class="p-4">{{ $app->preferred_date }}</td>
                    <td class="p-4 flex gap-2">
                        <form action="{{ route('admin.requests.approve', $app->id) }}" method="POST">
                            @csrf
                            <button type="submit"
                                class="bg-green-500 text-white px-4 py-1 rounded text-sm font-bold hover:bg-green-600">Approve</button>
                        </form>
                        <form action="{{ route('admin.requests.reject', $app->id) }}" method="POST">
                            @csrf
                            <button type="submit"
                                class="bg-red-500 text-white px-4 py-1 rounded text-sm font-bold hover:bg-red-600">Reject</button>
                        </form>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="4" class="p-8 text-center text-slate-500">No pending requests at the moment.</td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection