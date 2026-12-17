@php
  if (!isset($config) || !isset($recipients)) {
      try {
          $config = \App\Models\TelegramConfig::first();
          $recipients = \App\Models\TelegramRecipient::orderBy('id', 'asc')->get();
      } catch (\Throwable $e) {
          $config = null;
          $recipients = collect([]);
      }
  }
  $currentRole = session('gearsense_role', 'OPERATOR');
  $isAdmin = ($currentRole === 'ADMINISTRATOR');
  $currentUser = session('gearsense_user', ($isAdmin ? 'Administrator Sistem' : 'Operator'));
  $hasBotToken = $hasBotToken ?? !empty($config && $config->bot_token);
  $maskedBotToken = $maskedBotToken ?? ($config ? $config->masked_token : '');
@endphp
<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0, viewport-fit=cover">
  <title>Gearsense - Konfigurasi Notifikasi Telegram</title>
  
  <!-- Font: General Sans (Fontshare CDN) -->
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://api.fontshare.com/v2/css?f[]=general-sans@400,500,600,700,800&display=swap" rel="stylesheet">
  <script src="https://unpkg.com/lucide@latest"></script>

  <!-- Framework: Bootstrap 5 -->
  @include('partials.frameworks')

  <style>
    @font-face {
      font-family: 'General Sans';
      src: url('https://cdn.fontshare.com/wf/MFQT7HFGCR2L5ULQTW6YXYZXXHMPKLJ3/YWQ244D6TACUX5JBKATPOW5I5MGJ3G73/7YY3ZAAE3TRV2LANYOLXNHTPHLXVWTKH.woff2') format('woff2');
      font-weight: 400; font-display: swap; font-style: normal;
    }
    @font-face {
      font-family: 'General Sans';
      src: url('https://cdn.fontshare.com/wf/3RZHWSNONLLWJK3RLPEKUZOMM56GO4LJ/BPDRY7AHVI3MCDXXVXTQQ76H3UXA63S3/SB2OEB6IKZPRR6JT4GFJ2TFT6HBB6AZN.woff2') format('woff2');
      font-weight: 500; font-display: swap; font-style: normal;
    }
    @font-face {
      font-family: 'General Sans';
      src: url('https://cdn.fontshare.com/wf/K46YRH762FH3QJ25IQM3VAXAKCHEXXW4/ISLWQPUZHZF33LRIOTBMFOJL57GBGQ4B/3ZLMEXZEQPLTEPMHTQDAUXP5ZZXCZAEN.woff2') format('woff2');
      font-weight: 600; font-display: swap; font-style: normal;
    }
    @font-face {
      font-family: 'General Sans';
      src: url('https://cdn.fontshare.com/wf/KWXO5X3YW4X7OLUMPO4X24HQJGJU7E2Q/VOWUQZS3YLP66ZHPTXAFSH6YACY4WJHT/NIQ54PVBBIWVK3PFSOIOUJSXIJ5WTNDP.woff2') format('woff2');
      font-weight: 700; font-display: swap; font-style: normal;
    }

    * {
      box-sizing: border-box;
      margin: 0;
      padding: 0;
      font-family: 'General Sans', sans-serif;
    }

    body {
      background-color: #ffffff;
      color: #0f172a;
      line-height: 1.5;
      overflow-x: auto;
      overflow-y: hidden;
      width: 1920px;
      height: 100vh;
      font-family: 'General Sans', sans-serif;
    }

    .app-container {
      display: flex;
      width: 1920px;
      height: 100vh;
      overflow: hidden;
    }

    .main-content {
      flex: 1;
      padding: 24px 36px 36px 36px;
      overflow-y: auto;
      background: #ffffff;
      height: 100vh;
      scrollbar-width: thin;
      scrollbar-color: #cbd5e1 transparent;
    }

    .main-content::-webkit-scrollbar { width: 6px; }
    .main-content::-webkit-scrollbar-thumb { background: #cbd5e1; border-radius: 4px; }

    /* TOP BAR PILL */
    .topbar-pill-container {
      display: flex;
      justify-content: flex-end;
      margin-bottom: 20px;
    }
    .topbar-pill {
      background: #ffffff;
      border: 1px solid #e2e8f0;
      box-shadow: 0 2px 6px rgba(15, 23, 42, 0.04);
      border-radius: 9999px;
      padding: 6px 18px;
      display: inline-flex;
      align-items: center;
      gap: 12px;
      font-size: 13.5px;
      color: #334155;
    }
    .topbar-pill .separator { color: #cbd5e1; }
    .topbar-pill .time-badge {
      display: flex;
      align-items: center;
      gap: 6px;
      color: #156347;
      font-weight: 700;
    }

    /* SECTION TITLE */
    .section-title {
      font-size: 15px;
      font-weight: 700 !important;
      color: #0f172a;
      text-transform: uppercase;
      letter-spacing: 0.4px;
      margin-bottom: 14px;
      display: flex;
      align-items: center;
      gap: 8px;
    }

    /* CARDS */
    .clean-card {
      background: #ffffff;
      border: 1px solid #e2e8f0;
      border-radius: 18px;
      padding: 24px 28px;
      box-shadow: 0 4px 16px -2px rgba(15, 23, 42, 0.05);
      transition: box-shadow 0.2s ease;
    }
    .clean-card:hover {
      box-shadow: 0 8px 24px -4px rgba(15, 23, 42, 0.08);
    }

    .clean-card-header {
      display: flex;
      align-items: center;
      justify-content: space-between;
      margin-bottom: 18px;
      padding-bottom: 14px;
      border-bottom: 1px solid #f1f5f9;
    }
    .clean-card-title {
      font-size: 16px;
      font-weight: 700;
      color: #0f172a;
      display: flex;
      align-items: center;
      gap: 10px;
    }

    /* STATUS BANNER */
    .status-banner {
      display: flex;
      align-items: center;
      justify-content: space-between;
      background: linear-gradient(135deg, #eef7f1 0%, #e6fffa 100%);
      border: 1px solid #b7dfc8;
      border-radius: 16px;
      padding: 18px 24px;
      margin-bottom: 22px;
    }
    .status-banner-left {
      display: flex;
      align-items: center;
      gap: 14px;
    }
    .status-banner-icon {
      width: 44px;
      height: 44px;
      border-radius: 12px;
      background: #156347;
      color: #ffffff;
      display: flex;
      align-items: center;
      justify-content: center;
      flex-shrink: 0;
    }
    .status-banner-text h4 {
      font-size: 15px;
      font-weight: 700;
      color: #143328;
      margin-bottom: 2px;
    }
    .status-banner-text p {
      font-size: 13px;
      color: #156347;
      margin: 0;
    }

    /* SWITCH TOGGLE */
    .switch-container {
      display: flex;
      align-items: center;
      gap: 12px;
    }
    .switch {
      position: relative;
      display: inline-block;
      width: 48px;
      height: 26px;
    }
    .switch input { opacity: 0; width: 0; height: 0; }
    .slider {
      position: absolute;
      cursor: pointer;
      top: 0; left: 0; right: 0; bottom: 0;
      background-color: #cbd5e1;
      transition: .3s;
      border-radius: 26px;
    }
    .slider:before {
      position: absolute;
      content: "";
      height: 20px;
      width: 20px;
      left: 3px;
      bottom: 3px;
      background-color: white;
      transition: .3s;
      border-radius: 50%;
      box-shadow: 0 1px 3px rgba(0,0,0,0.2);
    }
    input:checked + .slider { background-color: #156347; }
    input:checked + .slider:before { transform: translateX(22px); }

    /* 2 COLUMNS GRID */
    .grid-two-cols {
      display: grid;
      grid-template-columns: 1fr 1.15fr;
      gap: 22px;
      margin-bottom: 22px;
    }

    /* FORMS */
    .form-group {
      margin-bottom: 16px;
    }
    .form-label {
      display: block;
      font-size: 13.5px;
      font-weight: 700;
      color: #334155;
      margin-bottom: 6px;
    }
    .form-input {
      width: 100%;
      height: 44px;
      padding: 0 14px;
      border: 1px solid #cbd5e1;
      border-radius: 10px;
      font-size: 14px;
      color: #0f172a;
      background: #ffffff;
      transition: all 0.2s ease;
      outline: none;
    }
    .form-input:focus {
      border-color: #156347;
      box-shadow: 0 0 0 3px rgba(21, 99, 71, 0.15);
    }
    .form-help {
      display: block;
      font-size: 12px;
      color: #64748b;
      margin-top: 5px;
    }

    /* CHECKBOX GROUP */
    .checkbox-pill-group {
      display: flex;
      flex-direction: column;
      gap: 10px;
      margin-top: 8px;
    }
    .checkbox-pill {
      display: flex;
      align-items: center;
      gap: 10px;
      background: #f8fafc;
      border: 1px solid #e2e8f0;
      border-radius: 10px;
      padding: 10px 14px;
      cursor: pointer;
      transition: all 0.15s ease;
    }
    .checkbox-pill:hover {
      background: #f1f5f9;
      border-color: #cbd5e1;
    }
    .checkbox-pill input[type="checkbox"] {
      width: 18px;
      height: 18px;
      accent-color: #156347;
      cursor: pointer;
    }
    .checkbox-pill span {
      font-size: 13.5px;
      font-weight: 600;
      color: #1e293b;
    }

    /* BUTTONS */
    .btn-primary-gs {
      background: #156347;
      color: #ffffff;
      border: none;
      border-radius: 10px;
      padding: 11px 22px;
      font-size: 13.5px;
      font-weight: 700;
      display: inline-flex;
      align-items: center;
      gap: 8px;
      cursor: pointer;
      transition: all 0.2s ease;
    }
    .btn-primary-gs:hover {
      background: #12563d;
      transform: translateY(-1px);
      box-shadow: 0 4px 12px rgba(21, 99, 71, 0.25);
    }

    .btn-outline-gs {
      background: #ffffff;
      color: #156347;
      border: 1px solid #156347;
      border-radius: 10px;
      padding: 10px 20px;
      font-size: 13.5px;
      font-weight: 700;
      display: inline-flex;
      align-items: center;
      gap: 8px;
      cursor: pointer;
      transition: all 0.2s ease;
    }
    .btn-outline-gs:hover {
      background: #eef7f1;
      transform: translateY(-1px);
    }

    .btn-sm-danger {
      background: #fef2f2;
      color: #ef4444;
      border: 1px solid #fecaca;
      border-radius: 8px;
      padding: 5px 10px;
      font-size: 12px;
      font-weight: 700;
      display: inline-flex;
      align-items: center;
      gap: 4px;
      cursor: pointer;
      transition: all 0.15s ease;
    }
    .btn-sm-danger:hover {
      background: #ef4444;
      color: #ffffff;
    }

    .btn-sm-ping {
      background: #eef7f1;
      color: #156347;
      border: 1px solid #b7dfc8;
      border-radius: 8px;
      padding: 5px 10px;
      font-size: 12px;
      font-weight: 700;
      display: inline-flex;
      align-items: center;
      gap: 4px;
      cursor: pointer;
      transition: all 0.15s ease;
    }
    .btn-sm-ping:hover {
      background: #156347;
      color: #ffffff;
    }

    /* RECIPIENT TABLE */
    .recipients-table {
      width: 100%;
      border-collapse: collapse;
      font-size: 13px;
    }
    .recipients-table th {
      background: #f8fafc;
      color: #475569;
      font-weight: 700;
      padding: 10px 14px;
      text-align: left;
      border-bottom: 2px solid #e2e8f0;
    }
    .recipients-table td {
      padding: 12px 14px;
      border-bottom: 1px solid #f1f5f9;
      vertical-align: middle;
    }
    .recipients-table tr:hover td {
      background: #fafafa;
    }

    /* GUIDE SECTION (3 SIMPLE STEPS) */
    .guide-grid {
      display: grid;
      grid-template-columns: 1fr 1fr 1fr;
      gap: 16px;
    }
    .guide-box {
      background: #f8fafc;
      border: 1px solid #e2e8f0;
      border-radius: 14px;
      padding: 18px 20px;
      display: flex;
      gap: 14px;
      align-items: flex-start;
    }
    .guide-step-num {
      width: 32px;
      height: 32px;
      border-radius: 50%;
      background: #156347;
      color: #ffffff;
      font-weight: 700;
      font-size: 14px;
      display: flex;
      align-items: center;
      justify-content: center;
      flex-shrink: 0;
    }
    .guide-box h5 {
      font-size: 14px;
      font-weight: 700;
      color: #0f172a;
      margin-bottom: 4px;
    }
    .guide-box p {
      font-size: 12.5px;
      color: #64748b;
      margin: 0;
      line-height: 1.45;
    }

    /* MODAL */
    .custom-modal-backdrop {
      position: fixed;
      top: 0; left: 0; width: 100vw; height: 100vh;
      background: rgba(15, 23, 42, 0.45);
      backdrop-filter: blur(4px);
      z-index: 99999;
      display: none;
      align-items: center;
      justify-content: center;
    }
    .custom-modal-box {
      background: #ffffff;
      border-radius: 18px;
      width: 480px;
      max-width: 90vw;
      box-shadow: 0 20px 40px rgba(0, 0, 0, 0.15);
      border: 1px solid #e2e8f0;
      overflow: hidden;
      animation: modalSlide 0.2s ease-out;
    }
    @keyframes modalSlide {
      from { transform: translateY(16px); opacity: 0; }
      to { transform: translateY(0); opacity: 1; }
    }
    .custom-modal-header {
      background: #eef7f1;
      padding: 18px 22px;
      border-bottom: 1px solid #d7eadf;
      display: flex;
      justify-content: space-between;
      align-items: center;
    }
    .custom-modal-header h5 {
      font-size: 15px;
      font-weight: 700;
      color: #143328;
      margin: 0;
      display: flex;
      align-items: center;
      gap: 8px;
    }
    .custom-modal-body {
      padding: 22px;
    }
    .custom-modal-footer {
      background: #f8fafc;
      padding: 14px 22px;
      border-top: 1px solid #e2e8f0;
      display: flex;
      justify-content: flex-end;
      gap: 10px;
    }

    /* TOAST */
    .toast-container-gs {
      position: fixed;
      bottom: 28px;
      right: 28px;
      z-index: 100000;
      display: flex;
      flex-direction: column;
      gap: 8px;
    }
    .toast-gs {
      background: #ffffff;
      border: 1px solid #e2e8f0;
      border-radius: 12px;
      padding: 12px 18px;
      box-shadow: 0 10px 25px rgba(0,0,0,0.1);
      display: flex;
      align-items: center;
      gap: 10px;
      font-size: 13.5px;
      font-weight: 600;
      color: #0f172a;
      min-width: 300px;
      border-left: 4px solid #156347;
      transform: translateY(12px);
      opacity: 0;
      transition: all 0.25s ease;
    }
    .toast-gs.show { transform: translateY(0); opacity: 1; }
    .toast-gs.toast-success { border-left-color: #10b981; }
    .toast-gs.toast-error { border-left-color: #ef4444; }

    /* MOBILE RESPONSIVE: KONFIGURASI TELEGRAM */
    @media (max-width: 992px) {
      .status-banner-text h4 {
        font-size: 13.5px !important;
        line-height: 1.35 !important;
      }

      .status-banner-text p {
        font-size: 11.5px !important;
        line-height: 1.45 !important;
      }

      .switch-container {
        width: 100% !important;
        justify-content: space-between !important;
        padding-top: 8px !important;
        border-top: 1px solid rgba(21, 99, 71, 0.14) !important;
      }

      #monitoringStatusLabel {
        font-size: 12.5px !important;
      }

      .clean-card-header {
        flex-wrap: wrap !important;
        gap: 10px !important;
        margin-bottom: 14px !important;
        padding-bottom: 10px !important;
      }

      .tg-add-recipient-btn {
        padding: 7px 12px !important;
        font-size: 12px !important;
        min-height: 34px !important;
      }

      .form-label {
        font-size: 12.5px !important;
      }

      .form-input {
        height: 40px !important;
        font-size: 13px !important;
      }

      .form-help {
        font-size: 11px !important;
        line-height: 1.4 !important;
      }

      .checkbox-pill {
        padding: 9px 12px !important;
      }

      .checkbox-pill span {
        font-size: 12.5px !important;
      }

      .tg-guide-grid {
        display: grid !important;
        grid-template-columns: 1fr !important;
        grid-auto-flow: row !important;
        grid-auto-columns: auto !important;
        overflow-x: visible !important;
        gap: 10px !important;
        margin: 0 !important;
        padding-bottom: 0 !important;
      }

      .tg-guide-grid .guide-box {
        padding: 12px 14px !important;
        border-radius: 12px !important;
        gap: 10px !important;
      }

      .tg-guide-grid .guide-step-num {
        width: 28px !important;
        height: 28px !important;
        font-size: 12.5px !important;
      }

      .tg-guide-grid .guide-box h5 {
        font-size: 13px !important;
        margin-bottom: 3px !important;
      }

      .tg-guide-grid .guide-box p {
        font-size: 11.5px !important;
        line-height: 1.45 !important;
        margin-bottom: 0 !important;
      }
    }

    @media (max-width: 768px) {
      .tg-recipients-scroll {
        max-height: none !important;
        overflow-x: visible !important;
      }

      .recipients-table,
      .recipients-table tbody {
        display: block !important;
        width: 100% !important;
      }

      .recipients-table thead {
        display: none !important;
      }

      .recipients-table tbody tr {
        display: grid !important;
        grid-template-columns: minmax(0, 1fr) auto !important;
        gap: 8px 10px !important;
        background: #f8fafc !important;
        border: 1px solid #e2e8f0 !important;
        border-radius: 12px !important;
        padding: 12px !important;
        margin-bottom: 10px !important;
      }

      .recipients-table tbody tr:last-child {
        margin-bottom: 0 !important;
      }

      .recipients-table td {
        border-bottom: none !important;
        padding: 0 !important;
      }

      .recipients-table td.tg-rec-name {
        grid-column: 1 !important;
        grid-row: 1 !important;
        min-width: 0 !important;
      }

      .recipients-table td.tg-rec-status {
        grid-column: 2 !important;
        grid-row: 1 !important;
        align-self: start !important;
        text-align: right !important;
      }

      .recipients-table td.tg-rec-chatid {
        grid-column: 1 / -1 !important;
        display: flex !important;
        justify-content: space-between !important;
        align-items: center !important;
        gap: 8px !important;
        background: #ffffff !important;
        border: 1px solid #e2e8f0 !important;
        border-radius: 8px !important;
        padding: 7px 10px !important;
        font-size: 12.5px !important;
      }

      .recipients-table td.tg-rec-chatid::before {
        content: attr(data-label);
        font-family: 'General Sans', sans-serif;
        font-size: 11px;
        font-weight: 700;
        color: #64748b;
      }

      .recipients-table td.tg-rec-actions {
        grid-column: 1 / -1 !important;
        padding-top: 4px !important;
      }

      .tg-rec-action-group {
        display: grid !important;
        grid-template-columns: 1fr auto auto !important;
        gap: 8px !important;
        width: 100% !important;
      }

      .tg-rec-action-group button {
        justify-content: center !important;
        min-height: 34px !important;
        padding: 6px 12px !important;
      }

      .recipients-table tr#emptyRow {
        display: block !important;
        background: #f8fafc !important;
      }

      .recipients-table tr#emptyRow td {
        display: block !important;
        padding: 20px 12px !important;
        font-size: 12px !important;
      }
    }

    @media (max-width: 576px) {
      .tg-form-actions {
        flex-direction: column !important;
        gap: 8px !important;
        margin-top: 18px !important;
      }

      .tg-form-actions .btn-primary-gs,
      .tg-form-actions .btn-outline-gs {
        width: 100% !important;
        justify-content: center !important;
        padding: 10px 14px !important;
        font-size: 13px !important;
      }

      .custom-modal-box {
        width: calc(100vw - 24px) !important;
        max-width: calc(100vw - 24px) !important;
        max-height: 90vh !important;
        overflow-y: auto !important;
        border-radius: 16px !important;
      }

      .custom-modal-header {
        padding: 14px 16px !important;
      }

      .custom-modal-body {
        padding: 16px !important;
      }

      .custom-modal-footer {
        padding: 12px 16px !important;
        flex-wrap: wrap !important;
      }

      .toast-container-gs {
        left: 12px !important;
        right: 12px !important;
        bottom: 16px !important;
      }

      .toast-gs {
        min-width: 0 !important;
        width: 100% !important;
        padding: 11px 14px !important;
        font-size: 12.5px !important;
      }
    }
  </style>
</head>
<body>

  <div class="app-container">
    
    <!-- SIDEBAR -->
    @include('partials.sidebar', ['active' => 'konfigurasi-telegram'])

    <!-- MAIN CONTENT -->
    <main class="main-content">

      <!-- TOP BAR STATUS PILL -->
      <div class="topbar-pill-container">
        <div class="topbar-pill">
          <div class="item">
            <span>Operator: <strong>{{ $currentUser }}</strong></span>
          </div>
          <span class="separator">|</span>
          <div class="item" style="gap: 6px;">
            <span style="font-size: 13px; color: #64748b; font-weight: 600;">Role:</span>
            <span style="font-size: 12px; padding: 3px 12px; border-radius: 6px; font-weight: 700; background: #156347; color: #ffffff; letter-spacing: 0.3px;">
              {{ $isAdmin ? 'Admin' : 'User' }}
            </span>
          </div>
          <span class="separator">|</span>
          <div class="item time-badge">
            <i data-lucide="clock" style="width: 17px; height: 17px;"></i>
            <span id="liveTimestamp">{{ \Carbon\Carbon::now("Asia/Jakarta")->translatedFormat("d M Y, H:i:s") }} WIB</span>
          </div>
        </div>
      </div>

      <!-- SECTION TITLE -->
      <div class="section-title">
        <i data-lucide="send" style="width: 18px; height: 18px; color: #156347;"></i>
        <span>PENGATURAN NOTIFIKASI TELEGRAM</span>
      </div>

      <!-- STATUS BANNER -->
      <div class="status-banner">
        <div class="status-banner-left">
          <div class="status-banner-icon">
            <i data-lucide="bell" style="width: 22px; height: 22px;"></i>
          </div>
          <div class="status-banner-text">
            <h4>Status Sistem Peringatan Dini Telegram</h4>
            <p>Saat aktif, sistem otomatis mengirim notifikasi ke ponsel Anda jika sensor mendeteksi roda gigi abnormal/rusak.</p>
          </div>
        </div>

        <div class="switch-container">
          <span id="monitoringStatusLabel" style="font-size: 13.5px; font-weight: 700; color: {{ ($config && $config->status_monitoring) ? '#156347' : '#64748b' }};">
            {{ ($config && $config->status_monitoring) ? 'Notifikasi Aktif' : 'Notifikasi Nonaktif' }}
          </span>
          <label class="switch">
            <input type="checkbox" id="checkStatusMonitoring" {{ ($config && $config->status_monitoring) ? 'checked' : '' }} onchange="toggleMonitoringSwitch()">
            <span class="slider"></span>
          </label>
        </div>
      </div>

      <!-- 2 COLUMNS: CONFIG FORM & RECIPIENTS TABLE -->
      <div class="grid-two-cols">

        <!-- KARTU KIRI: PENGATURAN BOT TELEGRAM -->
        <div class="clean-card">
          <div class="clean-card-header">
            <div class="clean-card-title">
              <i data-lucide="bot" style="width: 20px; height: 20px; color: #156347;"></i>
              <span>Akun Bot Telegram</span>
            </div>
          </div>

          <form id="formTelegramConfig" onsubmit="event.preventDefault(); saveConfig();">
            <div class="form-group">
              <div style="display: flex; align-items: center; justify-content: space-between; gap: 8px; margin-bottom: 6px;">
                <label class="form-label" for="inputBotToken" style="margin-bottom: 0;">
                  Bot Token API
                </label>
                <span id="botTokenStatusBadge" style="font-size: 11px; font-weight: 700; padding: 2px 8px; border-radius: 6px; background: {{ $hasBotToken ? '#dcfce7' : '#f1f5f9' }}; color: {{ $hasBotToken ? '#166534' : '#64748b' }};">
                  {{ $hasBotToken ? 'Token Tersimpan' : 'Belum Diatur' }}
                </span>
              </div>
              <div style="position: relative;">
                <input type="password" id="inputBotToken" class="form-input" style="padding-right: 42px; font-family: monospace;" 
                       value="" autocomplete="new-password"
                       placeholder="{{ $hasBotToken ? 'Token tersimpan (' . $maskedBotToken . ') — isi hanya untuk mengganti' : 'Contoh: 7129845120:AAHq_3uXk-...' }}">
                <button type="button" onclick="toggleTokenView()" style="position: absolute; right: 8px; top: 50%; transform: translateY(-50%); width: 28px; height: 28px; padding: 0; display: inline-flex; align-items: center; justify-content: center; background: none; border: none; cursor: pointer; color: #64748b;" title="Lihat/Sembunyikan input token baru">
                  <i data-lucide="eye" id="tokenViewIcon" style="width: 18px; height: 18px;"></i>
                </button>
              </div>
              <span class="form-help">Token resmi dari @BotFather. Demi keamanan, token tersimpan tidak dikirim ke HTML — kosongkan kolom ini jika tidak ingin mengganti token.</span>
            </div>

            <div class="form-group">
              <label class="form-label" for="inputBotUsername">
                Username Bot
              </label>
              <input type="text" id="inputBotUsername" class="form-input" 
                     value="{{ $config ? $config->bot_username : '' }}" placeholder="@GearsenseAlert_bot">
              <span class="form-help">Nama akun bot Telegram Anda agar mudah dikenali.</span>
            </div>

            <div class="form-group" style="margin-top: 18px;">
              <label class="form-label">Kirim Pesan Ketika Terjadi:</label>
              <div class="checkbox-pill-group">
                <label class="checkbox-pill">
                  <input type="checkbox" id="checkNotifyScoring" {{ ($config && $config->notify_on_scoring) ? 'checked' : '' }}>
                  <span>⚠️ Roda Gigi Terkikis &bull; Scoring</span>
                </label>
                <label class="checkbox-pill">
                  <input type="checkbox" id="checkNotifyDamaged" {{ ($config && $config->notify_on_damaged) ? 'checked' : '' }}>
                  <span>🚨 Roda Gigi Rusak &bull; Damaged</span>
                </label>
              </div>
            </div>

            <div class="tg-form-actions" style="display: flex; gap: 10px; margin-top: 24px;">
              <button type="submit" class="btn-primary-gs">
                <i data-lucide="check" style="width: 17px; height: 17px;"></i>
                <span>Simpan Pengaturan</span>
              </button>
              <button type="button" class="btn-outline-gs" onclick="testDispatchMsg()">
                <i data-lucide="send" style="width: 16px; height: 16px;"></i>
                <span>Uji Kirim Pesan</span>
              </button>
            </div>
          </form>
        </div>

        <!-- KARTU KANAN: DAFTAR PENERIMA NOTIFIKASI -->
        <div class="clean-card">
          <div class="clean-card-header">
            <div class="clean-card-title">
              <i data-lucide="users" style="width: 20px; height: 20px; color: #156347;"></i>
              <span>Daftar Penerima Notifikasi</span>
            </div>
            <button type="button" class="btn-primary-gs tg-add-recipient-btn" onclick="openModalAdd()" style="padding: 8px 16px; font-size: 13px;">
              <i data-lucide="user-plus" style="width: 15px; height: 15px;"></i>
              <span>Tambah Kontak</span>
            </button>
          </div>

          <div class="tg-recipients-scroll" style="overflow-x: auto; max-height: 380px;">
            <table class="recipients-table">
              <thead>
                <tr>
                  <th>Nama Penerima</th>
                  <th>Chat ID</th>
                  <th style="text-align: center;">Status</th>
                  <th style="text-align: center;">Aksi</th>
                </tr>
              </thead>
              <tbody id="recipientsBody">
                @forelse($recipients as $rec)
                  <tr id="row-rec-{{ $rec->id }}">
                    <td class="tg-rec-name">
                      <div style="font-weight: 700; color: #0f172a;">{{ $rec->recipient_name }}</div>
                      <div style="font-size: 11px; color: #64748b;">{{ $rec->type === 'GROUP' ? 'Grup Telegram' : 'Akun Pribadi' }}</div>
                    </td>
                    <td class="tg-rec-chatid" data-label="Chat ID" style="font-family: monospace; font-weight: 700; color: #156347;">
                      {{ $rec->chat_id }}
                    </td>
                    <td class="tg-rec-status" style="text-align: center;">
                      <span id="badge-mute-{{ $rec->id }}" style="font-size: 11px; font-weight: 700; padding: 3px 8px; border-radius: 6px; {{ $rec->is_active ? 'background: #d7eadf; color: #156347;' : 'background: #fee2e2; color: #b91c1c;' }}">
                        {{ $rec->is_active ? 'Aktif' : 'Dibisukan' }}
                      </span>
                    </td>
                    <td class="tg-rec-actions" style="text-align: center;">
                      <div class="tg-rec-action-group" style="display: flex; gap: 6px; justify-content: center;">
                        <button type="button" class="btn-sm-ping" onclick="pingTarget('{{ $rec->chat_id }}', '{{ addslashes($rec->recipient_name) }}')" title="Kirim Pesan Tes">
                          <i data-lucide="send" style="width: 12px; height: 12px;"></i> Tes
                        </button>
                        <button type="button" class="btn-sm-ping" onclick="toggleMute({{ $rec->id }})" title="Mute/Aktifkan">
                          <i data-lucide="{{ $rec->is_active ? 'bell' : 'bell-off' }}" id="icon-mute-{{ $rec->id }}" style="width: 12px; height: 12px;"></i>
                        </button>
                        <button type="button" class="btn-sm-danger" onclick="deleteRec({{ $rec->id }}, '{{ addslashes($rec->recipient_name) }}')" title="Hapus">
                          <i data-lucide="trash-2" style="width: 12px; height: 12px;"></i>
                        </button>
                      </div>
                    </td>
                  </tr>
                @empty
                  <tr id="emptyRow">
                    <td colspan="4" style="text-align: center; color: #94a3b8; padding: 28px 14px;">
                      Belum ada kontak penerima. Klik tombol <strong>+ Tambah Kontak</strong> di atas untuk mendaftarkan akun atau grup Telegram Anda.
                    </td>
                  </tr>
                @endforelse
              </tbody>
            </table>
          </div>
        </div>

      </div>

      <!-- KARTU BAWAH: PANDUAN CEPAT 3 LANGKAH -->
      <div class="section-title">
        <i data-lucide="help-circle" style="width: 18px; height: 18px; color: #156347;"></i>
        <span>PANDUAN MUDAH MENGHUBUNGKAN TELEGRAM</span>
      </div>

      <div class="clean-card" style="margin-bottom: 24px;">
        <div class="guide-grid tg-guide-grid">
          
          <div class="guide-box">
            <div class="guide-step-num">1</div>
            <div>
              <h5>{{ __('Buka & Aktifkan @gearsensebot') }}</h5>
              <p>{!! __('tg_guide_step1_html') !== 'tg_guide_step1_html' ? __('tg_guide_step1_html') : 'Buka aplikasi Telegram, cari username <strong>@gearsensebot</strong>, lalu tekan tombol <strong>Start</strong> (atau ketik <code>/start</code>). Langkah ini <strong>wajib</strong> agar bot diizinkan mengirim pesan ke akun Anda. Untuk notifikasi tim, undang <strong>@gearsensebot</strong> ke dalam grup Telegram.' !!}</p>
            </div>
          </div>

          <div class="guide-box">
            <div class="guide-step-num">2</div>
            <div>
              <h5>{{ __('Ambil Chat ID & Tambah Kontak') }}</h5>
              <p>{!! __('tg_guide_step2_html') !== 'tg_guide_step2_html' ? __('tg_guide_step2_html') : 'Cari <strong>@userinfobot</strong> di Telegram lalu tekan <strong>Start</strong> untuk mendapatkan <strong>Chat ID</strong> pribadi Anda (untuk grup, gunakan ID berawalan <code>-100</code> via <strong>@RawDataBot</strong>). Klik <strong>+ Tambah Kontak</strong> di atas, masukkan nama &amp; Chat ID, lalu simpan.' !!}</p>
            </div>
          </div>

          <div class="guide-box">
            <div class="guide-step-num">3</div>
            <div>
              <h5>{{ __('Aktifkan Notifikasi & Uji Kirim') }}</h5>
              <p>{!! __('tg_guide_step3_html') !== 'tg_guide_step3_html' ? __('tg_guide_step3_html') : 'Pastikan switch <strong>Notifikasi Aktif</strong> menyala dan pemicu (<strong>Scoring</strong> / <strong>Damaged</strong>) sudah dicentang. Klik tombol <strong>Tes</strong> pada kontak Anda (atau <strong>Uji Kirim Pesan</strong>). Jika pesan masuk dari <strong>@gearsensebot</strong>, sistem siap memantau otomatis.' !!}</p>
            </div>
          </div>

        </div>
      </div>

    </main>
  </div>

  <!-- MODAL TAMBAH KONTAK PENERIMA -->
  <div class="custom-modal-backdrop" id="modalAddRecipient">
    <div class="custom-modal-box">
      <div class="custom-modal-header">
        <h5>
          <i data-lucide="user-plus" style="width: 18px; height: 18px; color: #156347;"></i>
          <span>Tambah Penerima Notifikasi</span>
        </h5>
        <button type="button" onclick="closeModalAdd()" style="background: none; border: none; cursor: pointer; color: #64748b;">
          <i data-lucide="x" style="width: 20px; height: 20px;"></i>
        </button>
      </div>

      <form id="formAddRecipient" onsubmit="event.preventDefault(); submitAddRecipient();">
        <div class="custom-modal-body">
          <div class="form-group">
            <label class="form-label" for="addRecName">Nama Penerima / Nama Tim</label>
            <input type="text" id="addRecName" class="form-input" placeholder="Contoh: Fathan (Teknisi Lab) / Tim Monitoring" required>
          </div>

          <div class="form-group">
            <label class="form-label" for="addRecChatId">Chat ID Telegram</label>
            <input type="text" id="addRecChatId" class="form-input" style="font-family: monospace;" placeholder="Contoh: 684920184 (atau -100xxx untuk grup)" required>
            <span class="form-help">Bisa berupa ID akun pribadi atau ID grup tempat bot dimasukkan.</span>
          </div>

          <div class="form-group" style="margin-bottom: 0;">
            <label class="form-label" for="addRecType">Tipe Penerima</label>
            <select id="addRecType" class="form-input" style="cursor: pointer;">
              <option value="PERSONAL">Akun Pribadi</option>
              <option value="GROUP">Grup Telegram</option>
            </select>
          </div>
        </div>

        <div class="custom-modal-footer">
          <button type="button" class="btn-outline-gs" onclick="closeModalAdd()" style="padding: 8px 16px;">Batal</button>
          <button type="submit" class="btn-primary-gs" style="padding: 8px 18px;">
            <i data-lucide="plus" style="width: 15px; height: 15px;"></i>
            <span>Simpan Kontak</span>
          </button>
        </div>
      </form>
    </div>
  </div>

  <!-- TOAST CONTAINER -->
  <div class="toast-container-gs" id="toastBox"></div>

  <script>
    document.addEventListener('DOMContentLoaded', function() {
      lucide.createIcons();
      updateClock();
      setInterval(updateClock, 1000);
    });

    function updateClock() {
      const now = new Date();
      const options = { 
        day: 'numeric', month: 'short', year: 'numeric', 
        hour: '2-digit', minute: '2-digit', second: '2-digit',
        hour12: false
      };
      const formatted = new Intl.DateTimeFormat('id-ID', options).format(now).replace(/\./g, ':');
      const el = document.getElementById('liveTimestamp');
      if (el) el.textContent = formatted + ' WIB';
    }

    function showToast(msg, type = 'info') {
      const box = document.getElementById('toastBox');
      if (!box) return;
      const t = document.createElement('div');
      t.className = `toast-gs ${type === 'success' ? 'toast-success' : type === 'error' ? 'toast-error' : ''}`;
      t.innerHTML = `
        <i data-lucide="${type === 'success' ? 'check-circle' : type === 'error' ? 'alert-circle' : 'info'}" 
           style="width: 18px; height: 18px; color: ${type === 'success' ? '#10b981' : type === 'error' ? '#ef4444' : '#156347'}; flex-shrink: 0;"></i>
        <span>${msg}</span>
      `;
      box.appendChild(t);
      lucide.createIcons();
      setTimeout(() => t.classList.add('show'), 30);
      setTimeout(() => {
        t.classList.remove('show');
        setTimeout(() => t.remove(), 250);
      }, 3500);
    }

    function toggleTokenView() {
      const input = document.getElementById('inputBotToken');
      const icon = document.getElementById('tokenViewIcon');
      if (!input) return;
      if (input.type === 'password') {
        input.type = 'text';
        icon.setAttribute('data-lucide', 'eye-off');
      } else {
        input.type = 'password';
        icon.setAttribute('data-lucide', 'eye');
      }
      lucide.createIcons();
    }

    function toggleMonitoringSwitch() {
      const isChecked = document.getElementById('checkStatusMonitoring').checked;
      const label = document.getElementById('monitoringStatusLabel');
      if (label) {
        label.textContent = isChecked ? 'Notifikasi Aktif' : 'Notifikasi Nonaktif';
        label.style.color = isChecked ? '#156347' : '#64748b';
      }
      saveConfig(false);
    }

    let hasSavedBotToken = {{ $hasBotToken ? 'true' : 'false' }};

    function saveConfig(showFeedback = true) {
      const tokenInput = document.getElementById('inputBotToken');
      const token = tokenInput ? tokenInput.value.trim() : '';
      const username = document.getElementById('inputBotUsername').value.trim();
      const statusMonitoring = document.getElementById('checkStatusMonitoring').checked;
      const notifyScoring = document.getElementById('checkNotifyScoring').checked;
      const notifyDamaged = document.getElementById('checkNotifyDamaged').checked;

      const payload = {
        bot_username: username,
        status_monitoring: statusMonitoring,
        notify_on_scoring: notifyScoring,
        notify_on_damaged: notifyDamaged
      };
      if (token !== '') {
        payload.bot_token = token;
      }

      fetch('{{ route("telegram.save-config") }}', {
        method: 'POST',
        headers: {
          'Content-Type': 'application/json',
          'X-CSRF-TOKEN': '{{ csrf_token() }}',
          'Accept': 'application/json'
        },
        body: JSON.stringify(payload)
      })
      .then(res => res.json())
      .then(data => {
        if (data && data.success) {
          if (typeof data.has_bot_token !== 'undefined') {
            hasSavedBotToken = !!data.has_bot_token;
            const badge = document.getElementById('botTokenStatusBadge');
            if (badge) {
              badge.textContent = hasSavedBotToken ? 'Token Tersimpan' : 'Belum Diatur';
              badge.style.background = hasSavedBotToken ? '#dcfce7' : '#f1f5f9';
              badge.style.color = hasSavedBotToken ? '#166534' : '#64748b';
            }
            if (tokenInput && hasSavedBotToken) {
              tokenInput.value = '';
              tokenInput.type = 'password';
              tokenInput.placeholder = `Token tersimpan (${data.masked_bot_token || '••••••••'}) — isi hanya untuk mengganti`;
            }
          }
          if (showFeedback) {
            showToast('Pengaturan bot Telegram berhasil disimpan!', 'success');
          }
        } else if (showFeedback) {
          showToast((data && data.message) || 'Gagal menyimpan pengaturan.', 'error');
        }
      })
      .catch(err => {
        if (showFeedback) showToast('Gagal menghubungi server.', 'error');
      });
    }

    function testDispatchMsg(targetChatId = null) {
      const token = document.getElementById('inputBotToken').value.trim();
      if (!token && !hasSavedBotToken) {
        showToast('Isi Bot Token terlebih dahulu sebelum menguji pesan.', 'error');
        return;
      }
      showToast('Mengirim pesan uji coba ke Telegram...', 'info');

      const testPayload = { chat_id: targetChatId };
      if (token !== '') {
        testPayload.bot_token = token;
      }

      fetch('{{ route("telegram.test-dispatch") }}', {
        method: 'POST',
        headers: {
          'Content-Type': 'application/json',
          'X-CSRF-TOKEN': '{{ csrf_token() }}',
          'Accept': 'application/json'
        },
        body: JSON.stringify(testPayload)
      })
      .then(res => res.json())
      .then(data => {
        if (data.success) {
          showToast(data.message || 'Pesan tes berhasil dikirim ke Telegram!', 'success');
        } else {
          showToast(data.message || 'Gagal mengirim pesan ke Telegram.', 'error');
        }
      })
      .catch(err => {
        showToast('Gagal menghubungi Telegram API: ' + err.message, 'error');
      });
    }

    function pingTarget(chatId, name) {
      showToast(`Mengirim pesan tes ke ${name}...`, 'info');
      testDispatchMsg(chatId);
    }

    function toggleMute(id) {
      fetch(`/telegram/recipients/${id}/toggle-mute`, {
        method: 'POST',
        headers: {
          'Content-Type': 'application/json',
          'X-CSRF-TOKEN': '{{ csrf_token() }}',
          'Accept': 'application/json'
        }
      })
      .then(res => res.json())
      .then(data => {
        if (data.success) {
          const badge = document.getElementById(`badge-mute-${id}`);
          const icon = document.getElementById(`icon-mute-${id}`);
          if (badge) {
            badge.textContent = data.is_active ? 'Aktif' : 'Dibisukan';
            badge.style.background = data.is_active ? '#d7eadf' : '#fee2e2';
            badge.style.color = data.is_active ? '#156347' : '#b91c1c';
          }
          if (icon) {
            icon.setAttribute('data-lucide', data.is_active ? 'bell' : 'bell-off');
            lucide.createIcons();
          }
          showToast(data.message, 'success');
        }
      })
      .catch(() => showToast('Gagal mengubah status kontak.', 'error'));
    }

    function deleteRec(id, name) {
      if (!confirm(`Apakah Anda yakin ingin menghapus kontak "${name}"?`)) return;

      fetch(`/telegram/recipients/${id}`, {
        method: 'DELETE',
        headers: {
          'X-CSRF-TOKEN': '{{ csrf_token() }}',
          'Accept': 'application/json'
        }
      })
      .then(res => res.json())
      .then(data => {
        if (data.success) {
          const row = document.getElementById(`row-rec-${id}`);
          if (row) row.remove();
          showToast(`Kontak "${name}" berhasil dihapus.`, 'success');
        } else {
          showToast('Gagal menghapus kontak.', 'error');
        }
      })
      .catch(() => showToast('Gagal menghapus kontak.', 'error'));
    }

    function openModalAdd() {
      const modal = document.getElementById('modalAddRecipient');
      if (modal) {
        document.getElementById('formAddRecipient').reset();
        modal.style.display = 'flex';
      }
    }

    function closeModalAdd() {
      const modal = document.getElementById('modalAddRecipient');
      if (modal) modal.style.display = 'none';
    }

    function submitAddRecipient() {
      const name = document.getElementById('addRecName').value.trim();
      const chatId = document.getElementById('addRecChatId').value.trim();
      const type = document.getElementById('addRecType').value;

      if (!name || !chatId) {
        showToast('Nama dan Chat ID wajib diisi.', 'error');
        return;
      }

      fetch('{{ route("telegram.add-recipient") }}', {
        method: 'POST',
        headers: {
          'Content-Type': 'application/json',
          'X-CSRF-TOKEN': '{{ csrf_token() }}',
          'Accept': 'application/json'
        },
        body: JSON.stringify({
          recipient_name: name,
          chat_id: chatId,
          type: type
        })
      })
      .then(res => res.json())
      .then(data => {
        if (data.success) {
          showToast('Kontak berhasil didaftarkan!', 'success');
          closeModalAdd();
          setTimeout(() => location.reload(), 400);
        } else {
          showToast(data.message || 'Gagal mendaftarkan kontak.', 'error');
        }
      })
      .catch(() => showToast('Gagal mendaftarkan kontak ke server.', 'error'));
    }

    window.addEventListener('keydown', function(e) {
      if (e.key === 'Escape') closeModalAdd();
    });
  </script>

</body>
</html>