@php
  $currentRole = session('gearsense_role', 'OPERATOR');
  $isAdmin = ($currentRole === 'ADMINISTRATOR');

  if (!isset($nodes)) {
      try {
          $nodes = \App\Models\DeviceNode::orderBy('id', 'asc')->get();
      } catch (\Throwable $e) {
          $nodes = collect([]);
      }
  }
  $totalNodes = $nodes->count();
  $onlineCount = $onlineCount ?? 0;
  $offlineCount = $offlineCount ?? $totalNodes;
  $totalTelemetries = $totalTelemetries ?? 0;
  $suggestedNodeCode = $suggestedNodeCode ?? ('ESP32-GEARSENSE-' . str_pad($totalNodes + 1, 2, '0', STR_PAD_LEFT));
@endphp
<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0, viewport-fit=cover">
  <meta name="csrf-token" content="{{ csrf_token() }}">
  <title>Perangkat ESP32 - Gearsense Monitoring</title>

  <!-- Font: General Sans (Fontshare CDN) -->
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://api.fontshare.com/v2/css?f[]=general-sans@400,500,600,700,800&display=swap" rel="stylesheet">
  <link href="https://fonts.googleapis.com/css2?family=JetBrains+Mono:wght@500;600;700&display=swap" rel="stylesheet">
  <script src="https://unpkg.com/lucide@latest"></script>

  <!-- Framework: Bootstrap 5 -->
  @include('partials.frameworks')

  <style>
    @font-face {
      font-family: 'General Sans';
      src: url('https://cdn.fontshare.com/wf/MFQT7HFGCR2L5ULQTW6YXYZXXHMPKLJ3/YWQ244D6TACUX5JBKATPOW5I5MGJ3G73/7YY3ZAAE3TRV2LANYOLXNHTPHLXVWTKH.woff2') format('woff2');
      font-weight: 400;
      font-display: swap;
      font-style: normal;
    }
    @font-face {
      font-family: 'General Sans';
      src: url('https://cdn.fontshare.com/wf/3RZHWSNONLLWJK3RLPEKUZOMM56GO4LJ/BPDRY7AHVI3MCDXXVXTQQ76H3UXA63S3/SB2OEB6IKZPRR6JT4GFJ2TFT6HBB6AZN.woff2') format('woff2');
      font-weight: 500;
      font-display: swap;
      font-style: normal;
    }
    @font-face {
      font-family: 'General Sans';
      src: url('https://cdn.fontshare.com/wf/K46YRH762FH3QJ25IQM3VAXAKCHEXXW4/ISLWQPUZHZF33LRIOTBMFOJL57GBGQ4B/3ZLMEXZEQPLTEPMHTQDAUXP5ZZXCZAEN.woff2') format('woff2');
      font-weight: 600;
      font-display: swap;
      font-style: normal;
    }
    @font-face {
      font-family: 'General Sans';
      src: url('https://cdn.fontshare.com/wf/KWXO5X3YW4X7OLUMPO4X24HQJGJU7E2Q/VOWUQZS3YLP66ZHPTXAFSH6YACY4WJHT/NIQ54PVBBIWVK3PFSOIOUJSXIJ5WTNDP.woff2') format('woff2');
      font-weight: 700;
      font-display: swap;
      font-style: normal;
    }

    * {
      box-sizing: border-box;
      margin: 0;
      padding: 0;
      font-family: 'General Sans', -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, sans-serif;
    }

    body {
      background-color: #ffffff;
      color: #1e293b;
      line-height: 1.6;
      -webkit-font-smoothing: antialiased;
      -moz-osx-font-smoothing: grayscale;
      overflow-x: auto;
      overflow-y: hidden;
      width: 1920px;
      height: 100vh;
    }

    .section-title,
    .section-title span,
    .kpi-header,
    .kpi-header span,
    .telemetry-title,
    .telemetry-title span,
    .hero-header,
    h2, h3, h4, h5, h6 {
      font-family: 'General Sans', sans-serif;
      font-weight: 700 !important;
    }

    .section-title {
      font-size: 13.5px;
      color: #143328;
      margin-bottom: 12px;
      letter-spacing: 0.05em;
      text-transform: uppercase;
    }

    .app-container {
      display: flex;
      width: 1920px;
      height: 100vh;
      max-height: 100vh;
      background-color: #ffffff;
      position: relative;
      overflow: hidden;
    }

    .main-content {
      flex-grow: 1;
      height: 100vh;
      max-height: 100vh;
      padding: 24px 36px 36px 42px;
      display: flex;
      flex-direction: column;
      gap: 22px;
      background: #ffffff;
      overflow-y: auto;
      overflow-x: hidden;
      transition: padding 0.3s ease;
    }

    /* TOP BAR PILL */
    .topbar-pill-container {
      display: flex;
      justify-content: flex-start;
    }

    .topbar-pill {
      display: inline-flex;
      align-items: center;
      background: #ffffff;
      box-shadow: 0 0 0 1px rgba(226, 232, 240, 0.9), 0 4px 12px -2px rgba(15, 23, 42, 0.08);
      border-radius: 9999px;
      padding: 8px 24px;
      gap: 16px;
      font-size: 13.5px;
      color: #475569;
    }

    .topbar-pill .separator {
      color: #cbd5e1;
      font-weight: 300;
    }

    .topbar-pill .item {
      display: flex;
      align-items: center;
      gap: 8px;
      font-weight: 600;
    }

    .topbar-pill .time-badge {
      color: #156347;
      font-weight: 700;
    }

    /* HERO PANEL */
    .hero-card {
      background: linear-gradient(135deg, #156347 0%, #104d37 100%) !important;
      border-radius: 14px !important;
      padding: 14px 22px !important;
      min-height: 52px !important;
      color: #ffffff !important;
      position: relative !important;
      overflow: hidden !important;
      box-shadow: 0 4px 16px rgba(21, 99, 71, 0.22), 0 0 0 1px rgba(255, 255, 255, 0.15) inset !important;
      display: flex !important;
      align-items: center !important;
      justify-content: space-between !important;
      width: 100% !important;
      margin-bottom: 4px !important;
    }

    .hero-header {
      font-size: 15px !important;
      font-weight: 700 !important;
      letter-spacing: 0.5px !important;
      display: flex !important;
      align-items: center !important;
      gap: 12px !important;
      text-transform: uppercase !important;
      color: #ffffff !important;
      line-height: 1 !important;
    }

    .hero-header svg {
      width: 22px !important;
      height: 22px !important;
      color: #ffffff !important;
      flex-shrink: 0 !important;
    }

    /* 4 KPI CARDS */
    .kpi-grid {
      display: grid;
      grid-template-columns: repeat(4, 1fr);
      gap: 20px;
    }

    .kpi-card {
      background: #eef7f1;
      border-radius: 16px;
      padding: 18px 20px;
      display: flex;
      flex-direction: column;
      align-items: center;
      justify-content: center;
      box-shadow: 0 0 0 1px #228b63 inset, 0 8px 20px -2px rgba(21, 99, 71, 0.25), 0 2px 6px -1px rgba(15, 23, 42, 0.06);
      transition: transform 0.2s ease, box-shadow 0.2s ease;
    }

    .kpi-card:hover {
      transform: translateY(-3px);
    }

    .kpi-header {
      font-size: 13px;
      font-weight: 700 !important;
      display: flex;
      align-items: center;
      gap: 6px;
      margin-bottom: 6px;
    }

    .kpi-value {
      font-size: 24px;
      font-weight: 800;
      color: #143328;
      margin-bottom: 6px;
      letter-spacing: -0.5px;
    }

    .kpi-footer {
      font-size: 12.5px;
      font-weight: 700;
      color: #156347;
    }

    /* TABLE CARD */
    .telemetry-card {
      background: #ffffff;
      border-radius: 18px;
      padding: 24px 28px;
      box-shadow: 0 0 0 1px rgba(226, 232, 240, 0.9), 0 8px 24px -4px rgba(15, 23, 42, 0.08), 0 2px 6px -1px rgba(15, 23, 42, 0.04);
    }

    .telemetry-header-bar {
      display: flex;
      justify-content: space-between;
      align-items: center;
      margin-bottom: 16px;
      flex-wrap: wrap;
      gap: 14px;
    }

    /* BADGES */
    .esp-badge-online {
      background: #dcfce7;
      color: #166534;
      padding: 4px 10px;
      border-radius: 9999px;
      font-size: 11.5px;
      font-weight: 700;
      box-shadow: 0 0 0 1px #86efac inset;
      display: inline-flex;
      align-items: center;
      gap: 6px;
    }

    .esp-badge-offline {
      background: #fee2e2;
      color: #991b1b;
      padding: 4px 10px;
      border-radius: 9999px;
      font-size: 11.5px;
      font-weight: 700;
      box-shadow: 0 0 0 1px #fca5a5 inset;
      display: inline-flex;
      align-items: center;
      gap: 6px;
    }

    .node-icon-box {
      width: 38px;
      height: 38px;
      border-radius: 10px;
      background: linear-gradient(135deg, #156347 0%, #104d37 100%);
      color: #ffffff;
      display: flex;
      align-items: center;
      justify-content: center;
      flex-shrink: 0;
      box-shadow: 0 2px 6px rgba(21, 99, 71, 0.25);
    }

    /* ACTION BUTTONS */
    .btn-action {
      background: #ffffff;
      border: 1px solid #cbd5e1;
      border-radius: 8px;
      padding: 6px 11px;
      font-size: 12px;
      font-weight: 600;
      color: #334155;
      cursor: pointer;
      display: inline-flex;
      align-items: center;
      gap: 5px;
      text-decoration: none;
      transition: all 0.15s ease;
    }

    .btn-action:hover {
      background: #f8fafc;
      border-color: #94a3b8;
      color: #0f172a;
    }

    .btn-action-monitor {
      color: #156347;
      border-color: #b7dfc8;
      background: #eef7f1;
    }

    .btn-action-monitor:hover {
      background: #d7eadf;
      border-color: #228b63;
      color: #156347;
    }

    .btn-action-edit:hover {
      background: #e0f2fe;
      border-color: #0284c7;
      color: #0369a1;
    }

    .btn-action-delete {
      color: #dc2626;
      border-color: #fecaca;
    }

    .btn-action-delete:hover {
      background: #fee2e2;
      border-color: #ef4444;
      color: #991b1b;
    }

    /* MODAL STYLES (Override Bootstrap 5 .modal-backdrop opacity: 0.5) */
    .modal-backdrop,
    #espModalBackdrop,
    #deleteEspModalBackdrop,
    #bulkDeleteEspModalBackdrop,
    #snippetModalBackdrop {
      position: fixed !important;
      top: 0 !important;
      left: 0 !important;
      width: 100vw !important;
      height: 100vh !important;
      background: rgba(15, 23, 42, 0.6) !important;
      backdrop-filter: blur(4px) !important;
      display: none !important;
      align-items: center !important;
      justify-content: center !important;
      z-index: 9999999 !important;
      opacity: 1 !important;
      visibility: visible !important;
      --bs-backdrop-opacity: 1 !important;
    }

    .modal-backdrop.show,
    #espModalBackdrop.show,
    #deleteEspModalBackdrop.show,
    #bulkDeleteEspModalBackdrop.show,
    #snippetModalBackdrop.show {
      display: flex !important;
      opacity: 1 !important;
      visibility: visible !important;
    }

    .modal-backdrop .modal-box,
    #espModalBackdrop .modal-box,
    #deleteEspModalBackdrop .modal-box,
    #bulkDeleteEspModalBackdrop .modal-box,
    #snippetModalBackdrop .modal-box {
      opacity: 1 !important;
      position: relative !important;
      z-index: 10000000 !important;
      pointer-events: auto !important;
    }

    .modal-box {
      background: #ffffff !important;
      border-radius: 20px;
      width: 580px;
      max-width: 95vw;
      box-shadow: 0 20px 40px rgba(0, 0, 0, 0.25);
      overflow: hidden;
      display: flex;
      flex-direction: column;
      animation: modalFadeIn 0.2s ease-out;
    }

    @keyframes modalFadeIn {
      from { transform: scale(0.96); opacity: 0; }
      to { transform: scale(1); opacity: 1; }
    }

    .modal-header {
      padding: 18px 24px;
      background: #f8fafc;
      border-bottom: 1px solid #e2e8f0;
      display: flex;
      justify-content: space-between;
      align-items: center;
    }

    .modal-title {
      font-size: 16px;
      font-weight: 800;
      color: #143328;
      display: flex;
      align-items: center;
      gap: 8px;
    }

    .modal-close-btn {
      background: transparent;
      border: none;
      color: #64748b;
      cursor: pointer;
      display: flex;
      align-items: center;
      justify-content: center;
      border-radius: 8px;
      padding: 4px;
    }

    .modal-close-btn:hover {
      background: #e2e8f0;
      color: #0f172a;
    }

    .modal-body {
      padding: 22px 24px;
      display: flex;
      flex-direction: column;
      gap: 15px;
    }

    .modal-footer {
      padding: 16px 24px;
      background: #f8fafc;
      border-top: 1px solid #e2e8f0;
      display: flex;
      justify-content: flex-end;
      gap: 10px;
    }

    .form-group {
      display: flex;
      flex-direction: column;
      gap: 6px;
    }

    .form-label {
      font-size: 13px;
      font-weight: 700;
      color: #0f172a;
    }

    .form-input, .form-select {
      background: #ffffff;
      border: 1px solid #cbd5e1;
      border-radius: 10px;
      padding: 10px 14px;
      font-size: 13.5px;
      font-family: 'General Sans', sans-serif;
      color: #0f172a;
      outline: none;
    }

    .form-input:focus, .form-select:focus {
      border-color: #156347;
      box-shadow: 0 0 0 3px rgba(21, 99, 71, 0.15);
    }

    .code-snippet-box {
      background: #0f172a;
      color: #e2e8f0;
      border-radius: 12px;
      padding: 14px 16px;
      font-family: 'JetBrains Mono', monospace;
      font-size: 12px;
      line-height: 1.65;
      overflow-x: auto;
      white-space: pre;
    }

    /* TOAST */
    .toast-container {
      position: fixed;
      bottom: 28px;
      right: 32px;
      z-index: 99999999;
      display: flex;
      flex-direction: column;
      gap: 10px;
    }

    .toast {
      background: #ffffff;
      color: #0f172a;
      box-shadow: 0 10px 25px rgba(0,0,0,0.18), 0 0 0 1px #e2e8f0;
      border-radius: 12px;
      padding: 14px 18px;
      font-size: 13px;
      font-weight: 600;
      display: flex;
      align-items: center;
      gap: 10px;
      min-width: 300px;
      transform: translateY(20px);
      opacity: 0;
      transition: all 0.25s cubic-bezier(0.4, 0, 0.2, 1);
    }

    .toast.show {
      transform: translateY(0);
      opacity: 1;
    }

    .toast-success { border-left: 4px solid #10b981; }
    .toast-warning { border-left: 4px solid #f59e0b; }
    .toast-danger  { border-left: 4px solid #ef4444; }
    .toast-info    { border-left: 4px solid #156347; }

    /* MOBILE RESPONSIVE: HALAMAN PERANGKAT ESP32 */
    @media (max-width: 992px) {
      .hero-card {
        flex-direction: column !important;
        align-items: flex-start !important;
        gap: 6px !important;
        padding: 12px 14px !important;
      }

      .hero-header {
        flex-wrap: nowrap !important;
        align-items: center !important;
        gap: 10px !important;
        margin-bottom: 0 !important;
        font-size: 11.5px !important;
        line-height: 1.3 !important;
        width: 100% !important;
      }

      .hero-header svg {
        width: 20px !important;
        height: 20px !important;
        flex-shrink: 0 !important;
      }

      .hero-header span {
        min-width: 0 !important;
      }

      .esp-hero-subtitle {
        font-size: 11px !important;
        line-height: 1.35 !important;
      }

      .esp-toolbar {
        gap: 10px !important;
        margin-bottom: 12px !important;
      }

      .esp-filter-controls {
        width: 100% !important;
        display: grid !important;
        grid-template-columns: 1fr !important;
        gap: 8px !important;
      }

      .esp-search-wrap {
        width: 100% !important;
      }

      #espSearchInput {
        width: 100% !important;
        max-width: 100% !important;
        font-size: 12px !important;
        padding: 8px 12px 8px 34px !important;
      }

      #espStatusFilter {
        width: 100% !important;
        font-size: 12px !important;
        padding: 8px 12px !important;
      }

      .esp-toolbar-actions {
        width: 100% !important;
        justify-content: space-between !important;
        flex-wrap: wrap !important;
        gap: 8px !important;
      }

      .esp-count-label {
        font-size: 11.5px !important;
      }

      .esp-add-btn,
      .esp-bulk-btn {
        padding: 8px 12px !important;
        font-size: 12px !important;
        min-height: 36px !important;
      }

      .esp-endpoint-footer {
        font-size: 11.5px !important;
        line-height: 1.5 !important;
      }

      .esp-endpoint-footer > div {
        align-items: flex-start !important;
      }

      .esp-endpoint-footer code {
        font-size: 10.5px !important;
        word-break: break-all !important;
      }
    }

    @media (max-width: 768px) {
      #espTable,
      #espTable tbody {
        display: block !important;
        width: 100% !important;
      }

      #espTable thead {
        display: none !important;
      }

      #espTable .esp-row {
        display: grid !important;
        grid-template-columns: auto minmax(0, 1fr) auto !important;
        gap: 8px 10px !important;
        background: #ffffff !important;
        border: 1px solid #e2e8f0 !important;
        border-radius: 14px !important;
        padding: 12px !important;
        margin-bottom: 12px !important;
        box-shadow: 0 2px 8px rgba(15, 23, 42, 0.04) !important;
      }

      #espTable .esp-row:last-child {
        margin-bottom: 0 !important;
      }

      #espTable .esp-td-check {
        grid-column: 1 !important;
        grid-row: 1 !important;
        align-self: center !important;
        padding: 0 !important;
      }

      #espTable .esp-td-node {
        grid-column: 2 !important;
        grid-row: 1 !important;
        padding: 0 !important;
        min-width: 0 !important;
      }

      #espTable .esp-td-node .node-icon-box {
        width: 34px !important;
        height: 34px !important;
        border-radius: 9px !important;
        flex-shrink: 0 !important;
      }

      #espTable .esp-td-node .esp-node-code {
        font-size: 12.5px !important;
        word-break: break-word !important;
      }

      #espTable .esp-td-node .esp-node-name {
        font-size: 11.5px !important;
      }

      #espTable .esp-td-status {
        grid-column: 3 !important;
        grid-row: 1 !important;
        align-self: center !important;
        padding: 0 !important;
        text-align: right !important;
      }

      #espTable .esp-td-sensor,
      #espTable .esp-td-ip,
      #espTable .esp-td-telemetry,
      #espTable .esp-td-timer {
        grid-column: 1 / -1 !important;
        display: flex !important;
        justify-content: space-between !important;
        align-items: center !important;
        gap: 10px !important;
        padding: 7px 10px !important;
        border-radius: 8px !important;
        text-align: right !important;
      }

      #espTable .esp-td-sensor,
      #espTable .esp-td-telemetry {
        background: #f8fafc !important;
      }

      #espTable .esp-td-sensor::before,
      #espTable .esp-td-ip::before,
      #espTable .esp-td-telemetry::before,
      #espTable .esp-td-timer::before {
        content: attr(data-label);
        font-family: 'General Sans', sans-serif;
        font-size: 11px;
        font-weight: 700;
        color: #64748b;
        text-align: left;
        flex-shrink: 0;
      }

      #espTable .esp-td-timer {
        flex-wrap: wrap !important;
      }

      #espTable .esp-timer-wrap {
        display: flex !important;
        align-items: center !important;
        justify-content: flex-end !important;
        gap: 6px !important;
        flex-wrap: wrap !important;
      }

      #espTable .esp-td-actions {
        grid-column: 1 / -1 !important;
        padding: 10px 0 0 0 !important;
        border-top: 1px solid #f1f5f9 !important;
        text-align: left !important;
      }

      #espTable .esp-action-group {
        display: grid !important;
        grid-template-columns: repeat(2, minmax(0, 1fr)) !important;
        gap: 8px !important;
        width: 100% !important;
      }

      #espTable .esp-action-group .btn-action {
        justify-content: center !important;
        padding: 8px 10px !important;
        font-size: 12px !important;
        min-height: 36px !important;
      }

      #espTable tr:not(.esp-row) {
        display: block !important;
      }

      #espTable tr:not(.esp-row) td {
        display: block !important;
        padding: 24px 12px !important;
      }
    }

    @media (max-width: 576px) {
      .modal-box {
        max-height: 90vh;
        overflow-y: auto;
        border-radius: 16px !important;
      }

      .modal-header {
        padding: 14px 16px !important;
      }

      .modal-title {
        font-size: 14.5px !important;
      }

      .modal-body {
        padding: 16px !important;
        gap: 12px !important;
      }

      .modal-footer {
        padding: 12px 16px !important;
        flex-wrap: wrap !important;
      }

      .toast-container {
        left: 12px !important;
        right: 12px !important;
        bottom: 16px !important;
      }

      .toast {
        min-width: 0 !important;
        width: 100% !important;
        padding: 12px 14px !important;
        font-size: 12px !important;
      }
    }
  </style>
</head>
<body>
  <div class="app-container">

    <!-- SIDEBAR -->
    @include('partials.sidebar')

    <!-- MAIN CONTENT -->
    <main class="main-content">

      <!-- TOP BAR STATUS PILL -->
      <div class="topbar-pill-container">
        <div class="topbar-pill">
          <div class="item">
            <span>Operator: <strong>{{ session('gearsense_user', $isAdmin ? 'Administrator Sistem' : 'Operator') }}</strong></span>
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

      <!-- HERO PANEL BANNER -->
      <div class="hero-card">
        <div class="hero-header">
          <i data-lucide="cpu"></i>
          <span>PANEL TAMBAH, KURANGI &amp; KELOLA NODE PERANGKAT ESP32</span>
        </div>
        <div class="esp-hero-subtitle" style="font-size: 12.5px; color: #d7eadf; font-weight: 600;">
          Mendukung Multi-Node ESP32 + ADXL345
        </div>
      </div>

      <div>
        <span></span>
      </div>

      <!-- KPI SECTION TITLE -->
      <div class="section-title">
        <span>RINGKASAN STATUS ARMADA PERANGKAT ESP32</span>
      </div>

      <!-- 4 KPI CARDS -->
      <div class="kpi-grid">
        <!-- CARD 1: TOTAL NODE ESP32 -->
        <div class="kpi-card" style="background: #eef7f1; box-shadow: 0 0 0 1px #228b63 inset, 0 8px 20px -2px rgba(21, 99, 71, 0.25), 0 2px 6px -1px rgba(15, 23, 42, 0.06);">
          <div class="kpi-header" style="color: #143328;">
            <i data-lucide="cpu" style="width: 16px; height: 16px; color: #156347;"></i>
            <span>TOTAL NODE ESP32</span>
          </div>
          <div class="kpi-value" style="color: #143328;" id="kpiTotalNodes">{{ $totalNodes }} Unit</div>
          <div class="kpi-footer" style="color: #104d37;">Terdaftar di Database Sistem</div>
        </div>

        <!-- CARD 2: PERANGKAT ONLINE -->
        <div class="kpi-card" style="background: #eef7f1; box-shadow: 0 0 0 1px #059669 inset, 0 8px 20px -2px rgba(5, 150, 105, 0.20), 0 2px 6px -1px rgba(15, 23, 42, 0.05);">
          <div class="kpi-header" style="color: #065f46;">
            <i data-lucide="wifi" style="width: 16px; height: 16px; color: #059669;"></i>
            <span>PERANGKAT ONLINE</span>
          </div>
          <div class="kpi-value" style="color: #065f46;" id="kpiOnlineNodes">{{ $onlineCount }} Aktif</div>
          <div class="kpi-footer" style="color: #059669;">Sedang Mengirim Telemetri Live</div>
        </div>

        <!-- CARD 3: PERANGKAT OFFLINE -->
        <div class="kpi-card" style="background: #eef7f1; box-shadow: 0 0 0 1px #d97706 inset, 0 8px 20px -2px rgba(217, 119, 6, 0.20), 0 2px 6px -1px rgba(15, 23, 42, 0.05);">
          <div class="kpi-header" style="color: #92400e;">
            <i data-lucide="wifi-off" style="width: 16px; height: 16px; color: #d97706;"></i>
            <span>PERANGKAT OFFLINE</span>
          </div>
          <div class="kpi-value" style="color: #92400e;" id="kpiOfflineNodes">{{ $offlineCount }} Standby</div>
          <div class="kpi-footer" style="color: #d97706;">Tidak Ada Aliran Data Saat Ini</div>
        </div>

        <!-- CARD 4: TOTAL DATA TELEMETRI -->
        <div class="kpi-card" style="background: #eef7f1; box-shadow: 0 0 0 1px #0284c7 inset, 0 8px 20px -2px rgba(2, 132, 199, 0.20), 0 2px 6px -1px rgba(15, 23, 42, 0.05);">
          <div class="kpi-header" style="color: #0369a1;">
            <i data-lucide="database" style="width: 16px; height: 16px; color: #0284c7;"></i>
            <span>TOTAL TELEMETRI</span>
          </div>
          <div class="kpi-value" style="color: #0369a1;" id="kpiTotalTelemetries">{{ number_format($totalTelemetries) }} Data</div>
          <div class="kpi-footer" style="color: #0284c7;">Akumulasi Seluruh Node ESP32</div>
        </div>
      </div>

      <div>
        <span></span>
      </div>
      
      <!-- TABLE SECTION TITLE -->
      <div class="section-title">
        <span>DAFTAR PERANGKAT NODE ESP32 TERDAFTAR</span>
      </div>

      <!-- MAIN TABLE CARD -->
      <div class="telemetry-card">
        <div class="telemetry-header-bar esp-toolbar">
          <div class="esp-filter-controls" style="display: flex; align-items: center; gap: 12px; flex-wrap: wrap;">
            <!-- Search Input -->
            <div class="esp-search-wrap" style="position: relative;">
              <input type="text" id="espSearchInput" onkeyup="filterEspTable()" placeholder="Cari kode node, nama unit, atau IP..." style="background: #ffffff; border: none; box-shadow: 0 0 0 0.5px #cbd5e1 inset; border-radius: 10px; padding: 9px 14px 9px 38px; font-size: 13px; width: 290px; outline: none;">
              <i data-lucide="search" style="position: absolute; left: 11px; top: 50%; transform: translateY(-50%); width: 16px; height: 16px; color: #94a3b8;"></i>
            </div>

            <!-- Filter Status -->
            <select id="espStatusFilter" onchange="filterEspTable()" style="background: #ffffff; border: none; box-shadow: 0 0 0 0.5px #cbd5e1 inset; border-radius: 10px; padding: 9px 14px; font-size: 13px; color: #143328; font-weight: 600; outline: none; cursor: pointer;">
              <option value="ALL">Semua Status Koneksi</option>
              <option value="ONLINE">Online</option>
              <option value="OFFLINE">Offline / Standby</option>
            </select>
          </div>

          <!-- Action Buttons: Kurangi Banyak & Tambah ESP -->
          <div class="esp-toolbar-actions" style="display: flex; align-items: center; gap: 12px; flex-wrap: wrap;">
            <div class="esp-count-label" style="font-size: 13px; color: #64748b; font-weight: 600;">
              Menampilkan <span id="showingEspCount" style="color: #156347; font-weight: 700;">{{ $totalNodes }}</span> perangkat
            </div>

            <button type="button" id="btnBulkDeleteEsp" class="esp-bulk-btn" onclick="openBulkDeleteModal()" style="display: none; background: #dc2626; color: #ffffff; border: none; border-radius: 10px; padding: 9px 16px; font-size: 13px; font-weight: 700; align-items: center; gap: 6px; cursor: pointer;">
              <i data-lucide="trash-2" style="width: 16px; height: 16px;"></i>
              <span>Kurangi Terpilih (<span id="selectedCountLabel">0</span>)</span>
            </button>

            <button type="button" class="esp-add-btn" onclick="openAddEspModal()" style="background: #156347; color: #ffffff; border: none; border-radius: 10px; padding: 9px 18px; font-size: 13px; font-weight: 700; display: inline-flex; align-items: center; gap: 6px; cursor: pointer; box-shadow: 0 2px 8px rgba(21, 99, 71, 0.25);">
              <i data-lucide="plus-circle" style="width: 16px; height: 16px;"></i>
              <span>Tambah ESP32</span>
            </button>
          </div>
        </div>

        <div style="overflow-x: auto;">
          <table id="espTable" style="width: 100%; border-collapse: collapse; font-size: 13px; text-align: left;">
            <thead>
              <tr style="background: #f1f5f9; color: #143328; border-bottom: 2px solid #cbd5e1;">
                <th style="padding: 12px 14px; width: 42px; text-align: center; border-top-left-radius: 8px;">
                  <input type="checkbox" id="selectAllEsp" onclick="toggleSelectAllEsp(this)" title="Pilih Semua" style="width: 16px; height: 16px; cursor: pointer; accent-color: #156347;">
                </th>
                <th style="padding: 12px 14px; font-weight: 700;">Node ESP32 &amp; Unit Mesin</th>
                <th style="padding: 12px 14px; font-weight: 700;">Sensor &amp; Antarmuka</th>
                <th style="padding: 12px 14px; font-weight: 700;">Alamat IP</th>
                <th style="padding: 12px 14px; font-weight: 700; text-align: center;">Status Koneksi</th>
                <th style="padding: 12px 14px; font-weight: 700;">Data Telemetri &amp; Terakhir Aktif</th>
                <th style="padding: 12px 14px; font-weight: 700;">Waktu Pengujian</th>
                <th style="padding: 12px 14px; font-weight: 700; text-align: center; border-top-right-radius: 8px;">Aksi</th>
              </tr>
            </thead>
            <tbody id="espTableBody" style="color: #1e293b;">
              @forelse($nodes as $node)
                @php
                  $isOnline = !empty($node->runtime_online);
                  $lastActiveText = $node->last_telemetry_at
                    ? $node->last_telemetry_at->translatedFormat('d M Y, H:i:s') . ' WIB'
                    : 'Belum ada data';
                @endphp
                <tr
                  class="esp-row"
                  data-id="{{ $node->id }}"
                  data-code="{{ $node->node_code }}"
                  data-name="{{ $node->node_name }}"
                  data-ip="{{ $node->ip_address ?? '' }}"
                  data-status="{{ $isOnline ? 'ONLINE' : 'OFFLINE' }}"
                  style="border-bottom: 1px solid #f1f5f9; transition: background 0.15s ease;"
                  onmouseover="this.style.background='#f8fafc'"
                  onmouseout="this.style.background='transparent'"
                >
                  <td class="esp-td-check" style="padding: 14px; text-align: center;">
                    <input type="checkbox" class="esp-checkbox" value="{{ $node->id }}" data-code="{{ $node->node_code }}" onchange="updateSelectedCount()" style="width: 16px; height: 16px; cursor: pointer; accent-color: #156347;">
                  </td>

                  <td class="esp-td-node" style="padding: 14px;">
                    <div style="display: flex; align-items: center; gap: 12px;">
                      <div class="node-icon-box">
                        <i data-lucide="cpu" style="width: 18px; height: 18px;"></i>
                      </div>
                      <div style="min-width: 0;">
                        <div class="esp-node-code" style="font-family: 'JetBrains Mono', monospace; font-weight: 700; font-size: 13.5px; color: #143328;">{{ $node->node_code }}</div>
                        <div class="esp-node-name" style="font-size: 12.5px; font-weight: 600; color: #475569;">{{ $node->node_name }}</div>
                      </div>
                    </div>
                  </td>

                  <td class="esp-td-sensor" data-label="Sensor" style="padding: 14px;">
                    <div>
                      <div style="font-weight: 600; color: #0f172a;">{{ $node->sensor_model ?: 'ADXL345' }}</div>
                      <div style="font-size: 12px; color: #64748b; font-family: 'JetBrains Mono', monospace;">
                        Bus: {{ $node->i2c_address ?: 'SPI (CS:5)' }} &bull; {{ $node->firmware_version ?: 'v2.0-rf-spi' }}
                      </div>
                    </div>
                  </td>

                  <td class="esp-td-ip" data-label="Alamat IP" style="padding: 14px; font-family: 'JetBrains Mono', monospace;">
                    <div id="espIp-{{ $node->id }}" style="font-weight: 600; color: #0f172a; font-size: 12.5px;">{{ $node->ip_address ?: 'Terdeteksi otomatis' }}</div>
                  </td>

                  <td class="esp-td-status" style="padding: 14px; text-align: center;">
                    <span id="espStatusBadge-{{ $node->id }}" class="{{ $isOnline ? 'esp-badge-online' : 'esp-badge-offline' }}">
                      <span style="width: 7px; height: 7px; border-radius: 50%; background: {{ $isOnline ? '#16a34a' : '#dc2626' }};"></span>
                      <span id="espStatusText-{{ $node->id }}">{{ $isOnline ? 'ONLINE' : 'OFFLINE' }}</span>
                    </span>
                  </td>

                  <td class="esp-td-telemetry" data-label="Telemetri" style="padding: 14px;">
                    <div>
                      <div id="espCount-{{ $node->id }}" style="font-weight: 700; color: #0369a1;">{{ number_format($node->telemetry_count ?? 0) }} Data</div>
                      <div id="espLastActive-{{ $node->id }}" style="font-size: 11.5px; color: #64748b;">{{ $lastActiveText }}</div>
                    </div>
                  </td>

                  <td class="esp-td-timer" data-label="Waktu Uji" style="padding: 14px;">
                    @php
                      $timer = $node->test_timer ?? ['elapsed_seconds' => 0, 'formatted' => '00j : 00m : 00d', 'is_running' => false, 'status_label' => 'STANDBY'];
                      $timerRunning = !empty($timer['is_running']);
                      $timerElapsed = (int) ($timer['elapsed_seconds'] ?? 0);
                      $timerBadgeBg = $timerRunning ? '#dcfce7' : ($timerElapsed > 0 ? '#fee2e2' : '#f1f5f9');
                      $timerBadgeColor = $timerRunning ? '#166534' : ($timerElapsed > 0 ? '#991b1b' : '#64748b');
                    @endphp
                    <div class="esp-timer-wrap">
                      <div style="display: flex; align-items: center; gap: 6px; margin-bottom: 5px;">
                        <strong id="espTimerVal-{{ $node->id }}" style="font-family: 'JetBrains Mono', monospace; font-size: 12.5px; color: {{ $timerRunning ? '#047857' : '#334155' }};">{{ $timer['formatted'] }}</strong>
                        <span id="espTimerStatus-{{ $node->id }}" style="font-size: 10.5px; font-weight: 700; padding: 2px 7px; border-radius: 6px; background: {{ $timerBadgeBg }}; color: {{ $timerBadgeColor }};">{{ $timer['status_label'] }}</span>
                      </div>
                      <div>
                        <button type="button" onclick="resetEspSensorTimer({{ $node->id }}, '{{ addslashes($node->node_code) }}')" style="background: #f1f5f9; color: #475569; border: none; border-radius: 6px; padding: 3px 9px; font-size: 11px; font-weight: 700; cursor: pointer;">Reset</button>
                      </div>
                    </div>
                  </td>

                  <td class="esp-td-actions" style="padding: 14px; text-align: center;">
                    <div class="esp-action-group" style="display: inline-flex; gap: 6px; flex-wrap: wrap; justify-content: center;">
                      <a href="{{ route('dashboard') }}?node_code={{ urlencode($node->node_code) }}" class="btn-action btn-action-monitor" title="Pantau Node Ini di Overview">
                        <i data-lucide="activity" style="width: 14px; height: 14px;"></i> Pantau
                      </a>
                      <button type="button" class="btn-action" onclick="openSnippetModal('{{ addslashes($node->node_code) }}', '{{ addslashes($node->node_name) }}', '{{ addslashes($node->i2c_address ?: 'SPI (CS:5)') }}')" title="Lihat Kode Konfigurasi Firmware Arduino">
                        <i data-lucide="code-2" style="width: 14px; height: 14px;"></i> Kode ESP
                      </button>
                      <button type="button" class="btn-action btn-action-edit" onclick="openEditEspModal({{ json_encode([
                        'id' => $node->id,
                        'node_code' => $node->node_code,
                        'node_name' => $node->node_name,
                        'sensor_model' => $node->sensor_model,
                        'firmware_version' => $node->firmware_version,
                        'motor_speed_rpm' => $node->motor_speed_rpm,
                      ]) }})" title="Edit Node ESP32">
                        <i data-lucide="edit-2" style="width: 14px; height: 14px;"></i> Edit
                      </button>
                      <button type="button" class="btn-action btn-action-delete" onclick="openDeleteEspModal({{ $node->id }}, '{{ addslashes($node->node_code) }}', '{{ addslashes($node->node_name) }}', {{ (int) ($node->telemetry_count ?? 0) }})" title="Hapus / Kurangi Node ESP32">
                        <i data-lucide="trash-2" style="width: 14px; height: 14px;"></i> Hapus
                      </button>
                    </div>
                  </td>
                </tr>
              @empty
                <tr>
                  <td colspan="8" style="text-align: center; padding: 36px; color: #64748b;">
                    Belum ada node ESP32 terdaftar. Klik tombol <strong>+ Tambah ESP32</strong> untuk menambahkan perangkat baru.
                  </td>
                </tr>
              @endforelse
            </tbody>
          </table>
        </div>

        <div class="esp-endpoint-footer" style="margin-top: 16px; padding-top: 14px; border-top: 1px solid #f1f5f9; display: flex; justify-content: space-between; align-items: center; font-size: 13px; color: #64748b; font-weight: 600;">
          <div style="display: flex; align-items: center; gap: 8px;">
            <span style="width: 8px; height: 8px; border-radius: 50%; background: #10b981; display: inline-block;"></span>
            <span>Endpoint Penerimaan Data ESP32: <code style="background: #f1f5f9; padding: 2px 8px; border-radius: 6px; color: #0f172a; font-family: 'JetBrains Mono', monospace;">POST /api/telemetry</code> dengan parameter <code style="background: #f1f5f9; padding: 2px 8px; border-radius: 6px; color: #0f172a; font-family: 'JetBrains Mono', monospace;">node_code</code>.</span>
          </div>
        </div>
      </div>

    </main>
  </div>

  <!-- ================= MODAL: TAMBAH / EDIT ESP32 ================= -->
  <div class="modal-backdrop" id="espModalBackdrop" onclick="if(event.target === this) closeEspModal()">
    <div class="modal-box">
      <div class="modal-header">
        <div class="modal-title">
          <i data-lucide="cpu" id="espModalIcon" style="width: 20px; height: 20px; color: #156347;"></i>
          <span id="espModalTitle">Tambah Perangkat ESP32 Baru</span>
        </div>
        <button class="modal-close-btn" onclick="closeEspModal()">
          <i data-lucide="x" style="width: 20px; height: 20px;"></i>
        </button>
      </div>

      <form id="espForm" onsubmit="handleEspFormSubmit(event)">
        <div class="modal-body">
          <input type="hidden" id="formEspId" value="">

          <div class="form-group">
            <label class="form-label">Kode Node ESP32 <span style="color: #dc2626;">*</span></label>
            <input type="text" id="formNodeCode" class="form-input" style="font-family: 'JetBrains Mono', monospace; text-transform: uppercase;" placeholder="ESP32-GEARSENSE-02" required>
            <span style="font-size: 11px; color: #64748b;">Huruf kapital, angka, dan strip. Harus sama dengan kode Arduino ESP32.</span>
          </div>

          <div class="form-group">
            <label class="form-label">Nama Unit / Lokasi Konveyor <span style="color: #dc2626;">*</span></label>
            <input type="text" id="formNodeName" class="form-input" placeholder="Contoh: Rig Konveyor Line 2 - Gearbox Sekunder" required>
          </div>

          <div class="form-group">
            <label class="form-label">Model Sensor Getaran</label>
            <input type="text" id="formSensorModel" class="form-input" value="ADXL345 Tri-Axis Digital Accelerometer">
          </div>

          <div class="responsive-2col-grid" style="display: grid; grid-template-columns: 1fr 1fr; gap: 14px;">
            <div class="form-group">
              <label class="form-label">RPM Motor Nominal</label>
              <input type="number" id="formMotorRpm" class="form-input" value="1450" min="0" max="10000">
            </div>
            <div class="form-group">
              <label class="form-label">Versi Firmware ESP32</label>
              <input type="text" id="formFirmwareVersion" class="form-input" style="font-family: 'JetBrains Mono', monospace;" value="v1.4.2-esp32">
            </div>
          </div>
        </div>

        <div class="modal-footer">
          <button type="button" class="btn-action" onclick="closeEspModal()" style="padding: 9px 18px; font-size: 13.5px;">Batal</button>
          <button type="submit" id="btnSubmitEsp" style="background: #156347; color: #ffffff; border: none; border-radius: 10px; padding: 9px 22px; font-size: 13.5px; font-weight: 700; cursor: pointer;">
            <span id="espSubmitBtnText">Simpan Perangkat ESP32</span>
          </button>
        </div>
      </form>
    </div>
  </div>

  <!-- ================= MODAL: HAPUS / KURANGI SATU ESP32 ================= -->
  <div class="modal-backdrop" id="deleteEspModalBackdrop" onclick="if(event.target === this) closeDeleteEspModal()">
    <div class="modal-box" style="width: 490px;">
      <div class="modal-header">
        <div class="modal-title" style="color: #dc2626;">
          <i data-lucide="alert-triangle" style="width: 20px; height: 20px; color: #dc2626;"></i>
          <span>Konfirmasi Kurangi / Hapus ESP32</span>
        </div>
        <button class="modal-close-btn" onclick="closeDeleteEspModal()">
          <i data-lucide="x" style="width: 20px; height: 20px;"></i>
        </button>
      </div>

      <div class="modal-body">
        <input type="hidden" id="deleteEspId" value="">
        <div style="background: #fee2e2; border-left: 4px solid #ef4444; padding: 12px 16px; border-radius: 8px; font-size: 13px; color: #991b1b;">
          Apakah Anda yakin ingin menghapus perangkat <strong id="deleteEspCode">...</strong> (<span id="deleteEspName">...</span>)?
        </div>

        <div id="deleteTelemetryWarning" style="font-size: 12.5px; color: #475569; background: #f8fafc; padding: 12px 14px; border-radius: 10px; border: 1px solid #e2e8f0;">
          Perangkat ini memiliki <strong id="deleteEspDataCount">0</strong> rekaman data telemetri di database.
          <label style="display: flex; align-items: center; gap: 8px; margin-top: 10px; cursor: pointer; font-weight: 600; color: #b91c1c;">
            <input type="checkbox" id="chkDeleteTelemetry" style="width: 16px; height: 16px; accent-color: #dc2626;">
            <span>Hapus sekalian seluruh riwayat telemetri &amp; log insiden milik node ini</span>
          </label>
        </div>
      </div>

      <div class="modal-footer">
        <button type="button" class="btn-action" onclick="closeDeleteEspModal()" style="padding: 9px 18px; font-size: 13.5px;">Batal</button>
        <button type="button" id="btnConfirmDeleteEsp" onclick="confirmDeleteEsp()" style="background: #dc2626; color: #ffffff; border: none; border-radius: 10px; padding: 9px 22px; font-size: 13.5px; font-weight: 700; cursor: pointer; display: inline-flex; align-items: center; gap: 6px;">
          <i data-lucide="trash-2" style="width: 16px; height: 16px;"></i>
          <span>Hapus Perangkat</span>
        </button>
      </div>
    </div>
  </div>

  <!-- ================= MODAL: HAPUS BEBERAPA ESP32 SEKALIGUS ================= -->
  <div class="modal-backdrop" id="bulkDeleteEspModalBackdrop" onclick="if(event.target === this) closeBulkDeleteModal()">
    <div class="modal-box" style="width: 500px;">
      <div class="modal-header">
        <div class="modal-title" style="color: #dc2626;">
          <i data-lucide="trash-2" style="width: 20px; height: 20px; color: #dc2626;"></i>
          <span>Kurangi Beberapa Perangkat ESP32</span>
        </div>
        <button class="modal-close-btn" onclick="closeBulkDeleteModal()">
          <i data-lucide="x" style="width: 20px; height: 20px;"></i>
        </button>
      </div>

      <div class="modal-body">
        <div style="background: #fee2e2; border-left: 4px solid #ef4444; padding: 12px 16px; border-radius: 8px; font-size: 13px; color: #991b1b;">
          Anda akan menghapus <strong id="bulkDeleteCountText">0</strong> perangkat ESP32 terpilih sekaligus:
          <div id="bulkDeleteCodesList" style="margin-top: 6px; font-family: 'JetBrains Mono', monospace; font-weight: 700; font-size: 12px;"></div>
        </div>

        <label style="display: flex; align-items: center; gap: 8px; cursor: pointer; font-size: 12.5px; font-weight: 600; color: #b91c1c; background: #f8fafc; padding: 12px 14px; border-radius: 10px; border: 1px solid #e2e8f0;">
          <input type="checkbox" id="chkBulkDeleteTelemetry" style="width: 16px; height: 16px; accent-color: #dc2626;">
          <span>Hapus sekalian riwayat telemetri &amp; log insiden milik seluruh node yang dipilih</span>
        </label>
      </div>

      <div class="modal-footer">
        <button type="button" class="btn-action" onclick="closeBulkDeleteModal()" style="padding: 9px 18px; font-size: 13.5px;">Batal</button>
        <button type="button" id="btnConfirmBulkDeleteEsp" onclick="confirmBulkDeleteEsp()" style="background: #dc2626; color: #ffffff; border: none; border-radius: 10px; padding: 9px 22px; font-size: 13.5px; font-weight: 700; cursor: pointer;">
          Hapus Semua Terpilih
        </button>
      </div>
    </div>
  </div>

  <!-- ================= MODAL: SNIPPET KONFIGURASI FIRMWARE ESP32 ================= -->
  <div class="modal-backdrop" id="snippetModalBackdrop" onclick="if(event.target === this) closeSnippetModal()">
    <div class="modal-box" style="width: 620px;">
      <div class="modal-header">
        <div class="modal-title">
          <i data-lucide="code-2" style="width: 20px; height: 20px; color: #156347;"></i>
          <span>Konfigurasi Kode Arduino untuk <span id="snippetTitleCode">ESP32</span></span>
        </div>
        <button class="modal-close-btn" onclick="closeSnippetModal()">
          <i data-lucide="x" style="width: 20px; height: 20px;"></i>
        </button>
      </div>

      <div class="modal-body">
        <p style="font-size: 13px; color: #475569; margin: 0;">
          Sesuaikan identitas node berikut pada kode firmware ESP32 di Arduino IDE agar data getaran terpetakan tepat ke unit <strong id="snippetUnitName">...</strong>:
        </p>
        <div class="code-snippet-box" id="snippetCodeContent" data-no-translate></div>
      </div>

      <div class="modal-footer">
        <button type="button" class="btn-action" onclick="copySnippetCode()" style="background: #eef7f1; color: #156347; border-color: #228b63; padding: 9px 16px; font-size: 13px;">
          <i data-lucide="copy" style="width: 15px; height: 15px;"></i> Salin Konfigurasi
        </button>
        <button type="button" class="btn-action" onclick="closeSnippetModal()" style="padding: 9px 18px; font-size: 13px;">Tutup</button>
      </div>
    </div>
  </div>

  <!-- TOAST CONTAINER -->
  <div class="toast-container" id="toastContainer"></div>

  @include('partials.sensor-timer-helpers')
  <script>
    const csrfToken = '{{ csrf_token() }}';
    const suggestedCode = '{{ $suggestedNodeCode }}';

    // 1. LIVE CLOCK WIB
    setInterval(function() {
      const el = document.getElementById('liveTimestamp');
      if (!el) return;
      const now = new Date();
      const months = ['Jan', 'Feb', 'Mar', 'Apr', 'Mei', 'Jun', 'Jul', 'Agu', 'Sep', 'Okt', 'Nov', 'Des'];
      const day = String(now.getDate()).padStart(2, '0');
      const month = months[now.getMonth()];
      const year = now.getFullYear();
      const hrs = String(now.getHours()).padStart(2, '0');
      const mins = String(now.getMinutes()).padStart(2, '0');
      const secs = String(now.getSeconds()).padStart(2, '0');
      el.innerText = `${day} ${month} ${year}, ${hrs}:${mins}:${secs} WIB`;
    }, 1000);

    // 2. TOAST NOTIFICATION
    function showToast(message, type = 'success') {
      const container = document.getElementById('toastContainer');
      const toast = document.createElement('div');
      toast.className = `toast toast-${type}`;
      const iconName = type === 'danger' ? 'alert-circle' : (type === 'warning' ? 'alert-triangle' : 'check-circle-2');
      const iconColor = type === 'danger' ? '#dc2626' : (type === 'warning' ? '#d97706' : '#059669');
      toast.innerHTML = `<i data-lucide="${iconName}" style="width:18px;height:18px;color:${iconColor};flex-shrink:0;"></i><span>${message}</span>`;
      container.appendChild(toast);
      if (typeof lucide !== 'undefined') lucide.createIcons();
      requestAnimationFrame(() => toast.classList.add('show'));
      setTimeout(() => {
        toast.classList.remove('show');
        setTimeout(() => toast.remove(), 300);
      }, 3600);
    }

    // 3. FILTER TABLE
    function filterEspTable() {
      const q = (document.getElementById('espSearchInput').value || '').toLowerCase().trim();
      const statusFilter = document.getElementById('espStatusFilter').value;
      const rows = document.querySelectorAll('#espTableBody .esp-row');
      let visible = 0;

      rows.forEach(row => {
        const code = (row.getAttribute('data-code') || '').toLowerCase();
        const name = (row.getAttribute('data-name') || '').toLowerCase();
        const ip = (row.getAttribute('data-ip') || '').toLowerCase();
        const status = (row.getAttribute('data-status') || 'OFFLINE').toUpperCase();

        const matchText = !q || code.includes(q) || name.includes(q) || ip.includes(q);
        const matchStatus = (statusFilter === 'ALL') || (status === statusFilter);

        if (matchText && matchStatus) {
          row.style.display = '';
          visible++;
        } else {
          row.style.display = 'none';
        }
      });

      const countEl = document.getElementById('showingEspCount');
      if (countEl) countEl.innerText = visible;
    }

    // 4. MULTI-SELECT CHECKBOXES (KURANGI BEBERAPA ESP)
    function toggleSelectAllEsp(master) {
      document.querySelectorAll('.esp-checkbox').forEach(cb => {
        const row = cb.closest('.esp-row');
        if (!row || row.style.display !== 'none') {
          cb.checked = master.checked;
        }
      });
      updateSelectedCount();
    }

    function getSelectedEspItems() {
      const selected = [];
      document.querySelectorAll('.esp-checkbox:checked').forEach(cb => {
        selected.push({
          id: parseInt(cb.value, 10),
          code: cb.getAttribute('data-code') || ''
        });
      });
      return selected;
    }

    function updateSelectedCount() {
      const selected = getSelectedEspItems();
      const btn = document.getElementById('btnBulkDeleteEsp');
      const label = document.getElementById('selectedCountLabel');
      if (label) label.innerText = selected.length;
      if (btn) btn.style.display = selected.length > 0 ? 'inline-flex' : 'none';
    }

    // 5. MODAL TAMBAH / EDIT ESP32
    function openAddEspModal() {
      document.getElementById('formEspId').value = '';
      document.getElementById('espModalTitle').innerText = 'Tambah Perangkat ESP32 Baru';
      document.getElementById('espSubmitBtnText').innerText = 'Simpan Perangkat ESP32';
      document.getElementById('formNodeCode').value = suggestedCode;
      document.getElementById('formNodeName').value = '';
      document.getElementById('formSensorModel').value = 'ADXL345 Tri-Axis Digital Accelerometer';
      document.getElementById('formMotorRpm').value = '1450';
      document.getElementById('formFirmwareVersion').value = 'v2.0-rf-spi';
      document.getElementById('espModalBackdrop').classList.add('show');
    }

    function openEditEspModal(node) {
      document.getElementById('formEspId').value = node.id;
      document.getElementById('espModalTitle').innerText = 'Edit Konfigurasi ' + node.node_code;
      document.getElementById('espSubmitBtnText').innerText = 'Simpan Perubahan';
      document.getElementById('formNodeCode').value = node.node_code || '';
      document.getElementById('formNodeName').value = node.node_name || '';
      document.getElementById('formSensorModel').value = node.sensor_model || 'ADXL345 Tri-Axis Digital Accelerometer';
      document.getElementById('formMotorRpm').value = node.motor_speed_rpm ?? 1450;
      document.getElementById('formFirmwareVersion').value = node.firmware_version || 'v2.0-rf-spi';
      document.getElementById('espModalBackdrop').classList.add('show');
    }

    function closeEspModal() {
      document.getElementById('espModalBackdrop').classList.remove('show');
    }

    async function handleEspFormSubmit(event) {
      event.preventDefault();
      const id = document.getElementById('formEspId').value;
      const isEdit = Boolean(id);
      const url = isEdit ? `/manajemen-esp/nodes/${id}` : '/manajemen-esp/nodes';

      const payload = {
        node_code: document.getElementById('formNodeCode').value,
        node_name: document.getElementById('formNodeName').value,
        sensor_model: document.getElementById('formSensorModel').value,
        motor_speed_rpm: document.getElementById('formMotorRpm').value,
        firmware_version: document.getElementById('formFirmwareVersion').value,
      };

      const btn = document.getElementById('btnSubmitEsp');
      btn.disabled = true;

      try {
        const res = await fetch(url, {
          method: 'POST',
          headers: {
            'Content-Type': 'application/json',
            'Accept': 'application/json',
            'X-CSRF-TOKEN': csrfToken,
          },
          body: JSON.stringify(payload),
        });
        const data = await res.json();

        if (!res.ok) {
          const firstError = data.errors ? Object.values(data.errors)[0][0] : (data.message || 'Gagal menyimpan node ESP32.');
          showToast(firstError, 'danger');
          btn.disabled = false;
          return;
        }

        showToast(data.message || 'Perangkat ESP32 berhasil disimpan.', 'success');
        closeEspModal();
        setTimeout(() => window.location.reload(), 650);
      } catch (err) {
        showToast('Terjadi kesalahan jaringan saat menyimpan.', 'danger');
        btn.disabled = false;
      }
    }

    // 6. MODAL HAPUS SATU ESP32
    function openDeleteEspModal(id, code, name, dataCount) {
      document.getElementById('deleteEspId').value = id;
      document.getElementById('deleteEspCode').innerText = code;
      document.getElementById('deleteEspName').innerText = name;
      document.getElementById('deleteEspDataCount').innerText = Number(dataCount || 0).toLocaleString('id-ID');
      document.getElementById('chkDeleteTelemetry').checked = false;
      document.getElementById('deleteEspModalBackdrop').classList.add('show');
    }

    function closeDeleteEspModal() {
      document.getElementById('deleteEspModalBackdrop').classList.remove('show');
    }

    async function confirmDeleteEsp() {
      const id = document.getElementById('deleteEspId').value;
      const deleteTelemetry = document.getElementById('chkDeleteTelemetry').checked;
      const btn = document.getElementById('btnConfirmDeleteEsp');
      btn.disabled = true;

      try {
        const res = await fetch(`/manajemen-esp/nodes/${id}`, {
          method: 'DELETE',
          headers: {
            'Content-Type': 'application/json',
            'Accept': 'application/json',
            'X-CSRF-TOKEN': csrfToken,
          },
          body: JSON.stringify({ delete_telemetry: deleteTelemetry }),
        });
        const data = await res.json();
        if (!res.ok || !data.success) {
          showToast(data.message || 'Gagal menghapus perangkat.', 'danger');
          btn.disabled = false;
          return;
        }
        showToast(data.message, 'success');
        closeDeleteEspModal();
        setTimeout(() => window.location.reload(), 650);
      } catch (err) {
        showToast('Gagal menghubungi server.', 'danger');
        btn.disabled = false;
      }
    }

    // 7. MODAL HAPUS BANYAK ESP32 SEKALIGUS
    function openBulkDeleteModal() {
      const selected = getSelectedEspItems();
      if (selected.length === 0) return;
      document.getElementById('bulkDeleteCountText').innerText = selected.length;
      document.getElementById('bulkDeleteCodesList').innerText = selected.map(s => s.code).join(', ');
      document.getElementById('chkBulkDeleteTelemetry').checked = false;
      document.getElementById('bulkDeleteEspModalBackdrop').classList.add('show');
    }

    function closeBulkDeleteModal() {
      document.getElementById('bulkDeleteEspModalBackdrop').classList.remove('show');
    }

    async function confirmBulkDeleteEsp() {
      const selected = getSelectedEspItems();
      if (selected.length === 0) return;
      const ids = selected.map(s => s.id);
      const deleteTelemetry = document.getElementById('chkBulkDeleteTelemetry').checked;
      const btn = document.getElementById('btnConfirmBulkDeleteEsp');
      btn.disabled = true;

      try {
        const res = await fetch('/manajemen-esp/nodes/bulk-delete', {
          method: 'POST',
          headers: {
            'Content-Type': 'application/json',
            'Accept': 'application/json',
            'X-CSRF-TOKEN': csrfToken,
          },
          body: JSON.stringify({ ids, delete_telemetry: deleteTelemetry }),
        });
        const data = await res.json();
        if (!res.ok || !data.success) {
          showToast(data.message || 'Gagal menghapus perangkat terpilih.', 'danger');
          btn.disabled = false;
          return;
        }
        showToast(data.message, 'success');
        closeBulkDeleteModal();
        setTimeout(() => window.location.reload(), 650);
      } catch (err) {
        showToast('Gagal menghubungi server.', 'danger');
        btn.disabled = false;
      }
    }

    // 8. MODAL SNIPPET FIRMWARE ARDUINO
    function openSnippetModal(nodeCode, nodeName, busInfo) {
      document.getElementById('snippetTitleCode').innerText = nodeCode;
      document.getElementById('snippetUnitName').innerText = nodeName;
      const hostUrl = window.location.origin;
      const iotApiKey = @json(config('services.gearsense_iot.api_key', ''));
      const code =
`// Identitas Unik Node ESP32 (${nodeName})
// Antarmuka Sensor: ${busInfo || 'SPI (CS:5)'} | Model AI: Random Forest (300 Trees)
#define GEARSENSE_NODE_CODE       "${nodeCode}"
#define GEARSENSE_SERVER_BASE_URL "${hostUrl}"
#define GEARSENSE_IOT_API_KEY     "${iotApiKey}"
// Pin SPI ADXL345: SCK=18, MISO(SDO)=19, MOSI(SDA)=23, CS=5

// Header wajib pada HTTP POST ESP32:
// http.addHeader("X-API-KEY", IOT_API_KEY);

// Payload JSON yang dikirim ke /api/telemetry tiap 1 detik (50 Hz window, m/s^2):
// { "node_code": "${nodeCode}", "wl_z": ..., "p2p_z": ..., "wl_y": ..., "rf_score": ..., "confidence_score": ..., "condition": "NORMAL" }`;
      document.getElementById('snippetCodeContent').innerText = code;
      document.getElementById('snippetModalBackdrop').classList.add('show');
    }

    function closeSnippetModal() {
      document.getElementById('snippetModalBackdrop').classList.remove('show');
    }

    function copySnippetCode() {
      const text = document.getElementById('snippetCodeContent').innerText;
      if (navigator.clipboard && navigator.clipboard.writeText) {
        navigator.clipboard.writeText(text).then(() => {
          showToast('Konfigurasi firmware berhasil disalin ke clipboard.', 'info');
        });
      }
    }

    // 9. AUTO-POLLING STATUS KONEKSI & WAKTU PENGUJIAN SEMUA NODE TIAP 3 DETIK
    @php
      $espTimersSeed = [];
      foreach ($nodes as $node) {
        $espTimersSeed[$node->id] = $node->test_timer ?? [
          'node_code' => $node->node_code,
          'elapsed_seconds' => 0,
          'is_running' => false,
          'status_label' => 'STANDBY',
        ];
      }
    @endphp
    const espTimersMap = {!! json_encode($espTimersSeed) !!};

    function renderEspNodeTimer(nodeId) {
      const t = espTimersMap[nodeId];
      if (!t) return;
      const valEl = document.getElementById(`espTimerVal-${nodeId}`);
      const statusEl = document.getElementById(`espTimerStatus-${nodeId}`);
      const meta = getSensorTimerStatusMeta(t);

      if (valEl) {
        valEl.innerText = formatSensorTestDuration(t.elapsed_seconds);
        valEl.style.color = meta.textColor;
      }
      if (statusEl) {
        statusEl.innerText = meta.label;
        statusEl.style.background = meta.bg;
        statusEl.style.color = meta.color;
      }
    }

    async function resetEspSensorTimer(nodeId, nodeCode) {
      const timer = await postSensorTimerAction(nodeCode, 'reset');
      if (timer) {
        espTimersMap[nodeId] = timer;
        renderEspNodeTimer(nodeId);
      }
    }

    setInterval(() => {
      Object.keys(espTimersMap).forEach(nodeId => {
        const t = espTimersMap[nodeId];
        if (t && t.is_running) {
          t.elapsed_seconds = (parseInt(t.elapsed_seconds, 10) || 0) + 1;
          renderEspNodeTimer(nodeId);
        }
      });
    }, 1000);

    async function pollEspLiveStatus() {
      try {
        const res = await fetch('/manajemen-esp/live-status');
        if (!res.ok) return;
        const data = await res.json();
        if (!data.success) return;

        document.getElementById('kpiTotalNodes').innerText = `${data.total_nodes} Unit`;
        document.getElementById('kpiOnlineNodes').innerText = `${data.online_count} Aktif`;
        document.getElementById('kpiOfflineNodes').innerText = `${data.offline_count} Standby`;
        document.getElementById('kpiTotalTelemetries').innerText = `${Number(data.total_telemetries || 0).toLocaleString('id-ID')} Data`;

        (data.nodes || []).forEach(n => {
          const row = document.querySelector(`.esp-row[data-id="${n.id}"]`);
          if (row) {
            row.setAttribute('data-status', n.status);
            row.setAttribute('data-ip', n.ip_address === '-' ? '' : n.ip_address);
          }

          const badge = document.getElementById(`espStatusBadge-${n.id}`);
          const text = document.getElementById(`espStatusText-${n.id}`);
          if (badge && text) {
            badge.className = n.is_online ? 'esp-badge-online' : 'esp-badge-offline';
            const dot = badge.querySelector('span:first-child');
            if (dot) dot.style.background = n.is_online ? '#16a34a' : '#dc2626';
            text.innerText = n.status;
          }

          const countEl = document.getElementById(`espCount-${n.id}`);
          if (countEl) countEl.innerText = `${Number(n.telemetry_count || 0).toLocaleString('id-ID')} Data`;

          const lastEl = document.getElementById(`espLastActive-${n.id}`);
          if (lastEl) lastEl.innerText = n.last_active;

          const ipEl = document.getElementById(`espIp-${n.id}`);
          if (ipEl && n.ip_address && n.ip_address !== '-') {
            ipEl.innerText = n.ip_address;
          }

          if (n.test_timer) {
            espTimersMap[n.id] = n.test_timer;
            renderEspNodeTimer(n.id);
          }
        });
      } catch (e) {}
    }

    setInterval(pollEspLiveStatus, 3000);
  </script>
</body>
</html>
