<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login - Royalti App</title>
    {{-- Google Fonts & Bootstrap 5 --}}
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700&display=swap" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" rel="stylesheet">

    <style>
        body {
            font-family: 'Plus Jakarta Sans', sans-serif;
            background-color: #F8FAFC;
            color: #1E293B;
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            margin: 0;
            padding: 1.5rem;
        }

        .login-card {
            background: #FFFFFF;
            border-radius: 1rem;
            border: 1px solid #E2E8F0;
            box-shadow: 0 10px 25px -5px rgba(0, 0, 0, 0.05), 0 8px 10px -6px rgba(0, 0, 0, 0.01);
            width: 100%;
            max-width: 440px;
            padding: 2.5rem;
        }

        .brand-logo-badge {
            width: 52px;
            height: 52px;
            background: linear-gradient(135deg, #1E4D3D 0%, #0F3025 100%);
            border-radius: 0.85rem;
            display: flex;
            align-items: center;
            justify-content: center;
            color: #7ED957;
            font-size: 1.5rem;
            margin-bottom: 1.25rem;
        }

        .btn-primary-custom {
            background-color: #1E4D3D;
            border-color: #1E4D3D;
            color: #FFFFFF;
            font-weight: 600;
            padding: 0.75rem 1.25rem;
            border-radius: 0.5rem;
            transition: all 0.2s ease;
        }

        .btn-primary-custom:hover, .btn-primary-custom:focus {
            background-color: #15382c;
            border-color: #15382c;
            color: #FFFFFF;
        }

        .form-control:focus, .form-select:focus {
            border-color: #1E4D3D;
            box-shadow: 0 0 0 0.25rem rgba(30, 77, 61, 0.15);
        }

        .form-check-input:checked {
            background-color: #1E4D3D;
            border-color: #1E4D3D;
        }
    </style>
</head>
<body>

    <div class="login-card">
        <div class="brand-logo-badge">
            <i class="bi bi-music-note-beamed"></i>
        </div>

        <h4 class="fw-bold text-dark mb-1">ROYALTI APP</h4>
        <p class="text-secondary small mb-4">Sistem Informasi &amp; Manajemen Royalti Musik</p>

        {{-- Toast Alert --}}
        @if(session('toast'))
            <div class="alert alert-{{ session('toast.variant') === 'success' ? 'success' : (session('toast.variant') === 'danger' ? 'danger' : 'info') }} alert-dismissible fade show small rounded-3 mb-3" role="alert">
                <strong>{{ session('toast.title') }}:</strong> {{ session('toast.message') }}
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        @endif

        {{-- Validation Error Alert --}}
        @if($errors->any())
            <div class="alert alert-danger alert-dismissible fade show small rounded-3 mb-3" role="alert">
                <i class="bi bi-exclamation-triangle-fill me-1"></i>
                {{ $errors->first() }}
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        @endif

        <form action="{{ route('login') }}" method="POST">
            @csrf

            <div class="mb-3">
                <label for="email" class="form-label small fw-semibold text-dark">Alamat Email</label>
                <div class="input-group">
                    <span class="input-group-text bg-light border-end-0 text-muted"><i class="bi bi-envelope"></i></span>
                    <input type="email" name="email" id="email"
                           class="form-control border-start-0 @error('email') is-invalid @enderror"
                           value="{{ old('email') }}" placeholder="nama@royalti.app" required autofocus>
                </div>
            </div>

            <div class="mb-3">
                <label for="password" class="form-label small fw-semibold text-dark">Password</label>
                <div class="input-group">
                    <span class="input-group-text bg-light border-end-0 text-muted"><i class="bi bi-lock"></i></span>
                    <input type="password" name="password" id="password"
                           class="form-control border-start-0 @error('password') is-invalid @enderror"
                           placeholder="••••••••" required>
                </div>
            </div>

            <div class="d-flex align-items-center justify-content-between mb-4">
                <div class="form-check mb-0">
                    <input class="form-check-input" type="checkbox" name="remember" id="remember" {{ old('remember') ? 'checked' : '' }}>
                    <label class="form-check-label small text-secondary" for="remember">
                        Ingat Saya
                    </label>
                </div>
            </div>

            <button type="submit" class="btn btn-primary-custom w-100 py-2">
                <i class="bi bi-box-arrow-in-right me-1"></i> Masuk Ke Sistem
            </button>
        </form>

        <div class="mt-4 pt-3 border-top text-center">
            <small class="text-muted" style="font-size: 0.75rem;">
                Royalti App &copy; {{ date('Y') }} • Secured Authentication
            </small>
        </div>
    </div>

    <script href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
