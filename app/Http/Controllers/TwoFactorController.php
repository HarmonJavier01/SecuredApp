<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Crypt;
use PragmaRX\Google2FALaravel\Support\Authenticator;
use SimpleSoftwareIO\QrCode\Facades\QrCode;

class TwoFactorController extends Controller
{
    /**
     * Show 2FA Setup page.
     */
    public function showSetup()
    {
        $user = Auth::user();
        $google2fa = new \PragmaRX\Google2FA\Google2FA();

        // Generate a new secret for the user if they don't have one
        if (!$user->two_factor_secret) {
            $secret = $google2fa->generateSecretKey();
            // Requirement: Encrypt the 2FA secret before storing
            $user->two_factor_secret = encrypt($secret);
            $user->save();
        }

        $secret = decrypt($user->two_factor_secret);

        // Generate QR Code URL
        $qrCodeUrl = $google2fa->getQRCodeUrl(
            config('app.name'),
            $user->email,
            $secret
        );

        // Using QR Server API for QR code as recommended for reliability
        $qrCodeImage = 'https://api.qrserver.com/v1/create-qr-code/?size=200x200&data=' . urlencode($qrCodeUrl);

        return view('auth.2fa-setup', compact('qrCodeImage', 'secret'));
    }

    /**
     * Enable 2FA after verification.
     */
    public function enable(Request $request)
    {
        $request->validate([
            'otp' => 'required|digits:6',
        ]);

        $user = Auth::user();
        $google2fa = new \PragmaRX\Google2FA\Google2FA();
        $secret = decrypt($user->two_factor_secret);

        if ($google2fa->verifyKey($secret, $request->otp)) {
            $user->two_factor_enabled = true;
            $user->save();
            return redirect('/dashboard')->with('status', '2FA enabled successfully.');
        }

        return back()->withErrors(['otp' => 'Invalid OTP code.']);
    }

    /**
     * Show 2FA Challenge page.
     */
    public function showChallenge()
    {
        return view('auth.2fa-challenge');
    }

    /**
     * Verify 2FA OTP during login.
     */
    public function verify(Request $request)
    {
        $request->validate([
            'otp' => 'required|digits:6',
        ]);

        $user = Auth::user();
        $google2fa = new \PragmaRX\Google2FA\Google2FA();
        $secret = decrypt($user->two_factor_secret);

        if ($google2fa->verifyKey($secret, $request->otp)) {
            // Store in session that 2FA is verified for this session
            $request->session()->put('2fa_verified', true);
            return redirect()->intended('/dashboard');
        }

        return back()->withErrors(['otp' => 'Invalid OTP code.']);
    }
}
