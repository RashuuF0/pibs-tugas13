<?php
include "koneksi.php";

// =============================
// USER AKTIF
// =============================
$user_id = isset($_GET['user']) ? intval($_GET['user']) : 1;


// =============================
// INSERT BIODATA
// =============================
if (isset($_POST['tambah'])) {

    $nim   = $_POST['nim'];
    $nama  = $_POST['nama'];
    $agama = $_POST['agama'];
    $ttl   = $_POST['ttl'];

    mysqli_query($conn, "
        INSERT INTO biodata (nim, nama, agama, TTL, id_user)
        VALUES ('$nim', '$nama', '$agama', '$ttl', '$user_id')
    ");

    header("Location: adminBiodata.php?user=$user_id");
    exit;
}


// =============================
// DELETE BIODATA
// =============================
if (isset($_GET['hapus'])) {

    $id = intval($_GET['hapus']);

    mysqli_query($conn, "DELETE FROM biodata WHERE id=$id");

    header("Location: adminBiodata.php?user=$user_id");
    exit;
}


// =============================
// MODE EDIT
// =============================
$editMode = false;
$dataEdit = null;

if (isset($_GET['edit'])) {

    $editMode = true;
    $idEdit   = intval($_GET['edit']);

    $dataEdit = mysqli_fetch_assoc(
        mysqli_query($conn, "SELECT * FROM biodata WHERE id=$idEdit")
    );
}


// =============================
// UPDATE BIODATA
// =============================
if (isset($_POST['update'])) {

    $id    = $_POST['id'];
    $nim   = $_POST['nim'];
    $nama  = $_POST['nama'];
    $agama = $_POST['agama'];
    $ttl   = $_POST['ttl'];

    mysqli_query($conn, "
        UPDATE biodata SET
            nim='$nim',
            nama='$nama',
            agama='$agama',
            TTL='$ttl'
        WHERE id=$id
    ");

    header("Location: adminBiodata.php?user=$user_id");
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

<h2><?= $editMode ? "Form Edit Biodata" : "Form Tambah Biodata" ?></h2>

<div class="crud-box">

<form method="POST">

    <?php if ($editMode) { ?>
        <input type="hidden" name="id" value="<?= $dataEdit['id']; ?>">
    <?php } ?>

    NIM : 
    <input type="text" name="nim" value="<?= $editMode ? $dataEdit['nim'] : "" ?>"><br>

    Nama : 
    <input type="text" name="nama" value="<?= $editMode ? $dataEdit['nama'] : "" ?>"><br>

    Agama : 
    <input type="text" name="agama" value="<?= $editMode ? $dataEdit['agama'] : "" ?>"><br>

    Tempat Tanggal Lahir : 
    <input type="text" name="ttl" value="<?= $editMode ? $dataEdit['TTL'] : "" ?>"><br><br>

    <button type="submit" name="<?= $editMode ? "update" : "tambah" ?>">
        <?= $editMode ? "Update" : "Simpan" ?>
    </button>

</form>

</div>


<h2>Data Biodata</h2>

<table border="1" cellpadding="8" cellspacing="0">
    <tr>
        <th>No</th>
        <th>NIM</th>
        <th>Nama</th>
        <th>Agama</th>
        <th>TTL</th>
        <th>Aksi</th>
    </tr>

    <?php
    $no = 1;

    // FILTER DATA by user
    $result = mysqli_query($conn, "SELECT * FROM biodata WHERE id_user=$user_id");

    while ($row = mysqli_fetch_assoc($result)) {
    ?>
        <tr>
            <td><?= $no++; ?></td>
            <td><?= $row['nim']; ?></td>
            <td><?= $row['nama']; ?></td>
            <td><?= $row['agama']; ?></td>
            <td><?= $row['TTL']; ?></td>

            <td>
                <a href="adminBiodata.php?edit=<?= $row['id']; ?>&user=<?= $user_id ?>">Edit</a> |
                <a href="adminBiodata.php?hapus=<?= $row['id']; ?>&user=<?= $user_id ?>"
                    onclick="return confirm('Yakin mau hapus?')">Hapus</a>
            </td>
        </tr>
    <?php } ?>
</table>
