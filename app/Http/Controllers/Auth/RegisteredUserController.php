<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Auth\Events\Registered;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Validation\Rules;
use Illuminate\Validation\ValidationException;
use Illuminate\View\View;
use Carbon\Carbon;

class RegisteredUserController extends Controller
{
    /**
     * Menampilkan halaman pendaftaran.
     */
    public function create(): View
    {
        return view('auth.register');
    }

    /**
     * Memproses pendaftaran pengguna.
     *
     * @throws ValidationException
     */
    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([

            'name' => [
                'required',
                'string',
                'max:255',
            ],

            'email' => [
                'required',
                'string',
                'lowercase',
                'email',
                'max:255',
                'unique:users,email',
            ],

            'phone' => [
                'required',
                'string',
                'max:20',
            ],

            'birth_place' => [
                'required',
                'string',
                'max:100',
            ],

            'birth_date' => [
                'required',
                'date',
                'before_or_equal:today',
            ],

            'education' => [
                'required',
                'in:SD,SMP,SMA/SMK,D1/D2/D3,S1,S2,S3',
            ],

            'pregnancy_weeks' => [
                'required',
                'integer',
                'between:1,42',
            ],

            'password' => [
                'required',
                'confirmed',
                Rules\Password::defaults(),
            ],

        ]);

        // Menghitung usia berdasarkan tanggal lahir
        $age = Carbon::parse($validated['birth_date'])->age;

        // Menyimpan data pengguna
        $user = User::create([

            'name' => $validated['name'],
            'email' => $validated['email'],
            'phone' => $validated['phone'],

            'birth_place' => $validated['birth_place'],
            'birth_date' => $validated['birth_date'],
            'education' => $validated['education'],

            'pregnancy_weeks' => $validated['pregnancy_weeks'],

            'password' => $validated['password'],

        ]);

        event(new Registered($user));

        Auth::login($user);

        return redirect(route('dashboard', absolute: false));
    }
}
