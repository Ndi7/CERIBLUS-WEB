
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Daftar Akun - CERIBLUS</title>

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
            justify-content: center;
            align-items: center;
            padding: 30px 18px;
            animation: fadeIn .8s ease;
        }

        .auth-card {
            width: 100%;
            max-width: 460px;
            background: white;
            border-radius: 27px;
            padding: 32px 38px;
            box-shadow: 0 12px 40px rgba(39,75,53,.10);
            animation: fadeUp .8s ease;
        }

        .auth-input {
            width: 100%;
            height: 53px;
            padding: 0 16px;
            border: 1px solid #e5e7e5;
            border-radius: 13px;
            outline: none;
            background: white;
            font-size: 15px;
            transition: .3s;
        }

        .auth-input:focus {
            border-color: #286b50;
            box-shadow: 0 0 0 3px rgba(40,107,80,.09);
        }

        .auth-input.is-invalid {
            border-color: #dc2626;
        }

        .auth-button {
            width: 100%;
            padding: 16px;
            background: #286b50;
            color: white;
            border-radius: 50px;
            font-size: 16px;
            font-weight: bold;
            transition: .3s;
            cursor: pointer;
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
            border-bottom: 2px solid #eee;
        }

        .auth-tab.active {
            color: #173f2d;
            border-bottom: 3px solid #286b50;
        }

        .error-message {
            color: #dc2626;
            font-size: 12px;
            margin-top: 5px;
        }

        .section-label {
            font-size: 12px;
            font-weight: bold;
            color: #286b50;
            margin-bottom: 9px;
            letter-spacing: .5px;
        }

        .age-info {
            background: #f0f7f2;
            border-radius: 10px;
            padding: 11px 14px;
            color: #286b50;
            font-size: 13px;
            margin-top: 8px;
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

        @media(max-width:480px) {
            .auth-card { padding: 28px 23px; }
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
        <div class="text-center mb-5">

            <img
                src="{{ asset('images/Logo-ceriblus.png') }}"
                alt="Logo CERIBLUS"
                class="w-16 h-16 object-contain mx-auto mb-2"
            >

            <h1 class="text-2xl font-extrabold text-[#173f2d]">
                CERIBLUS
            </h1>

            <p class="text-sm text-gray-500 mt-1">
                Mulai Persiapan Masa Nifas Anda
            </p>

        </div>

        <!-- TAB -->
        <div class="grid grid-cols-2 mb-6">

            <a href="{{ route('register') }}" class="auth-tab active">
                Daftar
            </a>

            <a href="{{ route('login') }}" class="auth-tab">
                Masuk
            </a>

        </div>

        <!-- REGISTER FORM -->
        <form method="POST" action="{{ route('register') }}">

            @csrf

            <!-- DATA IDENTITAS -->
            <p class="section-label">DATA IDENTITAS DIRI</p>

            <div class="space-y-3">

                <!-- NAMA -->
                <div>
                    <input
                        type="text"
                        name="name"
                        value="{{ old('name') }}"
                        placeholder="Nama Lengkap"
                        required
                        autocomplete="name"
                        class="auth-input @error('name') is-invalid @enderror"
                    >

                    @error('name')
                        <p class="error-message">{{ $message }}</p>
                    @enderror
                </div>

                <!-- EMAIL -->
                <div>
                    <input
                        type="email"
                        name="email"
                        value="{{ old('email') }}"
                        placeholder="Alamat Email"
                        required
                        autocomplete="email"
                        class="auth-input @error('email') is-invalid @enderror"
                    >

                    @error('email')
                        <p class="error-message">{{ $message }}</p>
                    @enderror
                </div>

                <!-- NO HP -->
                <div>
                    <input
                        type="tel"
                        name="phone"
                        value="{{ old('phone') }}"
                        placeholder="Nomor HP / WhatsApp"
                        required
                        autocomplete="tel"
                        class="auth-input @error('phone') is-invalid @enderror"
                    >

                    @error('phone')
                        <p class="error-message">{{ $message }}</p>
                    @enderror
                </div>

                <!-- TEMPAT LAHIR -->
                <div>
                    <input
                        type="text"
                        name="birth_place"
                        value="{{ old('birth_place') }}"
                        placeholder="Tempat Lahir"
                        required
                        class="auth-input @error('birth_place') is-invalid @enderror"
                    >

                    @error('birth_place')
                        <p class="error-message">{{ $message }}</p>
                    @enderror
                </div>

                <!-- TANGGAL LAHIR -->
                <div>
                    <input
                        type="date"
                        name="birth_date"
                        id="birth_date"
                        value="{{ old('birth_date') }}"
                        max="{{ date('Y-m-d') }}"
                        required
                        class="auth-input @error('birth_date') is-invalid @enderror"
                    >

                    @error('birth_date')
                        <p class="error-message">{{ $message }}</p>
                    @enderror

                    <div class="age-info" id="ageInfo">
                        Usia akan dihitung otomatis berdasarkan tanggal lahir.
                    </div>
                </div>

                <!-- PENDIDIKAN -->
                <div>
                    <select
                        name="education"
                        required
                        class="auth-input text-gray-600 @error('education') is-invalid @enderror"
                    >
                        <option value="">Pendidikan Terakhir</option>

                        @foreach ([
                            'SD',
                            'SMP',
                            'SMA/SMK',
                            'D1/D2/D3',
                            'S1',
                            'S2',
                            'S3'
                        ] as $education)
                            <option value="{{ $education }}"
                                {{ old('education') == $education ? 'selected' : '' }}>
                                {{ $education }}
                            </option>
                        @endforeach

                    </select>

                    @error('education')
                        <p class="error-message">{{ $message }}</p>
                    @enderror
                </div>

            </div>

            <!-- DATA KEHAMILAN -->
            <p class="section-label mt-6">DATA KEHAMILAN</p>

            <div class="space-y-3">

                <div>
                    <select
                        name="pregnancy_weeks"
                        required
                        class="auth-input text-gray-600 @error('pregnancy_weeks') is-invalid @enderror"
                    >
                        <option value="">Usia Kehamilan Saat Ini</option>

                        @for ($i = 1; $i <= 42; $i++)
                            <option value="{{ $i }}"
                                {{ old('pregnancy_weeks') == $i ? 'selected' : '' }}>
                                {{ $i }} Minggu
                            </option>
                        @endfor

                    </select>

                    @error('pregnancy_weeks')
                        <p class="error-message">{{ $message }}</p>
                    @enderror
                </div>

            </div>

            <!-- DATA AKUN -->
            <p class="section-label mt-6">KEAMANAN AKUN</p>

            <div class="space-y-3">

                <!-- PASSWORD -->
                <div>
                    <input
                        type="password"
                        name="password"
                        placeholder="Password"
                        required
                        autocomplete="new-password"
                        class="auth-input @error('password') is-invalid @enderror"
                    >

                    @error('password')
                        <p class="error-message">{{ $message }}</p>
                    @enderror
                </div>

                <!-- CONFIRM PASSWORD -->
                <div>
                    <input
                        type="password"
                        name="password_confirmation"
                        placeholder="Konfirmasi Password"
                        required
                        autocomplete="new-password"
                        class="auth-input"
                    >
                </div>

            </div>

            <!-- BUTTON -->
            <button type="submit" class="auth-button mt-6">
                Daftar Akun
            </button>

        </form>

        <!-- FOOTER -->
        <p class="text-center text-sm text-gray-600 mt-6">

            Sudah punya akun?

            <a href="{{ route('login') }}"
               class="font-bold text-[#286b50] hover:underline">
                Masuk di sini
            </a>

        </p>

        <div class="text-center mt-6 pt-5 border-t border-gray-100">

            <a href="{{ url('/') }}"
               class="text-sm text-gray-500 hover:text-[#286b50]">
                ← Kembali ke Beranda
            </a>

        </div>

    </div>

</div>

<script>
    const birthDateInput = document.getElementById('birth_date');
    const ageInfo = document.getElementById('ageInfo');

    function calculateAge() {
        const value = birthDateInput.value;

        if (!value) {
            ageInfo.textContent =
                'Usia akan dihitung otomatis berdasarkan tanggal lahir.';
            return;
        }

        const birthDate = new Date(value + 'T00:00:00');
        const today = new Date();

        if (birthDate > today) {
            ageInfo.textContent = 'Tanggal lahir tidak boleh melebihi hari ini.';
            return;
        }

        let age = today.getFullYear() - birthDate.getFullYear();

        const birthdayNotReached =
            today.getMonth() < birthDate.getMonth() ||
            (
                today.getMonth() === birthDate.getMonth() &&
                today.getDate() < birthDate.getDate()
            );

        if (birthdayNotReached) {
            age--;
        }

        ageInfo.textContent = 'Usia Anda: ' + age + ' tahun';
    }

    birthDateInput.addEventListener('change', calculateAge);

    calculateAge();
</script>

</body>
</html>
