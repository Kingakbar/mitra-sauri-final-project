<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>Login - LPK Mitra Sauri</title>
    <link rel="icon" href="{{ asset('asset/msuri.png') }}" type="image/png">
    @vite('resources/css/login.css')
</head>

<body>

    <div class="card">
        <div class="logo-area">
            <div class="logo-circle">MS</div>
            <div class="brand">LPK MITRA SAURI</div>
            <div class="brand-sub">Lembaga Pelatihan Kerja Profesional</div>
        </div>

        <h2>Selamat Datang</h2>
        <p class="sub">Masuk ke akun Anda</p>


        @if (session('error'))
            <div class="toast" style="display:block; color:red;">
                {{ session('error') }}
            </div>
        @endif


        <form method="POST" action="{{ route('login.process') }}">
            @csrf

            <div class="field">
                <label for="email">Email / Username</label>
                <input type="text" name="email" id="email" placeholder="Masukkan email Anda" required />
            </div>

            <div class="field">
                <label for="pass">Kata Sandi</label>
                <input type="password" name="password" id="pass" placeholder="Masukkan kata sandi" required />
                <div class="forgot"><a href="#">Lupa kata sandi?</a></div>
            </div>


            <button type="submit" class="btn">Masuk</button>

        </form>
    </div>




</body>

</html>
