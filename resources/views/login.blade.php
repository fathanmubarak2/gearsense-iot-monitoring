<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0, viewport-fit=cover">
  <title>Login - Gearsense Monitoring</title>

          <!-- Font: General Sans (Fontshare CDN) -->
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://api.fontshare.com/v2/css?f[]=general-sans@400,500,600,700,800&display=swap" rel="stylesheet">
  
  <!-- Lucide Icons -->
  <script src="https://unpkg.com/lucide@latest"></script>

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
    }

    * {
      box-sizing: border-box;
      margin: 0;
      padding: 0;
      font-family: 'General Sans', -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, sans-serif;
    }

    body {
      background-color: #eef7f1;
      color: #1e293b;
      overflow-x: hidden;
      width: 100vw;
      height: 100vh;
      display: flex;
      -webkit-font-smoothing: antialiased;
      -moz-osx-font-smoothing: grayscale;
      font-family: 'General Sans', sans-serif;
    }

    .login-title, .brand-tagline {
      font-family: 'General Sans', sans-serif;
      font-weight: 700;
      letter-spacing: -0.015em;
    }

    /* SUB JUDUL LOGIN HARUS BOLD (font-weight: 700) */
    .login-subtitle {
      font-family: 'General Sans', sans-serif !important;
      font-weight: 700 !important;
      font-size: 15px;
      color: #ffffff;
      margin-bottom: 30px;
      letter-spacing: 0.2px;
    }

    .login-container {
      display: flex;
      width: 100%;
      height: 100vh;
      background-color: #eef7f1;
      position: relative;
    }

    /* ================= LEFT SIDE (BRANDING & MOTTO) ================= */
    .left-section {
      flex: 1.38; /* Sekitar 58% lebar layar persis perbandingan di screenshot */
      height: 100%;
      display: flex;
      flex-direction: column;
      align-items: center;
      justify-content: center;
      padding: 40px 48px;
      background-color: #eef7f1;
      background-image:
        radial-gradient(circle at 18% 18%, rgba(147, 229, 166, 0.30), transparent 45%),
        radial-gradient(circle at 85% 82%, rgba(21, 99, 71, 0.10), transparent 48%),
        linear-gradient(to right, rgba(21, 99, 71, 0.035) 1px, transparent 1px),
        linear-gradient(to bottom, rgba(21, 99, 71, 0.035) 1px, transparent 1px);
      background-size: 100% 100%, 100% 100%, 32px 32px, 32px 32px;
      position: relative;
      overflow: hidden;
    }

    .branding-box {
      display: flex;
      flex-direction: column;
      align-items: center;
      max-width: 560px;
      width: 100%;
      text-align: center;
      position: relative;
      z-index: 1;
    }

    .brand-pill {
      display: inline-flex;
      align-items: center;
      gap: 8px;
      background: #ffffff;
      border: 1px solid #cfe6d8;
      color: #156347;
      font-size: 11px;
      font-weight: 800;
      letter-spacing: 0.08em;
      text-transform: uppercase;
      padding: 6px 14px;
      border-radius: 999px;
      margin-bottom: 22px;
      box-shadow: 0 2px 10px rgba(18, 53, 40, 0.05);
    }

    .brand-pill-dot {
      width: 8px;
      height: 8px;
      border-radius: 50%;
      background: #22c55e;
      box-shadow: 0 0 8px rgba(34, 197, 94, 0.65);
    }

    .brand-logo {
      width: 340px;
      max-width: 85%;
      height: auto;
      object-fit: contain;
      margin-bottom: 18px;
    }

    .brand-tagline {
      font-size: 17.5px;
      font-weight: 600;
      color: #143328;
      line-height: 1.55;
      text-align: center;
      letter-spacing: -0.15px;
      margin-bottom: 28px;
    }

    .brand-highlights {
      display: grid;
      grid-template-columns: repeat(3, minmax(0, 1fr));
      gap: 12px;
      width: 100%;
      text-align: left;
    }

    .brand-highlight-card {
      background: rgba(255, 255, 255, 0.92);
      border: 1px solid #d7eadf;
      border-radius: 14px;
      padding: 14px 14px;
      box-shadow: 0 4px 14px rgba(18, 53, 40, 0.05);
      display: flex;
      flex-direction: column;
      gap: 8px;
      transition: transform 0.2s ease, box-shadow 0.2s ease;
    }

    .brand-highlight-card:hover {
      transform: translateY(-2px);
      box-shadow: 0 8px 20px rgba(18, 53, 40, 0.08);
    }

    .brand-highlight-icon {
      width: 32px;
      height: 32px;
      border-radius: 9px;
      background: #dff2e6;
      color: #156347;
      display: flex;
      align-items: center;
      justify-content: center;
    }

    .brand-highlight-title {
      font-size: 12.5px;
      font-weight: 800;
      color: #143328;
      line-height: 1.3;
    }

    .brand-highlight-desc {
      font-size: 11.5px;
      font-weight: 500;
      color: #52685d;
      line-height: 1.4;
    }

    /* ================= RIGHT SIDE (TEAL LOGIN CARD) ================= */
    .right-section {
      flex: 1; /* Sekitar 42% lebar layar */
      height: 100%;
      background-color: #123528;
      border-top-left-radius: 32px;
      border-bottom-left-radius: 32px;
      display: flex;
      align-items: center;
      justify-content: center;
      padding: 50px 70px;
      box-shadow: -8px 0 24px rgba(18, 53, 40, 0.15);
    }

    .login-form-wrapper {
      width: 100%;
      max-width: 440px;
      display: flex;
      flex-direction: column;
    }

    .login-title {
      font-size: 28px;
      font-weight: 800;
      color: #ffffff;
      margin-bottom: 6px;
      letter-spacing: -0.4px;
    }

    .login-subtitle {
      font-family: 'General Sans', sans-serif !important;
      font-weight: 700 !important;
      font-size: 15px;
      color: #d7eadf;
      margin-bottom: 30px;
      letter-spacing: 0.2px;
    }

    .login-form {
      display: flex;
      flex-direction: column;
    }

    /* INPUT CARD (WHITE / PALE MINT CONTAINER) */
    .input-card {
      background: #eef7f1;
      border-radius: 16px;
      padding: 12px 18px;
      display: flex;
      align-items: center;
      gap: 16px;
      margin-bottom: 18px;
      box-shadow: 0 0 0 0.5px rgba(0, 0, 0, 0.04) inset;
      transition: all 0.2s ease;
    }

    .input-card:focus-within {
      box-shadow: 0 0 0 1.5px #156347 inset, 0 4px 14px rgba(0, 0, 0, 0.08);
      background: #ffffff;
    }

    .input-icon-box {
      display: flex;
      align-items: center;
      justify-content: center;
      color: #123528;
      flex-shrink: 0;
    }

    .input-content {
      display: flex;
      flex-direction: column;
      flex-grow: 1;
      gap: 3px;
      overflow: hidden;
    }

    .input-label {
      font-size: 12.5px;
      font-weight: 700;
      color: #123528;
      letter-spacing: 0.2px;
      line-height: 1.2;
    }

    .input-divider {
      height: 1px;
      background: #cbd5e1;
      width: 100%;
      margin: 1px 0;
    }

    .input-field {
      border: none;
      background: transparent;
      outline: none;
      font-size: 14px;
      color: #0f172a;
      font-weight: 600;
      font-family: inherit;
      padding: 2px 0 0 0;
      width: 100%;
    }

    .input-field::placeholder {
      color: #64748b;
      font-weight: 500;
      font-size: 13.5px;
    }

    /* TOGGLE PASSWORD VISIBILITY BUTTON */
    .toggle-password-btn {
      background: none;
      border: none;
      cursor: pointer;
      color: #123528;
      display: flex;
      align-items: center;
      justify-content: center;
      padding: 4px;
      transition: transform 0.15s ease, color 0.15s ease;
      flex-shrink: 0;
    }

    .toggle-password-btn:hover {
      color: #156347;
      transform: scale(1.1);
    }

    /* OPTIONS ROW (INGAT SAYA & LUPA PASSWORD) */
    .options-row {
      display: flex;
      align-items: center;
      justify-content: space-between;
      margin-top: 4px;
      margin-bottom: 24px;
    }

    .remember-me-label {
      display: flex;
      align-items: center;
      gap: 10px;
      cursor: pointer;
      user-select: none;
      font-size: 14px;
      font-weight: 600;
      color: #ffffff;
    }

    /* Custom Checkbox */
    .remember-checkbox-input {
      display: none;
    }

    .custom-checkbox-box {
      width: 18px;
      height: 18px;
      background: #ffffff;
      border-radius: 5px;
      display: flex;
      align-items: center;
      justify-content: center;
      transition: all 0.2s ease;
      flex-shrink: 0;
    }

    .remember-checkbox-input:checked + .custom-checkbox-box {
      background: #156347;
    }

    .remember-checkbox-input:checked + .custom-checkbox-box::after {
      content: '';
      width: 5px;
      height: 9px;
      border: solid #ffffff;
      border-width: 0 2px 2px 0;
      transform: rotate(45deg);
      margin-bottom: 2px;
    }

    .forgot-password-link {
      color: #ffffff;
      font-size: 14px;
      font-weight: 600;
      text-decoration: none;
      transition: opacity 0.2s ease;
      cursor: pointer;
    }

    .forgot-password-link:hover {
      opacity: 0.85;
      text-decoration: underline;
    }

    /* TOMBOL MASUK */
    .submit-login-btn {
      width: 100%;
      height: 52px;
      background: #93e5a6;
      color: #123528;
      border-radius: 14px;
      font-size: 17px;
      font-weight: 700;
      display: flex;
      align-items: center;
      justify-content: center;
      gap: 10px;
      border: none;
      cursor: pointer;
      box-shadow: 0 4px 14px rgba(0, 0, 0, 0.16);
      transition: all 0.2s ease;
      margin-bottom: 18px;
    }

    .submit-login-btn:hover {
      background: #a8ecba;
      transform: translateY(-2px);
      box-shadow: 0 6px 18px rgba(0, 0, 0, 0.22);
    }

    .submit-login-btn:active {
      transform: translateY(0);
    }

    .arrow-icon {
      width: 20px;
      height: 20px;
      transition: transform 0.2s ease;
    }

    .submit-login-btn:hover .arrow-icon {
      transform: translateX(4px);
    }

    /* FOOTER NOTE */
    .admin-note-text {
      text-align: center;
      color: #ffffff;
      font-size: 12.5px;
      font-weight: 500;
      letter-spacing: 0.1px;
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

    .login-lang-wrap {
      position: fixed;
      top: 18px;
      right: 22px;
      z-index: 9997;
      display: flex;
      justify-content: center;
    }

    .login-lang-switcher {
      display: inline-flex;
      align-items: center;
      background: #123528;
      border: 1px solid rgba(147, 229, 166, 0.35);
      border-radius: 10px;
      padding: 3px;
      gap: 3px;
      box-shadow: 0 4px 14px rgba(18, 53, 40, 0.18);
    }

    .login-lang-btn {
      padding: 5px 12px;
      border-radius: 7px;
      font-size: 11.5px;
      font-weight: 800;
      letter-spacing: 0.4px;
      color: rgba(255, 255, 255, 0.82);
      text-decoration: none;
      transition: all 0.18s ease;
      display: inline-flex;
      align-items: center;
      justify-content: center;
      -webkit-tap-highlight-color: transparent;
    }

    .login-lang-btn:hover {
      color: #ffffff;
      background: rgba(255, 255, 255, 0.10);
    }

    .login-lang-btn.active {
      background: #93e5a6;
      color: #123528;
    }

    #mobileLoginBackdrop,
    .mobile-popup-close-btn {
      display: none;
    }

    /* RESPONSIVE MOBILE & TABLET LOGIN */
    @media (max-width: 960px) {
      html, body {
        width: 100% !important;
        height: auto !important;
        min-height: 100dvh !important;
        display: block !important;
        overflow-x: clip !important;
        overflow-y: auto !important;
        background-color: #eef7f1 !important;
        background-image:
          radial-gradient(circle at 18% 12%, rgba(147, 229, 166, 0.30), transparent 45%),
          radial-gradient(circle at 85% 88%, rgba(21, 99, 71, 0.10), transparent 48%),
          linear-gradient(to right, rgba(21, 99, 71, 0.035) 1px, transparent 1px),
          linear-gradient(to bottom, rgba(21, 99, 71, 0.035) 1px, transparent 1px) !important;
        background-size: 100% 100%, 100% 100%, 28px 28px, 28px 28px !important;
      }

      .login-container {
        flex-direction: column !important;
        justify-content: center !important;
        align-items: center !important;
        width: 100% !important;
        height: auto !important;
        min-height: 100dvh !important;
        padding: max(18px, env(safe-area-inset-top, 0px)) 14px max(22px, env(safe-area-inset-bottom, 0px)) 14px !important;
        gap: 14px !important;
        background: transparent !important;
      }

      .left-section {
        flex: none !important;
        width: 100% !important;
        height: auto !important;
        padding: 4px 2px !important;
        background: transparent !important;
      }

      .branding-box {
        max-width: 400px !important;
      }

      .brand-pill {
        display: inline-flex !important;
        font-size: 9px !important;
        padding: 4px 10px !important;
        margin-bottom: 10px !important;
        gap: 6px !important;
      }

      .brand-pill-dot {
        width: 6px !important;
        height: 6px !important;
      }

      .brand-logo {
        width: 148px !important;
        max-width: 44vw !important;
        margin-bottom: 8px !important;
      }

      .brand-tagline {
        font-size: 11.5px !important;
        line-height: 1.4 !important;
        margin-bottom: 12px !important;
        text-wrap: balance;
      }

      .brand-highlights {
        display: grid !important;
        grid-template-columns: repeat(3, minmax(0, 1fr)) !important;
        gap: 6px !important;
        margin-bottom: 2px !important;
      }

      .brand-highlight-card {
        padding: 8px 7px !important;
        border-radius: 10px !important;
        gap: 4px !important;
      }

      .brand-highlight-icon {
        width: 24px !important;
        height: 24px !important;
        border-radius: 6px !important;
      }

      .brand-highlight-icon svg {
        width: 13px !important;
        height: 13px !important;
      }

      .brand-highlight-title {
        font-size: 10px !important;
        line-height: 1.2 !important;
      }

      .brand-highlight-desc {
        font-size: 8.5px !important;
        line-height: 1.3 !important;
      }

      .brand-tagline br {
        display: none !important;
      }

      .right-section {
        flex: none !important;
        width: 100% !important;
        max-width: 400px !important;
        height: auto !important;
        border-radius: 20px !important;
        padding: 20px 18px !important;
        box-shadow: 0 12px 28px rgba(18, 53, 40, 0.20), 0 2px 8px rgba(15, 23, 42, 0.06) !important;
      }

      .login-form-wrapper {
        max-width: 100% !important;
      }

      .login-title {
        font-size: 17.5px !important;
        color: #ffffff !important;
        margin-bottom: 2px !important;
        line-height: 1.25 !important;
      }

      .login-subtitle {
        font-size: 12px !important;
        color: #d7eadf !important;
        margin-bottom: 14px !important;
      }

      .input-card {
        padding: 8px 12px !important;
        gap: 10px !important;
        border-radius: 12px !important;
        margin-bottom: 10px !important;
      }

      .input-icon-box svg {
        width: 18px !important;
        height: 18px !important;
      }

      .input-label {
        font-size: 11px !important;
      }

      .input-field {
        font-size: 14px !important;
      }

      .input-field::placeholder {
        font-size: 12.5px !important;
      }

      .options-row {
        flex-wrap: wrap !important;
        gap: 8px !important;
        margin-top: 2px !important;
        margin-bottom: 14px !important;
      }

      .remember-me-label,
      .forgot-password-link {
        font-size: 12px !important;
      }

      .custom-checkbox-box {
        width: 16px !important;
        height: 16px !important;
      }

      .submit-login-btn {
        height: 44px !important;
        font-size: 14.5px !important;
        border-radius: 12px !important;
        margin-bottom: 10px !important;
      }

      .admin-note-text {
        font-size: 11px !important;
        color: #d7eadf !important;
      }

      /* POPUP MODE SAAT FIELD USERNAME / PASSWORD DITEKAN DI MOBILE */
      #mobileLoginBackdrop {
        display: none;
        position: fixed;
        inset: 0;
        background: rgba(12, 36, 27, 0.58);
        backdrop-filter: blur(5px);
        -webkit-backdrop-filter: blur(5px);
        z-index: 9998;
      }

      body.mobile-login-popup-open {
        overflow: hidden !important;
      }

      body.mobile-login-popup-open #mobileLoginBackdrop {
        display: block;
      }

      body.mobile-login-popup-open .right-section {
        position: fixed !important;
        top: 50% !important;
        left: 50% !important;
        transform: translate(-50%, -50%) !important;
        width: calc(100vw - 24px) !important;
        max-width: 400px !important;
        max-height: calc(100dvh - 24px) !important;
        overflow-y: auto !important;
        z-index: 9999 !important;
        box-shadow: 0 24px 56px rgba(0, 0, 0, 0.45), 0 0 0 1px rgba(147, 229, 166, 0.25) inset !important;
        animation: mobilePopupIn 0.2s ease-out;
      }

      @keyframes mobilePopupIn {
        from { opacity: 0; transform: translate(-50%, -46%) scale(0.96); }
        to { opacity: 1; transform: translate(-50%, -50%) scale(1); }
      }

      .mobile-popup-close-btn {
        display: none;
      }

      .login-lang-wrap {
        position: relative !important;
        top: auto !important;
        right: auto !important;
        bottom: auto !important;
        left: auto !important;
        width: 100% !important;
        display: flex !important;
        justify-content: center !important;
        margin-top: 10px !important;
        z-index: 10 !important;
      }

      .login-lang-btn {
        padding: 7px 15px !important;
        font-size: 12px !important;
      }

      body.mobile-login-popup-open .mobile-popup-close-btn {
        display: inline-flex !important;
        position: absolute;
        top: 12px;
        right: 12px;
        width: 30px;
        height: 30px;
        border-radius: 999px;
        border: 1px solid rgba(255, 255, 255, 0.22);
        background: rgba(255, 255, 255, 0.12);
        color: #ffffff;
        align-items: center;
        justify-content: center;
        cursor: pointer;
        z-index: 2;
      }
    }

    @supports (-webkit-touch-callout: none) {
      @media (max-width: 960px) {
        .input-field {
          font-size: 16px !important;
        }
      }
    }
  </style>
</head>
<body>

  @php
    $activeLocale = app()->getLocale();
  @endphp

  <div id="mobileLoginBackdrop" onclick="closeMobileLoginPopup()"></div>

  <div class="login-container">
    
    <!-- LEFT SIDE: LOGO & TAGLINE -->
    <section class="left-section">
      <div class="branding-box">
        <div class="brand-pill">
          <span class="brand-pill-dot"></span>
          <span>{{ __('Industrial IoT • Edge Vibration Monitoring') }}</span>
        </div>

        <!-- Logo Bersih Gearsense Transparan -->
        <img src="{{ asset('assets/logo_teal_clean.png') }}" alt="Gearsense Logo" class="brand-logo" onerror="this.src='{{ asset('assets/logo.png') }}'">
        
        <!-- Tagline 3 Baris -->
        <p class="brand-tagline">
          {{ __('Pantau kondisi mesin secara real-time,') }}<br>
          {{ __('deteksi potensi kerusakan lebih awal,') }}<br>
          {{ __('dan tingkatkan efisiensi operasional') }}
        </p>

        <!-- 3 Highlight Cards -->
        <div class="brand-highlights">
          <div class="brand-highlight-card">
            <div class="brand-highlight-icon">
              <i data-lucide="cpu" style="width: 17px; height: 17px;"></i>
            </div>
            <div class="brand-highlight-title">ESP32 + ADXL345</div>
            <div class="brand-highlight-desc">{{ __('Akuisisi sinyal getaran 3-sumbu secara real-time.') }}</div>
          </div>
          <div class="brand-highlight-card">
            <div class="brand-highlight-icon">
              <i data-lucide="activity" style="width: 17px; height: 17px;"></i>
            </div>
            <div class="brand-highlight-title">Random Forest AI</div>
            <div class="brand-highlight-desc">{{ __('Klasifikasi kondisi Normal, Scoring, hingga Damaged.') }}</div>
          </div>
          <div class="brand-highlight-card">
            <div class="brand-highlight-icon">
              <i data-lucide="bell-ring" style="width: 17px; height: 17px;"></i>
            </div>
            <div class="brand-highlight-title">{{ __('Notifikasi Telegram') }}</div>
            <div class="brand-highlight-desc">{{ __('Peringatan dini otomatis saat anomali terdeteksi.') }}</div>
          </div>
        </div>
      </div>
    </section>

    <!-- RIGHT SIDE: TEAL LOGIN CARD -->
    <section class="right-section" id="loginCardSection" style="position: relative;">
      <button type="button" class="mobile-popup-close-btn" onclick="closeMobileLoginPopup()" aria-label="{{ __('Tutup popup login') }}">
        <i data-lucide="x" style="width: 16px; height: 16px;"></i>
      </button>
      <div class="login-form-wrapper">
        
        <!-- Title & Subtitle -->
        <h1 class="login-title">{{ __('Selamat datang di Gearsense') }}</h1>
        <p class="login-subtitle">{{ __('Masuk ke akun anda') }}</p>

        <!-- Form Login -->
        @if(session('error') || $errors->any())
          <div style="background: rgba(239, 68, 68, 0.2); border: 1px solid #ef4444; color: #fee2e2; padding: 10px 14px; border-radius: 10px; font-size: 13px; font-weight: 600; margin-bottom: 16px; display: flex; align-items: center; gap: 8px;">
            <i data-lucide="alert-circle" style="width: 18px; height: 18px; flex-shrink: 0; color: #fca5a5;"></i>
            <span>{{ session('error') ?: $errors->first() }}</span>
          </div>
        @endif

        <form class="login-form" id="loginForm" method="POST" action="/login">
          @csrf
          
          <!-- INPUT 1: USERNAME -->
          <div class="input-card">
            <div class="input-icon-box">
              <i data-lucide="user" style="width: 24px; height: 24px;"></i>
            </div>
            <div class="input-content">
              <label for="usernameInput" class="input-label">{{ __('Username') }}</label>
              <div class="input-divider"></div>
              <input 
                type="text" 
                id="usernameInput" name="username" 
                value="{{ old('username') }}"
                class="input-field" 
                placeholder="{{ __('Masukan username anda') }}" 
                required 
                autocomplete="username"
              >
            </div>
          </div>

          <!-- INPUT 2: PASSWORD -->
          <div class="input-card">
            <div class="input-icon-box">
              <i data-lucide="lock" style="width: 24px; height: 24px;"></i>
            </div>
            <div class="input-content">
              <label for="passwordInput" class="input-label">{{ __('Password') }}</label>
              <div class="input-divider"></div>
              <input 
                type="password" 
                id="passwordInput" name="password" 
                class="input-field" 
                placeholder="{{ __('Masukan password anda') }}" 
                required 
                autocomplete="current-password"
              >
            </div>
            <!-- Toggle Eye Visibility -->
            <button type="button" class="toggle-password-btn" id="togglePasswordBtn" title="{{ __('Lihat Kata Sandi') }}">
              <i data-lucide="eye" id="eyeIcon" style="width: 20px; height: 20px;"></i>
            </button>
          </div>

          <!-- OPTIONS: INGAT SAYA & LUPA PASSWORD -->
          <div class="options-row">
            <label class="remember-me-label">
              <input type="checkbox" id="rememberMe" class="remember-checkbox-input" checked>
              <span class="custom-checkbox-box"></span>
              <span>{{ __('Ingat saya') }}</span>
            </label>
            <a href="#" class="forgot-password-link" onclick="handleForgotPassword(event)">{{ __('Lupa password ?') }}</a>
          </div>

          <!-- SUBMIT BUTTON -->
          <button type="submit" class="submit-login-btn">
            <span>{{ __('Masuk') }}</span>
            <i data-lucide="arrow-right" class="arrow-icon"></i>
          </button>

          <!-- FOOTER NOTE -->
          <div class="admin-note-text">
            {{ __('Hubungi Admin jika lupa kata sandi') }}
          </div>

        </form>

      </div>
    </section>

    <div class="login-lang-wrap">
      <div class="login-lang-switcher" aria-label="{{ __('Pilih Bahasa') }}">
        <a href="{{ route('locale.switch', 'id') }}" class="login-lang-btn {{ $activeLocale === 'id' ? 'active' : '' }}">ID</a>
        <a href="{{ route('locale.switch', 'en') }}" class="login-lang-btn {{ $activeLocale === 'en' ? 'active' : '' }}">EN</a>
      </div>
    </div>

  </div>

  <script>
    // Inisialisasi ikon Lucide
    lucide.createIcons();

    // Toggle Password Visibility
    const togglePasswordBtn = document.getElementById('togglePasswordBtn');
    const passwordInput = document.getElementById('passwordInput');

    togglePasswordBtn.addEventListener('click', () => {
      const isPassword = passwordInput.getAttribute('type') === 'password';
      passwordInput.setAttribute('type', isPassword ? 'text' : 'password');

      // Ganti ikon eye / eye-off
      togglePasswordBtn.innerHTML = isPassword 
        ? '<i data-lucide="eye-off" style="width: 20px; height: 20px;"></i>' 
        : '<i data-lucide="eye" style="width: 20px; height: 20px;"></i>';
      lucide.createIcons();
    });

    // Simpan username ke localStorage saat submit form untuk backup
    document.getElementById('loginForm').addEventListener('submit', function() {
      const usernameVal = document.getElementById('usernameInput').value.trim();
      if (usernameVal) {
        localStorage.setItem('gearsense_user', usernameVal);
      }
    });

    // Handle Lupa Password
    function handleForgotPassword(e) {
      e.preventDefault();
      alert(@json(__('Silakan hubungi administrator lab atau dosen pembimbing untuk melakukan reset kata sandi akun Gearsense.')));
    }

    // Mobile Popup Login saat field username atau password ditekan
    const mobileLoginMq = window.matchMedia('(max-width: 960px)');
    const loginCardSection = document.getElementById('loginCardSection');
    const usernameInputEl = document.getElementById('usernameInput');

    function syncMobilePopupCenter() {
      if (!document.body.classList.contains('mobile-login-popup-open') || !loginCardSection) return;
      if (window.visualViewport) {
        const vv = window.visualViewport;
        const centerY = vv.offsetTop + (vv.height / 2);
        loginCardSection.style.setProperty('top', centerY + 'px', 'important');
        loginCardSection.style.setProperty('max-height', Math.max(260, vv.height - 20) + 'px', 'important');
      }
    }

    function openMobileLoginPopup() {
      if (!mobileLoginMq.matches) return;
      document.body.classList.add('mobile-login-popup-open');
      syncMobilePopupCenter();
    }

    function closeMobileLoginPopup() {
      document.body.classList.remove('mobile-login-popup-open');
      if (loginCardSection) {
        loginCardSection.style.removeProperty('top');
        loginCardSection.style.removeProperty('max-height');
      }
      if (document.activeElement && (document.activeElement === usernameInputEl || document.activeElement === passwordInput)) {
        document.activeElement.blur();
      }
    }

    if (usernameInputEl) {
      usernameInputEl.addEventListener('focus', openMobileLoginPopup);
    }
    if (passwordInput) {
      passwordInput.addEventListener('focus', openMobileLoginPopup);
    }

    if (window.visualViewport) {
      window.visualViewport.addEventListener('resize', syncMobilePopupCenter);
      window.visualViewport.addEventListener('scroll', syncMobilePopupCenter);
    }

    document.addEventListener('keydown', function(e) {
      if (e.key === 'Escape') closeMobileLoginPopup();
    });

    if (typeof mobileLoginMq.addEventListener === 'function') {
      mobileLoginMq.addEventListener('change', function(e) {
        if (!e.matches) closeMobileLoginPopup();
      });
    }
  </script>
</body>
</html>
