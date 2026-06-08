<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use App\Models\User;

class AuthController extends Controller
{
    public function loginForm()
    {
        return view('auth.login');
    }

    public function registerForm()
    {
        return view('auth.register');
    }

    public function register(Request $request)
    {
        $request->validate([
            'name' => 'required',
            'username' => 'required|unique:users',
            'password' => 'required|min:6'
        ]);

        User::create([
            'name' => $request->name,
            'username' => $request->username,
            'password' => Hash::make($request->password),
        ]);

        return redirect('/login')
            ->with('success', 'Akun berhasil dibuat 💖');
    }

    public function login(Request $request)
    {
        $credentials = $request->only(
            'username',
            'password'
        );

        if (Auth::attempt($credentials)) {

            $request->session()->regenerate();

            return redirect('/');
        }

        return back()->with(
            'error',
            'Username atau password salah'
        );
    }

    public function logout(Request $request)
    {
        Auth::logout();

        $request->session()->invalidate();

        $request->session()->regenerateToken();

        return redirect('/login');
    }
    public function updateName(
    Request $request
)
{
    $request->validate([

        'name' =>
            'required|min:3'

    ]);

    auth()->user()->update([

        'name' =>
            $request->name

    ]);

    return back()->with(

        'success',

        'Nama berhasil diperbarui 💖'

    );
}

public function profil()
{
    return view('profil');
}

public function updatePassword(
    Request $request
)
{
    $request->validate([

        'old_password' =>
            'required',

        'password' =>
            'required|min:6|confirmed'

    ]);

    if (
        !Hash::check(
            $request->old_password,
            auth()->user()->password
        )
    )
    {
        return back()->with(

            'error',

            'Password lama salah'

        );
    }

    auth()->user()->update([

        'password' =>
            Hash::make(
                $request->password
            )

    ]);

    return back()->with(

        'success',

        'Password berhasil diubah 💖'

    );
}
}
