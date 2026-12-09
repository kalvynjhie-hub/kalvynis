
<?php
require_once "database.php";

// ==========================================
// 1. MENGAMBIL DATA ALTERNATIF
// ==========================================

$queryAlternatif = mysqli_query(
    $conn,
    "SELECT * FROM alternatif
     WHERE status = 'aktif'
     ORDER BY id_alternatif ASC"
);

if (!$queryAlternatif) {
    die("Gagal mengambil data alternatif: " . mysqli_error($conn));
}

$alternatif = [];

while ($row = mysqli_fetch_assoc($queryAlternatif)) {
    $alternatif[] = $row;
}


// ==========================================
// 2. MENGAMBIL DATA KRITERIA
// ==========================================

$queryKriteria = mysqli_query(
    $conn,
    "SELECT * FROM kriteria
     WHERE status = 'aktif'
     ORDER BY id_kriteria ASC"
);

if (!$queryKriteria) {
    die("Gagal mengambil data kriteria: " . mysqli_error($conn));
}

$kriteria = [];

while ($row = mysqli_fetch_assoc($queryKriteria)) {
    $kriteria[] = $row;
}


// ==========================================
// 3. MENGHITUNG JUMLAH RESPONDEN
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
// 4. FUNGSI KONVERSI NILAI KE TFN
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
// 5. MENGAMBIL PENILAIAN ALTERNATIF
// ==========================================

$queryPenilaian = mysqli_query(
    $conn,
    "SELECT
        id_responden,
        id_alternatif,
        id_kriteria,
        nilai
     FROM penilaian
     ORDER BY id_alternatif, id_kriteria, id_responden"
);

if (!$queryPenilaian) {
    die("Gagal mengambil penilaian: " . mysqli_error($conn));
}

$dataFuzzy = [];

while ($data = mysqli_fetch_assoc($queryPenilaian)) {

    $idAlternatif = (int) $data['id_alternatif'];
    $idKriteria = (int) $data['id_kriteria'];
    $nilai = (int) $data['nilai'];

    $tfn = konversiTFN($nilai);

    if ($tfn === null) {
        continue;
    }

    $dataFuzzy[$idAlternatif][$idKriteria][] = [
        'id_responden' => $data['id_responden'],
        'nilai_asli' => $nilai,
        'a' => $tfn[0],
        'b' => $tfn[1],
        'c' => $tfn[2]
    ];
}


// ==========================================
// 6. AGREGASI TFN PENILAIAN ALTERNATIF
// ==========================================

$agregasiFuzzy = [];

foreach ($alternatif as $alt) {

    $idAlternatif = (int) $alt['id_alternatif'];

    foreach ($kriteria as $krit) {

        $idKriteria = (int) $krit['id_kriteria'];

        $totalA = 0;
        $totalB = 0;
        $totalC = 0;
        $jumlahPenilai = 0;

        if (
            isset($dataFuzzy[$idAlternatif]) &&
            isset($dataFuzzy[$idAlternatif][$idKriteria])
        ) {

            foreach (
                $dataFuzzy[$idAlternatif][$idKriteria]
                as $nilaiFuzzy
            ) {

                $totalA += $nilaiFuzzy['a'];
                $totalB += $nilaiFuzzy['b'];
                $totalC += $nilaiFuzzy['c'];

                $jumlahPenilai++;
            }
        }

        if ($jumlahPenilai > 0) {

            $agregasiFuzzy[$idAlternatif][$idKriteria] = [
                'a' => $totalA / $jumlahPenilai,
                'b' => $totalB / $jumlahPenilai,
                'c' => $totalC / $jumlahPenilai,
                'jumlah' => $jumlahPenilai
            ];

        } else {

            $agregasiFuzzy[$idAlternatif][$idKriteria] = [
                'a' => 0,
                'b' => 0,
                'c' => 0,
                'jumlah' => 0
            ];
        }
    }
}


// ==========================================
// 7. MENGAMBIL KEPENTINGAN KRITERIA
// ==========================================

$queryKepentingan = mysqli_query(
    $conn,
    "SELECT
        id_responden,
        id_kriteria,
        nilai
     FROM kepentingan_kriteria
     ORDER BY id_kriteria, id_responden"
);

if (!$queryKepentingan) {
    die("Gagal mengambil kepentingan kriteria: " . mysqli_error($conn));
}

$dataKepentingan = [];

while ($data = mysqli_fetch_assoc($queryKepentingan)) {

    $idKriteria = (int) $data['id_kriteria'];
    $nilai = (int) $data['nilai'];

    $tfn = konversiTFN($nilai);

    if ($tfn === null) {
        continue;
    }

    $dataKepentingan[$idKriteria][] = [
        'id_responden' => $data['id_responden'],
        'nilai_asli' => $nilai,
        'a' => $tfn[0],
        'b' => $tfn[1],
        'c' => $tfn[2]
    ];
}


// ==========================================
// 8. AGREGASI TFN KEPENTINGAN KRITERIA
// ==========================================

$agregasiKepentingan = [];

foreach ($kriteria as $krit) {

    $idKriteria = (int) $krit['id_kriteria'];

    $totalA = 0;
    $totalB = 0;
    $totalC = 0;
    $jumlahPenilai = 0;

    if (isset($dataKepentingan[$idKriteria])) {

        foreach (
            $dataKepentingan[$idKriteria]
            as $nilaiFuzzy
        ) {

            $totalA += $nilaiFuzzy['a'];
            $totalB += $nilaiFuzzy['b'];
            $totalC += $nilaiFuzzy['c'];

            $jumlahPenilai++;
        }
    }

    if ($jumlahPenilai > 0) {

        $agregasiKepentingan[$idKriteria] = [
            'a' => $totalA / $jumlahPenilai,
            'b' => $totalB / $jumlahPenilai,
            'c' => $totalC / $jumlahPenilai,
            'jumlah' => $jumlahPenilai
        ];

    } else {

        $agregasiKepentingan[$idKriteria] = [
            'a' => 0,
            'b' => 0,
            'c' => 0,
            'jumlah' => 0
        ];
    }
}


// ==========================================
// 9. DEFUZZIFIKASI DAN NORMALISASI BOBOT
// ==========================================

$totalDefuzzifikasi = 0;
$hasilBobot = [];

foreach ($kriteria as $krit) {

    $idKriteria = (int) $krit['id_kriteria'];

    $hasil = $agregasiKepentingan[$idKriteria];

    $defuzzifikasi = (
        $hasil['a'] +
        $hasil['b'] +
        $hasil['c']
    ) / 3;

    $hasilBobot[$idKriteria] = [
        'defuzzifikasi' => $defuzzifikasi,
        'bobot_normalisasi' => 0
    ];

    $totalDefuzzifikasi += $defuzzifikasi;
}


// Menghitung bobot normalisasi

if ($totalDefuzzifikasi > 0) {

    foreach ($kriteria as $krit) {

        $idKriteria = (int) $krit['id_kriteria'];

        $bobotNormalisasi =
            $hasilBobot[$idKriteria]['defuzzifikasi']
            / $totalDefuzzifikasi;

        $hasilBobot[$idKriteria]['bobot_normalisasi'] =
            $bobotNormalisasi;
    }
}


// ==========================================
// 10. DEFUZZIFIKASI MATRIKS KEPUTUSAN
// ==========================================

$matriksKeputusan = [];

foreach ($alternatif as $alt) {

    $idAlternatif = (int) $alt['id_alternatif'];

    foreach ($kriteria as $krit) {

        $idKriteria = (int) $krit['id_kriteria'];

        $hasil = $agregasiFuzzy[$idAlternatif][$idKriteria];

        $nilaiDefuzzifikasi = (
            $hasil['a'] +
            $hasil['b'] +
            $hasil['c']
        ) / 3;

        $matriksKeputusan[$idAlternatif][$idKriteria] =
            $nilaiDefuzzifikasi;
    }
}


// ==========================================
// 11. MENCARI NILAI MAKSIMUM DAN MINIMUM
// ==========================================

$nilaiEkstrem = [];

foreach ($kriteria as $krit) {

    $idKriteria = (int) $krit['id_kriteria'];

    $nilaiSemuaAlternatif = [];

    foreach ($alternatif as $alt) {

        $idAlternatif = (int) $alt['id_alternatif'];

        $nilaiSemuaAlternatif[] =
            $matriksKeputusan[$idAlternatif][$idKriteria];
    }

    if (count($nilaiSemuaAlternatif) > 0) {

        $nilaiEkstrem[$idKriteria] = [
            'maksimum' => max($nilaiSemuaAlternatif),
            'minimum' => min($nilaiSemuaAlternatif)
        ];

    } else {

        $nilaiEkstrem[$idKriteria] = [
            'maksimum' => 0,
            'minimum' => 0
        ];
    }
}


// ==========================================
// 12. NORMALISASI MATRIKS SAW
// ==========================================

$matriksNormalisasi = [];

foreach ($alternatif as $alt) {

    $idAlternatif = (int) $alt['id_alternatif'];

    foreach ($kriteria as $krit) {

        $idKriteria = (int) $krit['id_kriteria'];

        $nilai = $matriksKeputusan[$idAlternatif][$idKriteria];

        $jenis = strtolower(trim($krit['jenis']));

        if ($jenis === 'benefit') {

            $nilaiMaksimum =
                $nilaiEkstrem[$idKriteria]['maksimum'];

            if ($nilaiMaksimum > 0) {
                $hasilNormalisasi = $nilai / $nilaiMaksimum;
            } else {
                $hasilNormalisasi = 0;
            }

        } elseif ($jenis === 'cost') {

            $nilaiMinimum =
                $nilaiEkstrem[$idKriteria]['minimum'];

            if ($nilai > 0) {
                $hasilNormalisasi = $nilaiMinimum / $nilai;
            } else {
                $hasilNormalisasi = 0;
            }

        } else {

            $hasilNormalisasi = 0;
        }

        $matriksNormalisasi[$idAlternatif][$idKriteria] =
            $hasilNormalisasi;
    }
}


// ==========================================
// 13. PERHITUNGAN NILAI PREFERENSI
// ==========================================

$perhitunganPreferensi = [];
$nilaiPreferensi = [];

foreach ($alternatif as $alt) {

    $idAlternatif = (int) $alt['id_alternatif'];

    $totalPreferensi = 0;

    foreach ($kriteria as $krit) {

        $idKriteria = (int) $krit['id_kriteria'];

        $bobot = $hasilBobot[$idKriteria]['bobot_normalisasi'];

        $nilaiNormalisasi =
            $matriksNormalisasi[$idAlternatif][$idKriteria];

        $hasilPerkalian = $bobot * $nilaiNormalisasi;

        $perhitunganPreferensi[$idAlternatif][$idKriteria] =
            $hasilPerkalian;

        $totalPreferensi += $hasilPerkalian;
    }

    $nilaiPreferensi[$idAlternatif] = $totalPreferensi;
}


// ==========================================
// 14. PEMERINGKATAN ALTERNATIF
// ==========================================

$hasilPeringkat = [];

foreach ($alternatif as $alt) {

    $idAlternatif = (int) $alt['id_alternatif'];

    $hasilPeringkat[] = [
        'id_alternatif' => $idAlternatif,
        'nama_alternatif' => $alt['nama_alternatif'],
        'nilai_preferensi' => $nilaiPreferensi[$idAlternatif]
    ];
}


// Mengurutkan nilai preferensi dari terbesar ke terkecil

usort($hasilPeringkat, function ($a, $b) {

    return $b['nilai_preferensi'] <=> $a['nilai_preferensi'];

});

?>

<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Perhitungan Fuzzy SAW</title>

    <style>
        * {
            box-sizing: border-box;
        }

        body {
            font-family: Arial, sans-serif;
            background: #f4f6f9;
            margin: 0;
            padding: 25px;
            color: #333;
        }

        .container {
            max-width: 1200px;
            margin: auto;
        }

        h1 {
            color: #1e3a5f;
        }

        h2 {
            color: #24476b;
            margin-top: 35px;
        }

        .informasi {
            background: white;
            padding: 18px;
            border-radius: 8px;
            margin-bottom: 25px;
        }

        .tabel-container {
            overflow-x: auto;
            background: white;
            padding: 15px;
            border-radius: 8px;
            margin-bottom: 30px;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            background: white;
        }

        th,
        td {
            border: 1px solid #ddd;
            padding: 11px;
            text-align: center;
        }

        th {
            background: #24476b;
            color: white;
        }

        tr:nth-child(even) {
            background: #f5f7fa;
        }

        .keterangan {
            color: #555;
            line-height: 1.6;
        }

        .nilai-akhir {
            font-weight: bold;
            color: #1e3a5f;
        }

        .rekomendasi {
            background: white;
            padding: 20px;
            border-radius: 8px;
            margin-bottom: 30px;
            border-left: 5px solid #24476b;
        }
    </style>
</head>

<body>

<div class="container">

    <h1>Perhitungan Metode Fuzzy SAW</h1>

    <div class="informasi">

        <p>
            <strong>Jumlah Responden:</strong>
            <?= $jumlahResponden; ?>
        </p>

        <p>
            <strong>Jumlah Alternatif:</strong>
            <?= count($alternatif); ?>
        </p>

        <p>
            <strong>Jumlah Kriteria:</strong>
            <?= count($kriteria); ?>
        </p>

    </div>


    <!-- ==================================
         TABEL 1: AGREGASI PENILAIAN
    =================================== -->

    <h2>1. Agregasi TFN Penilaian Alternatif</h2>

    <p class="keterangan">
        Penilaian setiap responden dikonversi ke dalam bentuk
        Triangular Fuzzy Number (TFN). Selanjutnya, dilakukan
        perhitungan rata-rata nilai a, b, dan c untuk setiap
        alternatif berdasarkan masing-masing kriteria.
    </p>

    <div class="tabel-container">

        <table>
            <thead>
                <tr>
                    <th>Alternatif</th>
                    <th>Kriteria</th>
                    <th>Jumlah Penilai</th>
                    <th>Nilai a</th>
                    <th>Nilai b</th>
                    <th>Nilai c</th>
                </tr>
            </thead>

            <tbody>

                <?php foreach ($alternatif as $alt): ?>

                    <?php foreach ($kriteria as $krit): ?>

                        <?php
                        $idAlternatif = (int) $alt['id_alternatif'];
                        $idKriteria = (int) $krit['id_kriteria'];
                        $hasil = $agregasiFuzzy[$idAlternatif][$idKriteria];
                        ?>

                        <tr>
                            <td><?= htmlspecialchars($alt['nama_alternatif']); ?></td>
                            <td><?= htmlspecialchars($krit['kode_kriteria']); ?></td>
                            <td><?= $hasil['jumlah']; ?></td>
                            <td><?= number_format($hasil['a'], 2); ?></td>
                            <td><?= number_format($hasil['b'], 2); ?></td>
                            <td><?= number_format($hasil['c'], 2); ?></td>
                        </tr>

                    <?php endforeach; ?>

                <?php endforeach; ?>

            </tbody>
        </table>

    </div>


    <!-- ==================================
         TABEL 2: AGREGASI KEPENTINGAN
    =================================== -->

    <h2>2. Agregasi TFN Kepentingan Kriteria</h2>

    <p class="keterangan">
        Penilaian tingkat kepentingan setiap kriteria dari seluruh
        responden dikonversi menjadi TFN. Kemudian, dihitung
        rata-rata komponen a, b, dan c untuk setiap kriteria.
    </p>

    <div class="tabel-container">

        <table>
            <thead>
                <tr>
                    <th>Kode Kriteria</th>
                    <th>Nama Kriteria</th>
                    <th>Jumlah Penilai</th>
                    <th>Nilai a</th>
                    <th>Nilai b</th>
                    <th>Nilai c</th>
                </tr>
            </thead>

            <tbody>

                <?php foreach ($kriteria as $krit): ?>

                    <?php
                    $idKriteria = (int) $krit['id_kriteria'];
                    $hasil = $agregasiKepentingan[$idKriteria];
                    ?>

                    <tr>
                        <td><?= htmlspecialchars($krit['kode_kriteria']); ?></td>
                        <td><?= htmlspecialchars($krit['nama_kriteria']); ?></td>
                        <td><?= $hasil['jumlah']; ?></td>
                        <td><?= number_format($hasil['a'], 2); ?></td>
                        <td><?= number_format($hasil['b'], 2); ?></td>
                        <td><?= number_format($hasil['c'], 2); ?></td>
                    </tr>

                <?php endforeach; ?>

            </tbody>
        </table>

    </div>


    <!-- ==================================
         TABEL 3: DEFUZZIFIKASI DAN BOBOT
    =================================== -->

    <h2>3. Defuzzifikasi dan Normalisasi Bobot Kriteria</h2>

    <p class="keterangan">
        Nilai TFN hasil agregasi kepentingan kriteria diubah
        menjadi nilai tegas melalui defuzzifikasi. Selanjutnya,
        nilai defuzzifikasi dinormalisasi untuk memperoleh
        bobot masing-masing kriteria.
    </p>

    <div class="tabel-container">

        <table>
            <thead>
                <tr>
                    <th>Kode Kriteria</th>
                    <th>Nama Kriteria</th>
                    <th>Nilai Defuzzifikasi</th>
                    <th>Bobot Normalisasi</th>
                </tr>
            </thead>

            <tbody>

                <?php foreach ($kriteria as $krit): ?>

                    <?php
                    $idKriteria = (int) $krit['id_kriteria'];
                    $hasil = $hasilBobot[$idKriteria];
                    ?>

                    <tr>
                        <td><?= htmlspecialchars($krit['kode_kriteria']); ?></td>
                        <td><?= htmlspecialchars($krit['nama_kriteria']); ?></td>
                        <td><?= number_format($hasil['defuzzifikasi'], 4); ?></td>
                        <td><?= number_format($hasil['bobot_normalisasi'], 4); ?></td>
                    </tr>

                <?php endforeach; ?>

            </tbody>

            <tfoot>
                <tr>
                    <th colspan="2">Total</th>
                    <th><?= number_format($totalDefuzzifikasi, 4); ?></th>
                    <th>
                        <?php
                        $totalBobot = 0;

                        foreach ($hasilBobot as $bobot) {
                            $totalBobot += $bobot['bobot_normalisasi'];
                        }

                        echo number_format($totalBobot, 4);
                        ?>
                    </th>
                </tr>
            </tfoot>
        </table>

    </div>


    <!-- ==================================
         TABEL 4: MATRIKS KEPUTUSAN
    =================================== -->

    <h2>4. Matriks Keputusan Hasil Defuzzifikasi</h2>

    <p class="keterangan">
        Nilai TFN hasil agregasi penilaian alternatif diubah
        menjadi nilai tegas menggunakan rumus defuzzifikasi:
        (a + b + c) / 3. Hasilnya menjadi matriks keputusan
        yang akan digunakan dalam proses normalisasi SAW.
    </p>

    <div class="tabel-container">

        <table>
            <thead>
                <tr>
                    <th>Alternatif</th>

                    <?php foreach ($kriteria as $krit): ?>
                        <th><?= htmlspecialchars($krit['kode_kriteria']); ?></th>
                    <?php endforeach; ?>

                </tr>
            </thead>

            <tbody>

                <?php foreach ($alternatif as $alt): ?>

                    <?php $idAlternatif = (int) $alt['id_alternatif']; ?>

                    <tr>
                        <td><?= htmlspecialchars($alt['nama_alternatif']); ?></td>

                        <?php foreach ($kriteria as $krit): ?>

                            <?php $idKriteria = (int) $krit['id_kriteria']; ?>

                            <td>
                                <?= number_format(
                                    $matriksKeputusan[$idAlternatif][$idKriteria],
                                    4
                                ); ?>
                            </td>

                        <?php endforeach; ?>

                    </tr>

                <?php endforeach; ?>

            </tbody>
        </table>

    </div>


    <!-- ==================================
         TABEL 5: NORMALISASI SAW
    =================================== -->

    <h2>5. Matriks Normalisasi SAW</h2>

    <p class="keterangan">
        Matriks keputusan dinormalisasi berdasarkan jenis
        masing-masing kriteria. Untuk kriteria Benefit digunakan
        pembagian nilai alternatif dengan nilai maksimum.
        Sedangkan untuk kriteria Cost digunakan pembagian
        nilai minimum dengan nilai alternatif.
    </p>

    <div class="tabel-container">

        <table>
            <thead>
                <tr>
                    <th>Alternatif</th>

                    <?php foreach ($kriteria as $krit): ?>
                        <th>
                            <?= htmlspecialchars($krit['kode_kriteria']); ?>
                            <br>
                            <small><?= htmlspecialchars($krit['jenis']); ?></small>
                        </th>
                    <?php endforeach; ?>

                </tr>
            </thead>

            <tbody>

                <?php foreach ($alternatif as $alt): ?>

                    <?php $idAlternatif = (int) $alt['id_alternatif']; ?>

                    <tr>
                        <td><?= htmlspecialchars($alt['nama_alternatif']); ?></td>

                        <?php foreach ($kriteria as $krit): ?>

                            <?php $idKriteria = (int) $krit['id_kriteria']; ?>

                            <td>
                                <?= number_format(
                                    $matriksNormalisasi[$idAlternatif][$idKriteria],
                                    4
                                ); ?>
                            </td>

                        <?php endforeach; ?>

                    </tr>

                <?php endforeach; ?>

            </tbody>
        </table>

    </div>


    <!-- ==================================
         TABEL 6: NILAI PREFERENSI
    =================================== -->

    <h2>6. Perhitungan Nilai Preferensi (V)</h2>

    <p class="keterangan">
        Nilai preferensi dihitung dengan mengalikan setiap nilai
        normalisasi alternatif dengan bobot kriteria yang sesuai.
        Seluruh hasil perkalian kemudian dijumlahkan untuk
        memperoleh nilai preferensi setiap alternatif.
    </p>

    <p>
        <strong>
            V<sub>i</sub> = Σ (w<sub>j</sub> × r<sub>ij</sub>)
        </strong>
    </p>

    <div class="tabel-container">

        <table>
            <thead>
                <tr>
                    <th>Alternatif</th>

                    <?php foreach ($kriteria as $krit): ?>
                        <th><?= htmlspecialchars($krit['kode_kriteria']); ?></th>
                    <?php endforeach; ?>

                    <th>Nilai Preferensi (V)</th>
                </tr>
            </thead>

            <tbody>

                <?php foreach ($alternatif as $alt): ?>

                    <?php $idAlternatif = (int) $alt['id_alternatif']; ?>

                    <tr>
                        <td><?= htmlspecialchars($alt['nama_alternatif']); ?></td>

                        <?php foreach ($kriteria as $krit): ?>

                            <?php $idKriteria = (int) $krit['id_kriteria']; ?>

                            <td>
                                <?= number_format(
                                    $perhitunganPreferensi[$idAlternatif][$idKriteria],
                                    4
                                ); ?>
                            </td>

                        <?php endforeach; ?>

                        <td class="nilai-akhir">
                            <?= number_format($nilaiPreferensi[$idAlternatif], 4); ?>
                        </td>

                    </tr>

                <?php endforeach; ?>

            </tbody>
        </table>

    </div>


    <!-- ==================================
         TABEL 7: PEMERINGKATAN
    =================================== -->

    <h2>7. Hasil Pemeringkatan Alternatif</h2>

    <p class="keterangan">
        Pemeringkatan dilakukan dengan mengurutkan nilai
        preferensi setiap alternatif dari nilai terbesar
        hingga nilai terkecil. Alternatif dengan nilai
        preferensi tertinggi memperoleh peringkat pertama
        dan menjadi rekomendasi utama.
    </p>

    <div class="tabel-container">

        <table>
            <thead>
                <tr>
                    <th>Peringkat</th>
                    <th>Nama Alternatif</th>
                    <th>Nilai Preferensi (V)</th>
                    <th>Keterangan</th>
                </tr>
            </thead>

            <tbody>

                <?php
                $peringkat = 1;

                foreach ($hasilPeringkat as $hasil):
                ?>

                    <tr>
                        <td><?= $peringkat; ?></td>

                        <td>
                            <?= htmlspecialchars($hasil['nama_alternatif']); ?>
                        </td>

                        <td class="nilai-akhir">
                            <?= number_format($hasil['nilai_preferensi'], 4); ?>
                        </td>

                        <td>
                            <?= $peringkat === 1
                                ? 'Rekomendasi Utama'
                                : 'Alternatif Rekomendasi'; ?>
                        </td>
                    </tr>

                <?php
                    $peringkat++;
                endforeach;
                ?>

            </tbody>
        </table>

    </div>


    <!-- ==================================
         REKOMENDASI TERBAIK
    =================================== -->

    <?php if (count($hasilPeringkat) > 0): ?>

        <div class="rekomendasi">

            <h2>Rekomendasi Destinasi Wisata Terbaik</h2>

            <p>
                Berdasarkan hasil perhitungan metode Fuzzy SAW,
                destinasi wisata yang memperoleh nilai preferensi
                tertinggi adalah:
            </p>

            <h3>
                <?= htmlspecialchars($hasilPeringkat[0]['nama_alternatif']); ?>
            </h3>

            <p>
                <strong>Nilai Preferensi:</strong>
                <?= number_format(
                    $hasilPeringkat[0]['nilai_preferensi'],
                    4
                ); ?>
            </p>

        </div>

    <?php endif; ?>

</div>

</body>
</html>
