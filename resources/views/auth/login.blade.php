<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Log In - Vaccination Management System</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <style>
    .bg-brand-teal {
        background-color: #0d9488;
    }

    .bg-brand-dark {
        background-color: #0f172a;
    }
    </style>
</head>

<body class="bg-slate-50 font-sans h-screen flex">

    <!-- Left Side: Form -->
    <div class="w-full md:w-1/2 flex items-center justify-center p-8">
        <div class="w-full max-w-md">
            <!-- Logo -->
            <div class="flex items-center gap-2 mb-8">
                <div class="bg-brand-teal p-2 rounded-lg text-white">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M19.428 15.428a2 2 0 00-1.022-.547l-2.387-.477a6 6 0 00-3.86.517l-.318.158a6 6 0 01-3.86.517L6.05 15.21a2 2 0 00-1.806.547M8 4h8l-1 1v5.172a2 2 0 00.586 1.414l5 5c1.26 1.26.367 3.414-1.415 3.414H4.828c-1.782 0-2.674-2.154-1.414-3.414l5-5A2 2 0 009 10.172V5L8 4z">
                        </path>
                    </svg>
                </div>
                <div>
                    <h1 class="text-xl font-bold text-slate-800">Vaccination System</h1>
                    <p class="text-xs text-slate-500">Management Portal</p>
                </div>
            </div>

            <h2 class="text-3xl font-bold text-brand-dark mb-2">Welcome Back</h2>
            <p class="text-slate-500 mb-8">Please sign in to your account.</p>

            @if (session('status'))
            <div class="mb-4 font-medium text-sm text-green-600">
                {{ session('status') }}
            </div>
            @endif

            <form method="POST" action="{{ route('login') }}">
                @csrf

                <div class="mb-4">
                    <label for="email" class="block text-sm font-semibold text-slate-700 mb-2">Email Address</label>
                    <input id="email" type="email" name="email" value="{{ old('email') }}" required autofocus
                        autocomplete="username"
                        class="w-full border border-slate-300 rounded-lg px-4 py-3 focus:outline-none focus:border-brand-teal focus:ring-1 focus:ring-brand-teal">
                    @error('email')
                    <span class="text-red-500 text-sm mt-1">{{ $message }}</span>
                    @enderror
                </div>

                <div class="mb-4">
                    <label for="password" class="block text-sm font-semibold text-slate-700 mb-2">Password</label>
                    <div class="relative">
                        <input id="password" type="password" name="password" required autocomplete="current-password"
                            class="w-full border border-slate-300 rounded-lg px-4 py-3 pr-10 focus:outline-none focus:border-brand-teal focus:ring-1 focus:ring-brand-teal">
                        <!-- Eye Icon -->
                        <button type="button" onclick="togglePassword()"
                            class="absolute inset-y-0 right-0 pr-3 flex items-center text-slate-400 hover:text-slate-600 focus:outline-none">
                            <svg id="eyeIcon" class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"></path>
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z">
                                </path>
                            </svg>
                        </button>
                    </div>
                    @error('password')
                    <span class="text-red-500 text-sm mt-1">{{ $message }}</span>
                    @enderror
                </div>

                <div class="flex items-center justify-between mb-6">
                    <label for="remember_me" class="inline-flex items-center">
                        <input id="remember_me" type="checkbox" name="remember"
                            class="rounded border-slate-300 text-brand-teal shadow-sm focus:ring-brand-teal">
                        <span class="ml-2 text-sm text-slate-600">Remember me</span>
                    </label>
                    @if (Route::has('password.request'))
                    <a class="text-sm text-slate-600 hover:text-brand-teal underline"
                        href="{{ route('password.request') }}">
                        Forgot your password?
                    </a>
                    @endif
                </div>

                <button type="submit"
                    class="w-full bg-brand-teal hover:bg-teal-700 text-white font-bold py-3 rounded-lg transition duration-200">
                    Log In
                </button>

                <p class="text-center text-sm text-slate-600 mt-6">
                    Don't have an account?
                    <a href="{{ route('register') }}" class="text-brand-teal font-bold hover:underline">Register
                        here</a>
                </p>
            </form>
        </div>
    </div>

    <!-- Right Side: Branding -->
    <div class="hidden md:flex w-1/2 bg-brand-dark items-center justify-center p-12 relative overflow-hidden">
        <div class="relative z-10 text-center">
            <div
                class="w-32 h-32 mx-auto bg-teal-900 rounded-full flex items-center justify-center mb-8 border-4 border-slate-800 shadow-2xl">
                <svg class="w-16 h-16 text-teal-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                        d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z">
                    </path>
                </svg>
            </div>
            <h2 class="text-3xl font-bold text-white mb-4">Care Without Missed Moments</h2>
            <p class="text-slate-400 text-lg">Every dose, every child, right on time. A connected vaccination journey
                for families, hospitals, and health administrators.</p>
        </div>
        <div class="absolute -right-20 -bottom-20 w-96 h-96 bg-teal-900 rounded-full opacity-30 blur-3xl"></div>
        <div class="absolute -left-20 -top-20 w-96 h-96 bg-teal-900 rounded-full opacity-30 blur-3xl"></div>
    </div>

    <!-- JavaScript for Password Toggle -->
    <script>
    function togglePassword() {
        var passwordInput = document.getElementById("password");
        var eyeIcon = document.getElementById("eyeIcon");
        if (passwordInput.type === "password") {
            passwordInput.type = "text";
            eyeIcon.innerHTML =
                '<path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13.875 18.825A10.05 10.05 0 0112 19c-4.478 0-8.268-2.943-9.543-7a9.97 9.97 0 011.563-3.029m5.858.908a3 3 0 114.243 4.243M9.878 9.878l4.242 4.242M9.88 9.88l-3.29-3.29m7.532 7.532l3.29 3.29M3 3l3.59 3.59m0 0A9.953 9.953 0 0112 5c4.478 0 8.268 2.943 9.543 7a10.025 10.025 0 01-4.132 5.411m0 0L21 21"></path>';
        } else {
            passwordInput.type = "password";
            eyeIcon.innerHTML =
                '<path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"></path><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"></path>';
        }
    }
    </script>
</body>

</html>