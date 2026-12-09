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
      overflow-x: visible !important;
      scroll-padding-top: calc(70px + env(safe-area-inset-top, 0px)) !important;
    }

    body {
      height: auto !important;
      min-height: 100dvh !important;
      overflow: visible !important;
    }

    .app-container {
      flex-direction: column !important;
      height: auto !important;
      max-height: none !important;
      overflow: visible !important;
      padding-top: calc(62px + env(safe-area-inset-top, 0px)) !important;
    }

    .main-content {
      height: auto !important;
      max-height: none !important;
      overflow: visible !important;
      padding: 12px 12px 24px 12px !important;
      gap: 10px !important;
    }

    .section-title {
      font-size: 11.5px !important;
      margin-bottom: 4px !important;
      line-height: 1.3 !important;
    }

    .topbar-pill-container {
      width: 100% !important;
      justify-content: flex-start !important;
      margin-bottom: 2px !important;
    }

    .topbar-pill {
      width: 100% !important;
      max-width: 100% !important;
      flex-wrap: wrap !important;
      border-radius: 12px !important;
      padding: 8px 12px !important;
      gap: 6px 10px !important;
      font-size: 11.5px !important;
    }

    .hero-card,
    .telemetry-card,
    .info-card {
      padding: 12px 14px !important;
      border-radius: 12px !important;
    }

    .hero-card {
      flex-wrap: wrap !important;
      gap: 6px !important;
    }

    .hero-header {
      font-size: 13px !important;
      line-height: 1.3 !important;
      margin-bottom: 6px !important;
      flex-wrap: wrap !important;
    }

    .hero-details-list {
      gap: 6px !important;
      padding-top: 8px !important;
    }

    .hero-details-row {
      flex-direction: column !important;
      align-items: flex-start !important;
      gap: 1px !important;
    }

    .hero-details-row .label {
      width: auto !important;
      font-size: 11.5px !important;
    }

    .hero-details-row .value {
      font-size: 12px !important;
      line-height: 1.35 !important;
    }

    .bottom-two-cols,
    .grid-two-cols,
    .guide-grid,
    .responsive-3col-grid,
    .responsive-2col-grid {
      grid-template-columns: 1fr !important;
      gap: 10px !important;
    }

    .responsive-3col-grid {
      margin: 10px 0 !important;
    }

    .responsive-3col-grid > div {
      padding: 12px 14px !important;
      border-radius: 12px !important;
    }

    .responsive-3col-grid [style*="font-size: 26px"] {
      font-size: 16px !important;
      margin-bottom: 4px !important;
    }

    .responsive-3col-grid [style*="font-size: 13px"] {
      font-size: 11.5px !important;
      line-height: 1.35 !important;
      margin-bottom: 6px !important;
    }

    .kpi-grid {
      grid-template-columns: repeat(2, minmax(0, 1fr)) !important;
      gap: 10px !important;
    }

    .kpi-card {
      padding: 10px 12px !important;
      border-radius: 12px !important;
    }

    .kpi-header {
      font-size: 11px !important;
      margin-bottom: 3px !important;
      gap: 4px !important;
    }

    .kpi-value {
      font-size: clamp(15px, 4.2vw, 20px) !important;
      margin-bottom: 3px !important;
    }

    .kpi-footer {
      font-size: 10.5px !important;
      line-height: 1.25 !important;
    }

    .chart-container-box {
      height: 165px !important;
    }

    .info-card-header {
      font-size: 12.5px !important;
      margin-bottom: 10px !important;
      padding-bottom: 8px !important;
    }

    .telemetry-footer-bar {
      flex-wrap: wrap !important;
      gap: 4px 10px !important;
      font-size: 11px !important;
      margin-top: 8px !important;
      padding-top: 8px !important;
    }

    .telemetry-header-bar {
      gap: 8px !important;
      margin-bottom: 10px !important;
    }

    .activity-log-item {
      padding: 8px 10px !important;
      font-size: 11.5px !important;
      gap: 8px !important;
    }

    table th,
    table td {
      padding: 8px 10px !important;
      font-size: 11.5px !important;
    }
  }

  /* ==================== BREAKPOINT: PONSEL KECIL (<= 640px) ==================== */
  @media (max-width: 640px) {
    .kpi-grid {
      grid-template-columns: repeat(2, minmax(0, 1fr)) !important;
      gap: 8px !important;
    }

    .kpi-card {
      padding: 9px 10px !important;
      align-items: flex-start !important;
      text-align: left !important;
    }

    .topbar-pill .separator {
      display: none !important;
    }

    .topbar-pill .item {
      width: auto !important;
      justify-content: flex-start;
      flex-wrap: wrap;
      gap: 5px !important;
    }

    .condition-badges-row {
      flex-wrap: wrap !important;
      gap: 6px !important;
      margin-bottom: 10px !important;
    }

    .status-badge {
      font-size: 11.5px !important;
      padding: 5px 10px !important;
    }

    .btn-action {
      padding: 4px 8px !important;
      font-size: 11px !important;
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
      font-size: 12px !important;
    }

    .prob-row {
      gap: 8px !important;
    }

    .prob-label {
      width: 62px !important;
      font-size: 11.5px !important;
    }
  }

  @media (pointer: coarse) {
    :where(button, select, input:not([type="checkbox"], [type="radio"])) {
      min-height: 36px;
    }
  }
</style>
