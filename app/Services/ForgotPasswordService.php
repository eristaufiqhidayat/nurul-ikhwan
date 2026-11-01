<?php

namespace App\Services;

use App\Models\User;
use App\Repositories\PasswordResetRepository;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Mail;

class ForgotPasswordService
{
    public function __construct(
        protected PasswordResetRepository $repo
    ) {}

    public function sendOtp(string $email): void
    {
        $user = User::where('email', $email)->firstOrFail();
        $otp = rand(100000, 999999);

        $this->repo->createOrUpdate($user, (string) $otp);

        Mail::raw(
            "Kode OTP reset password Anda: {$otp}\nBerlaku 10 menit.",
            fn ($m) =>
            $m->to($user->email)
              ->subject('Reset Password')
        );
    }

    public function verifyOtp(string $email, string $otp): User
    {
        $user = User::where('email', $email)->firstOrFail();
        $record = $this->repo->findValid($user, $otp);

        if (!$record) {
            throw new \Exception('OTP tidak valid');
        }

        $this->repo->verify($record);
        return $user;
    }

    public function resetPassword(string $email, string $password): void
    {
        $user = User::where('email', $email)->firstOrFail();
        $user->update([
            'password' => Hash::make($password)
        ]);
    }
}
