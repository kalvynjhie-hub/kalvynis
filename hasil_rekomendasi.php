
<?php
require_once "database.php";

// ==========================================
// 1. MENGAMBIL DATA ALTERNATIF DAN KRITERIA
// ==========================================

$queryAlternatif = mysqli_query(
    $conn,
    "SELECT * FROM alternatif
     WHERE status = 'aktif'
     ORDER BY id_alternatif ASC"
);

$queryKriteria = mysqli_query(
    $conn,
    "SELECT * FROM kriteria
     WHERE status = 'aktif'
     ORDER BY id_kriteria ASC"
);

if (!$queryAlternatif || !$queryKriteria) {
    die("Gagal mengambil data: " . mysqli_error($conn));
}

$alternatif = [];
$kriteria = [];

while ($row = mysqli_fetch_assoc($queryAlternatif)) {
    $alternatif[] = $row;
}

while ($row = mysqli_fetch_assoc($queryKriteria)) {
    $kriteria[] = $row;
}

// ==========================================
// 2. MENGHITUNG JUMLAH RESPONDEN
// ==========================================

$queryResponden = mysqli_query(
    $conn,
    "SELECT COUNT(*) AS jumlah FROM responden"
);

if (!$queryResponden) {
    die("Gagal menghitung responden: " . mysqli_error($conn));
}

$dataResponden = mysqli_fetch_assoc($queryResponden);
$jumlahResponden = (int) $dataResponden['jumlah'];

// ==========================================
// 3. FOTO DESTINASI WISATA
// ==========================================

$fotoDestinasi = [
    'Bunaken' => 'https://b2813297.smushcdn.com/2813297/wp-content/uploads/2023/08/Bunaken-Drone-1024x562.jpg?lossy=1&strip=0&webp=1',

    'Pantai Paal' => 'https://dynamic-media-cdn.tripadvisor.com/media/photo-o/14/59/cd/51/pantai-paal.jpg?h=800&s=1&w=1400',

    'Selat Lembeh' => 'https://assets-a1.kompasiana.com/items/album/2017/07/31/dscn6902-jpg-597f58191b16244e111b6e62.jpg',

    'Batu Angus' => 'https://commons.wikimedia.org/wiki/Special:FilePath/Senja_di_Taman_Wisata_Alam_Batu_Angus,_Kota_Bitung,_Sulawesi_Utara.jpg?width=1280',

    'Pantai Batu Buaya' => 'https://assets.pikiran-rakyat.com/crop/0x0%3A0x0/720x0/webp/photo/2024/05/11/2421231123.jpeg'
];

// ==========================================
// 4. FUNGSI KONVERSI TFN
// ==========================================

function konversiTFN($nilai)
{
    $skalaTFN = [
        1 => [1, 1, 2],
        2 => [1, 2, 3],
        3 => [2, 3, 4],
        4 => [3, 4, 5],
        5 => [4, 5, 5]
    ];

    return $skalaTFN[$nilai] ?? null;
}

// ==========================================
// 5. AGREGASI PENILAIAN ALTERNATIF
// ==========================================

$queryPenilaian = mysqli_query(
    $conn,
    "SELECT id_alternatif, id_kriteria, nilai
     FROM penilaian"
);

if (!$queryPenilaian) {
    die("Gagal mengambil penilaian: " . mysqli_error($conn));
}

$dataFuzzy = [];

while ($data = mysqli_fetch_assoc($queryPenilaian)) {
    $idAlternatif = (int) $data['id_alternatif'];
    $idKriteria = (int) $data['id_kriteria'];

    $tfn = konversiTFN((int) $data['nilai']);

    if ($tfn !== null) {
        $dataFuzzy[$idAlternatif][$idKriteria][] = $tfn;
    }
}

$agregasiFuzzy = [];
$dataLengkap = count($alternatif) > 0 && count($kriteria) > 0;

foreach ($alternatif as $alt) {
    $idAlternatif = (int) $alt['id_alternatif'];

    foreach ($kriteria as $krit) {
        $idKriteria = (int) $krit['id_kriteria'];

        $daftarNilai = $dataFuzzy[$idAlternatif][$idKriteria] ?? [];
        $jumlah = count($daftarNilai);

        if ($jumlah === 0) {
            $dataLengkap = false;
            continue;
        }

        $totalA = 0;
        $totalB = 0;
        $totalC = 0;

        foreach ($daftarNilai as $tfn) {
            $totalA += $tfn[0];
            $totalB += $tfn[1];
            $totalC += $tfn[2];
        }

        $agregasiFuzzy[$idAlternatif][$idKriteria] = [
            'a' => $totalA / $jumlah,
            'b' => $totalB / $jumlah,
            'c' => $totalC / $jumlah
        ];
    }
}

// ==========================================
// 6. AGREGASI KEPENTINGAN KRITERIA
// ==========================================

$queryKepentingan = mysqli_query(
    $conn,
    "SELECT id_kriteria, nilai
     FROM kepentingan_kriteria"
);

if (!$queryKepentingan) {
    die("Gagal mengambil kepentingan kriteria: " . mysqli_error($conn));
}

$dataKepentingan = [];

while ($data = mysqli_fetch_assoc($queryKepentingan)) {
    $idKriteria = (int) $data['id_kriteria'];

    $tfn = konversiTFN((int) $data['nilai']);

    if ($tfn !== null) {
        $dataKepentingan[$idKriteria][] = $tfn;
    }
}

$agregasiKepentingan = [];

foreach ($kriteria as $krit) {
    $idKriteria = (int) $krit['id_kriteria'];

    $daftarNilai = $dataKepentingan[$idKriteria] ?? [];
    $jumlah = count($daftarNilai);

    if ($jumlah === 0) {
        $dataLengkap = false;
        continue;
    }

    $totalA = 0;
    $totalB = 0;
    $totalC = 0;

    foreach ($daftarNilai as $tfn) {
        $totalA += $tfn[0];
        $totalB += $tfn[1];
        $totalC += $tfn[2];
    }

    $agregasiKepentingan[$idKriteria] = [
        'a' => $totalA / $jumlah,
        'b' => $totalB / $jumlah,
        'c' => $totalC / $jumlah
    ];
}

// ==========================================
// 7. DEFUZZIFIKASI DAN NORMALISASI BOBOT
// ==========================================

$hasilBobot = [];
$totalDefuzzifikasi = 0;

foreach ($kriteria as $krit) {
    $idKriteria = (int) $krit['id_kriteria'];

    if (!isset($agregasiKepentingan[$idKriteria])) {
        continue;
    }

    $hasil = $agregasiKepentingan[$idKriteria];

    $defuzzifikasi = (
        $hasil['a'] +
        $hasil['b'] +
        $hasil['c']
    ) / 3;

    $hasilBobot[$idKriteria] = $defuzzifikasi;
    $totalDefuzzifikasi += $defuzzifikasi;
}

$bobotNormalisasi = [];

if ($totalDefuzzifikasi > 0) {
    foreach ($hasilBobot as $idKriteria => $nilai) {
        $bobotNormalisasi[$idKriteria] =
            $nilai / $totalDefuzzifikasi;
    }
} else {
    $dataLengkap = false;
}

// ==========================================
// 8. DEFUZZIFIKASI MATRIKS KEPUTUSAN
// ==========================================

$matriksKeputusan = [];

foreach ($alternatif as $alt) {
    $idAlternatif = (int) $alt['id_alternatif'];

    foreach ($kriteria as $krit) {
        $idKriteria = (int) $krit['id_kriteria'];

        if (!isset($agregasiFuzzy[$idAlternatif][$idKriteria])) {
            $dataLengkap = false;
            continue;
        }

        $hasil = $agregasiFuzzy[$idAlternatif][$idKriteria];

        $matriksKeputusan[$idAlternatif][$idKriteria] =
            (
                $hasil['a'] +
                $hasil['b'] +
                $hasil['c']
            ) / 3;
    }
}

// ==========================================
// 9. NORMALISASI SAW
// ==========================================

$matriksNormalisasi = [];

foreach ($kriteria as $krit) {
    $idKriteria = (int) $krit['id_kriteria'];
    $nilaiKolom = [];

    foreach ($alternatif as $alt) {
        $idAlternatif = (int) $alt['id_alternatif'];

        if (isset($matriksKeputusan[$idAlternatif][$idKriteria])) {
            $nilaiKolom[] =
                $matriksKeputusan[$idAlternatif][$idKriteria];
        }
    }

    if (count($nilaiKolom) === 0) {
        $dataLengkap = false;
        continue;
    }

    $maksimum = max($nilaiKolom);
    $minimum = min($nilaiKolom);

    foreach ($alternatif as $alt) {
        $idAlternatif = (int) $alt['id_alternatif'];

        if (!isset($matriksKeputusan[$idAlternatif][$idKriteria])) {
            continue;
        }

        $nilai = $matriksKeputusan[$idAlternatif][$idKriteria];
        $jenis = strtolower(trim($krit['jenis']));

        if ($jenis === 'benefit') {
            $normalisasi = $maksimum > 0
                ? $nilai / $maksimum
                : 0;
        } elseif ($jenis === 'cost') {
            $normalisasi = $nilai > 0
                ? $minimum / $nilai
                : 0;
        } else {
            $normalisasi = 0;
            $dataLengkap = false;
        }

        $matriksNormalisasi[$idAlternatif][$idKriteria] =
            $normalisasi;
    }
}

// ==========================================
// 10. MENGHITUNG NILAI PREFERENSI
// ==========================================

$hasilPeringkat = [];

if ($dataLengkap && count($alternatif) > 0 && count($kriteria) > 0) {
    foreach ($alternatif as $alt) {
        $idAlternatif = (int) $alt['id_alternatif'];
        $totalPreferensi = 0;

        foreach ($kriteria as $krit) {
            $idKriteria = (int) $krit['id_kriteria'];

            $bobot = $bobotNormalisasi[$idKriteria];
            $normalisasi =
                $matriksNormalisasi[$idAlternatif][$idKriteria];

            $totalPreferensi += $bobot * $normalisasi;
        }

        $hasilPeringkat[] = [
            'nama_alternatif' => $alt['nama_alternatif'],
            'lokasi' => $alt['lokasi'],
            'nilai_preferensi' => $totalPreferensi
        ];
    }

    usort($hasilPeringkat, function ($a, $b) {
        return $b['nilai_preferensi'] <=> $a['nilai_preferensi'];
    });
}

// ==========================================
// 11. REKOMENDASI UTAMA
// ==========================================

$rekomendasiUtama = count($hasilPeringkat) > 0
    ? $hasilPeringkat[0]
    : null;

$fotoRekomendasi = $rekomendasiUtama !== null
    ? ($fotoDestinasi[$rekomendasiUtama['nama_alternatif']] ?? '')
    : '';

?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Hasil Rekomendasi | SULUT WONDER</title>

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

        :root {
            --green-dark: #183d2b;
            --green-main: #386b45;
            --green-light: #e8efe5;
            --cream: #f8f8f2;
            --text-muted: #718075;
            --white: #ffffff;
        }

        body {
            font-family: 'DM Sans', sans-serif;
            background: var(--cream);
            color: #26372d;
            line-height: 1.6;
        }

        /* NAVBAR */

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
            gap: 25px;
        }

        .nav-links a {
            text-decoration: none;
            color: #526257;
            font-size: 13px;
            font-weight: 600;
            transition: 0.2s;
        }

        .nav-links a:hover,
        .nav-links a.aktif {
            color: var(--green-main);
        }

        .nav-links .nav-button {
            background: var(--green-main);
            color: white;
            padding: 12px 18px;
            border-radius: 8px;
        }

        .nav-links .nav-button:hover {
            background: var(--green-dark);
            color: white;
        }

        /* HERO */

        .hero {
            background:
                linear-gradient(
                    90deg,
                    rgba(13, 39, 25, 0.88),
                    rgba(13, 39, 25, 0.58)
                ),
                url('https://b2813297.smushcdn.com/2813297/wp-content/uploads/2023/08/Bunaken-Drone-1024x562.jpg?lossy=1&strip=0&webp=1');

            background-size: cover;
            background-position: center;
            padding: 75px 5%;
            color: white;
        }

        .hero-content {
            max-width: 1150px;
            margin: auto;
        }

        .hero-label {
            display: inline-block;
            padding: 8px 14px;
            border: 1px solid rgba(255, 255, 255, 0.5);
            border-radius: 30px;
            font-size: 11px;
            letter-spacing: 1px;
            text-transform: uppercase;
            margin-bottom: 17px;
        }

        .hero h1 {
            font-family: 'Playfair Display', serif;
            font-size: clamp(34px, 5vw, 53px);
            line-height: 1.2;
            margin-bottom: 14px;
        }

        .hero p {
            color: #edf4eb;
            max-width: 650px;
            font-size: 15px;
            line-height: 1.8;
        }

        /* CONTAINER */

        .container {
            width: 90%;
            max-width: 1150px;
            margin: 40px auto 65px;
        }

        .intro {
            margin-bottom: 28px;
        }

        .section-label {
            display: inline-block;
            color: var(--green-main);
            background: var(--green-light);
            padding: 7px 13px;
            border-radius: 30px;
            font-size: 10px;
            font-weight: 800;
            letter-spacing: 1px;
            text-transform: uppercase;
            margin-bottom: 12px;
        }

        .intro h2 {
            font-family: 'Playfair Display', serif;
            color: var(--green-dark);
            font-size: 29px;
            margin-bottom: 8px;
        }

        .intro p {
            color: var(--text-muted);
            max-width: 850px;
            font-size: 14px;
            line-height: 1.8;
        }

        /* STATISTIK */

        .statistik {
            display: grid;
            grid-template-columns: repeat(3, 1fr);
            gap: 20px;
            margin-bottom: 30px;
        }

        .statistik-item {
            background: white;
            padding: 23px;
            border-radius: 12px;
            border: 1px solid #e7ece5;
            box-shadow: 0 4px 15px rgba(30, 60, 40, 0.04);
        }

        .statistik-item .angka {
            color: var(--green-main);
            font-size: 30px;
            font-weight: 800;
            margin-bottom: 4px;
        }

        .statistik-item p {
            color: var(--text-muted);
            font-size: 13px;
            font-weight: 600;
        }

        /* REKOMENDASI UTAMA */

        .rekomendasi {
            display: grid;
            grid-template-columns: 1fr 0.9fr;
            gap: 30px;
            align-items: center;
            background: white;
            padding: 25px;
            border-radius: 15px;
            border: 1px solid #e2eade;
            margin-bottom: 30px;
            box-shadow: 0 5px 20px rgba(30, 60, 40, 0.06);
        }

        .rekomendasi-info {
            padding: 12px;
        }

        .label-utama {
            display: inline-block;
            background: #e8efe5;
            color: var(--green-main);
            padding: 8px 14px;
            border-radius: 30px;
            font-size: 11px;
            font-weight: 800;
            letter-spacing: 0.6px;
            margin-bottom: 16px;
        }

        .rekomendasi h2 {
            font-family: 'Playfair Display', serif;
            color: var(--green-dark);
            font-size: 34px;
            line-height: 1.2;
            margin-bottom: 8px;
        }

        .lokasi-utama {
            color: var(--text-muted);
            font-size: 14px;
        }

        .nilai-besar {
            display: inline-block;
            margin-top: 20px;
            padding: 12px 17px;
            background: var(--green-light);
            border-radius: 9px;
            color: var(--green-dark);
            font-size: 17px;
            font-weight: 800;
        }

        .deskripsi-utama {
            margin-top: 17px;
            color: #58695d;
            font-size: 13px;
            line-height: 1.8;
        }

        .rekomendasi-gambar {
            width: 100%;
            height: 290px;
            object-fit: cover;
            border-radius: 11px;
            background: var(--green-light);
        }

        /* BAGIAN DAN TABEL */

        .bagian {
            background: white;
            padding: 27px;
            border-radius: 13px;
            border: 1px solid #e7ece5;
            margin-bottom: 28px;
            box-shadow: 0 4px 15px rgba(30, 60, 40, 0.04);
        }

        .bagian h2 {
            font-family: 'Playfair Display', serif;
            color: var(--green-dark);
            font-size: 23px;
            margin-bottom: 18px;
        }

        .tabel-container {
            overflow-x: auto;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            min-width: 650px;
        }

        th, td {
            padding: 15px 16px;
            border-bottom: 1px solid #edf0eb;
            text-align: left;
            font-size: 13px;
        }

        th {
            background: #e8efe5;
            color: var(--green-dark);
            font-size: 12px;
            white-space: nowrap;
        }

        tbody tr {
            transition: 0.2s;
        }

        tbody tr:hover {
            background: #f6f8f3;
        }

        tbody tr:last-child td {
            border-bottom: none;
        }

        .baris-pertama {
            background: #f2f6ed;
        }

        .nama-pertama {
            color: var(--green-main);
            font-weight: 800;
        }

        .peringkat {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            min-width: 32px;
            height: 32px;
            border-radius: 50%;
            background: #e8eee5;
            color: #526257;
            font-weight: 800;
        }

        .peringkat.satu {
            background: var(--green-main);
            color: white;
        }

        .status-utama {
            display: inline-block;
            padding: 6px 10px;
            border-radius: 20px;
            background: #e8efe5;
            color: var(--green-main);
            font-size: 11px;
            font-weight: 800;
            white-space: nowrap;
        }

        .status-lain {
            color: var(--text-muted);
            font-size: 12px;
        }

        .nilai-tabel {
            color: var(--green-dark);
            font-weight: 800;
            font-variant-numeric: tabular-nums;
        }

        .bagian p {
            color: #58695d;
            font-size: 13px;
            line-height: 1.8;
        }

        /* TOMBOL */

        .tombol {
            display: inline-block;
            background: var(--green-main);
            color: white;
            padding: 13px 20px;
            border-radius: 8px;
            text-decoration: none;
            font-size: 13px;
            font-weight: 700;
            margin-top: 18px;
            transition: 0.2s;
        }

        .tombol:hover {
            background: var(--green-dark);
            transform: translateY(-2px);
        }

        /* KOSONG */

        .kosong {
            background: white;
            padding: 32px;
            border-radius: 13px;
            border: 1px solid #e7ece5;
        }

        .kosong h2 {
            font-family: 'Playfair Display', serif;
            color: var(--green-dark);
            margin-bottom: 12px;
        }

        .kosong p {
            color: var(--text-muted);
            font-size: 14px;
            line-height: 1.8;
        }

        /* FOOTER */

        footer {
            background: #142f22;
            color: #d7e2d8;
            text-align: center;
            padding: 32px 20px;
            font-size: 12px;
        }

        footer h3 {
            font-family: 'Playfair Display', serif;
            color: white;
            font-size: 22px;
            margin-bottom: 8px;
        }

        footer p {
            line-height: 1.8;
        }

        /* RESPONSIVE */

        @media (max-width: 850px) {
            .rekomendasi {
                grid-template-columns: 1fr;
            }

            .rekomendasi-gambar {
                height: 270px;
            }

            .nav-container {
                padding: 16px 5%;
                align-items: flex-start;
                flex-direction: column;
                gap: 14px;
            }

            .nav-links {
                width: 100%;
                flex-wrap: wrap;
                gap: 16px;
            }
        }

        @media (max-width: 650px) {
            .hero {
                padding: 60px 5%;
            }

            .hero h1 {
                font-size: 36px;
            }

            .container {
                width: 92%;
                margin-top: 28px;
            }

            .statistik {
                grid-template-columns: 1fr;
                gap: 12px;
            }

            .statistik-item {
                padding: 18px;
            }

            .rekomendasi,
            .bagian {
                padding: 19px;
            }

            .rekomendasi-info {
                padding: 3px;
            }

            .rekomendasi h2 {
                font-size: 28px;
            }

            .rekomendasi-gambar {
                height: 220px;
            }

            .intro h2 {
                font-size: 25px;
            }

            .bagian h2 {
                font-size: 21px;
            }

            .nav-links a {
                font-size: 12px;
            }
        }
    </style>
</head>

<body>

<!-- NAVBAR -->

<nav class="navbar">
    <div class="nav-container">

        <a href="index.php" class="logo">
            SULUT<span>WONDER</span>.
        </a>

        <div class="nav-links">
            <a href="index.php">Beranda</a>
            <a href="index.php#destinasi">Destinasi</a>
            <a href="index.php#tentang">Tentang</a>
            <a href="form_penilaian.php">Isi Penilaian</a>
            <a href="hasil_rekomendasi.php" class="nav-button aktif">
                Hasil Rekomendasi
            </a>
        </div>

    </div>
</nav>

<!-- HERO -->

<section class="hero">
    <div class="hero-content">

        <span class="hero-label">
            SULUT WONDER · FUZZY SAW
        </span>

        <h1>
            Hasil Rekomendasi<br>
            Destinasi Wisata
        </h1>

        <p>
            Temukan destinasi wisata Sulawesi Utara berdasarkan
            preferensi pengunjung melalui proses perhitungan
            Fuzzy Simple Additive Weighting.
        </p>

    </div>
</section>

<main class="container">

    <section class="intro">

        <span class="section-label">
            Recommendation Result
        </span>

        <h2>Rekomendasi Destinasi Wisata</h2>

        <p>
            Halaman ini menyajikan hasil rekomendasi dan pemeringkatan
            destinasi wisata di Sulawesi Utara berdasarkan penilaian
            pengunjung dan tingkat kepentingan setiap kriteria.
            Proses perhitungan menggunakan metode Fuzzy Simple
            Additive Weighting (Fuzzy SAW).
        </p>

    </section>

    <?php if ($dataLengkap && $rekomendasiUtama !== null): ?>

        <!-- STATISTIK -->

        <section class="statistik">

            <div class="statistik-item">
                <div class="angka"><?= $jumlahResponden; ?></div>
                <p>Jumlah Responden</p>
            </div>

            <div class="statistik-item">
                <div class="angka"><?= count($alternatif); ?></div>
                <p>Destinasi Wisata</p>
            </div>

            <div class="statistik-item">
                <div class="angka"><?= count($kriteria); ?></div>
                <p>Kriteria Penilaian</p>
            </div>

        </section>

        <!-- REKOMENDASI UTAMA -->

        <section class="rekomendasi">

            <div class="rekomendasi-info">

                <span class="label-utama">
                    REKOMENDASI UTAMA
                </span>

                <h2>
                    <?= htmlspecialchars($rekomendasiUtama['nama_alternatif']); ?>
                </h2>

                <p class="lokasi-utama">
                    <?= htmlspecialchars($rekomendasiUtama['lokasi']); ?>
                </p>

                <div class="nilai-besar">
                    Nilai Preferensi:
                    <?= number_format($rekomendasiUtama['nilai_preferensi'], 4); ?>
                </div>

                <p class="deskripsi-utama">
                    Destinasi ini memperoleh nilai preferensi tertinggi
                    berdasarkan hasil perhitungan Fuzzy SAW sehingga
                    menempati peringkat pertama dalam rekomendasi sistem.
                </p>

            </div>

            <?php if ($fotoRekomendasi !== ''): ?>
                <img
                    src="<?= htmlspecialchars($fotoRekomendasi); ?>"
                    alt="<?= htmlspecialchars($rekomendasiUtama['nama_alternatif']); ?>"
                    class="rekomendasi-gambar"
                >
            <?php endif; ?>

        </section>

        <!-- TABEL PERINGKAT -->

        <section class="bagian">

            <h2>Peringkat Destinasi Wisata</h2>

            <div class="tabel-container">

                <table>

                    <thead>
                        <tr>
                            <th>Peringkat</th>
                            <th>Nama Destinasi</th>
                            <th>Lokasi</th>
                            <th>Nilai Preferensi</th>
                            <th>Keterangan</th>
                        </tr>
                    </thead>

                    <tbody>

                        <?php foreach ($hasilPeringkat as $index => $hasil): ?>

                            <tr class="<?= $index === 0 ? 'baris-pertama' : ''; ?>">

                                <td>
                                    <span class="peringkat <?= $index === 0 ? 'satu' : ''; ?>">
                                        <?= $index + 1; ?>
                                    </span>
                                </td>

                                <td class="<?= $index === 0 ? 'nama-pertama' : ''; ?>">
                                    <?= htmlspecialchars($hasil['nama_alternatif']); ?>
                                </td>

                                <td>
                                    <?= htmlspecialchars($hasil['lokasi']); ?>
                                </td>

                                <td class="nilai-tabel">
                                    <?= number_format($hasil['nilai_preferensi'], 4); ?>
                                </td>

                                <td>
                                    <?php if ($index === 0): ?>
                                        <span class="status-utama">
                                            Rekomendasi Utama
                                        </span>
                                    <?php else: ?>
                                        <span class="status-lain">
                                            Alternatif Rekomendasi
                                        </span>
                                    <?php endif; ?>
                                </td>

                            </tr>

                        <?php endforeach; ?>

                    </tbody>

                </table>

            </div>

        </section>

        <!-- INFORMASI PERHITUNGAN -->

        <section class="bagian">

            <h2>Informasi Perhitungan</h2>

            <p>
                Sistem menggunakan tahapan konversi penilaian ke
                Triangular Fuzzy Number (TFN), agregasi penilaian,
                defuzzifikasi, normalisasi bobot kriteria,
                normalisasi matriks SAW, dan perhitungan nilai
                preferensi untuk menentukan peringkat destinasi.
            </p>

            <a href="hitung_fuzzy_saw.php" class="tombol">
                Lihat Detail Perhitungan
            </a>

        </section>

    <?php else: ?>

        <!-- JIKA DATA BELUM LENGKAP -->

        <section class="kosong">

            <h2>Hasil Rekomendasi Belum Tersedia</h2>

            <p>
                Sistem belum memiliki data penilaian yang lengkap
                untuk seluruh alternatif dan kriteria. Pastikan
                setiap destinasi telah memperoleh penilaian dan
                seluruh kriteria telah memperoleh penilaian
                tingkat kepentingan.
            </p>

            <a href="form_penilaian.php" class="tombol">
                Isi Formulir Penilaian
            </a>

        </section>

    <?php endif; ?>

</main>

<!-- FOOTER -->

<footer>

    <h3>SULUT WONDER</h3>

    <p>
        Sistem Pendukung Keputusan Rekomendasi dan Pemeringkatan
        Destinasi Wisata di Sulawesi Utara
    </p>

    <p>
        Menggunakan Metode Fuzzy Simple Additive Weighting
    </p>

    <p style="margin-top: 13px;">
        &copy; 2026 SPK Wisata Sulawesi Utara
    </p>

</footer>

</body>
</html>
