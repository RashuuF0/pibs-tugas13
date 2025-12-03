<?php
include "koneksi.php";

// =============================
// AMBIL USER AKTIF
// =============================
$user_id = isset($_GET['user']) ? intval($_GET['user']) : 1;


// =============================
// INSERT KEAHLIAN
// =============================
if (isset($_POST['tambah'])) {

    $skill = $_POST['skill'];

    mysqli_query($conn, "
        INSERT INTO keahlian (Skill, id_user)
        VALUES ('$skill', '$user_id')
    ");

    header("Location: adminKeahlian.php?user=$user_id");
    exit;
}


// =============================
// HAPUS KEAHLIAN
// =============================
if (isset($_GET['hapus'])) {

    $id = intval($_GET['hapus']);

    mysqli_query($conn, "DELETE FROM keahlian WHERE id=$id");

    header("Location: adminKeahlian.php?user=$user_id");
    exit;
}


// =============================
// MODE EDIT
// =============================
$edit = false;
$dataEdit = null;

if (isset($_GET['edit'])) {

    $edit = true;
    $edit_id = intval($_GET['edit']);

    $res = mysqli_query($conn, "SELECT * FROM keahlian WHERE id=$edit_id");
    $dataEdit = mysqli_fetch_assoc($res);
}


// =============================
// UPDATE KEAHLIAN
// =============================
if (isset($_POST['update'])) {

    $id    = $_POST['id'];
    $skill = $_POST['skill'];

    mysqli_query($conn, "
        UPDATE keahlian SET 
            Skill='$skill'
        WHERE id=$id
    ");

    header("Location: adminKeahlian.php?user=$user_id");
    exit;
}

?>

<style>
    body {
        background: radial-gradient(circle at top left, #0b0b0b, #000);
        font-family: 'Montserrat', sans-serif;
        color: #f5f5f5;
        padding: 40px;
    }

    .crud-box {
        background: #141414;
        border: 1px solid #b8860b;
        box-shadow: 0 0 15px rgba(212,175,55,.3);
        border-radius: 16px;
        padding: 25px 30px;
        width: 600px;
        margin: auto;
    }

    h2 {
        color: #ffd700;
        text-align: center;
        margin-bottom: 20px;
        font-family: 'Playfair Display', serif;
    }

    input, button {
        width: 100%;
        padding: 10px;
        background: #1b1b1b;
        border: 1px solid #444;
        color: #fff;
        border-radius: 10px;
        margin-bottom: 12px;
    }

    button {
        background: #ffd700;
        color: #000;
        font-weight: 700;
        cursor: pointer;
    }

    button:hover {
        background: #ffec8b;
    }

    table {
        width: 100%;
        border-collapse: collapse;
        margin-top: 30px;
    }

    table, th, td {
        border: 1px solid #444;
    }

    th {
        background: #222;
        color: #ffd700;
        padding: 10px;
    }

    td {
        padding: 8px;
        text-align: center;
        background: #111;
    }

    a {
        color: #ffd700;
        text-decoration: none;
    }

    a:hover {
        color: #ffec8b;
    }
</style>

<a class="back" href="Main.php?user=<?= $user_id ?>">← Back to Main</a>

<h2><?= $edit ? "Form Edit Keahlian" : "Form Tambah Keahlian" ?></h2>

<div class="crud-box">

<form method="POST">

    <?php if ($edit) { ?>
        <input type="hidden" name="id" value="<?= $dataEdit['id']; ?>">
    <?php } ?>

    Keahlian : <br>
    <input type="text" name="skill" value="<?= $edit ? $dataEdit['Skill'] : "" ?>"><br>

    <button type="submit" name="<?= $edit ? "update" : "tambah" ?>">
        <?= $edit ? "Update" : "Simpan" ?>
    </button>

</form>

</div>


<h2>Data Keahlian</h2>

<table border="1" cellpadding="8" cellspacing="0">
    <tr>
        <th>No</th>
        <th>Keahlian</th>
        <th>Aksi</th>
    </tr>

    <?php
    $no = 1;

    // FILTER BERDASARKAN USER
    $result = mysqli_query($conn, "SELECT * FROM keahlian WHERE id_user=$user_id ORDER BY id DESC");

    while ($row = mysqli_fetch_assoc($result)) {
    ?>
        <tr>
            <td><?= $no++; ?></td>
            <td><?= $row['Skill']; ?></td>

            <td>
                <a href="adminKeahlian.php?edit=<?= $row['id']; ?>&user=<?= $user_id ?>">Edit</a> |
                <a href="adminKeahlian.php?hapus=<?= $row['id']; ?>&user=<?= $user_id ?>"
                   onclick="return confirm('Yakin mau hapus?')">Hapus</a>
            </td>
        </tr>

    <?php } ?>

</table>
