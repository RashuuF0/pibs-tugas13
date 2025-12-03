<?php
include 'koneksi.php';

// =====================================
// USER AKTIF
// =====================================
$user_id = isset($_GET['user']) ? intval($_GET['user']) : 1;


// =====================================
// INSERT DATA
// =====================================
if (isset($_POST['tambah'])) {

    $hobi = $_POST['hobi'];

    mysqli_query($conn, "
        INSERT INTO hobi (hobi, id_user)
        VALUES ('$hobi', '$user_id')
    ");

    header("Location: adminHobi.php?user=$user_id");
    exit;
}


// =====================================
// MODE EDIT
// =====================================
$editMode = false;
$dataEdit = null;

if (isset($_GET['edit'])) {

    $id = intval($_GET['edit']);
    $res = mysqli_query($conn, "SELECT * FROM hobi WHERE id=$id");
    $dataEdit = mysqli_fetch_assoc($res);
    $editMode = true;
}


// =====================================
// UPDATE DATA
// =====================================
if (isset($_POST['update'])) {

    $id   = $_POST['id'];
    $hobi = $_POST['hobi'];

    mysqli_query($conn, "
        UPDATE hobi SET 
            hobi = '$hobi'
        WHERE id = $id
    ");

    header("Location: adminHobi.php?user=$user_id");
    exit;
}


// =====================================
// DELETE DATA
// =====================================
if (isset($_GET['hapus'])) {

    $id = intval($_GET['hapus']);
    mysqli_query($conn, "DELETE FROM hobi WHERE id=$id");

    header("Location: adminHobi.php?user=$user_id");
    exit;
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<title>Admin Hobi</title>
<link rel="stylesheet" href="Main.css">

<style>

/* ===== LINK BACK ===== */
.back {
    color: gold;
    font-size: 18px;
    font-weight: bold;
    text-decoration: none;
}
.back:hover {
    text-shadow: 0 0 10px gold;
}

/* ===== TITLE ===== */
.page-title {
    text-align: center;
    font-size: 32px;
    color: gold;
    text-shadow: 0 0 10px gold;
    margin-top: 25px;
}

/* ===== CRUD FORM BOX ===== */
.crud-box {
    background: #0d0d0d;
    width: 45%;
    margin: 30px auto;
    padding: 25px;
    border-radius: 15px;
    border: 2px solid gold;
    box-shadow: 0 0 20px rgba(255, 215, 0, 0.7);
}

.crud-box label {
    font-size: 18px;
    font-weight: bold;
    color: gold;
}

.crud-box input[type=text] {
    width: 100%;
    padding: 12px;
    background: #1a1a1a;
    border: 1px solid #444;
    border-radius: 10px;
    color: gold;
    margin-bottom: 15px;
}

.crud-box input[type=text]:focus {
    border-color: gold;
    box-shadow: 0 0 10px gold;
}

.crud-box button {
    width: 100%;
    padding: 12px;
    background: gold;
    border: none;
    color: black;
    font-size: 18px;
    border-radius: 10px;
    font-weight: bold;
}

.crud-box button:hover {
    background: #ffdd55;
}

/* ===== TABEL GOLD PREMIUM ===== */
.table-box {
    width: 90%;
    margin: 40px auto;
    background: #0d0d0d;
    padding: 15px;
    border-radius: 15px;
    border: 2px solid gold;
    box-shadow: 0 0 15px gold;
}

table {
    width: 100%;
    border-collapse: collapse;
}

th {
    background: #1a1a1a;
    color: gold;
    padding: 12px;
    border-bottom: 2px solid gold;
}

td {
    padding: 12px;
    color: white;
    border-bottom: 1px solid #333;
}

tr:hover td {
    background: #222;
}

td a {
    color: gold;
    text-decoration: none;
    font-weight: bold;
}

td a:hover {
    text-shadow: 0 0 10px gold;
}

</style>

</head>
<body>

<a class="back" href="Main.php?user=<?= $user_id ?>">← Back to Main</a>

<h1 class="page-title">
    <?= $editMode ? "Edit Hobi" : "Form Tambah Hobi" ?>
</h1>


<!-- ============================
       FORM INPUT HOBI
=============================== -->
<div class="crud-box">
<form method="POST">

    <?php if ($editMode) { ?>
        <input type="hidden" name="id" value="<?= $dataEdit['id']; ?>">
    <?php } ?>

    <label>Nama Hobi:</label>
    <input type="text" name="hobi" 
           value="<?= $editMode ? $dataEdit['hobi'] : '' ?>" required>

    <button type="submit" name="<?= $editMode ? 'update' : 'tambah' ?>">
        <?= $editMode ? 'Update' : 'Simpan' ?>
    </button>

</form>
</div>


<!-- ============================
      TABEL DATA HOBI
=============================== -->
<h2 class="page-title">Data Hobi</h2>

<div class="table-box">
<table>
    <tr>
        <th>No</th>
        <th>Hobi</th>
        <th>Aksi</th>
    </tr>

    <?php
    $no = 1;
    $result = mysqli_query($conn, "SELECT * FROM hobi WHERE id_user=$user_id ORDER BY id DESC");

    while ($row = mysqli_fetch_assoc($result)) {
    ?>
        <tr>
            <td><?= $no++; ?></td>
            <td><?= $row['hobi']; ?></td>

            <td>
                <a href="adminHobi.php?edit=<?= $row['id']; ?>&user=<?= $user_id ?>">Edit</a> |
                <a href="adminHobi.php?hapus=<?= $row['id']; ?>&user=<?= $user_id ?>"
                   onclick="return confirm('Yakin mau hapus?')">Hapus</a>
            </td>
        </tr>
    <?php } ?>
</table>
</div>

</body>
</html>
