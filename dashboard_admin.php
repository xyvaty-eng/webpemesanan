<?php
include 'koneksi.php';

$entitas = $_GET['entitas'] ?? 'admin';
$view = $_GET['view'] ?? ''; // ''=aktif, 'trash'=data terhapus

// Map primary key tiap tabel
$primaryKey = [
    'admin' => 'id_admin',
    'user' => 'id_user',
    'tiket' => 'id_tiket',
    'pemesanan' => 'id_pemesanan',
    'detail_pemesanan' => 'id_detail',
    'event_konser' => 'id_event',
    'venue' => 'id_venue',
    'pembayaran' => 'id_pembayaran'
];
$key = $primaryKey[$entitas] ?? 'id';

// Ambil data sesuai view
if($view=='trash'){
    $data = mysqli_query($koneksi, "SELECT * FROM $entitas WHERE deleted_at IS NOT NULL");
} else {
    $data = mysqli_query($koneksi, "SELECT * FROM $entitas WHERE deleted_at IS NULL");
}

// Ambil field tabel
$fields_res = mysqli_query($koneksi, "SHOW COLUMNS FROM $entitas");
$fields = [];
while($f = mysqli_fetch_assoc($fields_res)) $fields[] = $f['Field'];
?>
<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<title>Dashboard Admin</title>
<style>
body {
    font-family: Arial, sans-serif;
    background-color: #f0f4f8;
    color: #333;
    margin: 0;
    padding: 0;
}

h2 {
    text-align: center;
    color: #2c3e50;
    margin-top: 20px;
}

table { 
    border-collapse: collapse; 
    width: 90%; 
    margin: 20px auto; 
    background-color: #ffffff;
    box-shadow: 0 4px 8px rgba(0,0,0,0.1);
}

th, td { 
    border: 1px solid #ddd; 
    padding: 10px; 
    text-align: center; 
}

th {
    background-color: #3498db;
    color: #fff;
}

tr:nth-child(even) {
    background-color: #f2f6fb;
}

tr:hover {
    background-color: #dbe9f9;
}

a { 
    margin: 0 5px; 
    text-decoration: none; 
    padding: 5px 10px; 
    border-radius: 4px;
    transition: 0.3s;
}

a:hover {
    opacity: 0.8;
}

a[href*="tambah"] {
    background-color: #2ecc71;
    color: white;
}

a[href*="view=trash"] {
    background-color: #e67e22;
    color: white;
}

a[href*="restore"] {
    background-color: #16a085;
    color: white;
}

a[href*="edit"] {
    background-color: #2980b9;
    color: white;
}

a[href*="hapus"] {
    background-color: #c0392b;
    color: white;
}
</style>
</head>
<body>
<h2>Dashboard Admin - <?= ucfirst($entitas) ?> <?= $view=='trash'?'(Trash)':'' ?></h2>

<!-- Menu entitas -->
<div style="text-align:center;">
<?php foreach($primaryKey as $e=>$pk){
    echo "<a href='?entitas=$e'>".ucfirst($e)."</a>";
} ?>
</div>

<!-- Link Tambah / Trash / Restore -->
<div style="text-align:center; margin:10px;">
<a href="proses.php?aksi=tambah&entitas=<?= $entitas ?>">Tambah Data</a>
<?php if($view=='trash'): ?>
    <a href="?entitas=<?= $entitas ?>">Kembali ke Aktif</a>
<?php else: ?>
    <a href="?entitas=<?= $entitas ?>&view=trash">Lihat Trash</a>
<?php endif; ?>
</div>

<!-- Tabel data -->
<table>
<tr>
<?php foreach($fields as $f) echo "<th>$f</th>"; ?>
<th>Aksi</th>
</tr>
<?php while($row = mysqli_fetch_assoc($data)): ?>
<tr>
<?php foreach($fields as $f) echo "<td>{$row[$f]}</td>"; ?>
<td>
<?php if($view=='trash'): ?>
    <a href="proses.php?aksi=restore&entitas=<?= $entitas ?>&id=<?= $row[$key] ?>" onclick="return confirm('Restore data ini?')">Restore</a>
<?php else: ?>
    <a href="proses.php?aksi=edit&entitas=<?= $entitas ?>&id=<?= $row[$key] ?>">Edit</a>
    <a href="proses.php?aksi=hapus&entitas=<?= $entitas ?>&id=<?= $row[$key] ?>" onclick="return confirm('Hapus data ini?')">Hapus</a>
<?php endif; ?>
</td>
</tr>
<?php endwhile; ?>
</table>
</body>
</html>
