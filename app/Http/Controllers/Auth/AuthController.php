<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Password;
use Illuminate\Support\Facades\Validator;
use Illuminate\Validation\Rules;

class AuthController extends Controller
{
    /**
     * Show the login form
     */
    public function showLoginForm()
    {
        return view('auth.login');
    }

    /**
     * Handle login request
     */
    public function login(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'email' => 'required|email',
            'password' => 'required|string|min:6',
        ], [
            'email.required' => __('البريد الإلكتروني مطلوب'),
            'email.email' => __('البريد الإلكتروني غير صحيح'),
            'password.required' => __('كلمة المرور مطلوبة'),
            'password.min' => __('كلمة المرور يجب أن تكون 6 أحرف على الأقل'),
        ]);

        if ($validator->fails()) {
            return back()->withErrors($validator)->withInput();
        }

        $credentials = $request->only('email', 'password');
        $remember = $request->has('remember');

        if (Auth::attempt($credentials, $remember)) {
            $user = Auth::user();
            
            if (!$user->isActive()) {
                Auth::logout();
                return back()->withErrors([
                    'email' => __('حسابك غير مفعل. يرجى التواصل مع الإدارة.')
                ])->withInput();
            }

            $request->session()->regenerate();
            
            return redirect()->intended(route('home'))->with('success', __('تم تسجيل الدخول بنجاح'));
        }

        return back()->withErrors([
            'email' => __('البيانات المدخلة غير صحيحة'),
        ])->withInput();
    }

    /**
     * Show the registration form
     */
    public function showRegistrationForm()
    {
        return view('auth.register');
    }

    /**
     * Handle registration request
     */
    public function register(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'name' => 'required|string|max:255',
            'email' => 'required|string|email|max:255|unique:users',
            'phone' => 'nullable|string|max:20',
            'address' => 'nullable|string|max:500',
            'city' => 'nullable|string|max:100',
            'password' => ['required', 'confirmed', Rules\Password::defaults()],
            'terms' => 'required|accepted',
        ], [
            'name.required' => __('الاسم مطلوب'),
            'email.required' => __('البريد الإلكتروني مطلوب'),
            'email.email' => __('البريد الإلكتروني غير صحيح'),
            'email.unique' => __('البريد الإلكتروني مستخدم من قبل'),
            'password.required' => __('كلمة المرور مطلوبة'),
            'password.confirmed' => __('تأكيد كلمة المرور غير متطابق'),
            'terms.required' => __('يجب الموافقة على الشروط والأحكام'),
        ]);

        if ($validator->fails()) {
            return back()->withErrors($validator)->withInput();
        }

        $user = User::create([
            'name' => $request->name,
            'email' => $request->email,
            'phone' => $request->phone,
            'address' => $request->address,
            'city' => $request->city,
            'password' => Hash::make($request->password),
            'role' => 'customer',
            'is_active' => true,
        ]);

        Auth::login($user);

        return redirect()->route('home')->with('success', __('تم إنشاء الحساب بنجاح'));
    }

    /**
     * Handle logout request
     */
    public function logout(Request $request)
    {
        Auth::logout();

        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('home')->with('success', __('تم تسجيل الخروج بنجاح'));
    }

    /**
     * Show forgot password form
     */
    public function showForgotPasswordForm()
    {
        return view('auth.forgot-password');
    }

    /**
     * Handle forgot password request
     */
    public function forgotPassword(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'email' => 'required|email|exists:users,email',
        ], [
            'email.required' => __('البريد الإلكتروني مطلوب'),
            'email.email' => __('البريد الإلكتروني غير صحيح'),
            'email.exists' => __('البريد الإلكتروني غير موجود'),
        ]);

        if ($validator->fails()) {
            return back()->withErrors($validator)->withInput();
        }

        $status = Password::sendResetLink(
            $request->only('email')
        );

        return $status === Password::RESET_LINK_SENT
            ? back()->with('status', __('تم إرسال رابط إعادة تعيين كلمة المرور إلى بريدك الإلكتروني'))
            : back()->withErrors(['email' => __('حدث خطأ في إرسال الرابط')]);
    }

    /**
     * Show reset password form
     */
    public function showResetPasswordForm(Request $request, $token = null)
    {
        return view('auth.reset-password', ['token' => $token, 'email' => $request->email]);
    }

    /**
     * Handle reset password request
     */
    public function resetPassword(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'token' => 'required',
            'email' => 'required|email',
            'password' => ['required', 'confirmed', Rules\Password::defaults()],
        ], [
            'email.required' => __('البريد الإلكتروني مطلوب'),
            'email.email' => __('البريد الإلكتروني غير صحيح'),
            'password.required' => __('كلمة المرور مطلوبة'),
            'password.confirmed' => __('تأكيد كلمة المرور غير متطابق'),
        ]);

        if ($validator->fails()) {
            return back()->withErrors($validator)->withInput();
        }

        $status = Password::reset(
            $request->only('email', 'password', 'password_confirmation', 'token'),
            function ($user, $password) {
                $user->forceFill([
                    'password' => Hash::make($password)
                ]);

                $user->save();
            }
        );

        return $status === Password::PASSWORD_RESET
            ? redirect()->route('login')->with('status', __('تم تغيير كلمة المرور بنجاح'))
            : back()->withErrors(['email' => __('حدث خطأ في تغيير كلمة المرور')]);
    }
}
