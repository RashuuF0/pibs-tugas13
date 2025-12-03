<?php
include "koneksi.php";

$user_id = $_GET['user'] ?? 1;

/* INSERT */
if (isset($_POST['tambah'])) {
    $nama  = $_POST['nama'];
    $tahun = $_POST['tahun'];

    mysqli_query($conn, "INSERT INTO pengalaman (nama, tahun, id_user)
                         VALUES ('$nama', '$tahun', '$user_id')");
    header("Location: adminPengalaman.php?user=$user_id");
    exit;
}

/* DELETE */
if (isset($_GET['hapus'])) {
    $id = $_GET['hapus'];
    mysqli_query($conn, "DELETE FROM pengalaman WHERE id=$id");
    header("Location: adminPengalaman.php?user=$user_id");
    exit;
}

/* EDIT MODE */
$editMode = false;
$dataEdit = null;

if (isset($_GET['edit'])) {
    $editMode = true;
    $id = $_GET['edit'];
    $result = mysqli_query($conn, "SELECT * FROM pengalaman WHERE id=$id");
    $dataEdit = mysqli_fetch_assoc($result);
}

/* UPDATE */
if (isset($_POST['update'])) {
    $id    = $_POST['id'];
    $nama  = $_POST['nama'];
    $tahun = $_POST['tahun'];

    mysqli_query($conn, "UPDATE pengalaman SET 
                            nama='$nama',
                            tahun='$tahun'
                         WHERE id=$id");

    header("Location: adminPengalaman.php?user=$user_id");
    exit;
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<title>Admin Pengalaman</title>
<link rel="stylesheet" href="Main.css">

<style>
/* FORM WRAPPER */
.form-box {
    width: 90%;
    max-width: 600px; /* Form max-width disesuaikan */
    margin: 50px auto;
    background: #111;
    padding: 30px;
    border-radius: 18px;
    border: 1px solid gold;
    box-shadow: 0 0 25px rgba(255, 215, 0, 0.6);
    text-align: center; /* Center form secara horizontal */
}

/* JUDUL */
h2 {
    color: gold;
    font-size: 32px;
    margin-bottom: 25px;
}

/* INPUT */
input[type=text] {
    width: 100%;
    padding: 12px;
    border-radius: 10px;
    border: 1px solid #333;
    background: #1b1b1b;
    color: #fff;
    margin-bottom: 15px;
    font-size: 16px;
}

/* TOMBOL */
button {
    width: 100%;
    padding: 14px;
    background: gold;
    color: black;
    border: none;
    border-radius: 10px;
    font-size: 17px;
    font-weight: bold;
    cursor: pointer;
}
button:hover { background: rgb(255, 240, 140); }

/* TABEL */
table {
    width: 90%;
    margin: auto;
    margin-top: 40px;
    background: #111;
    border-collapse: collapse;
    color: white;
}

table th {
    background: #222;
    border: 1px solid #444;
    color: gold;
    padding: 12px;
}

table td {
    border: 1px solid #333;
    padding: 12px;
    text-align: center;
}

/* LINK AKSI */
a { color: gold; text-decoration:none; font-weight:bold; }
a:hover { color: #ffef9b; }

/* Responsivitas untuk ukuran layar kecil */
@media (max-width: 600px) {
    .form-box {
        width: 95%; /* Lebar form lebih kecil di layar kecil */
    }

    table th, table td {
        padding: 10px; /* Padding tabel lebih kecil */
    }
}
</style>
</head>
<body>
    
<a class="back" href="Main.php?user=<?= $user_id ?>">← Back to Main</a>

<h2>Form Tambah Pengalaman</h2>

<div class="form-box">
<form method="POST">

    <?php if ($editMode) { ?>
        <input type="hidden" name="id" value="<?= $dataEdit['id']; ?>">
    <?php } ?>

    Pengalaman :<br>
    <input type="text" name="nama" value="<?= $editMode ? $dataEdit['nama'] : "" ?>" required>

    Tahun :<br>
    <input type="text" name="tahun" value="<?= $editMode ? $dataEdit['tahun'] : "" ?>" required>

    <button type="submit" name="<?= $editMode ? 'update' : 'tambah' ?>">
        <?= $editMode ? 'Update' : 'Simpan' ?>
    </button>

</form>
</div>

<h2>Data Pengalaman</h2>

<table>
<tr>
    <th>No</th>
    <th>Pengalaman</th>
    <th>Tahun</th>
    <th>Aksi</th>
</tr>

<?php
$no = 1;
$result = mysqli_query($conn, "SELECT * FROM pengalaman WHERE id_user=$user_id");
while ($row = mysqli_fetch_assoc($result)) {
?>
<tr>
    <td><?= $no++; ?></td>
    <td><?= $row['nama']; ?></td>
    <td><?= $row['tahun']; ?></td>
    <td>
        <a href="adminPengalaman.php?edit=<?= $row['id']; ?>&user=<?= $user_id ?>">Edit</a> |
        <a href="adminPengalaman.php?hapus=<?= $row['id']; ?>&user=<?= $user_id ?>"
           onclick="return confirm('Yakin mau hapus?')">Hapus</a>
    </td>
</tr>
<?php } ?>
</table>

</body>
</html>
