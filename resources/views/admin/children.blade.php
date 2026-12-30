@extends('layouts.admin')

@section('content')
<div class="max-w-6xl mx-auto mt-6">
    <h2 class="text-2xl font-bold mb-4">All Registered Children</h2>

    <div class="bg-white rounded-xl shadow-sm border border-slate-200 overflow-hidden">
        <table class="w-full text-left">
            <thead class="bg-slate-50 border-b">
                <tr>
                    <th class="p-4">Child ID</th>
                    <th class="p-4">Child Name</th>
                    <th class="p-4">DOB</th>
                    <th class="p-4">Gender</th>
                    <th class="p-4">Blood Group</th>
                    <th class="p-4">Parent Name</th>
                </tr>
            </thead>
            <tbody>
                @forelse($children as $child)
                <tr class="border-b">
                    <td class="p-4 text-slate-500">CH-{{ 1000 + $child->id }}</td>
                    <td class="p-4 font-semibold">{{ $child->name }}</td>
                    <td class="p-4">{{ $child->dob }}</td>
                    <td class="p-4">{{ $child->gender }}</td>
                    <td class="p-4">{{ $child->blood_group ?? 'N/A' }}</td>
                    <td class="p-4">{{ $child->parent ? $child->parent->name : 'N/A' }}</td>
                </tr>
                @empty
                <tr>
                    <td colspan="6" class="p-8 text-center text-slate-500">No children registered yet.</td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection