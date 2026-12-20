<!-- =========================================================================
     GEARSENSE - FRAMEWORK INTEGRATION: BOOTSTRAP 5 ONLY
     ========================================================================= -->

<!-- 0. SITE ICON / FAVICON & SOCIAL PREVIEW (GOOGLE SEARCH, BROWSER TAB, SHARE) -->
<link rel="icon" href="{{ asset('favicon.ico') }}" sizes="48x48">
<link rel="icon" type="image/png" sizes="192x192" href="{{ asset('assets/favicon-192.png') }}">
<link rel="apple-touch-icon" href="{{ asset('assets/favicon-192.png') }}">
<meta name="theme-color" content="#123528">
<meta property="og:type" content="website">
<meta property="og:site_name" content="Gearsense Monitoring">
<meta property="og:title" content="Gearsense - IoT Vibration Monitoring">
<meta property="og:description" content="Real-time conveyor gear vibration monitoring & AI condition classification.">
<meta property="og:image" content="{{ asset('assets/logo_teal_clean.png') }}">
<meta name="twitter:card" content="summary">
<meta name="twitter:image" content="{{ asset('assets/logo_teal_clean.png') }}">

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
    background-color: #eef7f1 !important;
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
      font-size: clamp(8px, 2.2vw, 9px) !important;
      line-height: 1.2 !important;
      text-align: center !important;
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

<script>
  window.GS_LOCALE = @json(app()->getLocale());
  (function() {
    const locale = window.GS_LOCALE || 'id';
    const dict = {!! file_exists(resource_path('lang/' . app()->getLocale() . '.json')) ? file_get_contents(resource_path('lang/' . app()->getLocale() . '.json')) : '{}' !!};
    const skipTags = new Set(['SCRIPT', 'STYLE', 'CODE', 'PRE', 'TEXTAREA', 'NOSCRIPT']);

    const lowerDict = {};
    for (const [k, v] of Object.entries(dict)) {
      lowerDict[k.toLowerCase()] = v;
    }

    function translateText(raw) {
      if (!raw) return raw;
      const trimmed = raw.trim();
      if (!trimmed) return raw;
      const normalized = trimmed.replace(/\s+/g, ' ');
      if (Object.prototype.hasOwnProperty.call(dict, normalized)) {
        return raw.replace(trimmed, dict[normalized]);
      }
      const lower = normalized.toLowerCase();
      if (Object.prototype.hasOwnProperty.call(lowerDict, lower)) {
        return raw.replace(trimmed, lowerDict[lower]);
      }

      let replaced = normalized;
      if (locale === 'en') {
        replaced = normalized
          .replace(/^(\d+)j\s*:\s*(\d+)m\s*:\s*(\d+)d$/i, '$1h : $2m : $3s')
          .replace(/^(\d+)\s+Unit$/i, '$1 Units')
          .replace(/^(\d+)\s+Aktif$/i, '$1 Active')
          .replace(/^1\s+Akun$/i, '1 Account')
          .replace(/^(\d+)\s+Akun$/i, '$1 Accounts')
          .replace(/^([\d.,]+%)\s+Aktif$/i, '$1 Active')
          .replace(/^([\d.,]+)\s+Data$/i, '$1 Records')
          .replace(/^([\d.,]+)\s+Data Normal$/i, '$1 Normal Records')
          .replace(/^([\d.,]+)\s+Data Ditemukan$/i, '$1 Records Found')
          .replace(/^([\d.,]+)\s+Telemetri\s*&\s*([\d.,]+)\s+Insiden\s+Ditemukan$/i, '$1 Telemetry & $2 Incidents Found')
          .replace(/^([\d.,]+)\s+Kejadian$/i, '$1 Events')
          .replace(/^([\d.,]+)\s+Sampel$/i, '$1 Samples')
          .replace(/^([\d.,]+)\s+Terkikis\s*•\s*([\d.,]+)\s+Rusak$/i, '$1 Scoring • $2 Damaged')
          .replace(/^●\s*Terkikis:/i, '● Scoring:')
          .replace(/^●\s*Rusak:/i, '● Damaged:')
          .replace(/^(\d+)\s+Insiden$/i, '$1 Incidents')
          .replace(/^(\d+)\s+Pengguna$/i, '$1 Users')
          .replace(/^\/\s*(\d+)\s+akun$/i, '/ $1 accounts')
          .replace(/^Semua Status\s*\(([\d.,]+)\)$/i, 'All Statuses ($1)')
          .replace(/^●\s*RUSAK\s*\(([^)]+)\)$/i, '● DAMAGED ($1)')
          .replace(/^●\s*TERKIKIS\s*\(([^)]+)\)$/i, '● SCORING ($1)')
          .replace(/^RUSAK\s*\(([^)]+)\)$/i, 'DAMAGED ($1)')
          .replace(/^TERKIKIS\s*\(([^)]+)\)$/i, 'SCORING ($1)')
          .replace(/^Halaman\s+(\d+)\s+dari\s+(\d+)$/i, 'Page $1 of $2')
          .replace(/^Halaman\s+(\d+)$/i, 'Page $1')
          .replace(/^Heartbeat:\s*([\d.,]+s)\s+lalu$/i, 'Heartbeat: $1 ago')
          .replace(/^Menampilkan\s+(\d+)\s+perangkat$/i, 'Showing $1 devices')
          .replace(/Real-Time\s*•\s*Baru Saja\s*WIB/i, 'Real-Time • Just Now WIB')
          .replace(/Sistem Gearsense aktif\s*•\s*Transmisi beroperasi optimal tanpa insiden/i, 'Gearsense system active • Transmission operating optimally with no incidents')
          .replace(/^([A-Za-z0-9_-]+)\s+Aktif$/i, '$1 Active')
          .replace(/^✓\s*Ditangani oleh\s+(.+?)\s+pada\s+(.+)$/i, '✓ Handled by $1 on $2')
          .replace(/Peringatan keausan \/ erosi permukaan roda gigi terdeteksi\.?\s*Lakukan pembersihan debris.*/i, 'Gear surface wear / erosion warning detected. Clean debris and re-lubricate...')
          .replace(/Peringatan keausan roda gigi terdeteksi\.?\s*Lakukan pembersihan debris.*/i, 'Gear wear warning detected. Clean debris and re-lubricate...')
          .replace(/Peringatan kerusakan parah roda gigi!?\s*Hentikan konveyor segera.*/i, 'Severe gear damage alert! Stop conveyor immediately...')
          .replace(/^Pesan uji coba berhasil terkirim ke\s+(.+)!$/i, 'Test message successfully sent to $1!')
          .replace(/^Mengirim pesan tes ke\s+(.+?)\.\.\.$/i, 'Sending test message to $1...')
          .replace(/^Apakah Anda yakin ingin menghapus kontak "(.+)"\?$/i, 'Are you sure you want to delete contact "$1"?')
          .replace(/^Kontak "(.+)" berhasil dihapus\.$/i, 'Contact "$1" deleted successfully.')
          .replace(/^Penerima notifikasi\s+(.+?)\s+berhasil didaftarkan\.$/i, 'Notification recipient $1 registered successfully.')
          .replace(/^Penerima notifikasi\s+(.+?)\s+berhasil dihapus dari sistem\.$/i, 'Notification recipient $1 deleted from system.')
          .replace(/^Status penerima\s+(.+?)\s+berhasil\s+(.+)$/i, 'Recipient status for $1 successfully updated ($2)')
          .replace(/^Gagal kirim ke\s+(.+?):\s*(.+)$/i, 'Failed to send to $1: $2')
          .replace(/^Gagal menghubungi Telegram API(?:\s+Gateway)?:\s*(.+)$/i, 'Failed to contact Telegram API: $1')
          .replace(/^Terlalu banyak percobaan login gagal\. Silakan coba lagi dalam (\d+) detik\.$/i, 'Too many failed login attempts. Please try again in $1 seconds.')
          .replace(/^Akun\s+(.+?)\s+berstatus Nonaktif\. Hubungi Administrator\.$/i, 'Account $1 is Inactive. Contact Administrator.')
          .replace(/^Node ESP32\s+(.+?)\s+berhasil ditambahkan.*$/i, 'ESP32 node $1 added successfully.')
          .replace(/^Konfigurasi node\s+(.+?)\s+berhasil diperbarui.*$/i, 'Node $1 configuration updated successfully.')
          .replace(/^Node ESP32\s+(.+?)\s+berhasil dihapus dari sistem\.?$/i, 'ESP32 node $1 removed from system.')
          .replace(/^(\d+)\s+perangkat ESP32 berhasil dihapus.*$/i, '$1 ESP32 device(s) deleted successfully.')
          .replace(/^Kata sandi untuk\s+(.+?)\s+berhasil diatur ulang di database\.$/i, 'Password for $1 has been reset successfully.')
          .replace(/^Akun\s+(.+?)\s+berhasil dihapus dari sistem\.$/i, 'Account $1 has been deleted from the system.')
          .replace(/^Kesalahan server:\s*(.+)$/i, 'Server error: $1')
          .replace(/^Gagal menghubungi server:\s*(.+)$/i, 'Failed to connect to server: $1')
          .replace(/^Sukses:\s*(.+)$/i, 'Success: $1')
          .replace(/^Gagal:\s*(.+)$/i, 'Failed: $1')
          .replace(/^Token tersimpan \((.+?)\)\s*—\s*isi hanya untuk mengganti$/i, 'Saved token ($1) — fill only to replace')
          .replace(/^Contoh:\s*(.+)$/i, 'Example: $1')
          .replace(/^Detail Rekaman Telemetri:\s*(.+)$/i, 'Telemetry Record Details: $1')
          .replace(/^•\s*Waktu:\s*(.+)$/i, '• Time: $1')
          .replace(/^•\s*Node Sensor:\s*(.+)$/i, '• Sensor Node: $1')
          .replace(/^•\s*Hasil Diagnosis AI \(Random Forest\):\s*(.+)$/i, '• AI Diagnosis Result (Random Forest): $1')
          .replace(/^•\s*Node ESP32:\s*SEMUA NODE ESP32$/i, '• ESP32 Node: ALL ESP32 NODES')
          .replace(/^•\s*Node ESP32:\s*(.+)$/i, '• ESP32 Node: $1')
          .replace(/^•\s*Cakupan Waktu:\s*SEMUA TANGGAL$/i, '• Time Range: ALL DATES')
          .replace(/^•\s*Cakupan Waktu:\s*(.+?)\s+s\/d\s+(.+)$/i, '• Time Range: $1 to $2')
          .replace(/^•\s*Cakupan Waktu:\s*(.+)$/i, '• Time Range: $1')
          .replace(/^•\s*Kategori Kondisi:\s*SEMUA JENIS DATA$/i, '• Condition Category: ALL DATA TYPES')
          .replace(/^•\s*Kategori Kondisi:\s*(.+)$/i, '• Condition Category: $1')
          .replace(/^•\s*Sumber Data:\s*Database Riil MySQL Gearsense$/i, '• Data Source: Gearsense MySQL Real Database')
          .replace(/\bMei\b/g, 'May')
          .replace(/\bAgu\b/g, 'Aug')
          .replace(/\bOkt\b/g, 'Oct')
          .replace(/\bDes\b/g, 'Dec');
      } else {
        replaced = normalized
          .replace(/^(\d+)\s+OPEN$/i, '$1 TERBUKA')
          .replace(/Real-Time\s*•/i, 'Waktu Nyata •')
          .replace(/^Heartbeat:\s*([\d.,]+s)\s+lalu$/i, 'Sinyal: $1 lalu')
          .replace(/^Heartbeat:\s*Terputus$/i, 'Sinyal: Terputus');
      }

      if (replaced !== normalized) {
        return raw.replace(trimmed, replaced);
      }
      return raw;
    }

    // Bungkus alert() dan confirm() agar dialog native browser ikut terjemah
    const nativeAlert = window.alert.bind(window);
    window.alert = function(msg) {
      if (typeof msg === 'string') {
        msg = msg.split('\n').map(translateText).join('\n');
      }
      return nativeAlert(msg);
    };

    const nativeConfirm = window.confirm.bind(window);
    window.confirm = function(msg) {
      if (typeof msg === 'string') {
        msg = msg.split('\n').map(translateText).join('\n');
      }
      return nativeConfirm(msg);
    };

    function translateNode(root) {
      if (!root) return;
      if (root.nodeType === Node.TEXT_NODE) {
        const parent = root.parentElement;
        if (!parent || skipTags.has(parent.tagName) || parent.closest('[data-no-translate]')) return;
        const nextVal = translateText(root.nodeValue);
        if (nextVal !== root.nodeValue) root.nodeValue = nextVal;
        return;
      }
      if (root.nodeType !== Node.ELEMENT_NODE) return;
      if (skipTags.has(root.tagName) || root.hasAttribute('data-no-translate')) return;

      if (root.hasAttribute('placeholder')) {
        const ph = root.getAttribute('placeholder');
        const nextPh = translateText(ph);
        if (nextPh !== ph) root.setAttribute('placeholder', nextPh);
      }
      if (root.hasAttribute('title')) {
        const tt = root.getAttribute('title');
        const nextTt = translateText(tt);
        if (nextTt !== tt) root.setAttribute('title', nextTt);
      }
      if (root.hasAttribute('data-label')) {
        const dl = root.getAttribute('data-label');
        const nextDl = translateText(dl);
        if (nextDl !== dl) root.setAttribute('data-label', nextDl);
      }
      if (root.hasAttribute('data-tooltip')) {
        const dt = root.getAttribute('data-tooltip');
        const nextDt = translateText(dt);
        if (nextDt !== dt) root.setAttribute('data-tooltip', nextDt);
      }

      for (let i = 0; i < root.childNodes.length; i++) {
        translateNode(root.childNodes[i]);
      }
    }

    function restoreScrollAfterLangSwitch() {
      try {
        const raw = sessionStorage.getItem('gs_restore_scroll');
        if (!raw) return;
        sessionStorage.removeItem('gs_restore_scroll');
        const saved = JSON.parse(raw);
        if (!saved || saved.path !== window.location.pathname) return;

        const applyScroll = () => {
          const mc = document.querySelector('.main-content');
          if (mc && typeof saved.mainTop === 'number' && saved.mainTop > 0) {
            mc.scrollTop = saved.mainTop;
          }
          if (typeof saved.winY === 'number' && saved.winY > 0) {
            window.scrollTo(0, saved.winY);
          }
        };

        applyScroll();
        requestAnimationFrame(applyScroll);
        setTimeout(applyScroll, 60);
      } catch (e) {}
    }

    document.addEventListener('click', function(e) {
      const langLink = e.target && e.target.closest ? e.target.closest('.gs-lang-btn, .login-lang-btn') : null;
      if (!langLink) return;
      try {
        const mc = document.querySelector('.main-content');
        sessionStorage.setItem('gs_restore_scroll', JSON.stringify({
          path: window.location.pathname,
          mainTop: mc ? mc.scrollTop : 0,
          winY: window.scrollY || window.pageYOffset || 0
        }));
      } catch (err) {}
    }, true);

    function initTranslator() {
      if (document.title) {
        const nextTitle = translateText(document.title);
        if (nextTitle !== document.title) document.title = nextTitle;
      }
      translateNode(document.body);
      restoreScrollAfterLangSwitch();
      const observer = new MutationObserver((mutations) => {
        for (const m of mutations) {
          if (m.type === 'characterData') {
            translateNode(m.target);
          } else if (m.type === 'childList') {
            m.addedNodes.forEach((n) => translateNode(n));
          }
        }
      });
      observer.observe(document.body, { childList: true, subtree: true, characterData: true });
    }

    if (document.readyState === 'loading') {
      document.addEventListener('DOMContentLoaded', initTranslator);
    } else {
      initTranslator();
    }
  })();
</script>
