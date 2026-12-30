<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Http\Requests\RegisterRequest;
use App\Models\OtpCode;
use App\Models\User;
use App\Services\CartService;
use App\Services\OtpService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Validation\ValidationException;

class AuthController extends Controller
{
    public function __construct(private OtpService $otp, private CartService $cart) {}

    // ---------- password login ----------
    public function showLogin()
    {
        return auth()->check() ? redirect()->route('home') : view('auth.login');
    }

    public function login(Request $request)
    {
        $request->merge(['mobile' => normalize_mobile($request->input('mobile'))]);
        $data = $request->validate([
            'mobile' => ['required', 'regex:/^09\d{9}$/'],
            'password' => ['required', 'string'],
        ], [], ['mobile' => 'شمارهٔ موبایل', 'password' => 'رمز عبور']);

        $mobile = normalize_mobile($data['mobile']);

        if (! Auth::attempt(['mobile' => $mobile, 'password' => $request->input('password')], $request->boolean('remember'))) {
            throw ValidationException::withMessages(['mobile' => 'شمارهٔ موبایل یا رمز عبور اشتباه است.']);
        }

        return $this->authenticated($request);
    }

    // ---------- one-time-code login ----------
    public function showOtpLogin()
    {
        return view('auth.otp-login');
    }

    public function sendOtpLogin(Request $request, OtpService $otp)
    {
        $request->merge(['mobile' => normalize_mobile($request->input('mobile'))]);
        $request->validate(['mobile' => ['required', 'regex:/^09\d{9}$/']], [], ['mobile' => 'شمارهٔ موبایل']);
        $mobile = normalize_mobile($request->input('mobile'));

        if (! User::query()->where('mobile', $mobile)->exists()) {
            throw ValidationException::withMessages(['mobile' => 'این شماره ثبت نشده است. ابتدا ثبت‌نام کنید.']);
        }

        $code = $otp->send($mobile, OtpService::PURPOSE_LOGIN);

        return redirect()->route('login.otp.verify')->with([
            'mobile' => $mobile,
            'success' => 'کد ورود پیامک شد.',
            'dev_code' => $this->devCode($code),
        ]);
    }

    public function showVerifyOtpLogin()
    {
        if (! session('mobile')) {
            return redirect()->route('login.otp');
        }

        return view('auth.otp-verify', ['mobile' => session('mobile')]);
    }

    public function verifyOtpLogin(Request $request, OtpService $otp)
    {
        $request->merge(['mobile' => normalize_mobile($request->input('mobile')), 'code' => en_digits($request->input('code'))]);
        $request->validate(['mobile' => ['required', 'regex:/^09\d{9}$/'], 'code' => ['required', 'digits:5']]);
        $mobile = normalize_mobile($request->input('mobile'));
        $otp->verify($mobile, $request->input('code'), OtpService::PURPOSE_LOGIN);

        $user = User::query()->where('mobile', $mobile)->firstOrFail();
        if ($user->status !== 'active') {
            throw ValidationException::withMessages(['mobile' => 'حساب کاربری شما غیرفعال شده است.']);
        }

        Auth::login($user, true);

        return $this->authenticated($request);
    }

    // ---------- registration ----------
    public function showRegister()
    {
        return auth()->check() ? redirect()->route('home') : view('auth.register');
    }

    public function sendRegisterOtp(Request $request, OtpService $otp)
    {
        $request->merge(['mobile' => normalize_mobile($request->input('mobile'))]);
        $request->validate(['mobile' => ['required', 'regex:/^09\d{9}$/']], [], ['mobile' => 'شمارهٔ موبایل']);
        $mobile = normalize_mobile($request->input('mobile'));

        if (User::query()->where('mobile', $mobile)->exists()) {
            throw ValidationException::withMessages(['mobile' => 'این شماره قبلاً ثبت شده است. لطفاً وارد شوید.']);
        }

        $code = $otp->send($mobile, OtpService::PURPOSE_REGISTER);
        session(['register.mobile' => $mobile]);

        return redirect()->route('register.verify')->with([
            'success' => 'کد تأیید پیامک شد.',
            'dev_code' => $this->devCode($code),
        ]);
    }

    public function showVerifyRegister()
    {
        if (! session('register.mobile')) {
            return redirect()->route('register');
        }

        return view('auth.register-verify', ['mobile' => session('register.mobile')]);
    }

    public function verifyRegister(RegisterRequest $request, OtpService $otp)
    {
        $otp->verify($request->input('mobile'), $request->input('code'), OtpService::PURPOSE_REGISTER);

        if (User::query()->where('mobile', $request->input('mobile'))->exists()) {
            throw ValidationException::withMessages(['mobile' => 'این شماره قبلاً ثبت شده است.']);
        }

        $user = User::query()->create([
            'name' => $request->input('name'),
            'mobile' => $request->input('mobile'),
            'mobile_verified_at' => now(),
            'password' => $request->input('password'),
            'status' => 'active',
        ]);
        $user->assignRole('customer');
        session()->forget('register.mobile');

        Auth::login($user);

        return $this->authenticated($request)->with('success', "به نوش‌جان خوش آمدید، {$user->name}!");
    }

    public function logout(Request $request)
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('home')->with('info', 'از حساب خود خارج شدید.');
    }

    private function authenticated(Request $request)
    {
        $request->session()->regenerate();
        $this->cart->mergeSessionIntoUser($request->user());

        $intended = redirect()->getIntendedUrl();
        $home = $request->user()->isAdmin() ? route('admin.dashboard') : route('home');

        return $intended && ! str_contains($intended, 'logout') ? redirect($intended) : redirect($home);
    }

    private function devCode(OtpCode $otp): ?string
    {
        return config('services.otp.dev_show') ? $otp->code : null;
    }
}
