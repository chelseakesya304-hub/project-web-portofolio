<?php

include 'koneksi.php';

$notifikasi = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $nama   = mysqli_real_escape_string($koneksi, $_POST['nama']);
    $email  = mysqli_real_escape_string($koneksi, $_POST['email']);
    $subjek = mysqli_real_escape_string($koneksi, $_POST['subjek']);
    $pesan  = mysqli_real_escape_string($koneksi, $_POST['pesan']);

    $isi_pesan = "Subjek: " . $subjek . "\n\nPesan: " . $pesan; 

    $sql = "INSERT INTO pesan_kontak (nama_pengirim, email_pengirim, pesan) VALUES ('$nama', '$email', '$isi_pesan')";
    
    if (mysqli_query($koneksi, $sql)) {
        $notifikasi = "<div class='alert-success'>Pesan anda berhasil dikirim, terima kasih! </div>";
    } else {
        $notifikasi = "<div class='alert-error'>Gagal mengirim pesan: " . mysqli_error($koneksi) . "</div>";
    }
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Contact Me</title>
    <link rel="stylesheet" href="style.css" />
</head>
<body>

    <?php include 'navbar.php'; ?>

    <main class="skill-page-simple">
        <div class="header-section">
            <span class="sub-title-about">Hubungi Saya</span>
            <h2>CONTACT ME</h2>
            <p>Ayo berkolaborasi bersama saya</p>
        </div>

        <div class="contact-box-wrapper">
            <?= $notifikasi; ?>

            <form action="" method="POST">
                <div class="form-group">
                    <label>Nama</label>
                    <input type="text" name="nama" required placeholder="Nama lengkap Anda" />
                </div>

                <div class="form-group">
                    <label>Email</label>
                    <input type="email" name="email" required placeholder="namaanda@gmail.com" />
                </div>

                <div class="form-group">
                    <label>Subjek</label>
                    <input type="text" name="subjek" required placeholder="Kolaborasi Proyek" />
                </div>

                <div class="form-group">
                    <label>Pesan</label>
                    <textarea name="pesan" required placeholder="Tulis pesan Anda.."></textarea>
                </div>

                <button type="submit" class="btn-submit-blue">Kirim Pesan</button>
            </form>
        </div>
    </main>

    <?php include 'footer.php'; ?>

    <script src="script.js?v=3"></script>
</body>
</html>