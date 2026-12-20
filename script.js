document.addEventListener("DOMContentLoaded", function () {
  const subTitle = document.querySelector(".sub-title");

  if (subTitle) {
    const jam = new Date().getHours();
    let ucapan = "";

    if (jam >= 5 && jam < 10) {
      ucapan = "– Selamat Pagi! Selamat Datang di Portofolio Saya";
    } else if (jam >= 10 && jam < 17) {
      ucapan = "– Selamat Siang! Selamat Datang di Portofolio Saya";
    } else { 
      ucapan = "– Selamat Malam! Selamat Datang di Portofolio Saya"; 
    }

    subTitle.innerText = ucapan;
  }

});

function bukaModalSkill(judul, deskripsi, gambar, ikon) {
  document.getElementById("modalSkillIcon").innerText = ikon;
  document.getElementById("modalSkillTitle").innerText = judul;
  document.getElementById("modalSkillDesc").innerText = deskripsi;

  const container = document.getElementById("modalSkillGallery");
  if (container) {
    container.innerHTML = "";

    if (gambar && gambar.trim() !== "" && gambar.trim() !== "#") {
      const daftarGambar = gambar.split(",");
      let adaGambarValid = false;

      daftarGambar.forEach(function (pathGbr) {
        const bersih = pathGbr.trim();
        if (bersih !== "" && bersih !== "#") {
          const img = document.createElement("img");
          img.src = bersih;
          img.alt = judul;
          img.className = "modal-img";
          img.style.display = "block";
          container.appendChild(img);
          adaGambarValid = true;
        }
      });

      container.style.display = adaGambarValid ? "block" : "none";
    } else {
      container.style.display = "none";
    }
  }

  document.getElementById("skillModal").style.display = "flex";
}

function tutupModalSkill() {
  const modal = document.getElementById("skillModal");
  if (modal) {
    modal.style.display = "none";
  }
}

// Fungsi membuka kotak pop up MEDIA SOSIAL
function openSosmedModal() {
  const modal = document.getElementById("sosmedModal");
  if (modal) {
    modal.style.display = "flex";
  }
}

function closeSosmedModal() {
  const modal = document.getElementById("sosmedModal");
  if (modal) {
    modal.style.display = "none";
  }
}

// FUNGSI GALERI PRESTASI (BANYAK FOTO)
function bukaGaleriPrestasi(judul, gambarString) {
  document.getElementById("modalGalleryTitle").innerText = "Galeri: " + judul;

  const container = document.getElementById("modalGalleryContainer");
  container.innerHTML = "";

  const daftarFoto = gambarString.split(",");

  daftarFoto.forEach(function (pathFoto) {
    let fotoBersih = pathFoto.trim();
    if (fotoBersih !== "") {
      let img = document.createElement("img");
      img.src = fotoBersih;
      img.alt = judul;
      img.className = "modal-gallery-img";
      container.appendChild(img);
    }
  });

  document.getElementById("galleryModal").style.display = "flex";
}

function tutupGaleriPrestasi() {
  document.getElementById("galleryModal").style.display = "none";
}

// Menutup semua jenis modal jika user mengklik area luar modal
window.addEventListener("click", function (event) {
  const skillModal = document.getElementById("skillModal");
  const sosmedModal = document.getElementById("sosmedModal");
  const galleryModal = document.getElementById("galleryModal");

  if (event.target === skillModal) {
    skillModal.style.display = "none";
  }
  if (event.target === sosmedModal) {
    sosmedModal.style.display = "none";
  }
  if (event.target === galleryModal) {
    galleryModal.style.display = "none";
  }
});

// EFEK MESIN KETIK
let indeksHuruf = 0;
const teksPeran = "Halo, saya Chelsea Kesya Baneftar";
const kecepatanKetik = 75;

function jalankanEfekKetik() {
    const elemenTarget = document.getElementById("teks-ketik");
    if (elemenTarget && indeksHuruf < teksPeran.length) {
        elemenTarget.innerHTML += teksPeran.charAt(indeksHuruf);
        indeksHuruf++;
        setTimeout(jalankanEfekKetik, kecepatanKetik);
    }
}

window.addEventListener("load", jalankanEfekKetik);

// PELACAK KOORDINAT KURSOR (MOUSEMOVE)
document.addEventListener('mousemove', function(e) {
    const lingkaran = document.getElementById('kursor-warna');
    if (lingkaran) {
        lingkaran.style.left = e.clientX + 'px';
        lingkaran.style.top = e.clientY + 'px';
    }
});

//Tampilan efek zoom pas kuror nge-hover bagian foto nya
const fotoProfil = document.querySelector('.img-content');
if (fotoProfil) {
    fotoProfil.onmouseover = () => fotoProfil.style.transform = "scale(1.05)";
    fotoProfil.onmouseout  = () => fotoProfil.style.transform = "scale(1)";
    fotoProfil.style.transition = "transform 0.3s ease";
}

const semuaFoto = document.querySelectorAll('.img-content1');
semuaFoto.forEach((foto) => {
    foto.style.transition = "transform 0.3s ease";
    foto.onmouseover = () => foto.style.transform = "scale(1.10)";
    foto.onmouseout  = () => foto.style.transform = "scale(1)";
});

//Kartu sorotan muncul bertahap
const kartuSorotan = document.querySelectorAll('.card-item');
kartuSorotan.forEach(function(kartu, index) {
    kartu.style.opacity = 0;
    setTimeout(function() {
        kartu.style.transition = "opacity 0.6s ease";
        kartu.style.opacity = 1;
    }, 300 * (index + 1));
});