<?php
// KONEKSI DATABASE
$host = "localhost";
$db   = "absensi_db";
$user = "root";
$pass = "";

try {
    $pdo = new PDO("mysql:host=$host;dbname=$db;charset=utf8", $user, $pass);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
} catch (PDOException $e) {
    die("Koneksi gagal: " . $e->getMessage());
}

// SIMPAN DATA
if (isset($_POST['simpan'])) {
    $stmt = $pdo->prepare("INSERT INTO absen (nama, tanggal, jam_masuk, keterangan)
                           VALUES (?, ?, ?, ?)");

    $stmt->execute([
        $_POST['nama'],
        $_POST['tanggal'],
        $_POST['jam_masuk'],
        $_POST['keterangan']
    ]);

    echo "<p style='color:green;'>✅ Absensi berhasil dicatat!</p>";
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Sistem Absensi</title>
</head>
<body>

<h2>Input Absensi</h2>

<form method="POST">
    <label>Nama:</label><br>
    <input type="text" name="nama" required><br><br>

    <label>Tanggal:</label><br>
    <input type="date" name="tanggal" required><br><br>

    <label>Jam Masuk:</label><br>
    <input type="time" name="jam_masuk" required><br><br>

    <label>Keterangan:</label><br>
    <select name="keterangan">
        <option value="Hadir">Hadir</option>
        <option value="Sakit">Sakit</option>
        <option value="Izin">Izin</option>
        <option value="Alpha">Alpha</option>
    </select><br><br>

    <button type="submit" name="simpan">Simpan</button>
</form>

<hr>

<h2>Daftar Hadir</h2>

<table border="1" cellpadding="10">
    <tr>
        <th>ID</th>
        <th>Nama</th>
        <th>Tanggal</th>
        <th>Jam Masuk</th>
        <th>Keterangan</th>
    </tr>

<?php
$stmt = $pdo->query("SELECT * FROM absen ORDER BY id_absen DESC");
while ($row = $stmt->fetch(PDO::FETCH_ASSOC)) {
    echo "<tr>
            <td>{$row['id_absen']}</td>
            <td>{$row['nama']}</td>
            <td>{$row['tanggal']}</td>
            <td>{$row['jam_masuk']}</td>
            <td>{$row['keterangan']}</td>
          </tr>";
}
?>

</table>

</body>
</html>
