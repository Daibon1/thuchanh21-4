<?php
// Họ tên: Nguyễn Văn A
// Mã sinh viên: 20201234
// Lớp: D18CNPM2

namespace App\Http\Controllers;

use App\Services\SocialAuthService;
use Laravel\Socialite\Facades\Socialite;
use Illuminate\Support\Facades\Auth;
use Exception;

class SocialAuthController extends Controller
{
    protected SocialAuthService $socialAuthService;

    public function __construct(SocialAuthService $socialAuthService)
    {
        $this->socialAuthService = $socialAuthService;
    }

    // Redirect đến trang OAuth của provider
    // public function redirect(string $provider)
    // {
    //     $allowedProviders = ['google', 'facebook'];

    //     if (!in_array($provider, $allowedProviders)) {
    //         return redirect('/login')->with('error', 'Provider không hợp lệ.');
    //     }

    //     return Socialite::driver($provider)->redirect();
    // }
//     public function redirect(string $provider)
// {
//     $allowedProviders = ['google', 'facebook'];

//     if (!in_array($provider, $allowedProviders)) {
//         return redirect('/login')->with('error', 'Provider không hợp lệ.');
//     }

//     if ($provider === 'facebook') {
//         return Socialite::driver('facebook')
//             ->scopes(['email', 'public_profile']) // ← chỉ định rõ
//             ->redirect();
//     }

//     return Socialite::driver($provider)->redirect();
// }
    public function redirect(string $provider)
{
    $allowedProviders = ['google', 'facebook'];

    if (!in_array($provider, $allowedProviders)) {
        return redirect('/login')->with('error', 'Provider không hợp lệ.');
    }

    if ($provider === 'facebook') {
        return Socialite::driver('facebook')
            ->with(['auth_type' => 'rerequest'])
            ->scopes(['public_profile', 'email'])
            ->redirect();
    }

    return Socialite::driver($provider)->redirect();
}

    // Xử lý callback sau khi đăng nhập OAuth
    // public function callback(string $provider)
    // {
    //     try {
    //         $socialUser = Socialite::driver($provider)->user();
    //         $user = $this->socialAuthService->findOrCreateUser($socialUser, $provider);

    //         Auth::login($user, true);

    //         return redirect('/dashboard');

    //     } catch (Exception $e) {
    //         return redirect('/login')->with('error', 'Đăng nhập thất bại: ' . $e->getMessage());
    //     }
    // }
    public function callback(string $provider)
{
    try {
        $socialUser = Socialite::driver($provider)->user();

        // Facebook có thể không trả về email
        $email = $socialUser->getEmail();
        if (!$email) {
            $email = $socialUser->getId() . '@facebook.com';
        }

        $user = $this->socialAuthService->findOrCreateUser($socialUser, $provider, $email);

        Auth::login($user, true);

        return redirect('/dashboard');

    } catch (Exception $e) {
        return redirect('/login')->with('error', 'Đăng nhập thất bại: ' . $e->getMessage());
    }
}

    // Đăng xuất
    public function logout()
    {
        Auth::logout();
        return redirect('/login')->with('success', 'Đã đăng xuất thành công.');
    }
}