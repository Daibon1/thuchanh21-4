<?php
// Họ tên: Nguyễn Văn A
// Mã sinh viên: 20201234
// Lớp: D18CNPM2

namespace App\Services;

use App\Models\User;
use Laravel\Socialite\Contracts\User as SocialUser;

class SocialAuthService
{
    // public function findOrCreateUser(SocialUser $socialUser, string $provider): User
    // {
    //     // Tìm user đã tồn tại theo provider_id
    //     $user = User::where('provider', $provider)
    //                 ->where('provider_id', $socialUser->getId())
    //                 ->first();

    //     if ($user) {
    //         return $user; // Đã tồn tại → trả về user cũ
    //     }

    //     // Kiểm tra email đã tồn tại chưa
    //     $user = User::where('email', $socialUser->getEmail())->first();

    //     if ($user) {
    //         // Cập nhật thông tin provider
    //         $user->update([
    //             'provider'    => $provider,
    //             'provider_id' => $socialUser->getId(),
    //             'avatar'      => $socialUser->getAvatar(),
    //         ]);
    //         return $user;
    //     }

    //     // Tạo user mới
    //     return User::create([
    //         'name'        => $socialUser->getName(),
    //         'email'       => $socialUser->getEmail(),
    //         'provider'    => $provider,
    //         'provider_id' => $socialUser->getId(),
    //         'avatar'      => $socialUser->getAvatar(),
    //         'password'    => null,
    //     ]);
    // }
    public function findOrCreateUser(SocialUser $socialUser, string $provider, string $email = null): User
{
    $email = $email ?? $socialUser->getEmail();

    $user = User::where('provider', $provider)
                ->where('provider_id', $socialUser->getId())
                ->first();

    if ($user) {
        return $user;
    }

    $user = User::where('email', $email)->first();

    if ($user) {
        $user->update([
    'provider'    => $provider,
    'provider_id' => $socialUser->getId(),
    'avatar'      => substr($socialUser->getAvatar(), 0, 255),
]);
        return $user;
    }

    return User::create([
    'name'        => $socialUser->getName(),
    'email'       => $email,
    'provider'    => $provider,
    'provider_id' => $socialUser->getId(),
    'avatar'      => substr($socialUser->getAvatar(), 0, 255),
    'password'    => null,
]);
}
}