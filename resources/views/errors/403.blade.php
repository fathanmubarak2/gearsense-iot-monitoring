<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>{{ __('403 - Akses Ditolak | Gearsense Monitoring') }}</title>
  <link rel="icon" href="{{ asset('favicon.ico') }}" sizes="48x48">
  <link rel="icon" type="image/png" sizes="192x192" href="{{ asset('assets/favicon-192.png') }}">
  <link rel="apple-touch-icon" href="{{ asset('assets/favicon-192.png') }}">
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://api.fontshare.com/v2/css?f[]=general-sans@400,500,600,700,800&display=swap" rel="stylesheet">
  <style>
    * { box-sizing: border-box; margin: 0; padding: 0; font-family: 'General Sans', -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, sans-serif; }
    body {
      min-height: 100vh;
      background: #eef7f1;
      color: #0f172a;
      display: flex;
      align-items: center;
      justify-content: center;
      padding: 24px;
    }
    .card {
      max-width: 480px;
      width: 100%;
      background: #ffffff;
      border-radius: 18px;
      padding: 36px 32px;
      text-align: center;
      border: 1px solid #fecaca;
      box-shadow: 0 20px 35px -10px rgba(15, 23, 42, 0.12);
    }
    .code {
      display: inline-block;
      font-size: 13px;
      font-weight: 800;
      letter-spacing: 0.08em;
      color: #dc2626;
      background: #fef2f2;
      border: 1px solid #fecaca;
      padding: 5px 14px;
      border-radius: 999px;
      margin-bottom: 16px;
    }
    h1 {
      font-size: 24px;
      font-weight: 800;
      color: #143328;
      margin-bottom: 10px;
    }
    p {
      font-size: 14px;
      color: #475569;
      line-height: 1.6;
      margin-bottom: 24px;
    }
    .actions {
      display: flex;
      justify-content: center;
      gap: 12px;
      flex-wrap: wrap;
    }
    .btn-primary {
      display: inline-flex;
      align-items: center;
      justify-content: center;
      background: #156347;
      color: #ffffff;
      font-weight: 700;
      font-size: 13.5px;
      padding: 10px 20px;
      border-radius: 10px;
      text-decoration: none;
    }
    .btn-primary:hover { background: #104d37; }
  </style>
</head>
<body>
  <div class="card">
    <div class="code">{{ __('HTTP 403 • AKSES DITOLAK') }}</div>
    <h1>{{ __('Tidak Memiliki Izin Akses') }}</h1>
    <p>{{ $message ?? __('Halaman atau tindakan ini hanya dapat diakses oleh Administrator.') }}</p>
    <div class="actions">
      <a href="{{ route('dashboard') }}" class="btn-primary">{{ __('Kembali ke Dashboard') }}</a>
    </div>
  </div>
</body>
</html>
