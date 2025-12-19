<!DOCTYPE html>
<html>
<head>
    <title>Form Penilaian Mahasiswa</title>
    <style>
        body { font-family: sans-serif; padding: 20px; }
        .form-container { width: 300px; border: 1px solid #ccc; padding: 20px; border-radius: 10px; }
        input, select { width: 100%; margin-bottom: 10px; padding: 5px; }
    </style>
</head>
<body>
    <div class="form-container">
        <h3>Input Nilai Mahasiswa</h3>
        <form action="hitung_nilai.php" method="POST">
            <input type="text" name="nama" placeholder="Nama Mahasiswa" required>
            <input type="text" name="nim" placeholder="NIM" required>
            <select name="matkul">
                <option value="Pemrograman Web">Pemrograman Web</option>
                <option value="Basis Data">Basis Data</option>
                <option value="Jaringan Komputer">Jaringan Komputer</option>
            </select>
            <input type="number" name="tugas" placeholder="Nilai Tugas (0-100)" min="0" max="100" required>
            <input type="number" name="uts" placeholder="Nilai UTS (0-100)" min="0" max="100" required>
            <input type="number" name="uas" placeholder="Nilai UAS (0-100)" min="0" max="100" required>
            <button type="submit">Hitung Nilai</button>
        </form>
    </div>
</body>
</html>