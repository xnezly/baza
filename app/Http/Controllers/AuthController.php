<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;

class AuthController extends Controller
{
    public function registerPage()
    {
        return view('register');
    }

    public function register(Request $request)
    {
        $request->validate([
            'name' => "required|min:2|max:255",
            'phone' => "required|unique:users,phone|regex:/^\+7 \(\d{3}\) \d{3}-\d{2}-\d{2}$/",

            'password' => "required|min:6|max:20|confirmed",
        ], [
            'name.required' => "Введите ваше имя",
            'name.min' => "Имя должно быть не менее 2 символов",

            'phone.required' => "Введите номер телефона",
            'phone.unique' => "Этот номер уже зарегистрирован",
            'phone.regex' => "Введите номер в формате +7 (999) 123-45-67",

            'password.required' => "Введите пароль",
            'password.min' => "Пароль должен быть не менее 6 символов",
            'password.confirmed' => "Пароли не совпадают",
        ]);
        $cleanPhone = preg_replace('/\D+/', '', $request->phone);

        $user = User::create([
            'name' => $request->name,
            'phone' => $cleanPhone,
            'password' => Hash::make($request->password),
        ]);

        Auth::login($user);
        return redirect('/')->with('success', 'Регистрация успешна! Добро пожаловать!');
    }

    public function loginPage()
    {
        return view('login');
    }

    public function login(Request $request)
    {
        // Валидация
        $request->validate([
            'phone' => "required|regex:/^\+7 \(\d{3}\) \d{3}-\d{2}-\d{2}$/",
            'password' => "required|min:6",
        ], [
            'phone.required' => "Введите номер телефона",
            'phone.regex' => "Введите номер в формате +7 (999) 123-45-67",
            'password.required' => "Введите пароль",
            'password.min' => "Пароль должен быть не менее 6 символов",
        ]);

        $cleanPhone = preg_replace('/\D+/', '', $request->phone);
        $user = User::where('phone', $cleanPhone)->first();

        if ($user && \Hash::check($request->password, $user->password)) {
            Auth::login($user, $request->boolean('remember'));
            if ($user->is_admin) {
                return redirect('/admin/dashboard');
            }
            return redirect('/')->with('success', 'Вы успешно вошли!');
        }

        return back()->withErrors([
            'phone' => 'Неверный номер телефона или пароль',
        ])->withInput($request->only('phone'));
    }

    public function logout()
    {
        Auth::logout();
        return redirect('/')->with('success', 'Вы вышли из аккаунта');
    }
}
