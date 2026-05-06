<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Sign Up - SecureApp</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-50 text-gray-900 flex items-center justify-center min-h-screen p-6">
    <div class="max-w-md w-full bg-white rounded-3xl shadow-xl p-8 border border-gray-100">
        <div class="text-center mb-8">
            <h1 class="text-3xl font-black tracking-tighter">CREATE <span class="text-red-600">ACCOUNT</span></h1>
            <p class="text-gray-500 text-sm mt-2">Join our secure platform today.</p>
        </div>

        <form action="{{ route('register') }}" method="POST" class="space-y-5">
            @csrf <!-- Security: CSRF Protection -->

            <div>
                <label class="block text-xs font-bold uppercase tracking-widest text-gray-400 mb-2">Full Name</label>
                <input type="text" name="name" value="{{ old('name') }}" required
                    class="w-full px-5 py-3 bg-gray-50 border border-gray-200 rounded-xl focus:ring-2 focus:ring-red-500 outline-none transition"
                    placeholder="John Doe">
                @error('name') <p class="text-red-600 text-xs mt-1">{{ $message }}</p> @enderror
            </div>

            <div>
                <label class="block text-xs font-bold uppercase tracking-widest text-gray-400 mb-2">Email Address</label>
                <input type="email" name="email" value="{{ old('email') }}" required
                    class="w-full px-5 py-3 bg-gray-50 border border-gray-200 rounded-xl focus:ring-2 focus:ring-red-500 outline-none transition"
                    placeholder="john@example.com">
                @error('email') <p class="text-red-600 text-xs mt-1">{{ $message }}</p> @enderror
            </div>

            <div class="grid grid-cols-1 gap-5">
                <div>
                    <label class="block text-xs font-bold uppercase tracking-widest text-gray-400 mb-2">Password</label>
                    <input type="password" name="password" required
                        class="w-full px-5 py-3 bg-gray-50 border border-gray-200 rounded-xl focus:ring-2 focus:ring-red-500 outline-none transition"
                        placeholder="••••••••">
                    @error('password') <p class="text-red-600 text-xs mt-1">{{ $message }}</p> @enderror
                </div>
                <div>
                    <label class="block text-xs font-bold uppercase tracking-widest text-gray-400 mb-2">Confirm Password</label>
                    <input type="password" name="password_confirmation" required
                        class="w-full px-5 py-3 bg-gray-50 border border-gray-200 rounded-xl focus:ring-2 focus:ring-red-500 outline-none transition"
                        placeholder="••••••••">
                </div>
            </div>

            <button type="submit" class="w-full py-4 bg-red-600 text-white rounded-2xl font-black text-lg hover:bg-red-700 shadow-lg shadow-red-200 transition active:scale-95">
                Sign Up
            </button>
        </form>

        <div class="mt-8 text-center text-sm">
            <span class="text-gray-500">Already have an account?</span>
            <a href="{{ route('login') }}" class="font-bold text-red-600 hover:underline ml-1">Log In</a>
        </div>
    </div>
</body>
</html>
