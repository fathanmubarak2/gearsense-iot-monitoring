<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0, viewport-fit=cover">
  <title>Gearsense - Dashboard Monitoring</title>
  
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
      --font-body: 'General Sans', -apple-system, BlinkMacSystemFont, sans-serif;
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
      color: #1e293b; /* Slate 800: Berwibawa & tegas, bukan abu-abu pudar */
      line-height: 1.6;
      -webkit-font-smoothing: antialiased;
      -moz-osx-font-smoothing: grayscale;
      overflow-x: auto;
      overflow-y: hidden;
      width: 1920px;
      height: 100vh;
    }

    /* Preset 2 (The Prestige Editorial): Headings elegan bergaya riset & publikasi ilmiah */
    h1, h2, h3, h4, .kpi-header, .admin-main-name, .telemetry-title, .info-card-header span, .model-info-footer strong {
      font-family: var(--font-heading);
      letter-spacing: -0.01em;
      font-weight: 600;
    }

    .kpi-value {
      font-family: var(--font-heading);
      letter-spacing: -0.02em;
      font-weight: 600;
    }

    .section-title {
      font-size: 14px;
      font-weight: 600;
      color: #143328;
      margin-bottom: 12px;
      letter-spacing: 0.04em;
      text-transform: uppercase;
      font-family: var(--font-heading);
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
      background: #2dd4bf;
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
      grid-template-columns: repeat(3, 1fr);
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
      display: flex;
      align-items: center;
      gap: 8px;
      font-size: 14px;
      font-weight: 800;
      color: #143328;
      text-transform: uppercase;
      margin-bottom: 10px;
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
      font-size: 14px;
      font-weight: 800;
      color: #0f172a;
      text-transform: uppercase;
      letter-spacing: 0.3px;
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
      font-size: 14px;
      font-weight: 800;
      color: #0f172a;
      text-transform: uppercase;
      letter-spacing: 0.3px;
      margin-bottom: 18px;
      display: flex;
      align-items: center;
      gap: 8px;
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
      gap: 10px;
      list-style: none;
      margin: 0;
      padding: 0;
      max-height: 235px;
      overflow-y: auto;
    }

    .activity-log-list::-webkit-scrollbar {
      width: 4px;
    }
    .activity-log-list::-webkit-scrollbar-thumb {
      background: #cbd5e1;
      border-radius: 4px;
    }

    .activity-log-item {
      display: flex;
      align-items: flex-start;
      gap: 10px;
      font-size: 13px;
      color: #0f172a;
      font-weight: 700;
      line-height: 1.4;
    }

    .incident-log-item {
      display: flex;
      align-items: flex-start;
      justify-content: space-between;
      gap: 10px;
      padding: 9px 11px;
      border-radius: 10px;
      background: #f8fafc;
      border: 1px solid #e2e8f0;
      font-size: 12.5px;
      color: #0f172a;
      line-height: 1.4;
    }

    .incident-log-item.is-open {
      background: #fffbeb;
      border-color: #fde68a;
    }

    .incident-log-item.is-critical.is-open {
      background: #fef2f2;
      border-color: #fecaca;
    }

    .incident-log-item.is-resolved {
      background: #f8fafc;
      border-color: #e2e8f0;
      opacity: 0.92;
    }

    .incident-log-main {
      display: flex;
      align-items: flex-start;
      gap: 8px;
      min-width: 0;
      flex: 1;
    }

    .incident-meta-row {
      display: flex;
      align-items: center;
      flex-wrap: wrap;
      gap: 6px;
      margin-bottom: 3px;
    }

    .incident-status-badge {
      display: inline-flex;
      align-items: center;
      padding: 2px 7px;
      border-radius: 999px;
      font-size: 10.5px;
      font-weight: 800;
      letter-spacing: 0.3px;
    }

    .incident-status-badge.open {
      background: #fee2e2;
      color: #991b1b;
      border: 1px solid #fca5a5;
    }

    .incident-status-badge.resolved {
      background: #dcfce7;
      color: #166534;
      border: 1px solid #86efac;
    }

    .open-incident-count-badge {
      display: inline-flex;
      align-items: center;
      padding: 3px 9px;
      border-radius: 999px;
      font-size: 11px;
      font-weight: 800;
      white-space: nowrap;
    }

    .incident-filter-select {
      font-size: 11.5px;
      font-weight: 700;
      color: #0f172a;
      background: #ffffff;
      border: 1px solid #cbd5e1;
      border-radius: 8px;
      padding: 3px 8px;
      cursor: pointer;
    }

    .btn-resolve-incident {
      display: inline-flex;
      align-items: center;
      gap: 5px;
      flex-shrink: 0;
      background: #156347;
      color: #ffffff;
      border: none;
      border-radius: 8px;
      padding: 5px 10px;
      font-size: 11.5px;
      font-weight: 700;
      cursor: pointer;
      white-space: nowrap;
      transition: background 0.15s ease, opacity 0.15s ease;
    }

    .btn-resolve-incident:hover:not(:disabled) {
      background: #156347;
    }

    .btn-resolve-incident:disabled {
      opacity: 0.65;
      cursor: wait;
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

    @media (max-width: 992px) {
      .dash-kpi-header-row {
        margin-bottom: 0 !important;
        gap: 10px !important;
      }

      .dash-status-pills {
        width: 100% !important;
        gap: 8px !important;
      }

      .dash-uptime-pill {
        width: 100% !important;
        padding: 6px 10px !important;
        font-size: 10px !important;
        gap: 5px !important;
        flex-wrap: nowrap !important;
        overflow: hidden !important;
      }

      .dash-uptime-pill > svg {
        width: 13px !important;
        height: 13px !important;
        flex-shrink: 0 !important;
      }

      .dash-uptime-label {
        white-space: nowrap !important;
        overflow: hidden !important;
        text-overflow: ellipsis !important;
        min-width: 0 !important;
      }

      #kpiUptimeVal {
        font-size: clamp(9.5px, 2.5vw, 11px) !important;
        white-space: nowrap !important;
        flex-shrink: 0 !important;
      }

      #dashTimerStatusBadge {
        font-size: 8.5px !important;
        padding: 2px 5px !important;
        white-space: nowrap !important;
        flex-shrink: 0 !important;
      }

      .dash-timer-reset-btn {
        position: relative !important;
        padding: 2px 7px !important;
        font-size: 9.5px !important;
        min-height: 24px !important;
        white-space: nowrap !important;
        flex-shrink: 0 !important;
      }

      .dash-timer-reset-btn::after {
        content: "" !important;
        position: absolute !important;
        inset: -6px !important;
      }

      .dash-anomali-pill {
        padding: 6px 10px !important;
        font-size: 11px !important;
        gap: 6px !important;
      }

      .dash-telemetry-section-title {
        margin-top: 16px !important;
      }

      #classificationLiveStatusBadge {
        font-size: 10.5px !important;
        padding: 4px 10px !important;
      }

      .dash-class-card-tag {
        font-size: 8.5px !important;
        padding: 2px 5px !important;
        border-radius: 4px !important;
      }

      .dash-class-grid {
        display: grid !important;
        grid-template-columns: repeat(3, minmax(0, 1fr)) !important;
        grid-auto-flow: row !important;
        grid-auto-columns: auto !important;
        overflow-x: visible !important;
        gap: 6px !important;
        margin: 8px 0 0 0 !important;
        padding-bottom: 0 !important;
      }

      .dash-class-grid > div {
        padding: 8px 7px !important;
        border-radius: 10px !important;
        gap: 5px !important;
        min-width: 0 !important;
      }

      .dash-class-grid .dash-class-top {
        margin-bottom: 3px !important;
        gap: 3px !important;
        align-items: flex-start !important;
      }

      .dash-class-grid .dash-class-rf {
        font-size: 8px !important;
        line-height: 1.2 !important;
        letter-spacing: 0 !important;
      }

      .dash-class-grid .dash-class-dot {
        width: 7px !important;
        height: 7px !important;
        flex-shrink: 0 !important;
        margin-top: 2px !important;
      }

      .dash-class-grid .dash-class-name {
        font-size: 11.5px !important;
        margin-bottom: 3px !important;
      }

      .dash-class-grid .dash-class-desc {
        font-size: 9.5px !important;
        line-height: 1.3 !important;
      }

      .model-info-footer {
        font-size: 11px !important;
        padding-top: 8px !important;
      }

      .incident-log-item {
        flex-direction: column !important;
        align-items: stretch !important;
        padding: 9px 10px !important;
        font-size: 11px !important;
        gap: 8px !important;
      }

      .btn-resolve-incident {
        align-self: flex-end !important;
        padding: 4px 10px !important;
        font-size: 10.5px !important;
        min-height: 28px !important;
      }

      .dash-incident-header {
        flex-wrap: nowrap !important;
        gap: 6px !important;
      }

      .dash-incident-title {
        font-size: 10.5px !important;
        white-space: nowrap !important;
        gap: 5px !important;
        min-width: 0 !important;
      }

      .dash-incident-controls {
        gap: 5px !important;
        flex-shrink: 0 !important;
      }

      .open-incident-count-badge {
        font-size: 9.5px !important;
        padding: 3px 6px !important;
        white-space: nowrap !important;
      }

      .incident-filter-select {
        font-size: 10.5px !important;
        padding: 3px 6px !important;
        min-height: 28px !important;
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
            <select id="dashboardNodeSelect" onchange="onDashboardNodeChange()" style="background: #ffffff; border: 1px solid #cbd5e1; border-radius: 8px; padding: 4px 10px; font-size: 12.5px; font-weight: 700; color: #143328; outline: none; cursor: pointer;">
              <option value="ALL">Semua Node</option>
              @foreach(($deviceNodes ?? collect([])) as $dn)
                <option value="{{ $dn->node_code }}" {{ request('node_code') === $dn->node_code ? 'selected' : '' }}>{{ $dn->node_code }}</option>
              @endforeach
            </select>
          </div>
        </div>
      </div>

      <!-- HERO STATUS CARD -->
      <div class="hero-card">
        <div class="hero-header">KONDISI RODA GIGI SAAT INI :</div>

        <div class="hero-details-list">
          <div class="hero-details-row">
            <span class="label">Tingkat Keyakinan :</span>
            <span class="value" id="aiConfidenceVal">--</span>
          </div>
          <div class="hero-details-row">
            <span class="label">Terakhir Diperbarui :</span>
            <span class="value" id="lastUpdatedVal">Menunggu data sensor...</span>
          </div>
          <div class="hero-details-row">
            <span class="label">Saran Tindakan :</span>
            <span class="value" id="prescriptiveAdviceVal">Menunggu koneksi ESP32 dan sensor ADXL345.</span>
          </div>
        </div>
      </div>

      <!-- KPI SECTION HEADER WITH OPERATIONAL STATUS PILLS -->
      <div class="dash-kpi-header-row" style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 14px; flex-wrap: wrap; gap: 10px;">
        <div class="section-title" style="margin: 0;">
          <i data-lucide="activity" style="width: 18px; height: 18px; color: #156347; display: inline-block; vertical-align: middle; margin-right: 6px;"></i>
          <span>METRIK GETARAN REAL-TIME</span>
        </div>
        <div class="dash-status-pills" style="display: flex; gap: 10px; align-items: center; flex-wrap: wrap;">
          <div class="dash-uptime-pill" style="background: #ffffff; padding: 5px 12px; border-radius: 10px; border: 1px solid #cbd5e1; font-size: 12.5px; display: flex; align-items: center; gap: 8px; box-shadow: 0 1px 3px rgba(0,0,0,0.03);">
            <i data-lucide="clock" style="width: 15px; height: 15px; color: #156347;"></i>
            <span class="dash-uptime-label" style="color: #64748b; font-weight: 600;">Uptime (<span id="dashTimerNodeCode" style="color: #0f172a; font-family: 'JetBrains Mono', monospace;">ESP32-GEARSENSE-01</span>):</span>
            <strong id="kpiUptimeVal" style="color: #64748b; font-family: 'JetBrains Mono', monospace;">00j : 00m : 00d</strong>
            <span id="dashTimerStatusBadge" style="font-size: 10.5px; font-weight: 700; padding: 2px 7px; border-radius: 6px; background: #f1f5f9; color: #64748b;">STANDBY</span>
            <button type="button" class="dash-timer-reset-btn" onclick="resetDashboardSensorTimer()" style="background: #f1f5f9; color: #475569; border: none; border-radius: 6px; padding: 2px 8px; font-size: 11px; font-weight: 700; cursor: pointer;">Reset</button>
          </div>
          <div class="dash-anomali-pill" style="background: #ffffff; padding: 6px 14px; border-radius: 10px; border: 1px solid #cbd5e1; font-size: 12.5px; display: flex; align-items: center; gap: 8px; box-shadow: 0 1px 3px rgba(0,0,0,0.03);">
            <i data-lucide="bell" style="width: 15px; height: 15px; color: #156347;"></i>
            <span style="color: #64748b; font-weight: 600;">Anomali Hari Ini:</span>
            <strong id="kpiAnomaliVal" style="color: {{ ($anomaliesToday ?? 0) > 0 ? '#dc2626' : '#059669' }};">
              {{ $anomaliesToday ?? 0 }} Insiden
            </strong>
          </div>
        </div>
      </div>

      <!-- 3 SELECTED VIBRATION PARAMETER KPI CARDS -->
      <div class="kpi-grid kpi-grid-3">
        <!-- CARD 1: WL_z -->
        <div class="kpi-card">
          <div class="kpi-header">
            <i data-lucide="bar-chart-2" style="width: 16px; height: 16px; color: #156347;"></i><span>WL_z</span>
          </div>
          <div class="kpi-value" id="kpiWampVal">-- m/s&sup2;</div>
          <div class="kpi-footer" id="kpiWampFooter">Waveform Sumbu Z</div>
        </div>

        <!-- CARD 2: PEAK-TO-PEAK Z -->
        <div class="kpi-card">
          <div class="kpi-header">
            <i data-lucide="zap" style="width: 16px; height: 16px; color: #156347;"></i><span>PEAK-TO-PEAK Z</span>
          </div>
          <div class="kpi-value" id="kpiP2pVal">-- m/s&sup2;</div>
          <div class="kpi-footer" id="kpiP2pFooter">Amplitudo Puncak Z</div>
        </div>

        <!-- CARD 3: WL_y -->
        <div class="kpi-card">
          <div class="kpi-header">
            <i data-lucide="bar-chart-2" style="width: 16px; height: 16px; color: #156347;"></i><span>WL_y</span>
          </div>
          <div class="kpi-value" id="kpiWampYVal">-- m/s&sup2;</div>
          <div class="kpi-footer" id="kpiWampYFooter">Waveform Sumbu Y</div>
        </div>
      </div>

      <!-- TELEMETRY SECTION TITLE -->
      <div class="section-title dash-telemetry-section-title" style="margin-top: 8px;">
        <span>STATUS KLASIFIKASI RODA GIGI</span>
      </div>

      <!-- TELEMETRY PREVIEW CARD -->
      <div class="telemetry-card">
        <div class="telemetry-header-bar" style="flex-wrap: wrap; gap: 8px;">
          <div class="telemetry-title" style="display: flex; align-items: center; gap: 8px;">
            <i data-lucide="shield-check" style="width: 18px; height: 18px; color: #156347;"></i>
            <span>Kondisi Roda Gigi</span>
          </div>
          <div id="classificationLiveStatusBadge" style="font-size: 12.5px; font-weight: 700; background: #ecfdf5; color: #065f46; padding: 4px 12px; border-radius: 8px; box-shadow: 0 0 0 0.5px #10b981 inset; display: flex; align-items: center; gap: 7px;">
            <span id="classificationLiveDot" style="width: 8px; height: 8px; border-radius: 50%; background: #10b981; box-shadow: 0 0 8px #10b981;"></span>
            <span id="classificationLiveBadgeText">MEMERIKSA SENSOR...</span>
          </div>
        </div>

        <!-- 3 KLASIFIKASI CARDS BERDAMPINGAN -->
        <div class="responsive-3col-grid dash-class-grid" style="display: grid; grid-template-columns: repeat(3, 1fr); gap: 16px; margin: 12px 0 0 0;">
          
          <!-- KELAS 1: NORMAL -->
          <div id="cardClassNormal" style="border-radius: 14px; padding: 16px 18px; border: 1px solid #cbd5e1; background: #ffffff; opacity: 0.45; transition: all 0.25s ease; display: flex; flex-direction: column; justify-content: space-between; gap: 10px;">
            <div>
              <div class="dash-class-top" style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 6px;">
                <span class="dash-class-rf" style="font-size: 11.5px; font-weight: 800; color: #065f46; letter-spacing: 0.04em; text-transform: uppercase;">&bull; Kelas RF 0</span>
                <span class="dash-class-dot" id="dotClassNormal" style="width: 10px; height: 10px; border-radius: 50%; background: #94a3b8;"></span>
              </div>
              <div class="dash-class-name" style="font-size: 20px; font-weight: 800; color: #065f46; margin-bottom: 6px;">NORMAL</div>
              <div class="dash-class-desc" style="font-size: 12.5px; color: #166534; font-weight: 600; line-height: 1.45;">Kondisi sehat, getaran stabil dan bebas keausan.</div>
            </div>
            <div>
              <span class="dash-class-card-tag" style="font-size: 11px; font-weight: 700; color: #047857; background: #dcfce7; padding: 3px 9px; border-radius: 6px; display: inline-block;">Aman &amp; Optimal</span>
            </div>
          </div>

          <!-- KELAS 2: SCORING -->
          <div id="cardClassScoring" style="border-radius: 14px; padding: 16px 18px; border: 1px solid #cbd5e1; background: #ffffff; opacity: 0.45; transition: all 0.25s ease; display: flex; flex-direction: column; justify-content: space-between; gap: 10px;">
            <div>
              <div class="dash-class-top" style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 6px;">
                <span class="dash-class-rf" style="font-size: 11.5px; font-weight: 800; color: #92400e; letter-spacing: 0.04em; text-transform: uppercase;">&bull; Kelas RF 2: Terkikis</span>
                <span class="dash-class-dot" id="dotClassScoring" style="width: 10px; height: 10px; border-radius: 50%; background: #f59e0b;"></span>
              </div>
              <div class="dash-class-name" style="font-size: 20px; font-weight: 800; color: #92400e; margin-bottom: 6px;">SCORING</div>
              <div class="dash-class-desc" style="font-size: 12.5px; color: #78350f; font-weight: 600; line-height: 1.45;">Keausan ringan pada permukaan gigi. Perlu pelumasan.</div>
            </div>
            <div>
              <span class="dash-class-card-tag" style="font-size: 11px; font-weight: 700; color: #b45309; background: #fef3c7; padding: 3px 9px; border-radius: 6px; display: inline-block;">Peringatan Dini</span>
            </div>
          </div>

          <!-- KELAS 3: DAMAGED -->
          <div id="cardClassDamaged" style="border-radius: 14px; padding: 16px 18px; border: 1px solid #cbd5e1; background: #ffffff; opacity: 0.45; transition: all 0.25s ease; display: flex; flex-direction: column; justify-content: space-between; gap: 10px;">
            <div>
              <div class="dash-class-top" style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 6px;">
                <span class="dash-class-rf" style="font-size: 11.5px; font-weight: 800; color: #991b1b; letter-spacing: 0.04em; text-transform: uppercase;">&bull; Kelas RF 1: Rusak</span>
                <span class="dash-class-dot" id="dotClassDamaged" style="width: 10px; height: 10px; border-radius: 50%; background: #ef4444;"></span>
              </div>
              <div class="dash-class-name" style="font-size: 20px; font-weight: 800; color: #991b1b; margin-bottom: 6px;">DAMAGED</div>
              <div class="dash-class-desc" style="font-size: 12.5px; color: #7f1d1d; font-weight: 600; line-height: 1.45;">Retak atau patah gigi. Hentikan konveyor segera!</div>
            </div>
            <div>
              <span class="dash-class-card-tag" style="font-size: 11px; font-weight: 700; color: #b91c1c; background: #fee2e2; padding: 3px 9px; border-radius: 6px; display: inline-block;">Bahaya Kritis</span>
            </div>
          </div>

        </div>
      </div>

      <!-- BOTTOM SECTION TITLE -->
      <div class="section-title">
        <span>ANALISIS AI &amp; LOG INSIDEN</span>
      </div>

      <!-- TWO COLUMNS BOTTOM -->
      <div class="bottom-two-cols">
        
        <!-- KOLOM KIRI: DISTRIBUSI PROBABILITAS -->
        <div class="info-card">
          <div class="info-card-header">
            <i data-lucide="cpu" style="width: 18px; height: 18px; color: #156347;"></i><span>PROBABILITAS KLASIFIKASI AI</span>
          </div>

          <div class="prob-rows-list">
            <!-- Normal -->
            <div class="prob-row">
              <span class="prob-label">Normal</span>
              <div class="prob-bar-track">
                <div class="prob-bar-fill" id="probNormalBar" style="width: 100%;"></div>
              </div>
              <span class="prob-pct" id="probNormalPct">100%</span>
            </div>

            <!-- Terkikis -->
            <div class="prob-row">
              <span class="prob-label">Terkikis</span>
              <div class="prob-bar-track">
                <div class="prob-bar-fill" id="probScoringBar" style="width: 0%;"></div>
              </div>
              <span class="prob-pct" id="probScoringPct">0%</span>
            </div>

            <!-- Rusak -->
            <div class="prob-row">
              <span class="prob-label">Rusak</span>
              <div class="prob-bar-track">
                <div class="prob-bar-fill" id="probDamagedBar" style="width: 0%;"></div>
              </div>
              <span class="prob-pct" id="probDamagedPct">0%</span>
            </div>
          </div>

          <div class="model-info-footer">
            Model: Random Forest (300 Trees)
          </div>
        </div>

        <!-- KOLOM KANAN: LOG AKTIVITAS & MANAJEMEN INSIDEN -->
        @php
          if (!isset($dbIncidents)) {
              try {
                  $dbIncidents = \App\Http\Controllers\IncidentController::buildDashboardIncidentsQuery(null, 'ALL')->take(15)->get();
              } catch (\Throwable $e) {
                  $dbIncidents = collect([]);
              }
          }
          $incidentItems = collect($dbIncidents)->map(function ($inc) {
              return is_array($inc) ? $inc : \App\Http\Controllers\IncidentController::formatIncidentPayload($inc);
          })->values()->all();
          $resolvedOpenCount = isset($openIncidentsCount)
              ? (int) $openIncidentsCount
              : collect($incidentItems)->where('is_resolved', false)->count();
        @endphp
        <div class="info-card">
          <div class="info-card-header dash-incident-header" style="justify-content: space-between; flex-wrap: wrap; gap: 8px;">
            <div class="dash-incident-title" style="display: flex; align-items: center; gap: 8px;">
              <i data-lucide="clipboard-list" style="width: 18px; height: 18px; color: #156347; flex-shrink: 0;"></i>
              <span>LOG INSIDEN TERAKHIR</span>
            </div>
            <div class="dash-incident-controls" style="display: flex; align-items: center; gap: 8px;">
              <span id="openIncidentBadge" class="open-incident-count-badge" style="{{ $resolvedOpenCount > 0 ? 'background: #fee2e2; color: #991b1b; border: 1px solid #fecaca;' : 'background: #ecfdf5; color: #065f46; border: 1px solid #a7f3d0;' }}">
                {{ $resolvedOpenCount }} OPEN
              </span>
              <select id="incidentStatusFilter" class="incident-filter-select" onchange="refreshDashboardIncidents(true)" aria-label="Filter status insiden">
                <option value="ALL">Semua Status</option>
                <option value="OPEN">OPEN</option>
                <option value="RESOLVED">RESOLVED</option>
              </select>
            </div>
          </div>

          <ul class="activity-log-list" id="incidentLogList">
            @forelse($incidentItems as $inc)
              @php
                $isResolved = !empty($inc['is_resolved']) || (($inc['status'] ?? 'OPEN') === 'RESOLVED');
                $isCritical = (($inc['severity'] ?? '') === 'CRITICAL' || ($inc['condition_detected'] ?? '') === 'DAMAGED');
                $dotColor = $isResolved ? '#10b981' : ($isCritical ? '#ef4444' : '#f59e0b');
              @endphp
              <li class="incident-log-item {{ $isResolved ? 'is-resolved' : 'is-open' }} {{ $isCritical ? 'is-critical' : '' }}" data-incident-id="{{ $inc['id'] }}">
                <div class="incident-log-main">
                  <span class="bullet-point" style="color: {{ $dotColor }}; font-weight: bold;">&bull;</span>
                  <div style="min-width: 0;">
                    <div class="incident-meta-row">
                      <span class="incident-status-badge {{ $isResolved ? 'resolved' : 'open' }}">{{ $inc['status'] }}</span>
                      <span style="font-weight: 800; color: #0f172a;">[{{ $inc['condition_detected'] }}]</span>
                      <span style="font-family: 'JetBrains Mono', monospace; font-size: 11.5px; font-weight: 700; color: #334155;">{{ $inc['incident_code'] }}</span>
                      <span style="font-size: 11.5px; color: #64748b; font-weight: 600;">&bull; {{ $inc['node_code'] }} &bull; {{ $inc['started_at_wib'] }} WIB</span>
                    </div>
                    <div style="font-weight: 600; color: #334155;">
                      Peak {{ number_format((float) $inc['peak_acceleration_g'], 4) }} m/s&sup2; &bull; {{ \Illuminate\Support\Str::limit($inc['prescriptive_action'], 85) }}
                    </div>
                    @if($isResolved)
                      <div style="font-size: 11px; font-weight: 700; color: #059669; margin-top: 3px;">
                        &#10003; Ditangani oleh {{ $inc['resolved_by'] ?: 'Teknisi' }}@if(!empty($inc['resolved_at_wib'])) pada {{ $inc['resolved_at_wib'] }} WIB @endif
                      </div>
                    @endif
                  </div>
                </div>
                @if(!$isResolved)
                  <button type="button" class="btn-resolve-incident" onclick="resolveDashboardIncident({{ (int) $inc['id'] }}, this)">
                    <svg width="13" height="13" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.6" stroke-linecap="round" stroke-linejoin="round"><polyline points="20 6 9 17 4 12"></polyline></svg>
                    <span>Tandai Selesai</span>
                  </button>
                @endif
              </li>
            @empty
              <li class="activity-log-item" id="emptyActivityLogItem">
                <span class="bullet-point" style="color: #10b981; font-weight: bold;">&bull;</span>
                <span>{{ \Carbon\Carbon::now('Asia/Jakarta')->format('H:i:s') }} WIB - Sistem Gearsense aktif &bull; Transmisi beroperasi optimal tanpa insiden</span>
              </li>
            @endforelse
          </ul>

          <ul class="activity-log-list" id="transientActivityList" style="display: none; max-height: 76px; margin-top: 10px; padding-top: 8px; border-top: 1px dashed #e2e8f0;"></ul>
        </div>

      </div>

    </main>
  </div>

  @include('partials.sensor-timer-helpers')
  <script>
    /**
     * =========================================================================
     * MODUL DASHBOARD UTAMA - GEARSENSE MONITORING
     * =========================================================================
     * STATUS INTEGRASI IOT:
     * - Hardware ESP32 & Modul Sensor ADXL345: DINONAKTIFKAN SEMENTARA (STANDBY)
     * - Data grafik dan telemetri saat ini beroperasi dalam mode simulasi lokal.
     * - Endpoint WebSocket/MQTT akan dihubungkan saat integrasi hardware telah selesai.
     * =========================================================================
     */

    // Inisialisasi ikon Lucide di seluruh dokumen
    // FUNGSI: lucide.createIcons()
    // TUJUAN: Merender ikon SVG berbasis atribut data-lucide pada elemen HTML.
    lucide.createIcons();

    /**
     * FUNGSI: Toggle Flip / Collapse Sidebar
     * TUJUAN: Membuka atau melipat bilah navigasi samping (sidebar) antara mode lebar (280px) dan mode ikon (84px).
     * CARA KERJA: Menambahkan atau menghapus kelas 'collapsed' pada elemen #mainSidebar,
     *            kemudian memanggil vibrationChart.resize() setelah transisi CSS selesai (310ms).
     */
    const mainSidebar = document.getElementById('mainSidebar');
    const flipSidebarBtn = document.getElementById('flipSidebarBtn');

    /**
     * FUNGSI: Toggle Dropdown Profil Pengguna
     * TUJUAN: Menampilkan atau menyembunyikan menu profil pengguna saat diklik.
     * CARA KERJA: Menambahkan kelas 'show' pada #userDropdownMenu dan menutupnya jika pengguna mengklik area luar.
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

      // Menutup dropdown jika pengguna mengklik di luar area menu profil
      document.addEventListener('click', (e) => {
        if (!userDropdownBtn.contains(e.target)) {
          userDropdownMenu.classList.remove('show');
          dropdownArrow.classList.remove('open');
        }
      });
    }

    /**
     * FUNGSI: handleLogout()
     * TUJUAN: Menangani konfirmasi dan proses keluar (logout) dari sesi pengguna Gearsense.
     * CARA KERJA: Menghapus token lokal dan melakukan submit form logout ke controller autentikasi.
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
     * FUNGSI: Inisialisasi Grafik Gelombang Getaran Real-Time Chart.js
     * TUJUAN: Menggambar canvas grafik getaran 3 sumbu (Z Radial, X Aksial, Y Tangensial).
     * STATUS IOT: Menampilkan kurva benchmark getaran konveyor normal.
     */
    /**
     * STATE & PIPELINE KLASIFIKASI WAKTU NYATA GEARSENSE
     * Fokus murni pada evaluasi klasifikasi kondisi roda gigi (Normal, Scoring, Damaged)
     */
    let latestTelemetryState = {
      isOnline: false,
      condition: 'NORMAL',
      confidence: 98.5,
      wampZ: 0,
      p2pZ: 0.0,
      wampY: 0,
      fisScore: 40.0
    };

    let previousCondition = '';

    // UPTIME / WAKTU PENGUJIAN PER SENSOR (OTOMATIS MENGIKUTI STATUS KONEKSI ESP32)
    let activeDashboardTimer = {
      node_code: 'ESP32-GEARSENSE-01',
      elapsed_seconds: 0,
      is_running: false,
      status_label: 'STANDBY'
    };

    function renderDashboardSensorTimer() {
      const codeEl = document.getElementById('dashTimerNodeCode');
      const valEl = document.getElementById('kpiUptimeVal');
      const badgeEl = document.getElementById('dashTimerStatusBadge');
      const meta = getSensorTimerStatusMeta(activeDashboardTimer);

      if (codeEl) codeEl.innerText = activeDashboardTimer.node_code || 'ESP32-GEARSENSE-01';
      if (valEl) {
        valEl.innerText = formatSensorTestDuration(activeDashboardTimer.elapsed_seconds);
        valEl.style.color = meta.textColor;
      }
      if (badgeEl) {
        badgeEl.innerText = meta.label;
        badgeEl.style.background = meta.bg;
        badgeEl.style.color = meta.color;
      }
    }

    function syncDashboardTimerFromApi(data) {
      if (!data) return;
      const selected = getSelectedDashboardNode();
      const targetCode = (selected && selected !== 'ALL') ? selected : (data.node_code || activeDashboardTimer.node_code);
      const timerObj = data.test_timer || (data.sensor_timers && data.sensor_timers[String(targetCode).toUpperCase()]);
      if (timerObj) {
        activeDashboardTimer = {
          node_code: timerObj.node_code || targetCode,
          elapsed_seconds: parseInt(timerObj.elapsed_seconds, 10) || 0,
          is_running: !!timerObj.is_running,
          status_label: timerObj.status_label || 'STANDBY'
        };
        renderDashboardSensorTimer();
      }
    }

    async function resetDashboardSensorTimer() {
      const timer = await postSensorTimerAction(activeDashboardTimer.node_code, 'reset');
      if (timer) {
        activeDashboardTimer = timer;
        renderDashboardSensorTimer();
      }
    }

    setInterval(function() {
      if (activeDashboardTimer.is_running) {
        activeDashboardTimer.elapsed_seconds = (parseInt(activeDashboardTimer.elapsed_seconds, 10) || 0) + 1;
        renderDashboardSensorTimer();
      }
    }, 1000);

    /**
     * FUNGSI: fetchLiveTelemetryDashboard()
     * TUJUAN: Mengambil data telemetri getaran riil dari ESP32 & ADXL345 via API /api/telemetry/latest (RAM Cache <1ms)
     */
    let isFetchingDashboardTelemetry = false;

    function getSelectedDashboardNode() {
      const sel = document.getElementById('dashboardNodeSelect');
      return sel ? sel.value : 'ALL';
    }

    function onDashboardNodeChange() {
      fetchLiveTelemetryDashboard();
      refreshDashboardIncidents(true);
    }

    async function fetchLiveTelemetryDashboard() {
      if (isFetchingDashboardTelemetry || document.hidden) return;
      isFetchingDashboardTelemetry = true;
      try {
        const nodeCode = getSelectedDashboardNode();
        const url = nodeCode && nodeCode !== 'ALL'
          ? `/telemetry/latest?node_code=${encodeURIComponent(nodeCode)}`
          : '/telemetry/latest';
        const response = await fetch(url);
        if (!response.ok) return;
        const data = await response.json();

        const isOnline = (data && data.status === 'ONLINE' && data.is_online !== false);
        latestTelemetryState.isOnline = isOnline;

        const liveDot = document.getElementById('classificationLiveDot');
        const liveBadge = document.getElementById('classificationLiveStatusBadge');
        const liveBadgeTxt = document.getElementById('classificationLiveBadgeText');

        if (isOnline) {
          latestTelemetryState.condition = (data.condition || 'NORMAL').toUpperCase();
          latestTelemetryState.confidence = parseFloat(data.confidence_score) || 95.0;
          latestTelemetryState.wampZ = parseFloat(data.wl_z ?? data.wamp_z) || 0;
          latestTelemetryState.p2pZ = parseFloat(data.p2p_z) || 0;
          latestTelemetryState.wampY = parseFloat(data.wl_y ?? data.wamp_y) || 0;
          latestTelemetryState.fisScore = parseFloat(data.rf_score ?? data.fis_score) || 0;

          if (liveDot && liveBadge && liveBadgeTxt) {
            liveDot.style.background = '#10b981';
            liveDot.style.boxShadow = '0 0 8px #10b981';
            liveBadge.style.background = '#ecfdf5';
            liveBadge.style.color = '#065f46';
            liveBadgeTxt.innerText = 'AKTIF: ' + latestTelemetryState.condition;
          }

          // Update KPI Cards (3 Fitur Parameter Sinyal Getaran Terpilih: WL_z, P2P_z, WL_y dalam m/s^2)
          const kpiP2p = document.getElementById('kpiP2pVal');
          const kpiP2pFoot = document.getElementById('kpiP2pFooter');
          const kpiWamp = document.getElementById('kpiWampVal');
          const kpiWampY = document.getElementById('kpiWampYVal');

          const wampZ = latestTelemetryState.wampZ;
          const wampY = latestTelemetryState.wampY;

          if (kpiWamp) kpiWamp.innerText = wampZ.toFixed(4) + ' m/s\u00B2';
          if (kpiP2p) kpiP2p.innerText = latestTelemetryState.p2pZ.toFixed(4) + ' m/s\u00B2';
          if (kpiWampY) kpiWampY.innerText = wampY.toFixed(4) + ' m/s\u00B2';

          // Update Anomali Hari Ini & Status Uptime secara dinamis
          const anomEl = document.getElementById('kpiAnomaliVal');
          if (anomEl && typeof data.anomalies_today !== 'undefined') {
            const anomCount = parseInt(data.anomalies_today) || 0;
            if (anomCount > 0) {
              anomEl.innerText = anomCount + ' Insiden';
              anomEl.style.color = '#dc2626';
            } else {
              anomEl.innerText = '0 Insiden';
              anomEl.style.color = '#059669';
            }
          }

          syncDashboardTimerFromApi(data);

          // Update Condition Badges di Hero Banner
          const bNormal = document.getElementById('badgeNormal');
          const bScoring = document.getElementById('badgeScoring');
          const bDamaged = document.getElementById('badgeDamaged');
          const aiConf = document.getElementById('aiConfidenceVal');
          const lastUp = document.getElementById('lastUpdatedVal');
          const presc = document.getElementById('prescriptiveAdviceVal');

          if (aiConf) aiConf.innerText = latestTelemetryState.confidence.toFixed(1) + '%';
          if (lastUp) lastUp.innerText = 'Real-Time \u2022 ' + (data.formatted_time || 'Baru Saja') + ' WIB';

          // 3 Kartu Klasifikasi Utama di Tengah Dashboard
          const cNormal = document.getElementById('cardClassNormal');
          const cScoring = document.getElementById('cardClassScoring');
          const cDamaged = document.getElementById('cardClassDamaged');

          // Reset status aktif
          if (bNormal) { bNormal.style.opacity = '0.35'; bNormal.style.boxShadow = 'none'; }
          if (bScoring) { bScoring.style.opacity = '0.35'; bScoring.style.boxShadow = 'none'; }
          if (bDamaged) { bDamaged.style.opacity = '0.35'; bDamaged.style.boxShadow = 'none'; }

          if (cNormal) { cNormal.style.opacity = '0.4'; cNormal.style.transform = 'none'; cNormal.style.boxShadow = 'none'; cNormal.style.border = '1px solid #cbd5e1'; cNormal.style.background = '#ffffff'; }
          if (cScoring) { cScoring.style.opacity = '0.4'; cScoring.style.transform = 'none'; cScoring.style.boxShadow = 'none'; cScoring.style.border = '1px solid #cbd5e1'; cScoring.style.background = '#ffffff'; }
          if (cDamaged) { cDamaged.style.opacity = '0.4'; cDamaged.style.transform = 'none'; cDamaged.style.boxShadow = 'none'; cDamaged.style.border = '1px solid #cbd5e1'; cDamaged.style.background = '#ffffff'; }

          if (latestTelemetryState.condition === 'DAMAGED') {
            if (bDamaged) { bDamaged.style.opacity = '1'; bDamaged.style.boxShadow = '0 0 14px rgba(239, 68, 68, 0.45)'; }
            if (cDamaged) {
              cDamaged.style.opacity = '1';
              cDamaged.style.transform = 'translateY(-3px)';
              cDamaged.style.boxShadow = '0 8px 24px rgba(239, 68, 68, 0.35)';
              cDamaged.style.border = '2px solid #ef4444';
              cDamaged.style.background = '#fef2f2';
            }
            if (kpiP2pFoot) kpiP2pFoot.innerText = 'Beban Kejut: TINGGI';
            if (presc) presc.innerText = 'Peringatan kerusakan parah roda gigi! Hentikan konveyor segera dan ganti modul gigi.';
            updateProbBarsFromConfidence('DAMAGED', latestTelemetryState.confidence);
          } else if (latestTelemetryState.condition === 'SCORING') {
            if (bScoring) { bScoring.style.opacity = '1'; bScoring.style.boxShadow = '0 0 14px rgba(245, 158, 11, 0.45)'; }
            if (cScoring) {
              cScoring.style.opacity = '1';
              cScoring.style.transform = 'translateY(-3px)';
              cScoring.style.boxShadow = '0 8px 24px rgba(245, 158, 11, 0.35)';
              cScoring.style.border = '2px solid #f59e0b';
              cScoring.style.background = '#fffbeb';
            }
            if (kpiP2pFoot) kpiP2pFoot.innerText = 'Beban Kejut: SEDANG';
            if (presc) presc.innerText = 'Peringatan keausan roda gigi terdeteksi. Lakukan pembersihan debris dan pelumasan ulang NLGI #2.';
            updateProbBarsFromConfidence('SCORING', latestTelemetryState.confidence);
          } else {
            if (bNormal) { bNormal.style.opacity = '1'; bNormal.style.boxShadow = '0 0 14px rgba(16, 185, 129, 0.45)'; }
            if (cNormal) {
              cNormal.style.opacity = '1';
              cNormal.style.transform = 'translateY(-3px)';
              cNormal.style.boxShadow = '0 8px 24px rgba(16, 185, 129, 0.35)';
              cNormal.style.border = '2px solid #10b981';
              cNormal.style.background = '#f0fdf4';
            }
            if (kpiP2pFoot) kpiP2pFoot.innerText = 'Beban Kejut: Rendah';
            if (presc) presc.innerText = 'Kondisi transmisi gear beroperasi optimal. Tidak diperlukan tindakan perbaikan saat ini.';
            updateProbBarsFromConfidence('NORMAL', latestTelemetryState.confidence);
          }

          // Catat ke activity log jika kondisi berubah
          if (previousCondition && previousCondition !== latestTelemetryState.condition) {
            appendActivityLog('Klasifikasi Roda Gigi berubah: ' + previousCondition + ' &rarr; ' + latestTelemetryState.condition + ' &bull; WL_z: ' + latestTelemetryState.wampZ.toFixed(4) + ' m/s\u00B2, P2P_z: ' + latestTelemetryState.p2pZ.toFixed(4) + ' m/s\u00B2, WL_y: ' + latestTelemetryState.wampY.toFixed(4) + ' m/s\u00B2');
            if (latestTelemetryState.condition === 'SCORING' || latestTelemetryState.condition === 'DAMAGED') {
              refreshDashboardIncidents(true);
            }
          }
          previousCondition = latestTelemetryState.condition;

          // Sinkronkan daftar insiden secara berkala (setiap ~3 detik)
          refreshDashboardIncidents(false);

        } else {
          // Hardware OFFLINE / STANDBY: Redupkan semua kartu kondisi (tidak ada yang aktif)
          const liveDot = document.getElementById('classificationLiveDot');
          const liveBadge = document.getElementById('classificationLiveStatusBadge');
          const liveBadgeTxt = document.getElementById('classificationLiveBadgeText');

          if (liveDot && liveBadge && liveBadgeTxt) {
            liveDot.style.background = '#ef4444';
            liveDot.style.boxShadow = '0 0 8px #ef4444';
            liveBadge.style.background = '#fef2f2';
            liveBadge.style.color = '#991b1b';
            liveBadgeTxt.innerText = 'STANDBY (OFFLINE)';
          }

          // Matikan glow pada seluruh kartu 3 status klasifikasi
          const cNormal = document.getElementById('cardClassNormal');
          const cScoring = document.getElementById('cardClassScoring');
          const cDamaged = document.getElementById('cardClassDamaged');
          const dNormal = document.getElementById('dotClassNormal');
          const dScoring = document.getElementById('dotClassScoring');
          const dDamaged = document.getElementById('dotClassDamaged');

          if (cNormal) { cNormal.style.opacity = '0.35'; cNormal.style.transform = 'none'; cNormal.style.boxShadow = 'none'; cNormal.style.border = '1px solid #cbd5e1'; cNormal.style.background = '#ffffff'; }
          if (cScoring) { cScoring.style.opacity = '0.35'; cScoring.style.transform = 'none'; cScoring.style.boxShadow = 'none'; cScoring.style.border = '1px solid #cbd5e1'; cScoring.style.background = '#ffffff'; }
          if (cDamaged) { cDamaged.style.opacity = '0.35'; cDamaged.style.transform = 'none'; cDamaged.style.boxShadow = 'none'; cDamaged.style.border = '1px solid #cbd5e1'; cDamaged.style.background = '#ffffff'; }

          if (dNormal) { dNormal.style.background = '#94a3b8'; dNormal.style.boxShadow = 'none'; }
          if (dScoring) { dScoring.style.background = '#94a3b8'; dScoring.style.boxShadow = 'none'; }
          if (dDamaged) { dDamaged.style.background = '#94a3b8'; dDamaged.style.boxShadow = 'none'; }

          // Redupkan badge hero banner
          const bNormal = document.getElementById('badgeNormal');
          const bScoring = document.getElementById('badgeScoring');
          const bDamaged = document.getElementById('badgeDamaged');
          const aiConf = document.getElementById('aiConfidenceVal');
          const lastUp = document.getElementById('lastUpdatedVal');
          const presc = document.getElementById('prescriptiveAdviceVal');

          if (bNormal) { bNormal.style.opacity = '0.3'; bNormal.style.boxShadow = 'none'; }
          if (bScoring) { bScoring.style.opacity = '0.3'; bScoring.style.boxShadow = 'none'; }
          if (bDamaged) { bDamaged.style.opacity = '0.3'; bDamaged.style.boxShadow = 'none'; }

          if (aiConf) aiConf.innerText = '--';
          if (lastUp) lastUp.innerText = 'Sensor Terputus';
          if (presc) presc.innerText = 'ESP32 & sensor belum terhubung. Nyalakan perangkat untuk memulai pemantauan.';

          // Reset KPI cards ke status Standby (3 Fitur Parameter Sinyal Getaran Terpilih)
          const kpiP2p = document.getElementById('kpiP2pVal');
          const kpiP2pFoot = document.getElementById('kpiP2pFooter');
          const kpiWamp = document.getElementById('kpiWampVal');
          const kpiWampY = document.getElementById('kpiWampYVal');

          if (kpiWamp) kpiWamp.innerText = '-- m/s\u00B2';
          if (kpiP2p) kpiP2p.innerText = '-- m/s\u00B2';
          if (kpiP2pFoot) kpiP2pFoot.innerText = 'Beban Kejut: --';
          if (kpiWampY) kpiWampY.innerText = '-- m/s\u00B2';

          // Sinkronkan Uptime dengan waktu pengujian per sensor dari server
          syncDashboardTimerFromApi(data);

          const anomEl = document.getElementById('kpiAnomaliVal');
          if (anomEl && typeof data !== 'undefined' && typeof data.anomalies_today !== 'undefined') {
            const anomCount = parseInt(data.anomalies_today) || 0;
            anomEl.innerText = anomCount + ' Insiden';
            anomEl.style.color = anomCount > 0 ? '#dc2626' : '#059669';
          }

          // Reset bar probabilitas
          updateProbBars(0, 0, 0);
        }
      } catch (err) {
      } finally {
        isFetchingDashboardTelemetry = false;
      }
    }

    window.dashboardIncidents = @json($incidentItems);
    let lastIncidentRefreshAt = Date.now();
    let isRefreshingIncidents = false;

    function escapeIncidentHtml(value) {
      return String(value ?? '')
        .replace(/&/g, '&amp;')
        .replace(/</g, '&lt;')
        .replace(/>/g, '&gt;')
        .replace(/"/g, '&quot;')
        .replace(/'/g, '&#39;');
    }

    function updateOpenIncidentBadge(openCount) {
      const badge = document.getElementById('openIncidentBadge');
      if (!badge) return;
      const count = Math.max(0, parseInt(openCount, 10) || 0);
      badge.textContent = count + ' OPEN';
      if (count > 0) {
        badge.style.background = '#fee2e2';
        badge.style.color = '#991b1b';
        badge.style.border = '1px solid #fecaca';
      } else {
        badge.style.background = '#ecfdf5';
        badge.style.color = '#065f46';
        badge.style.border = '1px solid #a7f3d0';
      }
    }

    function renderDashboardIncidents(incidents, openCount) {
      const list = document.getElementById('incidentLogList');
      if (!list) return;

      if (typeof openCount !== 'undefined') {
        updateOpenIncidentBadge(openCount);
      }

      if (!Array.isArray(incidents) || incidents.length === 0) {
        const statusFilterEl = document.getElementById('incidentStatusFilter');
        const filterVal = statusFilterEl ? statusFilterEl.value : 'ALL';
        const emptyText = filterVal === 'OPEN'
          ? 'Tidak ada insiden berstatus OPEN saat ini. Semua aman!'
          : (filterVal === 'RESOLVED'
            ? 'Belum ada insiden yang ditandai RESOLVED.'
            : 'Sistem Gearsense aktif &bull; Transmisi beroperasi optimal tanpa insiden');
        list.innerHTML = '<li class="activity-log-item" id="emptyActivityLogItem">'
          + '<span class="bullet-point" style="color: #10b981; font-weight: bold;">&bull;</span>'
          + '<span>' + emptyText + '</span></li>';
        return;
      }

      list.innerHTML = incidents.map(function(inc) {
        const status = String(inc.status || 'OPEN').toUpperCase();
        const isResolved = !!inc.is_resolved || status === 'RESOLVED';
        const condition = String(inc.condition_detected || 'SCORING').toUpperCase();
        const isCritical = String(inc.severity || '').toUpperCase() === 'CRITICAL' || condition === 'DAMAGED';
        const dotColor = isResolved ? '#10b981' : (isCritical ? '#ef4444' : '#f59e0b');
        const peakStr = (Number(inc.peak_acceleration_g) || 0).toFixed(4);
        const adviceRaw = String(inc.prescriptive_action || '');
        const adviceShort = adviceRaw.length > 85 ? adviceRaw.slice(0, 82) + '...' : adviceRaw;

        const resolvedHtml = isResolved
          ? '<div style="font-size: 11px; font-weight: 700; color: #059669; margin-top: 3px;">'
            + '&#10003; Ditangani oleh ' + escapeIncidentHtml(inc.resolved_by || 'Teknisi')
            + (inc.resolved_at_wib ? ' pada ' + escapeIncidentHtml(inc.resolved_at_wib) + ' WIB' : '')
            + '</div>'
          : '';

        const actionBtnHtml = !isResolved
          ? '<button type="button" class="btn-resolve-incident" onclick="resolveDashboardIncident(' + Number(inc.id) + ', this)">'
            + '<svg width="13" height="13" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.6" stroke-linecap="round" stroke-linejoin="round"><polyline points="20 6 9 17 4 12"></polyline></svg>'
            + '<span>Tandai Selesai</span></button>'
          : '';

        return '<li class="incident-log-item ' + (isResolved ? 'is-resolved' : 'is-open') + (isCritical ? ' is-critical' : '') + '" data-incident-id="' + Number(inc.id) + '">'
          + '<div class="incident-log-main">'
          + '<span class="bullet-point" style="color: ' + dotColor + '; font-weight: bold;">&bull;</span>'
          + '<div style="min-width: 0;">'
          + '<div class="incident-meta-row">'
          + '<span class="incident-status-badge ' + (isResolved ? 'resolved' : 'open') + '">' + escapeIncidentHtml(status) + '</span>'
          + '<span style="font-weight: 800; color: #0f172a;">[' + escapeIncidentHtml(condition) + ']</span>'
          + '<span style="font-family: \'JetBrains Mono\', monospace; font-size: 11.5px; font-weight: 700; color: #334155;">' + escapeIncidentHtml(inc.incident_code) + '</span>'
          + '<span style="font-size: 11.5px; color: #64748b; font-weight: 600;">&bull; ' + escapeIncidentHtml(inc.node_code) + ' &bull; ' + escapeIncidentHtml(inc.started_at_wib || '') + ' WIB</span>'
          + '</div>'
          + '<div style="font-weight: 600; color: #334155;">Peak ' + peakStr + ' m/s&sup2; &bull; ' + escapeIncidentHtml(adviceShort) + '</div>'
          + resolvedHtml
          + '</div></div>'
          + actionBtnHtml
          + '</li>';
      }).join('');
    }

    async function refreshDashboardIncidents(force) {
      if (isRefreshingIncidents || document.hidden) return;
      const now = Date.now();
      if (!force && (now - lastIncidentRefreshAt) < 3000) return;

      isRefreshingIncidents = true;
      lastIncidentRefreshAt = now;
      try {
        const nodeCode = getSelectedDashboardNode();
        const statusFilterEl = document.getElementById('incidentStatusFilter');
        const statusFilter = statusFilterEl ? statusFilterEl.value : 'ALL';
        const url = '/incidents?node_code=' + encodeURIComponent(nodeCode || 'ALL')
          + '&status=' + encodeURIComponent(statusFilter || 'ALL')
          + '&limit=15';
        const res = await fetch(url, { headers: { 'Accept': 'application/json' } });
        if (!res.ok) return;
        const data = await res.json();
        if (data && data.success) {
          window.dashboardIncidents = data.incidents || [];
          renderDashboardIncidents(window.dashboardIncidents, data.open_count);
        }
      } catch (err) {
      } finally {
        isRefreshingIncidents = false;
      }
    }

    async function resolveDashboardIncident(incidentId, btnEl) {
      if (!incidentId) return;
      const originalHtml = btnEl ? btnEl.innerHTML : '';
      if (btnEl) {
        btnEl.disabled = true;
        btnEl.textContent = 'Menyimpan...';
      }

      try {
        const nodeCode = getSelectedDashboardNode();
        const res = await fetch('/incidents/' + encodeURIComponent(incidentId) + '/resolve', {
          method: 'POST',
          headers: {
            'Content-Type': 'application/json',
            'Accept': 'application/json',
            'X-CSRF-TOKEN': '{{ csrf_token() }}'
          },
          body: JSON.stringify({ node_code: nodeCode || 'ALL' })
        });
        const data = await res.json();
        if (!res.ok || !data || !data.success) {
          throw new Error((data && data.message) || 'Gagal menandai insiden selesai.');
        }

        if (data.incident) {
          const updatedId = Number(data.incident.id);
          window.dashboardIncidents = (window.dashboardIncidents || []).map(function(item) {
            return Number(item.id) === updatedId ? data.incident : item;
          });
          // Urutkan ulang OPEN di atas RESOLVED jika filter ALL, atau buang jika filter OPEN
          const statusFilterEl = document.getElementById('incidentStatusFilter');
          const filterVal = statusFilterEl ? statusFilterEl.value : 'ALL';
          if (filterVal === 'OPEN') {
            window.dashboardIncidents = window.dashboardIncidents.filter(function(item) {
              return !item.is_resolved && String(item.status).toUpperCase() !== 'RESOLVED';
            });
          } else {
            window.dashboardIncidents.sort(function(a, b) {
              const ar = a.is_resolved ? 1 : 0;
              const br = b.is_resolved ? 1 : 0;
              if (ar !== br) return ar - br;
              return Number(b.id) - Number(a.id);
            });
          }
          renderDashboardIncidents(window.dashboardIncidents, data.open_count);
        }
        await refreshDashboardIncidents(true);
      } catch (err) {
        if (btnEl) {
          btnEl.disabled = false;
          btnEl.innerHTML = originalHtml;
        }
        alert(err && err.message ? err.message : 'Gagal memperbarui status insiden.');
      }
    }

    function appendActivityLog(msg) {
      const list = document.getElementById('transientActivityList');
      if (!list) return;

      list.style.display = 'flex';
      const now = new Date();
      const timeStr = ('0'+now.getHours()).slice(-2) + ':' + ('0'+now.getMinutes()).slice(-2) + ':' + ('0'+now.getSeconds()).slice(-2);
      const li = document.createElement('li');
      li.className = 'activity-log-item';
      li.innerHTML = '<span class="bullet-point" style="color: #156347; font-weight: bold;">&bull;</span><span>' + timeStr + ' - ' + msg + '</span>';
      if (list.firstChild) {
        list.insertBefore(li, list.firstChild);
      } else {
        list.appendChild(li);
      }

      // Batasi tepat 3 notifikasi transien terbaru agar log DB insiden tetap utuh
      while (list.children.length > 3) {
        list.removeChild(list.lastChild);
      }
    }

    function updateProbBarsFromConfidence(condition, confidencePct) {
      const mainPct = Math.round(Math.max(0, Math.min(100, Number(confidencePct) || 0)));
      const rem = Math.max(0, 100 - mainPct);
      if (condition === 'DAMAGED') {
        const s = Math.round(rem * 0.7);
        const n = rem - s;
        updateProbBars(n, s, mainPct);
      } else if (condition === 'SCORING') {
        const d = Math.round(rem * 0.4);
        const n = rem - d;
        updateProbBars(n, mainPct, d);
      } else {
        const s = Math.round(rem * 0.75);
        const d = rem - s;
        updateProbBars(mainPct, s, d);
      }
    }

    function updateProbBars(n, s, d) {
      const bn = document.getElementById('probNormalBar'), pn = document.getElementById('probNormalPct');
      const bs = document.getElementById('probScoringBar'), ps = document.getElementById('probScoringPct');
      const bd = document.getElementById('probDamagedBar'), pd = document.getElementById('probDamagedPct');
      if (bn && pn) { bn.style.width = n + '%'; pn.innerText = n + '%'; }
      if (bs && ps) { bs.style.width = s + '%'; ps.innerText = s + '%'; }
      if (bd && pd) { bd.style.width = d + '%'; pd.innerText = d + '%'; }
    }

    // Inisialisasi ikon Lucide
    if (typeof lucide !== 'undefined' && typeof lucide.createIcons === 'function') {
      lucide.createIcons();
    }

    // Eksekusi kilat saat pertama kali halaman dimuat
    fetchLiveTelemetryDashboard();
    // Polling kilat klasifikasi telemetri setiap 450ms (Snappy & Instant Response)
    setInterval(fetchLiveTelemetryDashboard, 450);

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
  </script>

  
</body>
</html>
