<!-- Font Plus Jakarta Sans (ditambah weight 800 untuk heading) -->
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

  html {
    scroll-behavior: smooth;
    overflow-x: clip;
  }

  body {
    overflow-x: clip;
    background-color: var(--blokm-cream);
  }

  body, .leaflet-container {
    font-family: 'Plus Jakarta Sans', -apple-system, BlinkMacSystemFont, sans-serif;
  }

  /* === Navbar & Layout AdminLTE === */
  .main-header.navbar {
    position: fixed !important;
    top: 0;
    left: 0;
    right: 0;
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
  .main-header .nav-link:hover {
    color: #F2C97D !important;
  }

  .content-wrapper {
    padding-top: var(--navbar-h);
    background-color: var(--blokm-cream) !important;
  }

  .main-footer {
    background-color: var(--blokm-ink) !important;
    color: rgba(248, 245, 238, 0.65) !important;
    border-top: 1px solid rgba(248, 245, 238, 0.1) !important;
    padding: 10px 24px !important;
    font-size: 12px;
  }
  .main-footer a {
    color: #F2C97D !important;
  }

  .map-wrapper {
    width: 100%;
    background-color: var(--blokm-cream);
  }

  /* === Section Home / About Me === */
  .melawai-about-section {
    background:
      radial-gradient(circle at 88% 18%, rgba(201, 138, 46, 0.14), transparent 38%),
      radial-gradient(circle at 10% 88%, rgba(31, 78, 61, 0.08), transparent 42%),
      var(--blokm-cream);
    border-bottom: 1px solid var(--blokm-border);
    padding: 48px 48px 52px;
    color: var(--blokm-ink);
  }
  .melawai-about-inner {
    max-width: 1320px;
    margin: 0 auto;
    display: grid;
    grid-template-columns: minmax(0, 1.15fr) minmax(0, 0.85fr);
    gap: 48px;
    align-items: center;
  }
  .melawai-eyebrow {
    display: inline-flex;
    align-items: center;
    gap: 8px;
    padding: 6px 14px;
    border-radius: 999px;
    background: rgba(31, 78, 61, 0.09);
    color: var(--blokm-green);
    font-size: 11.5px;
    font-weight: 700;
    letter-spacing: 0.45px;
    text-transform: uppercase;
    margin-bottom: 14px;
  }
  .melawai-eyebrow::before {
    content: '';
    width: 7px;
    height: 7px;
    border-radius: 50%;
    background: var(--blokm-amber);
  }
  .melawai-about-title {
    font-size: clamp(28px, 3vw, 40px);
    font-weight: 800;
    line-height: 1.16;
    color: var(--blokm-green);
    margin: 0 0 18px;
    letter-spacing: -0.5px;
  }
  .melawai-about-title span {
    color: var(--blokm-amber);
  }
  .melawai-about-copy p {
    font-size: 14.5px;
    line-height: 1.72;
    color: #2E3834;
    margin: 0 0 14px;
    max-width: 66ch;
  }
  .melawai-about-copy p:last-of-type {
    margin-bottom: 0;
  }
  .melawai-stats-row {
    display: flex;
    flex-wrap: wrap;
    gap: 12px;
    margin: 24px 0 24px;
  }
  .melawai-stat-chip {
    background: var(--blokm-white);
    border: 1px solid var(--blokm-border);
    border-radius: 12px;
    padding: 10px 16px;
    display: flex;
    flex-direction: column;
    min-width: 122px;
    box-shadow: 0 4px 12px rgba(15, 24, 20, 0.05);
  }
  .melawai-stat-chip strong {
    font-size: 17px;
    font-weight: 800;
    color: var(--blokm-green);
    line-height: 1.2;
  }
  .melawai-stat-chip small {
    font-size: 11.5px;
    color: var(--blokm-muted);
    margin-top: 2px;
  }
  .melawai-cta-btn {
    display: inline-flex;
    align-items: center;
    gap: 8px;
    padding: 11px 22px;
    border-radius: 10px;
    background: var(--blokm-green);
    color: var(--blokm-cream) !important;
    font-size: 14px;
    font-weight: 600;
    text-decoration: none !important;
    transition: transform 0.2s ease, background-color 0.2s ease, box-shadow 0.2s ease;
    box-shadow: 0 6px 16px rgba(31, 78, 61, 0.22);
  }
  .melawai-cta-btn:hover {
    background: var(--blokm-green-dark);
    transform: translateY(-2px);
    box-shadow: 0 10px 22px rgba(31, 78, 61, 0.28);
  }

  /* Kolase 2 Foto Bertingkat (1.jpeg & 3.jpeg) */
  .melawai-photo-collage {
    position: relative;
    min-height: 410px;
    width: 100%;
  }
  .melawai-photo-card {
    position: relative;
    border-radius: 18px;
    overflow: hidden;
    border: 4px solid var(--blokm-white);
    box-shadow: 0 16px 34px rgba(15, 24, 20, 0.16);
    background: #EAE4D7;
    margin: 0;
  }
  .melawai-photo-card img {
    width: 100%;
    height: 100%;
    object-fit: cover;
    display: block;
    transition: transform 0.4s ease;
  }
  .melawai-photo-card:hover img {
    transform: scale(1.04);
  }
  .melawai-photo-card.photo-main {
    width: 78%;
    aspect-ratio: 4 / 3;
    z-index: 1;
  }
  .melawai-photo-card.photo-accent {
    position: absolute;
    width: 64%;
    aspect-ratio: 4 / 3;
    right: 0;
    bottom: 6px;
    z-index: 2;
    border-color: var(--blokm-cream);
    box-shadow: 0 18px 36px rgba(15, 24, 20, 0.22);
  }
  .melawai-photo-caption {
    position: absolute;
    left: 0;
    right: 0;
    bottom: 0;
    padding: 28px 14px 10px;
    background: linear-gradient(to top, rgba(16, 24, 20, 0.84), transparent);
    color: var(--blokm-cream);
    display: flex;
    justify-content: space-between;
    align-items: center;
    gap: 8px;
    font-size: 12px;
    font-weight: 600;
  }
  .melawai-photo-caption .badge-rating {
    background: var(--blokm-amber);
    color: var(--blokm-white);
    padding: 2px 8px;
    border-radius: 999px;
    font-size: 11px;
    font-weight: 700;
    white-space: nowrap;
  }

  /* === Section Peta (Kartu Terpadu + Margin Kiri-Kanan untuk Scroll) === */
  #peta-kuliner {
    scroll-margin-top: var(--navbar-h);
    background: var(--blokm-cream);
    padding: 20px 48px 32px; /* atas | kiri-kanan (area scroll) | bawah */
  }
  .melawai-map-card {
    max-width: 1320px;
    margin: 0 auto;
    border-radius: 16px;
    overflow: hidden;
    border: 1px solid var(--blokm-border);
    background: var(--blokm-white);
    box-shadow: 0 12px 32px rgba(15, 24, 20, 0.14);
  }
  .melawai-map-heading {
    display: flex;
    align-items: center;
    justify-content: space-between;
    flex-wrap: wrap;
    gap: 6px 16px;
    padding: 13px 20px;
    background: var(--blokm-green);
    color: var(--blokm-cream);
    border-bottom: 1px solid rgba(248, 245, 238, 0.14);
  }
  .melawai-map-heading h2 {
    font-size: 16px;
    font-weight: 700;
    margin: 0;
    letter-spacing: -0.1px;
  }
  .melawai-map-heading .melawai-map-hint {
    font-size: 12px;
    color: rgba(248, 245, 238, 0.88);
    display: inline-flex;
    align-items: center;
    gap: 6px;
  }
  .melawai-map-heading .hint-dot {
    width: 7px;
    height: 7px;
    border-radius: 50%;
    background: #F2C97D;
    flex-shrink: 0;
  }

  /* #map sekarang full 100% di DALAM .melawai-map-card (anti overflow) */
  #map {
    position: relative;
    width: 100%;
    height: calc(100vh - 160px);
    min-height: 460px;
    max-height: 760px;
    color: var(--blokm-ink);
  }

  /* === Kontrol Peta Selaras Tema Blok M === */
  .leaflet-bar {
    border: 1px solid var(--blokm-border) !important;
    border-radius: 10px !important;
    overflow: hidden;
    box-shadow: 0 3px 10px rgba(30, 38, 35, 0.18) !important;
  }
  .leaflet-bar a {
    background-color: var(--blokm-cream) !important;
    color: var(--blokm-ink) !important;
    border-bottom-color: var(--blokm-border) !important;
  }
  .leaflet-bar a:hover {
    background-color: var(--blokm-sage) !important;
    color: var(--blokm-green) !important;
  }

  .leaflet-control-layers {
    background: rgba(248, 245, 238, 0.96) !important;
    border: 1px solid var(--blokm-border) !important;
    border-radius: 12px !important;
    box-shadow: 0 6px 18px rgba(15, 24, 20, 0.22) !important;
    color: var(--blokm-ink) !important;
  }
  .leaflet-control-layers-expanded {
    padding: 10px 12px !important;
    max-height: 360px;
    overflow-y: auto;
    font-size: 12.5px;
    line-height: 1.5;
  }
  .leaflet-control-layers-group-name {
    color: var(--blokm-green);
    font-weight: 700;
    margin-top: 6px;
  }

  .leaflet-control-minimap {
    border: 2px solid var(--blokm-cream) !important;
    border-radius: 10px !important;
    box-shadow: 0 6px 16px rgba(15, 24, 20, 0.28) !important;
    overflow: hidden;
  }

  .leaflet-control-coordinates {
    background: rgba(248, 245, 238, 0.94) !important;
    color: var(--blokm-ink) !important;
    border: 1px solid var(--blokm-border) !important;
    border-radius: 8px !important;
    padding: 3px 9px !important;
    font-size: 11px !important;
    font-weight: 500;
    box-shadow: 0 2px 8px rgba(0, 0, 0, 0.16);
  }
  .leaflet-control-scale-line {
    background: rgba(248, 245, 238, 0.92) !important;
    border-color: var(--blokm-ink) !important;
    color: var(--blokm-ink) !important;
    font-weight: 600;
    font-size: 10px;
  }
  .compass-control img {
    width: 80px;
    opacity: 0.9;
    filter: drop-shadow(0 2px 6px rgba(0, 0, 0, 0.35));
  }

  /* === Custom Popup Kartu Kuliner Blok M === */
  .kuliner-popup .leaflet-popup-content-wrapper {
    padding: 0;
    background: var(--blokm-cream);
    border-radius: 14px;
    overflow: hidden;
    border: 1px solid var(--blokm-border);
    box-shadow: 0 12px 28px rgba(15, 24, 20, 0.32);
  }
  .kuliner-popup .leaflet-popup-tip {
    background: var(--blokm-cream);
  }
  .kuliner-popup .leaflet-popup-content {
    margin: 0;
    width: 296px !important;
    line-height: 1.42;
  }
  .kuliner-popup a.leaflet-popup-close-button {
    display: flex;
    align-items: center;
    justify-content: center;
    top: 10px;
    right: 10px;
    width: 26px;
    height: 26px;
    padding: 0;
    border-radius: 50%;
    background: rgba(30, 38, 35, 0.72);
    color: var(--blokm-cream) !important;
    font-size: 16px;
    font-weight: 500;
    backdrop-filter: blur(4px);
    transition: background 0.15s ease;
    z-index: 5;
  }
  .kuliner-popup a.leaflet-popup-close-button:hover {
    background: var(--blokm-green);
    color: #fff !important;
  }
  .kuliner-popup .popup-hero {
    position: relative;
    width: 100%;
    height: 142px;
    background: var(--blokm-ink);
    overflow: hidden;
  }
  .kuliner-popup .popup-foto {
    width: 100%;
    height: 100%;
    object-fit: cover;
    object-position: center 22%;
    display: block;
  }
  .kuliner-popup .popup-hero::after {
    content: "";
    position: absolute;
    inset: 0;
    background: linear-gradient(to top, rgba(30, 38, 35, 0.45), transparent 55%);
    pointer-events: none;
  }
  .kuliner-popup .badge-rating {
    position: absolute;
    top: 10px;
    left: 10px;
    z-index: 3;
    display: inline-flex;
    align-items: center;
    gap: 4px;
    padding: 3px 9px;
    border-radius: 999px;
    background: rgba(30, 38, 35, 0.82);
    color: #F5CE82;
    font-size: 11.5px;
    font-weight: 700;
    backdrop-filter: blur(4px);
  }
  .kuliner-popup .popup-body {
    padding: 12px 14px 14px;
    color: var(--blokm-ink);
  }
  .kuliner-popup .popup-eyebrow {
    font-size: 10.5px;
    font-weight: 700;
    text-transform: uppercase;
    letter-spacing: 0.6px;
    color: var(--blokm-green);
    margin: 0 0 2px;
  }
  .kuliner-popup .popup-title {
    margin: 0 0 8px;
    font-size: 15.5px;
    font-weight: 700;
    color: var(--blokm-ink);
    line-height: 1.25;
  }
  .kuliner-popup .popup-chips {
    display: flex;
    flex-wrap: wrap;
    gap: 5px;
    margin-bottom: 10px;
  }
  .kuliner-popup .chip {
    display: inline-flex;
    align-items: center;
    padding: 2.5px 8px;
    border-radius: 6px;
    font-size: 10.5px;
    font-weight: 600;
    line-height: 1.3;
  }
  .kuliner-popup .chip-halal {
    background: var(--blokm-sage);
    color: var(--blokm-green);
    border: 1px solid #C8DFD4;
  }
  .kuliner-popup .chip-warn {
    background: var(--blokm-amber-soft);
    color: #8C5B12;
    border: 1px solid #ECD3A4;
  }
  .kuliner-popup .chip-price {
    background: var(--blokm-white);
    color: var(--blokm-ink);
    border: 1px solid var(--blokm-border);
  }
  .kuliner-popup .chip-umkm {
    gap: 5px;
  }
  .kuliner-popup .chip-dot {
    width: 7px;
    height: 7px;
    border-radius: 50%;
    display: inline-block;
    flex-shrink: 0;
  }
  .kuliner-popup .popup-meta {
    display: flex;
    flex-direction: column;
    gap: 5.5px;
    max-height: 132px;
    overflow-y: auto;
    padding-right: 4px;
    font-size: 11.5px;
    color: var(--blokm-muted);
    border-top: 1px solid var(--blokm-border);
    padding-top: 9px;
  }
  .kuliner-popup .popup-meta::-webkit-scrollbar {
    width: 4px;
  }
  .kuliner-popup .popup-meta::-webkit-scrollbar-thumb {
    background: #CFC7B8;
    border-radius: 99px;
  }
  .kuliner-popup .meta-row {
    display: flex;
    align-items: flex-start;
    gap: 7px;
  }
  .kuliner-popup .meta-icon {
    flex: 0 0 14px;
    margin-top: 2px;
    color: var(--blokm-green);
  }
  .kuliner-popup .meta-text strong {
    color: var(--blokm-ink);
    font-weight: 600;
  }
  .kuliner-popup .btn-gmaps {
    display: flex;
    align-items: center;
    justify-content: center;
    gap: 7px;
    margin-top: 12px;
    padding: 9px 14px;
    background-color: var(--blokm-green);
    color: var(--blokm-cream) !important;
    text-align: center;
    text-decoration: none;
    border-radius: 10px;
    font-weight: 600;
    font-size: 12px;
    letter-spacing: 0.2px;
    transition: background-color 0.15s ease, transform 0.1s ease;
  }
  .kuliner-popup .btn-gmaps:hover {
    background-color: var(--blokm-green-dark);
    transform: translateY(-1px);
  }

  /* Custom SVG Pin Marker */
  .blokm-marker-wrap {
    background: transparent !important;
    border: none !important;
  }

  .swatch-garis {
    display: inline-block;
    width: 18px;
    margin-right: 6px;
    border-top: 3px solid;
    vertical-align: middle;
  }

  .popup-qgis {
    line-height: 1.6;
  }
  .popup-qgis table {
    width: 100%;
    margin: 6px 0;
  }
  .popup-qgis th,
  .popup-qgis td {
    padding: 3px 0;
    vertical-align: top;
    line-height: 1.4;
    border-top: 1px solid rgba(0, 0, 0, 0.08);
  }
  .popup-qgis th {
    white-space: nowrap;
    padding-right: 12px;
    font-weight: 500;
    color: #5B6660;
  }
  .popup-qgis small {
    color: #5B6660;
  }
  @media (max-width: 768px) {
    .popup-terbuka .leaflet-control-container,
    .popup-terbuka .legend-umkm-bar {
      visibility: hidden;
    }
  }

  /* === Bar Legenda Horizontal di Tengah Bawah === */
  .legend-umkm-bar {
    position: absolute;
    bottom: 16px;
    left: 50%;
    transform: translateX(-50%);
    z-index: 650;
    align-items: center;
    flex-wrap: wrap;
    justify-content: center;
    gap: 8px 12px;
    max-width: calc(100% - 360px);
    background: rgba(248, 245, 238, 0.96);
    border: 1px solid var(--blokm-border);
    border-radius: 14px;
    padding: 7px 14px;
    box-shadow: 0 6px 18px rgba(15, 24, 20, 0.24);
    color: var(--blokm-ink);
    backdrop-filter: blur(4px);
  }
  .legend-umkm-bar .legend-title {
    font-size: 11.5px;
    font-weight: 700;
    color: var(--blokm-green);
    padding-right: 10px;
    border-right: 1px solid var(--blokm-border);
    white-space: nowrap;
    letter-spacing: 0.2px;
  }
  .legend-umkm-bar .legend-items {
    display: flex;
    align-items: center;
    flex-wrap: wrap;
    justify-content: center;
    gap: 10px;
  }
  .legend-umkm-bar .legend-item {
    display: inline-flex;
    align-items: center;
    gap: 5px;
    font-size: 12px;
    font-weight: 500;
    white-space: nowrap;
    line-height: 1;
  }
  .legend-umkm-bar .legend-pin {
    display: inline-flex;
    align-items: center;
    justify-content: center;
    line-height: 0;
  }

  /* === Responsive Tablet & HP === */
  @media (max-width: 991.98px) {
    .melawai-about-section {
      padding: 36px 24px 40px;
    }
    .melawai-about-inner {
      grid-template-columns: 1fr;
      gap: 28px;
    }
    .melawai-about-copy p {
      max-width: 100%;
    }
    .melawai-photo-collage {
      min-height: 0;
      display: grid;
      grid-template-columns: 1fr 1fr;
      gap: 14px;
    }
    .melawai-photo-card.photo-main,
    .melawai-photo-card.photo-accent {
      position: relative;
      width: 100%;
      bottom: auto;
      right: auto;
    }
    #peta-kuliner {
      padding: 16px 24px 24px;
    }
  }

  @media (max-width: 768px) {
    #peta-kuliner {
      padding: 12px 14px 20px;
    }
    .melawai-map-card {
      border-radius: 12px;
    }
    .melawai-map-heading {
      padding: 11px 14px;
    }
    .melawai-map-heading h2 {
      font-size: 14.5px;
    }
    #map {
      height: calc(100vh - 140px);
      min-height: 440px;
    }
    .legend-umkm-bar {
      bottom: 58px;
      max-width: calc(100% - 24px);
      padding: 7px 12px;
    }
    .legend-umkm-bar .legend-title {
      border-right: none;
      padding-right: 0;
    }
  }

  @media (max-width: 575.98px) {
    .melawai-about-section {
      padding: 28px 16px 32px;
    }
    .melawai-photo-collage {
      grid-template-columns: 1fr;
    }
    .melawai-stat-chip {
      flex: 1 1 calc(50% - 6px);
      min-width: 0;
    }
  }
</style>

<div class="content p-0">
  <div class="map-wrapper">
    <div id="top"></div>

    <!-- Section Home / About Me -->
    <section id="about" class="melawai-about-section">
      <div class="melawai-about-inner">

        <!-- Kolom Kiri: 4 Paragraf -->
        <div class="melawai-about-copy">
          <div class="melawai-eyebrow">WebGIS Kuliner &bull; Melawai &amp; Blok M</div>
          <h1 class="melawai-about-title">Tentang <span>Melawai Eats</span></h1>

          <p>
            <strong>Melawai Eats</strong> adalah aplikasi WebGIS eksplorasi kuliner berbasis peta interaktif
            yang dirancang untuk memetakan destinasi makan pilihan di kawasan Kelurahan Melawai dan Blok M,
            Kebayoran Baru, Jakarta Selatan. Melalui satu tampilan terpadu, platform ini menghadirkan
            pengalaman mencari tempat makan yang lebih visual, terstruktur, dan kontekstual berdasarkan
            lokasi nyatanya di lapangan.
          </p>

          <p>
            Tema kuliner dipilih karena kawasan Melawai dan Blok M dikenal sebagai salah satu pusat kuliner
            paling hidup dan ikonik di Jakarta Selatan. Di area yang relatif ringkas ini berkumpul beragam
            pilihan hidangan—mulai dari jajanan pasar Peranakan, bakmie dan misoa, ayam goreng kampung
            legendaris, masakan Nusantara, hingga kafe dessert modern—yang dekat dengan keseharian warga
            maupun pengunjung dari berbagai kalangan.
          </p>

          <p>
            WebGIS ini dibuat untuk menjawab kebutuhan eksplorasi lokasi secara spasial, bukan sekadar
            membaca daftar teks atau ulasan yang tersebar di banyak platform. Dengan menyajikan titik
            kuliner langsung di atas peta, pengguna dapat melihat sebaran tempat makan, memahami kedekatan
            antarkawasan, membandingkan kategori skala usaha secara cepat lewat bentuk dan warna ikon, hingga
            langsung membuka rute perjalanan tanpa perlu berpindah aplikasi.
          </p>

          <p>
            Melalui peta interaktifnya, Melawai Eats menampilkan 15 titik kuliner berstatus halal yang buka
            setiap hari (Senin–Minggu), terbagi ke dalam empat kategori skala usaha yaitu Mikro (3), Kecil (5),
            Menengah (5), dan Korporasi (2) lengkap dengan filter lapisan serta legenda dinamis. Setiap titik
            dilengkapi popup informasi berisi foto tempat, jenis kuliner, alamat lengkap, rating (4,4–5,0),
            jam operasional, kontak atau akun Instagram, jenis layanan (dine-in, take away, delivery, hingga
            drive-through), kisaran harga (Rp7.000–Rp154.000), serta tombol navigasi langsung ke Google Maps.
          </p>

          <div class="melawai-stats-row">
            <div class="melawai-stat-chip">
              <strong>15</strong>
              <small>Titik Kuliner</small>
            </div>
            <div class="melawai-stat-chip">
              <strong>4</strong>
              <small>Skala UMKM</small>
            </div>
            <div class="melawai-stat-chip">
              <strong>4,4 – 5,0</strong>
              <small>Rentang Rating</small>
            </div>
          </div>

          <a href="#peta-kuliner" class="melawai-cta-btn">
            Jelajahi Peta Interaktif &darr;
          </a>
        </div>

        <!-- Kolom Kanan: 2 Foto Kuliner (1.jpeg & 3.jpeg) -->
        <div class="melawai-photo-collage">
          <figure class="melawai-photo-card photo-main">
            <img src="<?= base_url('assets/foto/1.jpeg') ?>" alt="UMA OMA CAFE - Kuliner Melawai">
            <figcaption class="melawai-photo-caption">
              <span>UMA OMA CAFE</span>
              <span class="badge-rating">&#9733; 4.7</span>
            </figcaption>
          </figure>

          <figure class="melawai-photo-card photo-accent">
            <img src="<?= base_url('assets/foto/3.jpeg') ?>" alt="The Misoa Story - Kuliner Melawai">
            <figcaption class="melawai-photo-caption">
              <span>The Misoa Story</span>
              <span class="badge-rating">&#9733; 4.7</span>
            </figcaption>
          </figure>
        </div>

      </div>
    </section>

    <!-- Section Peta Leaflet (satu kartu terpadu, tanpa duplikat #map) -->
    <section id="peta-kuliner">
      <div class="melawai-map-card">
        <div class="melawai-map-heading">
          <h2>Peta Persebaran Kuliner Melawai &amp; Blok M</h2>
          <span class="melawai-map-hint">
            <span class="hint-dot"></span>
            Gunakan menu ceklis di kanan atas peta untuk menyaring skala UMKM, batas wilayah, dan jalan
          </span>
        </div>
        <div id="map"></div>
      </div>
    </section>
  </div>
</div>

<script>
  // 1. Inisialisasi Peta (center tepat di tengah 15 titik kuliner Melawai & Blok M)
  var map = L.map('map', {
    center: [-6.243762, 106.800522],
    zoom: 16,
    zoomControl: false
  });

  // 2. Deklarasi Layer Group
  var prov = new L.LayerGroup();

  // Layer hasil QGIS (default: batas kelurahan & jalan utama yang aktif)
  var qgisLayers = {
    kota:      new L.LayerGroup(),
    kecamatan: new L.LayerGroup(),
    kelurahan: new L.LayerGroup().addTo(map),
    jalan:     new L.LayerGroup().addTo(map)
  };

  // Layer khusus ceklis di Layer Control (default: hanya "All" yang aktif)
  var umkmToggles = {
    all:       new L.LayerGroup().addTo(map),
    mikro:     new L.LayerGroup(),
    kecil:     new L.LayerGroup(),
    menengah:  new L.LayerGroup(),
    korporasi: new L.LayerGroup()
  };

  // Layer penampung marker asli (terpisah supaya marker tetap tampil saat 4 ceklis mati di mode "All")
  var umkmDataLayers = {
    mikro:     new L.LayerGroup(),
    kecil:     new L.LayerGroup(),
    menengah:  new L.LayerGroup(),
    korporasi: new L.LayerGroup(),
    lainnya:   new L.LayerGroup()
  };

  // 3. Pilihan Basemap (Google & ESRI)
  var GoogleSatelliteHybrid = L.tileLayer('https://mt1.google.com/vt/lyrs=y&x={x}&y={y}&z={z}', {
    maxZoom: 22,
    attribution: 'Latihan Web GIS'
  }).addTo(map);

  var Esri_NatGeoWorldMap = L.tileLayer('https://server.arcgisonline.com/ArcGIS/rest/services/NatGeo_World_Map/MapServer/tile/{z}/{y}/{x}', {
    attribution: 'Tiles &copy; Esri &mdash; National Geographic, Esri, DeLorme, NAVTEQ, UNEP-WCMC, USGS, NASA, ESA, METI, NRCAN, GEBCO, NOAA, iPC',
    maxZoom: 16
  });

  var GoogleMaps = new L.TileLayer('https://mt1.google.com/vt/lyrs=m&x={x}&y={y}&z={z}', {
    opacity: 1.0,
    attribution: 'Latihan Web GIS'
  });

  var GoogleRoads = new L.TileLayer('https://mt1.google.com/vt/lyrs=h&x={x}&y={y}&z={z}', {
    opacity: 1.0,
    attribution: 'Latihan Web GIS'
  });

  var OpenStreetMap = L.tileLayer('https://tile.openstreetmap.org/{z}/{x}/{y}.png', {
    maxZoom: 19,
    attribution: '&copy; <a href="https://www.openstreetmap.org/copyright">OpenStreetMap</a>'
  });

  var EsriJalan = L.tileLayer('https://server.arcgisonline.com/ArcGIS/rest/services/World_Street_Map/MapServer/tile/{z}/{y}/{x}', {
    maxZoom: 19,
    attribution: 'Tiles &copy; Esri'
  });

  var EsriTopografi = L.tileLayer('https://server.arcgisonline.com/ArcGIS/rest/services/World_Topo_Map/MapServer/tile/{z}/{y}/{x}', {
    maxZoom: 19,
    attribution: 'Tiles &copy; Esri'
  });

  // 4. Grouped Layer Control
  var baseLayers = {
    'Google Satellite Hybrid': GoogleSatelliteHybrid,
    'Esri_NatGeoWorldMap': Esri_NatGeoWorldMap,
    'GoogleMaps': GoogleMaps,
    'GoogleRoads': GoogleRoads,
    'OpenStreetMap': OpenStreetMap,
    'Esri Jalan': EsriJalan,
    'Esri Topografi': EsriTopografi
  };

  var groupedOverlays = {
    "Peta Dasar": {
      'Ibu Kota Provinsi': prov
    },
    "Batas Wilayah": {
      '<span class="swatch-garis" style="border-top-color:#DC2626"></span>Kelurahan Melawai': qgisLayers.kelurahan,
      '<span class="swatch-garis" style="border-top-color:#EA580C;border-top-style:dashed"></span>Kecamatan Kebayoran Baru': qgisLayers.kecamatan,
      '<span class="swatch-garis" style="border-top-color:#1D4ED8"></span>Kota Jakarta Selatan': qgisLayers.kota
    },
    "Jaringan Jalan": {
      '<span class="swatch-garis" style="border-top-color:#F59E0B"></span>Jalan Utama Melawai': qgisLayers.jalan
    },
    "Jenis UMKM": {
      'All': umkmToggles.all,
      'Mikro': umkmToggles.mikro,
      'Kecil': umkmToggles.kecil,
      'Menengah': umkmToggles.menengah,
      'Korporasi': umkmToggles.korporasi
    }
  };

  L.control.groupedLayers(baseLayers, groupedOverlays).addTo(map);

  // 5. MiniMap
  var osmUrl = 'https://server.arcgisonline.com/ArcGIS/rest/services/World_Imagery/MapServer/tile/{z}/{y}/{x}';
  var osmAttrib = 'Map data &copy; OpenStreetMap contributors';
  var osm2 = new L.TileLayer(osmUrl, {minZoom: 0, maxZoom: 13, attribution: osmAttrib});
  var rect1 = {color: "#ff1100", weight: 3};
  var rect2 = {color: "#0000AA", weight: 1, opacity: 0, fillOpacity: 0};
  var miniMap = new L.Control.MiniMap(osm2, {
    toggleDisplay: true,
    position: "bottomright",
    aimingRectOptions: rect1,
    shadowRectOptions: rect2
  }).addTo(map);

  // 6. Geocoder / Search Lokasi
  L.Control.geocoder({
    position: "topleft",
    collapsed: true
  }).addTo(map);

  // 7. Geolocation / GPS Control
  var locateControl = L.control.locate({
    position: "topleft",
    drawCircle: true,
    follow: true,
    setView: true,
    keepCurrentZoomLevel: true,
    markerStyle: {
      weight: 1,
      opacity: 0.8,
      fillOpacity: 0.8
    },
    circleStyle: {
      weight: 1,
      clickable: false
    },
    icon: "fa fa-location-arrow",
    metric: false,
    strings: {
      title: "My location",
      popup: "You are within {distance} {unit} from this point",
      outsideMapBoundsMsg: "You seem located outside the boundaries of the map"
    },
    locateOptions: {
      maxZoom: 18,
      watch: true,
      enableHighAccuracy: true,
      maximumAge: 10000,
      timeout: 10000
    }
  }).addTo(map);

  // 8. ZoomBar, Koordinat, Skala & Mata Angin
  var zoom_bar = new L.Control.ZoomBar({position: 'topleft'}).addTo(map);

  L.control.coordinates({
    position: "bottomleft",
    decimals: 2,
    decimalSeperator: ",",
    labelTemplateLat: "Latitude: {y}",
    labelTemplateLng: "Longitude: {x}"
  }).addTo(map);

  L.control.scale({metric: true, position: "bottomleft"}).addTo(map);

  var north = L.control({position: "bottomleft"});
  north.onAdd = function(map) {
    var div = L.DomUtil.create("div", "info legend compass-control");
    div.innerHTML = '<img src="<?=base_url()?>assets/arah-mata-angin.png" alt="Arah Mata Angin">';
    return div;
  };
  north.addTo(map);

  // 9. Load GeoJSON Titik Single Marker (Ibu Kota Provinsi)
  $.getJSON("<?=base_url()?>assets/provinsi.geojson", function(data) {
    var ratIcon = L.icon({
      iconUrl: '<?=base_url()?>assets/Marker-1.png',
      iconSize: [12, 10]
    });
    L.geoJson(data, {
      pointToLayer: function(feature, latlng) {
        var marker = L.marker(latlng, {icon: ratIcon});
        marker.bindPopup(feature.properties.CITY_NAME);
        return marker;
      }
    }).addTo(prov);
  });

  // 9b. Load GeoJSON hasil QGIS: batas wilayah & jalan utama
  // Pane mengatur urutan tumpukan: kota < kecamatan < kelurahan < jalan < marker (600)
  ['kota', 'kecamatan', 'kelurahan', 'jalan'].forEach(function(nama, i) {
    map.createPane('pane-' + nama).style.zIndex = 410 + i * 10;
  });

  const OSM_ATTR = 'Batas &amp; jalan &copy; <a href="https://www.openstreetmap.org/copyright">OpenStreetMap</a>';

  function popupQgis(judul, baris) {
    return '<div class="popup-qgis"><strong>' + judul + '</strong>' +
      baris.filter(Boolean).map(function(b) { return '<br>' + b; }).join('') + '</div>';
  }

  // Baris popup wilayah: [label, isi]. Kolom yang kosong di GeoJSON otomatis dilewati
  function popupWilayah(p) {
    var angka = function(n) { return Number(n).toLocaleString('id-ID'); };
    var baris = [
      ['Kecamatan', p.kecamatan],
      ['Kota', p.kota],
      ['Provinsi', p.provinsi],
      ['Kode wilayah', p.kode_wilayah],
      ['Kode pos', p.kode_pos],
      ['Pusat pemerintahan', p.pusat_pemerintahan],
      ['Jumlah kecamatan', p.jumlah_kecamatan],
      ['Jumlah kelurahan', p.jumlah_kelurahan],
      ['Luas', p.luas_km2 && angka(p.luas_km2) + ' km²'],
      ['Penduduk', p.penduduk && angka(p.penduduk) + ' jiwa (' + p.tahun_penduduk + ')'],
      ['Kepadatan', p.kepadatan && '± ' + angka(p.kepadatan) + ' jiwa/km²'],
      ['Dikenal dengan', p.dikenal],
      ['Titik kuliner', p.titik_kuliner && p.titik_kuliner + ' tempat di peta ini']
    ];
    return '<div class="popup-qgis"><strong>' + p.tingkat + ' ' + p.nama + '</strong><table>' +
      baris.filter(function(b) { return b[1]; }).map(function(b) {
        return '<tr><th scope="row">' + b[0] + '</th><td>' + b[1] + '</td></tr>';
      }).join('') + '</table>' +
      (p.sumber_data ? '<small>Sumber: ' + p.sumber_data + '</small>' : '') + '</div>';
  }

  // Di layar kecil, kontrol & legenda disembunyikan selama popup terbuka supaya isinya tidak tertutup
  const layarKecil = window.matchMedia('(max-width: 768px)').matches;
  map.on('popupopen',  function() { map.getContainer().classList.add('popup-terbuka'); });
  map.on('popupclose', function() { map.getContainer().classList.remove('popup-terbuka'); });

  function muatBatas(key, file, style) {
    $.getJSON("<?= base_url('assets/') ?>" + file, function(data) {
      L.geoJson(data, {
        pane: 'pane-' + key,
        attribution: OSM_ATTR,
        style: style,
        onEachFeature: function(feature, layer) {
          var p = feature.properties;
          layer.bindPopup(popupWilayah(p), {
            minWidth: 250,
            maxWidth: 290,
            autoPanPaddingTopLeft: layarKecil ? [10, 10] : [58, 20],
            autoPanPaddingBottomRight: layarKecil ? [10, 10] : [58, 84]
          });
        }
      }).addTo(qgisLayers[key]);
    });
  }

  muatBatas('kota', 'batas_kota_jakarta_selatan.geojson',
    { color: '#1D4ED8', weight: 3, fillOpacity: 0.04 });
  muatBatas('kecamatan', 'batas_kecamatan_kebayoran_baru.geojson',
    { color: '#EA580C', weight: 3, dashArray: '8 6', fillOpacity: 0.05 });
  muatBatas('kelurahan', 'batas_kelurahan_melawai.geojson',
    { color: '#DC2626', weight: 3, fillOpacity: 0.08 });

  // Simbologi jalan memakai kolom "kode" dari QGIS: 1 = primer, 2 = sekunder
  $.getJSON("<?= base_url('assets/jalan_utama_melawai.geojson') ?>", function(data) {
    L.geoJson(data, {
      pane: 'pane-jalan',
      attribution: OSM_ATTR,
      style: function(feature) {
        return feature.properties.kode === 1
          ? { color: '#F59E0B', weight: 5, opacity: 0.9 }
          : { color: '#FDE047', weight: 4, opacity: 0.9 };
      },
      onEachFeature: function(feature, layer) {
        var nama = feature.properties.nama_jalan;
        if (nama.charAt(0) === '(') nama = 'Jalan penghubung';
        layer.bindPopup(popupQgis(nama, [feature.properties.kelas]));
      }
    }).addTo(qgisLayers.jalan);
  });

  // Kecamatan & kota jauh lebih luas dari tampilan awal, jadi peta menyesuaikan saat diceklis
  map.on('overlayadd', function(e) {
    if (e.layer !== qgisLayers.kota && e.layer !== qgisLayers.kecamatan) return;
    e.layer.eachLayer(function(l) { map.fitBounds(l.getBounds(), { padding: [20, 20] }); });
  });

  // 10. Konfigurasi Warna, Ikon SVG & Popup Jenis UMKM
  const FOTO_URL = "<?= base_url('assets/foto/') ?>";

  const UMKM_CONFIG = {
    mikro:     { label: 'Mikro',       color: '#FF00FF', chipBg: '#FDE8FD', chipText: '#8A008A', chipBorder: '#F5B5F5' },
    kecil:     { label: 'Kecil',       color: '#6E380B', chipBg: '#F4EAE2', chipText: '#5C2F09', chipBorder: '#DFC6B2' },
    menengah:  { label: 'Menengah',    color: '#0B7A35', chipBg: '#E3F3E9', chipText: '#0A5E29', chipBorder: '#B9DFC7' },
    korporasi: { label: 'Korporasi',   color: '#141414', chipBg: '#EAEAEA', chipText: '#141414', chipBorder: '#C8C8C8' },
    lainnya:   { label: 'Belum Diisi', color: '#64748B', chipBg: '#EEF2F6', chipText: '#475569', chipBorder: '#CBD5E1' }
  };

  function getUmkmKey(jenis) {
    var s = String(jenis || '').trim().toLowerCase();
    if (s.includes('mikro')) return 'mikro';
    if (s.includes('kecil')) return 'kecil';
    if (s.includes('menengah')) return 'menengah';
    if (s.includes('korporasi') || s.includes('besar')) return 'korporasi';
    return 'lainnya';
  }

  // Ikon per jenis UMKM. "bentuk" = siluet luar (ujung bawah menunjuk lokasi), "gambar" = isi berwarna putih
  const UMKM_IKON = {
    // Mikro: gerobak berpayung di dalam lingkaran
    mikro: {
      bentuk: 'M14 37A18 18 0 1 1 26 37L20 46.5Z',
      gambar: () => `<path d="M9.5 14.5a10.5 8.5 0 0 1 21 0z"/><path d="M19.1 14h1.8v7h-1.8zM27 20.5h5.5v2H27z"/>
        <path d="M8.5 20.5H28.5L26.8 27H10.2z"/><circle cx="14" cy="30" r="2.6"/><circle cx="23" cy="30" r="2.6"/>`
    },
    // Kecil: warung beratap terpal di dalam kotak
    kecil: {
      bentuk: 'M8 2H32a6 6 0 0 1 6 6V32a6 6 0 0 1-6 6H26L20 46.5L14 38H8a6 6 0 0 1-6-6V8a6 6 0 0 1 6-6Z',
      gambar: (warna) => `<path d="M10.5 8.5H29.5L33 16H7z"/><circle cx="10.2" cy="16" r="3.2"/><circle cx="16.7" cy="16" r="3.2"/>
        <circle cx="23.3" cy="16" r="3.2"/><circle cx="29.8" cy="16" r="3.2"/><path d="M10 20.5H30V31.5H10z"/>
        <path fill="${warna}" d="M22 23.5h5v8h-5zM13 23.5h6v4.5h-6z"/>`
    },
    // Menengah: tudung saji restoran di dalam segi enam
    menengah: {
      bentuk: 'M20 1.5L37.5 11V29.5L26 36L20 46.5L14 36L2.5 29.5V11Z',
      gambar: () => `<circle cx="20" cy="11.5" r="1.9"/><path d="M9.5 24.5a10.5 10.5 0 0 1 21 0z"/>
        <rect x="7.5" y="26" width="25" height="3" rx="1.5"/>`
    },
    // Korporasi: siluet gedung bertingkat
    korporasi: {
      bentuk: 'M13 2H27V9H35V38H26L20 46.5L14 38H5V9H13Z',
      gambar: () => `<path d="M16 6h3v3h-3zM21 6h3v3h-3zM10 13h4v4h-4zM18 13h4v4h-4zM26 13h4v4h-4zM10 20h4v4h-4zM18 20h4v4h-4zM26 20h4v4h-4zM10 27h4v4h-4zM18 27h4v7h-4zM26 27h4v4h-4z"/>`
    },
    lainnya: {
      bentuk: 'M20 2C10.6 2 3 9.6 3 19C3 31 20 46.5 20 46.5S37 31 37 19C37 9.6 29.4 2 20 2Z',
      gambar: () => '<circle cx="20" cy="19" r="6"/>'
    }
  };

  function ikonSvg(key, lebar) {
    var ikon = UMKM_IKON[key], warna = UMKM_CONFIG[key].color;
    return `
      <svg width="${lebar}" height="${Math.round(lebar * 1.2)}" viewBox="0 0 40 48" xmlns="http://www.w3.org/2000/svg" aria-hidden="true">
        <path d="${ikon.bentuk}" fill="${warna}" stroke="#F8F5EE" stroke-width="2" stroke-linejoin="round"/>
        <g fill="#FFFFFF">${ikon.gambar(warna)}</g>
      </svg>
    `;
  }

  function buatIkonUmkm(jenis) {
    return L.divIcon({
      className: 'blokm-marker-wrap',
      html: `<div style="filter: drop-shadow(0 2px 4px rgba(0,0,0,0.45));">${ikonSvg(getUmkmKey(jenis), 38)}</div>`,
      iconSize: [38, 46],
      iconAnchor: [19, 45],
      popupAnchor: [0, -41]
    });
  }

  function buatPopupKuliner(p, lat, lng) {
    var foto = p.foto ? (FOTO_URL + p.foto) : '';
    var ratingBadge = p.rating ? `<span class="badge-rating">★ ${p.rating}</span>` : '';
    var heroTag = foto
      ? `<div class="popup-hero">${ratingBadge}<img src="${foto}" alt="${p.nama_kuliner}" class="popup-foto"></div>`
      : '';

    var statusText = (p.status_halal || '').replace(/\s*\(.*?\)\s*/g, '').trim() || 'Cek Status Halal';
    var isHalal = /halal/i.test(statusText) && !/belum/i.test(statusText);
    var halalChipClass = isHalal ? 'chip-halal' : 'chip-warn';

    var hargaChip = p.kisaran_harga
      ? `<span class="chip chip-price">${p.kisaran_harga}</span>`
      : '';

    var umkmKey = getUmkmKey(p.jenis_umkm);
    var umkmCfg = UMKM_CONFIG[umkmKey];
    var umkmChip = (umkmKey !== 'lainnya')
      ? `<span class="chip chip-umkm" style="background:${umkmCfg.chipBg};color:${umkmCfg.chipText};border:1px solid ${umkmCfg.chipBorder};">
           <span class="chip-dot" style="background:${umkmCfg.color};"></span>${umkmCfg.label}
         </span>`
      : '';

    return `
      <div>
        ${heroTag}
        <div class="popup-body">
          <p class="popup-eyebrow">${p.jenis_kuliner || 'Kuliner Blok M'}</p>
          <h4 class="popup-title">${p.nama_kuliner || '-'}</h4>

          <div class="popup-chips">
            ${umkmChip}
            <span class="chip ${halalChipClass}">${statusText}</span>
            ${hargaChip}
          </div>

          <div class="popup-meta">
            <div class="meta-row">
              <svg class="meta-icon" width="13" height="13" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M21 10c0 7-9 13-9 13S3 17 3 10a9 9 0 0 1 18 0z"/><circle cx="12" cy="10" r="3"/></svg>
              <span class="meta-text">${p.alamat || '-'}</span>
            </div>
            <div class="meta-row">
              <svg class="meta-icon" width="13" height="13" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="12" r="10"/><polyline points="12 6 12 12 16 14"/></svg>
              <span class="meta-text"><strong>${p.hari_operasional || '-'}</strong> · ${p.jam_operasional || '-'}</span>
            </div>
            <div class="meta-row">
              <svg class="meta-icon" width="13" height="13" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M3 2v7c0 1.1.9 2 2 2h4a2 2 0 0 0 2-2V2"/><path d="M7 2v20"/><path d="M21 15V2v0a5 5 0 0 0-5 5v6c0 1.1.9 2 2 2h3zm0 0v7"/></svg>
              <span class="meta-text">${p.jenis_layanan || '-'}</span>
            </div>
            <div class="meta-row">
              <svg class="meta-icon" width="13" height="13" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M22 16.92v3a2 2 0 0 1-2.18 2A19.8 19.8 0 0 1 3.1 5.18 2 2 0 0 1 5.11 3h3a2 2 0 0 1 2 1.72c.12.9.33 1.77.63 2.6a2 2 0 0 1-.45 2.11L9 10.7a16 16 0 0 0 6.3 6.3l1.27-1.29a2 2 0 0 1 2.11-.45c.83.3 1.7.51 2.6.63A2 2 0 0 1 22 16.92z"/></svg>
              <span class="meta-text">${p.kontak || 'Tidak tercantum'}</span>
            </div>
          </div>

          <a href="https://www.google.com/maps/dir/?api=1&destination=${lat},${lng}"
             target="_blank" rel="noopener" class="btn-gmaps">
            <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"><polygon points="3 11 22 2 13 21 11 13 3 11"/></svg>
            Arahkan ke Google Maps
          </a>
        </div>
      </div>
    `;
  }

  function tambahkanMarkerKuliner(p, lat, lng) {
    var key = getUmkmKey(p.jenis_umkm);
    L.marker([lat, lng], { icon: buatIkonUmkm(p.jenis_umkm) })
      .bindPopup(buatPopupKuliner(p, lat, lng), {
        maxWidth: 310,
        minWidth: 280,
        autoPanPaddingTopLeft: layarKecil ? [10, 10] : [58, 50],
        autoPanPaddingBottomRight: layarKecil ? [10, 10] : [58, 84],
        className: 'kuliner-popup'
      })
      .addTo(umkmDataLayers[key]);
  }

  // Loader GeoJSON Asli + auto-fit agar semua 15 marker tepat di tengah frame
  $.getJSON("<?= base_url('assets/kuliner_melawai.geojson') ?>", function(data) {
    var markerBounds = [];
    data.features.forEach(function(feature) {
      if (!feature.geometry || !feature.geometry.coordinates) return;
      var coords = feature.geometry.coordinates; // GeoJSON urutan: [lng, lat]
      var lng = coords[0];
      var lat = coords[1];
      tambahkanMarkerKuliner(feature.properties, lat, lng);
      markerBounds.push([lat, lng]);
    });
    if (markerBounds.length > 0) {
      map.fitBounds(markerBounds, {
        paddingTopLeft: [56, 44],
        paddingBottomRight: [56, 78],
        maxZoom: 16
      });
    }
  });

  // 11. Legenda Horizontal Tengah Bawah + Logika "All" vs 4 Kategori (Multiple)
  const UMKM_CAT_KEYS = ['mikro', 'kecil', 'menengah', 'korporasi'];
  var isSyncingUmkm = false;

  var legendEl = L.DomUtil.create('div', 'legend-umkm-bar');
  legendEl.style.display = 'none';
  L.DomEvent.disableClickPropagation(legendEl);
  L.DomEvent.disableScrollPropagation(legendEl);
  map.getContainer().appendChild(legendEl);

  function isUmkmToggle(layer) {
    return layer === umkmToggles.all || UMKM_CAT_KEYS.some(function(k) {
      return umkmToggles[k] === layer;
    });
  }

  function syncUmkmDisplay() {
    var isAllOn = map.hasLayer(umkmToggles.all);

    UMKM_CAT_KEYS.forEach(function(k) {
      var shouldShow = isAllOn || map.hasLayer(umkmToggles[k]);
      if (shouldShow && !map.hasLayer(umkmDataLayers[k])) {
        map.addLayer(umkmDataLayers[k]);
      } else if (!shouldShow && map.hasLayer(umkmDataLayers[k])) {
        map.removeLayer(umkmDataLayers[k]);
      }
    });

    if (isAllOn && !map.hasLayer(umkmDataLayers.lainnya)) {
      map.addLayer(umkmDataLayers.lainnya);
    } else if (!isAllOn && map.hasLayer(umkmDataLayers.lainnya)) {
      map.removeLayer(umkmDataLayers.lainnya);
    }

    var activeKeys = isAllOn
      ? UMKM_CAT_KEYS
      : UMKM_CAT_KEYS.filter(function(k) { return map.hasLayer(umkmToggles[k]); });

    if (activeKeys.length === 0) {
      legendEl.style.display = 'none';
      legendEl.innerHTML = '';
      return;
    }

    var itemsHtml = activeKeys.map(function(k) {
      var c = UMKM_CONFIG[k];
      return `
        <div class="legend-item">
          <span class="legend-pin">${ikonSvg(k, 22)}</span>
          <span>${c.label}</span>
        </div>
      `;
    }).join('');

    legendEl.innerHTML = `<span class="legend-title">Jenis UMKM</span><div class="legend-items">${itemsHtml}</div>`;
    legendEl.style.display = 'flex';
  }

  map.on('overlayadd', function(e) {
    if (isSyncingUmkm || !isUmkmToggle(e.layer)) return;

    setTimeout(function() {
      isSyncingUmkm = true;
      try {
        if (e.layer === umkmToggles.all && map.hasLayer(umkmToggles.all)) {
          UMKM_CAT_KEYS.forEach(function(k) {
            if (map.hasLayer(umkmToggles[k])) map.removeLayer(umkmToggles[k]);
          });
        } else if (map.hasLayer(e.layer)) {
          if (map.hasLayer(umkmToggles.all)) {
            map.removeLayer(umkmToggles.all);
          }
        }
      } finally {
        isSyncingUmkm = false;
        syncUmkmDisplay();
      }
    }, 0);
  });

  map.on('overlayremove', function(e) {
    if (isSyncingUmkm || !isUmkmToggle(e.layer)) return;

    setTimeout(function() {
      syncUmkmDisplay();
    }, 0);
  });

  syncUmkmDisplay();

  // Pastikan klik Home / About Me selalu mengarah halus ke paling atas halaman
  document.querySelectorAll('.js-scroll-top').forEach(function(link) {
    link.addEventListener('click', function(e) {
      var href = this.getAttribute('href');
      if (href === '#top') {
        e.preventDefault();
        window.scrollTo({ top: 0, behavior: 'smooth' });
      }
    });
  });

  // Pastikan ukuran Leaflet selalu akurat saat selesai load & saat jendela di-resize
  function refreshMapSize() {
    if (typeof map !== 'undefined') map.invalidateSize();
  }
  window.addEventListener('load', refreshMapSize);
  window.addEventListener('resize', refreshMapSize);
</script>