<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Daftar Akun — Lakost</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&family=Sora:wght@700;800&display=swap" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
    <style>
        :root { --primary:#1D4ED8; --primary-dark:#1E3A8A; --accent:#0EA5E9; }
        body { font-family:'Plus Jakarta Sans',sans-serif; background:#EFF6FF; min-height:100vh; display:flex; align-items:center; justify-content:center; padding:2rem; }
        .register-box { background:#fff; border-radius:20px; padding:2.5rem; max-width:480px; width:100%; box-shadow:0 4px 30px rgba(29,78,216,.1); }
        .register-box h2 { font-family:'Sora',sans-serif; color:var(--primary-dark); font-size:1.8rem; }
        .form-control-lakost { border:2px solid #E2E8F0; border-radius:10px; padding:.7rem 1rem; width:100%; font-family:'Plus Jakarta Sans',sans-serif; transition:border-color .2s, box-shadow .2s; }
        .form-control-lakost:focus { border-color:#3B82F6; box-shadow:0 0 0 3px rgba(59,130,246,.15); outline:none; }
        .btn-register { background:linear-gradient(135deg,var(--primary-dark),var(--primary)); color:#fff; border:none; border-radius:12px; padding:.85rem; width:100%; font-weight:700; font-size:1rem; cursor:pointer; transition:all .2s; }
        .btn-register:hover { transform:translateY(-2px); box-shadow:0 8px 20px rgba(29,78,216,.4); }
        @keyframes fadeUp { from{opacity:0;transform:translateY(20px)}to{opacity:1;transform:translateY(0)} }
        .register-box { animation: fadeUp .4s ease; }
    </style>
</head>
<body>
    <div class="register-box">
        <div class="text-center mb-4">
            <div style="font-size:1.8rem;font-family:'Sora',sans-serif;font-weight:800;color:var(--primary-dark);">
                <i class="bi bi-building"></i> Lakost<span style="color:var(--accent)">.</span>
            </div>
            <h2 class="mt-2">Buat Akun Baru</h2>
            <p class="text-muted small">Daftar sebagai <strong>{{ ucfirst($role) }}</strong></p>
        </div>

        @if($errors->any())
            <div style="background:#FEE2E2;border-left:4px solid #EF4444;color:#991B1B;border-radius:10px;padding:.8rem 1rem;margin-bottom:1rem;font-size:.88rem;">
                @foreach($errors->all() as $error)
                    <div><i class="bi bi-x-circle me-1"></i>{{ $error }}</div>
                @endforeach
            </div>
        @endif

        <form method="POST" action="{{ route('register') }}">
            @csrf
            <input type="hidden" name="role" value="{{ $role }}">

            <div class="mb-3">
                <label class="form-label fw-semibold small">Nama Lengkap</label>
                <input type="text" name="name" class="form-control-lakost" placeholder="Nama lengkap Anda" value="{{ old('name') }}" required>
            </div>
            <div class="mb-3">
                <label class="form-label fw-semibold small">Email</label>
                <input type="email" name="email" class="form-control-lakost" placeholder="email@anda.com" value="{{ old('email') }}" required>
            </div>
            <div class="mb-3">
                <label class="form-label fw-semibold small">Password</label>
                <input type="password" name="password" class="form-control-lakost" placeholder="Min. 6 karakter" required>
            </div>
            <div class="mb-4">
                <label class="form-label fw-semibold small">Konfirmasi Password</label>
                <input type="password" name="password_confirmation" class="form-control-lakost" placeholder="Ulangi password" required>
            </div>

            <button type="submit" class="btn-register">
                <i class="bi bi-person-plus me-1"></i> Buat Akun {{ ucfirst($role) }}
            </button>
        </form>

        <p class="text-center mt-3 small text-muted">
            Sudah punya akun?
            <a href="{{ route('login.form', $role) }}" style="color:var(--primary);font-weight:600;">Login di sini</a>
        </p>
        <p class="text-center small">
            <a href="{{ route('login.role') }}" class="text-muted">← Kembali pilih role</a>
        </p>
    </div>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
