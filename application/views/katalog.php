<?php
if (!function_exists('melawai_esc')) {
  function melawai_esc($val) {
    return htmlspecialchars((string)$val, ENT_QUOTES, 'UTF-8');
  }
}

if (!function_exists('melawai_umkm_key')) {
  function melawai_umkm_key($jenis) {
    $s = strtolower(trim((string)$jenis));
    if (stripos($s, 'mikro') !== false) return 'mikro';
    if (stripos($s, 'kecil') !== false) return 'kecil';
    if (stripos($s, 'menengah') !== false) return 'menengah';
    if (stripos($s, 'korporasi') !== false || stripos($s, 'besar') !== false) return 'korporasi';
    return 'lainnya';
  }
}

$umkmMeta = [
  'mikro'     => ['label' => 'Mikro',       'color' => '#FF00FF', 'chipBg' => '#FDE8FD', 'chipText' => '#8A008A', 'chipBorder' => '#F5B5F5'],
  'kecil'     => ['label' => 'Kecil',       'color' => '#6E380B', 'chipBg' => '#F4EAE2', 'chipText' => '#5C2F09', 'chipBorder' => '#DFC6B2'],
  'menengah'  => ['label' => 'Menengah',    'color' => '#0B7A35', 'chipBg' => '#E3F3E9', 'chipText' => '#0A5E29', 'chipBorder' => '#B9DFC7'],
  'korporasi' => ['label' => 'Korporasi',   'color' => '#141414', 'chipBg' => '#EAEAEA', 'chipText' => '#141414', 'chipBorder' => '#C8C8C8'],
  'lainnya'   => ['label' => 'Belum Diisi', 'color' => '#64748B', 'chipBg' => '#EEF2F6', 'chipText' => '#475569', 'chipBorder' => '#CBD5E1'],
];

$list = (isset($kuliner_list) && is_array($kuliner_list)) ? $kuliner_list : [];
$counts = [
  'all'       => count($list),
  'mikro'     => 0,
  'kecil'     => 0,
  'menengah'  => 0,
  'korporasi' => 0,
];

foreach ($list as $row) {
  $k = melawai_umkm_key($row['jenis_umkm'] ?? '');
  if (isset($counts[$k])) $counts[$k]++;
}

$fotoBase = base_url('assets/foto/');
?>

<!-- Font Plus Jakarta Sans -->
<link rel="preconnect" href="https://fonts.googleapis.com">
<link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">

<style>
  :root {
    --blokm-green: #1F4E3D;
    --blokm-green-dark: #163A2D;
    --blokm-ink: #1E2623;
    --blokm-cream: #F8F5EE;
    --blokm-white: #FFFFFF;
    --blokm-amber: #C98A2E;
    --blokm-amber-soft: #FBF1DF;
    --blokm-sage: #E3EFE9;
    --blokm-border: #E2DBD0;
    --blokm-muted: #5C6661;
    --navbar-h: 57px;
  }

  html { scroll-behavior: smooth; }
  body {
    background-color: var(--blokm-cream);
    font-family: 'Plus Jakarta Sans', -apple-system, BlinkMacSystemFont, sans-serif;
    color: var(--blokm-ink);
  }
  body.katalog-modal-open { overflow: hidden; }

  /* === Navbar & Footer sama persis dengan halaman peta === */
  .main-header.navbar {
    position: fixed !important;
    top: 0; left: 0; right: 0;
    z-index: 1030;
    background-color: var(--blokm-ink) !important;
    border-bottom: 2px solid var(--blokm-green) !important;
  }
  .main-header .navbar-brand .brand-text {
    color: var(--blokm-cream) !important;
    font-weight: 700;
    letter-spacing: 0.3px;
  }
  .main-header .nav-link {
    color: rgba(248, 245, 238, 0.82) !important;
    font-weight: 500;
    font-size: 14px;
    transition: color 0.15s ease;
  }
  .main-header .nav-link:hover,
  .main-header .nav-link.active { color: #F2C97D !important; }
  .content-wrapper {
    padding-top: var(--navbar-h);
    background-color: var(--blokm-cream) !important;
    min-height: calc(100vh - 44px);
  }
  .main-footer {
    background-color: var(--blokm-ink) !important;
    color: rgba(248, 245, 238, 0.65) !important;
    border-top: 1px solid rgba(248, 245, 238, 0.1) !important;
    padding: 10px 24px !important;
    font-size: 12px;
  }
  .main-footer a { color: #F2C97D !important; }

  /* === Header Halaman Katalog === */
  .katalog-page {
    background:
      radial-gradient(circle at 90% 4%, rgba(201, 138, 46, 0.12), transparent 34%),
      radial-gradient(circle at 8% 12%, rgba(31, 78, 61, 0.08), transparent 36%),
      var(--blokm-cream);
    padding: 40px 32px 56px;
    font-family: 'Plus Jakarta Sans', -apple-system, BlinkMacSystemFont, sans-serif;
    color: var(--blokm-ink);
  }
  .katalog-container { max-width: 1320px; margin: 0 auto; }
  .katalog-header {
    display: flex;
    align-items: flex-end;
    justify-content: space-between;
    flex-wrap: wrap;
    gap: 18px 28px;
    margin-bottom: 28px;
    padding-bottom: 22px;
    border-bottom: 1px solid var(--blokm-border);
  }
  .katalog-eyebrow {
    display: inline-flex;
    align-items: center;
    gap: 8px;
    padding: 5px 13px;
    border-radius: 999px;
    background: rgba(31, 78, 61, 0.09);
    color: var(--blokm-green);
    font-size: 11.5px;
    font-weight: 700;
    letter-spacing: 0.45px;
    text-transform: uppercase;
    margin-bottom: 12px;
  }
  .katalog-eyebrow::before {
    content: '';
    width: 7px; height: 7px;
    border-radius: 50%;
    background: var(--blokm-amber);
  }
  .katalog-title {
    margin: 0 0 8px;
    font-size: clamp(28px, 3vw, 40px);
    font-weight: 800;
    line-height: 1.15;
    color: var(--blokm-green);
    letter-spacing: -0.5px;
  }
  .katalog-subtitle {
    margin: 0;
    font-size: 14.5px;
    line-height: 1.6;
    color: var(--blokm-muted);
    max-width: 62ch;
  }
  .katalog-map-link {
    display: inline-flex;
    align-items: center;
    gap: 8px;
    padding: 10px 18px;
    border-radius: 10px;
    background: var(--blokm-white);
    border: 1px solid var(--blokm-border);
    color: var(--blokm-green) !important;
    font-size: 13.5px;
    font-weight: 600;
    text-decoration: none !important;
    box-shadow: 0 4px 12px rgba(15, 24, 20, 0.06);
    transition: background-color 0.15s ease, transform 0.15s ease;
    white-space: nowrap;
  }
  .katalog-map-link:hover { background: var(--blokm-sage); transform: translateY(-1px); }

  /* === Toolbar Filter & Search === */
  .katalog-toolbar {
    display: flex;
    align-items: center;
    justify-content: space-between;
    flex-wrap: wrap;
    gap: 14px 20px;
    margin-bottom: 16px;
  }
  .katalog-filters { display: flex; flex-wrap: wrap; gap: 8px; }
  .katalog-filter-btn {
    display: inline-flex;
    align-items: center;
    gap: 7px;
    padding: 8px 14px;
    border-radius: 999px;
    border: 1px solid var(--blokm-border);
    background: var(--blokm-white);
    color: var(--blokm-ink);
    font-family: inherit;
    font-size: 13px;
    font-weight: 600;
    cursor: pointer;
    transition: all 0.15s ease;
    box-shadow: 0 2px 6px rgba(15, 24, 20, 0.04);
  }
  .katalog-filter-btn:hover { border-color: var(--blokm-green); color: var(--blokm-green); transform: translateY(-1px); }
  .katalog-filter-btn.active {
    background: var(--blokm-green);
    border-color: var(--blokm-green);
    color: var(--blokm-cream);
    box-shadow: 0 6px 14px rgba(31, 78, 61, 0.22);
  }
  .katalog-filter-dot {
    width: 9px; height: 9px;
    border-radius: 50%;
    flex-shrink: 0;
    border: 1.5px solid rgba(255, 255, 255, 0.75);
  }
  .katalog-filter-count {
    font-size: 11px;
    font-weight: 700;
    padding: 1px 7px;
    border-radius: 999px;
    background: rgba(31, 78, 61, 0.1);
    color: var(--blokm-green);
  }
  .katalog-filter-btn.active .katalog-filter-count {
    background: rgba(248, 245, 238, 0.2);
    color: var(--blokm-cream);
  }
  .katalog-search-wrap { position: relative; flex: 1 1 260px; max-width: 340px; }
  .katalog-search-icon {
    position: absolute; left: 12px; top: 50%;
    transform: translateY(-50%);
    color: var(--blokm-muted);
    pointer-events: none;
  }
  .katalog-search {
    width: 100%;
    padding: 9px 14px 9px 36px;
    border-radius: 10px;
    border: 1px solid var(--blokm-border);
    background: var(--blokm-white);
    color: var(--blokm-ink);
    font-family: inherit;
    font-size: 13px;
    outline: none;
    transition: border-color 0.15s ease, box-shadow 0.15s ease;
  }
  .katalog-search:focus { border-color: var(--blokm-green); box-shadow: 0 0 0 3px rgba(31, 78, 61, 0.12); }
  .katalog-status-line { font-size: 12.5px; color: var(--blokm-muted); margin: 0 0 18px; }
  .katalog-status-line strong { color: var(--blokm-green); }

  /* === Grid Kartu Katalog === */
  .katalog-grid {
    display: grid;
    grid-template-columns: repeat(3, minmax(0, 1fr));
    gap: 22px;
  }
  .katalog-card {
    display: flex;
    flex-direction: column;
    background: var(--blokm-white);
    border: 1px solid var(--blokm-border);
    border-radius: 16px;
    overflow: hidden;
    box-shadow: 0 6px 18px rgba(15, 24, 20, 0.07);
    transition: transform 0.2s ease, box-shadow 0.2s ease, border-color 0.2s ease;
  }
  .katalog-card:hover {
    transform: translateY(-4px);
    box-shadow: 0 14px 28px rgba(15, 24, 20, 0.13);
    border-color: #CFC6B7;
  }

  /* Hero Foto (klik membuka pop-up detail) */
  .katalog-hero-btn {
    position: relative;
    display: block;
    width: 100%;
    padding: 0;
    border: 0;
    aspect-ratio: 16 / 10;
    background: #EAE4D7;
    overflow: hidden;
    cursor: pointer;
    text-align: left;
  }
  .katalog-hero-btn img {
    width: 100%; height: 100%;
    object-fit: cover;
    object-position: center 28%;
    display: block;
    transition: transform 0.35s ease;
  }
  .katalog-hero-btn:hover img { transform: scale(1.05); }
  .katalog-hero-btn::after {
    content: "";
    position: absolute; inset: 0;
    background: linear-gradient(to top, rgba(20, 28, 24, 0.55), transparent 52%);
    pointer-events: none;
  }
  .katalog-badge-rating {
    position: absolute; top: 12px; left: 12px; z-index: 3;
    display: inline-flex; align-items: center; gap: 4px;
    padding: 3.5px 10px; border-radius: 999px;
    background: rgba(30, 38, 35, 0.84);
    color: #F5CE82; font-size: 11.5px; font-weight: 700;
    backdrop-filter: blur(4px);
  }
  .katalog-badge-no {
    position: absolute; top: 12px; right: 12px; z-index: 3;
    padding: 3px 9px; border-radius: 999px;
    background: rgba(248, 245, 238, 0.92);
    color: var(--blokm-ink); font-size: 11px; font-weight: 700;
    border: 1px solid rgba(30, 38, 35, 0.12);
  }
  .katalog-hero-hint {
    position: absolute; right: 12px; bottom: 10px; z-index: 3;
    display: inline-flex; align-items: center; gap: 5px;
    padding: 4px 10px; border-radius: 8px;
    background: rgba(30, 38, 35, 0.82);
    color: var(--blokm-cream); font-size: 11px; font-weight: 600;
    opacity: 0; transform: translateY(4px);
    transition: opacity 0.2s ease, transform 0.2s ease;
  }
  .katalog-hero-btn:hover .katalog-hero-hint,
  .katalog-hero-btn:focus-visible .katalog-hero-hint { opacity: 1; transform: translateY(0); }

  /* Isi Kartu */
  .katalog-body { display: flex; flex-direction: column; flex: 1; padding: 16px 18px 18px; }
  .katalog-eyebrow-item {
    font-size: 11px; font-weight: 700;
    text-transform: uppercase; letter-spacing: 0.55px;
    color: var(--blokm-green); margin: 0 0 4px;
  }
  .katalog-item-title { margin: 0 0 10px; font-size: 17px; font-weight: 700; line-height: 1.28; }
  .katalog-title-btn {
    padding: 0; border: 0; background: transparent;
    color: var(--blokm-ink); font: inherit; text-align: left;
    cursor: pointer; transition: color 0.15s ease;
  }
  .katalog-title-btn:hover { color: var(--blokm-green); text-decoration: underline; text-underline-offset: 3px; }

  .katalog-chips { display: flex; flex-wrap: wrap; gap: 6px; margin-bottom: 11px; }
  .katalog-chip {
    display: inline-flex; align-items: center; gap: 5px;
    padding: 3px 9px; border-radius: 6px;
    font-size: 11px; font-weight: 600; line-height: 1.3;
  }
  .katalog-chip-dot { width: 7px; height: 7px; border-radius: 50%; flex-shrink: 0; }
  .katalog-chip-halal { background: var(--blokm-sage); color: var(--blokm-green); border: 1px solid #C8DFD4; }
  .katalog-chip-warn { background: var(--blokm-amber-soft); color: #8C5B12; border: 1px solid #ECD3A4; }
  .katalog-chip-price { background: var(--blokm-cream); color: var(--blokm-ink); border: 1px solid var(--blokm-border); }

  /* Preview singkat deskripsi di kartu */
  .katalog-desc-preview {
    margin: 0 0 12px;
    font-size: 12.5px;
    line-height: 1.5;
    color: var(--blokm-muted);
    display: -webkit-box;
    -webkit-line-clamp: 2;
    line-clamp: 2;
    -webkit-box-orient: vertical;
    overflow: hidden;
  }

  .katalog-meta {
    display: flex; flex-direction: column; gap: 7px;
    padding-top: 12px; border-top: 1px solid var(--blokm-border);
    font-size: 12.5px; line-height: 1.48;
    color: var(--blokm-muted); margin-bottom: 16px;
  }
  .katalog-meta-row { display: flex; align-items: flex-start; gap: 8px; }
  .katalog-meta-icon { flex: 0 0 14px; margin-top: 3px; color: var(--blokm-green); }
  .katalog-meta-text strong { color: var(--blokm-ink); font-weight: 600; }

  /* Tombol Aksi Ganda di Bawah Kartu */
  .katalog-actions {
    margin-top: auto;
    display: grid;
    grid-template-columns: 1fr 1fr;
    gap: 8px;
  }
  .katalog-btn-detail,
  .katalog-btn-gmaps {
    display: inline-flex;
    align-items: center;
    justify-content: center;
    gap: 6px;
    padding: 9.5px 12px;
    border-radius: 10px;
    font-family: inherit;
    font-size: 12.5px;
    font-weight: 600;
    cursor: pointer;
    text-decoration: none !important;
    transition: background-color 0.15s ease, border-color 0.15s ease, transform 0.1s ease;
  }
  .katalog-btn-detail {
    background: var(--blokm-white);
    border: 1px solid var(--blokm-green);
    color: var(--blokm-green);
  }
  .katalog-btn-detail:hover { background: var(--blokm-sage); transform: translateY(-1px); }
  .katalog-btn-gmaps {
    background: var(--blokm-green);
    border: 1px solid var(--blokm-green);
    color: var(--blokm-cream) !important;
  }
  .katalog-btn-gmaps:hover { background: var(--blokm-green-dark); border-color: var(--blokm-green-dark); transform: translateY(-1px); }

  /* Empty State */
  .katalog-empty {
    display: none; text-align: center;
    padding: 52px 24px;
    background: var(--blokm-white);
    border: 1px dashed var(--blokm-border);
    border-radius: 16px;
    color: var(--blokm-muted);
  }
  .katalog-empty h3 { margin: 0 0 6px; font-size: 17px; font-weight: 700; color: var(--blokm-ink); }
  .katalog-empty p { margin: 0 0 16px; font-size: 13.5px; }
  .katalog-reset-btn {
    padding: 8px 18px; border-radius: 8px;
    border: 1px solid var(--blokm-green);
    background: transparent; color: var(--blokm-green);
    font-family: inherit; font-size: 13px; font-weight: 600;
    cursor: pointer; transition: all 0.15s ease;
  }
  .katalog-reset-btn:hover { background: var(--blokm-green); color: var(--blokm-cream); }

  /* === Modal Pop-up Detail Kuliner === */
  .katalog-modal {
    position: fixed;
    inset: 0;
    z-index: 1050;
    display: none;
    align-items: center;
    justify-content: center;
    padding: 20px;
    background: rgba(18, 25, 22, 0.62);
    backdrop-filter: blur(4px);
  }
  .katalog-modal.is-open { display: flex; }
  .katalog-modal-dialog {
    position: relative;
    width: 100%;
    max-width: 720px;
    max-height: 90vh;
    overflow-y: auto;
    background: var(--blokm-white);
    border-radius: 20px;
    border: 1px solid var(--blokm-border);
    box-shadow: 0 28px 60px rgba(10, 16, 13, 0.35);
    animation: katalogModalIn 0.2s ease-out;
  }
  @keyframes katalogModalIn {
    from { opacity: 0; transform: translateY(14px) scale(0.98); }
    to   { opacity: 1; transform: translateY(0) scale(1); }
  }
  .katalog-modal-close {
    position: absolute;
    top: 14px; right: 14px;
    z-index: 10;
    width: 36px; height: 36px;
    border-radius: 50%;
    border: 1px solid rgba(248, 245, 238, 0.35);
    background: rgba(30, 38, 35, 0.78);
    color: var(--blokm-cream);
    font-size: 20px;
    line-height: 1;
    display: inline-flex;
    align-items: center;
    justify-content: center;
    cursor: pointer;
    backdrop-filter: blur(4px);
    transition: background-color 0.15s ease, transform 0.15s ease;
  }
  .katalog-modal-close:hover { background: var(--blokm-ink); transform: scale(1.06); }
  .katalog-modal-hero {
    position: relative;
    width: 100%;
    aspect-ratio: 16 / 9;
    max-height: 310px;
    background: #EAE4D7;
    overflow: hidden;
  }
  .katalog-modal-hero img {
    width: 100%; height: 100%;
    object-fit: cover;
    object-position: center 28%;
    display: block;
  }
  .katalog-modal-hero::after {
    content: "";
    position: absolute; inset: 0;
    background: linear-gradient(to top, rgba(20, 28, 24, 0.5), transparent 55%);
    pointer-events: none;
  }
  .katalog-modal-hero-badges {
    position: absolute;
    left: 16px; bottom: 14px;
    z-index: 3;
    display: flex;
    gap: 8px;
    align-items: center;
  }
  .katalog-modal-rating {
    padding: 4px 11px; border-radius: 999px;
    background: rgba(30, 38, 35, 0.86);
    color: #F5CE82; font-size: 12px; font-weight: 700;
  }
  .katalog-modal-no {
    padding: 4px 10px; border-radius: 999px;
    background: rgba(248, 245, 238, 0.94);
    color: var(--blokm-ink); font-size: 11.5px; font-weight: 700;
  }
  .katalog-modal-body { padding: 22px 24px 24px; }
  .katalog-modal-eyebrow {
    font-size: 11.5px; font-weight: 700;
    text-transform: uppercase; letter-spacing: 0.6px;
    color: var(--blokm-green); margin: 0 0 5px;
  }
  .katalog-modal-title {
    margin: 0 0 12px;
    font-size: clamp(21px, 2.5vw, 26px);
    font-weight: 800;
    line-height: 1.2;
    color: var(--blokm-ink);
  }
  .katalog-modal-desc {
    margin: 0 0 18px;
    padding: 14px 16px;
    border-radius: 12px;
    background: var(--blokm-cream);
    border: 1px solid var(--blokm-border);
    font-size: 13.5px;
    line-height: 1.65;
    color: #2D3733;
  }
  .katalog-modal-section { margin-bottom: 16px; }
  .katalog-modal-label {
    margin: 0 0 8px;
    font-size: 11.5px;
    font-weight: 700;
    text-transform: uppercase;
    letter-spacing: 0.55px;
    color: var(--blokm-green);
  }
  .katalog-modal-taglist { display: flex; flex-wrap: wrap; gap: 7px; }
  .katalog-tag-menu {
    padding: 5px 11px; border-radius: 999px;
    background: var(--blokm-amber-soft);
    border: 1px solid #ECD3A4;
    color: #7D4F0C;
    font-size: 12px; font-weight: 600;
  }
  .katalog-tag-cocok {
    padding: 5px 11px; border-radius: 999px;
    background: var(--blokm-sage);
    border: 1px solid #C8DFD4;
    color: var(--blokm-green-dark);
    font-size: 12px; font-weight: 600;
  }
  .katalog-modal-info {
    display: grid;
    grid-template-columns: 1fr 1fr;
    gap: 10px 18px;
    padding: 14px 0 18px;
    margin-top: 14px;
    border-top: 1px solid var(--blokm-border);
    font-size: 12.5px;
    line-height: 1.5;
    color: var(--blokm-muted);
  }
  .katalog-info-item { display: flex; flex-direction: column; gap: 2px; }
  .katalog-info-item.full { grid-column: 1 / -1; }
  .katalog-info-key { font-size: 11px; font-weight: 700; text-transform: uppercase; letter-spacing: 0.4px; color: var(--blokm-green); }
  .katalog-info-val { color: var(--blokm-ink); font-weight: 500; font-variant-numeric: tabular-nums; }
  .katalog-modal-footer {
    display: flex;
    flex-wrap: wrap;
    gap: 10px;
    padding-top: 16px;
    border-top: 1px solid var(--blokm-border);
  }
  .katalog-modal-btn-primary,
  .katalog-modal-btn-secondary {
    flex: 1 1 180px;
    display: inline-flex;
    align-items: center;
    justify-content: center;
    gap: 8px;
    padding: 11px 16px;
    border-radius: 10px;
    font-size: 13px;
    font-weight: 600;
    text-decoration: none !important;
    transition: background-color 0.15s ease, transform 0.1s ease;
  }
  .katalog-modal-btn-primary {
    background: var(--blokm-green);
    color: var(--blokm-cream) !important;
  }
  .katalog-modal-btn-primary:hover { background: var(--blokm-green-dark); transform: translateY(-1px); }
  .katalog-modal-btn-secondary {
    background: var(--blokm-white);
    border: 1px solid var(--blokm-border);
    color: var(--blokm-ink) !important;
  }
  .katalog-modal-btn-secondary:hover { background: var(--blokm-cream); border-color: var(--blokm-green); color: var(--blokm-green) !important; }

  /* Responsive */
  @media (max-width: 991.98px) {
    .katalog-page { padding: 32px 20px 44px; }
    .katalog-grid { grid-template-columns: repeat(2, minmax(0, 1fr)); gap: 18px; }
  }
  @media (max-width: 600px) {
    .katalog-page { padding: 24px 16px 36px; }
    .katalog-grid { grid-template-columns: 1fr; }
    .katalog-search-wrap { max-width: 100%; }
    .katalog-modal { padding: 12px; }
    .katalog-modal-body { padding: 18px 16px 20px; }
    .katalog-modal-info { grid-template-columns: 1fr; }
  }
</style>

<section class="katalog-page">
  <div class="katalog-container">

    <!-- Header Halaman -->
    <div class="katalog-header">
      <div>
        <div class="katalog-eyebrow">Katalog Kuliner &bull; Melawai &amp; Blok M</div>
        <h1 class="katalog-title">Daftar Kuliner</h1>
        <p class="katalog-subtitle">
          Kumpulan <?= $counts['all'] ?> destinasi kuliner di Kelurahan Melawai dan Blok M berdasarkan data lengkap WebGIS. Klik foto, nama kuliner, atau tombol <strong>Detail</strong> untuk melihat profil lengkap, menu andalan, dan rekomendasi kunjungan.
        </p>
      </div>
      <a href="<?= base_url() ?>#peta-kuliner" class="katalog-map-link">
        <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><polygon points="1 6 1 22 8 18 16 22 23 18 23 2 16 6 8 2 1 6"/><line x1="8" y1="2" x2="8" y2="18"/><line x1="16" y1="6" x2="16" y2="22"/></svg>
        Lihat di Peta Interaktif
      </a>
    </div>

    <!-- Filter 4 Kategori + 1 All & Kolom Pencarian -->
    <div class="katalog-toolbar">
      <div class="katalog-filters" role="group" aria-label="Filter kategori kuliner">
        <button type="button" class="katalog-filter-btn active" data-filter="all">
          <span>All</span>
          <span class="katalog-filter-count"><?= $counts['all'] ?></span>
        </button>
        <?php foreach (['mikro', 'kecil', 'menengah', 'korporasi'] as $key): ?>
          <button type="button" class="katalog-filter-btn" data-filter="<?= $key ?>">
            <span class="katalog-filter-dot" style="background: <?= $umkmMeta[$key]['color'] ?>;"></span>
            <span><?= $umkmMeta[$key]['label'] ?></span>
            <span class="katalog-filter-count"><?= $counts[$key] ?></span>
          </button>
        <?php endforeach; ?>
      </div>

      <div class="katalog-search-wrap">
        <svg class="katalog-search-icon" width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"><circle cx="11" cy="11" r="8"/><line x1="21" y1="21" x2="16.65" y2="16.65"/></svg>
        <input type="search" id="katalogSearch" class="katalog-search" placeholder="Cari nama, menu, cocok untuk, atau alamat..." aria-label="Cari kuliner">
      </div>
    </div>

    <p class="katalog-status-line">
      Menampilkan <strong id="katalogShownCount"><?= $counts['all'] ?></strong> dari <?= $counts['all'] ?> kuliner
    </p>

    <!-- Grid Kartu Kuliner -->
    <div class="katalog-grid" id="katalogGrid">
      <?php foreach ($list as $item): ?>
        <?php
          $no         = (int)($item['no'] ?? 0);
          $nama       = $item['nama_kuliner'] ?? '-';
          $jenis      = $item['jenis_kuliner'] ?? 'Kuliner Melawai';
          $alamat     = $item['alamat'] ?? '-';
          $halal      = trim((string)($item['status_halal'] ?? ''));
          $isHalal    = (stripos($halal, 'halal') !== false && stripos($halal, 'belum') === false);
          $halalClass = $isHalal ? 'katalog-chip-halal' : 'katalog-chip-warn';
          $rating     = $item['rating'] ?? '';
          $jam        = $item['jam_operasional'] ?? '-';
          $hari       = $item['hari_operasional'] ?? '-';
          $layanan    = $item['jenis_layanan'] ?? '-';
          $kontak     = $item['kontak'] ?? 'Tidak tercantum';
          $harga      = $item['kisaran_harga'] ?? '';
          $lat        = $item['lat'] ?? '';
          $lng        = $item['lng'] ?? '';
          $foto       = $item['foto'] ?? '';
          $deskripsi  = $item['deskripsi'] ?? '';
          $menu       = $item['menu_andalan'] ?? '';
          $cocok      = $item['cocok_untuk'] ?? '';

          $umkmKey    = melawai_umkm_key($item['jenis_umkm'] ?? '');
          $cfg        = $umkmMeta[$umkmKey];

          $hasCoords  = ($lat !== '' && $lng !== '' && is_numeric($lat) && is_numeric($lng));
          $gmapsDir   = $hasCoords
            ? 'https://www.google.com/maps/dir/?api=1&destination=' . rawurlencode($lat . ',' . $lng)
            : 'https://www.google.com/maps/search/?api=1&query=' . rawurlencode($nama . ', ' . $alamat);

          $searchBlob = strtolower(implode(' ', [$nama, $jenis, $alamat, $layanan, $kontak, $cfg['label'], $harga, $halal, $deskripsi, $menu, $cocok]));
        ?>
        <article class="katalog-card" data-no="<?= $no ?>" data-category="<?= melawai_esc($umkmKey) ?>" data-search="<?= melawai_esc($searchBlob) ?>">
          <button type="button" class="katalog-hero-btn js-open-detail" data-no="<?= $no ?>" aria-label="Lihat detail <?= melawai_esc($nama) ?>">
            <?php if ($rating !== ''): ?>
              <span class="katalog-badge-rating">&#9733; <?= melawai_esc($rating) ?></span>
            <?php endif; ?>
            <?php if ($no > 0): ?>
              <span class="katalog-badge-no">#<?= str_pad((string)$no, 2, '0', STR_PAD_LEFT) ?></span>
            <?php endif; ?>
            <?php if ($foto !== ''): ?>
              <img src="<?= melawai_esc($fotoBase . $foto) ?>" alt="<?= melawai_esc($nama) ?>" loading="lazy" onerror="this.style.opacity='0'">
            <?php endif; ?>
            <span class="katalog-hero-hint">
              <svg width="11" height="11" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.3" stroke-linecap="round" stroke-linejoin="round"><circle cx="11" cy="11" r="8"/><line x1="21" y1="21" x2="16.65" y2="16.65"/><line x1="11" y1="8" x2="11" y2="14"/><line x1="8" y1="11" x2="14" y2="11"/></svg>
              Lihat Detail
            </span>
          </button>

          <div class="katalog-body">
            <p class="katalog-eyebrow-item"><?= melawai_esc($jenis) ?></p>
            <h3 class="katalog-item-title">
              <button type="button" class="katalog-title-btn js-open-detail" data-no="<?= $no ?>"><?= melawai_esc($nama) ?></button>
            </h3>

            <div class="katalog-chips">
              <span class="katalog-chip" style="background: <?= $cfg['chipBg'] ?>; color: <?= $cfg['chipText'] ?>; border: 1px solid <?= $cfg['chipBorder'] ?>;">
                <span class="katalog-chip-dot" style="background: <?= $cfg['color'] ?>;"></span>
                <?= melawai_esc($cfg['label']) ?>
              </span>
              <?php if ($halal !== ''): ?>
                <span class="katalog-chip <?= $halalClass ?>"><?= melawai_esc($halal) ?></span>
              <?php endif; ?>
              <?php if ($harga !== ''): ?>
                <span class="katalog-chip katalog-chip-price"><?= melawai_esc($harga) ?></span>
              <?php endif; ?>
            </div>

            <?php if ($deskripsi !== ''): ?>
              <p class="katalog-desc-preview"><?= melawai_esc($deskripsi) ?></p>
            <?php endif; ?>

            <div class="katalog-meta">
              <div class="katalog-meta-row">
                <svg class="katalog-meta-icon" width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M21 10c0 7-9 13-9 13S3 17 3 10a9 9 0 0 1 18 0z"/><circle cx="12" cy="10" r="3"/></svg>
                <span class="katalog-meta-text"><?= melawai_esc($alamat) ?></span>
              </div>
              <div class="katalog-meta-row">
                <svg class="katalog-meta-icon" width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="12" r="10"/><polyline points="12 6 12 12 16 14"/></svg>
                <span class="katalog-meta-text"><strong><?= melawai_esc($hari) ?></strong> &middot; <?= melawai_esc($jam) ?></span>
              </div>
            </div>

            <div class="katalog-actions">
              <button type="button" class="katalog-btn-detail js-open-detail" data-no="<?= $no ?>">
                <svg width="13" height="13" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="12" r="10"/><line x1="12" y1="16" x2="12" y2="12"/><line x1="12" y1="8" x2="12.01" y2="8"/></svg>
                Detail
              </button>
              <a href="<?= melawai_esc($gmapsDir) ?>" target="_blank" rel="noopener noreferrer" class="katalog-btn-gmaps">
                <svg width="13" height="13" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"><polygon points="3 11 22 2 13 21 11 13 3 11"/></svg>
                Google Maps
              </a>
            </div>
          </div>
        </article>
      <?php endforeach; ?>
    </div>

    <!-- Empty State -->
    <div class="katalog-empty" id="katalogEmpty">
      <h3>Tidak ada kuliner yang cocok</h3>
      <p>Coba ubah kategori atau hapus kata kunci pencarian untuk melihat seluruh daftar kuliner.</p>
      <button type="button" class="katalog-reset-btn" id="katalogResetBtn">Reset Filter</button>
    </div>

  </div>
</section>

<!-- Modal Pop-up Detail Kuliner -->
<div class="katalog-modal" id="katalogModal" role="dialog" aria-modal="true" aria-labelledby="kModalTitle" aria-hidden="true">
  <div class="katalog-modal-dialog" role="document">
    <button type="button" class="katalog-modal-close" id="kModalClose" aria-label="Tutup detail">&times;</button>

    <div class="katalog-modal-hero">
      <img id="kModalImg" src="" alt="">
      <div class="katalog-modal-hero-badges">
        <span class="katalog-modal-rating" id="kModalRating"></span>
        <span class="katalog-modal-no" id="kModalNo"></span>
      </div>
    </div>

    <div class="katalog-modal-body">
      <p class="katalog-modal-eyebrow" id="kModalJenis"></p>
      <h2 class="katalog-modal-title" id="kModalTitle"></h2>

      <div class="katalog-chips" id="kModalChips"></div>

      <p class="katalog-modal-desc" id="kModalDesc"></p>

      <div class="katalog-modal-section" id="kModalMenuWrap">
        <h3 class="katalog-modal-label">Menu Andalan</h3>
        <div class="katalog-modal-taglist" id="kModalMenu"></div>
      </div>

      <div class="katalog-modal-section" id="kModalCocokWrap">
        <h3 class="katalog-modal-label">Cocok Untuk</h3>
        <div class="katalog-modal-taglist" id="kModalCocok"></div>
      </div>

      <div class="katalog-modal-info">
        <div class="katalog-info-item full">
          <span class="katalog-info-key">Alamat</span>
          <span class="katalog-info-val" id="kModalAlamat"></span>
        </div>
        <div class="katalog-info-item">
          <span class="katalog-info-key">Hari &amp; Jam Operasional</span>
          <span class="katalog-info-val" id="kModalJam"></span>
        </div>
        <div class="katalog-info-item">
          <span class="katalog-info-key">Jenis Layanan</span>
          <span class="katalog-info-val" id="kModalLayanan"></span>
        </div>
        <div class="katalog-info-item">
          <span class="katalog-info-key">Kontak</span>
          <span class="katalog-info-val" id="kModalKontak"></span>
        </div>
        <div class="katalog-info-item">
          <span class="katalog-info-key">Koordinat</span>
          <span class="katalog-info-val" id="kModalCoords"></span>
        </div>
      </div>

      <div class="katalog-modal-footer">
        <a id="kModalDir" href="#" target="_blank" rel="noopener noreferrer" class="katalog-modal-btn-primary">
          <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"><polygon points="3 11 22 2 13 21 11 13 3 11"/></svg>
          Arahkan ke Google Maps
        </a>
        <a id="kModalPlace" href="#" target="_blank" rel="noopener noreferrer" class="katalog-modal-btn-secondary">
          <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M18 13v6a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2V8a2 2 0 0 1 2-2h6"/><polyline points="15 3 21 3 21 9"/><line x1="10" y1="14" x2="21" y2="3"/></svg>
          Buka Titik di Maps
        </a>
      </div>
    </div>
  </div>
</div>

<!-- Data JSON aman untuk modal pop-up -->
<script type="application/json" id="kulinerCatalogData"><?= json_encode($list, JSON_UNESCAPED_UNICODE | JSON_HEX_TAG | JSON_HEX_AMP | JSON_HEX_APOS | JSON_HEX_QUOT) ?></script>

<script>
  (function() {
    var fotoBase = <?= json_encode($fotoBase, JSON_UNESCAPED_SLASHES) ?>;
    var umkmMeta = <?= json_encode($umkmMeta, JSON_UNESCAPED_UNICODE) ?>;

    var rawDataEl = document.getElementById('kulinerCatalogData');
    var items = [];
    try { items = JSON.parse(rawDataEl.textContent || '[]'); } catch (e) { items = []; }

    var byNo = {};
    items.forEach(function(it) { byNo[String(it.no)] = it; });

    function getUmkmKey(jenis) {
      var s = String(jenis || '').trim().toLowerCase();
      if (s.indexOf('mikro') !== -1) return 'mikro';
      if (s.indexOf('kecil') !== -1) return 'kecil';
      if (s.indexOf('menengah') !== -1) return 'menengah';
      if (s.indexOf('korporasi') !== -1 || s.indexOf('besar') !== -1) return 'korporasi';
      return 'lainnya';
    }

    function splitOutsideParens(str) {
      var parts = [], buf = '', depth = 0;
      str = String(str || '');
      for (var i = 0; i < str.length; i++) {
        var ch = str[i];
        if (ch === '(') depth++;
        else if (ch === ')' && depth > 0) depth--;
        if (ch === ',' && depth === 0) {
          var t = buf.trim();
          if (t) parts.push(t);
          buf = '';
        } else {
          buf += ch;
        }
      }
      var last = buf.trim();
      if (last) parts.push(last);
      return parts;
    }

    function capFirst(s) {
      return s ? s.charAt(0).toUpperCase() + s.slice(1) : '';
    }

    // === Filter & Search ===
    var filterBtns = document.querySelectorAll('.katalog-filter-btn');
    var cards      = document.querySelectorAll('.katalog-card');
    var searchEl   = document.getElementById('katalogSearch');
    var countEl    = document.getElementById('katalogShownCount');
    var emptyEl    = document.getElementById('katalogEmpty');
    var resetBtn   = document.getElementById('katalogResetBtn');
    var activeCat  = 'all';

    function applyFilter() {
      var q = searchEl ? searchEl.value.trim().toLowerCase() : '';
      var visible = 0;
      cards.forEach(function(card) {
        var catMatch = (activeCat === 'all' || card.getAttribute('data-category') === activeCat);
        var txtMatch = (!q || card.getAttribute('data-search').indexOf(q) !== -1);
        var show = catMatch && txtMatch;
        card.style.display = show ? 'flex' : 'none';
        if (show) visible++;
      });
      if (countEl) countEl.textContent = visible;
      if (emptyEl) emptyEl.style.display = (visible === 0) ? 'block' : 'none';
    }

    filterBtns.forEach(function(btn) {
      btn.addEventListener('click', function() {
        filterBtns.forEach(function(b) { b.classList.remove('active'); });
        btn.classList.add('active');
        activeCat = btn.getAttribute('data-filter');
        applyFilter();
      });
    });
    if (searchEl) searchEl.addEventListener('input', applyFilter);
    if (resetBtn) {
      resetBtn.addEventListener('click', function() {
        activeCat = 'all';
        if (searchEl) searchEl.value = '';
        filterBtns.forEach(function(b) {
          b.classList.toggle('active', b.getAttribute('data-filter') === 'all');
        });
        applyFilter();
      });
    }

    // === Modal Pop-up ===
    var modal      = document.getElementById('katalogModal');
    var btnClose   = document.getElementById('kModalClose');
    var mImg       = document.getElementById('kModalImg');
    var mRating    = document.getElementById('kModalRating');
    var mNo        = document.getElementById('kModalNo');
    var mJenis     = document.getElementById('kModalJenis');
    var mTitle     = document.getElementById('kModalTitle');
    var mChips     = document.getElementById('kModalChips');
    var mDesc      = document.getElementById('kModalDesc');
    var mMenuWrap  = document.getElementById('kModalMenuWrap');
    var mMenu      = document.getElementById('kModalMenu');
    var mCocokWrap = document.getElementById('kModalCocokWrap');
    var mCocok     = document.getElementById('kModalCocok');
    var mAlamat    = document.getElementById('kModalAlamat');
    var mJam       = document.getElementById('kModalJam');
    var mLayanan   = document.getElementById('kModalLayanan');
    var mKontak    = document.getElementById('kModalKontak');
    var mCoords    = document.getElementById('kModalCoords');
    var mDir       = document.getElementById('kModalDir');
    var mPlace     = document.getElementById('kModalPlace');

    function renderTags(container, rawText, cls) {
      container.innerHTML = '';
      var arr = splitOutsideParens(rawText);
      arr.forEach(function(txt) {
        var span = document.createElement('span');
        span.className = cls;
        span.textContent = capFirst(txt);
        container.appendChild(span);
      });
      return arr.length > 0;
    }

    function openModal(noStr) {
      var item = byNo[String(noStr)];
      if (!item) return;

      var nama = item.nama_kuliner || '-';
      var key  = getUmkmKey(item.jenis_umkm);
      var cfg  = umkmMeta[key] || umkmMeta.lainnya;

      mImg.style.opacity = '1';
      mImg.src = item.foto ? (fotoBase + item.foto) : '';
      mImg.alt = nama;
      mImg.onerror = function() { this.style.opacity = '0'; };

      mRating.textContent = (item.rating !== undefined && item.rating !== '') ? ('\u2605 ' + item.rating) : '';
      mRating.style.display = mRating.textContent ? 'inline-block' : 'none';

      var num = parseInt(item.no, 10);
      mNo.textContent = num > 0 ? ('#' + (num < 10 ? '0' + num : num)) : '';
      mNo.style.display = mNo.textContent ? 'inline-block' : 'none';

      mJenis.textContent = item.jenis_kuliner || 'Kuliner Melawai';
      mTitle.textContent = nama;

      // Chips
      mChips.innerHTML = '';
      var chipUmkm = document.createElement('span');
      chipUmkm.className = 'katalog-chip';
      chipUmkm.style.background = cfg.chipBg;
      chipUmkm.style.color = cfg.chipText;
      chipUmkm.style.border = '1px solid ' + cfg.chipBorder;
      var dot = document.createElement('span');
      dot.className = 'katalog-chip-dot';
      dot.style.background = cfg.color;
      chipUmkm.appendChild(dot);
      chipUmkm.appendChild(document.createTextNode(cfg.label));
      mChips.appendChild(chipUmkm);

      if (item.status_halal) {
        var halalLow = String(item.status_halal).toLowerCase();
        var isHalal = (halalLow.indexOf('halal') !== -1 && halalLow.indexOf('belum') === -1);
        var chipH = document.createElement('span');
        chipH.className = 'katalog-chip ' + (isHalal ? 'katalog-chip-halal' : 'katalog-chip-warn');
        chipH.textContent = item.status_halal;
        mChips.appendChild(chipH);
      }

      if (item.kisaran_harga) {
        var chipP = document.createElement('span');
        chipP.className = 'katalog-chip katalog-chip-price';
        chipP.textContent = item.kisaran_harga;
        mChips.appendChild(chipP);
      }

      // Deskripsi, Menu Andalan, Cocok Untuk
      if (item.deskripsi && String(item.deskripsi).trim() !== '') {
        mDesc.textContent = item.deskripsi;
        mDesc.style.display = 'block';
      } else {
        mDesc.style.display = 'none';
      }

      mMenuWrap.style.display  = renderTags(mMenu,  item.menu_andalan, 'katalog-tag-menu')  ? 'block' : 'none';
      mCocokWrap.style.display = renderTags(mCocok, item.cocok_untuk,  'katalog-tag-cocok') ? 'block' : 'none';

      // Info grid
      mAlamat.textContent  = item.alamat || '-';
      mJam.textContent     = (item.hari_operasional || '-') + ' \u00b7 ' + (item.jam_operasional || '-');
      mLayanan.textContent = item.jenis_layanan || '-';
      mKontak.textContent  = item.kontak || 'Tidak tercantum';

      var latNum = parseFloat(item.lat);
      var lngNum = parseFloat(item.lng);
      var hasCoords = (!isNaN(latNum) && !isNaN(lngNum));
      mCoords.textContent = hasCoords ? (latNum.toFixed(6) + ', ' + lngNum.toFixed(6)) : '-';

      var placeUrl = hasCoords
        ? 'https://www.google.com/maps/search/?api=1&query=' + encodeURIComponent(item.lat + ',' + item.lng)
        : 'https://www.google.com/maps/search/?api=1&query=' + encodeURIComponent(nama + ', ' + (item.alamat || ''));
      var dirUrl = hasCoords
        ? 'https://www.google.com/maps/dir/?api=1&destination=' + encodeURIComponent(item.lat + ',' + item.lng)
        : placeUrl;

      mDir.href = dirUrl;
      mPlace.href = placeUrl;

      modal.classList.add('is-open');
      modal.setAttribute('aria-hidden', 'false');
      document.body.classList.add('katalog-modal-open');
    }

    function closeModal() {
      modal.classList.remove('is-open');
      modal.setAttribute('aria-hidden', 'true');
      document.body.classList.remove('katalog-modal-open');
    }

    document.querySelectorAll('.js-open-detail').forEach(function(el) {
      el.addEventListener('click', function() {
        openModal(el.getAttribute('data-no'));
      });
    });
    if (btnClose) btnClose.addEventListener('click', closeModal);
    modal.addEventListener('click', function(e) {
      if (e.target === modal) closeModal();
    });
    document.addEventListener('keydown', function(e) {
      if (e.key === 'Escape' && modal.classList.contains('is-open')) closeModal();
    });
  })();
</script>