<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>SecureApp - Enterprise Identity</title>

    <!-- Fonts -->
    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=inter:400,500,600,700&display=swap" rel="stylesheet" />

    <!-- Tailwind CDN -->
    <script src="https://cdn.tailwindcss.com"></script>

    <style>
        body {
            font-family: 'Inter', sans-serif;
        }

        .glass {
            background: rgba(255, 255, 255, 0.8);
            backdrop-filter: blur(12px);
            border: 1px solid rgba(255, 255, 255, 0.5);
        }

        .bg-pattern {
            background-color: #f9fafb;
            background-image: radial-gradient(#e5e7eb 1px, transparent 1px);
            background-size: 20px 20px;
        }
    </style>
</head>

<body class="antialiased bg-pattern text-gray-900">
    <div class="relative min-h-screen flex flex-col items-center justify-center overflow-hidden">
        <!-- Background Decoration -->
        <div class="absolute top-0 left-0 w-full h-full -z-10">
            <div
                class="absolute top-[-10%] left-[-10%] w-[50%] h-[50%] bg-blue-100 rounded-full blur-[120px] opacity-40">
            </div>
            <div
                class="absolute bottom-[-10%] right-[-10%] w-[50%] h-[50%] bg-red-100 rounded-full blur-[120px] opacity-40">
            </div>
        </div>

        <!-- Navbar -->
        <nav class="absolute top-0 w-full max-w-6xl mx-auto px-6 py-8 flex justify-between items-center z-10">
            <div class="flex items-center gap-2">
                <div class="w-10 h-10 bg-red-600 rounded-xl flex items-center justify-center shadow-lg shadow-red-200">
                    <svg class="w-6 h-6 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z" />
                    </svg>
                </div>
                <span class="text-2xl font-black tracking-tighter">SECURE<span class="text-red-600">APP</span></span>
            </div>
            <div class="flex items-center gap-4">
                @auth
                    <a href="{{ url('/dashboard') }}"
                        class="text-xs font-black text-gray-500 hover:text-gray-900 transition uppercase tracking-[0.2em] px-4 py-2">Dashboard</a>
                @else
                    <a href="{{ route('login') }}"
                        class="px-8 py-3 bg-white/80 backdrop-blur-md border border-gray-200 text-gray-900 rounded-full text-xs font-black hover:bg-white hover:shadow-lg transition-all active:scale-95 uppercase tracking-widest relative z-30 shadow-sm">
                        Log In
                    </a>
                    <a href="{{ route('register') }}"
                        class="px-8 py-3 bg-gray-900 text-white rounded-full text-xs font-black hover:bg-black hover:shadow-xl transition-all active:scale-95 uppercase tracking-widest relative z-30 shadow-lg">
                        Get Started
                    </a>
                @endauth
            </div>
        </nav>

        <!-- Hero Section -->
        <div class="relative z-10 max-w-5xl px-6 text-center pt-20">
            <div
                class="inline-flex items-center gap-2 px-3 py-1 mb-8 bg-white border border-gray-200 rounded-full shadow-sm">
                <span class="flex h-2 w-2 rounded-full bg-green-500 animate-pulse"></span>
                <span class="text-[10px] font-black text-gray-400 uppercase tracking-widest leading-none">Laravel 11
                    Security Suite</span>
            </div>

            <h1 class="text-5xl md:text-8xl font-black text-gray-900 mb-6 tracking-tight leading-[0.9] uppercase">
                Enterprise<br />
                <span
                    class="text-transparent bg-clip-text bg-gradient-to-r from-red-600 to-orange-500">Protection</span>
            </h1>

            <p class="text-lg md:text-xl text-gray-500 mb-12 max-w-2xl mx-auto leading-relaxed font-medium">
                A fully functional system featuring Multi-Factor Authentication,
                Role-Based Access Control, and enterprise-grade input sanitization.
            </p>

            <!-- Feature Grid -->
            <div class="grid grid-cols-1 md:grid-cols-3 gap-6 mb-16">
                <div
                    class="glass p-8 rounded-[2rem] text-left shadow-xl hover:translate-y-[-4px] transition duration-300">
                    <div class="w-12 h-12 bg-blue-50 text-blue-600 rounded-2xl flex items-center justify-center mb-6">
                        <svg class="w-7 h-7" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z" />
                        </svg>
                    </div>
                    <h3 class="text-xl font-bold mb-3 uppercase tracking-tighter">MFA Ready</h3>
                    <p class="text-gray-400 leading-relaxed text-xs font-bold uppercase tracking-wide">OTP Challenge &
                        QR Setup</p>
                </div>

                <div
                    class="glass p-8 rounded-[2rem] text-left shadow-xl hover:translate-y-[-4px] transition duration-300 border-red-100 bg-red-50/10">
                    <div class="w-12 h-12 bg-red-50 text-red-600 rounded-2xl flex items-center justify-center mb-6">
                        <svg class="w-7 h-7" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0zm6 3a2 2 0 11-4 0 2 2 0 014 0zM7 10a2 2 0 11-4 0 2 2 0 014 0z" />
                        </svg>
                    </div>
                    <h3 class="text-xl font-bold mb-3 uppercase tracking-tighter">RBAC Enabled</h3>
                    <p class="text-gray-400 leading-relaxed text-xs font-bold uppercase tracking-wide">Admin & User
                        Roles</p>
                </div>

                <div
                    class="glass p-8 rounded-[2rem] text-left shadow-xl hover:translate-y-[-4px] transition duration-300">
                    <div class="w-12 h-12 bg-green-50 text-green-600 rounded-2xl flex items-center justify-center mb-6">
                        <svg class="w-7 h-7" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z" />
                        </svg>
                    </div>
                    <h3 class="text-xl font-bold mb-3 uppercase tracking-tighter">Anti-XSS/SQLi</h3>
                    <p class="text-gray-400 leading-relaxed text-xs font-bold uppercase tracking-wide">Sanitized Inputs
                    </p>
                </div>
            </div>

            <!-- Main Action Buttons -->
            <div class="flex flex-col sm:flex-row gap-4 justify-center items-center">
                @guest
                    <a href="{{ route('register') }}"
                        class="w-full sm:w-auto px-10 py-5 bg-red-600 text-white rounded-2xl font-black text-xl hover:bg-red-700 shadow-2xl shadow-red-300 transition active:scale-95 uppercase tracking-tighter">
                        Initialize Setup
                    </a>
                    <a href="{{ route('login') }}"
                        class="w-full sm:w-auto px-10 py-5 bg-white text-gray-900 border border-gray-200 rounded-2xl font-black text-xl hover:bg-gray-50 shadow-xl transition active:scale-95 uppercase tracking-tighter">
                        Sign In
                    </a>
                @else
                    <a href="{{ url('/dashboard') }}"
                        class="w-full sm:w-auto px-12 py-6 bg-gray-900 text-white rounded-2xl font-black text-xl hover:bg-black shadow-2xl transition active:scale-95 flex items-center gap-3 uppercase tracking-tighter">
                        <span>Return to Workspace</span>
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M13 7l5 5m0 0l-5 5m5-5H6" />
                        </svg>
                    </a>
                @endguest
            </div>
        </div>

        <!-- Footer -->
        <footer class="mt-20 py-8 text-gray-400 text-[10px] font-black uppercase tracking-[0.3em] z-10">
            &copy; {{ date('Y') }} SecureApp &bull; Laravel 11 Compliance &bull; Laboratory Session
        </footer>
    </div>
</body>

</html>
