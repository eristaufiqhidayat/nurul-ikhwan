<?php

namespace App\Services;

use App\Models\User;
use App\Repositories\UserRepository;
use App\Repositories\UserOtpRepository;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Mail;
use Tymon\JWTAuth\Facades\JWTAuth;
use Exception;

class AuthService
{
    protected UserRepository $userRepo;
    protected UserOtpRepository $otpRepo;

    public function __construct(
        UserRepository $userRepo,
        UserOtpRepository $otpRepo
    ) {
        $this->userRepo = $userRepo;
        $this->otpRepo  = $otpRepo;
    }

    /**
     * REGISTER + OTP
     */
    public function register(array $data): User
    {
        if ($this->userRepo->findByEmail($data['email'])) {
            throw new Exception('Email sudah terdaftar', 400);
        }

        $user = $this->userRepo->create([
            'name'     => $data['name'],
            'email'    => $data['email'],
            'password' => Hash::make($data['password']),
            'role_id'  => $data['role_id'] ?? null,
        ]);

        $otp = rand(100000, 999999);

        $this->otpRepo->createOrUpdate($user, $otp);

        Mail::raw(
            "Kode OTP Anda: {$otp}\nBerlaku 10 menit.",
            fn($m) =>
            $m->to($user->email)
                ->subject('Verifikasi Email - Masjid Nurul Ikhwan')
        );

        return $user;
    }
    public function resendOtp(array $data): User
    {
        // 1️⃣ Pastikan user SUDAH ADA
        $user = $this->userRepo->findByEmail($data['email']);

        if (!$user) {
            throw new Exception('User tidak ditemukan');
        }

        // 2️⃣ Generate OTP baru
        $otp = rand(100000, 999999);

        // 3️⃣ Update OTP (replace OTP lama)
        $this->otpRepo->createOrUpdate($user, (string) $otp);

        // 4️⃣ Kirim OTP via email
        Mail::raw(
            "Kode OTP Anda: {$otp}\nBerlaku 10 menit.",
            fn($m) =>
            $m->to($user->email)
                ->subject('Resend OTP - Masjid Nurul Ikhwan')
        );

        return $user;
    }
    /**
     * VERIFY OTP
     */
    public function verifyOtp(string $email, string $otp): void
    {
        $user = $this->userRepo->findByEmail($email);

        if (!$user) {
            throw new Exception('User tidak ditemukan');
        }

        $otpData = $this->otpRepo->findValid($user, $otp);

        if (!$otpData) {
            throw new Exception('OTP salah atau kadaluarsa');
        }

        $this->otpRepo->verify($otpData);

        $user->update([
            'email_verified_at' => now()
        ]);
    }
    public function verifyOtpAndLogin(string $email, string $otp): string
    {
        $user = $this->userRepo->findByEmail($email);

        if (!$user) {
            throw new Exception('User tidak ditemukan');
        }

        if ($user->email_verified_at) {
            throw new Exception('Email sudah diverifikasi');
        }

        $otpData = $this->otpRepo->findValid($user, $otp);

        if (!$otpData) {
            throw new Exception('OTP salah atau kadaluarsa');
        }

        // verify otp
        $this->otpRepo->verify($otpData);

        // update email_verified_at
        $user->update([
            'email_verified_at' => now()
        ]);

        // 🔥 AUTO LOGIN
        return JWTAuth::fromUser($user);
    }
}
