
<?php
require_once "database.php";

// ========================================
// 1. DATA DUMMY
// ========================================

// Setiap baris mewakili satu responden.
// Kolom berurutan: C1, C2, C3, C4, C5, C6, C7.

$dataPenilaian = [
    // Responden 1
    [
        [5, 4, 4, 3, 3, 5, 5],
        [5, 4, 3, 3, 4, 4, 4],
        [4, 3, 4, 4, 3, 4, 5],
        [4, 3, 3, 4, 3, 4, 4],
        [4, 4, 3, 3, 4, 4, 3]
    ],

    // Responden 2
    [
        [5, 5, 4, 3, 3, 5, 4],
        [4, 4, 4, 3, 4, 4, 4],
        [4, 3, 4, 4, 3, 4, 5],
        [4, 4, 3, 3, 3, 4, 4],
        [3, 4, 3, 3, 4, 4, 3]
    ],

    // Responden 3
    [
        [4, 4, 5, 3, 4, 4, 5],
        [5, 4, 4, 4, 3, 4, 4],
        [4, 4, 3, 4, 4, 4, 5],
        [3, 3, 4, 3, 3, 4, 4],
        [4, 3, 3, 4, 4, 3, 4]
    ],

    // Responden 4
    [
        [5, 4, 4, 4, 3, 5, 5],
        [4, 5, 3, 3, 4, 4, 4],
        [4, 3, 5, 4, 3, 4, 5],
        [4, 3, 4, 3, 4, 4, 3],
        [3, 4, 3, 3, 4, 3, 4]
    ],

    // Responden 5
    [
        [5, 5, 4, 4, 3, 5, 5],
        [5, 4, 4, 3, 4, 4, 5],
        [4, 4, 4, 4, 3, 5, 4],
        [3, 4, 3, 3, 3, 4, 4],
        [4, 3, 4, 3, 4, 4, 3]
    ],

    // Responden 6
    [
        [4, 4, 4, 3, 4, 4, 5],
        [4, 5, 4, 4, 3, 4, 4],
        [5, 3, 4, 4, 3, 4, 5],
        [4, 3, 3, 4, 4, 3, 4],
        [3, 4, 4, 3, 4, 4, 3]
    ],

    // Responden 7
    [
        [5, 4, 5, 4, 3, 5, 5],
        [4, 4, 4, 3, 4, 4, 4],
        [4, 3, 5, 4, 3, 5, 5],
        [3, 4, 3, 3, 4, 4, 3],
        [4, 3, 3, 4, 4, 3, 4]
    ],

    // Responden 8
    [
        [5, 5, 4, 3, 3, 5, 4],
        [5, 4, 3, 4, 4, 4, 5],
        [4, 4, 4, 3, 3, 4, 5],
        [4, 3, 4, 3, 4, 4, 4],
        [3, 4, 3, 4, 4, 3, 3]
    ],

    // Responden 9
    [
        [4, 5, 4, 4, 3, 5, 5],
        [5, 4, 4, 3, 4, 5, 4],
        [4, 3, 5, 4, 3, 4, 5],
        [3, 4, 4, 3, 4, 4, 3],
        [4, 3, 3, 4, 3, 4, 4]
    ],

    // Responden 10
    [
        [5, 4, 5, 3, 4, 5, 5],
        [4, 5, 4, 4, 3, 4, 4],
        [5, 3, 4, 4, 3, 5, 5],
        [4, 4, 3, 3, 4, 4, 3],
        [3, 4, 4, 3, 4, 3, 4]
    ]
];

// Tingkat kepentingan C1 sampai C7
$dataKepentingan = [
    [5, 4, 4, 3, 3, 5, 4],
    [4, 5, 4, 3, 4, 5, 4],
    [5, 4, 5, 4, 3, 4, 5],
    [4, 4, 4, 3, 3, 5, 4],
    [5, 5, 4, 4, 3, 4, 5],
    [4, 4, 5, 4, 4, 5, 4],
    [5, 4, 4, 3, 3, 5, 5],
    [4, 5, 4, 4, 3, 4, 5],
    [5, 4, 5, 3, 4, 5, 4],
    [4, 5, 4, 4, 3, 5, 4]
];

// ========================================
// 2. MENGAMBIL ID ALTERNATIF DAN KRITERIA
// ========================================

$resultA = mysqli_query(
    $conn,
    "SELECT id_alternatif
     FROM alternatif
     WHERE status = 'aktif'
     ORDER BY kode_alternatif"
);

$resultK = mysqli_query(
    $conn,
    "SELECT id_kriteria
     FROM kriteria
     WHERE status = 'aktif'
     ORDER BY kode_kriteria"
);

if (!$resultA || !$resultK) {
    die("Gagal mengambil data master.");
}

$alternatif = array_map(
    'intval',
    array_column(
        mysqli_fetch_all($resultA, MYSQLI_ASSOC),
        'id_alternatif'
    )
);

$kriteria = array_map(
    'intval',
    array_column(
        mysqli_fetch_all($resultK, MYSQLI_ASSOC),
        'id_kriteria'
    )
);

// Memastikan jumlah data sesuai
if (
    count($alternatif) !== 5 ||
    count($kriteria) !== 7 ||
    count($dataPenilaian) !== 10
) {
    die("Jumlah alternatif, kriteria, atau responden tidak sesuai.");
}

// ========================================
// 3. MEMULAI TRANSAKSI
// ========================================

mysqli_begin_transaction($conn);

try {

    $stmtResponden = mysqli_prepare(
        $conn,
        "INSERT INTO responden () VALUES ()"
    );

    $stmtKunjungan = mysqli_prepare(
        $conn,
        "INSERT INTO kunjungan
         (id_responden, id_alternatif)
         VALUES (?, ?)"
    );

    $stmtPenilaian = mysqli_prepare(
        $conn,
        "INSERT INTO penilaian
         (id_responden, id_alternatif, id_kriteria, nilai)
         VALUES (?, ?, ?, ?)"
    );

    $stmtKepentingan = mysqli_prepare(
        $conn,
        "INSERT INTO kepentingan_kriteria
         (id_responden, id_kriteria, nilai)
         VALUES (?, ?, ?)"
    );

    if (
        !$stmtResponden ||
        !$stmtKunjungan ||
        !$stmtPenilaian ||
        !$stmtKepentingan
    ) {
        throw new Exception("Gagal menyiapkan query database.");
    }

    // ====================================
    // 4. MENYIMPAN 10 RESPONDEN
    // ====================================

    foreach ($dataPenilaian as $index => $dataAlternatif) {

        // Membuat responden
        mysqli_stmt_execute($stmtResponden);

        $idResponden = mysqli_insert_id($conn);

        // Menyimpan lima kunjungan
        foreach ($alternatif as $indexAlternatif => $idAlternatif) {

            mysqli_stmt_bind_param(
                $stmtKunjungan,
                "ii",
                $idResponden,
                $idAlternatif
            );

            mysqli_stmt_execute($stmtKunjungan);

            // Menyimpan tujuh penilaian
            foreach ($kriteria as $indexKriteria => $idKriteria) {

                $nilai = $dataAlternatif[$indexAlternatif][$indexKriteria];

                mysqli_stmt_bind_param(
                    $stmtPenilaian,
                    "iiii",
                    $idResponden,
                    $idAlternatif,
                    $idKriteria,
                    $nilai
                );

                mysqli_stmt_execute($stmtPenilaian);
            }
        }

        // Menyimpan tingkat kepentingan
        foreach ($kriteria as $indexKriteria => $idKriteria) {

            $nilai = $dataKepentingan[$index][$indexKriteria];

            mysqli_stmt_bind_param(
                $stmtKepentingan,
                "iii",
                $idResponden,
                $idKriteria,
                $nilai
            );

            mysqli_stmt_execute($stmtKepentingan);
        }
    }

    // Menutup statement
    mysqli_stmt_close($stmtResponden);
    mysqli_stmt_close($stmtKunjungan);
    mysqli_stmt_close($stmtPenilaian);
    mysqli_stmt_close($stmtKepentingan);

    // Menyimpan seluruh transaksi
    mysqli_commit($conn);

    echo "<h2>Data dummy berhasil dimasukkan!</h2>";
    echo "<p>Jumlah responden: 10</p>";
    echo "<p>Jumlah kunjungan: 50</p>";
    echo "<p>Jumlah penilaian: 350</p>";
    echo "<p>Jumlah kepentingan: 70</p>";
    echo "<p>Data ini hanya digunakan untuk pengujian sistem.</p>";

} catch (Throwable $e) {

    mysqli_rollback($conn);

    echo "<h2>Gagal memasukkan data dummy</h2>";
    echo "<p>" .
        htmlspecialchars($e->getMessage(), ENT_QUOTES, 'UTF-8') .
        "</p>";
}
?>
