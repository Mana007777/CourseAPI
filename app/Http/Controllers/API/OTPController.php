<?php

namespace App\Http\Controllers\API;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Carbon;
use Illuminate\Support\Str;
use App\Models\User;

class OTPController extends Controller
{
    public function sendOtp(Request $request)
    {
        $request->validate([
            'email' => 'required|email|exists:users,email'
        ]);

        $otp = rand(100000, 999999); // 6-digit OTP

        // store OTP in database with 5 min expiry
        DB::table('otps')->updateOrInsert(
            ['email' => $request->email],
            [
                'otp' => $otp,
                'expires_at' => Carbon::now()->addMinutes(5),
                'updated_at' => Carbon::now(),
                'created_at' => Carbon::now(),
            ]
        );

        // return OTP in response for testing (Postman)
        return response()->json([
            'message' => 'OTP generated',
            'otp' => $otp
        ]);
    }

    public function verifyOtp(Request $request)
    {
        $request->validate([
            'email' => 'required|email|exists:users,email',
            'otp' => 'required|digits:6'
        ]);

        $record = DB::table('otps')
            ->where('email', $request->email)
            ->where('otp', $request->otp)
            ->first();

        if (!$record) {
            return response()->json(['message' => 'Invalid OTP'], 400);
        }

        if (Carbon::now()->gt(Carbon::parse($record->expires_at))) {
            return response()->json(['message' => 'OTP expired'], 400);
        }

        // OTP is valid — delete it after verification
        DB::table('otps')->where('email', $request->email)->delete();

        return response()->json(['message' => 'OTP verified successfully']);
    }
}
