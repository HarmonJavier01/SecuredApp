<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>2FA Setup - SecureApp</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-50 text-gray-900 flex items-center justify-center min-h-screen p-6">
    <div class="max-w-md w-full bg-white rounded-3xl shadow-xl p-8 border border-gray-100 text-center">
        <h1 class="text-3xl font-black tracking-tighter text-red-600 mb-2">SECURE <span class="text-gray-900">IDENTITY</span></h1>
        <p class="text-gray-500 text-sm mb-8 font-medium">Scan the QR code with Google Authenticator or Authy to enable 2FA.</p>

        <div class="flex justify-center mb-8 p-4 bg-white border-4 border-gray-50 rounded-3xl shadow-inner inline-block">
            <img src="{{ $qrCodeImage }}" alt="2FA QR Code">
        </div>

        <div class="mb-8 text-left">
            <p class="text-xs font-bold uppercase tracking-widest text-gray-400 mb-2">Manual Entry Key</p>
            <code class="block w-full px-4 py-3 bg-gray-50 rounded-xl text-center font-mono text-lg text-gray-700 border border-gray-200">
                {{ $secret }}
            </code>
        </div>

        <form action="{{ route('2fa.enable') }}" method="POST" class="space-y-4">
            @csrf
            <div class="text-left">
                <label class="block text-xs font-bold uppercase tracking-widest text-gray-400 mb-2 text-center">Verify 6-Digit OTP</label>
                <input type="text" name="otp" required maxlength="6"
                    class="w-full px-5 py-4 bg-gray-50 border border-gray-200 rounded-2xl focus:ring-2 focus:ring-red-500 outline-none transition text-center text-3xl font-black tracking-[1rem]"
                    placeholder="000000">
                @error('otp') <p class="text-red-600 text-xs mt-2 text-center">{{ $message }}</p> @enderror
            </div>

            <button type="submit" class="w-full py-4 bg-red-600 text-white rounded-2xl font-black text-lg hover:bg-red-700 shadow-lg transition active:scale-95">
                Verify & Enable 2FA
            </button>
        </form>
    </div>
</body>
</html>
