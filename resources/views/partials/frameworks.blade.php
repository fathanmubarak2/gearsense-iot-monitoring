<!-- =========================================================================
     GEARSENSE - FRAMEWORK INTEGRATION: BOOTSTRAP 5 ONLY
     ========================================================================= -->

<!-- 1. BOOTSTRAP 5.3.3 (CSS & JS BUNDLE WITH POPPER.JS) -->
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-QWTKZyjpPEjISv5WaRU9OFeRpok6YctnYmDr5pNlyT2bRjXh0JMhjY6hW+ALEwIH" crossorigin="anonymous">
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js" integrity="sha384-YvpcrYf0tY3lHB60NNkmXc5s9fDVZLESaAA55NDzOxhy9GkcIdslK1eN7N6jIeHz" crossorigin="anonymous"></script>
<script src="https://unpkg.com/lucide@latest"></script>

<!-- 2. ISOLATION SHIELD & RESPONSIVE SYSTEM: Mendukung Desktop, Tablet, dan Ponsel -->
<style>
  :root {
    --target-size: 24px;
  }

  @media (pointer: coarse) {
    :root {
      --target-size: 44px;
    }
  }

  /* Menjaga kanvas fleksibel untuk seluruh ukuran layar (Desktop hingga Ponsel) */
  html, body {
    width: 100% !important;
    max-width: 100% !important;
    min-height: 100dvh !important;
    height: 100dvh !important;
    max-height: none !important;
    background-color: #ffffff !important;
    color: #1e293b !important;
    font-family: 'General Sans', -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, sans-serif !important;
    overflow-y: hidden !important;
    overflow-x: auto !important;
    overflow-wrap: break-word;
    margin: 0 !important;
    padding: 0 !important;
  }

  /* Khusus halaman login */
  body:has(.login-container) {
    width: 100% !important;
    min-height: 100dvh !important;
    height: auto !important;
    overflow-y: auto !important;
    overflow-x: auto !important;
    background-color: #f3fbfa !important;
  }

  .app-container {
    width: 100% !important;
    max-width: 100% !important;
    height: 100dvh !important;
    min-height: 100dvh !important;
  }

  .main-content {
    flex: 1 1 auto !important;
    min-width: 0 !important;
    width: 100% !important;
    height: 100dvh !important;
  }

  .telemetry-card,
  .info-card,
  .hero-card,
  .kpi-card,
  .chart-container-box {
    min-width: 0 !important;
  }

  img, video, canvas {
    max-inline-size: 100%;
  }

  :where(a, code) {
    overflow-wrap: anywhere;
  }

  a {
    text-decoration: none !important;
  }

  /* Imunitas warna link sidebar agar tetap putih murni & tidak diubah biru oleh Bootstrap reboot */
  .sidebar a,
  .sidebar a:hover,
  .sidebar a:focus,
  .sidebar a:visited,
  .sidebar a:active,
  .sidebar .nav-item,
  .sidebar .nav-item span,
  .sidebar .nav-item i,
  .sidebar .nav-item svg {
    color: #ffffff !important;
    text-decoration: none !important;
  }

  /* Menghilangkan efek biru pada active state Bootstrap button */
  .btn:focus, .btn:active {
    box-shadow: none !important;
  }

  /* ==================== BREAKPOINT: TABLET / LAPTOP KECIL (<= 1200px) ==================== */
  @media (max-width: 1200px) {
    .kpi-grid {
      grid-template-columns: repeat(2, minmax(0, 1fr)) !important;
      gap: 14px !important;
    }

    .guide-grid {
      grid-template-columns: repeat(2, minmax(0, 1fr)) !important;
    }

    .main-content {
      padding: 20px 24px 28px 28px !important;
    }
  }

  /* ==================== BREAKPOINT: PONSEL & TABLET PORTRAIT (<= 992px) ==================== */
  @media (max-width: 992px) {
    html {
      height: auto !important;
      min-height: 100dvh !important;
      overflow-y: auto !important;
      overflow-x: clip !important;
      scroll-padding-top: calc(58px + env(safe-area-inset-top, 0px)) !important;
    }

    body {
      height: auto !important;
      min-height: 100dvh !important;
      overflow-y: visible !important;
      overflow-x: clip !important;
    }

    .app-container {
      flex-direction: column !important;
      height: auto !important;
      max-height: none !important;
      overflow: visible !important;
      padding-top: calc(52px + env(safe-area-inset-top, 0px)) !important;
    }

    .main-content {
      display: flex !important;
      flex-direction: column !important;
      height: auto !important;
      max-height: none !important;
      overflow: visible !important;
      padding: 16px max(12px, env(safe-area-inset-right, 12px)) max(28px, env(safe-area-inset-bottom, 28px)) max(12px, env(safe-area-inset-left, 12px)) !important;
      gap: 18px !important;
    }

    .section-title {
      font-size: 10.5px !important;
      margin: 12px 0 -6px 0 !important;
      line-height: 1.35 !important;
      letter-spacing: 0.04em !important;
    }

    .topbar-pill-container {
      width: 100% !important;
      justify-content: flex-start !important;
      margin-bottom: 0 !important;
    }

    .topbar-pill {
      width: 100% !important;
      max-width: 100% !important;
      flex-wrap: wrap !important;
      border-radius: 12px !important;
      padding: 8px 12px !important;
      gap: 6px 10px !important;
      font-size: 11px !important;
    }

    .topbar-pill span,
    .topbar-pill strong {
      font-size: 11px !important;
    }

    .hero-card,
    .telemetry-card,
    .info-card,
    .clean-card {
      padding: 14px 14px !important;
      border-radius: 14px !important;
    }

    .hero-card {
      flex-wrap: wrap !important;
      gap: 10px !important;
    }

    .hero-header {
      font-size: 12px !important;
      line-height: 1.35 !important;
      margin-bottom: 6px !important;
      flex-wrap: wrap !important;
      gap: 6px !important;
    }

    .hero-header svg {
      width: 16px !important;
      height: 16px !important;
    }

    .hero-details-list {
      gap: 10px !important;
      padding-top: 12px !important;
    }

    .hero-details-row {
      flex-direction: row !important;
      flex-wrap: wrap !important;
      align-items: center !important;
      gap: 4px 8px !important;
      line-height: 1.4 !important;
    }

    .hero-details-row .label {
      width: auto !important;
      font-size: 11px !important;
    }

    .hero-details-row .value {
      font-size: 11px !important;
      line-height: 1.35 !important;
    }

    .bottom-two-cols,
    .grid-two-cols,
    .responsive-2col-grid {
      grid-template-columns: 1fr !important;
      gap: 16px !important;
    }

    /* 3-Card horizontal swipeable strip (Normal/Scoring/Damaged, Kriteria Klasifikasi, Panduan Telegram) */
    .responsive-3col-grid,
    .guide-grid {
      display: grid !important;
      grid-template-columns: none !important;
      grid-auto-flow: column !important;
      grid-auto-columns: minmax(168px, 56%) !important;
      overflow-x: auto !important;
      scroll-snap-type: x mandatory !important;
      -webkit-overflow-scrolling: touch !important;
      gap: 10px !important;
      margin: 4px 0 2px 0 !important;
      padding-bottom: 6px !important;
      scrollbar-width: thin !important;
    }

    .responsive-3col-grid > div,
    .guide-grid > div {
      scroll-snap-align: start !important;
      padding: 10px 11px !important;
      border-radius: 10px !important;
      gap: 7px !important;
    }

    .responsive-3col-grid [style*="font-size: 26px"],
    .responsive-3col-grid [style*="font-size: 20px"] {
      font-size: 13.5px !important;
      margin-bottom: 3px !important;
    }

    .responsive-3col-grid strong,
    .responsive-3col-grid [style*="font-size: 13.5px"] {
      font-size: 11.5px !important;
    }

    .responsive-3col-grid p,
    .responsive-3col-grid [style*="font-size: 13px"],
    .responsive-3col-grid [style*="font-size: 12.5px"],
    .responsive-3col-grid [style*="font-size: 12px"] {
      font-size: 10.5px !important;
      line-height: 1.35 !important;
      margin-bottom: 4px !important;
    }

    .responsive-3col-grid [style*="font-size: 11.5px"],
    .responsive-3col-grid [style*="font-size: 11px"] {
      font-size: 9.5px !important;
    }

    /* 4-KPI cards: 2x2 compact grid */
    .kpi-grid {
      grid-template-columns: repeat(2, minmax(0, 1fr)) !important;
      gap: 10px !important;
    }

    /* 3-KPI cards (WL_z, Peak-to-Peak Z, WL_y): 3 columns horizontal side-by-side */
    .kpi-grid.kpi-grid-3,
    .kpi-grid:has(> .kpi-card:nth-child(3):last-child) {
      grid-template-columns: repeat(3, minmax(0, 1fr)) !important;
      gap: 8px !important;
    }

    .kpi-card {
      padding: 9px 10px !important;
      border-radius: 11px !important;
    }

    .kpi-grid-3 .kpi-card,
    .kpi-grid:has(> .kpi-card:nth-child(3):last-child) .kpi-card {
      padding: 8px 6px !important;
      align-items: center !important;
      text-align: center !important;
    }

    .kpi-header {
      font-size: 10px !important;
      margin-bottom: 2px !important;
      gap: 4px !important;
    }

    .kpi-header svg {
      width: 12px !important;
      height: 12px !important;
    }

    .kpi-grid-3 .kpi-header,
    .kpi-grid:has(> .kpi-card:nth-child(3):last-child) .kpi-header {
      font-size: 9px !important;
      gap: 3px !important;
    }

    .kpi-value {
      font-size: clamp(13px, 3.6vw, 17px) !important;
      margin-bottom: 2px !important;
    }

    .kpi-grid-3 .kpi-value,
    .kpi-grid:has(> .kpi-card:nth-child(3):last-child) .kpi-value {
      font-size: clamp(12px, 3.2vw, 15px) !important;
    }

    .kpi-footer {
      font-size: 9.5px !important;
      line-height: 1.2 !important;
    }

    .kpi-grid-3 .kpi-footer,
    .kpi-grid:has(> .kpi-card:nth-child(3):last-child) .kpi-footer {
      font-size: 8.5px !important;
    }

    .chart-container-box {
      height: 150px !important;
    }

    .telemetry-title,
    .info-card-header,
    .clean-card-title {
      font-size: 11.5px !important;
      margin-bottom: 8px !important;
      padding-bottom: 6px !important;
    }

    .telemetry-footer-bar {
      flex-wrap: wrap !important;
      gap: 4px 8px !important;
      font-size: 10.5px !important;
      margin-top: 8px !important;
      padding-top: 8px !important;
    }

    .telemetry-header-bar {
      flex-wrap: wrap !important;
      gap: 6px !important;
      margin-bottom: 8px !important;
    }

    #liveClassMainBadge {
      padding: 7px 12px !important;
      font-size: 12.5px !important;
      border-radius: 10px !important;
    }

    .status-banner {
      flex-direction: column !important;
      align-items: flex-start !important;
      padding: 12px !important;
      gap: 10px !important;
      border-radius: 12px !important;
      margin-bottom: 12px !important;
    }

    .status-banner-icon {
      width: 34px !important;
      height: 34px !important;
      border-radius: 9px !important;
    }

    .status-banner-text h4 {
      font-size: 12.5px !important;
    }

    .status-banner-text p {
      font-size: 11px !important;
    }

    .activity-log-item {
      padding: 7px 10px !important;
      font-size: 11px !important;
      gap: 6px !important;
    }

    table th,
    table td {
      padding: 7px 9px !important;
      font-size: 11px !important;
    }

    .form-label {
      font-size: 12px !important;
    }

    .form-input {
      height: 38px !important;
      font-size: 12.5px !important;
    }

    .btn-primary-gs,
    .btn-outline-gs {
      padding: 8px 14px !important;
      font-size: 12px !important;
    }
  }

  /* ==================== BREAKPOINT: PONSEL KECIL (<= 640px) ==================== */
  @media (max-width: 640px) {
    .topbar-pill .separator {
      display: none !important;
    }

    .topbar-pill .item {
      width: auto !important;
      justify-content: flex-start;
      flex-wrap: wrap;
      gap: 4px !important;
    }

    .condition-badges-row {
      flex-wrap: wrap !important;
      gap: 6px !important;
      margin-bottom: 8px !important;
    }

    .status-badge {
      font-size: 10.5px !important;
      padding: 4px 9px !important;
    }

    .btn-action {
      padding: 4px 8px !important;
      font-size: 10.5px !important;
    }

    #espSearchInput,
    #userSearchInput,
    #tableSearchInput {
      width: 100% !important;
      max-width: 100% !important;
    }

    .modal-box {
      width: calc(100vw - 20px) !important;
      max-width: calc(100vw - 20px) !important;
      max-height: 90dvh !important;
      overflow-y: auto !important;
      border-radius: 14px !important;
    }

    .modal-body,
    .modal-header,
    .modal-footer {
      padding: 12px 14px !important;
    }

    .modal-footer {
      flex-wrap: wrap !important;
    }

    .toast-container {
      left: 10px !important;
      right: 10px !important;
      bottom: 12px !important;
    }

    .toast {
      min-width: 0 !important;
      width: 100% !important;
      padding: 10px 14px !important;
      font-size: 11.5px !important;
    }

    .prob-row {
      gap: 8px !important;
    }

    .prob-label {
      width: 58px !important;
      font-size: 11px !important;
    }

    .prob-pct {
      font-size: 11px !important;
    }
  }

  /* Mencegah auto-zoom di iOS Safari saat tap input/select tanpa membesarkan teks di Android */
  @supports (-webkit-touch-callout: none) {
    @media (max-width: 992px) {
      input:not([type="checkbox"], [type="radio"]),
      select,
      textarea {
        font-size: 16px !important;
      }
    }
  }

  @media (pointer: coarse) {
    :where(button, select, input:not([type="checkbox"], [type="radio"])) {
      min-height: 36px;
    }
  }
</style>
