<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="icon" type="image/png" href="{{ asset('images/logo-mark.png') }}">
<title>Login Admin &middot; Nurul Ikhwan</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body { background:#2F5220; min-height:100vh; display:flex; align-items:center; }
        .login-card { max-width:400px; margin:auto; }
        .btn-primary { background:#548836; border-color:#548836; }
        .btn-primary:hover, .btn-primary:focus { background:#3F6B29; border-color:#3F6B29; }
    </style>
</head>
<body>
    <div class="login-card w-100">
        <div class="card shadow border-0">
            <div class="card-body p-4">
                <div class="text-center mb-3"><img src="{{ asset('images/logo-nurul-ikhwan.png') }}" alt="Logo Masjid Nurul Ikhwan" style="width:120px; height:120px; border-radius:16px;"></div>
                <h4 class="text-center mb-1">Nurul Ikhwan Admin</h4>
                <p class="text-center text-muted small mb-4">Masuk ke panel admin</p>

                @if ($errors->any())
                    <div class="alert alert-danger small">
                        @foreach ($errors->all() as $error)
                            <div>{{ $error }}</div>
                        @endforeach
                    </div>
                @endif

                <form method="POST" action="{{ route('admin-nuris.login') }}">
                    @csrf
                    <div class="mb-3">
                        <label class="form-label">Email</label>
                        <input type="email" name="email" class="form-control" value="{{ old('email') }}" required autofocus>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Password</label>
                        <input type="password" name="password" class="form-control" required>
                    </div>
                    <div class="form-check mb-3">
                        <input class="form-check-input" type="checkbox" name="remember" id="remember">
                        <label class="form-check-label small" for="remember">Ingat saya</label>
                    </div>
                    <button type="submit" class="btn btn-primary w-100">Masuk</button>
                </form>
            </div>
        </div>
    </div>
</body>
</html>
