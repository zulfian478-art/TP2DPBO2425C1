<?php

require_once "hp.php";
require_once "elektronik.php";
require_once "barang.php";
session_start();
/* ==================== DATA AWAL ==================== */
// Fungsi untuk mengembalikan 5 data HP default
function getDefaultData() {
    return [
        new Hp(1, "iPhone", "1500", "Apple", "1 Tahun", "20W", "A16 Bionic", "6GB", "128GB"),
        new Hp(2, "Galaxy S22", "1200", "Samsung", "2 Tahun", "25W", "Exynos 2200", "8GB", "256GB"),
        new Hp(3, "Redmi Note", "300", "Xiaomi", "1 Tahun", "33W", "Snapdragon 695", "6GB", "128GB"),
        new Hp(4, "Pixel 7", "800", "Google", "2 Tahun", "20W", "Tensor G2", "8GB", "128GB"),
        new Hp(5, "ROG Phone", "1000", "Asus", "2 Tahun", "65W", "Snapdragon 8 Gen 2", "16GB", "512GB")
    ];
}

// Mapping foto default berdasarkan nama HP
$fotos = [
    "iPhone" => "foto/iphone.jpg",
    "Galaxy S22" => "foto/Galaxy S22.jpg",
    "Redmi Note" => "foto/redmi.jpg",
    "Pixel 7" => "foto/pixel.jpg",
    "ROG Phone" => "foto/rog.jpg"
];

/* ==================== SESSION ==================== */
// Jika session belum ada, isi dengan 5 data default
if (!isset($_SESSION['daftarHp'])) {
    $_SESSION['daftarHp'] = getDefaultData();
}
$daftarHp = $_SESSION['daftarHp'];

// Jika belum ada foto custom, buat array kosong
if (!isset($_SESSION['fotoCustom'])) {
    $_SESSION['fotoCustom'] = [];
}
$fotoCustom = $_SESSION['fotoCustom'];

/* ==================== CRUD ==================== */
// Tambah data HP baru (dengan upload foto opsional)
if (isset($_POST['tambah'])) {
    $id = $_POST['id'];
    $nama = $_POST['nama'];
    $harga = $_POST['harga'];
    $merk = $_POST['merk'];
    $garansi = $_POST['garansi'];
    $daya = $_POST['daya'];
    $prosesor = $_POST['prosesor'];
    $ram = $_POST['ram'];
    $storage = $_POST['storage'];

    // Buat objek baru
    $daftarHp[] = new Hp($id, $nama, $harga, $merk, $garansi, $daya, $prosesor, $ram, $storage);

    // Upload foto jika ada
    if (isset($_FILES['foto']) && $_FILES['foto']['error'] == 0) {
        $targetDir = "foto/";
        // Simpan dengan nama unik (misalnya sesuai nama barang + timestamp)
        $fileName = strtolower(str_replace(" ", "_", $nama)) . "_" . time() . ".jpg";
        $targetFile = $targetDir . $fileName;

        if (move_uploaded_file($_FILES['foto']['tmp_name'], $targetFile)) {
            // Simpan ke foto custom untuk nama HP ini
            $fotoCustom[$nama] = $targetFile;
        }
    }
}

// Hapus data
if (isset($_GET['hapus'])) {
    $index = $_GET['hapus'];
    unset($daftarHp[$index]);
    $daftarHp = array_values($daftarHp);
}

// Reset ke 5 data awal
if (isset($_POST['reset_default'])) {
    $daftarHp = getDefaultData();
    $fotoCustom = []; // hapus foto custom
}

// Reset semua data
if (isset($_POST['reset_all'])) {
    $daftarHp = [];
    $fotoCustom = [];
}

/* Simpan kembali ke session */
$_SESSION['daftarHp'] = $daftarHp;
$_SESSION['fotoCustom'] = $fotoCustom;
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Toko HP - CRUD</title>
    <style>
        body { font-family: Arial, sans-serif; padding: 20px; }
        table { border-collapse: collapse; width: 100%; margin-top: 20px; }
        table, th, td { border: 1px solid black; }
        th, td { padding: 8px; text-align: center; }
        h2 { margin-bottom: 0; }
        form { margin-top: 20px; }
        button { margin: 5px; padding: 6px 12px; }
        img { width: 80px; height: auto; }
    </style>
</head>
<body>

    <h2>Daftar HP</h2>

    <!-- Tombol reset -->
    <form method="post">
        <button type="submit" name="reset_default">Reset ke Data Awal</button>
        <button type="submit" name="reset_all">Reset Semua Data</button>
    </form>

    <!-- Tabel daftar HP -->
    <table>
        <tr>
            <th>Foto</th>
            <th>ID</th>
            <th>Nama</th>
            <th>Harga</th>
            <th>Merk</th>
            <th>Garansi</th>
            <th>Daya</th>
            <th>Prosesor</th>
            <th>RAM</th>
            <th>Storage</th>
            <th>Aksi</th>
        </tr>
        <?php foreach ($daftarHp as $index => $hp): ?>
        <tr>
            <td>
                <?php 
                $nama = $hp->getNama();
                if (isset($fotoCustom[$nama])) {
                    // Gunakan foto custom jika ada
                    echo "<img src='{$fotoCustom[$nama]}' alt='$nama'>";
                } elseif (isset($fotos[$nama])) {
                    // Jika tidak ada custom, gunakan default mapping
                    echo "<img src='{$fotos[$nama]}' alt='$nama'>";
                } else {
                    // Jika tidak ada keduanya
                    echo "Tidak ada foto";
                }
                ?>
            </td>
            <td><?= $hp->getId() ?></td>
            <td><?= $hp->getNama() ?></td>
            <td><?= $hp->getHarga() ?></td>
            <td><?= $hp->getMerk() ?></td>
            <td><?= $hp->getGaransi() ?></td>
            <td><?= $hp->getDaya() ?></td>
            <td><?= $hp->getProsesor() ?></td>
            <td><?= $hp->getRam() ?></td>
            <td><?= $hp->getStorage() ?></td>
            <td><a href="?hapus=<?= $index ?>" onclick="return confirm('Hapus data ini?')">Hapus</a></td>
        </tr>
        <?php endforeach; ?>
    </table>

    <!-- Form tambah data -->
    <h3>Tambah HP Baru</h3>
    <form method="post" enctype="multipart/form-data">
        <input type="text" name="id" placeholder="ID" required>
        <input type="text" name="nama" placeholder="Nama" required>
        <input type="text" name="harga" placeholder="Harga" required>
        <input type="text" name="merk" placeholder="Merk" required>
        <input type="text" name="garansi" placeholder="Garansi" required>
        <input type="text" name="daya" placeholder="Daya" required>
        <input type="text" name="prosesor" placeholder="Prosesor" required>
        <input type="text" name="ram" placeholder="RAM" required>
        <input type="text" name="storage" placeholder="Storage" required>
        <input type="file" name="foto" accept="image/*"> <!-- upload foto -->
        <button type="submit" name="tambah">Tambah</button>
    </form>

</body>
</html>
