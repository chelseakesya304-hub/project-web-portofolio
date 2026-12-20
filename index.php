<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Chelsea Kesya Baneftar - Portofolio</title>
    <link rel="stylesheet" href="style.css" />
</head>

<body>

    <?php include 'navbar.php'; ?>

    <main class="profile-container">
        <div class="profile-teks">
            <span class="sub-title">– Portofolio Pribadi</span>
            <h1 id="teks-ketik"></h1>
            <h2>Mahasiswa Teknik Informatika</h2>
            <p>
                Saya berfokus pada pengembangan logika dan desain antarmuka yang modern.
                Saya memadukan mentalitas tangguh, komunikasi yang baik, dan keahlian saya untuk siap berkolaborasi.
            </p>

            <div class="btn-group">
                <a href="skill-project.php" class="btn-utama">Lihat Karya Saya &rarr;</a> 
                <a href="img-skill/Chelsea_CV.jpg" class="btn-kedua" download>Unduh CV &#9829;</a>
            </div>
            
            <div class="cards-container">
                <div class="card-item">
                    <div class="card-icon">&lt;/&gt;</div>
                    <h3>Web Development</h3>
                    <p>Mendalami fondasi logika pemrograman.</p>
                </div>

                <div class="card-item">
                    <div class="card-icon">&#9999;&#65039;</div>
                    <h3>UI/UX & Design</h3>
                    <p>Merancang media visual dan prototipe antarmuka yang ramah pengguna menggunakan Figma & Canva.</p>
                </div>

                <div class="card-item">
                    <div class="card-icon">&#128640;</div>
                    <h3>Leadership & Public Speaking</h3>
                    <p>Memiliki kepemimpinan tangguh dan kemampuan analisis dari keaktifan organisasi serta kompetisi.</p>
                </div>
            </div>
        </div>

        <div class="content-container">
            <img src="img-profile/profile.jpg" alt="Foto Profil Chelsea Kesya Baneftar" class="img-content" />
        </div>
    </main>

    <?php include 'footer.php'; ?>

    <script src="script.js"></script>
</body>

</html>