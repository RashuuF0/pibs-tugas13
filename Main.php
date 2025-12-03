<?php
include "koneksi.php";

// USER AKTIF
$user_id = isset($_GET['user']) ? intval($_GET['user']) : 1;

// AMBIL LIST USER
$users = mysqli_query($conn, "SELECT * FROM users");

// =============================
//  AMBIL SEMUA DATA PER-USER
// =============================
$biodata = mysqli_fetch_assoc(
    mysqli_query($conn, "SELECT * FROM biodata WHERE id_user = $user_id LIMIT 1")
);

$pendidikan = mysqli_query($conn, "SELECT * FROM pendidikan WHERE id_user = $user_id");
$pengalaman = mysqli_query($conn, "SELECT * FROM pengalaman WHERE id_user = $user_id");
$keahlian = mysqli_query($conn, "SELECT * FROM keahlian WHERE id_user = $user_id");
$hobi = mysqli_query($conn, "SELECT * FROM hobi WHERE id_user = $user_id");

?>

<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>Profile.com</title>
  <link rel="stylesheet" href="Main.css" />

<style>
.edit-btn {
    float:right;
    background:#ffd700;
    color:black;
    padding:6px 12px;
    border-radius:10px;
    font-weight:bold;
    border:1px solid #b8860b;
    text-decoration:none;
}
.edit-btn:hover {
    background:#ffec8b;
}
</style>

</head>
<body>


<!-- =========================
       DROPDOWN USER
========================= -->
<div style="position: fixed; top: 20px; right: 20px; z-index:999;">
    <form method="GET" action="Main.php">
        <select name="user" onchange="this.form.submit()"
            style="padding:10px; border-radius:8px; background:black; color:gold; border:2px solid gold; font-weight:bold;">
            
            <?php while ($u = mysqli_fetch_assoc($users)) { ?>
                <option value="<?= $u['id_user'] ?>" <?= ($u['id_user']==$user_id ? "selected" : "") ?>>
                    <?= $u['nama'] ?>
                </option>
            <?php } ?>
        </select>
    </form>
</div>


<!-- =========================
        HEADER PROFIL
========================= -->
<header class="container">
    <div class="profile-image">
      <img src="WhatsApp Image 2025-10-28 at 05.16.47_da7cdecd.jpg" alt="Profil">
    </div>

    <div class="profile-text">
      <?= $biodata['nama'] ?? "Nama Tidak Ada" ?> | Universitas Pembangunan Jaya
    </div>
</header>


<!-- =========================
        NAVIGASI
========================= -->
<nav>
    <h3>NAVIGASI</h3>
    <ul>
      <li><a href="#" onclick="showSection('1')">Biodata</a></li>
      <li><a href="#" onclick="showSection('2')">Pendidikan</a></li>
      <li><a href="#" onclick="showSection('3')">Pengalaman</a></li>
      <li><a href="#" onclick="showSection('4')">Keahlian</a></li>
      <li><a href="#" onclick="showSection('5')">Publikasi</a></li>
      <li><a href="#" onclick="showSection('6')">Tentang Saya</a></li>
    </ul>
</nav>


<section id="content">

<!-- =========================
        BIODATA
========================= -->
<div id="1">
  <h2>
    Biodata 
    <a href="adminBiodata.php?user=<?= $user_id ?>" class="edit-btn">Edit</a>
  </h2>

  <p><strong>NIM :</strong> <?= $biodata['nim'] ?? "-" ?></p>
  <p><strong>Nama :</strong> <?= $biodata['nama'] ?? "-" ?></p>
  <p><strong>Agama :</strong> <?= $biodata['agama'] ?? "-" ?></p>
  <p><strong>TTL :</strong> <?= $biodata['TTL'] ?? "-" ?></p>
</div>


<!-- =========================
       PENDIDIKAN
========================= -->
<div id="2" style="display:none;">
  <h2>
    Pendidikan
    <a href="adminPendidikan.php?user=<?= $user_id ?>" class="edit-btn">Edit</a>
  </h2>

  <?php while ($p = mysqli_fetch_assoc($pendidikan)) { ?>
      <p><strong><?= $p['Jenjang'] ?> :</strong> <?= $p['Sekolah'] ?> (<?= $p['Tahun'] ?>)</p>
  <?php } ?>
</div>


<!-- =========================
      PENGALAMAN
========================= -->
<div id="3" style="display:none;">
  <h2>
    Pengalaman
    <a href="adminPengalaman.php?user=<?= $user_id ?>" class="edit-btn">Edit</a>
  </h2>

  <?php while ($pg = mysqli_fetch_assoc($pengalaman)) { ?>
      <p>• <?= $pg['nama'] ?> (<?= $pg['tahun'] ?>)</p>
  <?php } ?>
</div>


<!-- =========================
        KEAHLIAN
========================= -->
<div id="4" style="display:none;">
  <h2>
    Keahlian
    <a href="adminKeahlian.php?user=<?= $user_id ?>" class="edit-btn">Edit</a>
  </h2>

  <?php while ($k = mysqli_fetch_assoc($keahlian)) { ?>
      <p>• <?= $k['Skill'] ?></p>
  <?php } ?>
</div>


<!-- =========================
        PUBLIKASI
========================= -->
<div id="5" style="display:none;">
  <h2>Publikasi</h2>

  <p><strong>YouTube :</strong>
    <a href="https://www.youtube.com/@lashkarfirdaus6062" target="_blank">
      lashkarfirdaus6062
    </a>
  </p>

  <p><strong>GitHub :</strong>
    <a href="https://github.com/RashuuF0" target="_blank">RashuuF0</a>
  </p>
</div>


<!-- =========================
        TENTANG SAYA
========================= -->
<div id="6" style="display:none;">
  <h2>Tentang Saya</h2>

  <p><strong>Whatsapp :</strong>
    <a href="https://wa.me/085157373639" target="_blank">Chat via Whatsapp</a>
  </p>

  <p><strong>Instagram :</strong>
    <a href="https://www.instagram.com/ra.shuu_/" target="_blank">@ra.shuu_</a>
  </p>

  <p><strong>TikTok :</strong>
    <a href="https://www.tiktok.com/@ra.shuu" target="_blank">@ra.shuu</a>
  </p>
</div>

</section>


<!-- =========================
        HOBI (ASIDE)
========================= -->
<aside>
  <h3>
    HOBI 
    <a href="adminHobi.php?user=<?= $user_id ?>" class="edit-btn">Edit</a>
  </h3>

  <ul>
    <?php while ($h = mysqli_fetch_assoc($hobi)) { ?>
      <li><?= $h['hobi'] ?> ✨</li>
    <?php } ?>
  </ul>
</aside>


<footer>
  <div class="left">@<?= $biodata['nama'] ?? "Pengguna" ?></div>
  <div class="center">© 2024 All Rights Reserved</div>
  <div class="right">Sistem Informasi | UPJ</div>
</footer>


<script>
function showSection(id) {
  const sections = document.querySelectorAll('section > div');
  sections.forEach(div => div.style.display = 'none');
  document.getElementById(id).style.display = 'block';
}
</script>

</body>
</html>
