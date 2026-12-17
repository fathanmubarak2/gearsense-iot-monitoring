<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0, viewport-fit=cover">
  <title>Gearsense - Live Monitoring Getaran Real-Time</title>
  
    <!-- Font: General Sans (Fontshare CDN) -->
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://api.fontshare.com/v2/css?f[]=general-sans@400,500,600,700,800&display=swap" rel="stylesheet">
  <script src="https://unpkg.com/lucide@latest"></script>
  <!-- Chart.js untuk grafik getaran interaktif halus -->
  
    <!-- Framework: Bootstrap 5 -->
  @include('partials.frameworks')

  <style>
    /* =========================================================================
     * DEFINISI FONT GENERAL SANS (HTTPS CDN) - SEMUA BOBOT (400, 500, 600, 700)
     * ========================================================================= */
    @font-face {
      font-family: 'General Sans';
      src: url('https://cdn.fontshare.com/wf/MFQT7HFGCR2L5ULQTW6YXYZXXHMPKLJ3/YWQ244D6TACUX5JBKATPOW5I5MGJ3G73/7YY3ZAAE3TRV2LANYOLXNHTPHLXVWTKH.woff2') format('woff2'),
           url('https://cdn.fontshare.com/wf/MFQT7HFGCR2L5ULQTW6YXYZXXHMPKLJ3/YWQ244D6TACUX5JBKATPOW5I5MGJ3G73/7YY3ZAAE3TRV2LANYOLXNHTPHLXVWTKH.woff') format('woff'),
           url('https://cdn.fontshare.com/wf/MFQT7HFGCR2L5ULQTW6YXYZXXHMPKLJ3/YWQ244D6TACUX5JBKATPOW5I5MGJ3G73/7YY3ZAAE3TRV2LANYOLXNHTPHLXVWTKH.ttf') format('truetype');
      font-weight: 400;
      font-display: swap;
      font-style: normal;
    }
    @font-face {
      font-family: 'General Sans';
      src: url('https://cdn.fontshare.com/wf/3RZHWSNONLLWJK3RLPEKUZOMM56GO4LJ/BPDRY7AHVI3MCDXXVXTQQ76H3UXA63S3/SB2OEB6IKZPRR6JT4GFJ2TFT6HBB6AZN.woff2') format('woff2'),
           url('https://cdn.fontshare.com/wf/3RZHWSNONLLWJK3RLPEKUZOMM56GO4LJ/BPDRY7AHVI3MCDXXVXTQQ76H3UXA63S3/SB2OEB6IKZPRR6JT4GFJ2TFT6HBB6AZN.woff') format('woff'),
           url('https://cdn.fontshare.com/wf/3RZHWSNONLLWJK3RLPEKUZOMM56GO4LJ/BPDRY7AHVI3MCDXXVXTQQ76H3UXA63S3/SB2OEB6IKZPRR6JT4GFJ2TFT6HBB6AZN.ttf') format('truetype');
      font-weight: 500;
      font-display: swap;
      font-style: normal;
    }
    @font-face {
      font-family: 'General Sans';
      src: url('https://cdn.fontshare.com/wf/K46YRH762FH3QJ25IQM3VAXAKCHEXXW4/ISLWQPUZHZF33LRIOTBMFOJL57GBGQ4B/3ZLMEXZEQPLTEPMHTQDAUXP5ZZXCZAEN.woff2') format('woff2'),
           url('https://cdn.fontshare.com/wf/K46YRH762FH3QJ25IQM3VAXAKCHEXXW4/ISLWQPUZHZF33LRIOTBMFOJL57GBGQ4B/3ZLMEXZEQPLTEPMHTQDAUXP5ZZXCZAEN.woff') format('woff'),
           url('https://cdn.fontshare.com/wf/K46YRH762FH3QJ25IQM3VAXAKCHEXXW4/ISLWQPUZHZF33LRIOTBMFOJL57GBGQ4B/3ZLMEXZEQPLTEPMHTQDAUXP5ZZXCZAEN.ttf') format('truetype');
      font-weight: 600;
      font-display: swap;
      font-style: normal;
    }
    @font-face {
      font-family: 'General Sans';
      src: url('https://cdn.fontshare.com/wf/KWXO5X3YW4X7OLUMPO4X24HQJGJU7E2Q/VOWUQZS3YLP66ZHPTXAFSH6YACY4WJHT/NIQ54PVBBIWVK3PFSOIOUJSXIJ5WTNDP.woff2') format('woff2'),
           url('https://cdn.fontshare.com/wf/KWXO5X3YW4X7OLUMPO4X24HQJGJU7E2Q/VOWUQZS3YLP66ZHPTXAFSH6YACY4WJHT/NIQ54PVBBIWVK3PFSOIOUJSXIJ5WTNDP.woff') format('woff'),
           url('https://cdn.fontshare.com/wf/KWXO5X3YW4X7OLUMPO4X24HQJGJU7E2Q/VOWUQZS3YLP66ZHPTXAFSH6YACY4WJHT/NIQ54PVBBIWVK3PFSOIOUJSXIJ5WTNDP.ttf') format('truetype');
      font-weight: 700;
      font-display: swap;
      font-style: normal;
    }

                :root {
      --font-heading: 'General Sans', sans-serif;
      --font-body: 'General Sans', sans-serif;
      --font-mono: 'JetBrains Mono', monospace;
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
      font-family: 'General Sans', sans-serif;
    }

    /* Semua Judul & Nilai Menggunakan General Sans */
    h1, h2, h3, h4, .admin-main-name, .brand-tagline {
      font-family: 'General Sans', sans-serif;
      font-weight: 700;
      letter-spacing: -0.015em;
    }

    .kpi-value {
      font-family: 'General Sans', sans-serif;
      font-weight: 700;
      letter-spacing: -0.02em;
    }

    /* SEMUA SUB JUDUL HARUS BOLD (font-weight: 700) */
    .section-title,
    .section-title span,
    .menu-category-title,
    .admin-sub-title,
    .kpi-header,
    .kpi-header span,
    .telemetry-title,
    .telemetry-title span,
    .info-card-header,
    .info-card-header span,
    .hero-header,
    h2, h3, h4, h5, h6 {
      font-family: 'General Sans', sans-serif;
      font-weight: 700 !important;
    }

    .section-title {
      font-size: 13.5px;
      color: #042f2e;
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

    /* ================= MAIN CONTENT ================= */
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
      transition: padding 0.3s ease;
    }

    /* TOP BAR PILL */
    .topbar-pill-container {
      display: flex;
      justify-content: flex-start;
    }

    .topbar-pill {
      background: #f0fdfa;
      box-shadow: 0 0 0 0.5px #99f6e4 inset, 0 2px 8px rgba(0, 0, 0, 0.04);
      padding: 12px 28px;
      border-radius: 14px;
      display: flex;
      align-items: center;
      gap: 20px;
      font-size: 15px;
      color: #0f172a;
    }

    .topbar-pill .item {
      font-weight: 700;
      display: flex;
      align-items: center;
      gap: 8px;
    }

    .topbar-pill .separator {
      color: #94a3b8;
      font-weight: 400;
    }

    .topbar-pill .time-badge {
      display: flex;
      align-items: center;
      gap: 6px;
      color: #0f172a;
    }

    /* SECTION TITLE */
    .section-title {
      color: #0f172a;
      font-size: 15px;
      font-weight: 800;
      letter-spacing: 0.5px;
      text-transform: uppercase;
      margin-bottom: -10px;
      display: flex;
      align-items: center;
      gap: 8px;
    }

    /* HERO CARD: STATUS & AI DIAGNOSIS */
    .hero-card {
      background: #f0fdfa;
      box-shadow: 0 0 0 1px rgba(153, 246, 228, 0.7) inset, 0 8px 24px -4px rgba(15, 23, 42, 0.08), 0 2px 6px -1px rgba(15, 23, 42, 0.04);
      border-radius: 18px;
      padding: 24px 30px;
    }

    .hero-header {
      font-size: 15px;
      font-weight: 800;
      color: #0f172a;
      letter-spacing: 0.3px;
      margin-bottom: 16px;
      text-transform: uppercase;
    }

    .condition-badges-row {
      display: flex;
      align-items: center;
      gap: 16px;
      margin-bottom: 22px;
    }

    .status-badge {
      display: inline-flex;
      align-items: center;
      gap: 8px;
      padding: 7px 18px;
      border-radius: 20px;
      font-size: 13px;
      font-weight: 800;
      letter-spacing: 0.5px;
      text-transform: uppercase;
      transition: all 0.2s ease;
      cursor: pointer;
    }

    .status-badge .indicator-dot {
      width: 10px;
      height: 10px;
      border-radius: 50%;
    }

    .badge-normal {
      background: #2dd4bf;
      color: #042f2e;
      box-shadow: 0 0 0 0.5px #14b8a6 inset, 0 2px 6px rgba(45, 212, 191, 0.3);
    }
    .badge-normal .indicator-dot {
      background: #115e59;
    }

    .badge-damaged {
      background: #38bdf8;
      color: #082f49;
      box-shadow: 0 0 0 0.5px #0284c7 inset;
    }
    .badge-damaged .indicator-dot {
      background: #dc2626;
    }

    .badge-scoring {
      background: #2dd4bf;
      color: #042f2e;
      box-shadow: 0 0 0 0.5px #14b8a6 inset;
    }
    .badge-scoring .indicator-dot {
      background: #facc15;
    }

    .hero-details-list {
      display: flex;
      flex-direction: column;
      gap: 12px;
      font-size: 14px;
      color: #0f172a;
    }

    .hero-details-row {
      display: flex;
      align-items: baseline;
    }

    .hero-details-row .label {
      width: 320px;
      font-weight: 700;
      display: flex;
      align-items: center;
      gap: 6px;
    }

    .hero-details-row .value {
      font-weight: 700;
      color: #0f172a;
    }

    /* KPI CARDS GRID (3 FITUR TERPILIH) */
    .kpi-grid {
      display: grid;
      grid-template-columns: repeat(3, 1fr);
      gap: 20px;
    }

    .kpi-card {
      background: #5eead4;
      border-radius: 16px;
      padding: 18px 20px;
      display: flex;
      flex-direction: column;
      align-items: center;
      justify-content: center;
      box-shadow: 0 0 0 1px #14b8a6 inset, 0 8px 20px -2px rgba(20, 184, 166, 0.25), 0 2px 6px -1px rgba(15, 23, 42, 0.06);
      transition: transform 0.2s ease, box-shadow 0.2s ease;
    }

    .kpi-card:hover {
      transform: translateY(-3px);
      box-shadow: 0 0 0 0.5px #0f766e inset, 0 8px 18px rgba(94, 234, 212, 0.35);
    }

    .kpi-header {
      font-size: 13px;
      font-weight: 700 !important;
      display: flex;
      align-items: center;
      gap: 6px;
      font-family: 'General Sans', sans-serif;
    }

    .kpi-value {
      font-size: 24px;
      font-weight: 800;
      color: #042f2e;
      margin-bottom: 8px;
      letter-spacing: -0.5px;
    }

    .kpi-footer {
      font-size: 13px;
      font-weight: 700;
      color: #0f766e;
    }

    /* TELEMETRY CARD */
    .telemetry-card {
      background: #ffffff;
      border-radius: 18px;
      padding: 22px 28px;
      box-shadow: 0 0 0 1px rgba(226, 232, 240, 0.9), 0 8px 24px -4px rgba(15, 23, 42, 0.08), 0 2px 6px -1px rgba(15, 23, 42, 0.04);
    }

    .telemetry-header-bar {
      display: flex;
      justify-content: space-between;
      align-items: center;
      margin-bottom: 12px;
    }

    .telemetry-title {
      font-size: 15px;
      font-weight: 700 !important;
      color: #042f2e;
      font-family: 'General Sans', sans-serif;
    }

    .chart-container-box {
      width: 100%;
      height: 190px;
      position: relative;
    }

    .telemetry-footer-bar {
      margin-top: 14px;
      padding-top: 12px;
      border-top: 1px solid #f1f5f9;
      font-size: 13px;
      font-weight: 700;
      color: #0f172a;
      display: flex;
      align-items: center;
      gap: 16px;
    }

    .status-dot-active {
      display: inline-block;
      width: 10px;
      height: 10px;
      border-radius: 50%;
      background: #10b981;
      box-shadow: 0 0 8px #10b981;
    }

    /* TWO COLUMNS BOTTOM SECTION */
    .bottom-two-cols {
      display: grid;
      grid-template-columns: 1fr 1.25fr;
      gap: 24px;
    }

    .info-card {
      background: #ffffff;
      border-radius: 18px;
      padding: 22px 26px;
      box-shadow: 0 0 0 1px rgba(226, 232, 240, 0.9), 0 8px 24px -4px rgba(15, 23, 42, 0.08), 0 2px 6px -1px rgba(15, 23, 42, 0.04);
    }

    .info-card-header {
      display: flex;
      align-items: center;
      gap: 10px;
      font-size: 14px;
      font-weight: 700 !important;
      color: #042f2e;
      margin-bottom: 16px;
      border-bottom: 1px solid #f1f5f9;
      padding-bottom: 12px;
      font-family: 'General Sans', sans-serif;
    }

    /* PROBABILITY BARS */
    .prob-rows-list {
      display: flex;
      flex-direction: column;
      gap: 14px;
      margin-bottom: 22px;
    }

    .prob-row {
      display: flex;
      align-items: center;
      gap: 16px;
    }

    .prob-label {
      width: 80px;
      font-size: 14px;
      font-weight: 800;
      color: #0f172a;
    }

    .prob-bar-track {
      flex-grow: 1;
      height: 24px;
      background: #f1f5f9;
      box-shadow: 0 0 0 0.5px #cbd5e1 inset;
      border-radius: 12px;
      overflow: hidden;
      position: relative;
    }

    .prob-bar-fill {
      height: 100%;
      border-radius: 12px;
      background: #0f172a;
      transition: width 0.5s ease;
    }

    .prob-pct {
      width: 50px;
      text-align: right;
      font-size: 14px;
      font-weight: 800;
      color: #0f172a;
    }

    .model-info-footer {
      font-size: 13px;
      font-weight: 800;
      color: #0f172a;
      border-top: 1px dashed #e2e8f0;
      padding-top: 12px;
      letter-spacing: 0.2px;
    }

    /* LOG ACTIVITIES LIST */
    .activity-log-list {
      display: flex;
      flex-direction: column;
      gap: 12px;
      list-style: none;
    }

    .activity-log-item {
      display: flex;
      align-items: flex-start;
      gap: 10px;
      font-size: 14px;
      color: #0f172a;
      font-weight: 700;
      line-height: 1.4;
    }

    .bullet-point {
      color: #0f172a;
      font-size: 16px;
      line-height: 1.2;
    }
  
    /* =========================================================================
     * PENEGASAN: SETIAP SUB JUDUL DI SEMUA DASHBOARD HARUS BOLD (font-weight: 700)
     * ========================================================================= */
    .section-title,
    .section-title *,
    .menu-category-title,
    .admin-sub-title,
    .kpi-header,
    .kpi-header *,
    .telemetry-title,
    .telemetry-title *,
    .info-card-header,
    .info-card-header *,
    .hero-header,
    .hero-header *,
    .login-subtitle,
    th,
    h1, h2, h3, h4, h5, h6 {
      font-family: 'General Sans', sans-serif !important;
      font-weight: 700 !important;
    }
  
    /* =========================================================================
     * EFEK ELEVASI SHADOW MODERN PADA SETIAP CARD (FRAME)
     * ========================================================================= */
    .hero-card {
      box-shadow: 0 0 0 1px rgba(153, 246, 228, 0.7) inset, 0 8px 24px -4px rgba(15, 23, 42, 0.08), 0 2px 6px -1px rgba(15, 23, 42, 0.04);
      transition: transform 0.25s ease, box-shadow 0.25s ease;
    }
    .hero-card:hover {
      box-shadow: 0 0 0 1px rgba(94, 234, 212, 1) inset, 0 12px 28px -4px rgba(15, 23, 42, 0.12), 0 4px 10px -2px rgba(15, 23, 42, 0.06) !important;
      transform: translateY(-2px);
    }

    .telemetry-card {
      box-shadow: 0 0 0 1px rgba(226, 232, 240, 0.9), 0 8px 24px -4px rgba(15, 23, 42, 0.08), 0 2px 6px -1px rgba(15, 23, 42, 0.04);
      transition: transform 0.25s ease, box-shadow 0.25s ease;
    }
    .telemetry-card:hover {
      box-shadow: 0 0 0 1px rgba(203, 213, 225, 1), 0 12px 28px -4px rgba(15, 23, 42, 0.12), 0 4px 10px -2px rgba(15, 23, 42, 0.06) !important;
      transform: translateY(-2px);
    }

    .info-card {
      box-shadow: 0 0 0 1px rgba(226, 232, 240, 0.9), 0 8px 24px -4px rgba(15, 23, 42, 0.08), 0 2px 6px -1px rgba(15, 23, 42, 0.04);
      transition: transform 0.25s ease, box-shadow 0.25s ease;
    }
    .info-card:hover {
      box-shadow: 0 0 0 1px rgba(203, 213, 225, 1), 0 12px 28px -4px rgba(15, 23, 42, 0.12), 0 4px 10px -2px rgba(15, 23, 42, 0.06) !important;
      transform: translateY(-2px);
    }

    .kpi-card {
      transition: transform 0.25s ease, box-shadow 0.25s ease;
    }
    .kpi-card:hover {
      transform: translateY(-3px);
    }

    @media (max-width: 992px) {
      .live-hero-top {
        gap: 12px !important;
        margin-bottom: 12px !important;
      }

      .live-hero-controls,
      .live-hero-metrics,
      .live-stream-top,
      .live-stream-meta,
      .live-stream-node-row,
      .scope-criteria-header,
      .scope-criteria-badges {
        flex-wrap: wrap !important;
        gap: 8px 10px !important;
      }

      .live-hero-metrics > div {
        padding: 6px 10px !important;
        font-size: 11px !important;
      }

      .live-stream-card {
        padding: 14px 14px !important;
      }

      .live-stream-top {
        padding-bottom: 12px !important;
        margin-bottom: 14px !important;
      }

      .scope-timer-row {
        flex-direction: row !important;
        flex-wrap: nowrap !important;
        align-items: center !important;
        gap: 5px !important;
        width: 100% !important;
        max-width: 100% !important;
      }

      .scope-timer-summary {
        display: inline-flex !important;
        align-items: center !important;
        flex-wrap: nowrap !important;
        gap: 5px !important;
        min-width: 0 !important;
        flex: 1 1 auto !important;
      }

      #scopeTimerNodeCode {
        font-size: clamp(9px, 2.4vw, 11px) !important;
        padding: 2px 5px !important;
        white-space: nowrap !important;
        overflow: hidden !important;
        text-overflow: ellipsis !important;
        min-width: 0 !important;
      }

      #scopeTimerVal {
        font-size: clamp(9.5px, 2.6vw, 11.5px) !important;
        white-space: nowrap !important;
        flex-shrink: 0 !important;
      }

      #scopeTimerStatusBadge {
        font-size: clamp(8.5px, 2.2vw, 10px) !important;
        padding: 2px 5px !important;
        white-space: nowrap !important;
        flex-shrink: 0 !important;
      }

      .scope-timer-reset-btn {
        position: relative !important;
        padding: 3px 7px !important;
        font-size: clamp(9px, 2.4vw, 10.5px) !important;
        min-height: 26px !important;
        white-space: nowrap !important;
        flex-shrink: 0 !important;
      }

      .scope-timer-reset-btn::after {
        content: "" !important;
        position: absolute !important;
        inset: -6px !important;
      }

      .scope-criteria-header {
        padding-bottom: 10px !important;
        margin-bottom: 10px !important;
        gap: 6px 8px !important;
      }

      .scope-criteria-badges span {
        font-size: 10px !important;
        padding: 3px 8px !important;
        border-radius: 6px !important;
      }

      .scope-criteria-grid {
        display: grid !important;
        grid-template-columns: repeat(3, minmax(0, 1fr)) !important;
        grid-auto-flow: row !important;
        grid-auto-columns: auto !important;
        overflow-x: visible !important;
        gap: 6px !important;
        margin: 0 !important;
        padding-bottom: 0 !important;
      }

      .scope-criteria-grid > div {
        padding: 8px 7px !important;
        border-radius: 10px !important;
        gap: 5px !important;
        min-width: 0 !important;
      }

      .scope-criteria-grid .criteria-card-top {
        margin-bottom: 4px !important;
        gap: 3px !important;
      }

      .scope-criteria-grid .criteria-dot {
        width: 6px !important;
        height: 6px !important;
        flex-shrink: 0 !important;
      }

      .scope-criteria-grid strong {
        font-size: 10.5px !important;
        letter-spacing: 0.1px !important;
      }

      .scope-criteria-grid .criteria-rf-badge {
        font-size: 8px !important;
        padding: 1px 4px !important;
        border-radius: 4px !important;
        white-space: normal !important;
        line-height: 1.2 !important;
      }

      .scope-criteria-grid p {
        font-size: 9.5px !important;
        line-height: 1.3 !important;
        margin-bottom: 0 !important;
      }

      .scope-criteria-grid .criteria-card-footer {
        font-size: 8.5px !important;
        padding-top: 5px !important;
        flex-direction: column !important;
        align-items: flex-start !important;
        gap: 2px !important;
        line-height: 1.25 !important;
      }

      .live-stream-section-title {
        margin-top: 18px !important;
      }
    }
    </style>
</head>
<body>
@php
    $currentRole = session('gearsense_role', 'OPERATOR');
    $isAdmin = ($currentRole === 'ADMINISTRATOR');
@endphp


  <div class="app-container">
    
    <!-- SIDEBAR WITH FLOATING DETACHED TOGGLE BUTTON -->
    @include('partials.sidebar')

    <!-- MAIN CONTENT (Pure White Background) -->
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
            <span style="font-size: 12px; padding: 3px 12px; border-radius: 6px; font-weight: 700; background: #0d8a7c; color: #ffffff; letter-spacing: 0.3px;">
              {{ $isAdmin ? 'Admin' : 'User' }}
            </span>
          </div>
          <span class="separator">|</span>
          <div class="item time-badge">
            <i data-lucide="clock" style="width: 17px; height: 17px;"></i>
            <span id="liveTimestamp">{{ \Carbon\Carbon::now("Asia/Jakarta")->translatedFormat("d M Y, H:i:s") }} WIB</span>
          </div>
          <span class="separator">|</span>
          <div class="item" style="gap: 8px;">
            <i data-lucide="cpu" style="width: 16px; height: 16px; color: #0d8a7c;"></i>
            <span style="font-size: 13px; color: #64748b; font-weight: 600;">ESP32:</span>
            <select id="scopeNodeSelect" onchange="onScopeNodeChange()" style="background: #ffffff; border: 1px solid #cbd5e1; border-radius: 8px; padding: 4px 10px; font-size: 12.5px; font-weight: 700; color: #042f2e; outline: none; cursor: pointer;">
              <option value="ALL">Semua Node</option>
              @foreach(($deviceNodes ?? collect([])) as $dn)
                <option value="{{ $dn->node_code }}" {{ request('node_code') === $dn->node_code ? 'selected' : '' }}>{{ $dn->node_code }}</option>
              @endforeach
            </select>
          </div>
        </div>
      </div>

      <!-- HERO STATUS CARD: STREAM CONTROLS -->
      <div class="hero-card" style="padding: 22px 28px;">
        <div class="live-hero-top" style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 18px; flex-wrap: wrap; gap: 14px;">
          <div class="live-hero-controls" style="display: flex; align-items: center; gap: 12px; flex-wrap: wrap;">
            <div id="streamStatusBadge" class="status-badge" style="cursor: default; padding: 8px 20px; background: #f8fafc; color: #475569; box-shadow: 0 0 0 1px #cbd5e1 inset;">
              <span class="indicator-dot" style="background: #94a3b8; box-shadow: none;"></span>
              <span id="streamStatusText">MEMERIKSA KONEKSI SENSOR ESP32...</span>
            </div>
            <button id="pauseResumeBtn" onclick="toggleStream()" style="background: #0d8a7c; color: #ffffff; border: none; border-radius: 12px; padding: 8px 18px; font-size: 13.5px; font-weight: 700; display: flex; align-items: center; gap: 8px; cursor: pointer; transition: all 0.2s ease; box-shadow: 0 2px 8px rgba(13, 138, 124, 0.25);">
              <i data-lucide="pause" id="pauseResumeIcon" style="width: 16px; height: 16px;"></i>
              <span id="pauseResumeText">Jeda Live Stream</span>
            </button>
          </div>

          <!-- INDIKATOR TEKNIS AKUISISI -->
          <div class="live-hero-metrics" style="display: flex; align-items: center; gap: 12px; flex-wrap: wrap;">
            <div style="display: flex; align-items: center; gap: 8px; background: #ffffff; padding: 6px 14px; border-radius: 10px; box-shadow: 0 0 0 1px #ccfbf1 inset; font-size: 13px;">
              <span style="font-weight: 700; color: #042f2e;">Frekuensi Sampling:</span>
              <strong id="heroSamplingRateText" style="color: #0d8a7c; font-family: 'JetBrains Mono', monospace;">50 Hz</strong>
            </div>
            <div style="display: flex; align-items: center; gap: 8px; background: #ffffff; padding: 6px 14px; border-radius: 10px; box-shadow: 0 0 0 1px #ccfbf1 inset; font-size: 13px;">
              <span style="font-weight: 700; color: #042f2e;">Buffer Window:</span>
              <strong id="heroBufferWindowText" style="color: #0d8a7c; font-family: 'JetBrains Mono', monospace;">50 Sampel / 1.0 Detik</strong>
            </div>
          </div>
        </div>

        <div class="hero-details-list" style="border-top: 1px solid #ccfbf1; padding-top: 14px;">
          <div class="hero-details-row">
            <span class="label">Evaluasi Klasifikasi AI :</span>
            <span class="value" id="heroIsoStandard" style="color: #64748b;">STANDBY</span>
          </div>
          <div class="hero-details-row">
            <span class="label">Status IoT ESP32 &amp; Node :</span>
            <span class="value" id="heroIotNodeStatus" style="color: #64748b;">ESP32-GEARSENSE-01 | OFFLINE</span>
          </div>
          <div class="hero-details-row" style="align-items: center;">
            <span class="label">Waktu Pengujian Sensor :</span>
            <div class="value scope-timer-row" style="display: flex; align-items: center; gap: 8px; flex-wrap: wrap;">
              <span class="scope-timer-summary" style="display: inline-flex; align-items: center; gap: 6px; flex-wrap: wrap;">
                <span id="scopeTimerNodeCode" style="font-family: 'JetBrains Mono', monospace; font-size: 12px; background: #ffffff; color: #0d8a7c; padding: 2px 8px; border-radius: 6px; border: 1px solid #99f6e4;">ESP32-GEARSENSE-01</span>
                <strong id="scopeTimerVal" style="font-family: 'JetBrains Mono', monospace; color: #0f172a;">00j : 00m : 00d</strong>
                <span id="scopeTimerStatusBadge" style="font-size: 11px; font-weight: 700; padding: 2px 8px; border-radius: 6px; background: #f1f5f9; color: #64748b;">STANDBY</span>
              </span>
              <button type="button" class="scope-timer-reset-btn" onclick="resetScopeSensorTimer()" style="background: #ffffff; color: #475569; border: 1px solid #cbd5e1; border-radius: 6px; padding: 3px 10px; font-size: 11.5px; font-weight: 700; cursor: pointer;">Reset</button>
            </div>
          </div>
        </div>
      </div>

      <!-- KPI SECTION TITLE -->
      <div class="section-title">
        <span>METRIK 3 FITUR TERPILIH REAL-TIME</span>
      </div>

      <!-- 3 KPI CARDS FITUR TERPILIH -->
      <div class="kpi-grid kpi-grid-3">
        <!-- CARD 1: WL_z -->
        <div class="kpi-card" style="background: #f0fdfa; box-shadow: 0 0 0 1px #0284c7 inset, 0 8px 20px -2px rgba(2, 132, 199, 0.20), 0 2px 6px -1px rgba(15, 23, 42, 0.05);">
          <div class="kpi-header" style="color: #0369a1;">
            <i data-lucide="bar-chart-2" style="width: 16px; height: 16px; color: #3b82f6;"></i><span>WL_z</span>
          </div>
          <div class="kpi-value" id="kpiWampZVal" style="color: #0369a1;">-- m/s&sup2;</div>
          <div class="kpi-footer" id="kpiWampZFooter" style="color: #0284c7;">Waveform Length Sumbu Z</div>
        </div>

        <!-- CARD 2: PEAK-TO-PEAK Z -->
        <div class="kpi-card" style="background: #f0fdfa; box-shadow: 0 0 0 1px #059669 inset, 0 8px 20px -2px rgba(5, 150, 105, 0.20), 0 2px 6px -1px rgba(15, 23, 42, 0.05);">
          <div class="kpi-header" style="color: #065f46;">
            <i data-lucide="zap" style="width: 16px; height: 16px; color: #10b981;"></i><span>PEAK-TO-PEAK Z</span>
          </div>
          <div class="kpi-value" id="kpiP2pZVal" style="color: #065f46;">-- m/s&sup2;</div>
          <div class="kpi-footer" id="kpiP2pZFooter" style="color: #059669;">Amplitudo Puncak Sumbu Z</div>
        </div>

        <!-- CARD 3: WL_y -->
        <div class="kpi-card" style="background: #f0fdfa; box-shadow: 0 0 0 1px #d97706 inset, 0 8px 20px -2px rgba(217, 119, 6, 0.20), 0 2px 6px -1px rgba(15, 23, 42, 0.05);">
          <div class="kpi-header" style="color: #92400e;">
            <i data-lucide="bar-chart-2" style="width: 16px; height: 16px; color: #f59e0b;"></i><span>WL_y</span>
          </div>
          <div class="kpi-value" id="kpiWampYVal" style="color: #92400e;">-- m/s&sup2;</div>
          <div class="kpi-footer" id="kpiWampYFooter" style="color: #d97706;">Waveform Length Sumbu Y</div>
        </div>
      </div>

      <!-- CLASSIFICATION STREAM SECTION TITLE -->
      <div class="section-title live-stream-section-title" style="margin-top: 8px;">
        <span>ALIRAN HASIL KLASIFIKASI KONDISI RODA GIGI</span>
      </div>

      <!-- MAIN CLASSIFICATION STREAM CARD -->
      <div class="telemetry-card live-stream-card" style="padding: 24px 28px;">
        <div class="live-stream-top" style="display: flex; justify-content: space-between; align-items: center; border-bottom: 1px solid #ccfbf1; padding-bottom: 16px; margin-bottom: 20px; flex-wrap: wrap; gap: 14px;">
          <div class="live-stream-meta" style="display: flex; align-items: center; gap: 14px; flex-wrap: wrap;">
            <div id="liveClassMainBadge" style="padding: 10px 24px; border-radius: 12px; font-size: 18px; font-weight: 800; background: #f8fafc; color: #64748b; box-shadow: 0 0 0 1px #cbd5e1 inset; display: flex; align-items: center; gap: 10px; transition: all 0.25s ease;">
              <span id="liveClassMainDot" style="width: 12px; height: 12px; border-radius: 50%; background: #94a3b8; box-shadow: none;"></span>
              <span id="liveClassMainText">STATUS: MENUNGGU DATA SENSOR</span>
            </div>
            <div style="font-size: 13.5px; color: #64748b; font-weight: 600;">
              <span>Keyakinan AI: <strong id="liveConfidenceVal" style="color: #0d8a7c;">98.4%</strong></span> &bull; 
              <span>Latensi Inferensi: <strong style="color: #0d8a7c;">&lt; 5 ms</strong></span>
            </div>
          </div>

          <div class="live-stream-node-row" style="display: flex; align-items: center; gap: 10px; flex-wrap: wrap;">
            <span style="font-size: 13px; font-weight: 700; color: #042f2e;">Node IoT:</span>
            <span id="liveNodeCodeBadge" style="font-family: 'JetBrains Mono', monospace; font-size: 13px; font-weight: 700; background: #f0fdfa; color: #0d8a7c; padding: 4px 10px; border-radius: 8px; border: 1px solid #ccfbf1;">ESP32-GEARSENSE-01</span>
            <span id="liveHeartbeatBadge" style="font-size: 12px; font-weight: 700; color: #065f46; background: #dcfce7; padding: 4px 10px; border-radius: 8px;">Heartbeat: 0s lalu</span>
          </div>
        </div>

        <!-- LIVE CLASSIFICATION STREAM TABLE -->
        <div style="margin-bottom: 0;">
          <div style="display: flex; justify-content: space-between; align-items: center; gap: 10px; flex-wrap: wrap; margin-bottom: 12px;">
            <span style="font-size: 13px; font-weight: 700; color: #0f172a; text-transform: uppercase; letter-spacing: 0.03em;">Riwayat Aliran Hasil Klasifikasi Telemetri</span>
            <button onclick="clearClassTable()" style="background: transparent; border: none; color: #64748b; font-size: 11.5px; font-weight: 700; cursor: pointer; text-decoration: underline; white-space: nowrap; flex-shrink: 0; padding: 2px 0; min-height: auto;">Bersihkan Riwayat</button>
          </div>

          <div role="region" tabindex="0" aria-label="Tabel Aliran Hasil Klasifikasi" style="background: #ffffff; border-radius: 12px; border: 1px solid #e2e8f0; overflow-x: auto; -webkit-overflow-scrolling: touch; box-shadow: 0 2px 8px rgba(15, 23, 42, 0.04);">
            <table style="width: 100%; min-width: 760px; border-collapse: collapse; text-align: left; font-size: 13px;">
              <thead>
                <tr style="background: #f8fafc; border-bottom: 1px solid #e2e8f0; color: #475569; font-weight: 700; font-size: 12px; text-transform: uppercase; letter-spacing: 0.03em; white-space: nowrap;">
                  <th style="padding: 12px 14px; white-space: nowrap;">Waktu WIB</th>
                  <th style="padding: 12px 14px; white-space: nowrap;">Klasifikasi Kondisi</th>
                  <th style="padding: 12px 14px; white-space: nowrap;">WL_z (m/s&sup2;)</th>
                  <th style="padding: 12px 14px; white-space: nowrap;">Peak-to-Peak Z (m/s&sup2;)</th>
                  <th style="padding: 12px 14px; white-space: nowrap;">WL_y (m/s&sup2;)</th>
                  <th style="padding: 12px 14px; white-space: nowrap;">Prob. RF</th>
                  <th style="padding: 12px 14px; white-space: nowrap;">Tindakan Preskriptif</th>
                </tr>
              </thead>
              <tbody id="liveClassTableBody">
                <tr id="emptyClassRow" style="border-bottom: 1px solid #f1f5f9;">
                  <td style="padding: 12px 14px; font-family: 'JetBrains Mono', monospace; font-weight: 700; color: #0f172a; white-space: nowrap;">Menghubungkan...</td>
                  <td style="padding: 12px 14px; white-space: nowrap;"><span style="display: inline-flex; align-items: center; justify-content: center; white-space: nowrap; line-height: 1.2; background: #ecfdf5; color: #065f46; font-weight: 800; font-size: 11px; padding: 4px 10px; border-radius: 6px; box-shadow: 0 0 0 1px #10b981 inset;">STREAMING AKTIF</span></td>
                  <td style="padding: 12px 14px; font-family: 'JetBrains Mono', monospace; white-space: nowrap;">--</td>
                  <td style="padding: 12px 14px; font-family: 'JetBrains Mono', monospace; white-space: nowrap;">--</td>
                  <td style="padding: 12px 14px; font-family: 'JetBrains Mono', monospace; white-space: nowrap;">--</td>
                  <td style="padding: 12px 14px; font-weight: 700; white-space: nowrap;">--</td>
                  <td style="padding: 12px 14px; color: #64748b; white-space: nowrap;">Menerima 3 fitur terpilih dari node ESP32...</td>
                </tr>
              </tbody>
            </table>
          </div>
        </div>
      </div>

      <!-- CLASSIFICATION CRITERIA FULL WIDTH SECTION -->
      <div class="section-title">
        <span>STANDAR AMBANG BATAS KLASIFIKASI</span>
      </div>

      <!-- FULL WIDTH CARD: KRITERIA KLASIFIKASI -->
      <div class="info-card" style="width: 100%; margin-bottom: 20px;">
        <div class="info-card-header scope-criteria-header" style="justify-content: space-between; align-items: center; border-bottom: 1px solid #ccfbf1; padding-bottom: 14px; margin-bottom: 18px; flex-wrap: wrap; gap: 10px;">
          <div style="display: flex; align-items: center; gap: 10px;">
            <i data-lucide="award" style="width: 20px; height: 20px; color: #0d8a7c;"></i>
            <span style="font-size: 15px; font-weight: 700; color: #042f2e;">KRITERIA KLASIFIKASI</span>
          </div>
          <div class="scope-criteria-badges" style="display: flex; align-items: center; gap: 8px; flex-wrap: wrap;">
            <span style="font-size: 12px; color: #0f766e; font-weight: 700; background: #ccfbf1; padding: 4px 12px; border-radius: 8px;">Random Forest (300 Trees)</span>
            <span style="font-size: 12px; color: #0369a1; font-weight: 700; background: #e0f2fe; padding: 4px 12px; border-radius: 8px;">Edge Inferensi ESP32</span>
          </div>
        </div>

        <!-- 3 ZONA BERJAJAR SECARA HORIZONTAL KE SAMPING -->
        <div class="responsive-3col-grid scope-criteria-grid" style="display: grid; grid-template-columns: repeat(3, 1fr); gap: 16px; margin-bottom: 0;">
          
          <!-- KELAS 1: NORMAL -->
          <div style="padding: 14px 16px; background: #f0fdf4; border-radius: 14px; border: 1px solid #bbf7d0; box-shadow: 0 2px 6px rgba(22, 101, 52, 0.04); display: flex; flex-direction: column; justify-content: space-between; gap: 10px; transition: transform 0.2s ease;">
            <div>
              <div class="criteria-card-top" style="display: flex; align-items: center; justify-content: space-between; margin-bottom: 8px; flex-wrap: wrap; gap: 6px;">
                <div style="display: flex; align-items: center; gap: 7px;">
                  <span class="criteria-dot" style="width: 9px; height: 9px; border-radius: 50%; background: #16a34a; box-shadow: 0 0 6px rgba(22, 163, 74, 0.5);"></span>
                  <strong style="color: #166534; font-size: 13.5px; letter-spacing: 0.3px;">NORMAL</strong>
                </div>
                <span class="criteria-rf-badge" style="font-family: 'JetBrains Mono', monospace; font-size: 11px; font-weight: 700; color: #166534; background: #dcfce7; padding: 2px 8px; border-radius: 6px; border: 1px solid #86efac; white-space: nowrap;">Kelas RF 0</span>
              </div>
              <p style="font-size: 12px; color: #15803d; line-height: 1.45; margin: 0;">
                Roda gigi sehat dan getaran berada pada rentang stabil.
              </p>
            </div>
            <div class="criteria-card-footer" style="font-size: 11px; font-weight: 700; color: #166534; padding-top: 8px; border-top: 1px dashed #bbf7d0; display: flex; justify-content: space-between; flex-wrap: wrap; gap: 4px 10px;">
              <span>Aman &amp; Optimal</span>
              <span>Monitoring rutin</span>
            </div>
          </div>

          <!-- KELAS 2: SCORING -->
          <div style="padding: 14px 16px; background: #fffbeb; border-radius: 14px; border: 1px solid #fde68a; box-shadow: 0 2px 6px rgba(180, 83, 9, 0.04); display: flex; flex-direction: column; justify-content: space-between; gap: 10px; transition: transform 0.2s ease;">
            <div>
              <div class="criteria-card-top" style="display: flex; align-items: center; justify-content: space-between; margin-bottom: 8px; flex-wrap: wrap; gap: 6px;">
                <div style="display: flex; align-items: center; gap: 7px;">
                  <span class="criteria-dot" style="width: 9px; height: 9px; border-radius: 50%; background: #eab308; box-shadow: 0 0 6px rgba(234, 179, 8, 0.5);"></span>
                  <strong style="color: #92400e; font-size: 13.5px; letter-spacing: 0.3px;">SCORING</strong>
                </div>
                <span class="criteria-rf-badge" style="font-family: 'JetBrains Mono', monospace; font-size: 11px; font-weight: 700; color: #92400e; background: #fef3c7; padding: 2px 8px; border-radius: 6px; border: 1px solid #fcd34d; white-space: nowrap;">Kelas RF 2: Terkikis</span>
              </div>
              <p style="font-size: 12px; color: #b45309; line-height: 1.45; margin: 0;">
                Indikasi erosi ringan / keausan permukaan gigi.
              </p>
            </div>
            <div class="criteria-card-footer" style="font-size: 11px; font-weight: 700; color: #92400e; padding-top: 8px; border-top: 1px dashed #fde68a; display: flex; justify-content: space-between; flex-wrap: wrap; gap: 4px 10px;">
              <span>Waspada</span>
              <span>Pelumasan &amp; cek berkala</span>
            </div>
          </div>

          <!-- KELAS 3: DAMAGED -->
          <div style="padding: 14px 16px; background: #fef2f2; border-radius: 14px; border: 1px solid #fecaca; box-shadow: 0 2px 6px rgba(185, 28, 28, 0.04); display: flex; flex-direction: column; justify-content: space-between; gap: 10px; transition: transform 0.2s ease;">
            <div>
              <div class="criteria-card-top" style="display: flex; align-items: center; justify-content: space-between; margin-bottom: 8px; flex-wrap: wrap; gap: 6px;">
                <div style="display: flex; align-items: center; gap: 7px;">
                  <span class="criteria-dot" style="width: 9px; height: 9px; border-radius: 50%; background: #dc2626; box-shadow: 0 0 6px rgba(220, 38, 38, 0.5);"></span>
                  <strong style="color: #991b1b; font-size: 13.5px; letter-spacing: 0.3px;">DAMAGED</strong>
                </div>
                <span class="criteria-rf-badge" style="font-family: 'JetBrains Mono', monospace; font-size: 11px; font-weight: 700; color: #991b1b; background: #fee2e2; padding: 2px 8px; border-radius: 6px; border: 1px solid #fca5a5; white-space: nowrap;">Kelas RF 1: Rusak</span>
              </div>
              <p style="font-size: 12px; color: #b91c1c; line-height: 1.45; margin: 0;">
                Retak atau patah gigi. Segera hentikan konveyor!
              </p>
            </div>
            <div class="criteria-card-footer" style="font-size: 11px; font-weight: 700; color: #991b1b; padding-top: 8px; border-top: 1px dashed #fecaca; display: flex; justify-content: space-between; flex-wrap: wrap; gap: 4px 10px;">
              <span>Kritis</span>
              <span>Stop &amp; ganti gear</span>
            </div>
          </div>

        </div>
      </div>
    </main>
  </div>

        

  @include('partials.sensor-timer-helpers')
  <script>
    /**
     * =========================================================================
     * MODUL LIVE MONITORING TELEMETRI - GEARSENSE
     * =========================================================================
     * STATUS INTEGRASI IOT:
     * - Hardware ESP32 & Modul Sensor ADXL345: DINONAKTIFKAN SEMENTARA (STANDBY)
     * - Default stream dimulai dalam status DIJEDA / STANDBY (isStreamPaused = true)
     * - Pengguna dapat mengklik tombol 'Mulai Simulasi Offline' untuk melihat animasi preview
     * - Handler telemetri asli (WebSocket / MQTT) telah disediakan dalam struktur placeholder
     * =========================================================================
     */

    // Inisialisasi ikon Lucide
    // FUNGSI: lucide.createIcons()
    // TUJUAN: Merender ikon visual SVG di seluruh halaman.
    lucide.createIcons();

    /**
     * FUNGSI: Toggle Flip / Collapse Sidebar
     * TUJUAN: Melipat bilah navigasi samping antara lebar 280px dan 84px.
     * CARA KERJA: Mengganti kelas 'collapsed' pada sidebar dan meresize grafik canvas.
     */
    const mainSidebar = document.getElementById('mainSidebar');
    const flipSidebarBtn = document.getElementById('flipSidebarBtn');

    /**
     * FUNGSI: Toggle Dropdown Profil Pengguna
     * TUJUAN: Menampilkan atau menyembunyikan menu akun pengguna.
     */
    const userDropdownBtn = document.getElementById('userDropdownBtn');
    const userDropdownMenu = document.getElementById('userDropdownMenu');
    const dropdownArrow = document.getElementById('dropdownArrow');

    if (userDropdownBtn && userDropdownMenu && dropdownArrow) {
      userDropdownBtn.addEventListener('click', (e) => {
        e.stopPropagation();
        userDropdownMenu.classList.toggle('show');
        dropdownArrow.classList.toggle('open');
      });

      document.addEventListener('click', (e) => {
        if (!userDropdownBtn.contains(e.target)) {
          userDropdownMenu.classList.remove('show');
          dropdownArrow.classList.remove('open');
        }
      });
    }

    /**
     * FUNGSI: handleLogout()
     * TUJUAN: Keluar dari akun dan kembali ke halaman login.
     */
    function handleLogout() {
      if (confirm('Keluar dari sesi Gearsense dan kembali ke halaman login?')) {
        localStorage.removeItem('gearsense_user');
        const form = document.getElementById('logoutForm');
        if (form) {
          form.submit();
        } else {
          window.location.href = 'login.html';
        }
      }
    }

    /**
     * FUNGSI: updateClock()
     * TUJUAN: Menampilkan waktu sistem terkini (WIB) pada bar atas setiap detik.
     */
    function updateClock() {
      const now = new Date();
      const options = { 
        day: 'numeric', month: 'short', year: 'numeric', 
        hour: '2-digit', minute: '2-digit', second: '2-digit',
        hour12: false
      };
      const formatted = now.toLocaleDateString('id-ID', options).replace(/\./g, ':');
      const elem = document.getElementById('liveTimestamp');
      if (elem) elem.innerText = formatted + ' WIB';
    }
    updateClock();
    setInterval(updateClock, 1000);

    // =========================================================================
    // VARIABEL STATE LIVE MONITORING
    // =========================================================================
    let isStreamPaused = false;
    let isFetchingScopeTelemetry = false;
    let previousLogTime = '';

    let latestScopeState = {
      isOnline: false,
      condition: 'NORMAL',
      confidence: 98.5,
      wampZ: 0,
      p2pZ: 0.0,
      wampY: 0,
      fisScore: 40.0,
      samplingRate: 50
    };

    /**
     * FUNGSI: toggleStream()
     * TUJUAN: Menjeda / melanjutkan pembaruan aliran telemetri real-time di tabel
     */
    function toggleStream() {
      isStreamPaused = !isStreamPaused;
      const btn = document.getElementById('pauseResumeBtn');
      const icon = document.getElementById('pauseResumeIcon');
      const txt = document.getElementById('pauseResumeText');

      if (isStreamPaused) {
        if (btn) {
          btn.style.background = '#0284c7';
          btn.style.boxShadow = '0 2px 8px rgba(2, 132, 199, 0.3)';
        }
        if (txt) txt.innerText = 'Lanjutkan Live Stream';
        if (icon) {
          icon.setAttribute('data-lucide', 'play');
          lucide.createIcons();
        }
      } else {
        if (btn) {
          btn.style.background = '#0d8a7c';
          btn.style.boxShadow = '0 2px 8px rgba(13, 138, 124, 0.25)';
        }
        if (txt) txt.innerText = 'Jeda Live Stream';
        if (icon) {
          icon.setAttribute('data-lucide', 'pause');
          lucide.createIcons();
        }
        fetchLiveTelemetryScope();
      }
    }

    let activeScopeTimer = {
      node_code: 'ESP32-GEARSENSE-01',
      elapsed_seconds: 0,
      is_running: false,
      status_label: 'STANDBY'
    };

    function renderScopeSensorTimer() {
      const codeEl = document.getElementById('scopeTimerNodeCode');
      const valEl = document.getElementById('scopeTimerVal');
      const badgeEl = document.getElementById('scopeTimerStatusBadge');
      const meta = getSensorTimerStatusMeta(activeScopeTimer);

      if (codeEl) codeEl.innerText = activeScopeTimer.node_code || 'ESP32-GEARSENSE-01';
      if (valEl) {
        valEl.innerText = formatSensorTestDuration(activeScopeTimer.elapsed_seconds);
        valEl.style.color = meta.textColor;
      }
      if (badgeEl) {
        badgeEl.innerText = meta.label;
        badgeEl.style.background = meta.bg;
        badgeEl.style.color = meta.color;
      }
    }

    function syncScopeTimerFromApi(json) {
      if (!json) return;
      const nodeSel = document.getElementById('scopeNodeSelect');
      const selected = nodeSel ? nodeSel.value : 'ALL';
      const targetCode = (selected && selected !== 'ALL') ? selected : (json.node_code || activeScopeTimer.node_code);
      const timerObj = json.test_timer || (json.sensor_timers && json.sensor_timers[String(targetCode).toUpperCase()]);
      if (timerObj) {
        activeScopeTimer = {
          node_code: timerObj.node_code || targetCode,
          elapsed_seconds: parseInt(timerObj.elapsed_seconds, 10) || 0,
          is_running: !!timerObj.is_running,
          status_label: timerObj.status_label || 'STANDBY'
        };
        renderScopeSensorTimer();
      }
    }

    async function resetScopeSensorTimer() {
      const timer = await postSensorTimerAction(activeScopeTimer.node_code, 'reset');
      if (timer) {
        activeScopeTimer = timer;
        renderScopeSensorTimer();
      }
    }

    setInterval(() => {
      if (activeScopeTimer.is_running) {
        activeScopeTimer.elapsed_seconds = (parseInt(activeScopeTimer.elapsed_seconds, 10) || 0) + 1;
        renderScopeSensorTimer();
      }
    }, 1000);

    function onScopeNodeChange() {
      fetchLiveTelemetryScope();
    }

    async function fetchLiveTelemetryScope() {
      if (isStreamPaused || isFetchingScopeTelemetry || document.hidden) return;
      isFetchingScopeTelemetry = true;
      const badge = document.getElementById('streamStatusBadge');
      const statusText = document.getElementById('streamStatusText');
      const mainBadge = document.getElementById('liveClassMainBadge');
      const mainDot = document.getElementById('liveClassMainDot');
      const mainText = document.getElementById('liveClassMainText');
      const confVal = document.getElementById('liveConfidenceVal');
      const hbBadge = document.getElementById('liveHeartbeatBadge');
      const heroIso = document.getElementById('heroIsoStandard');
      const heroIotNode = document.getElementById('heroIotNodeStatus');
      const footWampZ = document.getElementById('kpiWampZFooter');
      const footP2pZ = document.getElementById('kpiP2pZFooter');
      const footWampY = document.getElementById('kpiWampYFooter');
      const liveNodeBadge = document.getElementById('liveNodeCodeBadge');

      try {
        const nodeSel = document.getElementById('scopeNodeSelect');
        const selectedNode = nodeSel ? nodeSel.value : 'ALL';
        const url = selectedNode && selectedNode !== 'ALL'
          ? `/telemetry/latest?node_code=${encodeURIComponent(selectedNode)}`
          : '/telemetry/latest';
        const response = await fetch(url);
        if (!response.ok) return;
        const json = await response.json();

        const isOnline = (json && json.status === 'ONLINE' && json.is_online !== false);
        latestScopeState.isOnline = isOnline;
        syncScopeTimerFromApi(json);

        if (isOnline) {
          latestScopeState.wampZ = parseFloat(json.wl_z ?? json.wamp_z) || 0;
          latestScopeState.p2pZ = parseFloat(json.p2p_z) || 0;
          latestScopeState.wampY = parseFloat(json.wl_y ?? json.wamp_y) || 0;
          latestScopeState.fisScore = parseFloat(json.rf_score ?? json.fis_score) || 0;
          latestScopeState.condition = (json.condition || 'NORMAL').toUpperCase();
          latestScopeState.confidence = parseFloat(json.confidence_score) || 98.5;
          latestScopeState.samplingRate = parseInt(json.sampling_rate_hz) || 50;

          // Update 3 KPI Cards Fitur Terpilih (m/s^2)
          const elWampZ = document.getElementById('kpiWampZVal');
          const elP2pZ = document.getElementById('kpiP2pZVal');
          const elWampY = document.getElementById('kpiWampYVal');

          if (elWampZ) elWampZ.innerText = latestScopeState.wampZ.toFixed(4) + ' m/s\u00B2';
          if (elP2pZ) elP2pZ.innerText = latestScopeState.p2pZ.toFixed(4) + ' m/s\u00B2';
          if (elWampY) elWampY.innerText = latestScopeState.wampY.toFixed(4) + ' m/s\u00B2';
          const heroRate = document.getElementById('heroSamplingRateText');
          if (heroRate) heroRate.innerText = (latestScopeState.samplingRate || 50) + ' Hz';
          const heroBuf = document.getElementById('heroBufferWindowText');
          if (heroBuf) heroBuf.innerText = (latestScopeState.samplingRate || 50) + ' Sampel / 1.0 Detik';
          if (confVal) confVal.innerText = latestScopeState.confidence.toFixed(1) + '%';
          if (hbBadge) hbBadge.innerText = 'Heartbeat: ' + (json.diff_seconds || 0) + 's lalu';

          // Update Status IoT ESP32 & Node secara dinamis
          const nodeName = json.node_code || 'ESP32-GEARSENSE-01';
          if (liveNodeBadge) liveNodeBadge.innerText = nodeName;
          if (heroIotNode) {
            heroIotNode.innerHTML = `<strong>${nodeName}</strong> <span style="color:#94a3b8;margin:0 4px;">|</span> <strong style="color: #059669;">ONLINE</strong>`;
          }

          // Update Evaluasi Klasifikasi Random Forest secara dinamis
          if (heroIso) {
            const confPct = latestScopeState.confidence;
            let rfText = '';
            let rfColor = '#059669';
            if (latestScopeState.condition === 'DAMAGED') {
              rfText = `DAMAGED (${confPct.toFixed(1)}%)`;
              rfColor = '#dc2626';
            } else if (latestScopeState.condition === 'SCORING') {
              rfText = `SCORING (${confPct.toFixed(1)}%)`;
              rfColor = '#d97706';
            } else {
              rfText = `NORMAL (${confPct.toFixed(1)}%)`;
              rfColor = '#059669';
            }
            heroIso.innerHTML = rfText;
            heroIso.style.color = rfColor;
          }

          // Update KPI Card Footers secara dinamis
          if (footWampZ) footWampZ.innerText = `Waveform Length Sumbu Z`;
          if (footP2pZ) footP2pZ.innerText = `Amplitudo Puncak Sumbu Z`;
          if (footWampY) footWampY.innerText = `Waveform Length Sumbu Y`;

          // Update Top Status Badge
          if (badge && statusText) {
            badge.style.background = '#ecfdf5';
            badge.style.color = '#065f46';
            badge.style.boxShadow = '0 0 0 0.5px #10b981 inset';
            statusText.innerText = 'ONLINE';
            const dot = badge.querySelector('.indicator-dot');
            if (dot) {
              dot.style.background = '#10b981';
              dot.style.boxShadow = '0 0 8px #10b981';
            }
          }

          // Update Main Classification Hero Badge
          if (mainBadge && mainDot && mainText) {
            if (latestScopeState.condition === 'DAMAGED') {
              mainBadge.style.background = '#fef2f2';
              mainBadge.style.color = '#991b1b';
              mainBadge.style.boxShadow = '0 0 0 2px #ef4444 inset, 0 6px 20px rgba(239, 68, 68, 0.35)';
              mainDot.style.background = '#ef4444';
              mainDot.style.boxShadow = '0 0 12px #ef4444';
              mainText.innerText = 'KLASIFIKASI: DAMAGED';
            } else if (latestScopeState.condition === 'SCORING') {
              mainBadge.style.background = '#fffbeb';
              mainBadge.style.color = '#92400e';
              mainBadge.style.boxShadow = '0 0 0 2px #f59e0b inset, 0 6px 20px rgba(245, 158, 11, 0.35)';
              mainDot.style.background = '#f59e0b';
              mainDot.style.boxShadow = '0 0 12px #f59e0b';
              mainText.innerText = 'KLASIFIKASI: SCORING';
            } else {
              mainBadge.style.background = '#ecfdf5';
              mainBadge.style.color = '#065f46';
              mainBadge.style.boxShadow = '0 0 0 2px #10b981 inset, 0 6px 20px rgba(16, 185, 129, 0.3)';
              mainDot.style.background = '#10b981';
              mainDot.style.boxShadow = '0 0 12px #10b981';
              mainText.innerText = 'KLASIFIKASI: NORMAL';
            }
          }

          // Tambahkan ke tabel riwayat klasifikasi
          const curTime = json.formatted_time || new Date().toLocaleTimeString('id-ID');
          if (curTime !== previousLogTime) {
            appendClassificationTableRow(
              curTime,
              latestScopeState.condition,
              latestScopeState.wampZ,
              latestScopeState.p2pZ,
              latestScopeState.wampY,
              latestScopeState.confidence
            );
            previousLogTime = curTime;
          }

        } else {
          // SENSOR OFFLINE
          if (liveNodeBadge && json && json.node_code) {
            liveNodeBadge.innerText = json.node_code;
          }
          if (heroIotNode) {
            const nodeName = (json && json.node_code) ? json.node_code : 'ESP32-GEARSENSE-01';
            heroIotNode.innerHTML = `<strong>${nodeName}</strong> <span style="color:#94a3b8;margin:0 4px;">|</span> <strong style="color: #dc2626;">OFFLINE</strong>`;
          }
          if (heroIso) {
            heroIso.innerText = 'STANDBY';
            heroIso.style.color = '#64748b';
          }
          if (footWampZ) footWampZ.innerText = 'Waveform Length Sumbu Z';
          if (footP2pZ) footP2pZ.innerText = 'Amplitudo Puncak Sumbu Z';
          if (footWampY) footWampY.innerText = 'Waveform Length Sumbu Y';

          if (badge && statusText) {
            badge.style.background = '#fef2f2';
            badge.style.color = '#991b1b';
            badge.style.boxShadow = '0 0 0 0.5px #ef4444 inset';
            statusText.innerText = 'OFFLINE';
            const dot = badge.querySelector('.indicator-dot');
            if (dot) {
              dot.style.background = '#ef4444';
              dot.style.boxShadow = '0 0 8px #ef4444';
            }
          }
          if (hbBadge) {
            hbBadge.innerText = 'Heartbeat: Terputus';
            hbBadge.style.color = '#991b1b';
            hbBadge.style.background = '#fee2e2';
          }
          if (mainBadge && mainDot && mainText) {
            mainBadge.style.background = '#f8fafc';
            mainBadge.style.color = '#64748b';
            mainBadge.style.boxShadow = '0 0 0 1px #cbd5e1 inset';
            mainDot.style.background = '#94a3b8';
            mainDot.style.boxShadow = 'none';
            mainText.innerText = 'STATUS: STANDBY';
          }
          if (confVal) confVal.innerText = '--';

          // Reset KPI kartu ke standby
          const elWampZ = document.getElementById('kpiWampZVal');
          const elP2pZ = document.getElementById('kpiP2pZVal');
          const elWampY = document.getElementById('kpiWampYVal');
          if (elWampZ) elWampZ.innerText = '-- m/s\u00B2';
          if (elP2pZ) elP2pZ.innerText = '-- m/s\u00B2';
          if (elWampY) elWampY.innerText = '-- m/s\u00B2';
        }
      } catch (e) {
      } finally {
        isFetchingScopeTelemetry = false;
      }
    }

    function appendClassificationTableRow(timeStr, cond, wampZ, p2pZ, wampY, fisScore) {
      const tbody = document.getElementById('liveClassTableBody');
      if (!tbody) return;

      const emptyRow = document.getElementById('emptyClassRow');
      if (emptyRow && emptyRow.parentNode) {
        emptyRow.parentNode.removeChild(emptyRow);
      }

      let badgeHtml = '';
      let actionText = '';

      if (cond === 'DAMAGED') {
        badgeHtml = '<span style="display: inline-flex; align-items: center; justify-content: center; white-space: nowrap; line-height: 1.2; background: #fee2e2; color: #991b1b; font-weight: 800; font-size: 11px; padding: 4px 10px; border-radius: 6px; box-shadow: 0 0 0 1px #ef4444 inset;">DAMAGED</span>';
        actionText = '<strong style="color: #dc2626;">STOP KONVEYOR!</strong> Ganti modul roda gigi segera.';
      } else if (cond === 'SCORING') {
        badgeHtml = '<span style="display: inline-flex; align-items: center; justify-content: center; white-space: nowrap; line-height: 1.2; background: #fef3c7; color: #92400e; font-weight: 800; font-size: 11px; padding: 4px 10px; border-radius: 6px; box-shadow: 0 0 0 1px #f59e0b inset;">SCORING</span>';
        actionText = '<span style="color: #d97706;">Peringatan Keausan:</span> Bersihkan debris & pelumasan NLGI #2.';
      } else {
        badgeHtml = '<span style="display: inline-flex; align-items: center; justify-content: center; white-space: nowrap; line-height: 1.2; background: #dcfce7; color: #166534; font-weight: 800; font-size: 11px; padding: 4px 10px; border-radius: 6px; box-shadow: 0 0 0 1px #10b981 inset;">NORMAL</span>';
        actionText = '<span style="color: #059669;">Operasi Optimal:</span> Tidak diperlukan tindakan korektif.';
      }

      const tr = document.createElement('tr');
      tr.style.borderBottom = '1px solid #f1f5f9';
      tr.style.animation = 'fadeIn 0.3s ease';
      tr.innerHTML = `
        <td style="padding: 11px 14px; font-family: 'JetBrains Mono', monospace; font-weight: 700; color: #0f172a; white-space: nowrap;">${timeStr}</td>
        <td style="padding: 11px 14px; white-space: nowrap;">${badgeHtml}</td>
        <td style="padding: 11px 14px; font-family: 'JetBrains Mono', monospace; font-weight: 600; color: #0369a1; white-space: nowrap;">${wampZ.toFixed(4)} m/s&sup2;</td>
        <td style="padding: 11px 14px; font-family: 'JetBrains Mono', monospace; font-weight: 600; color: #059669; white-space: nowrap;">${p2pZ.toFixed(4)} m/s&sup2;</td>
        <td style="padding: 11px 14px; font-family: 'JetBrains Mono', monospace; font-weight: 600; color: #0369a1; white-space: nowrap;">${wampY.toFixed(4)} m/s&sup2;</td>
        <td style="padding: 11px 14px; font-weight: 700; color: #0d8a7c; white-space: nowrap;">${fisScore.toFixed(1)}%</td>
        <td style="padding: 11px 14px; font-size: 12.5px; white-space: nowrap;">${actionText}</td>
      `;

      if (tbody.children.length >= 10) {
        tbody.removeChild(tbody.lastChild);
      }
      tbody.insertBefore(tr, tbody.firstChild);
    }

    function clearClassTable() {
      const tbody = document.getElementById('liveClassTableBody');
      if (tbody) {
        tbody.innerHTML = `
          <tr id="emptyClassRow">
            <td colspan="7" style="padding: 24px; text-align: center; color: #94a3b8; font-size: 13px; font-style: italic;">
              Riwayat aliran klasifikasi telah dibersihkan. Menunggu 3 fitur terpilih dari node ESP32...
            </td>
          </tr>
        `;
      }
      previousLogTime = '';
    }

    // Inisialisasi awal seketika (Instant probe) & polling setiap 450ms
    fetchLiveTelemetryScope();
    setInterval(fetchLiveTelemetryScope, 450);
  </script>
</body>
</html>
