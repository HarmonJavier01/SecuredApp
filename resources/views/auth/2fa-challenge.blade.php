<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>2FA Challenge - SecureApp</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-50 text-gray-900 flex items-center justify-center min-h-screen p-6">
    <div class="max-w-md w-full bg-white rounded-3xl shadow-xl p-8 border border-gray-100 text-center">
        <div class="w-20 h-20 bg-red-50 text-red-600 rounded-3xl flex items-center justify-center mx-auto mb-6">
            <svg class="w-10 h-10" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z"/></svg>
        </div>
        
        <h1 class="text-3xl font-black tracking-tighter text-gray-900 mb-2">2-STEP <span class="text-red-600">VERIFICATION</span></h1>
        <p class="text-gray-500 text-sm mb-10 font-medium">Please enter the 6-digit code from your authenticator app to secure your session.</p>

        <form action="{{ route('2fa.verify') }}" method="POST" class="space-y-6">
            @csrf
            <div>
                <input type="text" name="otp" required autofocus maxlength="6"
                    class="w-full px-5 py-4 bg-gray-50 border border-gray-200 rounded-2xl focus:ring-2 focus:ring-red-500 outline-none transition text-center text-4xl font-black tracking-[1.5rem] placeholder-gray-200"
                    placeholder="000000">
                @error('otp') <p class="text-red-600 text-xs mt-3">{{ $message }}</p> @enderror
            </div>

            <button type="submit" class="w-full py-5 bg-gray-900 text-white rounded-2xl font-black text-xl hover:bg-black shadow-2xl transition active:scale-95">
                Complete Login
            </button>
        </form>

        <form action="{{ route('logout') }}" method="POST" class="mt-6">
            @csrf
            <button type="submit" class="text-gray-400 hover:text-gray-600 text-sm font-bold uppercase tracking-widest transition">
                Cancel & Logout
            </button>
        </form>
    </div>
</body>
</html>
