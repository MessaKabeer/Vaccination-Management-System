<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <title>Contact Us - HealthGuard</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <style>
    .bg-brand-teal {
        background-color: #0d9488;
    }

    .text-brand-teal {
        color: #0d9488;
    }
    </style>
</head>

<body class="bg-slate-50 font-sans">
    <!-- Navbar -->
    <nav class="bg-white shadow-sm border-b border-slate-200">
        <div class="max-w-7xl mx-auto px-4 h-16 flex justify-between items-center">
            <a href="/" class="flex items-center gap-2">
                <div class="bg-brand-teal p-2 rounded-lg text-white">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M19.428 15.428a2 2 0 00-1.022-.547l-2.387-.477a6 6 0 00-3.86.517l-.318.158a6 6 0 01-3.86.517L6.05 15.21a2 2 0 00-1.806.547M8 4h8l-1 1v5.172a2 2 0 00.586 1.414l5 5c1.26 1.26.367 3.414-1.415 3.414H4.828c-1.782 0-2.674-2.154-1.414-3.414l5-5A2 2 0 009 10.172V5L8 4z">
                        </path>
                    </svg>
                </div>
                <span class="text-xl font-bold text-slate-800">HealthGuard</span>
            </a>
            <div class="hidden md:flex space-x-6 mr-6">
                <a href="{{ route('about') }}"
                    class="text-sm font-semibold text-slate-600 hover:text-brand-teal transition">About Us</a>
                <a href="{{ route('public.hospitals') }}"
                    class="text-sm font-semibold text-slate-600 hover:text-brand-teal transition">Hospitals</a>
                <a href="{{ route('contact') }}"
                    class="text-sm font-semibold text-brand-teal border-b-2 border-brand-teal pb-1">Contact Us</a>
            </div>
            <div class="flex items-center space-x-4">
                <a href="{{ route('login') }}" class="text-sm font-semibold text-slate-600 hover:text-brand-teal">Log
                    in</a>
                <a href="{{ route('register') }}"
                    class="bg-brand-teal hover:bg-teal-700 text-white px-5 py-2 rounded-lg text-sm font-semibold transition shadow-md">Register</a>
            </div>
        </div>
    </nav>

    <!-- Content -->
    <div class="max-w-3xl mx-auto mt-16 bg-white p-10 rounded-2xl shadow-sm border border-slate-200">
        <h1 class="text-3xl font-bold text-slate-800 mb-2">Contact Us</h1>
        <p class="text-slate-500 mb-8">Have any questions? We'd love to hear from you.</p>

        @if(session('success'))
        <div class="bg-green-100 text-green-700 p-3 rounded mb-4">{{ session('success') }}</div>
        @endif

        <form action="{{ route('contact.store') }}" method="POST">
            @csrf
            <div class="grid grid-cols-2 gap-6 mb-4">
                <div>
                    <label class="block text-sm font-semibold text-slate-700 mb-2">Your Name</label>
                    <input type="text" name="name" required
                        class="w-full border border-slate-300 rounded-lg px-4 py-2 focus:outline-none focus:border-brand-teal">
                </div>
                <div>
                    <label class="block text-sm font-semibold text-slate-700 mb-2">Your Email</label>
                    <input type="email" name="email" required
                        class="w-full border border-slate-300 rounded-lg px-4 py-2 focus:outline-none focus:border-brand-teal">
                </div>
            </div>
            <div class="mb-6">
                <label class="block text-sm font-semibold text-slate-700 mb-2">Your Message</label>
                <textarea name="message" rows="4" required
                    class="w-full border border-slate-300 rounded-lg px-4 py-2 focus:outline-none focus:border-brand-teal"></textarea>
            </div>
            <button type="submit"
                class="bg-brand-teal hover:bg-teal-700 text-white font-bold py-2 px-6 rounded-lg transition">Send
                Message</button>
        </form>
    </div>
</body>

</html>