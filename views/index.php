<?php
require_once __DIR__ . '/../controllers/MahasiswaController.php';

$controller = new MahasiswaController();

$controller->create();
$controller->update();
$controller->delete();

$data = $controller->read();
$edit = isset($_GET['edit']) ? $controller->readOne($_GET['edit']) : null;
?>

<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<title>CRUD Mahasiswa</title>
<style>
body{
    font-family: Arial, sans-serif;
    background:#f4f6f8;
}
.container{
    max-width:900px;
    margin:30px auto;
    background:#fff;
    padding:25px;
    border-radius:10px;
    box-shadow:0 4px 15px rgba(0,0,0,.1);
}
h1{
    text-align:center;
    color:#4a4ae6;
}
form{
    background:#f9f9f9;
    padding:20px;
    border-radius:8px;
    margin-bottom:25px;
}
input{
    width:100%;
    padding:10px;
    margin-top:5px;
    margin-bottom:15px;
    border:1px solid #ccc;
    border-radius:5px;
}
button{
    padding:10px 20px;
    background:#4a4ae6;
    color:#fff;
    border:none;
    border-radius:5px;
    cursor:pointer;
}
button:hover{
    background:#3737c7;
}
table{
    width:100%;
    border-collapse:collapse;
}
th, td{
    padding:12px;
    border-bottom:1px solid #ddd;
}
th{
    background:#4a4ae6;
    color:#fff;
}
a{
    text-decoration:none;
    padding:6px 10px;
    border-radius:5px;
    color:#fff;
}
.edit{ background:#f0ad4e; }
.delete{ background:#d9534f; }
</style>
</head>

<body>
<div class="container">
    <h1>Manajemen Mahasiswa</h1>

    <form method="POST">
        <input type="hidden" name="action" value="<?= $edit ? 'update' : 'create' ?>">
        <?php if($edit): ?>
            <input type="hidden" name="id" value="<?= $edit['id'] ?>">
        <?php endif; ?>

        <label>Nama</label>
        <input type="text" name="nama" required value="<?= $edit['nama'] ?? '' ?>">

        <label>NIM</label>
        <input type="text" name="nim" required value="<?= $edit['nim'] ?? '' ?>">

        <label>Jurusan</label>
        <input type="text" name="jurusan" required value="<?= $edit['jurusan'] ?? '' ?>">

        <button type="submit">
            <?= $edit ? 'Update' : 'Simpan' ?>
        </button>
    </form>

    <table>
        <tr>
            <th>No</th>
            <th>Nama</th>
            <th>NIM</th>
            <th>Jurusan</th>
            <th>Aksi</th>
        </tr>
        <?php $no=1; foreach($data as $m): ?>
        <tr>
            <td><?= $no++ ?></td>
            <td><?= htmlspecialchars($m['nama']) ?></td>
            <td><?= htmlspecialchars($m['nim']) ?></td>
            <td><?= htmlspecialchars($m['jurusan']) ?></td>
            <td>
                <a href="?edit=<?= $m['id'] ?>" class="edit">Edit</a>
                <a href="?action=delete&id=<?= $m['id'] ?>" 
                   class="delete"
                   onclick="return confirm('Hapus data?')">Hapus</a>
            </td>
        </tr>
        <?php endforeach; ?>
    </table>
</div>
</body>
</html>
