@extends('layouts.parent')

@section('content')
<!-- Custom Dropdown Script -->
<script src="https://unpkg.com/@headlessui/vue@latest/dist/headlessui.umd.min.js"></script>
<script src="https://unpkg.com/vue@3/dist/vue.global.js"></script>

<div class="max-w-2xl mx-auto mt-6 bg-white p-8 rounded-2xl shadow-sm border border-slate-200">
    <div class="flex items-center gap-3 mb-6">
        <a href="{{ route('parent.children') }}" class="text-slate-500 hover:text-brand-teal transition">
            <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18">
                </path>
            </svg>
        </a>
        <h2 class="text-2xl font-bold text-slate-800">Register Child Profile</h2>
    </div>

    <form action="{{ route('parent.child.store') }}" method="POST">
        @csrf

        <div class="mb-5">
            <label class="block text-sm font-semibold text-slate-700 mb-2">Child Full Name</label>
            <input type="text" name="name" placeholder="e.g. Muhammad Ali" required
                class="w-full border border-slate-300 rounded-lg px-4 py-3 focus:outline-none focus:border-brand-teal focus:ring-1 focus:ring-brand-teal">
            @error('name') <span class="text-red-500 text-xs">{{ $message }}</span> @enderror
        </div>

        <div class="mb-5">
            <label class="block text-sm font-semibold text-slate-700 mb-2">Date of Birth</label>
            <input type="date" name="dob" required
                class="w-full border border-slate-300 rounded-lg px-4 py-3 focus:outline-none focus:border-brand-teal text-slate-600">
            @error('dob') <span class="text-red-500 text-xs">{{ $message }}</span> @enderror
        </div>

        <div class="grid grid-cols-2 gap-4 mb-6">
            <!-- Gender Dropdown (Simple) -->
            <div>
                <label class="block text-sm font-semibold text-slate-700 mb-2">Gender</label>
                <select name="gender" required
                    class="w-full border border-slate-300 rounded-lg px-4 py-3 focus:outline-none focus:border-brand-teal bg-white text-slate-700">
                    <option value="Male">Male</option>
                    <option value="Female">Female</option>
                </select>
            </div>

            <!-- Blood Group Dropdown (Custom JS) -->
            <div>
                <label class="block text-sm font-semibold text-slate-700 mb-2">Blood Group</label>
                <div class="relative">
                    <input type="hidden" name="blood_group" id="bloodGroupInput" value="A+">
                    <button type="button" onclick="toggleDropdown()"
                        class="w-full border border-slate-300 rounded-lg px-4 py-3 text-left bg-white text-slate-700 flex justify-between items-center focus:outline-none focus:border-brand-teal">
                        <span id="selectedBloodGroup">A+</span>
                        <svg class="w-4 h-4 text-slate-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7">
                            </path>
                        </svg>
                    </button>

                    <!-- Dropdown List -->
                    <div id="bloodGroupDropdown"
                        class="hidden absolute z-50 w-full mt-1 bg-white border border-slate-200 rounded-lg shadow-lg max-h-60 overflow-y-auto">
                        <div onclick="selectBloodGroup('A+')" class="px-4 py-2 hover:bg-slate-100 cursor-pointer">A+
                        </div>
                        <div onclick="selectBloodGroup('A-')" class="px-4 py-2 hover:bg-slate-100 cursor-pointer">A-
                        </div>
                        <div onclick="selectBloodGroup('B+')" class="px-4 py-2 hover:bg-slate-100 cursor-pointer">B+
                        </div>
                        <div onclick="selectBloodGroup('B-')" class="px-4 py-2 hover:bg-slate-100 cursor-pointer">B-
                        </div>
                        <div onclick="selectBloodGroup('O+')" class="px-4 py-2 hover:bg-slate-100 cursor-pointer">O+
                        </div>
                        <div onclick="selectBloodGroup('O-')" class="px-4 py-2 hover:bg-slate-100 cursor-pointer">O-
                        </div>
                        <div onclick="selectBloodGroup('AB+')" class="px-4 py-2 hover:bg-slate-100 cursor-pointer">AB+
                        </div>
                        <div onclick="selectBloodGroup('AB-')" class="px-4 py-2 hover:bg-slate-100 cursor-pointer">AB-
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <button type="submit"
            class="w-full bg-brand-teal hover:bg-teal-700 text-white font-bold py-3 rounded-lg transition duration-200 shadow-md">
            Save Child Profile
        </button>
    </form>
</div>

<script>
function toggleDropdown() {
    const dropdown = document.getElementById('bloodGroupDropdown');
    dropdown.classList.toggle('hidden');
}

function selectBloodGroup(value) {
    document.getElementById('selectedBloodGroup').innerText = value;
    document.getElementById('bloodGroupInput').value = value;
    document.getElementById('bloodGroupDropdown').classList.add('hidden');
}

// Close dropdown if clicked outside
window.onclick = function(event) {
    if (!event.target.closest('.relative')) {
        document.getElementById('bloodGroupDropdown').classList.add('hidden');
    }
}
</script>
@endsection