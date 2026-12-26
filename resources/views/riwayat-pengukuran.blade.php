@php
  if (!isset($telemetries)) {
      try {
          $telemetries = \App\Models\VibrationTelemetry::orderBy('id', 'desc')->take(100)->get();
          $totalCount = \App\Models\VibrationTelemetry::count();
          $normalCount = \App\Models\VibrationTelemetry::where('condition', 'NORMAL')->count();
          $scoringCount = \App\Models\VibrationTelemetry::where('condition', 'SCORING')->count();
          $damagedCount = \App\Models\VibrationTelemetry::where('condition', 'DAMAGED')->count();
      } catch (\Throwable $e) {
          $telemetries = collect([]);
          $totalCount = 0; $normalCount = 0; $scoringCount = 0; $damagedCount = 0;
      }
  }
@endphp
<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0, viewport-fit=cover">
  <title>Gearsense - Riwayat Pengukuran Telemetri Getaran</title>
  
    <!-- Font: General Sans (Fontshare CDN) -->
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://api.fontshare.com/v2/css?f[]=general-sans@400,500,600,700,800&display=swap" rel="stylesheet">
  <script src="https://unpkg.com/lucide@latest"></script>
  <!-- Chart.js untuk grafik getaran interaktif halus -->
  <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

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
      background: #eef7f1;
      box-shadow: 0 0 0 0.5px #b7dfc8 inset, 0 2px 8px rgba(0, 0, 0, 0.04);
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
      background: #eef7f1;
      box-shadow: 0 0 0 1px rgba(183, 223, 200, 0.7) inset, 0 8px 24px -4px rgba(15, 23, 42, 0.08), 0 2px 6px -1px rgba(15, 23, 42, 0.04);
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
      color: #143328;
      box-shadow: 0 0 0 0.5px #228b63 inset, 0 2px 6px rgba(45, 212, 191, 0.3);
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
      color: #143328;
      box-shadow: 0 0 0 0.5px #228b63 inset;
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

    /* KPI CARDS GRID */
    .kpi-grid {
      display: grid;
      grid-template-columns: repeat(4, 1fr);
      gap: 20px;
    }

    .kpi-card {
      background: #93e5a6;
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
      box-shadow: 0 0 0 0.5px #156347 inset, 0 8px 18px rgba(147, 229, 166, 0.35);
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
      color: #143328;
      margin-bottom: 8px;
      letter-spacing: -0.5px;
    }

    .kpi-footer {
      font-size: 13px;
      font-weight: 700;
      color: #156347;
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
      color: #143328;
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
      color: #143328;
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
      box-shadow: 0 0 0 1px rgba(183, 223, 200, 0.7) inset, 0 8px 24px -4px rgba(15, 23, 42, 0.08), 0 2px 6px -1px rgba(15, 23, 42, 0.04);
      transition: transform 0.25s ease, box-shadow 0.25s ease;
    }
    .hero-card:hover {
      box-shadow: 0 0 0 1px rgba(147, 229, 166, 1) inset, 0 12px 28px -4px rgba(15, 23, 42, 0.12), 0 4px 10px -2px rgba(15, 23, 42, 0.06) !important;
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

    /* MODAL EXPORT CSV */
    #exportCsvModalBackdrop {
      position: fixed !important;
      top: 0 !important;
      left: 0 !important;
      width: 100vw !important;
      height: 100vh !important;
      background: rgba(15, 23, 42, 0.6) !important;
      backdrop-filter: blur(4px) !important;
      display: none;
      align-items: center !important;
      justify-content: center !important;
      z-index: 9999999 !important;
    }
    #exportCsvModalBackdrop.show {
      display: flex !important;
    }
    .export-option-label:hover {
      background: #eef7f1 !important;
      border-color: #156347 !important;
    }

    /* MODAL DELETE DATA TELEMETRI */
    #deleteDataModalBackdrop {
      position: fixed !important;
      top: 0 !important;
      left: 0 !important;
      width: 100vw !important;
      height: 100vh !important;
      background: rgba(15, 23, 42, 0.6) !important;
      backdrop-filter: blur(4px) !important;
      display: none;
      align-items: center !important;
      justify-content: center !important;
      z-index: 9999999 !important;
    }
    #deleteDataModalBackdrop.show {
      display: flex !important;
    }

    @media (max-width: 992px) {
      .history-hero-top {
        gap: 10px !important;
        margin-bottom: 12px !important;
      }

      .history-hero-actions {
        width: 100% !important;
        gap: 8px !important;
      }

      #liveSyncPill {
        padding: 5px 10px !important;
        font-size: 11px !important;
        border-radius: 10px !important;
      }

      .history-export-btn {
        padding: 7px 12px !important;
        font-size: 11.5px !important;
        border-radius: 10px !important;
        min-height: 32px !important;
      }

      .history-timer-pill {
        width: 100% !important;
        flex-wrap: nowrap !important;
        padding: 5px 8px !important;
        gap: 5px !important;
        border-radius: 9px !important;
        overflow: hidden !important;
      }

      .history-timer-node {
        font-size: clamp(9px, 2.3vw, 11px) !important;
        white-space: nowrap !important;
        overflow: hidden !important;
        text-overflow: ellipsis !important;
        min-width: 0 !important;
      }

      .history-timer-val {
        font-size: clamp(9.5px, 2.5vw, 11px) !important;
        white-space: nowrap !important;
        flex-shrink: 0 !important;
      }

      .history-timer-badge {
        font-size: 8.5px !important;
        padding: 2px 5px !important;
        white-space: nowrap !important;
        flex-shrink: 0 !important;
      }

      .history-timer-reset-btn {
        position: relative !important;
        padding: 2px 7px !important;
        font-size: 9.5px !important;
        min-height: 24px !important;
        white-space: nowrap !important;
        flex-shrink: 0 !important;
      }

      .history-timer-reset-btn::after {
        content: "" !important;
        position: absolute !important;
        inset: -6px !important;
      }

      .history-chart-box {
        height: 190px !important;
        width: 100% !important;
        min-width: 0 !important;
        overflow: hidden !important;
      }

      .history-trend-header {
        align-items: flex-start !important;
        gap: 6px !important;
        margin-bottom: 10px !important;
      }

      .history-trend-title {
        width: 100% !important;
        margin-bottom: 0 !important;
        padding-bottom: 0 !important;
        gap: 6px !important;
        row-gap: 6px !important;
      }

      #trendModeBadge {
        font-size: 10px !important;
        padding: 2px 6px !important;
      }

      .history-trend-switcher {
        padding: 2px 4px !important;
        gap: 2px !important;
      }

      .history-trend-switcher button {
        font-size: 10.5px !important;
        padding: 3px 8px !important;
      }

      .history-trend-legend {
        font-size: 10.5px !important;
      }

      .history-trend-footer {
        justify-content: space-between !important;
        gap: 4px 10px !important;
        font-size: 10.5px !important;
      }

      .history-trend-sep {
        display: none !important;
      }

      .history-dist-chart-box {
        height: 170px !important;
      }

      .history-filter-bar {
        gap: 10px !important;
        margin-bottom: 12px !important;
      }

      .history-filter-inputs {
        width: 100% !important;
        flex-wrap: wrap !important;
        gap: 8px !important;
      }

      .history-search-wrap {
        width: 100% !important;
      }

      #tableSearchInput {
        width: 100% !important;
        max-width: 100% !important;
        font-size: 12px !important;
        padding: 7px 12px 7px 32px !important;
      }

      #statusFilterSelect {
        width: 100% !important;
        font-size: 12px !important;
        padding: 7px 12px !important;
      }

      .history-pagination-bar {
        margin-top: 12px !important;
        padding-top: 10px !important;
        gap: 8px !important;
      }

      #paginationContainer {
        flex-wrap: wrap !important;
        gap: 4px !important;
      }

      #paginationContainer button {
        padding: 4px 9px !important;
        font-size: 11px !important;
        min-height: 28px !important;
      }

      .history-dist-legends {
        font-size: 10.5px !important;
        gap: 6px 10px !important;
      }
    }

    @media (max-width: 576px) {
      .history-chart-box {
        height: 175px !important;
      }

      .history-trend-title {
        font-size: 12px !important;
      }

      .history-trend-switcher {
        margin-left: auto;
      }

      .history-trend-footer {
        flex-direction: column !important;
        align-items: flex-start !important;
        gap: 3px !important;
      }

      .export-step2-footer {
        display: grid !important;
        grid-template-columns: repeat(2, minmax(0, 1fr)) !important;
        gap: 8px !important;
        padding: 14px 16px !important;
      }

      .export-step2-actions {
        display: contents !important;
      }

      .export-step2-footer .export-step2-btn {
        width: 100% !important;
        justify-content: center !important;
        padding: 9px 10px !important;
        font-size: 12px !important;
        min-height: 38px !important;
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
            <span style="font-size: 12px; padding: 3px 12px; border-radius: 6px; font-weight: 700; background: #156347; color: #ffffff; letter-spacing: 0.3px;">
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
            <i data-lucide="cpu" style="width: 16px; height: 16px; color: #156347;"></i>
            <span style="font-size: 13px; color: #64748b; font-weight: 600;">ESP32:</span>
            <select id="historyNodeSelect" onchange="onHistoryNodeChange()" style="background: #ffffff; border: 1px solid #cbd5e1; border-radius: 8px; padding: 4px 10px; font-size: 12.5px; font-weight: 700; color: #143328; outline: none; cursor: pointer;">
              <option value="ALL" {{ ($selectedNode ?? 'ALL') === 'ALL' ? 'selected' : '' }}>Semua Node</option>
              @foreach(($deviceNodes ?? collect([])) as $dn)
                <option value="{{ $dn->node_code }}" {{ ($selectedNode ?? 'ALL') === $dn->node_code ? 'selected' : '' }}>{{ $dn->node_code }}</option>
              @endforeach
            </select>
          </div>
        </div>
      </div>
      
      <!-- HERO CONTROLS & FILTER CARD -->
      <div class="hero-card" style="padding: 24px 28px;">
        <div class="history-hero-top" style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 18px; flex-wrap: wrap; gap: 12px;">
          <div style="display: flex; align-items: center; gap: 12px; flex-wrap: wrap;">
            <div class="status-badge badge-normal" style="cursor: default; padding: 8px 18px; font-size: 13.5px;">
              <span class="indicator-dot" style="box-shadow: 0 0 10px #10b981;"></span>
              <span>LOG TELEMETRI</span>
            </div>
          </div>

          <!-- EXPORT & LIVE SYNC CONTROLS -->
          <div class="history-hero-actions" style="display: flex; align-items: center; gap: 10px; flex-wrap: wrap;">
            <div id="liveSyncPill" style="display: inline-flex; align-items: center; gap: 7px; background: #ecfdf5; color: #059669; border-radius: 12px; padding: 8px 14px; font-size: 12.5px; font-weight: 700; box-shadow: 0 0 0 1px #a7f3d0 inset;">
              <span id="liveSyncDot" style="width: 8px; height: 8px; border-radius: 50%; background: #10b981; display: inline-block; box-shadow: 0 0 8px #10b981;"></span>
              <span id="liveSyncText">Live Auto-Sync</span>
            </div>

            <button type="button" class="history-export-btn" onclick="openExportModal()" style="background: #156347; color: #ffffff; border: none; border-radius: 12px; padding: 9px 18px; font-size: 13.5px; font-weight: 700; display: flex; align-items: center; gap: 8px; cursor: pointer; transition: all 0.2s ease; box-shadow: 0 2px 8px rgba(21, 99, 71, 0.25);">
              <i data-lucide="download" style="width: 16px; height: 16px;"></i>
              <span>Ekspor Data</span>
            </button>
          </div>
        </div>

        <div class="hero-details-list" style="border-top: 1px solid #d7eadf; padding-top: 14px;">
          <div class="hero-details-row">
            <span class="label">Sumber Data :</span>
            <span class="value" style="color: #059669; font-weight: 700;">{{ ($selectedNode ?? 'ALL') === 'ALL' ? 'Semua Node ESP32' : $selectedNode }}</span>
          </div>
          <div class="hero-details-row">
            <span class="label">Total Rekaman :</span>
            <span class="value" id="totalRecordsText"><strong id="totalRecordsCountVal">{{ number_format($totalCount) }} Data</strong> &bull; <span id="nodeStatusSubText" style="color: {{ !empty($isOnline) ? '#059669' : '#dc2626' }}; font-weight: 600;">{{ ($selectedNode ?? 'ALL') === 'ALL' ? 'Node ESP32' : $selectedNode }} {{ !empty($isOnline) ? 'Aktif' : 'Offline' }}</span></span>
          </div>
          <div class="hero-details-row" style="align-items: center;">
            <span class="label">Waktu Pengujian :</span>
            <div class="value" id="historySensorTimersList" style="display: flex; flex-wrap: wrap; gap: 8px; align-items: center; width: 100%;"></div>
          </div>
        </div>
      </div>

      <!-- KPI SECTION TITLE -->
      <div class="section-title">
        <span>RINGKASAN HISTORIS</span>
      </div>

      <!-- 4 KPI SUMMARY CARDS -->
      <div class="kpi-grid">
        <!-- CARD 1: TOTAL SESI -->
        <div class="kpi-card" style="background: #eef7f1; box-shadow: 0 0 0 1px #0284c7 inset, 0 8px 20px -2px rgba(2, 132, 199, 0.20), 0 2px 6px -1px rgba(15, 23, 42, 0.05);">
          <div class="kpi-header" style="color: #0369a1;">
            <span>TOTAL PENGUKURAN</span>
          </div>
          <div class="kpi-value" style="color: #0369a1;" id="summaryTotalSessions">{{ number_format($totalCount) }} Data</div>
          <div class="kpi-footer" style="color: #0284c7;">Sampling 50 Hz</div>
        </div>

        <!-- CARD 2: KONDISI NORMAL -->
        <div class="kpi-card" style="background: #eef7f1; box-shadow: 0 0 0 1px #228b63 inset, 0 8px 20px -2px rgba(21, 99, 71, 0.25), 0 2px 6px -1px rgba(15, 23, 42, 0.06);">
          <div class="kpi-header" style="color: #143328;">
            <span>RASIO NORMAL</span>
          </div>
          <div class="kpi-value" style="color: #143328;" id="summaryNormalRatio">{{ $totalCount > 0 ? number_format(($normalCount / $totalCount) * 100, 1) : 0 }}%</div>
          <div class="kpi-footer" style="color: #104d37;" id="summaryNormalCountFoot">{{ number_format($normalCount) }} Data Normal</div>
        </div>

        <!-- CARD 3: TOTAL ANOMALI -->
        <div class="kpi-card" style="background: #eef7f1; box-shadow: 0 0 0 1px #d97706 inset, 0 8px 20px -2px rgba(217, 119, 6, 0.20), 0 2px 6px -1px rgba(15, 23, 42, 0.05);">
          <div class="kpi-header" style="color: #92400e;">
            <span>TOTAL ANOMALI</span>
          </div>
          <div class="kpi-value" style="color: #92400e;" id="summaryAnomalyCount">{{ number_format($scoringCount + $damagedCount) }} Kejadian</div>
          <div class="kpi-footer" style="color: #d97706;" id="summaryAnomalyFoot">{{ number_format($scoringCount) }} Terkikis &bull; {{ number_format($damagedCount) }} Rusak</div>
        </div>

        <!-- CARD 4: STATUS PERANGKAT (REAL-TIME ONLINE/OFFLINE) -->
        <div class="kpi-card" id="summaryDeviceCard" style="background: {{ !empty($isOnline) ? '#eef7f1' : '#fef2f2' }}; box-shadow: 0 0 0 1px {{ !empty($isOnline) ? '#059669' : '#ef4444' }} inset, 0 8px 20px -2px {{ !empty($isOnline) ? 'rgba(5, 150, 105, 0.20)' : 'rgba(239, 68, 68, 0.20)' }}, 0 2px 6px -1px rgba(15, 23, 42, 0.05);">
          <div class="kpi-header" id="summaryDeviceHeader" style="color: {{ !empty($isOnline) ? '#065f46' : '#991b1b' }};">
            <span>STATUS PERANGKAT</span>
          </div>
          <div class="kpi-value" style="color: {{ !empty($isOnline) ? '#065f46' : '#991b1b' }};" id="summaryUptime">{{ !empty($isOnline) ? 'ONLINE' : 'OFFLINE' }}</div>
          <div class="kpi-footer" id="summaryDeviceFooter" style="color: {{ !empty($isOnline) ? '#059669' : '#dc2626' }};">{{ !empty($isOnline) ? 'Aktif & Terhubung' : 'Standby / Terputus' }}</div>
        </div>
      </div>

      <!-- TREND CHART SECTION TITLE -->
      <div class="section-title">
        <span>TREN PEAK-TO-PEAK Z</span>
      </div>

      <!-- HISTORICAL TREND CHART CARD -->
      <div class="telemetry-card history-trend-card" style="padding: 24px 28px;">
        <div class="telemetry-header-bar history-trend-header" style="display: flex; justify-content: space-between; align-items: center; flex-wrap: wrap; gap: 10px; margin-bottom: 14px;">
          <div class="telemetry-title history-trend-title" style="display: flex; align-items: center; gap: 8px; flex-wrap: wrap;">
            <span>Fluktuasi Peak-to-Peak Z</span>
            <span id="trendModeBadge" style="font-size: 11px; background: #e0f2fe; color: #0369a1; padding: 2px 8px; border-radius: 6px; font-weight: 700;">Interval 1 Jam</span>
            
            <!-- Mode Switcher -->
            <div class="history-trend-switcher" style="display: inline-flex; align-items: center; gap: 4px; background: #ffffff; padding: 3px 6px; border-radius: 8px; box-shadow: 0 0 0 0.5px #cbd5e1 inset;">
              <button id="btnMode24h" onclick="switchTrendMode('24h')" style="background: #156347; color: #ffffff; border: none; border-radius: 6px; padding: 3px 10px; font-size: 11.5px; font-weight: 700; cursor: pointer;">24 Jam</button>
              <button id="btnModeRt" onclick="switchTrendMode('rt')" style="background: transparent; color: #64748b; border: none; border-radius: 6px; padding: 3px 10px; font-size: 11.5px; font-weight: 700; cursor: pointer;">Real-Time</button>
            </div>
          </div>
          <div class="history-trend-legend" style="font-size: 12px; font-weight: 700; display: flex; gap: 12px; align-items: center; flex-wrap: wrap;">
            <span style="color: #156347; display: flex; align-items: center; gap: 5px;">● P2P_z (m/s&sup2;)</span>
          </div>
        </div>

        <div class="chart-container-box history-chart-box" style="height: 250px;">
          <canvas id="historyTrendChart"></canvas>
        </div>

        <div class="telemetry-footer-bar history-trend-footer">
          <span>Puncak 24J: <strong>{{ $peakP2pVal ?? 0 }} m/s&sup2; ({{ $peakP2pTime ?? '-' }})</strong></span>
          <span class="history-trend-sep">|</span>
          <span>Rata-rata 24J: <strong>{{ $avgP2p24h ?? 0 }} m/s&sup2;</strong></span>
        </div>
      </div>

      <!-- TABLE SECTION TITLE -->
      <div class="section-title">
        <span>RIWAYAT DATA TELEMETRI</span>
      </div>

      <!-- DATA TABLE CARD -->
      <div class="telemetry-card" style="padding: 24px 28px;">
        <!-- Filter & Search Bar in Table Header -->
        <div class="history-filter-bar" style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 18px; flex-wrap: wrap; gap: 12px;">
          <div class="history-filter-inputs" style="display: flex; align-items: center; gap: 10px; flex-wrap: wrap;">
            <div class="history-search-wrap" style="position: relative;">
              <input type="text" id="tableSearchInput" value="{{ $searchQuery ?? '' }}" oninput="debouncedFilterTable()" placeholder="Cari ID Sesi / Tanggal / Node..." style="background: #ffffff; border: none; box-shadow: 0 0 0 0.5px #cbd5e1 inset; border-radius: 10px; padding: 8px 14px 8px 36px; font-size: 13px; font-family: 'General Sans', sans-serif; width: 260px; outline: none;">
              <i data-lucide="search" style="position: absolute; left: 10px; top: 50%; transform: translateY(-50%); width: 16px; height: 16px; color: #94a3b8;"></i>
            </div>

            <!-- Filter Status Dropdown -->
            <select id="statusFilterSelect" onchange="filterTable()" style="background: #ffffff; border: none; box-shadow: 0 0 0 0.5px #cbd5e1 inset; border-radius: 10px; padding: 8px 14px; font-size: 13px; font-family: 'General Sans', sans-serif; color: #143328; font-weight: 600; outline: none; cursor: pointer;">
              <option value="ALL" {{ ($selectedStatus ?? 'ALL') === 'ALL' ? 'selected' : '' }}>Semua Status ({{ number_format($totalCount) }})</option>
              <option value="NORMAL" {{ ($selectedStatus ?? 'ALL') === 'NORMAL' ? 'selected' : '' }}>Normal ({{ number_format($normalCount) }})</option>
              <option value="TERKIKIS" {{ ($selectedStatus ?? 'ALL') === 'TERKIKIS' ? 'selected' : '' }}>Terkikis / Scoring ({{ number_format($scoringCount) }})</option>
              <option value="RUSAK" {{ ($selectedStatus ?? 'ALL') === 'RUSAK' ? 'selected' : '' }}>Rusak / Damaged ({{ number_format($damagedCount) }})</option>
            </select>
          </div>

          <div style="display: flex; align-items: center; gap: 14px; flex-wrap: wrap;">
            <div style="font-size: 12px; color: #64748b; font-weight: 600;">
              Menampilkan <span id="showingCountText" style="color: #156347; font-weight: 700;">{{ count($telemetries) }}</span> dari <span id="filteredTotalText" style="font-weight: 700; color: #0f172a;">{{ number_format($tablePaginationMeta['total'] ?? $totalCount) }}</span> data
            </div>

            @if($isAdmin)
            <!-- BUTTON HAPUS DATA RENTANG WAKTU (KALENDER) -->
            <button type="button" onclick="openDeleteModal()" style="background: #fee2e2; color: #dc2626; border: 1px solid #fca5a5; border-radius: 10px; padding: 7px 14px; font-size: 12px; font-weight: 700; display: inline-flex; align-items: center; gap: 6px; cursor: pointer; transition: all 0.2s ease; box-shadow: 0 1px 3px rgba(220, 38, 38, 0.08);">
              <i data-lucide="trash-2" style="width: 14px; height: 14px;"></i>
              <span>Hapus Data</span>
            </button>
            @endif
          </div>
        </div>

        <!-- TABLE ITSELF -->
        <div role="region" tabindex="0" aria-label="Tabel Riwayat Pengukuran" style="overflow-x: auto; -webkit-overflow-scrolling: touch;">
          <table id="historyTable" style="width: 100%; min-width: 740px; border-collapse: collapse; font-size: 12.5px; text-align: left;">
            <thead>
              <tr style="background: #f1f5f9; color: #143328; border-bottom: 2px solid #cbd5e1; white-space: nowrap;">
                <th style="padding: 10px 12px; font-weight: 700; border-top-left-radius: 8px; white-space: nowrap;">ID Sesi</th>
                <th style="padding: 10px 12px; font-weight: 700; white-space: nowrap;">Waktu WIB</th>
                <th style="padding: 10px 12px; font-weight: 700; white-space: nowrap;">WL_z (m/s&sup2;)</th>
                <th style="padding: 10px 12px; font-weight: 700; white-space: nowrap;">Peak-to-Peak Z (m/s&sup2;)</th>
                <th style="padding: 10px 12px; font-weight: 700; white-space: nowrap;">WL_y (m/s&sup2;)</th>
                <th style="padding: 10px 12px; font-weight: 700; text-align: center; white-space: nowrap;">Kondisi</th>
                <th style="padding: 10px 12px; font-weight: 700; text-align: center; border-top-right-radius: 8px; white-space: nowrap;">Aksi</th>
              </tr>
            </thead>
            <tbody id="historyTableBody" style="color: #1e293b;">
              @forelse($telemetries as $t)
                @php
                  $cond = $t->condition;
                  $condText = ($cond === 'DAMAGED') ? 'RUSAK' : (($cond === 'SCORING') ? 'TERKIKIS' : 'NORMAL');
                  $condBg = ($cond === 'DAMAGED') ? '#fee2e2' : (($cond === 'SCORING') ? '#fef3c7' : '#d7eadf');
                  $condColor = ($cond === 'DAMAGED') ? '#dc2626' : (($cond === 'SCORING') ? '#d97706' : '#156347');
                  $condBorder = ($cond === 'DAMAGED') ? '#ef4444' : (($cond === 'SCORING') ? '#f59e0b' : '#228b63');
                  $timeWib = $t->recorded_at ? $t->recorded_at->copy()->setTimezone('Asia/Jakarta') : null;
                  $sessionId = '#GS-' . ($timeWib ? $timeWib->format('Ymd-Hi') : '20261031-1420') . '-' . str_pad($t->id, 3, '0', STR_PAD_LEFT);
                  $timeFormatted = $timeWib ? $timeWib->translatedFormat('d M Y, H:i:s') : '-';
                  $wazFmt = number_format((float)$t->wamp_z, 4);
                  $wayFmt = number_format((float)$t->wamp_y, 4);
                @endphp
                <tr id="row-tel-{{ $t->id }}" data-id="{{ $t->id }}" style="border-bottom: 1px solid #f1f5f9; background: #ffffff;">
                  <td style="padding: 10px 12px; font-family: 'JetBrains Mono', monospace; font-weight: 700; color: #156347; white-space: nowrap;">
                    <div>{{ $sessionId }}</div>
                    <div style="font-size: 10.5px; font-weight: 600; color: #64748b;">{{ $t->node_code ?? 'ESP32-GEARSENSE-01' }}</div>
                  </td>
                  <td style="padding: 10px 12px; white-space: nowrap;">{{ $timeFormatted }}</td>
                  <td style="padding: 10px 12px; font-family: 'JetBrains Mono', monospace; font-weight: 700; color: #0369a1; white-space: nowrap;">{{ $wazFmt }} m/s&sup2;</td>
                  <td style="padding: 10px 12px; font-family: 'JetBrains Mono', monospace; font-weight: 700; color: #059669; white-space: nowrap;">{{ number_format($t->p2p_z, 4) }} m/s&sup2;</td>
                  <td style="padding: 10px 12px; font-family: 'JetBrains Mono', monospace; font-weight: 700; color: #0369a1; white-space: nowrap;">{{ $wayFmt }} m/s&sup2;</td>
                  <td style="padding: 10px 12px; text-align: center; white-space: nowrap;">
                    <span style="display: inline-flex; align-items: center; justify-content: center; white-space: nowrap; line-height: 1.2; background: {{ $condBg }}; color: {{ $condColor }}; font-weight: 700; font-size: 11px; padding: 3px 10px; border-radius: 6px; box-shadow: 0 0 0 0.5px {{ $condBorder }} inset;">● {{ $condText }} ({{ number_format($t->confidence_score, 1) }}%)</span>
                  </td>
                  <td style="padding: 10px 12px; text-align: center; white-space: nowrap;">
                    <button onclick="viewSessionDetail('{{ $sessionId }}', '{{ $condText }}', '{{ $wazFmt }}', '{{ number_format($t->p2p_z, 4) }}', '{{ $wayFmt }}', '{{ $timeFormatted }}', '{{ $t->node_code ?? 'ESP32-GEARSENSE-01' }}')" style="background: transparent; border: none; color: #0284c7; font-weight: 700; cursor: pointer; text-decoration: underline; font-size: 12px;">Detail</button>
                  </td>
                </tr>
              @empty
                <tr>
                  <td colspan="7" style="text-align: center; padding: 30px; color: #64748b;">Belum ada rekaman getaran telemetri di database.</td>
                </tr>
              @endforelse
            </tbody>
          </table>
        </div>

        <!-- PAGINATION BAR -->
        <div class="history-pagination-bar" style="display: flex; justify-content: space-between; align-items: center; margin-top: 18px; flex-wrap: wrap; gap: 12px; border-top: 1px solid #f1f5f9; padding-top: 14px;">
          <span id="pageInfoText" style="font-size: 12px; color: #64748b;">Halaman 1</span>
          <div id="paginationContainer" style="display: flex; align-items: center; gap: 6px;">
            <button id="btnPrevPage" onclick="changeHistoryPage('prev')" style="background: #f8fafc; border: none; box-shadow: 0 0 0 0.5px #cbd5e1 inset; border-radius: 8px; padding: 5px 12px; font-size: 12px; font-weight: 700; color: #64748b; cursor: pointer;">Sebelumnya</button>
            <div id="paginationNumbers" style="display: flex; align-items: center; gap: 6px;">
              <button onclick="goToPage(1)" style="background: #156347; color: #ffffff; border: none; border-radius: 8px; padding: 5px 12px; font-size: 12px; font-weight: 700; cursor: pointer;">1</button>
              <button onclick="goToPage(2)" style="background: #f8fafc; border: none; box-shadow: 0 0 0 0.5px #cbd5e1 inset; border-radius: 8px; padding: 5px 12px; font-size: 12px; font-weight: 700; color: #143328; cursor: pointer;">2</button>
              <button onclick="goToPage(3)" style="background: #f8fafc; border: none; box-shadow: 0 0 0 0.5px #cbd5e1 inset; border-radius: 8px; padding: 5px 12px; font-size: 12px; font-weight: 700; color: #143328; cursor: pointer;">3</button>
            </div>
            <button id="btnNextPage" onclick="changeHistoryPage('next')" style="background: #f8fafc; border: none; box-shadow: 0 0 0 0.5px #cbd5e1 inset; border-radius: 8px; padding: 5px 12px; font-size: 12px; font-weight: 700; color: #143328; cursor: pointer;">Selanjutnya</button>
          </div>
        </div>
      </div>

      <!-- DISTRIBUSI KELAS KONDISI RODA GIGI -->
      <div class="section-title">
        <span>DISTRIBUSI KONDISI RODA GIGI</span>
      </div>

      <div style="display: grid; grid-template-columns: 1fr;">
        <!-- HORIZONTAL BAR CHART DISTRIBUSI KONDISI -->
        <div class="info-card">
          <div class="info-card-header" style="justify-content: space-between; flex-wrap: wrap; gap: 8px;">
            <div style="display: flex; align-items: center; gap: 8px;">
              <i data-lucide="bar-chart-3" style="width: 18px; height: 18px; color: #156347;"></i>
              <span>TOTAL DISTRIBUSI KONDISI</span>
            </div>
            <span id="donutTotalCount" style="font-size: 11.5px; color: #156347; font-weight: 700; background: #d7eadf; padding: 2px 8px; border-radius: 6px;">{{ number_format($totalCount) }} Sampel</span>
          </div>

          <div class="chart-container-box history-dist-chart-box" style="width: 100%; height: 210px; position: relative;">
            <canvas id="conditionDistributionChart"></canvas>
          </div>

          <div class="model-info-footer history-dist-legends" style="display: flex; justify-content: space-between; font-size: 12px; flex-wrap: wrap; gap: 8px;">
            <span id="legendNormal" style="color: #059669;">● Normal: {{ number_format($normalCount) }} ({{ $totalCount > 0 ? number_format(($normalCount / $totalCount) * 100, 1) : 0 }}%)</span>
            <span id="legendScoring" style="color: #d97706;">● Terkikis: {{ number_format($scoringCount) }} ({{ $totalCount > 0 ? number_format(($scoringCount / $totalCount) * 100, 1) : 0 }}%)</span>
            <span id="legendDamaged" style="color: #ef4444;">● Rusak: {{ number_format($damagedCount) }} ({{ $totalCount > 0 ? number_format(($damagedCount / $totalCount) * 100, 1) : 0 }}%)</span>
          </div>
        </div>
      </div>
    </main>
  </div>

  <!-- ================= MODAL: PILIH RENTANG & JENIS DATA EKSPOR CSV ================= -->
  <div class="modal-backdrop" id="exportCsvModalBackdrop" style="display: none;" onclick="if(event.target === this) closeExportModal()">
    <div class="modal-box" style="width: 500px; background: #ffffff; border-radius: 16px; box-shadow: 0 20px 25px -5px rgba(0, 0, 0, 0.1), 0 10px 10px -5px rgba(0, 0, 0, 0.04); overflow: hidden;">
      
      <!-- MODAL HEADER -->
      <div class="modal-header" style="padding: 18px 24px; border-bottom: 1px solid #f1f5f9; display: flex; justify-content: space-between; align-items: center;">
        <div class="modal-title" style="font-size: 15.5px; font-weight: 700; color: #143328; display: flex; align-items: center; gap: 10px;">
          <div style="width: 36px; height: 36px; border-radius: 10px; background: #d7eadf; display: flex; align-items: center; justify-content: center;">
            <i data-lucide="file-spreadsheet" style="width: 20px; height: 20px; color: #156347;"></i>
          </div>
          <span id="exportModalTitle">Ekspor Data: Pilih Rentang Waktu (1/2)</span>
        </div>
        <button type="button" class="modal-close-btn" onclick="closeExportModal()" style="background: transparent; border: none; color: #94a3b8; cursor: pointer; padding: 4px; border-radius: 8px;">
          <i data-lucide="x" style="width: 20px; height: 20px;"></i>
        </button>
      </div>

      <!-- LANGKAH 1: PILIH RENTANG WAKTU -->
      <div id="exportStep1" style="display: block;">
        <div class="modal-body" style="padding: 22px 24px;">
          <div style="display: flex; align-items: center; justify-content: space-between; margin-bottom: 14px;">
            <span style="font-size: 12px; font-weight: 700; color: #156347; background: #eef7f1; padding: 3px 10px; border-radius: 6px; border: 1px solid #d7eadf;">Langkah 1 dari 2</span>
            <span style="font-size: 12px; color: #94a3b8;">Tentukan periode waktu</span>
          </div>
          <p style="font-size: 13px; color: #64748b; margin-top: 0; margin-bottom: 16px; line-height: 1.5;">
            Silakan pilih periode rekaman telemetri getaran yang ingin diekspor:
          </p>

          <div style="display: flex; flex-direction: column; gap: 10px;">
            <!-- Opsi 1: Per Hari -->
            <label style="display: flex; align-items: center; gap: 12px; padding: 12px 16px; border: 1.5px solid #156347; background: #eef7f1; border-radius: 12px; cursor: pointer; transition: all 0.2s ease;" class="export-range-label" onclick="selectExportRange('today', this)">
              <input type="radio" name="exportRangeOption" value="today" checked style="accent-color: #156347; width: 18px; height: 18px; cursor: pointer;">
              <div>
                <div style="font-weight: 700; color: #0f172a; font-size: 13.5px;">📅 Per Hari</div>
                <div style="font-size: 12px; color: #64748b;">Hanya mengunduh data rekaman sensor telemetri hari ini</div>
              </div>
            </label>

            <!-- Opsi 2: Per Minggu -->
            <label style="display: flex; align-items: center; gap: 12px; padding: 12px 16px; border: 1.5px solid #cbd5e1; background: #ffffff; border-radius: 12px; cursor: pointer; transition: all 0.2s ease;" class="export-range-label" onclick="selectExportRange('7d', this)">
              <input type="radio" name="exportRangeOption" value="7d" style="accent-color: #156347; width: 18px; height: 18px; cursor: pointer;">
              <div>
                <div style="font-weight: 700; color: #0f172a; font-size: 13.5px;">📆 Per Minggu</div>
                <div style="font-size: 12px; color: #64748b;">Mengunduh data rekaman 7 hari terakhir untuk analisis mingguan</div>
              </div>
            </label>

            <!-- Opsi 3: Per Bulan -->
            <label style="display: flex; align-items: center; gap: 12px; padding: 12px 16px; border: 1.5px solid #cbd5e1; background: #ffffff; border-radius: 12px; cursor: pointer; transition: all 0.2s ease;" class="export-range-label" onclick="selectExportRange('30d', this)">
              <input type="radio" name="exportRangeOption" value="30d" style="accent-color: #156347; width: 18px; height: 18px; cursor: pointer;">
              <div>
                <div style="font-weight: 700; color: #0f172a; font-size: 13.5px;">🗓️ Per Bulan</div>
                <div style="font-size: 12px; color: #64748b;">Mengunduh akumulasi data 30 hari terakhir untuk laporan bulanan</div>
              </div>
            </label>

            <!-- Opsi 4: Semua Data -->
            <label style="display: flex; align-items: center; gap: 12px; padding: 12px 16px; border: 1.5px solid #cbd5e1; background: #ffffff; border-radius: 12px; cursor: pointer; transition: all 0.2s ease;" class="export-range-label" onclick="selectExportRange('all', this)">
              <input type="radio" name="exportRangeOption" value="all" style="accent-color: #156347; width: 18px; height: 18px; cursor: pointer;">
              <div>
                <div style="font-weight: 700; color: #0f172a; font-size: 13.5px;">🗄️ Semua Data</div>
                <div style="font-size: 12px; color: #64748b;">Mengunduh seluruh log telemetri yang tersimpan di MySQL database</div>
              </div>
            </label>
          </div>
        </div>

        <div class="modal-footer" style="padding: 16px 24px; border-top: 1px solid #f1f5f9; background: #f8fafc; display: flex; justify-content: flex-end; gap: 10px;">
          <button type="button" class="btn-action" onclick="closeExportModal()" style="padding: 9px 18px; font-size: 13.5px; border-radius: 10px; background: #ffffff; border: 1px solid #cbd5e1; color: #475569; font-weight: 600; cursor: pointer;">Batal</button>
          <button type="button" onclick="goToExportStep2()" style="background: #156347; color: #ffffff; border: none; border-radius: 10px; padding: 9px 22px; font-size: 13.5px; font-weight: 700; cursor: pointer; display: inline-flex; align-items: center; gap: 8px; box-shadow: 0 2px 8px rgba(21, 99, 71, 0.25);">
            <span>Lanjut: Pilih Jenis Data</span>
            <i data-lucide="arrow-right" style="width: 16px; height: 16px;"></i>
          </button>
        </div>
      </div>

      <!-- LANGKAH 2: PILIH JENIS DATA (KONDISI) -->
      <div id="exportStep2" style="display: none;">
        <div class="modal-body" style="padding: 22px 24px;">
          <div style="display: flex; align-items: center; justify-content: space-between; margin-bottom: 12px;">
            <span style="font-size: 12px; font-weight: 700; color: #156347; background: #eef7f1; padding: 3px 10px; border-radius: 6px; border: 1px solid #d7eadf;">Langkah 2 dari 2</span>
            <div style="font-size: 12px; color: #475569;">
              Rentang: <strong id="summarySelectedRangeText" style="color: #156347;">Hari Ini</strong>
            </div>
          </div>
          <p style="font-size: 13px; color: #64748b; margin-top: 0; margin-bottom: 16px; line-height: 1.5;">
            Silakan pilih jenis data kondisi roda gigi yang ingin diekspor:
          </p>

          <div style="display: flex; flex-direction: column; gap: 10px;">
            <!-- Kondisi: Semua -->
            <label style="display: flex; align-items: center; gap: 12px; padding: 12px 16px; border: 1.5px solid #156347; background: #eef7f1; border-radius: 12px; cursor: pointer; transition: all 0.2s ease;" class="export-condition-label" onclick="selectExportCondition('all', this)">
              <input type="radio" name="exportConditionOption" value="all" checked style="accent-color: #156347; width: 18px; height: 18px; cursor: pointer;">
              <div>
                <div style="font-weight: 700; color: #0f172a; font-size: 13.5px;">🌐 Semua Jenis Data</div>
                <div style="font-size: 12px; color: #64748b;">Mengekspor seluruh rekaman getaran tanpa filter kondisi</div>
              </div>
            </label>

            <!-- Kondisi: Normal -->
            <label style="display: flex; align-items: center; gap: 12px; padding: 12px 16px; border: 1.5px solid #cbd5e1; background: #ffffff; border-radius: 12px; cursor: pointer; transition: all 0.2s ease;" class="export-condition-label" onclick="selectExportCondition('normal', this)">
              <input type="radio" name="exportConditionOption" value="normal" style="accent-color: #156347; width: 18px; height: 18px; cursor: pointer;">
              <div>
                <div style="font-weight: 700; color: #0f172a; font-size: 13.5px;">🟢 Hanya Data Normal</div>
                <div style="font-size: 12px; color: #64748b;">Hanya rekaman getaran saat roda gigi beroperasi optimal</div>
              </div>
            </label>

            <!-- Kondisi: Terkikis -->
            <label style="display: flex; align-items: center; gap: 12px; padding: 12px 16px; border: 1.5px solid #cbd5e1; background: #ffffff; border-radius: 12px; cursor: pointer; transition: all 0.2s ease;" class="export-condition-label" onclick="selectExportCondition('terkikis', this)">
              <input type="radio" name="exportConditionOption" value="terkikis" style="accent-color: #d97706; width: 18px; height: 18px; cursor: pointer;">
              <div>
                <div style="font-weight: 700; color: #0f172a; font-size: 13.5px;">🟠 Hanya Data Terkikis</div>
                <div style="font-size: 12px; color: #64748b;">Hanya rekaman anomali keausan / erosi permukaan roda gigi</div>
              </div>
            </label>

            <!-- Kondisi: Rusak -->
            <label style="display: flex; align-items: center; gap: 12px; padding: 12px 16px; border: 1.5px solid #cbd5e1; background: #ffffff; border-radius: 12px; cursor: pointer; transition: all 0.2s ease;" class="export-condition-label" onclick="selectExportCondition('rusak', this)">
              <input type="radio" name="exportConditionOption" value="rusak" style="accent-color: #dc2626; width: 18px; height: 18px; cursor: pointer;">
              <div>
                <div style="font-weight: 700; color: #0f172a; font-size: 13.5px;">🔴 Hanya Data Rusak</div>
                <div style="font-size: 12px; color: #64748b;">Hanya rekaman kegagalan kritis / retak atau patah dedendum gigi</div>
              </div>
            </label>
          </div>
        </div>

        <div class="modal-footer export-step2-footer" style="padding: 14px 20px; border-top: 1px solid #f1f5f9; background: #f8fafc; display: flex; justify-content: space-between; align-items: center; gap: 8px;">
          <button type="button" class="btn-action export-step2-btn" onclick="goToExportStep1()" style="padding: 8px 13px; font-size: 12.5px; border-radius: 9px; background: #ffffff; border: 1px solid #cbd5e1; color: #475569; font-weight: 600; cursor: pointer; display: inline-flex; align-items: center; gap: 5px; white-space: nowrap; height: 36px;">
            <i data-lucide="arrow-left" style="width: 15px; height: 15px; flex-shrink: 0;"></i>
            <span>Kembali</span>
          </button>
          <div class="export-step2-actions" style="display: flex; gap: 8px; flex-wrap: nowrap; justify-content: flex-end;">
            <button type="button" class="btn-action export-step2-btn" onclick="closeExportModal()" style="padding: 8px 13px; font-size: 12.5px; border-radius: 9px; background: #ffffff; border: 1px solid #cbd5e1; color: #475569; font-weight: 600; cursor: pointer; display: inline-flex; align-items: center; justify-content: center; white-space: nowrap; height: 36px;">Batal</button>
            <button type="button" class="export-step2-btn" onclick="executeExportCsv('csv')" style="background: #ffffff; color: #156347; border: 1.5px solid #156347; border-radius: 9px; padding: 8px 13px; font-size: 12.5px; font-weight: 700; cursor: pointer; display: inline-flex; align-items: center; gap: 6px; white-space: nowrap; height: 36px;">
              <i data-lucide="file-text" style="width: 15px; height: 15px; flex-shrink: 0;"></i>
              <span>Unduh CSV (.csv)</span>
            </button>
            <button type="button" class="export-step2-btn" onclick="executeExportCsv('xlsx')" style="background: #156347; color: #ffffff; border: none; border-radius: 9px; padding: 8px 14px; font-size: 12.5px; font-weight: 700; cursor: pointer; display: inline-flex; align-items: center; gap: 6px; box-shadow: 0 2px 8px rgba(21, 99, 71, 0.25); white-space: nowrap; height: 36px;">
              <i data-lucide="download" style="width: 15px; height: 15px; flex-shrink: 0;"></i>
              <span>Unduh Excel (.xlsx)</span>
            </button>
          </div>
        </div>
      </div>

    </div>
  </div>

  <!-- ================= MODAL: HAPUS DATA RENTANG WAKTU (KALENDER) & JENIS DATA ================= -->
  <div class="modal-backdrop" id="deleteDataModalBackdrop" style="display: none;" onclick="if(event.target === this) closeDeleteModal()">
    <div class="modal-box" style="width: 530px; background: #ffffff; border-radius: 16px; box-shadow: 0 20px 25px -5px rgba(0, 0, 0, 0.15), 0 10px 10px -5px rgba(0, 0, 0, 0.05); overflow: hidden;">
      
      <!-- MODAL HEADER -->
      <div class="modal-header" style="padding: 18px 24px; border-bottom: 1px solid #fee2e2; background: #fff5f5; display: flex; justify-content: space-between; align-items: center;">
        <div class="modal-title" style="font-size: 15.5px; font-weight: 700; color: #991b1b; display: flex; align-items: center; gap: 10px;">
          <div style="width: 36px; height: 36px; border-radius: 10px; background: #fee2e2; display: flex; align-items: center; justify-content: center;">
            <i data-lucide="trash-2" style="width: 20px; height: 20px; color: #dc2626;"></i>
          </div>
          <div>
            <div style="font-size: 15.5px; font-weight: 700; color: #991b1b;">Hapus Data Telemetri &amp; Log AI</div>
            <div style="font-size: 12px; font-weight: 500; color: #b91c1c;">Hapus data berdasarkan rentang waktu kalender &amp; kondisi</div>
          </div>
        </div>
        <button type="button" class="modal-close-btn" onclick="closeDeleteModal()" style="background: transparent; border: none; color: #94a3b8; cursor: pointer; padding: 4px; border-radius: 8px;">
          <i data-lucide="x" style="width: 20px; height: 20px;"></i>
        </button>
      </div>

      <!-- MODAL BODY -->
      <div class="modal-body" style="padding: 22px 24px;">
        
        <!-- BAGIAN 1: RENTANG WAKTU KALENDER -->
        <div style="margin-bottom: 18px;">
          <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 8px; gap: 8px; flex-wrap: wrap;">
            <label style="font-size: 13px; font-weight: 700; color: #0f172a; margin: 0;">
              1. Rentang Waktu
            </label>
            <label style="display: inline-flex; align-items: center; gap: 6px; font-size: 12px; font-weight: 700; color: #dc2626; cursor: pointer;">
              <input type="checkbox" id="deleteAllTimeCheckbox" onchange="toggleDeleteAllTime(this)" style="accent-color: #dc2626; width: 15px; height: 15px; cursor: pointer;">
              <span>Hapus Semua Tanggal</span>
            </label>
          </div>
          <div class="responsive-2col-grid" id="deleteDateInputsGrid" style="display: grid; grid-template-columns: 1fr 1fr; gap: 12px;">
            <div>
              <span style="display: block; font-size: 11.5px; color: #64748b; margin-bottom: 4px; font-weight: 600;">Tanggal Mulai :</span>
              <input type="date" id="deleteStartDate" onchange="checkDeleteCount()" style="width: 100%; border: 1.5px solid #cbd5e1; border-radius: 10px; padding: 8px 12px; font-size: 13px; font-family: 'General Sans', sans-serif; color: #0f172a; outline: none; background: #ffffff;">
            </div>
            <div>
              <span style="display: block; font-size: 11.5px; color: #64748b; margin-bottom: 4px; font-weight: 600;">Tanggal Selesai :</span>
              <input type="date" id="deleteEndDate" onchange="checkDeleteCount()" style="width: 100%; border: 1.5px solid #cbd5e1; border-radius: 10px; padding: 8px 12px; font-size: 13px; font-family: 'General Sans', sans-serif; color: #0f172a; outline: none; background: #ffffff;">
            </div>
          </div>
          <div style="font-size: 11.5px; color: #94a3b8; margin-top: 5px;">*Gunakan kalender atau centang "Hapus Semua Tanggal" untuk mengosongkan seluruh riwayat.</div>
        </div>

        <!-- BAGIAN 2: PILIH JENIS DATA -->
        <div style="margin-bottom: 18px;">
          <label style="display: block; font-size: 13px; font-weight: 700; color: #0f172a; margin-bottom: 8px;">
            2. Jenis Data Telemetri yang Ingin Dihapus
          </label>
          <div style="display: flex; flex-direction: column; gap: 8px;">
            <label style="display: flex; align-items: center; gap: 10px; padding: 10px 14px; border: 1.5px solid #156347; background: #eef7f1; border-radius: 10px; cursor: pointer; transition: all 0.2s ease;" class="delete-cond-label" onclick="selectDeleteCondition('all', this)">
              <input type="radio" name="deleteConditionOption" value="all" checked style="accent-color: #dc2626; width: 16px; height: 16px; cursor: pointer;">
              <div>
                <strong style="font-size: 13px; color: #0f172a;">Semua Jenis Data</strong>
              </div>
            </label>

            <label style="display: flex; align-items: center; gap: 10px; padding: 10px 14px; border: 1.5px solid #cbd5e1; background: #ffffff; border-radius: 10px; cursor: pointer; transition: all 0.2s ease;" class="delete-cond-label" onclick="selectDeleteCondition('normal', this)">
              <input type="radio" name="deleteConditionOption" value="normal" style="accent-color: #dc2626; width: 16px; height: 16px; cursor: pointer;">
              <div>
                <strong style="font-size: 13px; color: #0f172a;">🟢 Hanya Data Normal</strong>
              </div>
            </label>

            <label style="display: flex; align-items: center; gap: 10px; padding: 10px 14px; border: 1.5px solid #cbd5e1; background: #ffffff; border-radius: 10px; cursor: pointer; transition: all 0.2s ease;" class="delete-cond-label" onclick="selectDeleteCondition('terkikis', this)">
              <input type="radio" name="deleteConditionOption" value="terkikis" style="accent-color: #dc2626; width: 16px; height: 16px; cursor: pointer;">
              <div>
                <strong style="font-size: 13px; color: #0f172a;">🟠 Hanya Data Terkikis</strong>
              </div>
            </label>

            <label style="display: flex; align-items: center; gap: 10px; padding: 10px 14px; border: 1.5px solid #cbd5e1; background: #ffffff; border-radius: 10px; cursor: pointer; transition: all 0.2s ease;" class="delete-cond-label" onclick="selectDeleteCondition('rusak', this)">
              <input type="radio" name="deleteConditionOption" value="rusak" style="accent-color: #dc2626; width: 16px; height: 16px; cursor: pointer;">
              <div>
                <strong style="font-size: 13px; color: #0f172a;">🔴 Hanya Data Rusak</strong>
              </div>
            </label>
          </div>
        </div>

        <!-- BAGIAN 3: PREVIEW JUMLAH DATA COCOK -->
        <div style="background: #f8fafc; border: 1px solid #e2e8f0; border-radius: 10px; padding: 12px 16px; margin-bottom: 14px; display: flex; justify-content: space-between; align-items: center;">
          <span style="font-size: 12.5px; color: #475569; font-weight: 600;">Data yang Teridentifikasi:</span>
          <span id="deleteMatchedCountBadge" style="font-size: 13px; font-weight: 700; color: #156347; background: #ffffff; padding: 4px 12px; border-radius: 6px; border: 1px solid #cbd5e1;">Menghitung data...</span>
        </div>

        <!-- BAGIAN 4: ALERT KEAMANAN -->
        <div style="background: #fef2f2; border: 1px solid #fecaca; border-radius: 10px; padding: 10px 14px; font-size: 12px; color: #991b1b; display: flex; gap: 8px; align-items: flex-start;">
          <i data-lucide="alert-triangle" style="width: 16px; height: 16px; color: #dc2626; flex-shrink: 0; margin-top: 1px;"></i>
          <span><strong>Perhatian:</strong> Tindakan ini permanen. Seluruh data telemetri dan riwayat keputusan diagnosis AI pada rentang tanggal dan kondisi terpilih akan dihapus permanen dari database.</span>
        </div>

      </div>

      <!-- MODAL FOOTER -->
      <div class="modal-footer" style="padding: 16px 24px; border-top: 1px solid #f1f5f9; background: #f8fafc; display: flex; justify-content: flex-end; gap: 10px;">
        <button type="button" class="btn-action" onclick="closeDeleteModal()" style="padding: 9px 18px; font-size: 13.5px; border-radius: 10px; background: #ffffff; border: 1px solid #cbd5e1; color: #475569; font-weight: 600; cursor: pointer;">Batal</button>
        <button type="button" id="btnConfirmDeleteData" onclick="executeDeleteData()" style="background: #dc2626; color: #ffffff; border: none; border-radius: 10px; padding: 9px 22px; font-size: 13.5px; font-weight: 700; cursor: pointer; display: inline-flex; align-items: center; gap: 8px; box-shadow: 0 2px 8px rgba(220, 38, 38, 0.25);">
          <i data-lucide="trash-2" style="width: 16px; height: 16px;"></i>
          <span>Hapus Data Terpilih</span>
        </button>
      </div>

    </div>
  </div>

  @include('partials.sensor-timer-helpers')
  <script>
    /**
     * =========================================================================
     * MODUL RIWAYAT PENGUKURAN TELEMETRI - GEARSENSE
     * =========================================================================
     * STATUS INTEGRASI IOT:
     * - Hardware ESP32 & Modul Sensor ADXL345: DINONAKTIFKAN SEMENTARA (STANDBY)
     * - Data yang disajikan merupakan arsip rekaman benchmark telemetri getaran.
     * - Sinkronisasi otomatis ke MicroSD lokal dan MQTT broker disiapkan dalam status standby.
     * =========================================================================
     */

    // Inisialisasi ikon Lucide
    // FUNGSI: lucide.createIcons()
    // TUJUAN: Merender ikon grafis SVG pada elemen ber-atribut data-lucide.
    lucide.createIcons();

    /**
     * FUNGSI: Toggle Flip / Collapse Sidebar
     * TUJUAN: Membuka atau melipat bilah navigasi samping antara lebar 280px dan 84px.
     */
    const mainSidebar = document.getElementById('mainSidebar');
    const flipSidebarBtn = document.getElementById('flipSidebarBtn');

    /**
     * FUNGSI: Toggle Dropdown Profil Pengguna
     * TUJUAN: Menampilkan atau menyembunyikan menu profil.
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
     * TUJUAN: Mengeluarkan pengguna dari sesi aktif dan kembali ke halaman login.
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
     * TUJUAN: Memperbarui stempel waktu live (WIB) pada bar atas setiap detik.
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

    /**
     * FUNGSI: Inisialisasi Grafik Tren P2P_z Historis 24 Jam
     * TUJUAN: Memetakan fluktuasi Peak-to-Peak Z (salah satu dari 3 fitur terpilih TA)
     *         terhadap referensi rentang Terkikis (0.09g) dan Rusak (0.15g).
     */
    const trend24hLabels = {!! json_encode(count($chart24hLabels ?? []) > 0 ? $chart24hLabels : ['14:00', '15:00', '16:00', '17:00', '18:00', '19:00', '20:00']) !!};
    const trend24hP2p = {!! json_encode(count($chart24hP2p ?? []) > 0 ? $chart24hP2p : [0, 0, 0, 0, 0, 0, 0]) !!};
    const trendRtLabels = {!! json_encode(count($chartRtLabels ?? []) > 0 ? $chartRtLabels : ['20:30:00', '20:30:01']) !!};
    const trendRtP2p = {!! json_encode(count($chartRtP2p ?? []) > 0 ? $chartRtP2p : [0.05, 0.06]) !!};

    const trendMobileMq = window.matchMedia('(max-width: 640px)');
    const isTrendMobile = () => trendMobileMq.matches;

    const ctxTrend = document.getElementById('historyTrendChart').getContext('2d');
    const trendChart = new Chart(ctxTrend, {
      type: 'line',
      data: {
        labels: trend24hLabels,
        datasets: [
          {
            label: window.GS_LOCALE === 'en' ? 'Measured P2P_z (m/s²)' : 'P2P_z Terukur (m/s²)',
            data: trend24hP2p,
            borderColor: '#156347',
            backgroundColor: 'rgba(21, 99, 71, 0.08)',
            borderWidth: isTrendMobile() ? 1.8 : 2.2,
            tension: 0.35,
            fill: true,
            pointRadius: isTrendMobile() ? 2 : 3,
            pointHoverRadius: isTrendMobile() ? 4 : 5,
            pointBackgroundColor: '#156347'
          }
        ]
      },
      options: {
        responsive: true,
        maintainAspectRatio: false,
        layout: {
          padding: {
            top: 4,
            right: isTrendMobile() ? 4 : 8,
            bottom: 0,
            left: 0
          }
        },
        scales: {
          x: {
            grid: { color: '#f8fafc' },
            ticks: {
              color: '#64748b',
              autoSkip: true,
              maxRotation: 0,
              minRotation: 0,
              maxTicksLimit: isTrendMobile() ? 5 : 12,
              font: { size: isTrendMobile() ? 9 : 10, family: 'General Sans' }
            }
          },
          y: {
            min: 0,
            suggestedMax: 1.5,
            grid: { color: '#f1f5f9' },
            ticks: {
              color: '#0f172a',
              maxTicksLimit: isTrendMobile() ? 5 : 7,
              font: { size: isTrendMobile() ? 9.5 : 11, weight: 'bold', family: 'General Sans' },
              callback: function(v) {
                return isTrendMobile() ? v.toFixed(2) : (v.toFixed(2) + ' m/s²');
              }
            }
          }
        },
        plugins: {
          legend: { display: false }
        }
      }
    });

    function applyTrendChartResponsiveOptions() {
      const mobile = isTrendMobile();
      const ds = trendChart.data.datasets[0];
      ds.borderWidth = mobile ? 1.8 : 2.2;
      ds.pointRadius = mobile ? 2 : 3;
      ds.pointHoverRadius = mobile ? 4 : 5;
      trendChart.options.layout.padding.right = mobile ? 4 : 8;
      trendChart.options.scales.x.ticks.maxTicksLimit = mobile ? 5 : 12;
      trendChart.options.scales.x.ticks.font.size = mobile ? 9 : 10;
      trendChart.options.scales.y.ticks.maxTicksLimit = mobile ? 5 : 7;
      trendChart.options.scales.y.ticks.font.size = mobile ? 9.5 : 11;
      trendChart.update('none');
    }

    if (typeof trendMobileMq.addEventListener === 'function') {
      trendMobileMq.addEventListener('change', applyTrendChartResponsiveOptions);
    } else if (typeof trendMobileMq.addListener === 'function') {
      trendMobileMq.addListener(applyTrendChartResponsiveOptions);
    }

    let currentTrendMode = '24h';

    function switchTrendMode(mode) {
      currentTrendMode = mode;
      if (mode === '24h') {
        trendChart.data.labels = trend24hLabels;
        trendChart.data.datasets[0].data = trend24hP2p;
        document.getElementById('trendModeBadge').innerText = 'Interval Rata-rata 1 Jam';
        document.getElementById('btnMode24h').style.background = '#156347';
        document.getElementById('btnMode24h').style.color = '#ffffff';
        document.getElementById('btnModeRt').style.background = 'transparent';
        document.getElementById('btnModeRt').style.color = '#64748b';
      } else {
        trendChart.data.labels = trendRtLabels;
        trendChart.data.datasets[0].data = trendRtP2p;
        document.getElementById('trendModeBadge').innerText = 'Real-Time';
        document.getElementById('btnModeRt').style.background = '#156347';
        document.getElementById('btnModeRt').style.color = '#ffffff';
        document.getElementById('btnMode24h').style.background = 'transparent';
        document.getElementById('btnMode24h').style.color = '#64748b';
      }
      trendChart.update();
    }

    /**
     * FUNGSI: Inisialisasi Grafik Horizontal Bar Distribusi Kondisi Roda Gigi
     * TUJUAN: Memperlihatkan perbandingan jumlah dan persentase kondisi Normal, Terkikis, dan Rusak secara proporsional.
     */
    const ctxDist = document.getElementById('conditionDistributionChart').getContext('2d');
    const distChart = new Chart(ctxDist, {
      type: 'bar',
      data: {
        labels: window.GS_LOCALE === 'en' ? ['Normal', 'Scoring', 'Damaged'] : ['Normal', 'Terkikis', 'Rusak'],
        datasets: [{
          label: window.GS_LOCALE === 'en' ? 'Record Count' : 'Jumlah Data',
          data: [{{ $normalCount }}, {{ $scoringCount }}, {{ $damagedCount }}],
          backgroundColor: [
            'rgba(21, 99, 71, 0.88)',
            'rgba(217, 119, 6, 0.88)',
            'rgba(239, 68, 68, 0.88)'
          ],
          borderColor: ['#156347', '#d97706', '#ef4444'],
          borderWidth: 1.5,
          borderRadius: 10,
          borderSkipped: false,
          barPercentage: 0.62,
          maxBarThickness: 36
        }]
      },
      options: {
        indexAxis: 'y',
        responsive: true,
        maintainAspectRatio: false,
        plugins: {
          legend: { display: false },
          tooltip: {
            backgroundColor: '#0f172a',
            titleFont: { family: 'General Sans', size: 13, weight: '700' },
            bodyFont: { family: 'JetBrains Mono', size: 12 },
            padding: 10,
            cornerRadius: 8,
            callbacks: {
              label: function(ctx) {
                const dataset = ctx.dataset.data || [];
                const total = dataset.reduce((a, b) => a + b, 0);
                const val = Number(ctx.raw || 0);
                const pct = total > 0 ? ((val / total) * 100).toFixed(1) : '0.0';
                return ` ${val.toLocaleString('id-ID')} Data (${pct}%)`;
              }
            }
          }
        },
        scales: {
          x: {
            beginAtZero: true,
            grid: { color: '#f1f5f9', drawBorder: false },
            ticks: {
              color: '#64748b',
              font: { family: 'JetBrains Mono', size: 11 },
              callback: function(value) {
                return Number(value).toLocaleString('id-ID');
              }
            }
          },
          y: {
            grid: { display: false, drawBorder: false },
            ticks: {
              color: '#0f172a',
              font: { family: 'General Sans', size: 12.5, weight: '700' }
            }
          }
        }
      }
    });

    /**
     * FUNGSI: Pencarian, Filter Status & Paginasi Seluruh Database Riwayat (Server-Side)
     */
    let currentPage = {{ (int) ($tablePaginationMeta['current_page'] ?? 1) }};
    let totalPages = {{ (int) ($tablePaginationMeta['last_page'] ?? 1) }};
    let totalFilteredRows = {{ (int) ($tablePaginationMeta['total'] ?? count($telemetries)) }};
    const pageSize = {{ (int) ($tablePaginationMeta['per_page'] ?? 10) }};
    const selectedHistoryRange = @json($range ?? 'all');
    let searchDebounceTimer = null;
    let tableFetchAbortController = null;

    function escapeHtmlAttr(val) {
      return String(val ?? '')
        .replace(/&/g, '&amp;')
        .replace(/'/g, '&#39;')
        .replace(/"/g, '&quot;')
        .replace(/</g, '&lt;')
        .replace(/>/g, '&gt;');
    }

    function createTelemetryRowElement(item, highlight = false) {
      const tr = document.createElement('tr');
      tr.id = `row-tel-${item.id}`;
      tr.setAttribute('data-id', item.id);
      tr.style.borderBottom = '1px solid #f1f5f9';
      tr.style.background = highlight ? '#eef7f1' : '#ffffff';
      if (highlight) tr.style.transition = 'background 1.5s ease';

      const nodeCode = item.node_code || 'ESP32-GEARSENSE-01';
      tr.innerHTML = `
        <td style="padding: 10px 12px; font-family: 'JetBrains Mono', monospace; font-weight: 700; color: #156347; white-space: nowrap;">
          <div>${escapeHtmlAttr(item.session_id)}</div>
          <div style="font-size: 10.5px; font-weight: 600; color: #64748b;">${escapeHtmlAttr(nodeCode)}</div>
        </td>
        <td style="padding: 10px 12px; white-space: nowrap;">${escapeHtmlAttr(item.time_formatted)}</td>
        <td style="padding: 10px 12px; font-family: 'JetBrains Mono', monospace; font-weight: 700; color: #0369a1; white-space: nowrap;">${escapeHtmlAttr(item.wl_z ?? item.wamp_z)} m/s&sup2;</td>
        <td style="padding: 10px 12px; font-family: 'JetBrains Mono', monospace; font-weight: 700; color: #059669; white-space: nowrap;">${escapeHtmlAttr(item.p2p_z)} m/s&sup2;</td>
        <td style="padding: 10px 12px; font-family: 'JetBrains Mono', monospace; font-weight: 700; color: #0369a1; white-space: nowrap;">${escapeHtmlAttr(item.wl_y ?? item.wamp_y)} m/s&sup2;</td>
        <td style="padding: 10px 12px; text-align: center; white-space: nowrap;">
          <span style="display: inline-flex; align-items: center; justify-content: center; white-space: nowrap; line-height: 1.2; background: ${item.cond_bg}; color: ${item.cond_color}; font-weight: 700; font-size: 11px; padding: 3px 10px; border-radius: 6px; box-shadow: 0 0 0 0.5px ${item.cond_border} inset;">● ${escapeHtmlAttr(item.condition_text)} (${escapeHtmlAttr(item.confidence_score)}%)</span>
        </td>
        <td style="padding: 10px 12px; text-align: center; white-space: nowrap;">
          <button onclick="viewSessionDetail('${escapeHtmlAttr(item.session_id)}', '${escapeHtmlAttr(item.condition_text)}', '${escapeHtmlAttr(item.wl_z ?? item.wamp_z)}', '${escapeHtmlAttr(item.p2p_z)}', '${escapeHtmlAttr(item.wl_y ?? item.wamp_y)}', '${escapeHtmlAttr(item.time_formatted)}', '${escapeHtmlAttr(nodeCode)}')" style="background: transparent; border: none; color: #0284c7; font-weight: 700; cursor: pointer; text-decoration: underline; font-size: 12px;">Detail</button>
        </td>
      `;
      return tr;
    }

    function applyPagination() {
      const tbody = document.getElementById('historyTableBody');
      const visibleCount = tbody ? tbody.querySelectorAll('tr[data-id]').length : 0;

      const countEl = document.getElementById('showingCountText');
      if (countEl) countEl.innerText = visibleCount;

      const filteredTotalEl = document.getElementById('filteredTotalText');
      if (filteredTotalEl) filteredTotalEl.innerText = Number(totalFilteredRows || 0).toLocaleString('id-ID');

      const pageInfo = document.getElementById('pageInfoText');
      if (pageInfo) pageInfo.innerText = `Halaman ${currentPage} dari ${totalPages}`;

      const numBox = document.getElementById('paginationNumbers');
      if (numBox) {
        numBox.innerHTML = '';
        const maxButtons = 5;
        let startP = Math.max(1, currentPage - 2);
        let endP = Math.min(totalPages, startP + maxButtons - 1);
        if (endP - startP < maxButtons - 1) {
          startP = Math.max(1, endP - maxButtons + 1);
        }

        for (let p = startP; p <= endP; p++) {
          const btn = document.createElement('button');
          btn.textContent = p;
          btn.onclick = () => goToPage(p);
          btn.style.cssText = p === currentPage
            ? 'background: #156347; color: #ffffff; border: none; border-radius: 8px; padding: 5px 12px; font-size: 12px; font-weight: 700; cursor: pointer;'
            : 'background: #f8fafc; border: none; box-shadow: 0 0 0 0.5px #cbd5e1 inset; border-radius: 8px; padding: 5px 12px; font-size: 12px; font-weight: 700; color: #143328; cursor: pointer;';
          numBox.appendChild(btn);
        }

        if (endP < totalPages) {
          const dots = document.createElement('span');
          dots.textContent = '...';
          dots.style.cssText = 'color: #94a3b8; font-size: 12px; padding: 0 4px;';
          numBox.appendChild(dots);

          const lastBtn = document.createElement('button');
          lastBtn.textContent = totalPages;
          lastBtn.onclick = () => goToPage(totalPages);
          lastBtn.style.cssText = 'background: #f8fafc; border: none; box-shadow: 0 0 0 0.5px #cbd5e1 inset; border-radius: 8px; padding: 5px 12px; font-size: 12px; font-weight: 700; color: #143328; cursor: pointer;';
          numBox.appendChild(lastBtn);
        }
      }

      const prevBtn = document.getElementById('btnPrevPage');
      const nextBtn = document.getElementById('btnNextPage');
      if (prevBtn) {
        prevBtn.style.opacity = currentPage <= 1 ? '0.5' : '1';
        prevBtn.disabled = currentPage <= 1;
      }
      if (nextBtn) {
        nextBtn.style.opacity = currentPage >= totalPages ? '0.5' : '1';
        nextBtn.disabled = currentPage >= totalPages;
      }
    }

    async function fetchHistoryTablePage(page = 1) {
      const searchVal = document.getElementById('tableSearchInput') ? document.getElementById('tableSearchInput').value.trim() : '';
      const statusVal = document.getElementById('statusFilterSelect') ? document.getElementById('statusFilterSelect').value : 'ALL';
      const nodeEl = document.getElementById('historyNodeSelect');
      const nodeVal = nodeEl ? nodeEl.value : 'ALL';

      if (tableFetchAbortController) {
        tableFetchAbortController.abort();
      }
      tableFetchAbortController = new AbortController();

      const params = new URLSearchParams({
        node_code: nodeVal || 'ALL',
        range: selectedHistoryRange || 'all',
        status: statusVal || 'ALL',
        q: searchVal,
        page: String(page),
        per_page: String(pageSize)
      });

      const pageInfo = document.getElementById('pageInfoText');
      if (pageInfo) pageInfo.innerText = 'Memuat data...';

      try {
        const res = await fetch(`/riwayat-pengukuran/table-data?${params.toString()}`, {
          headers: { 'Accept': 'application/json' },
          signal: tableFetchAbortController.signal
        });
        if (!res.ok) return;
        const data = await res.json();
        if (!data || !data.success) return;

        const tbody = document.getElementById('historyTableBody');
        if (tbody) {
          tbody.innerHTML = '';
          const rows = Array.isArray(data.rows) ? data.rows : [];
          if (rows.length === 0) {
            const tr = document.createElement('tr');
            tr.innerHTML = `<td colspan="7" style="text-align: center; padding: 30px; color: #64748b;">Tidak ada rekaman telemetri yang cocok dengan filter pencarian.</td>`;
            tbody.appendChild(tr);
          } else {
            rows.forEach(item => tbody.appendChild(createTelemetryRowElement(item, false)));
          }
        }

        currentPage = parseInt(data.current_page, 10) || 1;
        totalPages = Math.max(1, parseInt(data.last_page, 10) || 1);
        totalFilteredRows = parseInt(data.total, 10) || 0;
        applyPagination();
      } catch (err) {
        if (err && err.name === 'AbortError') return;
      }
    }

    function goToPage(p) {
      fetchHistoryTablePage(p);
    }

    function changeHistoryPage(dir) {
      if (dir === 'prev') {
        if (currentPage > 1) fetchHistoryTablePage(currentPage - 1);
      } else {
        if (currentPage < totalPages) fetchHistoryTablePage(currentPage + 1);
      }
    }

    function filterTable() {
      fetchHistoryTablePage(1);
    }

    function debouncedFilterTable() {
      if (searchDebounceTimer) clearTimeout(searchDebounceTimer);
      searchDebounceTimer = setTimeout(() => {
        fetchHistoryTablePage(1);
      }, 280);
    }

    applyPagination();

    /**
     * =========================================================================
     * MODAL: PILIH RENTANG & JENIS DATA EKSPOR CSV (2 LANGKAH)
     * =========================================================================
     */
    let selectedExportRange = 'today';
    let selectedExportCondition = 'all';

    const rangeDisplayNames = {
      'today': 'Hari Ini',
      '7d': '7 Hari Terakhir',
      '30d': '30 Hari Terakhir',
      'all': 'Semua Data'
    };

    function openExportModal() {
      const modal = document.getElementById('exportCsvModalBackdrop');
      if (!modal) return;
      modal.style.display = 'flex';
      goToExportStep1();
      if (window.lucide && typeof lucide.createIcons === 'function') {
        lucide.createIcons();
      }
    }

    function closeExportModal() {
      const modal = document.getElementById('exportCsvModalBackdrop');
      if (modal) modal.style.display = 'none';
    }

    function goToExportStep1() {
      const step1 = document.getElementById('exportStep1');
      const step2 = document.getElementById('exportStep2');
      const title = document.getElementById('exportModalTitle');
      if (step1) step1.style.display = 'block';
      if (step2) step2.style.display = 'none';
      if (title) title.innerText = 'Ekspor Data: Pilih Rentang Waktu (1/2)';
    }

    function goToExportStep2() {
      const step1 = document.getElementById('exportStep1');
      const step2 = document.getElementById('exportStep2');
      const title = document.getElementById('exportModalTitle');
      const summaryText = document.getElementById('summarySelectedRangeText');

      if (step1) step1.style.display = 'none';
      if (step2) step2.style.display = 'block';
      if (title) title.innerText = 'Ekspor Data: Pilih Jenis Data (2/2)';
      if (summaryText) summaryText.innerText = rangeDisplayNames[selectedExportRange] || 'Hari Ini';

      if (window.lucide && typeof lucide.createIcons === 'function') {
        lucide.createIcons();
      }
    }

    function selectExportRange(range, el) {
      selectedExportRange = range;
      document.querySelectorAll('.export-range-label').forEach(l => {
        l.style.borderColor = '#cbd5e1';
        l.style.background = '#ffffff';
      });
      if (el) {
        el.style.borderColor = '#156347';
        el.style.background = '#eef7f1';
        const radio = el.querySelector('input[type="radio"]');
        if (radio) radio.checked = true;
      }
    }

    function selectExportCondition(cond, el) {
      selectedExportCondition = cond;
      document.querySelectorAll('.export-condition-label').forEach(l => {
        l.style.borderColor = '#cbd5e1';
        l.style.background = '#ffffff';
      });
      if (el) {
        const borderCol = (cond === 'normal') ? '#10b981' : ((cond === 'terkikis') ? '#f59e0b' : ((cond === 'rusak') ? '#ef4444' : '#156347'));
        const bgCol = (cond === 'normal') ? '#f0fdf4' : ((cond === 'terkikis') ? '#fffbeb' : ((cond === 'rusak') ? '#fef2f2' : '#eef7f1'));
        el.style.borderColor = borderCol;
        el.style.background = bgCol;
        const radio = el.querySelector('input[type="radio"]');
        if (radio) radio.checked = true;
      }
    }

    const selectedHistoryNode = @json($selectedNode ?? 'ALL');
    let historySensorTimers = @json($sensorTimers ?? []);

    function renderHistorySensorTimers() {
      const container = document.getElementById('historySensorTimersList');
      if (!container) return;
      const entries = Object.values(historySensorTimers || {});
      const filtered = (selectedHistoryNode && selectedHistoryNode !== 'ALL')
        ? entries.filter(t => String(t.node_code).toUpperCase() === String(selectedHistoryNode).toUpperCase())
        : entries;

      if (filtered.length === 0) {
        container.innerHTML = '<span style="color: #64748b; font-size: 12.5px;">Belum ada sesi pengujian sensor</span>';
        return;
      }

      container.innerHTML = filtered.map(t => {
        const running = !!t.is_running;
        const meta = getSensorTimerStatusMeta(t);
        const badgeBg = running ? '#ecfdf5' : '#ffffff';
        const badgeBorder = running ? '#10b981' : '#cbd5e1';

        return `
          <div class="history-timer-pill" style="display: inline-flex; align-items: center; gap: 8px; background: ${badgeBg}; border: 1px solid ${badgeBorder}; border-radius: 10px; padding: 4px 10px; font-size: 12px;">
            <span class="history-timer-node" style="font-family: 'JetBrains Mono', monospace; font-weight: 700; color: #0f172a;">${t.node_code}</span>
            <strong class="history-timer-val" style="font-family: 'JetBrains Mono', monospace; color: ${meta.textColor};">${formatSensorTestDuration(t.elapsed_seconds)}</strong>
            <span class="history-timer-badge" style="font-size: 10.5px; font-weight: 700; padding: 2px 7px; border-radius: 6px; background: ${meta.bg}; color: ${meta.color};">${meta.label}</span>
            <button type="button" class="history-timer-reset-btn" onclick="resetHistorySensorTimer('${t.node_code}')" style="background: #f1f5f9; color: #475569; border: none; border-radius: 6px; padding: 2px 8px; font-size: 11px; font-weight: 700; cursor: pointer;">Reset</button>
          </div>
        `;
      }).join('');
    }

    async function resetHistorySensorTimer(nodeCode) {
      try {
        const timer = await postSensorTimerAction(nodeCode, 'reset');
        if (timer) {
          historySensorTimers[timer.node_code] = timer;
          renderHistorySensorTimers();
        }
      } catch (e) {}
    }

    renderHistorySensorTimers();
    setInterval(() => {
      let changed = false;
      Object.values(historySensorTimers || {}).forEach(t => {
        if (t && t.is_running) {
          t.elapsed_seconds = (parseInt(t.elapsed_seconds, 10) || 0) + 1;
          changed = true;
        }
      });
      if (changed) renderHistorySensorTimers();
    }, 1000);

    function onHistoryNodeChange() {
      const sel = document.getElementById('historyNodeSelect');
      const nodeVal = sel ? sel.value : 'ALL';
      const url = new URL(window.location.href);
      if (nodeVal && nodeVal !== 'ALL') {
        url.searchParams.set('node_code', nodeVal);
      } else {
        url.searchParams.delete('node_code');
      }
      window.location.href = url.toString();
    }

    function executeExportCsv(format = 'xlsx') {
      closeExportModal();
      const nodeParam = (selectedHistoryNode && selectedHistoryNode !== 'ALL')
        ? `&node_code=${encodeURIComponent(selectedHistoryNode)}`
        : '';
      window.location.href = `/riwayat-pengukuran/export-csv?range=${selectedExportRange}&condition=${selectedExportCondition}&format=${encodeURIComponent(format)}${nodeParam}`;
    }
    
    /**
     * =========================================================================
     * MODAL & LOGIKA PENGHAPUSAN DATA RENTANG WAKTU (KALENDER)
     * =========================================================================
     */
    let selectedDeleteCondition = 'all';

    function formatLocalDateYmd(d) {
      const y = d.getFullYear();
      const m = String(d.getMonth() + 1).padStart(2, '0');
      const day = String(d.getDate()).padStart(2, '0');
      return `${y}-${m}-${day}`;
    }

    function toggleDeleteAllTime(cb) {
      const grid = document.getElementById('deleteDateInputsGrid');
      const startInput = document.getElementById('deleteStartDate');
      const endInput = document.getElementById('deleteEndDate');
      const isAll = cb && cb.checked;
      if (startInput) startInput.disabled = isAll;
      if (endInput) endInput.disabled = isAll;
      if (grid) grid.style.opacity = isAll ? '0.45' : '1';
      checkDeleteCount();
    }

    function openDeleteModal() {
      const modal = document.getElementById('deleteDataModalBackdrop');
      if (!modal) return;

      // Gunakan tanggal lokal (WIB) agar data setelah pukul 00:00 WIB ikut terpilih
      const end = new Date();
      const start = new Date();
      start.setDate(end.getDate() - 30);

      const endIso = formatLocalDateYmd(end);
      const startIso = formatLocalDateYmd(start);

      const startInput = document.getElementById('deleteStartDate');
      const endInput = document.getElementById('deleteEndDate');
      const allCb = document.getElementById('deleteAllTimeCheckbox');
      if (allCb) {
        allCb.checked = false;
        toggleDeleteAllTime(allCb);
      }
      if (startInput) startInput.value = startIso;
      if (endInput) endInput.value = endIso;

      modal.style.display = 'flex';
      checkDeleteCount();

      if (window.lucide && typeof lucide.createIcons === 'function') {
        lucide.createIcons();
      }
    }

    function closeDeleteModal() {
      const modal = document.getElementById('deleteDataModalBackdrop');
      if (modal) modal.style.display = 'none';
    }

    function selectDeleteCondition(cond, el) {
      selectedDeleteCondition = cond;
      document.querySelectorAll('.delete-cond-label').forEach(lbl => {
        lbl.style.borderColor = '#cbd5e1';
        lbl.style.background = '#ffffff';
        const radio = lbl.querySelector('input[type="radio"]');
        if (radio) radio.checked = false;
      });

      if (el) {
        el.style.borderColor = '#dc2626';
        el.style.background = '#fef2f2';
        const radio = el.querySelector('input[type="radio"]');
        if (radio) radio.checked = true;
      }
      checkDeleteCount();
    }

    async function checkDeleteCount() {
      const startInput = document.getElementById('deleteStartDate');
      const endInput = document.getElementById('deleteEndDate');
      const allCb = document.getElementById('deleteAllTimeCheckbox');
      const badge = document.getElementById('deleteMatchedCountBadge');
      if (!badge) return;

      const deleteAll = !!(allCb && allCb.checked);
      const startDate = startInput ? startInput.value : '';
      const endDate = endInput ? endInput.value : '';
      if (!deleteAll && (!startDate || !endDate)) {
        badge.innerText = 'Pilih rentang tanggal kalender';
        badge.style.color = '#94a3b8';
        return;
      }

      badge.innerText = 'Menghitung...';
      badge.style.color = '#64748b';

      try {
        const response = await fetch('/riwayat-pengukuran/check-delete-count', {
          method: 'POST',
          headers: {
            'Content-Type': 'application/json',
            'X-CSRF-TOKEN': '{{ csrf_token() }}'
          },
          body: JSON.stringify({
            delete_all: deleteAll,
            start_date: startDate,
            end_date: endDate,
            condition: selectedDeleteCondition,
            node_code: selectedHistoryNode
          })
        });

        const data = await response.json();
        if (data.success) {
          const telemetryCount = parseInt(data.count, 10) || 0;
          const incidentCount = parseInt(data.incident_count, 10) || 0;
          if (incidentCount > 0) {
            badge.innerText = telemetryCount.toLocaleString('id-ID') + ' Telemetri & ' + incidentCount.toLocaleString('id-ID') + ' Insiden Ditemukan';
          } else {
            badge.innerText = telemetryCount.toLocaleString('id-ID') + ' Data Ditemukan';
          }
          badge.style.color = (telemetryCount + incidentCount) > 0 ? '#dc2626' : '#059669';
        } else {
          badge.innerText = 'Gagal memeriksa';
          badge.style.color = '#dc2626';
        }
      } catch (err) {
        badge.innerText = 'Gagal memeriksa koneksi';
        badge.style.color = '#dc2626';
      }
    }

    async function executeDeleteData() {
      const startInput = document.getElementById('deleteStartDate');
      const endInput = document.getElementById('deleteEndDate');
      const allCb = document.getElementById('deleteAllTimeCheckbox');
      const btn = document.getElementById('btnConfirmDeleteData');

      const deleteAll = !!(allCb && allCb.checked);
      const startDate = startInput ? startInput.value : '';
      const endDate = endInput ? endInput.value : '';

      if (!deleteAll && (!startDate || !endDate)) {
        alert('Silakan pilih rentang tanggal mulai dan tanggal selesai terlebih dahulu.');
        return;
      }

      const condName = selectedDeleteCondition === 'all' ? 'SEMUA JENIS DATA' : selectedDeleteCondition.toUpperCase();
      const rangeLabel = deleteAll ? 'SEMUA TANGGAL' : `${startDate} s/d ${endDate}`;
      const nodeLabel = (selectedHistoryNode && selectedHistoryNode !== 'ALL') ? selectedHistoryNode : 'SEMUA NODE ESP32';
      const confirmMsg = `PERINGATAN PENGHAPUSAN DATA TELEMETRI!\n\n` +
        `Anda akan menghapus data getaran dari database secara permanen:\n` +
        `• Node ESP32: ${nodeLabel}\n` +
        `• Cakupan Waktu: ${rangeLabel}\n` +
        `• Kategori Kondisi: ${condName}\n\n` +
        `Apakah Anda yakin ingin melanjutkan tindakan ini? Data yang terhapus tidak dapat dipulihkan.`;

      if (!confirm(confirmMsg)) {
        return;
      }

      if (btn) {
        btn.disabled = true;
        btn.innerHTML = `<i data-lucide="loader-2" style="width: 16px; height: 16px; animation: spin 1s linear infinite;"></i><span>Menghapus Data...</span>`;
      }

      try {
        const response = await fetch('/riwayat-pengukuran/delete-data', {
          method: 'POST',
          headers: {
            'Content-Type': 'application/json',
            'X-CSRF-TOKEN': '{{ csrf_token() }}'
          },
          body: JSON.stringify({
            delete_all: deleteAll,
            start_date: startDate,
            end_date: endDate,
            condition: selectedDeleteCondition,
            node_code: selectedHistoryNode
          })
        });

        const result = await response.json();
        if (result.success) {
          alert(`Sukses: ${result.message}`);
          closeDeleteModal();
          window.location.reload();
        } else {
          alert(`Gagal: ${result.message || 'Terjadi kesalahan sistem.'}`);
          if (btn) {
            btn.disabled = false;
            btn.innerHTML = `<i data-lucide="trash-2" style="width: 16px; height: 16px;"></i><span>Hapus Data Terpilih</span>`;
            if (window.lucide) lucide.createIcons();
          }
        }
      } catch (err) {
        alert('Terjadi kesalahan koneksi saat mencoba menghapus data.');
        if (btn) {
          btn.disabled = false;
          btn.innerHTML = `<i data-lucide="trash-2" style="width: 16px; height: 16px;"></i><span>Hapus Data Terpilih</span>`;
          if (window.lucide) lucide.createIcons();
        }
      }
    }

    /**
     * =========================================================================
     * FITUR REAL-TIME LIVE AUTO-SYNC TELEMETRI
     * =========================================================================
     * Secara otomatis mengambil data getaran terbaru dari ESP32 setiap 2.5 detik
     * tanpa memerlukan refresh halaman (F5) manual.
     */
    let lastTelemetryId = {{ (int) ($latestTelemetryId ?? ($telemetries->first() ? $telemetries->first()->id : 0)) }};
    let isPollingHistory = false;

    function doesItemMatchActiveTableFilter(item) {
      const searchVal = document.getElementById('tableSearchInput') ? document.getElementById('tableSearchInput').value.trim() : '';
      if (searchVal !== '') return false;
      const statusVal = document.getElementById('statusFilterSelect') ? document.getElementById('statusFilterSelect').value : 'ALL';
      if (statusVal === 'ALL') return true;
      if (statusVal === 'NORMAL') return item.condition === 'NORMAL';
      if (statusVal === 'TERKIKIS') return item.condition === 'SCORING';
      if (statusVal === 'RUSAK') return item.condition === 'DAMAGED';
      return true;
    }

    function prependTelemetryRow(item) {
      const tbody = document.getElementById('historyTableBody');
      if (!tbody) return;

      // Hapus placeholder kosong jika ada
      const emptyRow = tbody.querySelector('tr td[colspan]');
      if (emptyRow) emptyRow.parentElement.remove();

      // Hindari duplikasi baris
      if (document.getElementById(`row-tel-${item.id}`)) return;

      const tr = createTelemetryRowElement(item, true);
      tbody.insertBefore(tr, tbody.firstChild);

      setTimeout(() => {
        tr.style.background = '#ffffff';
      }, 2000);

      // Jaga jumlah baris halaman 1 agar tetap sesuai pageSize
      const allRows = tbody.querySelectorAll('tr');
      if (allRows.length > pageSize) {
        for (let i = pageSize; i < allRows.length; i++) {
          allRows[i].remove();
        }
      }
    }

    async function pollLiveHistory() {
      if (isPollingHistory) return;
      isPollingHistory = true;

      try {
        const nodeQuery = (selectedHistoryNode && selectedHistoryNode !== 'ALL')
          ? `&node_code=${encodeURIComponent(selectedHistoryNode)}`
          : '';
        const response = await fetch(`/riwayat-pengukuran/live-data?last_id=${lastTelemetryId}${nodeQuery}`);
        if (!response.ok) throw new Error('HTTP ' + response.status);
        const data = await response.json();

        if (data && data.sensor_timers) {
          historySensorTimers = data.sensor_timers;
          renderHistorySensorTimers();
        }

        // 1. Selalu perbarui status perangkat (ONLINE / OFFLINE) secara Real-Time
        if (data && typeof data.is_online !== 'undefined') {
          const summaryUptime = document.getElementById('summaryUptime');
          const summaryDeviceCard = document.getElementById('summaryDeviceCard');
          const summaryDeviceHeader = document.getElementById('summaryDeviceHeader');
          const summaryDeviceFooter = document.getElementById('summaryDeviceFooter');
          const nodeStatusSubText = document.getElementById('nodeStatusSubText');

          const activeNodeLabel = (selectedHistoryNode && selectedHistoryNode !== 'ALL') ? selectedHistoryNode : 'Node ESP32';

          if (data.is_online) {
            if (summaryUptime) {
              summaryUptime.innerText = 'ONLINE';
              summaryUptime.style.color = '#065f46';
            }
            if (summaryDeviceCard) {
              summaryDeviceCard.style.background = '#eef7f1';
              summaryDeviceCard.style.boxShadow = '0 0 0 1px #059669 inset, 0 8px 20px -2px rgba(5, 150, 105, 0.20), 0 2px 6px -1px rgba(15, 23, 42, 0.05)';
            }
            if (summaryDeviceHeader) summaryDeviceHeader.style.color = '#065f46';
            if (summaryDeviceFooter) {
              summaryDeviceFooter.innerText = 'Aktif & Terhubung';
              summaryDeviceFooter.style.color = '#059669';
            }
            if (nodeStatusSubText) {
              nodeStatusSubText.innerText = `${activeNodeLabel} Aktif`;
              nodeStatusSubText.style.color = '#059669';
            }
          } else {
            if (summaryUptime) {
              summaryUptime.innerText = 'OFFLINE';
              summaryUptime.style.color = '#991b1b';
            }
            if (summaryDeviceCard) {
              summaryDeviceCard.style.background = '#fef2f2';
              summaryDeviceCard.style.boxShadow = '0 0 0 1px #ef4444 inset, 0 8px 20px -2px rgba(239, 68, 68, 0.20), 0 2px 6px -1px rgba(15, 23, 42, 0.05)';
            }
            if (summaryDeviceHeader) summaryDeviceHeader.style.color = '#991b1b';
            if (summaryDeviceFooter) {
              summaryDeviceFooter.innerText = 'Standby / Terputus';
              summaryDeviceFooter.style.color = '#dc2626';
            }
            if (nodeStatusSubText) {
              nodeStatusSubText.innerText = `${activeNodeLabel} Offline`;
              nodeStatusSubText.style.color = '#dc2626';
            }
          }
        }

        if (data.success && data.has_new && Array.isArray(data.new_records) && data.new_records.length > 0) {
          const canUpdateTableLive = (currentPage === 1);
          data.new_records.forEach(item => {
            if (canUpdateTableLive && doesItemMatchActiveTableFilter(item)) {
              prependTelemetryRow(item);
              totalFilteredRows++;
              totalPages = Math.max(1, Math.ceil(totalFilteredRows / pageSize));
            }
            if (item.id > lastTelemetryId) {
              lastTelemetryId = item.id;
            }

            // Tambahkan ke array grafik Real-time (P2P_z)
            trendRtLabels.push(item.time_clock);
            trendRtP2p.push(item.p2p_z_num ?? parseFloat(item.p2p_z) ?? 0);
            if (trendRtLabels.length > 25) {
              trendRtLabels.shift();
              trendRtP2p.shift();
            }
          });

          // Update grafik jika dalam mode Real-time
          if (currentTrendMode === 'rt') {
            trendChart.data.labels = trendRtLabels;
            trendChart.data.datasets[0].data = trendRtP2p;
            trendChart.update('none');
          }

          // Perbarui teks total rekaman
          const totalRecordsCountVal = document.getElementById('totalRecordsCountVal');
          if (totalRecordsCountVal && typeof data.total_count !== 'undefined') {
            totalRecordsCountVal.innerText = `${data.total_count.toLocaleString('id-ID')} Data`;
          }

          // Perbarui KPI Summary Cards
          const summaryTotalSessions = document.getElementById('summaryTotalSessions');
          if (summaryTotalSessions) summaryTotalSessions.innerText = `${data.total_count.toLocaleString('id-ID')} Data`;

          const summaryNormalRatio = document.getElementById('summaryNormalRatio');
          if (summaryNormalRatio) {
            summaryNormalRatio.innerText = data.total_count > 0
              ? `${((data.normal_count / data.total_count) * 100).toFixed(1)}%`
              : '0%';
          }

          const summaryNormalCountFoot = document.getElementById('summaryNormalCountFoot');
          if (summaryNormalCountFoot) summaryNormalCountFoot.innerText = `${data.normal_count.toLocaleString('id-ID')} Data Normal`;

          const summaryAnomalyCount = document.getElementById('summaryAnomalyCount');
          if (summaryAnomalyCount) summaryAnomalyCount.innerText = `${(data.scoring_count + data.damaged_count).toLocaleString('id-ID')} Kejadian`;

          const summaryAnomalyFoot = document.getElementById('summaryAnomalyFoot');
          if (summaryAnomalyFoot) summaryAnomalyFoot.innerText = `${data.scoring_count.toLocaleString('id-ID')} Terkikis • ${data.damaged_count.toLocaleString('id-ID')} Rusak`;

          // Perbarui opsi dropdown filter status
          const filterSelect = document.getElementById('statusFilterSelect');
          if (filterSelect && filterSelect.options.length >= 4) {
            filterSelect.options[0].text = `Semua Status (${data.total_count.toLocaleString('id-ID')})`;
            filterSelect.options[1].text = `Normal (${data.normal_count.toLocaleString('id-ID')})`;
            filterSelect.options[2].text = `Terkikis / Scoring (${data.scoring_count.toLocaleString('id-ID')})`;
            filterSelect.options[3].text = `Rusak / Damaged (${data.damaged_count.toLocaleString('id-ID')})`;
          }

          // Perbarui Doughnut Chart Distribusi Kondisi
          if (distChart) {
            distChart.data.datasets[0].data = [data.normal_count, data.scoring_count, data.damaged_count];
            distChart.update('none');
          }

          const donutTotal = document.getElementById('donutTotalCount');
          if (donutTotal) donutTotal.innerText = `${data.total_count.toLocaleString('id-ID')} Sampel`;

          const legNormal = document.getElementById('legendNormal');
          if (legNormal && data.total_count > 0) {
            legNormal.innerText = `● Normal: ${data.normal_count.toLocaleString('id-ID')} (${((data.normal_count / data.total_count) * 100).toFixed(1)}%)`;
          }

          const legScoring = document.getElementById('legendScoring');
          if (legScoring && data.total_count > 0) {
            legScoring.innerText = `● Terkikis: ${data.scoring_count.toLocaleString('id-ID')} (${((data.scoring_count / data.total_count) * 100).toFixed(1)}%)`;
          }

          const legDamaged = document.getElementById('legendDamaged');
          if (legDamaged && data.total_count > 0) {
            legDamaged.innerText = `● Rusak: ${data.damaged_count.toLocaleString('id-ID')} (${((data.damaged_count / data.total_count) * 100).toFixed(1)}%)`;
          }

          // Terapkan paginasi ulang agar data baru tampil di halaman 1
          applyPagination();
        }
      } catch (err) {
        // Silent logging saat polling background
        console.warn('Gearsense live telemetry sync check:', err);
      } finally {
        isPollingHistory = false;
      }
    }

    // Jalankan auto-sync polling setiap 2.5 detik
    setInterval(pollLiveHistory, 2500);

    /**
     * FUNGSI: viewSessionDetail(sessionId)
     * TUJUAN: Menampilkan kotak dialog modal inspeksi rincian teknis sesi rekaman getaran,
     *         termasuk parameter akselerasi, skor confidence AI, dan verifikasi integritas telemetri.
     * PARAMETER: sessionId (string pengenal unik sesi, misal '#GS-20261031-1420').
     */
    function viewSessionDetail(sessionId, cond, waz, p2p, way, time, nodeCode) {
      alert('Detail Rekaman Telemetri: ' + sessionId + '\n\n' +
            '• Waktu: ' + (time || '-') + ' WIB\n' +
            '• Node Sensor: ' + (nodeCode || 'ESP32-GEARSENSE-01') + '\n' +
            '• Hasil Diagnosis AI (Random Forest): ' + (cond || 'NORMAL') + '\n' +
            '• WL_z (Waveform Length Z): ' + (waz || '0.0000') + ' m/s²\n' +
            '• Peak-to-Peak Z: ' + (p2p || '0.0000') + ' m/s²\n' +
            '• WL_y (Waveform Length Y): ' + (way || '0.0000') + ' m/s²\n' +
            '• Sumber Data: Database Riil MySQL Gearsense');
    }
  </script>

  
</body>
</html>
