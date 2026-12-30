<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Vaccination Management System</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <style>
    .bg-brand-teal {
        background-color: #0d9488;
    }

    .bg-brand-dark {
        background-color: #0f172a;
    }

    /* Smooth Scroll */
    html {
        scroll-behavior: smooth;
    }
    </style>
</head>

<body class="bg-slate-50 font-sans">

    <!-- Top Navbar -->
    <nav class="bg-white shadow-sm border-b border-slate-200">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex justify-between h-16 items-center">
                <!-- Logo -->
                <div class="flex items-center gap-2">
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

                <!-- Auth Buttons -->
                <div class="flex items-center space-x-4">
                    <div class="hidden md:flex space-x-6 mr-6">
                        <a href="#about"
                            class="text-sm font-semibold text-slate-600 hover:text-brand-teal transition-colors">About
                            Us</a>
                        <a href="#hospitals"
                            class="text-sm font-semibold text-slate-600 hover:text-brand-teal transition-colors">Hospitals</a>
                        <a href="#contact"
                            class="text-sm font-semibold text-slate-600 hover:text-brand-teal transition-colors">Contact
                            Us</a>
                    </div>

                    @if (Route::has('login'))
                    @auth
                    <a href="{{ url('/dashboard') }}"
                        class="text-sm font-semibold text-brand-teal hover:text-teal-700">Dashboard</a>
                    @else
                    <a href="{{ route('login') }}"
                        class="text-sm font-semibold text-slate-600 hover:text-brand-teal">Log in</a>
                    @if (Route::has('register'))
                    <a href="{{ route('register') }}"
                        class="bg-brand-teal hover:bg-teal-700 text-white px-5 py-2 rounded-lg text-sm font-semibold transition shadow-md">Register</a>
                    @endif
                    @endauth
                    @endif
                </div>
            </div>
        </div>
    </nav>

    <!-- Hero Section -->
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 mt-12">
        <div
            class="bg-brand-dark rounded-3xl p-10 md:p-16 text-white relative overflow-hidden shadow-2xl flex flex-col md:flex-row items-center">
            <div class="relative z-10 md:w-1/2">
                <span
                    class="inline-block py-1 px-3 rounded-full bg-slate-800 text-teal-400 text-xs font-bold tracking-wide uppercase mb-6 border border-slate-700">
                    <span class="inline-block w-2 h-2 rounded-full bg-teal-400 mr-2 animate-pulse"></span> Immunization
                    System Active
                </span>
                <h2 class="text-4xl md:text-5xl font-bold leading-tight mb-6">
                    Timely Vaccination for Every Child's Healthy Tomorrow
                </h2>
                <p class="text-slate-300 text-lg mb-8">
                    Effortlessly schedule vaccination appointments, monitor child immunization timelines, receive timely
                    reminders, and maintain verified digital health records.
                </p>
                <div class="flex space-x-4">
                    <a href="{{ route('register') }}"
                        class="bg-brand-teal hover:bg-teal-500 text-white px-6 py-3 rounded-xl font-semibold transition shadow-lg">Register
                        Child</a>
                    <a href="{{ route('login') }}"
                        class="bg-slate-800 hover:bg-slate-700 text-white border border-slate-600 px-6 py-3 rounded-xl font-semibold transition">Book
                        Appointment</a>
                </div>
            </div>
            <div class="md:w-1/2 flex justify-center mt-10 md:mt-0 relative z-10">
                <div
                    class="w-64 h-64 md:w-80 md:h-80 bg-teal-900 rounded-full flex items-center justify-center shadow-inner border-4 border-slate-800">
                    <svg class="w-32 h-32 text-teal-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z">
                        </path>
                    </svg>
                </div>
            </div>
            <!-- Background Decoration -->
            <div
                class="absolute -right-20 -bottom-20 md:w-[500px] md:h-[500px] bg-teal-900 rounded-full opacity-30 blur-3xl">
            </div>
        </div>
    </div>

    <!-- Features -->
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 mt-16 mb-20">
        <div class="grid grid-cols-1 md:grid-cols-3 gap-8">
            <div
                class="bg-white p-8 rounded-2xl shadow-sm border border-slate-100 hover:shadow-lg hover:-translate-y-1 transition-all duration-300">
                <div class="w-14 h-14 bg-teal-50 rounded-xl flex items-center justify-center text-brand-teal mb-6">
                    <svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4">
                        </path>
                    </svg>
                </div>
                <h3 class="font-bold text-xl mb-3">Authorized Hospitals</h3>
                <p class="text-slate-500">Book appointments at government-approved pediatric facilities and verified
                    immunization centers near you.</p>
            </div>
            <div
                class="bg-white p-8 rounded-2xl shadow-sm border border-slate-100 hover:shadow-lg hover:-translate-y-1 transition-all duration-300">
                <div class="w-14 h-14 bg-orange-50 rounded-xl flex items-center justify-center text-orange-500 mb-6">
                    <svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M15 17h5l-1.405-1.405A2.032 2.032 0 0118 14.158V11a6.002 6.002 0 00-4-5.659V5a2 2 0 10-4 0v.341C7.67 6.165 6 8.388 6 11v3.159c0 .538-.214 1.055-.595 1.436L4 17h5m6 0v1a3 3 0 11-6 0v-1m6 0H9">
                        </path>
                    </svg>
                </div>
                <h3 class="font-bold text-xl mb-3">Automated Reminders</h3>
                <p class="text-slate-500">Track upcoming vaccination due dates dynamically from birth through childhood
                    with smart alerts.</p>
            </div>
            <div
                class="bg-white p-8 rounded-2xl shadow-sm border border-slate-100 hover:shadow-lg hover:-translate-y-1 transition-all duration-300">
                <div class="w-14 h-14 bg-green-50 rounded-xl flex items-center justify-center text-green-600 mb-6">
                    <svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z">
                        </path>
                    </svg>
                </div>
                <h3 class="font-bold text-xl mb-3">Digital Certificates</h3>
                <p class="text-slate-500">Download official, verified immunization completion records instantly for
                    school admissions.</p>
            </div>
        </div>
    </div>

    <!-- About Us Section -->
    <div id="about" class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8 mt-10 mb-16 scroll-mt-24">
        <div class="text-center mb-8">
            <h2 class="text-3xl font-bold text-slate-800">About Vaccination System</h2>
            <div class="w-24 h-1 bg-brand-teal mx-auto mt-4 rounded"></div>
        </div>
        <div
            class="bg-white p-8 rounded-2xl shadow-sm border border-slate-200 hover:shadow-xl hover:-translate-y-1 transition-all duration-300">
            <p class="text-slate-600 mb-4 leading-relaxed">Vaccination Management System is a comprehensive system
                designed to bridge the gap between parents, hospitals, and health administrators. Our mission is to
                ensure that no child misses their crucial immunizations due to manual scheduling errors.</p>
            <p class="text-slate-600 leading-relaxed">By digitizing the vaccination process, we provide parents with an
                easy way to register their children, book appointments at government-approved hospitals, and track their
                complete vaccination history.</p>
        </div>
    </div>

    <!-- Hospitals Section -->
    <div id="hospitals" class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 mt-10 mb-16 scroll-mt-24">
        <div class="text-center mb-8">
            <h2 class="text-3xl font-bold text-slate-800">Our Partner Hospitals</h2>
            <div class="w-24 h-1 bg-brand-teal mx-auto mt-4 rounded"></div>
        </div>
        <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
            <div
                class="bg-white p-6 rounded-2xl shadow-sm border border-slate-200 hover:shadow-xl hover:-translate-y-1 transition-all duration-300">
                <div class="w-12 h-12 bg-slate-50 rounded-lg flex items-center justify-center text-slate-400 mb-4">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4">
                        </path>
                    </svg>
                </div>
                <h3 class="text-xl font-bold text-slate-800 mb-2">City Care Hospital</h3>
                <p class="text-sm text-slate-500 mb-1"><strong>City:</strong> Lahore</p>
                <p class="text-sm text-slate-500"><strong>Contact:</strong> +92 300 1234567</p>
            </div>
            <div
                class="bg-white p-6 rounded-2xl shadow-sm border border-slate-200 hover:shadow-xl hover:-translate-y-1 transition-all duration-300">
                <div class="w-12 h-12 bg-slate-50 rounded-lg flex items-center justify-center text-slate-400 mb-4">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4">
                        </path>
                    </svg>
                </div>
                <h3 class="text-xl font-bold text-slate-800 mb-2">Children Health Clinic</h3>
                <p class="text-sm text-slate-500 mb-1"><strong>City:</strong> Karachi</p>
                <p class="text-sm text-slate-500"><strong>Contact:</strong> +92 321 7654321</p>
            </div>
            <div
                class="bg-white p-6 rounded-2xl shadow-sm border border-slate-200 hover:shadow-xl hover:-translate-y-1 transition-all duration-300">
                <div class="w-12 h-12 bg-slate-50 rounded-lg flex items-center justify-center text-slate-400 mb-4">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4">
                        </path>
                    </svg>
                </div>
                <h3 class="text-xl font-bold text-slate-800 mb-2">Islamabad Family Hospital</h3>
                <p class="text-sm text-slate-500 mb-1"><strong>City:</strong> Islamabad</p>
                <p class="text-sm text-slate-500"><strong>Contact:</strong> +92 333 9876543</p>
            </div>
        </div>
    </div>

    <!-- Contact Us Section -->
    <div id="contact" class="max-w-3xl mx-auto px-4 sm:px-6 lg:px-8 mt-10 mb-20 scroll-mt-24">
        <div class="text-center mb-8">
            <h2 class="text-3xl font-bold text-slate-800">Contact Us</h2>
            <div class="w-24 h-1 bg-brand-teal mx-auto mt-4 rounded"></div>
            <p class="text-slate-500 mt-4">Have any questions? We'd love to hear from you.</p>
        </div>

        <div class="bg-white p-8 rounded-2xl shadow-sm border border-slate-200">
            <!-- Success Message -->
            @if(session('success'))
            <div id="successMessage"
                class="bg-green-100 border-l-4 border-green-500 text-green-700 p-4 mb-6 rounded-r-lg shadow-sm">
                <p class="font-bold">Success!</p>
                <p class="text-sm">{{ session('success') }}</p>
            </div>
            @endif

            <!-- Error Message -->
            @if(session('error'))
            <div class="bg-red-100 border-l-4 border-red-500 text-red-700 p-4 mb-6 rounded-r-lg">
                <p class="font-bold">Error!</p>
                <p class="text-sm">{{ session('error') }}</p>
            </div>
            @endif

            <form action="{{ route('contact.store') }}" method="POST" id="contactForm">
                @csrf
                <div class="grid grid-cols-1 md:grid-cols-2 gap-6 mb-4">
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
                    class="w-full bg-brand-teal hover:bg-teal-700 text-white font-bold py-3 rounded-lg transition">Send
                    Message</button>
            </form>
        </div>
    </div>

    <!-- Footer -->
    <footer class="bg-brand-dark text-slate-400 py-8 text-center mt-auto">
        <p>&copy; 2026 Vaccination Management System. All rights reserved.</p>
    </footer>

    <!-- JavaScript to Scroll to Contact Section after Form Submit -->
    <script>
    window.onload = function() {
        // Agar success message mojood hai, toh page ko sirf uski taraf scroll karein (upar nahi)
        var successMsg = document.getElementById('successMessage');
        if (successMsg) {
            successMsg.scrollIntoView({
                behavior: 'smooth',
                block: 'center'
            });
        }
    };
    </script>

</body>

</html>