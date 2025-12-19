<?php
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $nama = $_POST['nama'];
    $nim = $_POST['nim'];
    $matkul = $_POST['matkul'];
    $tugas = $_POST['tugas'];
    $uts = $_POST['uts'];
    $uas = $_POST['uas'];

    // Hitung Nilai Akhir
    $nilai_akhir = ($tugas * 0.3) + ($uts * 0.3) + ($uas * 0.4);

    // Konversi Nilai Huruf & Status
    if ($nilai_akhir >= 85) {
        $huruf = "A"; $status = "Lulus (Sangat Memuaskan)"; $warna = "#d4edda"; // Hijau muda
    } elseif ($nilai_akhir >= 70) {
        $huruf = "B"; $status = "Lulus (Memuaskan)"; $warna = "#d4edda";
    } elseif ($nilai_akhir >= 60) {
        $huruf = "C"; $status = "Lulus (Cukup)"; $warna = "#d4edda";
    } elseif ($nilai_akhir >= 40) {
        $huruf = "D"; $status = "Tidak Lulus (Kurang)"; $warna = "#f8d7da"; // Merah muda
    } else {
        $huruf = "E"; $status = "Tidak Lulus (Gagal)"; $warna = "#f8d7da";
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Hasil Perhitungan Nilai</title>
    <style>
        table { width: 80%; border-collapse: collapse; margin-top: 20px; }
        th, td { border: 1px solid #999; padding: 10px; text-align: center; }
        th { background-color: #eee; }
    </style>
</head>
<body>
    <h2>Hasil Perhitungan Nilai</h2>
    <table>
        <thead>
            <tr>
                <th>Nama</th>
                <th>NIM</th>
                <th>Mata Kuliah</th>
                <th>Tugas</th>
                <th>UTS</th>
                <th>UAS</th>
                <th>Nilai Akhir</th>
                <th>Huruf</th>
                <th>Status</th>
            </tr>
        </thead>
        <tbody>
            <tr style="background-color: <?php echo $warna; ?>;">
                <td><?php echo $nama; ?></td>
                <td><?php echo $nim; ?></td>
                <td><?php echo $matkul; ?></td>
                <td><?php echo $tugas; ?></td>
                <td><?php echo $uts; ?></td>
                <td><?php echo $uas; ?></td>
                <td><?php echo number_format($nilai_akhir, 2); ?></td>
                <td><?php echo $huruf; ?></td>
                <td><?php echo $status; ?></td>
            </tr>
        </tbody>
    </table>
    <br>
    <a href="index.php">Kembali ke Form</a>
</body>
</html>