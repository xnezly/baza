<?php
// app/Http/Controllers/AuthController.php
namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;

class AuthController extends Controller
{
    // ... ваши методы registerPage, register ...

    public function loginPage()
    {
        return view('login');
    }

    public function login(Request $request)
    {
        $request->validate([
            'phone' => "required|regex:/^\+7 \(\d{3}\) \d{3}-\d{2}-\d{2}$/",
            'password' => "required|min:6",
        ], [
            'phone.required' => "Введите номер телефона",
            'phone.regex' => "Введите номер в формате +7 (999) 123-45-67",
            'password.required' => "Введите пароль",
            'password.min' => "Пароль должен быть не менее 6 символов",
        ]);

        // Очистка телефона от форматирования
        $cleanPhone = preg_replace('/\D+/', '', $request->phone);

        // Поиск пользователя по телефону
        $user = User::where('phone', $cleanPhone)->first();

        // Проверка пароля
        if ($user && Hash::check($request->password, $user->password)) {
            Auth::login($user, $request->boolean('remember'));

            // Редирект в зависимости от роли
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
