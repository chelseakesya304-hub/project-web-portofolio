<?php
include 'koneksi.php';

$query = false;
if (isset($koneksi) && $koneksi) {
    $query = mysqli_query($koneksi, "SELECT * FROM prestasi ORDER BY id_prestasi DESC");
}
?>

<!DOCTYPE html>  
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Achievements & Experience</title>
    
    <link rel="stylesheet" href="style.css" />
</head>
<body>

    <?php include 'navbar.php'; ?>

    <main class="achievement-container">
        <div class="header-section">
            <span class="sub-title-about">Prestasi & Pengalaman</span>
            <h2>Achievements & Experience</h2>
            <p>Berikut adalah daftar kejuaraan, kegiatan organisasi, serta sertifikat pencapaian saya.</p>
        </div>

        <div class="achievement-list-wrapper">
            <?php 
            if ($query && mysqli_num_rows($query) > 0) {
                while($row = mysqli_fetch_assoc($query)) {
                    $judul         = htmlspecialchars($row['judul_prestasi'] ?? 'Prestasi');
                    $penyelenggara = htmlspecialchars($row['penyelenggara'] ?? 'Penyelenggara');
                    $tahun         = htmlspecialchars($row['tahun'] ?? '');
                    $deskripsi     = htmlspecialchars($row['deskripsi'] ?? '');
                    $gambar        = htmlspecialchars($row['gambar'] ?? 'img-ach/profile.jpg');
            ?>
                <div class="ach-list-item">
                    <div class="ach-info">
                        <span class="ach-badge"><?= $penyelenggara; ?> (<?= $tahun; ?>)</span>
                        <h3 class="ach-title"><?= $judul; ?></h3>
                        <p class="ach-desc"><?= $deskripsi; ?></p>
                    </div>
                    <div class="ach-action">
                        <button class="btn-detail" onclick="bukaGaleriPrestasi('<?= addslashes($judul); ?>', '<?= $gambar; ?>')">Lihat Galeri &rarr;</button>
                    </div>
                </div>
            <?php 
                }
            } else {
            ?>
                <div class="ach-empty">
                    <p>Belum ada data prestasi. Silakan input melalui panel admin.</p>
                </div>
            <?php } ?>
        </div>
    </main>

    <div id="galleryModal" class="modal-overlay">
        <div class="modal-content modal-gallery-content">
            <span class="close-btn" onclick="tutupGaleriPrestasi()">&times;</span>
            <div class="modal-header modal-gallery-header">
                <h3 id="modalGalleryTitle">Galeri Prestasi</h3>
            </div>
            
            <div id="modalGalleryContainer" class="gallery-img-container"></div>
        </div>
    </div>

    <?php include 'footer.php'; ?>
    
    <script src="script.js"></script>
</body>
</html>