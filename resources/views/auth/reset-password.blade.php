<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Reset Password - Vaccination Management System</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <style>
        .bg-brand-teal { background-color: #0d9488; }
        .bg-brand-dark { background-color: #0f172a; }
    </style>
</head>
<body class="bg-slate-50 font-sans h-screen flex">

    <!-- Left Side: Form -->
    <div class="w-full md:w-1/2 flex items-center justify-center p-8">
        <div class="w-full max-w-md">
            <!-- Logo -->
            <div class="flex items-center gap-2 mb-8">
                <div class="bg-brand-teal p-2 rounded-lg text-white">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19.428 15.428a2 2 0 00-1.022-.547l-2.387-.477a6 6 0 00-3.86.517l-.318.158a6 6 0 01-3.86.517L6.05 15.21a2 2 0 00-1.806.547M8 4h8l-1 1v5.172a2 2 0 00.586 1.414l5 5c1.26 1.26.367 3.414-1.415 3.414H4.828c-1.782 0-2.674-2.154-1.414-3.414l5-5A2 2 0 009 10.172V5L8 4z"></path></svg>
                </div>
                <div>
                    <h1 class="text-xl font-bold text-slate-800">Vaccination System</h1>
                    <p class="text-xs text-slate-500">Management Portal</p>
                </div>
            </div>

            <h2 class="text-3xl font-bold text-brand-dark mb-2">Reset Your Password</h2>
            <p class="text-slate-500 mb-8">Enter your new password below.</p>

            <form method="POST" action="{{ route('password.store') }}">
                @csrf
                <input type="hidden" name="token" value="{{ $request->route('token') }}">

                <div class="mb-4">
                    <label for="email" class="block text-sm font-semibold text-slate-700 mb-2">Email Address</label>
                    <input id="email" type="email" name="email" value="{{ old('email', $request->email) }}" required readonly
                           class="w-full border border-slate-200 bg-slate-50 rounded-lg px-4 py-3 text-slate-500">
                    @error('email')
                        <span class="text-red-500 text-sm mt-1">{{ $message }}</span>
                    @enderror
                </div>

                <div class="mb-4">
                    <label for="password" class="block text-sm font-semibold text-slate-700 mb-2">New Password</label>
                    <input id="password" type="password" name="password" required
                           class="w-full border border-slate-300 rounded-lg px-4 py-3 focus:outline-none focus:border-brand-teal focus:ring-1 focus:ring-brand-teal">
                    @error('password')
                        <span class="text-red-500 text-sm mt-1">{{ $message }}</span>
                    @enderror
                </div>

                <div class="mb-6">
                    <label for="password_confirmation" class="block text-sm font-semibold text-slate-700 mb-2">Confirm New Password</label>
                    <input id="password_confirmation" type="password" name="password_confirmation" required
                           class="w-full border border-slate-300 rounded-lg px-4 py-3 focus:outline-none focus:border-brand-teal focus:ring-1 focus:ring-brand-teal">
                    @error('password_confirmation')
                        <span class="text-red-500 text-sm mt-1">{{ $message }}</span>
                    @enderror
                </div>

                <button type="submit" class="w-full bg-brand-teal hover:bg-teal-700 text-white font-bold py-3 rounded-lg transition duration-200">
                    Reset Password
                </button>
            </form>
        </div>
    </div>

    <!-- Right Side: Branding -->
    <div class="hidden md:flex w-1/2 bg-brand-dark items-center justify-center p-12 relative overflow-hidden">
        <div class="relative z-10 text-center">
            <div class="w-32 h-32 mx-auto bg-teal-900 rounded-full flex items-center justify-center mb-8 border-4 border-slate-800 shadow-2xl">
                <svg class="w-16 h-16 text-teal-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z"></path></svg>
            </div>
            <h2 class="text-3xl font-bold text-white mb-4">Care Without Missed Moments</h2>
            <p class="text-slate-400 text-lg">Every dose, every child, right on time. A connected vaccination journey for families, hospitals, and health administrators.</p>
        </div>
        <div class="absolute -right-20 -bottom-20 w-96 h-96 bg-teal-900 rounded-full opacity-30 blur-3xl"></div>
        <div class="absolute -left-20 -top-20 w-96 h-96 bg-teal-900 rounded-full opacity-30 blur-3xl"></div>
    </div>

</body>
</html>