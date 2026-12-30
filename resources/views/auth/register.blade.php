<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Register - Vaccination Management System</title>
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
    <div class="w-full md:w-1/2 flex items-center justify-center p-8 overflow-y-auto">
        <div class="w-full max-w-md py-10">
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

            <h2 class="text-3xl font-bold text-brand-dark mb-2">Create an Account</h2>
            <p class="text-slate-500 mb-8">Join Vaccination System to manage your child's vaccinations.</p>

            <!-- Error Messages Display (YE NAYA HAI) -->
            @if ($errors->any())
            <div class="bg-red-100 border-l-4 border-red-500 text-red-700 p-4 mb-6 rounded-r-lg">
                <p class="font-bold">Please fix the following errors:</p>
                <ul class="list-disc ml-5 mt-2 text-sm">
                    @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
            @endif

            <form method="POST" action="{{ route('register') }}">
                @csrf

                <div class="mb-4">
                    <label class="block text-sm font-semibold text-slate-700 mb-2">Register As</label>
                    <select name="role" required
                        class="w-full border border-slate-300 rounded-lg px-4 py-3 focus:outline-none focus:border-brand-teal focus:ring-1 focus:ring-brand-teal bg-white appearance-none">
                        <option value="" disabled selected>Select Account Type</option>
                        <option value="parent" {{ old('role') == 'parent' ? 'selected' : '' }}>Parent</option>
                        <option value="hospital" {{ old('role') == 'hospital' ? 'selected' : '' }}>Hospital</option>
                    </select>
                </div>

                <div class="mb-4">
                    <label for="name" class="block text-sm font-semibold text-slate-700 mb-2">Full Name / Hospital
                        Name</label>
                    <input id="name" type="text" name="name" value="{{ old('name') }}" required autofocus
                        autocomplete="name"
                        class="w-full border border-slate-300 rounded-lg px-4 py-3 focus:outline-none focus:border-brand-teal focus:ring-1 focus:ring-brand-teal">
                </div>

                <div class="mb-4">
                    <label for="phone" class="block text-sm font-semibold text-slate-700 mb-2">Phone Number</label>
                    <input id="phone" type="text" name="phone" value="{{ old('phone') }}" required
                        class="w-full border border-slate-300 rounded-lg px-4 py-3 focus:outline-none focus:border-brand-teal focus:ring-1 focus:ring-brand-teal">
                </div>

                <div class="mb-4">
                    <label for="email" class="block text-sm font-semibold text-slate-700 mb-2">Email Address</label>
                    <input id="email" type="email" name="email" value="{{ old('email') }}" required
                        autocomplete="username"
                        class="w-full border border-slate-300 rounded-lg px-4 py-3 focus:outline-none focus:border-brand-teal focus:ring-1 focus:ring-brand-teal">
                </div>

                <div class="mb-4">
                    <label for="password" class="block text-sm font-semibold text-slate-700 mb-2">Password</label>
                    <div class="relative">
                        <input id="password" type="password" name="password" required autocomplete="new-password"
                            class="w-full border border-slate-300 rounded-lg px-4 py-3 pr-10 focus:outline-none focus:border-brand-teal focus:ring-1 focus:ring-brand-teal">
                        <button type="button" onclick="togglePassword('password', 'eyeIcon1')"
                            class="absolute inset-y-0 right-0 pr-3 flex items-center text-slate-400 hover:text-slate-600 focus:outline-none">
                            <svg id="eyeIcon1" class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"></path>
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z">
                                </path>
                            </svg>
                        </button>
                    </div>
                </div>

                <div class="mb-6">
                    <label for="password_confirmation" class="block text-sm font-semibold text-slate-700 mb-2">Confirm
                        Password</label>
                    <div class="relative">
                        <input id="password_confirmation" type="password" name="password_confirmation" required
                            autocomplete="new-password"
                            class="w-full border border-slate-300 rounded-lg px-4 py-3 pr-10 focus:outline-none focus:border-brand-teal focus:ring-1 focus:ring-brand-teal">
                        <button type="button" onclick="togglePassword('password_confirmation', 'eyeIcon2')"
                            class="absolute inset-y-0 right-0 pr-3 flex items-center text-slate-400 hover:text-slate-600 focus:outline-none">
                            <svg id="eyeIcon2" class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"></path>
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z">
                                </path>
                            </svg>
                        </button>
                    </div>
                </div>

                <button type="submit"
                    class="w-full bg-brand-teal hover:bg-teal-700 text-white font-bold py-3 rounded-lg transition duration-200">
                    Register Account
                </button>

                <p class="text-center text-sm text-slate-600 mt-6">
                    Already have an account?
                    <a href="{{ route('login') }}" class="text-brand-teal font-bold hover:underline">Log in here</a>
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
    function togglePassword(inputId, iconId) {
        var passwordInput = document.getElementById(inputId);
        var eyeIcon = document.getElementById(iconId);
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