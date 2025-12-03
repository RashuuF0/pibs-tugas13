<?php
include "koneksi.php";

// Ambil user aktif dari URL
$user_id = isset($_GET['user']) ? $_GET['user'] : 1;

// =============================
//   TAMBAH DATA
// =============================
if (isset($_POST['tambah'])) {

    $jenjang = $_POST['jenjang'];
    $sekolah = $_POST['sekolah'];
    $tahun   = $_POST['tahun'];

    mysqli_query($conn,
        "INSERT INTO pendidikan (Jenjang, Sekolah, Tahun, id_user)
         VALUES ('$jenjang', '$sekolah', '$tahun', '$user_id')"
    );

    header("Location: adminPendidikan.php?user=$user_id");
    exit;
}


// =============================
//   HAPUS DATA
// =============================
if (isset($_GET['hapus'])) {
    $id = $_GET['hapus'];

    mysqli_query($conn, 
        "DELETE FROM pendidikan WHERE ID=$id AND id_user=$user_id"
    );

    header("Location: adminPendidikan.php?user=$user_id");
    exit;
}


// =============================
//   MODE EDIT
// =============================
$editMode = false;
$dataEdit = null;

if (isset($_GET['edit'])) {
    $editMode = true;
    $id = $_GET['edit'];

    $q = mysqli_query($conn,
        "SELECT * FROM pendidikan WHERE ID=$id AND id_user=$user_id"
    );

    $dataEdit = mysqli_fetch_assoc($q);
}


// =============================
//   UPDATE DATA
// =============================
if (isset($_POST['update'])) {

    $id      = $_POST['id'];
    $jenjang = $_POST['jenjang'];
    $sekolah = $_POST['sekolah'];
    $tahun   = $_POST['tahun'];

    mysqli_query($conn,
        "UPDATE pendidikan SET 
            Jenjang='$jenjang',
            Sekolah='$sekolah',
            Tahun='$tahun'
         WHERE ID=$id AND id_user=$user_id"
    );

    header("Location: adminPendidikan.php?user=$user_id");
    exit;
}

?>

<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<title>Admin Pendidikan</title>
<link rel="stylesheet" href="Main.css">

<style>

/* ===== LINK KEMBALI ===== */
.back {
    color: gold;
    font-size: 18px;
    font-weight: bold;
    text-decoration: none;
}
.back:hover {
    text-shadow: 0 0 10px gold;
}

/* ===== JUDUL ===== */
.page-title {
    text-align:center;
    font-size:32px;
    color: gold;
    text-shadow: 0 0 10px gold;
    margin-top: 20px;
}

/* ===== FORM BOX ===== */
.crud-box {
    background:#0d0d0d;
    width: 50%;
    margin: 30px auto;
    padding: 25px;
    border-radius: 15px;
    border:2px solid gold;
    box-shadow: 0 0 20px rgba(255,215,0,0.7);
}

.crud-box label {
    font-size: 18px;
    font-weight: bold;
    color: gold;
}

.crud-box input[type=text],
.crud-box input[type=number] {
    width: 100%;
    padding: 12px;
    border-radius: 8px;
    border:1px solid #444;
    background:#1a1a1a;
    color: gold;
    margin-bottom: 15px;
}

.crud-box input:focus {
    border-color: gold;
    box-shadow: 0 0 8px gold;
}

.crud-box button {
    width: 100%;
    padding: 12px;
    border-radius: 8px;
    background: gold;
    border:none;
    font-size: 18px;
    font-weight: bold;
    color:black;
}

.crud-box button:hover {
    background:#ffdd55;
}

/* ===== TABLE ===== */
.table-box {
    width: 90%;
    margin: 40px auto;
    background:#0d0d0d;
    padding: 15px;
    border-radius: 15px;
    border:2px solid gold;
    box-shadow: 0 0 15px gold;
}

table {
    width: 100%;
    border-collapse: collapse;
}

th {
    background:#1a1a1a;
    color: gold;
    padding: 12px;
    border-bottom:2px solid gold;
}

td {
    padding: 12px;
    color: white;
    border-bottom: 1px solid #333;
}

tr:hover td {
    background:#222;
}

/* hyperlink */
td a {
    color: gold;
    text-decoration:none;
    font-weight:bold;
}

td a:hover {
    text-shadow: 0 0 10px gold;
}

</style>

</head>

<body>

<a class="back" href="Main.php?user=<?= $user_id ?>">← Back to Main</a>

<h1 class="page-title"><?= $editMode ? "Edit Pendidikan" : "Tambah Pendidikan" ?></h1>

<!-- ========== FORM ============ -->
<div class="crud-box">

<form method="POST">

    <?php if ($editMode) { ?>
        <input type="hidden" name="id" value="<?= $dataEdit['ID'] ?>">
    <?php } ?>

    <label>Jenjang:</label>
    <input type="text" name="jenjang" value="<?= $editMode ? $dataEdit['Jenjang'] : "" ?>" required>

    <label>Sekolah:</label>
    <input type="text" name="sekolah" value="<?= $editMode ? $dataEdit['Sekolah'] : "" ?>" required>

    <label>Tahun:</label>
    <input type="text" name="tahun" value="<?= $editMode ? $dataEdit['Tahun'] : "" ?>" required>

    <button type="submit" name="<?= $editMode ? "update" : "tambah" ?>">
        <?= $editMode ? "Update" : "Simpan" ?>
    </button>

</form>
</div>


<!-- ========== TABLE ============ -->
<h2 class="page-title">Data Pendidikan</h2>

<div class="table-box">
<table>
    <tr>
        <th>No</th>
        <th>Jenjang</th>
        <th>Sekolah</th>
        <th>Tahun</th>
        <th>Aksi</th>
    </tr>

    <?php
    $no = 1;
    $data = mysqli_query($conn,
        "SELECT * FROM pendidikan WHERE id_user=$user_id ORDER BY ID ASC"
    );

    while ($row = mysqli_fetch_assoc($data)) {
    ?>
        <tr>
            <td><?= $no++ ?></td>
            <td><?= $row['Jenjang'] ?></td>
            <td><?= $row['Sekolah'] ?></td>
            <td><?= $row['Tahun'] ?></td>

            <td>
                <a href="adminPendidikan.php?edit=<?= $row['ID'] ?>&user=<?= $user_id ?>">Edit</a> |
                <a href="adminPendidikan.php?hapus=<?= $row['ID'] ?>&user=<?= $user_id ?>"
                   onclick="return confirm('Yakin mau hapus?')">Hapus</a>
            </td>
        </tr>
    <?php } ?>

</table>
</div>

</body>
</html>
