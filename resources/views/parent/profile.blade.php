@extends('layouts.parent')

@section('content')
<div class="max-w-2xl mx-auto bg-white p-8 rounded-2xl shadow-sm border border-slate-200">
    <h2 class="text-2xl font-bold mb-6 text-slate-800">Profile Settings</h2>

    @if(session('success'))
    <div class="bg-green-100 text-green-700 p-3 rounded mb-4">{{ session('success') }}</div>
    @endif

    <form action="{{ route('parent.profile.update') }}" method="POST">
        @csrf
        <div class="mb-4">
            <label class="block text-sm font-semibold text-slate-700 mb-2">Full Name</label>
            <input type="text" name="name" value="{{ $user->name }}" required
                class="w-full border border-slate-300 rounded-lg px-4 py-3 focus:outline-none focus:border-brand-teal">
        </div>

        <div class="mb-4">
            <label class="block text-sm font-semibold text-slate-700 mb-2">Email Address (Cannot be changed)</label>
            <input type="email" value="{{ $user->email }}" disabled
                class="w-full border border-slate-200 bg-slate-50 rounded-lg px-4 py-3 text-slate-500">
        </div>

        <div class="mb-6">
            <label class="block text-sm font-semibold text-slate-700 mb-2">Phone Number</label>
            <input type="text" name="phone" value="{{ $user->phone }}" required
                class="w-full border border-slate-300 rounded-lg px-4 py-3 focus:outline-none focus:border-brand-teal">
        </div>

        <button type="submit"
            class="w-full bg-brand-teal hover:bg-teal-700 text-white font-bold py-3 rounded-lg transition shadow-md">
            Update Profile
        </button>
    </form>
</div>
@endsection