
<?php
require_once "database.php";

// ==========================================
// 1. MEMASTIKAN REQUEST BERASAL DARI POST
// ==========================================

if ($_SERVER["REQUEST_METHOD"] !== "POST") {
    header("Location: form_penilaian.php");
    exit;
}

// ==========================================
// 2. MENGAMBIL DATA FORMULIR
// ==========================================

$kunjungan = $_POST["kunjungan"] ?? [];
$penilaian = $_POST["penilaian"] ?? [];
$kepentingan = $_POST["kepentingan"] ?? [];

if (
    !is_array($kunjungan) ||
    !is_array($penilaian) ||
    !is_array($kepentingan)
) {
    die("Format data tidak valid.");
}

// ==========================================
// 3. MENGAMBIL DATA MASTER AKTIF
// ==========================================

$resultA = mysqli_query(
    $conn,
    "SELECT id_alternatif
     FROM alternatif
     WHERE status = 'aktif'"
);

$resultK = mysqli_query(
    $conn,
    "SELECT id_kriteria
     FROM kriteria
     WHERE status = 'aktif'"
);

if (!$resultA || !$resultK) {
    die("Gagal mengambil data alternatif atau kriteria.");
}

$idAlternatifValid = array_map(
    'intval',
    array_column(
        mysqli_fetch_all($resultA, MYSQLI_ASSOC),
        "id_alternatif"
    )
);

$idKriteriaValid = array_map(
    'intval',
    array_column(
        mysqli_fetch_all($resultK, MYSQLI_ASSOC),
        "id_kriteria"
    )
);

// Memastikan data master tersedia
if (empty($idAlternatifValid) || empty($idKriteriaValid)) {
    die("Data alternatif atau kriteria belum tersedia.");
}

// ==========================================
// 4. VALIDASI PILIHAN DESTINASI
// ==========================================

if (empty($kunjungan)) {
    die("Pilih minimal satu destinasi wisata.");
}

$kunjunganValid = [];

foreach ($kunjungan as $id) {

    $id = filter_var($id, FILTER_VALIDATE_INT);

    if (
        $id === false ||
        !in_array($id, $idAlternatifValid, true)
    ) {
        die("Terdapat destinasi yang tidak valid.");
    }

    if (in_array($id, $kunjunganValid, true)) {
        die("Terdapat pilihan destinasi yang berulang.");
    }

    $kunjunganValid[] = $id;
}

// Membuat daftar destinasi yang dipilih
$destinasiTerpilih = array_fill_keys(
    $kunjunganValid,
    true
);

// ==========================================
// 5. VALIDASI DATA PENILAIAN
// ==========================================

// Jumlah kelompok penilaian harus sesuai
// dengan jumlah destinasi yang dipilih.
if (count($penilaian) !== count($kunjunganValid)) {
    die("Data penilaian tidak sesuai dengan destinasi yang dipilih.");
}

// Memastikan tidak ada penilaian untuk
// destinasi yang tidak dipilih.
foreach ($penilaian as $idAlternatif => $data) {

    $idAlternatif = filter_var(
        $idAlternatif,
        FILTER_VALIDATE_INT
    );

    if (
        $idAlternatif === false ||
        !isset($destinasiTerpilih[$idAlternatif])
    ) {
        die("Terdapat penilaian untuk destinasi yang tidak dipilih.");
    }

    if (!is_array($data)) {
        die("Format penilaian destinasi tidak valid.");
    }
}

// Memeriksa kelengkapan penilaian setiap destinasi.
foreach ($kunjunganValid as $idAlternatif) {

    if (
        !isset($penilaian[$idAlternatif]) ||
        !is_array($penilaian[$idAlternatif]) ||
        count($penilaian[$idAlternatif]) !== count($idKriteriaValid)
    ) {
        die("Penilaian setiap destinasi harus lengkap.");
    }

    foreach ($idKriteriaValid as $idKriteria) {

        if (!array_key_exists(
            $idKriteria,
            $penilaian[$idAlternatif]
        )) {
            die("Ada kriteria yang belum diberikan penilaian.");
        }
    }
}

// ==========================================
// 6. VALIDASI TINGKAT KEPENTINGAN
// ==========================================

if (count($kepentingan) !== count($idKriteriaValid)) {
    die("Semua tingkat kepentingan kriteria wajib diisi.");
}

foreach ($idKriteriaValid as $idKriteria) {

    if (!array_key_exists($idKriteria, $kepentingan)) {
        die("Tingkat kepentingan kriteria belum lengkap.");
    }
}

// ==========================================
// 7. MEMULAI TRANSAKSI DATABASE
// ==========================================

mysqli_begin_transaction($conn);

try {

    // Fungsi untuk memeriksa hasil eksekusi query.
    $eksekusi = function ($stmt) {

        if (!mysqli_stmt_execute($stmt)) {
            throw new Exception(
                "Gagal menyimpan data: " .
                mysqli_stmt_error($stmt)
            );
        }

    };

    // ======================================
    // 8. MENYIMPAN RESPONDEN
    // ======================================

    $queryResponden = mysqli_query(
        $conn,
        "INSERT INTO responden () VALUES ()"
    );

    if (!$queryResponden) {
        throw new Exception(
            "Gagal menyimpan responden: " .
            mysqli_error($conn)
        );
    }

    $idResponden = mysqli_insert_id($conn);

    if (!$idResponden) {
        throw new Exception("ID responden gagal dibuat.");
    }

    // ======================================
    // 9. MENYIAPKAN QUERY KUNJUNGAN
    // ======================================

    $stmtKunjungan = mysqli_prepare(
        $conn,
        "INSERT INTO kunjungan
         (id_responden, id_alternatif)
         VALUES (?, ?)"
    );

    if (!$stmtKunjungan) {
        throw new Exception("Gagal menyiapkan query kunjungan.");
    }

    // ======================================
    // 10. MENYIAPKAN QUERY PENILAIAN
    // ======================================

    $stmtPenilaian = mysqli_prepare(
        $conn,
        "INSERT INTO penilaian
         (id_responden, id_alternatif, id_kriteria, nilai)
         VALUES (?, ?, ?, ?)"
    );

    if (!$stmtPenilaian) {
        throw new Exception("Gagal menyiapkan query penilaian.");
    }

    // ======================================
    // 11. MENYIAPKAN QUERY KEPENTINGAN
    // ======================================

    $stmtKepentingan = mysqli_prepare(
        $conn,
        "INSERT INTO kepentingan_kriteria
         (id_responden, id_kriteria, nilai)
         VALUES (?, ?, ?)"
    );

    if (!$stmtKepentingan) {
        throw new Exception("Gagal menyiapkan query kepentingan.");
    }

    // ======================================
    // 12. MENYIMPAN KUNJUNGAN DAN PENILAIAN
    // ======================================

    foreach ($kunjunganValid as $idAlternatif) {

        // Menyimpan data kunjungan
        if (!mysqli_stmt_bind_param(
            $stmtKunjungan,
            "ii",
            $idResponden,
            $idAlternatif
        )) {
            throw new Exception("Gagal mengikat data kunjungan.");
        }

        $eksekusi($stmtKunjungan);

        // Menyimpan penilaian setiap kriteria
        foreach ($idKriteriaValid as $idKriteria) {

            $nilai = filter_var(
                $penilaian[$idAlternatif][$idKriteria],
                FILTER_VALIDATE_INT
            );

            if (
                $nilai === false ||
                $nilai < 1 ||
                $nilai > 5
            ) {
                throw new Exception(
                    "Nilai penilaian harus berada pada skala 1 sampai 5."
                );
            }

            if (!mysqli_stmt_bind_param(
                $stmtPenilaian,
                "iiii",
                $idResponden,
                $idAlternatif,
                $idKriteria,
                $nilai
            )) {
                throw new Exception("Gagal mengikat data penilaian.");
            }

            $eksekusi($stmtPenilaian);
        }
    }

    // ======================================
    // 13. MENYIMPAN TINGKAT KEPENTINGAN
    // ======================================

    foreach ($idKriteriaValid as $idKriteria) {

        $nilai = filter_var(
            $kepentingan[$idKriteria],
            FILTER_VALIDATE_INT
        );

        if (
            $nilai === false ||
            $nilai < 1 ||
            $nilai > 5
        ) {
            throw new Exception(
                "Tingkat kepentingan harus berada pada skala 1 sampai 5."
            );
        }

        if (!mysqli_stmt_bind_param(
            $stmtKepentingan,
            "iii",
            $idResponden,
            $idKriteria,
            $nilai
        )) {
            throw new Exception("Gagal mengikat data kepentingan.");
        }

        $eksekusi($stmtKepentingan);
    }

    // ======================================
    // 14. MENUTUP PREPARED STATEMENT
    // ======================================

    mysqli_stmt_close($stmtKunjungan);
    mysqli_stmt_close($stmtPenilaian);
    mysqli_stmt_close($stmtKepentingan);

    // ======================================
    // 15. MENYELESAIKAN TRANSAKSI
    // ======================================

    if (!mysqli_commit($conn)) {
        throw new Exception("Transaksi database gagal diselesaikan.");
    }

    // ======================================
    // 16. MENAMPILKAN PESAN BERHASIL
    // ======================================

    ?>

    <!DOCTYPE html>
    <html lang="id">
    <head>
        <meta charset="UTF-8">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <title>Penilaian Berhasil - SULUT WONDER</title>

        <style>
            * {
                box-sizing: border-box;
                font-family: Arial, sans-serif;
            }

            body {
                margin: 0;
                min-height: 100vh;
                display: flex;
                justify-content: center;
                align-items: center;
                background: #f7f5eb;
                color: #26382e;
                padding: 20px;
            }

            .card {
                width: 100%;
                max-width: 480px;
                background: white;
                padding: 40px 30px;
                border-radius: 14px;
                text-align: center;
                box-shadow: 0 5px 25px rgba(30,60,40,0.08);
            }

            .icon {
                width: 65px;
                height: 65px;
                display: flex;
                align-items: center;
                justify-content: center;
                margin: 0 auto 20px;
                border-radius: 50%;
                background: #eaf3e9;
                color: #246b45;
                font-size: 32px;
            }

            h1 {
                color: #123c2b;
                font-size: 25px;
            }

            p {
                color: #718078;
                line-height: 1.6;
            }

            .id {
                background: #eaf3e9;
                color: #123c2b;
                padding: 12px;
                border-radius: 7px;
                margin: 20px 0;
                font-weight: bold;
            }

            a {
                display: inline-block;
                padding: 13px 22px;
                background: #246b45;
                color: white;
                text-decoration: none;
                border-radius: 7px;
                margin-top: 10px;
            }

            a:hover {
                background: #123c2b;
            }
        </style>
    </head>

    <body>

        <div class="card">

            <div class="icon">&#10003;</div>

            <h1>Terima Kasih!</h1>

            <p>
                Penilaian Anda berhasil disimpan.
                Terima kasih telah berpartisipasi dalam
                pengembangan rekomendasi destinasi wisata
                Sulawesi Utara.
            </p>

            <div class="id">
                ID Responden: <?= (int) $idResponden ?>
            </div>

            <a href="index.php">Kembali ke Halaman Utama</a>

        </div>

    </body>
    </html>

    <?php

} catch (Throwable $e) {

    // ======================================
    // 17. MEMBATALKAN TRANSAKSI JIKA GAGAL
    // ======================================

    mysqli_rollback($conn);

    if (isset($stmtKunjungan)) {
        mysqli_stmt_close($stmtKunjungan);
    }

    if (isset($stmtPenilaian)) {
        mysqli_stmt_close($stmtPenilaian);
    }

    if (isset($stmtKepentingan)) {
        mysqli_stmt_close($stmtKepentingan);
    }

    echo "<h2>Data belum berhasil disimpan</h2>";

    echo "<p>" .
        htmlspecialchars(
            $e->getMessage(),
            ENT_QUOTES,
            'UTF-8'
        ) .
        "</p>";

    echo '<a href="form_penilaian.php">Kembali ke formulir</a>';
}
?>
