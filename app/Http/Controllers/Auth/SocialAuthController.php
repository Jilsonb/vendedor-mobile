<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;
use Laravel\Socialite\Facades\Socialite;

class SocialAuthController extends Controller
{
    public function redirect()
    {
        return Socialite::driver('facebook')->redirect();
    }

    public function callback()
    {
        $socialUser = Socialite::driver('facebook')->stateless()->user();

        $user = User::where('email', $socialUser->getEmail())->first();
        if (!$user) {
            $user = User::create([
                'name' => $socialUser->getName() ?? 'Cliente',
                'email' => $socialUser->getEmail(),
                'password' => Hash::make(Str::random(32)),
                'role' => 'client',
            ]);
        }

        auth()->login($user, true);
        return redirect('/');
    }
}
