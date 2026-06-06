<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Inertia\Inertia;

class AuthController extends Controller
{
    /**
     * Show the login form.
     */
    public function showLogin()
    {
        if (Auth::check()) {
            return redirect()->route('dashboard');
        }
        return Inertia::render('Auth/Login');
    }

    /**
     * Handle authentication request.
     */
    public function login(Request $request)
    {
        $credentials = $request->validate([
            'email' => 'required|email',
            'password' => 'required',
        ], [
            'email.required' => 'El correo electrónico es obligatorio.',
            'email.email' => 'El correo electrónico debe ser una dirección válida.',
            'password.required' => 'La contraseña es obligatoria.',
        ]);

        if (Auth::attempt($credentials)) {
            $request->session()->regenerate();
            
            $user = Auth::user();
            $roleLabel = $user->role === 'admin' ? 'Administrador' : 'Estudiante';
            
            return redirect()->intended('/dashboard')
                ->with('success', "Bienvenido de nuevo, {$user->name} ({$roleLabel})");
        }

        return back()->withErrors([
            'email' => 'Las credenciales proporcionadas no coinciden con nuestros registros o son incorrectas.',
        ])->onlyInput('email');
    }

    /**
     * Show the student registration form.
     */
    public function showRegisterStudent()
    {
        if (Auth::check()) {
            return redirect()->route('dashboard');
        }
        return Inertia::render('Auth/RegisterStudent');
    }

    /**
     * Handle student registration.
     */
    public function registerStudent(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|string|email|max:255|unique:users|ends_with:@ugb.edu.sv',
            'password' => 'required|string|min:8|confirmed',
            'student_code' => 'required|string|max:50',
            'career' => 'required|string|max:255',
            'phone' => 'required|string|max:20',
        ], [
            'name.required' => 'El nombre completo es obligatorio.',
            'email.required' => 'El correo electrónico es obligatorio.',
            'email.email' => 'El correo electrónico debe ser una dirección válida.',
            'email.unique' => 'El correo electrónico ya está registrado.',
            'email.ends_with' => 'El correo electrónico debe ser un correo institucional de estudiante (@ugb.edu.sv).',
            'password.required' => 'La contraseña es obligatoria.',
            'password.min' => 'La contraseña debe tener al menos 8 caracteres.',
            'password.confirmed' => 'La confirmación de la contraseña no coincide.',
            'student_code.required' => 'El código de estudiante es obligatorio.',
            'career.required' => 'La carrera es obligatoria.',
            'phone.required' => 'El teléfono es obligatorio.',
        ]);

        $user = \App\Models\User::create([
            'name' => $request->name,
            'email' => $request->email,
            'password' => \Illuminate\Support\Facades\Hash::make($request->password),
            'role' => 'student',
            'student_code' => $request->student_code,
            'career' => $request->career,
            'phone' => $request->phone,
        ]);

        Auth::login($user);

        return redirect()->route('dashboard')->with('success', 'Registro exitoso. ¡Bienvenido a CubiBook!');
    }

    /**
     * Show the admin registration form.
     */
    public function showRegisterAdmin()
    {
        if (Auth::check()) {
            return redirect()->route('dashboard');
        }
        return Inertia::render('Auth/RegisterAdmin');
    }

    /**
     * Handle admin registration.
     */
    public function registerAdmin(Request $request)
    {
        if ($request->admin_secret_key !== 'biblioteca2026') {
            return back()->withErrors([
                'admin_secret_key' => 'Clave de administrador incorrecta. No tienes permiso para registrarte como administrador.',
            ])->withInput($request->except(['password', 'password_confirmation', 'admin_secret_key']));
        }

        $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|string|email|max:255|unique:users|ends_with:@ugb.edu.sv',
            'password' => 'required|string|min:8|confirmed',
        ], [
            'name.required' => 'El nombre completo es obligatorio.',
            'email.required' => 'El correo electrónico es obligatorio.',
            'email.email' => 'El correo electrónico debe ser una dirección válida.',
            'email.unique' => 'El correo electrónico ya está registrado.',
            'email.ends_with' => 'El correo electrónico debe ser un correo institucional (@ugb.edu.sv).',
            'password.required' => 'La contraseña es obligatoria.',
            'password.min' => 'La contraseña debe tener al menos 8 caracteres.',
            'password.confirmed' => 'La confirmación de la contraseña no coincide.',
        ]);

        $user = \App\Models\User::create([
            'name' => $request->name,
            'email' => $request->email,
            'password' => \Illuminate\Support\Facades\Hash::make($request->password),
            'role' => 'admin',
        ]);

        Auth::login($user);

        return redirect()->route('dashboard')->with('success', 'Registro de administrador exitoso.');
    }

    /**
     * Log the user out of the application.
     */
    public function logout(Request $request)
    {
        Auth::logout();

        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect('/login')->with('success', 'Sesión cerrada correctamente.');
    }
}
