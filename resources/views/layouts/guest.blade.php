<!doctype html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Masuk - SI-POS</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
    <style>
        body { font-family: 'Plus Jakarta Sans', sans-serif; background: #f3f7f4; min-height: 100vh; margin: 0; }
        .auth-wrap { min-height: 100vh; display: grid; grid-template-columns: 1.1fr 1fr; }
        .auth-hero {
            background: linear-gradient(160deg, #0f5132 0%, #198754 60%, #6fbf8f 100%);
            color: #fff; padding: 56px; display: flex; flex-direction: column; justify-content: space-between;
            position: relative; overflow: hidden;
        }
        .auth-hero::after {
            content: ''; position: absolute; width: 420px; height: 420px; border-radius: 50%;
            background: rgba(255,255,255,.06); right: -120px; bottom: -120px;
        }
        .auth-hero .brand { display: flex; align-items: center; gap: 14px; }
        .brand-mark { width: 52px; height: 52px; border-radius: 16px; background: rgba(255,255,255,.18); display: grid; place-items: center; font-size: 26px; }
        .brand h1 { margin: 0; font-size: 28px; font-weight: 800; }
        .brand p { margin: 2px 0 0; font-size: 13px; color: rgba(255,255,255,.8); }
        .hero-main { max-width: 520px; position: relative; z-index: 1; }
        .hero-main h2 { font-size: 40px; font-weight: 800; line-height: 1.2; margin: 0 0 16px; }
        .hero-main p { font-size: 16px; color: rgba(255,255,255,.88); line-height: 1.8; margin: 0; }
        .hero-points { display: grid; gap: 14px; margin-top: 28px; }
        .hero-point { display: flex; align-items: flex-start; gap: 12px; font-size: 14px; color: rgba(255,255,255,.9); }
        .hero-point .bi { font-size: 18px; margin-top: 1px; }
        .hero-foot { font-size: 12px; color: rgba(255,255,255,.65); position: relative; z-index: 1; }
        .auth-form-side { display: flex; align-items: center; justify-content: center; padding: 40px 24px; }
        .auth-card { width: 100%; max-width: 440px; }
        .auth-card .badge-top { display: inline-flex; align-items: center; gap: 8px; background: #e8f5e9; color: #146c43; padding: 8px 14px; border-radius: 999px; font-size: 12px; font-weight: 700; margin-bottom: 18px; }
        .auth-card h3 { font-size: 28px; font-weight: 800; color: #1f2d3d; margin: 0 0 8px; }
        .auth-card .sub { color: #6c7a89; margin-bottom: 28px; font-size: 14px; line-height: 1.7; }
        .form-label { font-weight: 600; font-size: 13px; color: #34495e; }
        .form-control { border-radius: 12px; padding: 12px 14px; border: 1px solid #dbe3ea; }
        .form-control:focus { border-color: #86c9a8; box-shadow: 0 0 0 .2rem rgba(25,135,84,.1); }
        .btn-brand { background: #198754; color: #fff; border: none; padding: 13px 18px; border-radius: 12px; font-weight: 700; width: 100%; font-size: 15px; }
        .btn-brand:hover { background: #146c43; color: #fff; }
        .input-icon { position: relative; }
        .input-icon .bi { position: absolute; left: 14px; top: 50%; transform: translateY(-50%); color: #8a97a3; }
        .input-icon .form-control { padding-left: 42px; }
        @media (max-width: 991.98px) {
            .auth-wrap { grid-template-columns: 1fr; }
            .auth-hero { padding: 36px 28px; min-height: auto; }
            .hero-main h2 { font-size: 30px; }
            .hero-foot { margin-top: 28px; }
        }
    </style>
</head>
<body>
    @yield('content')
</body>
</html>
