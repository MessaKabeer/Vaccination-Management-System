<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Vaccination Management System - Admin</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <style>
    .bg-brand-teal { background-color: #0d9488; }
    .text-brand-teal { color: #0d9488; }
    </style>
</head>

<body class="bg-slate-50 font-sans h-screen flex overflow-hidden">

    <!-- SIDEBAR -->
    <aside class="w-64 bg-white border-r border-slate-200 flex flex-col justify-between hidden md:flex">
        <div>
            <!-- Logo -->
            <div class="h-16 flex items-center px-6 border-b border-slate-100">
                <div class="flex items-center gap-2">
                    <div class="bg-brand-teal p-1.5 rounded-lg text-white">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19.428 15.428a2 2 0 00-1.022-.547l-2.387-.477a6 6 0 00-3.86.517l-.318.158a6 6 0 01-3.86.517L6.05 15.21a2 2 0 00-1.806.547M8 4h8l-1 1v5.172a2 2 0 00.586 1.414l5 5c1.26 1.26.367 3.414-1.415 3.414H4.828c-1.782 0-2.674-2.154-1.414-3.414l5-5A2 2 0 009 10.172V5L8 4z"></path></svg>
                    </div>
                    <span class="text-lg font-bold text-slate-800">Vaccination</span>
                </div>
            </div>

            <!-- Profile Info -->
            <div class="p-6 border-b border-slate-100">
                <div class="flex items-center gap-3">
                    <div class="w-10 h-10 rounded-full bg-blue-100 flex items-center justify-center text-blue-600 font-bold text-lg border-2 border-white shadow-sm">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"></path></svg>
                    </div>
                    <div class="overflow-hidden">
                        <p class="font-bold text-sm text-slate-800 truncate">Admin Account</p>
                        <p class="text-xs text-slate-500 truncate">{{ Auth::user()->email }}</p>
                    </div>
                </div>
            </div>

            <!-- Menu Links -->
            <nav class="p-4 space-y-1">
                <a href="{{ route('admin.dashboard') }}" class="flex items-center gap-3 px-4 py-2.5 rounded-lg font-semibold text-sm transition {{ request()->routeIs('admin.dashboard') ? 'bg-brand-teal text-white shadow-md' : 'text-slate-600 hover:bg-slate-50 hover:text-brand-teal' }}">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6"></path></svg>
                    Dashboard
                </a>
                <a href="{{ route('admin.hospitals') }}" class="flex items-center gap-3 px-4 py-2.5 rounded-lg font-semibold text-sm transition {{ request()->routeIs('admin.hospitals') ? 'bg-brand-teal text-white shadow-md' : 'text-slate-600 hover:bg-slate-50 hover:text-brand-teal' }}">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4"></path></svg>
                    Manage Hospitals
                </a>
                <a href="{{ route('admin.vaccines') }}" class="flex items-center gap-3 px-4 py-2.5 rounded-lg font-semibold text-sm transition {{ request()->routeIs('admin.vaccines') ? 'bg-brand-teal text-white shadow-md' : 'text-slate-600 hover:bg-slate-50 hover:text-brand-teal' }}">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2m-3 7h3m-3 4h3m-6-4h.01M9 16h.01"></path></svg>
                    Manage Vaccines
                </a>
                <a href="{{ route('admin.requests') }}" class="flex items-center gap-3 px-4 py-2.5 rounded-lg font-semibold text-sm transition {{ request()->routeIs('admin.requests') ? 'bg-brand-teal text-white shadow-md' : 'text-slate-600 hover:bg-slate-50 hover:text-brand-teal' }}">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2m-3 7h3m-3 4h3m-6-4h.01M9 16h.01"></path></svg>
                    Parent Requests
                </a>
                <a href="{{ route('admin.children') }}" class="flex items-center gap-3 px-4 py-2.5 rounded-lg font-semibold text-sm transition {{ request()->routeIs('admin.children') ? 'bg-brand-teal text-white shadow-md' : 'text-slate-600 hover:bg-slate-50 hover:text-brand-teal' }}">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197M13 7a4 4 0 11-8 0 4 4 0 018 0z"></path></svg>
                    All Children
                </a>
                <a href="{{ route('admin.bookings') }}" class="flex items-center gap-3 px-4 py-2.5 rounded-lg font-semibold text-sm transition {{ request()->routeIs('admin.bookings') ? 'bg-brand-teal text-white shadow-md' : 'text-slate-600 hover:bg-slate-50 hover:text-brand-teal' }}">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"></path></svg>
                    All Bookings
                </a>
                <a href="{{ route('admin.dates') }}" class="flex items-center gap-3 px-4 py-2.5 rounded-lg font-semibold text-sm transition {{ request()->routeIs('admin.dates') ? 'bg-brand-teal text-white shadow-md' : 'text-slate-600 hover:bg-slate-50 hover:text-brand-teal' }}">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"></path></svg>
                    Vaccination Dates
                </a>
                <a href="{{ route('admin.reports') }}" class="flex items-center gap-3 px-4 py-2.5 rounded-lg font-semibold text-sm transition {{ request()->routeIs('admin.reports') ? 'bg-brand-teal text-white shadow-md' : 'text-slate-600 hover:bg-slate-50 hover:text-brand-teal' }}">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 17v-2m3 2v-4m3 4v-6m2 10H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"></path></svg>
                    Vaccination Reports
                </a>
                <a href="{{ route('admin.messages') }}" class="flex items-center gap-3 px-4 py-2.5 rounded-lg font-semibold text-sm transition {{ request()->routeIs('admin.messages') ? 'bg-brand-teal text-white shadow-md' : 'text-slate-600 hover:bg-slate-50 hover:text-brand-teal' }}">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"></path></svg>
                    Contact Messages
                </a>
            </nav>
        </div>

        <!-- Logout -->
        <div class="p-4 border-t border-slate-100">
            <form method="POST" action="{{ route('logout') }}">
                @csrf
                <button type="submit" class="flex items-center gap-3 px-4 py-2.5 text-red-600 hover:bg-red-50 rounded-lg font-semibold text-sm w-full transition">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1"></path></svg>
                    Logout
                </button>
            </form>
        </div>
    </aside>

    <!-- MAIN CONTENT (Right Side) -->
    <div class="flex-1 flex flex-col overflow-y-auto">
        <main class="p-6 md:p-8 max-w-7xl w-full mx-auto">
            @yield('content')
        </main>
    </div>

</body>

</html>