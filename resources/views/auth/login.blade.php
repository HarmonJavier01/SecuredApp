<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Log In - SecureApp</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-50 text-gray-900 flex items-center justify-center min-h-screen p-6">
    <div class="max-w-md w-full bg-white rounded-3xl shadow-xl p-8 border border-gray-100">
        <div class="text-center mb-8">
            <h1 class="text-3xl font-black tracking-tighter text-red-600">WELCOME <span class="text-gray-900">BACK</span></h1>
            <p class="text-gray-500 text-sm mt-2">Enter your credentials to continue.</p>
        </div>

        @if(session('status'))
            <div class="mb-4 p-4 bg-green-50 text-green-700 text-sm font-bold rounded-xl border border-green-100">
                {{ session('status') }}
            </div>
        @endif

        <form action="{{ route('login') }}" method="POST" class="space-y-6">
            @csrf <!-- Security: CSRF Protection -->

            <div>
                <label class="block text-xs font-bold uppercase tracking-widest text-gray-400 mb-2">Email Address</label>
                <input type="email" name="email" value="{{ old('email') }}" required
                    class="w-full px-5 py-3 bg-gray-50 border border-gray-200 rounded-xl focus:ring-2 focus:ring-red-500 outline-none transition"
                    placeholder="john@example.com">
                @error('email') <p class="text-red-600 text-xs mt-1">{{ $message }}</p> @enderror
            </div>

            <div>
                <label class="block text-xs font-bold uppercase tracking-widest text-gray-400 mb-2">Password</label>
                <input type="password" name="password" required
                    class="w-full px-5 py-3 bg-gray-50 border border-gray-200 rounded-xl focus:ring-2 focus:ring-red-500 outline-none transition"
                    placeholder="••••••••">
                @error('password') <p class="text-red-600 text-xs mt-1">{{ $message }}</p> @enderror
            </div>

            <div class="flex items-center justify-between text-sm">
                <label class="flex items-center gap-2 cursor-pointer">
                    <input type="checkbox" name="remember" class="rounded border-gray-300 text-red-600 shadow-sm focus:ring-red-500">
                    <span class="text-gray-500">Remember me</span>
                </label>
            </div>

            <button type="submit" class="w-full py-4 bg-gray-900 text-white rounded-2xl font-black text-lg hover:bg-black shadow-lg transition active:scale-95">
                Sign In
            </button>
        </form>

        <div class="mt-8 text-center text-sm">
            <span class="text-gray-500">Don't have an account?</span>
            <a href="{{ route('register') }}" class="font-bold text-red-600 hover:underline ml-1">Sign Up</a>
        </div>
    </div>
</body>
</html>
