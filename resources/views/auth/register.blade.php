<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Toolsme - Register</title>

    <!-- Google Fonts -->
    <link href="https://fonts.googleapis.com" rel="preconnect">
    <link crossorigin href="https://fonts.gstatic.com" rel="preconnect">
    <link href="https://fonts.googleapis.com/css2?family=Hanken+Grotesk:wght@400;500;600&family=JetBrains+Mono:wght@400;500;700&family=Playfair+Display:ital,wght@0,400;0,600;0,700;0,800;1,400&display=swap" rel="stylesheet">

    <!-- Material Icons -->
    <link href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:wght,FILL@100..700,0..1&display=swap" rel="stylesheet">

    <!-- External CSS -->
    <link rel="stylesheet" href="{{ asset('css/login.css') }}">
</head>
<body>

    <!-- Background -->
    <div class="bg-atmosphere">
        <div class="overlay"></div>
        <div class="gradient"></div>
    </div>

    <!-- Main -->
    <main>
        <div class="login-card">

            <!-- Frame -->
            <div class="frame"></div>

            <!-- Plate -->
            <div class="plate">

                <!-- Rivets -->
                <div class="rivet rivet-tl"></div>
                <div class="rivet rivet-tr"></div>
                <div class="rivet rivet-bl"></div>
                <div class="rivet rivet-br"></div>

                <!-- Gears -->
                <span class="material-symbols-outlined gear-deco top-right">settings</span>
                <span class="material-symbols-outlined gear-deco bottom-left">settings</span>

                <!-- Header -->
                <div class="login-header">
                    <h1>Toolsme</h1>
                    <p class="subtitle">Registration Protocol</p>
                    <div class="divider"></div>
                </div>

                <!-- Alert Error -->
                @if(session('error'))
                    <div class="alert alert-error">
                        <span class="material-symbols-outlined" style="font-size:20px;">error</span>
                        {{ session('error') }}
                    </div>
                @endif

                <!-- Validation Errors -->
                @if($errors->any())
                    <div class="alert alert-error">
                        <span class="material-symbols-outlined" style="font-size:20px;">warning</span>
                        <ul style="list-style:disc; padding-left:20px; margin:0;">
                            @foreach($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif

                <!-- Form Register -->
                <form class="login-form" action="{{ route('register') }}" method="POST">
                    @csrf

                    <!-- Nama -->
                    <div class="form-group">
                        <label>Nama Lengkap</label>
                        <div class="input-wrapper">
                            <span class="material-symbols-outlined icon">badge</span>
                            <input type="text" name="name" value="{{ old('name') }}" required placeholder="Masukkan nama">
                        </div>
                    </div>

                    <!-- Email -->
                    <div class="form-group">
                        <label>Email</label>
                        <div class="input-wrapper">
                            <span class="material-symbols-outlined icon">mail</span>
                            <input type="email" name="email" value="{{ old('email') }}" required placeholder="Masukkan email">
                        </div>
                    </div>

                    <!-- Password -->
                    <div class="form-group">
                        <label>Password</label>
                        <div class="input-wrapper">
                            <span class="material-symbols-outlined icon">lock</span>
                            <input type="password" name="password" required placeholder="Minimal 8 karakter">
                        </div>
                    </div>

                    <!-- Konfirmasi Password -->
                    <div class="form-group">
                        <label>Konfirmasi Password</label>
                        <div class="input-wrapper">
                            <span class="material-symbols-outlined icon">lock_reset</span>
                            <input type="password" name="password_confirmation" required placeholder="Ulangi password">
                        </div>
                    </div>

                    <!-- Tombol Submit -->
                    <button type="submit" class="btn-auth" style="margin-top: 10px;">
                        <div class="highlight"></div>
                        <div class="content">
                            <span class="material-symbols-outlined icon">person_add</span>
                            Daftar Sekarang
                        </div>
                    </button>
                </form>

                <!-- Footer Links -->
                <div class="login-footer">
                    <p>
                        Sudah punya akun?
                        <a href="{{ route('login') }}">Login di sini</a>
                    </p>
                </div>

            </div>
        </div>
    </main>

    <!-- Page Footer -->
    <footer class="page-footer">
        <div class="container">
            <div class="brand">Toolsme</div>
            <div class="copyright">&copy; 2026 Toolsme Engineering Works. All Rights Reserved.</div>
        </div>
    </footer>

</body>
</html>