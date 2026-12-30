@extends('layouts.hospital')

@section('content')
<div class="bg-white rounded-xl shadow-sm border border-slate-200 overflow-hidden">
    <div class="p-6 border-b border-slate-200">
        <h2 class="text-xl font-bold text-slate-800">Assigned Vaccination Appointments</h2>
        <p class="text-sm text-slate-500">These are the appointments approved by the Admin for your hospital.</p>
    </div>

    <table class="w-full text-left">
        <thead class="bg-slate-50 border-b">
            <tr>
                <th class="p-4 font-semibold text-slate-600">Child Name</th>
                <th class="p-4 font-semibold text-slate-600">Vaccine</th>
                <th class="p-4 font-semibold text-slate-600">Date</th>
                <th class="p-4 font-semibold text-slate-600">Status</th>
                <th class="p-4 font-semibold text-slate-600">Action</th>
            </tr>
        </thead>
        <tbody>
            @forelse($appointments as $app)
            <tr class="border-b border-slate-50 hover:bg-slate-50 transition">
                <td class="p-4 font-semibold text-slate-800">{{ $app->child->name }}</td>
                <td class="p-4 text-slate-600">{{ $app->vaccine ? $app->vaccine->name : 'N/A' }}</td>
                <td class="p-4 text-slate-600">{{ $app->preferred_date }}</td>
                <td class="p-4">
                    <span
                        class="bg-blue-100 text-blue-700 px-2 py-1 rounded text-xs font-bold">{{ $app->status }}</span>
                </td>
                <td class="p-4">
                    <form action="{{ route('hospital.update.status', $app->id) }}" method="POST" class="flex gap-2">
                        @csrf
                        <select name="status" class="border border-slate-300 rounded px-2 py-1 text-sm bg-white">
                            <option value="Vaccinated">Vaccinated</option>
                            <option value="Not Vaccinated">Not Vaccinated</option>
                        </select>
                        <button type="submit"
                            class="bg-brand-teal hover:bg-teal-700 text-white px-3 py-1 rounded text-sm font-bold transition">Update</button>
                    </form>
                </td>
            </tr>
            @empty
            <tr>
                <td colspan="5" class="p-8 text-center text-slate-500">No approved appointments assigned to your
                    hospital yet.</td>
            </tr>
            @endforelse
        </tbody>
    </table>
</div>
@endsection