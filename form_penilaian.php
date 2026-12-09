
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

$alternatif = mysqli_fetch_all($query_alternatif, MYSQLI_ASSOC);
$kriteria = mysqli_fetch_all($query_kriteria, MYSQLI_ASSOC);
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Form Penilaian - SULUT WONDER</title>

    <style>
        * {
            box-sizing: border-box;
            margin: 0;
            padding: 0;
            font-family: Arial, sans-serif;
        }

        :root {
            --hijau-tua: #123c2b;
            --hijau: #246b45;
            --hijau-muda: #eaf3e9;
            --krem: #f7f5eb;
            --putih: #ffffff;
            --teks: #26382e;
            --abu: #718078;
            --garis: #e1e8df;
        }

        body {
            background: var(--krem);
            color: var(--teks);
            line-height: 1.6;
        }

        /* NAVBAR */

        .navbar {
            background: var(--hijau-tua);
            padding: 17px 7%;
            display: flex;
            justify-content: space-between;
            align-items: center;
            gap: 20px;
        }

        .logo {
            color: white;
            font-size: 23px;
            font-weight: bold;
            letter-spacing: 1px;
            text-decoration: none;
        }

        .logo span {
            color: #a8d5a2;
        }

        .nav-link {
            color: white;
            text-decoration: none;
            font-size: 14px;
            padding: 9px 17px;
            border: 1px solid rgba(255,255,255,0.5);
            border-radius: 6px;
            transition: 0.3s;
        }

        .nav-link:hover {
            background: white;
            color: var(--hijau-tua);
        }

        /* HERO */

        .hero {
            background:
                linear-gradient(
                    120deg,
                    rgba(18,60,43,0.96),
                    rgba(36,107,69,0.88)
                );
            color: white;
            padding: 55px 7%;
        }

        .hero-content {
            max-width: 900px;
            margin: auto;
        }

        .hero-label {
            display: inline-block;
            background: rgba(255,255,255,0.14);
            padding: 6px 13px;
            border-radius: 30px;
            font-size: 12px;
            letter-spacing: 1px;
            margin-bottom: 15px;
        }

        .hero h1 {
            font-size: 34px;
            line-height: 1.25;
            margin-bottom: 15px;
        }

        .hero p {
            color: #e1eee2;
            max-width: 700px;
            font-size: 15px;
        }

        /* CONTAINER */

        .container {
            max-width: 950px;
            margin: 35px auto 60px;
            padding: 0 20px;
        }

        .card {
            background: var(--putih);
            padding: 28px;
            border-radius: 13px;
            margin-bottom: 22px;
            border: 1px solid var(--garis);
            box-shadow: 0 4px 15px rgba(30,60,40,0.04);
        }

        .section-heading {
            display: flex;
            align-items: center;
            gap: 12px;
            margin-bottom: 10px;
        }

        .number {
            background: var(--hijau);
            color: white;
            width: 34px;
            height: 34px;
            display: flex;
            align-items: center;
            justify-content: center;
            border-radius: 50%;
            font-weight: bold;
            flex-shrink: 0;
        }

        h2 {
            color: var(--hijau-tua);
            font-size: 21px;
        }

        h3 {
            color: var(--hijau-tua);
            font-size: 18px;
            margin-bottom: 18px;
        }

        .deskripsi {
            color: var(--abu);
            font-size: 14px;
            margin-bottom: 22px;
        }

        /* PILIHAN DESTINASI */

        .destinasi {
            display: flex;
            align-items: center;
            gap: 14px;
            padding: 16px;
            margin-bottom: 11px;
            background: #f8faf6;
            border: 1px solid var(--garis);
            border-radius: 9px;
            cursor: pointer;
            transition: 0.2s;
        }

        .destinasi:hover {
            border-color: var(--hijau);
            background: var(--hijau-muda);
        }

        .destinasi input {
            width: 19px;
            height: 19px;
            accent-color: var(--hijau);
            flex-shrink: 0;
            cursor: pointer;
        }

        .destinasi strong {
            color: var(--hijau-tua);
            font-size: 15px;
        }

        .catatan {
            color: var(--abu);
            font-size: 13px;
        }

        /* BAGIAN PENILAIAN */

        .penilaian-destinasi {
            display: none;
            padding: 22px;
            margin-top: 18px;
            background: #f8faf6;
            border: 1px solid var(--garis);
            border-left: 4px solid var(--hijau);
            border-radius: 9px;
        }

        .kriteria {
            padding: 15px 0;
            border-bottom: 1px solid var(--garis);
        }

        .kriteria:last-child {
            border-bottom: none;
        }

        .kriteria strong {
            display: block;
            color: var(--teks);
            font-size: 14px;
            margin-bottom: 7px;
        }

        select {
            width: 100%;
            max-width: 450px;
            padding: 12px;
            margin-top: 5px;
            border: 1px solid #d5dfd4;
            border-radius: 7px;
            background: white;
            color: var(--teks);
            font-size: 14px;
            outline: none;
        }

        select:focus {
            border-color: var(--hijau);
            box-shadow: 0 0 0 3px rgba(36,107,69,0.1);
        }

        /* PETUNJUK SKALA */

        .info-skala {
            background: var(--hijau-muda);
            border-radius: 8px;
            padding: 15px;
            margin-bottom: 18px;
            color: var(--hijau-tua);
            font-size: 13px;
        }

        /* TOMBOL */

        .tombol-area {
            text-align: center;
        }

        button {
            background: var(--hijau);
            color: white;
            border: none;
            padding: 15px 35px;
            border-radius: 7px;
            cursor: pointer;
            font-size: 15px;
            font-weight: bold;
            transition: 0.3s;
        }

        button:hover {
            background: var(--hijau-tua);
            transform: translateY(-2px);
        }

        .catatan-akhir {
            color: var(--abu);
            font-size: 12px;
            margin-top: 13px;
        }

        /* FOOTER */

        footer {
            background: var(--hijau-tua);
            color: #dce9df;
            text-align: center;
            padding: 22px 15px;
            font-size: 13px;
        }

        @media (max-width: 600px) {
            .navbar {
                padding: 15px 5%;
            }

            .hero {
                padding: 40px 6%;
            }

            .hero h1 {
                font-size: 27px;
            }

            .container {
                margin-top: 22px;
                padding: 0 13px;
            }

            .card {
                padding: 20px 16px;
            }

            h2 {
                font-size: 18px;
            }

            .penilaian-destinasi {
                padding: 16px;
            }

            button {
                width: 100%;
            }
        }
    </style>
</head>

<body>

<!-- NAVBAR -->

<nav class="navbar">
    <a href="index.php" class="logo">
        SULUT <span>WONDER</span>
    </a>

    <a href="index.php" class="nav-link">
        Kembali ke Beranda
    </a>
</nav>

<!-- HERO -->

<section class="hero">
    <div class="hero-content">
        <span class="hero-label">PARTISIPASI PENGUNJUNG</span>

        <h1>Formulir Penilaian Destinasi Wisata</h1>

        <p>
            Bantu kami memberikan rekomendasi destinasi wisata
            terbaik di Sulawesi Utara melalui penilaian berdasarkan
            pengalaman dan preferensi kunjungan Anda.
        </p>
    </div>
</section>

<!-- FORM -->

<div class="container">

    <form action="simpan_penilaian.php" method="POST">

        <!-- BAGIAN 1 -->

        <div class="card">

            <div class="section-heading">
                <span class="number">1</span>
                <h2>Destinasi yang Pernah Dikunjungi</h2>
            </div>

            <p class="deskripsi">
                Pilih destinasi wisata yang benar-benar pernah Anda
                kunjungi. Anda dapat memilih lebih dari satu destinasi.
            </p>

            <?php foreach ($alternatif as $data) : ?>

                <label class="destinasi">

                    <input
                        type="checkbox"
                        name="kunjungan[]"
                        class="pilih-destinasi"
                        value="<?= (int) $data['id_alternatif'] ?>"
                    >

                    <div>
                        <strong>
                            <?= htmlspecialchars($data['nama_alternatif']) ?>
                        </strong>

                        <br>

                        <span class="catatan">
                            <?= htmlspecialchars($data['lokasi']) ?>
                        </span>
                    </div>

                </label>

            <?php endforeach; ?>

        </div>

        <!-- BAGIAN 2 -->

        <div class="card">

            <div class="section-heading">
                <span class="number">2</span>
                <h2>Penilaian Destinasi Wisata</h2>
            </div>

            <p class="deskripsi">
                Berikan penilaian berdasarkan pengalaman Anda
                selama mengunjungi setiap destinasi yang dipilih.
            </p>

            <div class="info-skala">
                <strong>Petunjuk penilaian:</strong><br>
                1 = Sangat rendah, 2 = Rendah, 3 = Cukup,
                4 = Tinggi, 5 = Sangat tinggi.
                Khusus kriteria biaya wisata, nilai 1 berarti sangat murah
                dan nilai 5 berarti sangat mahal.
            </div>

            <?php foreach ($alternatif as $data) : ?>

                <div
                    class="penilaian-destinasi"
                    id="penilaian-<?= (int) $data['id_alternatif'] ?>"
                >

                    <h3>
                        <?= htmlspecialchars($data['nama_alternatif']) ?>
                    </h3>

                    <?php foreach ($kriteria as $item) : ?>

                        <div class="kriteria">

                            <strong>
                                <?= htmlspecialchars($item['kode_kriteria']) ?>
                                -
                                <?= htmlspecialchars($item['nama_kriteria']) ?>
                            </strong>

                            <select
                                name="penilaian[<?= (int) $data['id_alternatif'] ?>][<?= (int) $item['id_kriteria'] ?>]"
                                disabled
                            >
                                <option value="">Pilih nilai</option>

                                <?php if ($item['kode_kriteria'] === 'C5') : ?>

                                    <option value="1">1 - Sangat Murah</option>
                                    <option value="2">2 - Murah</option>
                                    <option value="3">3 - Sedang</option>
                                    <option value="4">4 - Mahal</option>
                                    <option value="5">5 - Sangat Mahal</option>

                                <?php else : ?>

                                    <option value="1">1 - Sangat Rendah</option>
                                    <option value="2">2 - Rendah</option>
                                    <option value="3">3 - Cukup</option>
                                    <option value="4">4 - Tinggi</option>
                                    <option value="5">5 - Sangat Tinggi</option>

                                <?php endif; ?>

                            </select>

                        </div>

                    <?php endforeach; ?>

                </div>

            <?php endforeach; ?>

        </div>

        <!-- BAGIAN 3 -->

        <div class="card">

            <div class="section-heading">
                <span class="number">3</span>
                <h2>Tingkat Kepentingan Kriteria</h2>
            </div>

            <p class="deskripsi">
                Tentukan seberapa penting setiap kriteria bagi Anda
                ketika memilih destinasi wisata.
            </p>

            <div class="info-skala">
                <strong>Petunjuk skala kepentingan:</strong><br>
                1 = Tidak penting, 2 = Kurang penting,
                3 = Cukup penting, 4 = Penting,
                5 = Sangat penting.
            </div>

            <?php foreach ($kriteria as $item) : ?>

                <div class="kriteria">

                    <strong>
                        <?= htmlspecialchars($item['kode_kriteria']) ?>
                        -
                        <?= htmlspecialchars($item['nama_kriteria']) ?>
                    </strong>

                    <select
                        name="kepentingan[<?= (int) $item['id_kriteria'] ?>]"
                        required
                    >
                        <option value="">Pilih tingkat kepentingan</option>
                        <option value="1">1 - Tidak Penting</option>
                        <option value="2">2 - Kurang Penting</option>
                        <option value="3">3 - Cukup Penting</option>
                        <option value="4">4 - Penting</option>
                        <option value="5">5 - Sangat Penting</option>
                    </select>

                </div>

            <?php endforeach; ?>

        </div>

        <!-- TOMBOL KIRIM -->

        <div class="card tombol-area">

            <button type="submit">
                Kirim Penilaian
            </button>

            <p class="catatan-akhir">
                Pastikan seluruh penilaian telah diisi sebelum mengirim formulir.
            </p>

        </div>

    </form>

</div>

<footer>
    <p>&copy; 2026 SULUT WONDER. Sistem Rekomendasi Destinasi Wisata Sulawesi Utara.</p>
</footer>

<script>
    const pilihanDestinasi = document.querySelectorAll(
        ".pilih-destinasi"
    );

    pilihanDestinasi.forEach(function(checkbox) {

        checkbox.addEventListener("change", function() {

            const bagianPenilaian = document.getElementById(
                "penilaian-" + this.value
            );

            const pilihanNilai = bagianPenilaian.querySelectorAll("select");

            if (this.checked) {

                bagianPenilaian.style.display = "block";

                pilihanNilai.forEach(function(select) {
                    select.disabled = false;
                    select.required = true;
                });

            } else {

                bagianPenilaian.style.display = "none";

                pilihanNilai.forEach(function(select) {
                    select.disabled = true;
                    select.required = false;
                    select.value = "";
                });

            }

        });

    });
</script>

</body>
</html>
