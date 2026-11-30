
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Masuk - CERIBLUS</title>

    @vite(['resources/css/app.css', 'resources/js/app.js'])

    <style>
        * { box-sizing: border-box; }

        body {
            margin: 0;
            font-family: Arial, Helvetica, sans-serif;
            background: #fff0e6;
            color: #26332b;
        }

        .auth-page {
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 35px 18px;
            animation: fadeIn .8s ease;
        }

        .auth-card {
            width: 100%;
            max-width: 460px;
            background: white;
            border-radius: 27px;
            padding: 35px 38px;
            box-shadow: 0 12px 40px rgba(39, 75, 53, .10);
            animation: fadeUp .8s ease;
        }

        .auth-input {
            width: 100%;
            height: 54px;
            border: 1px solid #e5e7e5;
            border-radius: 13px;
            padding: 0 17px;
            font-size: 15px;
            outline: none;
            transition: .3s;
            background: #fff;
        }

        .auth-input:focus {
            border-color: #286b50;
            box-shadow: 0 0 0 3px rgba(40,107,80,.09);
        }

        .auth-button {
            width: 100%;
            padding: 16px;
            border-radius: 50px;
            background: #286b50;
            color: white;
            font-weight: bold;
            font-size: 16px;
            transition: .3s;
        }

        .auth-button:hover {
            background: #173f2d;
            transform: translateY(-2px);
            box-shadow: 0 8px 18px rgba(23,63,45,.18);
        }

        .auth-tab {
            display: block;
            text-align: center;
            padding: 14px 5px;
            color: #777;
            font-weight: bold;
            border-bottom: 2px solid #eeeeee;
            transition: .3s;
        }

        .auth-tab.active {
            color: #173f2d;
            border-bottom: 3px solid #286b50;
        }

        @keyframes fadeIn {
            from { opacity: 0; }
            to { opacity: 1; }
        }

        @keyframes fadeUp {
            from {
                opacity: 0;
                transform: translateY(25px);
            }
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        @media(max-width: 480px) {
            .auth-card { padding: 30px 23px; }
        }

        @media(prefers-reduced-motion: reduce) {
            *, *::before, *::after {
                animation: none !important;
                transition: none !important;
            }
        }
    </style>
</head>

<body>

<div class="auth-page">

    <div class="auth-card">

        <!-- LOGO -->
        <div class="text-center mb-7">

            <img
                src="{{ asset('images/Logo-ceriblus.png') }}"
                alt="Logo CERIBLUS"
                class="w-16 h-16 object-contain mx-auto mb-2"
            >

            <h1 class="text-2xl font-extrabold text-[#173f2d]">
                CERIBLUS
            </h1>

            <p class="text-sm text-gray-500 mt-1">
                Persiapkan Diri untuk Masa Nifas
            </p>

        </div>

        <!-- TAB -->
        <div class="grid grid-cols-2 mb-7">

            <a href="{{ route('register') }}" class="auth-tab">
                Daftar
            </a>

            <a href="{{ route('login') }}" class="auth-tab active">
                Masuk
            </a>

        </div>

        <!-- NOTIFICATION -->
        @if (session('status'))
            <div class="mb-4 p-3 rounded-xl bg-green-50 text-green-700 text-sm">
                {{ session('status') }}
            </div>
        @endif

        <!-- LOGIN FORM -->
        <form method="POST" action="{{ route('login') }}">

            @csrf

            <div class="space-y-4">

                <!-- EMAIL -->
                <div>
                    <input
                        type="email"
                        name="email"
                        value="{{ old('email') }}"
                        placeholder="Alamat Email"
                        required
                        autofocus
                        autocomplete="username"
                        class="auth-input"
                    >

                    @error('email')
                        <p class="text-red-600 text-xs mt-2">{{ $message }}</p>
                    @enderror
                </div>

                <!-- PASSWORD -->
                <div>
                    <input
                        type="password"
                        name="password"
                        placeholder="Password"
                        required
                        autocomplete="current-password"
                        class="auth-input"
                    >

                    @error('password')
                        <p class="text-red-600 text-xs mt-2">{{ $message }}</p>
                    @enderror
                </div>

            </div>

            <!-- REMEMBER & FORGOT -->
            <div class="flex justify-between items-center mt-4 mb-7 text-sm">

                <label class="flex items-center gap-2 text-gray-600">
                    <input type="checkbox" name="remember"
                           class="accent-[#286b50]">
                    Ingat saya
                </label>

                <a href="{{ route('password.request') }}"
                   class="text-[#286b50] font-semibold hover:underline">
                    Lupa Password?
                </a>

            </div>

            <!-- BUTTON -->
            <button type="submit" class="auth-button">
                Masuk
            </button>

        </form>

        <!-- FOOTER -->
        <p class="text-center text-sm text-gray-600 mt-7">

            Belum punya akun?

            <a href="{{ route('register') }}"
               class="font-bold text-[#286b50] hover:underline">
                Daftar di sini
            </a>

        </p>

        <div class="text-center mt-7 pt-5 border-t border-gray-100">

            <a href="{{ url('/') }}"
               class="text-sm text-gray-500 hover:text-[#286b50]">
                ← Kembali ke Beranda
            </a>

        </div>

    </div>

</div>

</body>
</html>
