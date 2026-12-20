<?php
include 'koneksi.php';

$query = false;
if (isset($koneksi) && $koneksi) { 
    $sql = "SELECT skill_project.*, kategori.nama_kategori 
            FROM skill_project 
            LEFT JOIN kategori ON skill_project.id_kategori = kategori.id_kategori 
            ORDER BY skill_project.id_skill DESC"; 
    $query = mysqli_query($koneksi, $sql);
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Skill & Project</title>
    <link rel="stylesheet" href="style.css" />
</head>
<body>

    <?php include 'navbar.php'; ?>

    <main class="skill-page-simple">
        <div class="header-section">
            <span class="sub-title-about"> Keahlian & Karya</span>
            <h2>Skill & Project Portfolio</h2>
            <p>Berikut adalah daftar keahlian serta proyek yang telah saya kembangkan.</p>
        </div>

        <div class="skill-list-wrapper">
            <?php 
            if ($query && mysqli_num_rows($query) > 0) {
                while($row = mysqli_fetch_assoc($query)) {
                    $judul       = htmlspecialchars($row['judul'] ?? 'Skill');
                    $ikon        = htmlspecialchars($row['ikon'] ?? '💻');
                    $deskripsi   = htmlspecialchars($row['deskripsi'] ?? '');
                    $gambar      = htmlspecialchars($row['gambar'] ?? ''); 
                    $kategori    = htmlspecialchars($row['nama_kategori'] ?? 'Umum');
            ?>
    
                <div class="skill-list-item">
                    <div class="skill-info">
                        <span class="skill-badge"><?= $ikon; ?> <?= $kategori; ?></span>
                        <h3 class="skill-title"><?= $judul; ?></h3>
                        <p class="skill-desc"><?= $deskripsi; ?></p>
                    </div>
                    <div class="skill-action">
                        <button class="btn-karya" onclick="bukaModalSkill('<?= addslashes($judul); ?>', '<?= addslashes($deskripsi); ?>', '<?= addslashes($gambar); ?>', '<?= addslashes($ikon); ?>')">Lihat Karya &rarr;</button>
                    </div>
                </div>
            <?php 
                }
            } else {
            ?>
                <div class="skill-empty">
                    <p>Belum ada data skill atau project di dalam database.</p>
                </div>
            <?php } ?>
        </div>
    </main>
    
    <div id="skillModal" class="modal-overlay">
        <div class="modal-content">
            <span class="close-btn" onclick="tutupModalSkill()">&times;</span>
            <div class="modal-header">
                <span id="modalSkillIcon" style="font-size: 28px;"></span>
                <h3 id="modalSkillTitle">Detail Skill</h3>
            </div>
            <p id="modalSkillDesc" class="modal-desc"></p>
            <div id="modalSkillGallery" class="modal-skill-gallery"></div>
        </div>
    </div>

    <?php include 'footer.php'; ?>
    <script src="script.js"></script>
</body>
</html>