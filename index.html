
<?php
require_once "database.php";

// ==========================================
// 1. MENGAMBIL DATA ALTERNATIF DAN KRITERIA
// ==========================================

$query_alternatif = mysqli_query(
    $conn,
    "SELECT * FROM alternatif
     WHERE status = 'aktif'
     ORDER BY id_alternatif ASC"
);

$query_kriteria = mysqli_query(
    $conn,
    "SELECT * FROM kriteria
     WHERE status = 'aktif'
     ORDER BY id_kriteria ASC"
);

if (!$query_alternatif || !$query_kriteria) {
    die("Gagal mengambil data: " . mysqli_error($conn));
}

$alternatif = [];
$kriteria = [];

while ($data = mysqli_fetch_assoc($query_alternatif)) {
    $alternatif[] = $data;
}

while ($data = mysqli_fetch_assoc($query_kriteria)) {
    $kriteria[] = $data;
}

// ==========================================
// 2. FOTO DESTINASI WISATA
// ==========================================

$fotoDestinasi = [
    'Bunaken' => [
        'gambar' => 'https://b2813297.smushcdn.com/2813297/wp-content/uploads/2023/08/Bunaken-Drone-1024x562.jpg?lossy=1&strip=0&webp=1',
        'deskripsi' => 'Keindahan pulau dan taman laut Bunaken.'
    ],

    'Pantai Paal' => [
        'gambar' => 'https://dynamic-media-cdn.tripadvisor.com/media/photo-o/14/59/cd/51/pantai-paal.jpg?h=800&s=1&w=1400',
        'deskripsi' => 'Pantai berpasir putih dengan air laut jernih.'
    ],

    'Selat Lembeh' => [
        'gambar' => 'https://assets-a1.kompasiana.com/items/album/2017/07/31/dscn6902-jpg-597f58191b16244e111b6e62.jpg',
        'deskripsi' => 'Panorama perairan dan ekowisata Pulau Lembeh.'
    ],

    'Batu Angus' => [
        'gambar' => 'https://commons.wikimedia.org/wiki/Special:FilePath/Senja_di_Taman_Wisata_Alam_Batu_Angus,_Kota_Bitung,_Sulawesi_Utara.jpg?width=1280',
        'deskripsi' => 'Pemandangan pesisir dengan bebatuan vulkanik.'
    ],

    'Pantai Batu Buaya' => [
        'gambar' => 'https://assets.pikiran-rakyat.com/crop/0x0%3A0x0/720x0/webp/photo/2024/05/11/2421231123.jpeg',
        'deskripsi' => 'Keindahan pantai di Kabupaten Bolaang Mongondow Timur.'
    ]
];

// Foto utama halaman
$fotoHero = $fotoDestinasi['Bunaken']['gambar'];

?>

<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>SULUT WONDERVYN | Jelajahi Keindahan Wisata Sulawesi Utara</title>

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>

    <link href="https://fonts.googleapis.com/css2?family=DM+Sans:wght@400;500;600;700;800&family=Playfair+Display:wght@600;700;800&display=swap" rel="stylesheet">

    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        html {
            scroll-behavior: smooth;
            scroll-padding-top: 85px;
        }

        body {
            font-family: 'DM Sans', sans-serif;
            background: #f8f8f2;
            color: #26372d;
        }

        :root {
            --green-dark: #183d2b;
            --green-main: #386b45;
            --green-light: #e8efe5;
            --cream: #f8f8f2;
            --text-muted: #718075;
            --white: #ffffff;
        }

        /* =================================
           NAVBAR
        ================================= */

        .navbar {
            width: 100%;
            background: rgba(255, 255, 255, 0.97);
            position: sticky;
            top: 0;
            z-index: 1000;
            box-shadow: 0 2px 15px rgba(0, 0, 0, 0.05);
        }

        .nav-container {
            max-width: 1200px;
            margin: auto;
            padding: 0 25px;
            min-height: 76px;
            display: flex;
            justify-content: space-between;
            align-items: center;
        }

        .logo {
            text-decoration: none;
            color: var(--green-dark);
            font-size: 19px;
            font-weight: 800;
            letter-spacing: -0.5px;
        }

        .logo span {
            color: var(--green-main);
        }

        .nav-links {
            display: flex;
            align-items: center;
            gap: 30px;
        }

        .nav-links a {
            text-decoration: none;
            color: #526257;
            font-size: 14px;
            font-weight: 600;
            transition: 0.2s;
        }

        .nav-links a:hover {
            color: var(--green-main);
        }

        .nav-links .nav-button {
            background: var(--green-main);
            color: white;
            padding: 12px 19px;
            border-radius: 8px;
        }

        .nav-links .nav-button:hover {
            background: var(--green-dark);
            color: white;
        }

        /* =================================
           HERO SECTION
        ================================= */

        .hero {
            min-height: 570px;
            position: relative;
            display: flex;
            align-items: center;
            background-image:
                linear-gradient(
                    90deg,
                    rgba(13, 39, 25, 0.85) 0%,
                    rgba(13, 39, 25, 0.55) 55%,
                    rgba(13, 39, 25, 0.15) 100%
                ),
                url('<?= htmlspecialchars($fotoHero); ?>');

            background-size: cover;
            background-position: center;
        }

        .hero-content {
            width: 90%;
            max-width: 1200px;
            margin: auto;
            padding: 80px 0;
            color: white;
        }

        .hero-label {
            display: inline-block;
            padding: 9px 15px;
            border: 1px solid rgba(255, 255, 255, 0.5);
            border-radius: 30px;
            font-size: 12px;
            letter-spacing: 1px;
            text-transform: uppercase;
            margin-bottom: 23px;
            background: rgba(255, 255, 255, 0.12);
        }

        .hero h1 {
            font-family: 'Playfair Display', serif;
            font-size: clamp(38px, 5.5vw, 65px);
            line-height: 1.15;
            max-width: 720px;
            margin-bottom: 20px;
        }

        .hero h1 span {
            color: #c7dfad;
        }

        .hero p {
            max-width: 590px;
            color: #edf4eb;
            font-size: 16px;
            line-height: 1.8;
            margin-bottom: 30px;
        }

        .hero-buttons {
            display: flex;
            flex-wrap: wrap;
            gap: 13px;
        }

        .button-primary,
        .button-outline {
            display: inline-block;
            padding: 14px 23px;
            border-radius: 8px;
            text-decoration: none;
            font-weight: 700;
            font-size: 14px;
            transition: 0.2s;
        }

        .button-primary {
            background: #c5dda9;
            color: #183d2b;
        }

        .button-primary:hover {
            background: white;
            transform: translateY(-2px);
        }

        .button-outline {
            color: white;
            border: 1px solid rgba(255, 255, 255, 0.8);
        }

        .button-outline:hover {
            background: white;
            color: var(--green-dark);
        }

        /* =================================
           STATISTIK
        ================================= */

        .stats {
            max-width: 1100px;
            margin: -38px auto 0;
            position: relative;
            z-index: 2;
            width: 90%;
            background: white;
            border-radius: 14px;
            padding: 25px 20px;
            display: grid;
            grid-template-columns: repeat(3, 1fr);
            box-shadow: 0 8px 30px rgba(30, 60, 40, 0.09);
        }

        .stat-item {
            text-align: center;
            padding: 8px;
            border-right: 1px solid #e8eee7;
        }

        .stat-item:last-child {
            border-right: none;
        }

        .stat-item h2 {
            color: var(--green-main);
            font-size: 29px;
            margin-bottom: 3px;
        }

        .stat-item p {
            color: var(--text-muted);
            font-size: 13px;
            font-weight: 600;
        }

        /* =================================
           CONTAINER DAN SECTION
        ================================= */

        .container {
            width: 90%;
            max-width: 1150px;
            margin: auto;
        }

        .section {
            padding: 85px 0 20px;
        }

        .section-heading {
            text-align: center;
            margin-bottom: 40px;
        }

        .section-label {
            display: inline-block;
            color: var(--green-main);
            background: var(--green-light);
            padding: 7px 14px;
            border-radius: 30px;
            font-size: 11px;
            font-weight: 800;
            letter-spacing: 1px;
            text-transform: uppercase;
            margin-bottom: 13px;
        }

        .section-heading h2 {
            font-family: 'Playfair Display', serif;
            font-size: 35px;
            color: var(--green-dark);
            margin-bottom: 12px;
        }

        .section-heading p {
            max-width: 650px;
            margin: auto;
            color: var(--text-muted);
            font-size: 14px;
            line-height: 1.8;
        }

        /* =================================
           KARTU DESTINASI
        ================================= */

        .destination-grid {
            display: grid;
            grid-template-columns: repeat(3, 1fr);
            gap: 23px;
        }

        .destination-card {
            background: white;
            border-radius: 13px;
            overflow: hidden;
            border: 1px solid #e9eee7;
            transition: 0.25s;
        }

        .destination-card:hover {
            transform: translateY(-6px);
            box-shadow: 0 12px 30px rgba(25, 60, 35, 0.10);
        }

        .destination-image {
            width: 100%;
            height: 220px;
            object-fit: cover;
            display: block;
            background: #e8efe5;
        }

        .destination-info {
            padding: 20px;
        }

        .destination-code {
            display: inline-block;
            color: var(--green-main);
            background: var(--green-light);
            padding: 5px 10px;
            border-radius: 5px;
            font-size: 11px;
            font-weight: 800;
            margin-bottom: 12px;
        }

        .destination-info h3 {
            font-family: 'Playfair Display', serif;
            font-size: 21px;
            color: var(--green-dark);
            margin-bottom: 8px;
        }

        .destination-info p {
            color: var(--text-muted);
            font-size: 13px;
            line-height: 1.7;
        }

        .destination-location {
            display: block;
            margin-top: 13px;
            color: var(--green-main);
            font-size: 12px;
            font-weight: 700;
        }

        .empty-destination {
            grid-column: 1 / -1;
            padding: 30px;
            background: white;
            border-radius: 10px;
            text-align: center;
            color: var(--text-muted);
        }

        /* =================================
           TENTANG SISTEM
        ================================= */

        .about-section {
            padding: 85px 0;
        }

        .about-box {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 45px;
            align-items: center;
            background: #eaf0e6;
            padding: 45px;
            border-radius: 17px;
        }

        .about-content h2 {
            font-family: 'Playfair Display', serif;
            color: var(--green-dark);
            font-size: 32px;
            margin-bottom: 17px;
        }

        .about-content p {
            color: #58695d;
            font-size: 14px;
            line-height: 1.9;
            margin-bottom: 15px;
        }

        .about-image {
            width: 100%;
            height: 310px;
            object-fit: cover;
            border-radius: 12px;
        }

        .about-link {
            display: inline-block;
            margin-top: 10px;
            padding: 13px 20px;
            background: var(--green-main);
            color: white;
            border-radius: 7px;
            text-decoration: none;
            font-size: 13px;
            font-weight: 700;
        }

        .about-link:hover {
            background: var(--green-dark);
        }

        /* =================================
           KRITERIA
        ================================= */

        .criteria-section {
            padding: 40px 0 85px;
        }

        .criteria-grid {
            display: grid;
            grid-template-columns: repeat(2, 1fr);
            gap: 14px;
        }

        .criteria-card {
            display: flex;
            align-items: center;
            gap: 15px;
            padding: 19px;
            background: white;
            border: 1px solid #e7ece5;
            border-radius: 10px;
        }

        .criteria-icon {
            width: 43px;
            height: 43px;
            flex-shrink: 0;
            display: flex;
            justify-content: center;
            align-items: center;
            background: var(--green-light);
            border-radius: 10px;
            color: var(--green-main);
            font-size: 18px;
            font-weight: bold;
        }

        .criteria-card h3 {
            color: var(--green-dark);
            font-size: 14px;
            margin-bottom: 4px;
        }

        .criteria-card p {
            color: var(--text-muted);
            font-size: 12px;
        }

        .criteria-type {
            margin-left: auto;
            padding: 6px 9px;
            border-radius: 20px;
            font-size: 10px;
            font-weight: 800;
            white-space: nowrap;
        }

        .benefit {
            background: #e4f2e4;
            color: #387345;
        }

        .cost {
            background: #fff0dc;
            color: #a76a20;
        }

        /* =================================
           CTA
        ================================= */

        .cta {
            background: var(--green-dark);
            color: white;
            text-align: center;
            padding: 55px 25px;
            border-radius: 16px;
            margin-bottom: 85px;
        }

        .cta h2 {
            font-family: 'Playfair Display', serif;
            font-size: 31px;
            margin-bottom: 12px;
        }

        .cta p {
            color: #d8e5d9;
            font-size: 14px;
            line-height: 1.8;
            max-width: 600px;
            margin: auto auto 22px;
        }

        .cta a {
            display: inline-block;
            background: #c5dda9;
            color: var(--green-dark);
            padding: 14px 24px;
            text-decoration: none;
            border-radius: 8px;
            font-weight: 800;
            font-size: 13px;
        }

        .cta a:hover {
            background: white;
        }

        /* =================================
           FOOTER
        ================================= */

        footer {
            background: #142f22;
            color: #d7e2d8;
            padding: 35px 20px;
            text-align: center;
        }

        footer h3 {
            font-family: 'Playfair Display', serif;
            color: white;
            font-size: 22px;
            margin-bottom: 9px;
        }

        footer p {
            font-size: 12px;
            line-height: 1.8;
        }

        .footer-credit {
            margin-top: 15px;
            color: #aebfb0;
            font-size: 11px;
        }

        .footer-credit a {
            color: #c5dda9;
            text-decoration: none;
        }

        /* =================================
           RESPONSIVE
        ================================= */

        @media (max-width: 850px) {
            .destination-grid {
                grid-template-columns: repeat(2, 1fr);
            }

            .about-box {
                grid-template-columns: 1fr;
            }

            .about-image {
                height: 260px;
            }
        }

        @media (max-width: 650px) {
            .nav-container {
                padding: 15px 5%;
                align-items: flex-start;
                flex-direction: column;
                gap: 14px;
            }

            .nav-links {
                width: 100%;
                gap: 17px;
                flex-wrap: wrap;
            }

            .nav-links a {
                font-size: 12px;
            }

            .nav-links .nav-button {
                padding: 9px 12px;
            }

            .hero {
                min-height: 510px;
                background-position: center;
            }

            .hero-content {
                padding: 65px 0;
            }

            .hero h1 {
                font-size: 39px;
            }

            .hero p {
                font-size: 14px;
            }

            .stats {
                grid-template-columns: 1fr;
                margin-top: -20px;
                padding: 15px;
            }

            .stat-item {
                border-right: none;
                border-bottom: 1px solid #e8eee7;
                padding: 13px;
            }

            .stat-item:last-child {
                border-bottom: none;
            }

            .stat-item h2 {
                font-size: 25px;
            }

            .section {
                padding-top: 65px;
            }

            .section-heading h2 {
                font-size: 28px;
            }

            .destination-grid {
                grid-template-columns: 1fr;
            }

            .destination-image {
                height: 230px;
            }

            .about-box {
                padding: 25px;
            }

            .about-content h2 {
                font-size: 27px;
            }

            .criteria-grid {
                grid-template-columns: 1fr;
            }

            .criteria-card {
                padding: 14px;
            }

            .criteria-type {
                font-size: 9px;
            }

            .cta h2 {
                font-size: 26px;
            }
        }
    </style>
</head>

<body>

<!-- =====================================
     NAVBAR
===================================== -->

<nav class="navbar">
    <div class="nav-container">

        <a href="index.php" class="logo">
            SULUT<span>WONDERVYN</span>.
        </a>

        <div class="nav-links">
            <a href="index.php">Beranda</a>
            <a href="#destinasi">Destinasi</a>
            <a href="#tentang">Tentang</a>
            <a href="#kriteria">Kriteria</a>
            <a href="form_penilaian.php">Isi Penilaian</a>
            <a href="hasil_rekomendasi.php" class="nav-button">
                Hasil Rekomendasi
            </a>
        </div>

    </div>
</nav>

<!-- =====================================
     HERO
===================================== -->

<section class="hero" id="beranda">

    <div class="hero-content">

        <span class="hero-label">
            Explore North Sulawesi
        </span>

        <h1>
            Temukan Keindahan
            <span>Wisata Sulawesi Utara</span>
        </h1>

        <p>
            Jelajahi pesona alam Sulawesi Utara dan temukan destinasi
            wisata yang sesuai dengan preferensimu melalui sistem
            rekomendasi berbasis Fuzzy Simple Additive Weighting.
        </p>

        <div class="hero-buttons">

            <a href="#destinasi" class="button-primary">
                Jelajahi Destinasi
            </a>

            <a href="hasil_rekomendasi.php" class="button-outline">
                Lihat Rekomendasi
            </a>

        </div>

    </div>

</section>

<!-- =====================================
     STATISTIK
===================================== -->

<section class="stats">

    <div class="stat-item">
        <h2><?= count($alternatif); ?></h2>
        <p>Destinasi Wisata</p>
    </div>

    <div class="stat-item">
        <h2><?= count($kriteria); ?></h2>
        <p>Kriteria Penilaian</p>
    </div>

    <div class="stat-item">
        <h2>Fuzzy SAW</h2>
        <p>Metode Pengambilan Keputusan</p>
    </div>

</section>

<main>

    <!-- =================================
         DESTINASI WISATA
    ================================== -->

    <section class="section container" id="destinasi">

        <div class="section-heading">

            <span class="section-label">
                Explore Destinations
            </span>

            <h2>Destinasi Pilihan</h2>

            <p>
                Kenali berbagai destinasi wisata yang menjadi alternatif
                dalam sistem pendukung keputusan rekomendasi wisata
                Sulawesi Utara.
            </p>

        </div>

        <div class="destination-grid">

            <?php if (count($alternatif) > 0): ?>

                <?php foreach ($alternatif as $data): ?>

                    <?php
                    $nama = $data['nama_alternatif'];

                    $foto = $fotoDestinasi[$nama]['gambar']
                        ?? $fotoHero;

                    $deskripsi = $fotoDestinasi[$nama]['deskripsi']
                        ?? 'Salah satu alternatif destinasi wisata di Sulawesi Utara.';
                    ?>

                    <article class="destination-card">

                        <img
                            src="<?= htmlspecialchars($foto); ?>"
                            alt="<?= htmlspecialchars($nama); ?>"
                            class="destination-image"
                            loading="lazy"
                        >

                        <div class="destination-info">

                            <span class="destination-code">
                                <?= htmlspecialchars($data['kode_alternatif']); ?>
                            </span>

                            <h3>
                                <?= htmlspecialchars($nama); ?>
                            </h3>

                            <p>
                                <?= htmlspecialchars($deskripsi); ?>
                            </p>

                            <span class="destination-location">
                                &#9906;
                                <?= htmlspecialchars($data['lokasi']); ?>
                            </span>

                        </div>

                    </article>

                <?php endforeach; ?>

            <?php else: ?>

                <div class="empty-destination">
                    Belum ada destinasi wisata yang tersedia.
                </div>

            <?php endif; ?>

        </div>

    </section>

    <!-- =================================
         TENTANG SISTEM
    ================================== -->

    <section class="about-section container" id="tentang">

        <div class="about-box">

            <div class="about-content">

                <span class="section-label">
                    About The System
                </span>

                <h2>
                    Menentukan Destinasi Wisata dengan Lebih Terarah
                </h2>

                <p>
                    Sulawesi Utara memiliki beragam destinasi wisata
                    dengan karakteristik dan daya tarik yang berbeda.
                    Setiap pengunjung juga memiliki preferensi tersendiri
                    dalam menentukan tujuan wisata.
                </p>

                <p>
                    Website ini dikembangkan sebagai Sistem Pendukung
                    Keputusan untuk memberikan rekomendasi dan
                    pemeringkatan destinasi wisata berdasarkan penilaian
                    pengunjung.
                </p>

                <p>
                    Metode Fuzzy Simple Additive Weighting (Fuzzy SAW)
                    digunakan untuk mengolah penilaian alternatif dan
                    tingkat kepentingan kriteria sehingga menghasilkan
                    nilai preferensi setiap destinasi.
                </p>

                <a href="form_penilaian.php" class="about-link">
                    Berikan Penilaian
                </a>

            </div>

            <div>
                <img
                    src="https://b2813297.smushcdn.com/2813297/wp-content/uploads/2023/08/Bunaken-Drone-1024x562.jpg?lossy=1&strip=0&webp=1"
                    alt="Pemandangan Pulau Bunaken dari udara"
                    class="about-image"
                    loading="lazy"
                >
            </div>

        </div>

    </section>

    <!-- =================================
         KRITERIA PENILAIAN
    ================================== -->

    <section class="criteria-section container" id="kriteria">

        <div class="section-heading">

            <span class="section-label">
                Assessment Criteria
            </span>

            <h2>Kriteria Penilaian</h2>

            <p>
                Setiap destinasi dinilai berdasarkan tujuh kriteria
                yang digunakan dalam proses perhitungan Fuzzy SAW.
            </p>

        </div>

        <div class="criteria-grid">

            <?php if (count($kriteria) > 0): ?>

                <?php foreach ($kriteria as $index => $krit): ?>

                    <?php
                    $jenis = strtolower(trim($krit['jenis']));
                    $kelas = $jenis === 'cost' ? 'cost' : 'benefit';
                    ?>

                    <div class="criteria-card">

                        <div class="criteria-icon">
                            <?= htmlspecialchars($krit['kode_kriteria']); ?>
                        </div>

                        <div>
                            <h3>
                                <?= htmlspecialchars($krit['nama_kriteria']); ?>
                            </h3>

                            <p>
                                Jenis kriteria:
                                <?= htmlspecialchars(ucfirst($jenis)); ?>
                            </p>
                        </div>

                        <span class="criteria-type <?= $kelas; ?>">
                            <?= strtoupper($jenis); ?>
                        </span>

                    </div>

                <?php endforeach; ?>

            <?php else: ?>

                <div class="empty-destination">
                    Belum ada kriteria penilaian yang tersedia.
                </div>

            <?php endif; ?>

        </div>

    </section>

    <!-- =================================
         CALL TO ACTION
    ================================== -->

    <section class="container">

        <div class="cta">

            <h2>Sudah Pernah Mengunjungi Destinasi Ini?</h2>

            <p>
                Bagikan pengalaman dan penilaianmu untuk membantu
                sistem menghasilkan rekomendasi destinasi wisata
                berdasarkan preferensi para pengunjung.
            </p>

            <a href="form_penilaian.php">
                Mulai Isi Penilaian
            </a>

        </div>

    </section>

</main>

<!-- =====================================
     FOOTER
===================================== -->

<footer>

    <h3>SULUT WONDERVYN</h3>

    <p>
        Sistem Pendukung Keputusan Rekomendasi dan Pemeringkatan
        Destinasi Wisata di Sulawesi Utara
    </p>

    <p>
        Menggunakan Metode Fuzzy Simple Additive Weighting
    </p>

    <p style="margin-top: 15px;">
        &copy; 2026 SULUT WONDERVYN
    </p>

    <div class="footer-credit">
        Foto destinasi:
        <a href="https://murexresorts.com/diving-bunaken/" target="_blank" rel="noopener">Bunaken</a> ·
        <a href="https://www.tripadvisor.com/Attraction_Review-g297721-d10628373-Reviews-Paal_Beach-Manado_North_Sulawesi_Sulawesi.html" target="_blank" rel="noopener">Pantai Paal</a> ·
        <a href="https://www.kompasiana.com/amp/lisaselv/597f62ab2f283c543c6e8f62/mengintip-pintu-kota-di-pulau-lembeh" target="_blank" rel="noopener">Lembeh</a> ·
        <a href="https://commons.wikimedia.org/wiki/File:Senja_di_Taman_Wisata_Alam_Batu_Angus,_Kota_Bitung,_Sulawesi_Utara.jpg" target="_blank" rel="noopener">Batu Angus (Foto: JLingkubi)</a>
        (<a href="https://creativecommons.org/licenses/by-sa/4.0/" target="_blank" rel="noopener">CC BY-SA 4.0</a>) ·
        <a href="https://boltim.pikiran-rakyat.com/wisata/pr-3088073699/sepuluh-tempat-wisata-paling-terkenal-di-kabupaten-boltim-surga-dunia-di-timur-sulut-wajib-dikunjungi" target="_blank" rel="noopener">Batu Buaya</a>.
        Hak cipta foto mengikuti ketentuan masing-masing sumber.
    </div>

</footer>

</body>
</html>
