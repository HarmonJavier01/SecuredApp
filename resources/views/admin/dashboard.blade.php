<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Dashboard - SecureApp</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-900 text-white min-h-screen">
    <!-- Navbar -->
    <nav class="bg-gray-800 border-b border-gray-700 px-6 py-4 flex justify-between items-center shadow-2xl">
        <div class="flex items-center gap-2">
            <div class="w-8 h-8 bg-red-600 rounded-lg flex items-center justify-center">
                <svg class="w-5 h-5 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z"/></svg>
            </div>
            <span class="text-xl font-black tracking-tighter uppercase">Secure<span class="text-red-600">Admin</span></span>
        </div>
        <div class="flex items-center gap-6">
            <a href="{{ route('dashboard') }}" class="text-xs font-bold uppercase tracking-widest text-gray-400 hover:text-white transition">Exit Admin Panel</a>
            <form action="{{ route('logout') }}" method="POST">
                @csrf
                <button type="submit" class="text-xs font-bold uppercase tracking-widest text-red-500 hover:text-red-400 transition">Logout</button>
            </form>
        </div>
    </nav>

    <main class="max-w-6xl mx-auto py-16 px-6">
        <div class="flex items-center gap-4 mb-12">
            <div class="w-16 h-16 bg-red-600 rounded-3xl flex items-center justify-center shadow-2xl shadow-red-900/50">
                <svg class="w-8 h-8 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10.325 4.317c.426-1.756 2.924-1.756 3.35 0a1.724 1.724 0 002.573 1.066c1.543-.94 3.31.826 2.37 2.37a1.724 1.724 0 001.065 2.572c1.756.426 1.756 2.924 0 3.35a1.724 1.724 0 00-1.066 2.573c.94 1.543-.826 3.31-2.37 2.37a1.724 1.724 0 00-2.572 1.065c-.426 1.756-2.924 1.756-3.35 0a1.724 1.724 0 00-2.573-1.066c-1.543.94-3.31-.826-2.37-2.37a1.724 1.724 0 00-1.065-2.572c-1.756-.426-1.756-2.924 0-3.35a1.724 1.724 0 001.066-2.573c-.94-1.543.826-3.31 2.37-2.37.996.608 2.296.07 2.572-1.065z"></path><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"></path></svg>
            </div>
            <div>
                <h1 class="text-5xl font-black tracking-tight uppercase">Admin <span class="text-red-600">Control</span></h1>
                <p class="text-gray-400 font-medium text-lg">Restricted environment for authorized personnel only.</p>
            </div>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-3 gap-8">
            <div class="bg-gray-800 p-8 rounded-[2.5rem] border border-gray-700 shadow-2xl">
                <p class="text-xs font-black uppercase tracking-[0.2em] text-red-600 mb-2">Security Status</p>
                <h3 class="text-3xl font-bold mb-4 italic">Protected</h3>
                <p class="text-gray-400 text-sm leading-relaxed">RBAC Middleware is active. Access to this route is only granted to users with the 'admin' role.</p>
            </div>
            
            <div class="bg-gray-800 p-8 rounded-[2.5rem] border border-gray-700 shadow-2xl">
                <p class="text-xs font-black uppercase tracking-[0.2em] text-blue-500 mb-2">Audit Logs</p>
                <h3 class="text-3xl font-bold mb-4 italic">Encrypted</h3>
                <p class="text-gray-400 text-sm leading-relaxed">All administrative actions are logged and stored using AES-256 encryption.</p>
            </div>

            <div class="bg-gray-800 p-8 rounded-[2.5rem] border border-gray-700 shadow-2xl">
                <p class="text-xs font-black uppercase tracking-[0.2em] text-green-500 mb-2">Database</p>
                <h3 class="text-3xl font-bold mb-4 italic">MySQL</h3>
                <p class="text-gray-400 text-sm leading-relaxed">Utilizing Eloquent ORM with parameter binding to prevent SQL Injection attacks.</p>
            </div>
        </div>
    </main>
</body>
</html>
