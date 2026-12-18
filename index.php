<?php
require_once 'config/koneksi.php';

// Ambil statistik dinamis dari database
$total_wisata    = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) AS total FROM destinasi_wisata"))['total'];
$total_kecamatan = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(DISTINCT kecamatan) AS total FROM destinasi_wisata"))['total'];
$total_pantai    = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) AS total FROM destinasi_wisata WHERE kategori='Pantai'"))['total'];
$total_savana    = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) AS total FROM destinasi_wisata WHERE kategori='Savana/Bukit'"))['total'];
$total_airterjun = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) AS total FROM destinasi_wisata WHERE kategori='Air Terjun'"))['total'];
$total_budaya    = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) AS total FROM destinasi_wisata WHERE kategori='Budaya'"))['total'];

// Ambil 6 destinasi unggulan
$featured = mysqli_query($conn, "SELECT * FROM destinasi_wisata LIMIT 6");
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Sumba Timur — Peta & Direktori Pariwisata</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:ital,wght@0,500;0,700;1,400&family=Plus+Jakarta+Sans:wght@400;500;600&display=swap" rel="stylesheet">
    <style>
        :root {
            --bg-sand: #F4F1EA;
            --bg-paper: #FAF8F3;
            --ink: #1C1917;
            --muted: #57534E;
            --accent: #9A3412; /* Terakota / Tenun Sumba */
            --line: #D6D0C4;
        }

        html { scroll-behavior: smooth; }

        body {
            background-color: var(--bg-sand);
            color: var(--ink);
            font-family: 'Plus Jakarta Sans', sans-serif;
            font-size: 1.05rem;
            line-height: 1.65;
        }

        h1, h2, h3, .font-serif {
            font-family: 'Playfair Display', serif;
            letter-spacing: -0.02em;
        }

        /* Navbar */
        .navbar-editorial {
            background-color: var(--bg-sand);
            border-bottom: 1px solid var(--line);
            padding: 16px 0;
        }
        .navbar-brand-custom {
            font-family: 'Playfair Display', serif;
            font-weight: 700;
            font-size: 1.35rem;
            color: var(--ink);
            text-decoration: none;
            letter-spacing: 0.04em;
        }
        .nav-link-custom {
            color: var(--muted);
            font-size: 0.95rem;
            font-weight: 500;
            text-decoration: none;
            margin-left: 24px;
            transition: color 0.2s;
        }
        .nav-link-custom:hover { color: var(--accent); }

        /* Buttons */
        .btn-ink {
            background-color: var(--ink);
            color: #FAF8F3;
            border-radius: 0;
            padding: 12px 26px;
            font-size: 0.95rem;
            font-weight: 500;
            border: 1px solid var(--ink);
            transition: all 0.2s;
        }
        .btn-ink:hover {
            background-color: var(--accent);
            border-color: var(--accent);
            color: #fff;
        }
        .btn-outline-ink {
            background-color: transparent;
            color: var(--ink);
            border-radius: 0;
            padding: 12px 26px;
            font-size: 0.95rem;
            font-weight: 500;
            border: 1px solid var(--ink);
            transition: all 0.2s;
        }
        .btn-outline-ink:hover {
            background-color: var(--ink);
            color: #FAF8F3;
        }

        /* Hero Editorial Split */
        .hero-editorial {
            padding: 40px 0 56px;
            border-bottom: 1px solid var(--line);
        }
        .hero-img-wrap img {
            width: 100%;
            height: 620px;
            object-fit: cover;
            display: block;
        }
        .kicker {
            font-size: 0.85rem;
            text-transform: uppercase;
            letter-spacing: 0.14em;
            color: var(--accent);
            font-weight: 600;
        }

        /* Stats Strip */
        .stats-strip {
            border-bottom: 1px solid var(--line);
            background-color: var(--bg-paper);
        }
        .stat-cell {
            padding: 28px 20px;
            border-right: 1px solid var(--line);
        }
        .stat-cell:last-child { border-right: none; }
        .stat-num {
            font-family: 'Playfair Display', serif;
            font-size: 2.3rem;
            font-weight: 700;
            line-height: 1;
            margin-bottom: 6px;
        }

        /* About Photo */
        .about-img-wrap img {
            width: 100%;
            height: 280px;
            object-fit: cover;
            display: block;
        }

        /* Numbered List */
        .feature-row {
            border-top: 1px solid var(--line);
            padding: 22px 0;
        }
        .feature-row:last-child {
            border-bottom: 1px solid var(--line);
        }
        .feature-idx {
            font-family: 'Playfair Display', serif;
            font-style: italic;
            color: var(--accent);
            font-size: 1.6rem;
        }

        /* Category Horizontal Cards with Photo */
        .cat-card {
            border-top: 2px solid var(--ink);
            padding-top: 14px;
            display: flex;
            flex-direction: column;
            height: 100%;
        }
        .cat-card img {
            width: 100%;
            height: 150px;
            object-fit: cover;
            margin-top: 12px;
            display: block;
            transition: transform 0.35s ease;
        }
        .cat-img-wrap {
            overflow: hidden;
        }
        .cat-card:hover img {
            transform: scale(1.05);
        }

        /* Destination Card Editorial */
        .dest-card {
            background: transparent;
            border: none;
            border-bottom: 1px solid var(--line);
            padding-bottom: 20px;
            height: 100%;
            display: flex;
            flex-direction: column;
        }
        .dest-img-box {
            overflow: hidden;
            margin-bottom: 16px;
        }
        .dest-img-box img {
            width: 100%;
            height: 240px;
            object-fit: cover;
            transition: transform 0.45s ease;
        }
        .dest-card:hover .dest-img-box img {
            transform: scale(1.04);
        }
        .dest-meta {
            font-size: 0.82rem;
            text-transform: uppercase;
            letter-spacing: 0.1em;
            color: var(--accent);
            font-weight: 600;
        }
        .dest-footer {
            margin-top: auto;
            padding-top: 12px;
            font-size: 0.92rem;
            color: var(--muted);
            display: flex;
            justify-content: space-between;
            border-top: 1px dashed var(--line);
        }

        footer {
            border-top: 1px solid var(--line);
            padding: 40px 0;
            color: var(--muted);
            font-size: 0.95rem;
        }

        @media (max-width: 767px) {
            .stat-cell { border-right: none; border-bottom: 1px solid var(--line); }
            .nav-link-custom { margin-left: 14px; font-size: 0.88rem; }
            .hero-img-wrap img { height: 340px; }
        }
    </style>
</head>
<body>

<!-- NAVBAR -->
<nav class="navbar-editorial sticky-top">
    <div class="container-fluid px-4 px-lg-5 d-flex justify-content-between align-items-center">
        <a href="index.php" class="navbar-brand-custom">SUMBA TIMUR<span style="color: var(--accent);">.</span></a>
        <div class="d-flex align-items-center">
            <a href="#tentang" class="nav-link-custom d-none d-md-inline">Tentang</a>
            <a href="#destinasi" class="nav-link-custom d-none d-md-inline">Destinasi</a>
            <a href="data.php" class="nav-link-custom">Direktori Data</a>
            <a href="map.php" class="btn btn-ink btn-sm ms-4 py-2 px-3">Buka Peta</a>
        </div>
    </div>
</nav>

<!-- HERO SPLIT EDITORIAL -->
<header class="hero-editorial">
    <div class="container-fluid px-4 px-lg-5">
        <div class="row align-items-center g-4 g-lg-5">
            <div class="col-lg-5">
                <div class="kicker mb-3">Arsip Geospasial Pariwisata • 9.75° S, 120.25° E</div>
                <h1 class="display-3 fw-bold mb-4">Menjelajahi Lanskap <em>Negeri Seribu Bukit</em></h1>
                <p class="mb-4" style="color: var(--muted); max-width: 540px; font-size: 1.08rem;">
                    Terletak di bagian timur Pulau Sumba, Nusa Tenggara Timur, Kabupaten Sumba Timur memadukan hamparan savana luas, pantai berpasir putih, air terjun alami, serta warisan kampung adat megalitikum dan tenun ikat yang masih lestari hingga kini.
                </p>
                <div class="d-flex flex-wrap gap-3">
                    <a href="map.php" class="btn btn-ink">Lihat Peta Interaktif &rarr;</a>
                    <a href="data.php" class="btn btn-outline-ink">Telusuri Data</a>
                </div>
            </div>
            <div class="col-lg-7 hero-img-wrap">
                <img src="assets/img/warinding.jpg" alt="Perbukitan Savana Bukit Warinding Sumba Timur">
                <div class="d-flex justify-content-between mt-2" style="font-size: 0.85rem; color: var(--muted);">
                    <span>Gbr. 01 — Perbukitan Savana Bukit Warinding</span>
                    <span>Kec. Pandawai</span>
                </div>
            </div>
        </div>
    </div>
</header>

<!-- STATISTIK GARIS -->
<section class="stats-strip">
    <div class="container-fluid px-4 px-lg-5">
        <div class="row g-0">
            <div class="col-6 col-md-3 stat-cell">
                <div class="stat-num"><?= $total_wisata; ?></div>
                <div style="color: var(--muted); font-size: 0.95rem;">Titik Destinasi</div>
            </div>
            <div class="col-6 col-md-3 stat-cell">
                <div class="stat-num"><?= $total_kecamatan; ?></div>
                <div style="color: var(--muted); font-size: 0.95rem;">Kecamatan Tercakup</div>
            </div>
            <div class="col-6 col-md-3 stat-cell">
                <div class="stat-num">04</div>
                <div style="color: var(--muted); font-size: 0.95rem;">Kategori Wisata</div>
            </div>
            <div class="col-6 col-md-3 stat-cell">
                <div class="stat-num">WMS</div>
                <div style="color: var(--muted); font-size: 0.95rem;">Layanan GeoServer</div>
            </div>
        </div>
    </div>
</section>

<!-- TENTANG & PENDEKATAN SISTEM -->
<section id="tentang" class="py-5 my-3">
    <div class="container-fluid px-4 px-lg-5">
        <div class="row g-5 align-items-stretch">
            <div class="col-lg-5 d-flex flex-column justify-content-between">
                <div>
                    <div class="kicker mb-2">Konteks Wilayah</div>
                    <h2 class="display-6 fw-bold mb-3">Mengenal Geografi Sumba Timur</h2>
                    <p style="color: var(--muted);" class="mb-4">
                        Kabupaten Sumba Timur yang beribu kota di Waingapu merupakan wilayah terluas di Pulau Sumba. Bentang alamnya didominasi oleh perbukitan karst dan padang savana luas yang berubah warna mengikuti musim, berpadu dengan garis pantai berpasir putih serta tradisi tenun ikat dan kubur batu megalitikum.
                    </p>
                </div>
                <div class="about-img-wrap">
                    <img src="assets/img/walakiri.jpg" alt="Pantai Walakiri Sumba Timur">
                    <div class="d-flex justify-content-between mt-2" style="font-size: 0.85rem; color: var(--muted);">
                        <span>Gbr. 02 — Siluet Bakau Pantai Walakiri</span>
                        <span>Kec. Pandawai</span>
                    </div>
                </div>
            </div>
            <div class="col-lg-7 d-flex flex-column justify-content-center">
                <div class="kicker mb-3">Arsitektur Sistem WebGIS</div>
                <div class="feature-row row align-items-baseline">
                    <div class="col-2 col-md-1 feature-idx">01</div>
                    <div class="col-10 col-md-11">
                        <h5 class="fw-semibold mb-1">Peta Berlapis (GeoServer WMS)</h5>
                        <p class="mb-0" style="color: var(--muted);">Batas administrasi kecamatan dan jaringan jalan utama disajikan langsung sebagai layanan WMS.</p>
                    </div>
                </div>
                <div class="feature-row row align-items-baseline">
                    <div class="col-2 col-md-1 feature-idx">02</div>
                    <div class="col-10 col-md-11">
                        <h5 class="fw-semibold mb-1">Pencarian & Pengelompokan Titik</h5>
                        <p class="mb-0" style="color: var(--muted);">Navigasi cepat menggunakan Leaflet Search dan Marker Cluster agar tampilan peta tetap bersih.</p>
                    </div>
                </div>
                <div class="feature-row row align-items-baseline">
                    <div class="col-2 col-md-1 feature-idx">03</div>
                    <div class="col-10 col-md-11">
                        <h5 class="fw-semibold mb-1">Basis Data Spasial Dinamis</h5>
                        <p class="mb-0" style="color: var(--muted);">Seluruh atribut dan koordinat disimpan di MySQL lalu diumpankan ke peta dalam format GeoJSON.</p>
                    </div>
                </div>
                <div class="feature-row row align-items-baseline">
                    <div class="col-2 col-md-1 feature-idx">04</div>
                    <div class="col-10 col-md-11">
                        <h5 class="fw-semibold mb-1">Pembaruan Data Mandiri (CRUD)</h5>
                        <p class="mb-0" style="color: var(--muted);">Penambahan, penyuntingan, maupun penghapusan titik wisata langsung tersinkronisasi ke peta.</p>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- KATEGORI DENGAN THUMBNAIL FOTO -->
<section class="py-4 mb-5">
    <div class="container-fluid px-4 px-lg-5">
        <div class="row g-4">
            <div class="col-6 col-md-3">
                <div class="cat-card">
                    <div class="font-serif fs-3 fw-bold">Pantai</div>
                    <div style="color: var(--muted); font-size: 0.95rem;"><?= $total_pantai; ?> lokasi tercatat</div>
                    <div class="cat-img-wrap">
                        <img src="assets/img/tarimbang.jpg" alt="Pantai Sumba Timur" onerror="this.src='https://via.placeholder.com/300x150?text=Pantai'">
                    </div>
                </div>
            </div>
            <div class="col-6 col-md-3">
                <div class="cat-card">
                    <div class="font-serif fs-3 fw-bold">Savana & Bukit</div>
                    <div style="color: var(--muted); font-size: 0.95rem;"><?= $total_savana; ?> lokasi tercatat</div>
                    <div class="cat-img-wrap">
                        <img src="assets/img/tanarara.jpg" alt="Savana Sumba Timur" onerror="this.src='https://via.placeholder.com/300x150?text=Savana'">
                    </div>
                </div>
            </div>
            <div class="col-6 col-md-3">
                <div class="cat-card">
                    <div class="font-serif fs-3 fw-bold">Air Terjun</div>
                    <div style="color: var(--muted); font-size: 0.95rem;"><?= $total_airterjun; ?> lokasi tercatat</div>
                    <div class="cat-img-wrap">
                        <img src="assets/img/tanggedu.jpg" alt="Air Terjun Sumba Timur" onerror="this.src='https://via.placeholder.com/300x150?text=Air+Terjun'">
                    </div>
                </div>
            </div>
            <div class="col-6 col-md-3">
                <div class="cat-card">
                    <div class="font-serif fs-3 fw-bold">Kampung Adat</div>
                    <div style="color: var(--muted); font-size: 0.95rem;"><?= $total_budaya; ?> lokasi tercatat</div>
                    <div class="cat-img-wrap">
                        <img src="assets/img/prailiu.jpg" alt="Kampung Adat Sumba Timur" onerror="this.src='https://via.placeholder.com/300x150?text=Budaya'">
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- DESTINASI UNGGULAN -->
<section id="destinasi" class="py-5" style="background-color: var(--bg-paper); border-top: 1px solid var(--line);">
    <div class="container-fluid px-4 px-lg-5 py-2">
        <div class="d-flex justify-content-between align-items-end flex-wrap mb-5 gap-3">
            <div>
                <div class="kicker mb-2">Pilihan Utama</div>
                <h2 class="display-6 fw-bold mb-0">Destinasi di Sumba Timur</h2>
            </div>
            <a href="data.php" class="text-decoration-none fw-semibold" style="color: var(--accent); border-bottom: 1px solid var(--accent); padding-bottom: 2px; font-size: 0.98rem;">
                Lihat seluruh direktori &rarr;
            </a>
        </div>

        <div class="row g-4 g-lg-5">
            <?php while ($row = mysqli_fetch_assoc($featured)): ?>
            <div class="col-md-6 col-lg-4">
                <article class="dest-card">
                    <div class="dest-img-box">
                        <img src="assets/img/<?= htmlspecialchars($row['gambar']); ?>" 
                             alt="<?= htmlspecialchars($row['nama_wisata']); ?>"
                             onerror="this.src='https://via.placeholder.com/400x240?text=Sumba+Timur'">
                    </div>
                    <div class="dest-meta mb-2"><?= htmlspecialchars($row['kategori']); ?></div>
                    <h4 class="font-serif fw-bold mb-2"><?= htmlspecialchars($row['nama_wisata']); ?></h4>
                    <p class="mb-3" style="color: var(--muted); font-size: 0.95rem;"><?= htmlspecialchars($row['deskripsi']); ?></p>
                    <div class="dest-footer">
                        <span>Kec. <?= htmlspecialchars($row['kecamatan']); ?></span>
                        <span class="fw-semibold" style="color: var(--ink);">
                            <?= $row['harga_tiket'] > 0 ? 'Rp ' . number_format($row['harga_tiket'], 0, ',', '.') : 'Gratis'; ?>
                        </span>
                    </div>
                </article>
            </div>
            <?php endwhile; ?>
        </div>
    </div>
</section>

<!-- FOOTER -->
<footer>
    <div class="container-fluid px-4 px-lg-5 d-flex flex-column flex-md-row justify-content-between align-items-center gap-3">
        <div class="text-center text-md-start">
            <strong class="font-serif" style="color: var(--ink); font-size: 1.15rem;">SUMBA TIMUR.</strong>
            <div class="mt-1">Responsi Praktikum Pemrograman Geospasial: Web 2026 • Sarjana Terapan SIG — UGM</div>
        </div>
        <div class="text-center text-md-end">
            <div>Dibuat oleh <strong style="color: var(--ink);">Engelika Adriana Patinduka</strong></div>
            <div>25/568101/SV/27362</div>
        </div>
    </div>
</footer>

</body>
</html>