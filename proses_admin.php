<?php
include 'koneksi.php';
$aksi = $_GET['aksi'] ?? $_POST['aksi'] ?? '';
$entitas = $_GET['entitas'] ?? $_POST['entitas'] ?? 'admin';

// Primary key tiap tabel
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

// Fungsi escape
function esc($koneksi, $val){ return mysqli_real_escape_string($koneksi,$val); }

// ================= TAMBAH =================
if($aksi=='tambah'){
    if($_SERVER['REQUEST_METHOD']=='GET'){
        // Form Tambah
        $fields_res = mysqli_query($koneksi,"SHOW COLUMNS FROM $entitas");
        echo "<h3>Tambah $entitas</h3><form method='POST' action='proses.php'>";
        echo "<input type='hidden' name='aksi' value='tambah'><input type='hidden' name='entitas' value='$entitas'>";
        while($f = mysqli_fetch_assoc($fields_res)){
            if($f['Field']==$key || $f['Field']=='deleted_at') continue;
            echo "<input type='text' name='{$f['Field']}' placeholder='{$f['Field']}' required><br>";
        }
        echo "<button type='submit'>Simpan</button></form>";
    } else {
        // Proses insert
        $fields = array_keys($_POST);
        $values = array_map(function($v) use($koneksi){ return "'".esc($koneksi,$v)."'"; }, $_POST);
        unset($fields[array_search('aksi',$fields)]);
        unset($fields[array_search('entitas',$fields)]);
        unset($values[array_search("'".esc($koneksi,$_POST['aksi'])."'",$values)]);
        unset($values[array_search("'".esc($koneksi,$_POST['entitas'])."'",$values)]);
        $sql = "INSERT INTO $entitas (".implode(',',$fields).") VALUES (".implode(',',$values).")";
        mysqli_query($koneksi,$sql);
        header("Location: dashboard_admin.php?entitas=$entitas");
    }
}

// ================= UPDATE =================
if($aksi=='edit'){
    $id = esc($koneksi,$_GET['id']);
    $res = mysqli_query($koneksi,"SELECT * FROM $entitas WHERE $key='$id'");
    $row = mysqli_fetch_assoc($res);
    echo "<h3>Edit $entitas</h3><form method='POST' action='proses.php'>";
    echo "<input type='hidden' name='aksi' value='update'><input type='hidden' name='entitas' value='$entitas'>";
    echo "<input type='hidden' name='$key' value='$id'>";
    foreach($row as $f=>$v){
        if($f==$key || $f=='deleted_at') continue;
        echo "<input type='text' name='$f' value='$v' placeholder='$f' required><br>";
    }
    echo "<button type='submit'>Update</button></form>";
}
if($aksi=='update' && $_SERVER['REQUEST_METHOD']=='POST'){
    $id = esc($koneksi,$_POST[$key]);
    $sets = [];
    foreach($_POST as $f=>$v){
        if(in_array($f,['aksi','entitas',$key])) continue;
        $sets[] = "$f='".esc($koneksi,$v)."'";
    }
    mysqli_query($koneksi,"UPDATE $entitas SET ".implode(',',$sets)." WHERE $key='$id'");
    header("Location: dashboard_admin.php?entitas=$entitas");
}

// ================= SOFT DELETE =================
if($aksi=='hapus'){
    $id = esc($koneksi,$_GET['id']);
    mysqli_query($koneksi,"UPDATE $entitas SET deleted_at=NOW() WHERE $key='$id'");
    header("Location: dashboard_admin.php?entitas=$entitas");
}

// ================= RESTORE =================
if($aksi=='restore'){
    $id = esc($koneksi,$_GET['id']);
    mysqli_query($koneksi,"UPDATE $entitas SET deleted_at=NULL WHERE $key='$id'");
    header("Location: dashboard_admin.php?entitas=$entitas&view=trash");
}
?>
