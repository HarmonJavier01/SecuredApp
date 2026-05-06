<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard - SecureApp</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-50 text-gray-900 min-h-screen">
    <!-- Navbar -->
    <nav class="bg-white border-b border-gray-100 px-6 py-4 flex justify-between items-center shadow-sm">
        <div class="flex items-center gap-2">
            <div class="w-8 h-8 bg-red-600 rounded-lg flex items-center justify-center">
                <svg class="w-5 h-5 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z"/></svg>
            </div>
            <span class="text-xl font-black tracking-tighter uppercase">Secure<span class="text-red-600">App</span></span>
        </div>
        <div class="flex items-center gap-6">
            <span class="text-sm font-bold text-gray-500">Welcome, {{ Auth::user()->name }}</span>
            <form action="{{ route('logout') }}" method="POST">
                @csrf
                <button type="submit" class="text-xs font-bold uppercase tracking-widest text-red-600 hover:text-red-700 transition">Logout</button>
            </form>
        </div>
    </nav>

    <main class="max-w-4xl mx-auto py-12 px-6">
        <div class="mb-10">
            <h1 class="text-4xl font-black tracking-tight mb-2 uppercase">Your <span class="text-red-600">Dashboard</span></h1>
            <p class="text-gray-500 font-medium">Manage your account and security settings.</p>
        </div>

        @if(session('status'))
            <div class="mb-8 p-4 bg-green-50 text-green-700 text-sm font-bold rounded-2xl border border-green-100">
                {{ session('status') }}
            </div>
        @endif

        <div class="grid grid-cols-1 md:grid-cols-2 gap-8">
            <!-- Account Info -->
            <div class="bg-white p-8 rounded-[2rem] shadow-xl border border-gray-100">
                <h3 class="text-xl font-bold mb-6">Account Overview</h3>
                <div class="space-y-4">
                    <div class="flex justify-between items-center py-3 border-b border-gray-50">
                        <span class="text-sm text-gray-400 font-bold uppercase tracking-widest">Role</span>
                        <span class="px-3 py-1 bg-red-50 text-red-600 rounded-full text-xs font-black uppercase">{{ Auth::user()->role }}</span>
                    </div>
                    <div class="flex justify-between items-center py-3">
                        <span class="text-sm text-gray-400 font-bold uppercase tracking-widest">Email</span>
                        <span class="text-sm font-bold">{{ Auth::user()->email }}</span>
                    </div>
                </div>
            </div>

            <!-- Security Info -->
            <div class="bg-white p-8 rounded-[2rem] shadow-xl border border-gray-100">
                <h3 class="text-xl font-bold mb-6">Security Settings</h3>
                <div class="flex items-center justify-between p-4 rounded-2xl {{ Auth::user()->two_factor_enabled ? 'bg-green-50' : 'bg-gray-50' }}">
                    <div class="flex items-center gap-4">
                        <div class="w-10 h-10 {{ Auth::user()->two_factor_enabled ? 'bg-green-600' : 'bg-gray-400' }} rounded-xl flex items-center justify-center">
                            <svg class="w-6 h-6 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z"/></svg>
                        </div>
                        <div>
                            <p class="text-sm font-black uppercase tracking-widest leading-none {{ Auth::user()->two_factor_enabled ? 'text-green-700' : 'text-gray-500' }}">2-Step Verification</p>
                            <p class="text-xs font-medium text-gray-400 mt-1">{{ Auth::user()->two_factor_enabled ? 'Active' : 'Inactive' }}</p>
                        </div>
                    </div>
                    @if(!Auth::user()->two_factor_enabled)
                        <a href="{{ route('2fa.setup') }}" class="px-4 py-2 bg-gray-900 text-white rounded-xl text-xs font-bold hover:bg-black transition">Enable</a>
                    @endif
                </div>

                @if(Auth::user()->role === 'admin')
                    <div class="mt-6">
                        <a href="{{ route('admin.dashboard') }}" class="block w-full py-4 bg-red-600 text-white rounded-2xl text-center font-black text-sm uppercase hover:bg-red-700 shadow-lg shadow-red-100 transition">Access Admin Panel</a>
                    </div>
                @endif
            </div>
        </div>
    </main>
</body>
</html>
