<?php
session_start();
if (!isset($_SESSION['username'])) {
    header("Location: login.php");
    exit;
}
include "koneksi.php";
// Ambil data user yang login
$username = $_SESSION['username'];
$user_query = mysqli_query($conn, "SELECT * FROM user WHERE username='$username'");
$user_data = mysqli_fetch_array($user_query);

// Hitung jumlah data 
$count_mahasiswa = mysqli_num_rows(mysqli_query($conn, "SELECT * FROM mahasiswa"));
$count_gallery = mysqli_num_rows(mysqli_query($conn, "SELECT * FROM gallery"));
?>

<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<title>Website Nalendra Yogatama</title>
<meta name="viewport" content="width=device-width, initial-scale=1">

<link href="https://fonts.googleapis.com/css2?family=Orbitron:wght@400;600&display=swap" rel="stylesheet">
<link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css" rel="stylesheet">
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

<style>
*{font-family:'Orbitron',sans-serif}
body{
  --bg:#050505;--card:#0a0a0a;--text:#fff;--accent:#ff003c;
}
body.light{
  --bg:#f4f4f4;--card:#fff;--text:#111;--accent:#c7002f;
}
body{background:var(--bg);color:var(--text);transition:.3s}
.navbar,.card,footer{background:var(--card)!important;border:1px solid var(--accent)}
.theme-toggle{border:1px solid var(--accent);background:transparent;color:var(--accent);padding:6px 10px}
#datetime{color:var(--accent);font-size:13px}

body:not(.light) {
  color: #ffffff;
}

body:not(.light) p,
body:not(.light) li,
body:not(.light) span,
body:not(.light) label,
body:not(.light) h1,
body:not(.light) h2,
body:not(.light) h3,
body:not(.light) h4,
body:not(.light) h5 {
  color: #ffffff !important;
}

body:not(.light) strong {
  color: #ff003c;
}

.menu-card{
  transition: all 0.3s ease;
  cursor: pointer;
  text-decoration: none;
  display: block;
}
.menu-card:hover{
  transform: translateY(-5px);
  box-shadow: 0 0 20px var(--accent);
}

.user-avatar{
  width:50px;
  height:50px;
  border-radius:50%;
  object-fit:cover;
  border:2px solid var(--accent);
}

.dashboard-card{
  background:var(--card);
  border:2px solid var(--accent);
  border-radius:10px;
  padding:20px;
  text-align:center;
  box-shadow:0 0 15px var(--accent);
}
.dashboard-card .icon{
  font-size:3rem;
  color:var(--accent);
  margin-bottom:10px;
}
.dashboard-card .count{
  font-size:2.5rem;
  font-weight:bold;
  color:var(--accent);
}
.dashboard-card .label{
  font-size:1.1rem;
  color:var(--text);
}

.nav-menu {
  display: flex;
  gap: 15px;
  align-items: center;
  margin: 0 20px;
}

.nav-menu a {
  color: var(--text);
  text-decoration: none;
  padding: 8px 15px;
  border-radius: 5px;
  transition: all 0.3s ease;
  font-size: 14px;
  font-weight: 500;
  border: 1px solid transparent;
}

.nav-menu a:hover {
  color: var(--accent);
  border-color: var(--accent);
  background: rgba(255, 0, 60, 0.1);
}

.nav-menu a.active {
  color: var(--accent);
  border-color: var(--accent);
}

@media (max-width: 1200px) {
  .nav-menu {
    display: none;
  }
}
</style>

</head>

<body>

<!-- ===== NAVBAR ===== -->
<nav class="navbar fixed-top">
  <div class="container">
    <span class="navbar-brand fw-bold text-danger">ADMIN PANEL</span>
    
    <!-- Menu Navigasi -->
    <div class="nav-menu">
      <a href="#dashboard" class="active"><i class="bi bi-speedometer2"></i> Dashboard</a>
      <a href="#database"><i class="bi bi-database"></i> Database</a>
      <a href="#artikel"><i class="bi bi-newspaper"></i> Artikel</a>
      <a href="#galeri"><i class="bi bi-images"></i> Gallery</a>
      <a href="#schedule"><i class="bi bi-calendar-check"></i> Schedule</a>
      <a href="#about"><i class="bi bi-person-circle"></i> About</a>
    </div>
    
    <span id="datetime" class="ms-3 fw-bold"></span>

    <div class="ms-auto d-flex gap-2 align-items-center">
      <!-- User Info dengan Foto -->
      <div class="d-flex align-items-center gap-2 pe-3" style="border-right:1px solid var(--accent)">
        <img src="<?php echo $user_data['foto']; ?>" alt="Avatar" class="user-avatar">
        <span class="fw-bold"><?php echo $_SESSION['username']; ?></span>
      </div>
      
      <a href="profile.php" class="btn btn-outline-danger btn-sm">
        <i class="bi bi-person-circle"></i> Profile
      </a>
      <button class="theme-toggle" onclick="toggleTheme()">🌙 Tema</button>
      <a href="logout.php" class="btn btn-danger btn-sm">Logout</a>
    </div>
  </div>
</nav>

<!-- dashboard-->
<section class="text-center py-5 mt-5" id="dashboard">
  <div class="container py-4">
    <h1 class="fw-bold mb-3">Dashboard Admin</h1>
    <p class="lead mb-5">Selamat datang, <?php echo $username; ?>!</p>

    <div class="row g-4 mb-5">
      <div class="col-md-4">
        <div class="dashboard-card">
          <div class="icon"><i class="bi bi-people"></i></div>
          <div class="count"><?php echo $count_mahasiswa; ?></div>
          <div class="label">Data Mahasiswa</div>
        </div>
      </div>
      <div class="col-md-4">
        <div class="dashboard-card">
          <div class="icon"><i class="bi bi-images"></i></div>
          <div class="count"><?php echo $count_gallery; ?></div>
          <div class="label">Data Gallery</div>
        </div>
      </div>
      <div class="col-md-4">
        <div class="dashboard-card">
          <div class="icon"><i class="bi bi-person-badge"></i></div>
          <div class="count">1</div>
          <div class="label">User Login</div>
        </div>
      </div>
    </div>
  </div>
</section>


<!-- Konten Database -->
<section class="py-5" id="database">
  <div class="container">
    <h2 class="fw-bold mb-4 text-center">Konten Database</h2>

    <div class="d-flex justify-content-center">
      <div class="col-md-4">

        <a href="mahasiswa.php" class="menu-card card p-4 text-center shadow-sm">
          <i class="bi bi-people fs-1 text-danger mb-3"></i>
          <h4 class="fw-bold">Data Mahasiswa</h4>
          <p class="mb-0">Kelola data mahasiswa (CRUD)</p>
        </a>

      </div>
    </div>

  </div>
</section>


<!-- ARTIKEL -->
<section class="py-5" id="artikel">
<div class="container">
    <h2 class="fw-bold mb-4 text-center">Artikel Menarik</h2>

    <div class="row g-4 justify-content-center">
      <!-- Artikel 1 -->
      <div class="col-md-4">
        <div class="card h-100 p-3">
          <h5 class="fw-bold">Artikel game</h5>
          <p class="text-muted mb-2">12 Januari 2026</p>
          <p>
            TheoTown adalah game simulasi bangun kota di Android & PC. Pemain bebas
            ngatur kota sendiri: jalan, gedung, pajak, listrik, sampai bencana.
            Game ini berpotensi viral karena ringan, bebas mod, dan kota bisa
            dipamerin ke medsos. Komunitasnya aktif dan update masih jalan terus.
            Cocok buat yang suka game santai tapi bikin nagih, tanpa HP mahal.
          </p>
        </div>
      </div>

      <!-- Artikel 2 -->
      <div class="col-md-4">
        <div class="card h-100 p-3">
          <h5 class="fw-bold">Artikel Teknologi</h5>
          <p class="text-muted mb-2">10 Januari 2026</p>
          <p>
            Seperti yang kita ketahui, perkembangan teknologi di era saat ini
            berlangsung sangat pesat. Hampir seluruh aspek kehidupan manusia
            terdampak olehnya, termasuk dunia pendidikan.
          </p>
        </div>
      </div>
    </div>

  </div>
</section>

<!-- GALERI -->
<section class="py-5" id="galeri">
  <div class="container">
    <h2 class="fw-bold mb-4 text-center">Gallery</h2>

    <div class="row justify-content-center">
      <div class="col-md-4">
        <a href="gallery.php" class="menu-card card p-4 text-center">
          <i class="bi bi-images fs-1 text-danger mb-3"></i>
          <h4 class="fw-bold">Data Gallery</h4>
          <p class="mb-0">Kelola data gallery (CRUD)</p>
        </a>
      </div>
    </div>

  </div>
</section>

<!-- ===== SCHEDULE ===== -->
<section class="py-5 text-center" id="schedule">
  <div class="container">
    <h2 class="fw-bold mb-4">Schedule</h2>
    <div class="row g-4 justify-content-center">
      <div class="col-6 col-md-3"><div class="card p-3"><i class="bi bi-book fs-1 text-danger"></i><h5>Membaca</h5></div></div>
      <div class="col-6 col-md-3"><div class="card p-3"><i class="bi bi-pencil-square fs-1 text-danger"></i><h5>Menulis</h5></div></div>
      <div class="col-6 col-md-3"><div class="card p-3"><i class="bi bi-people fs-1 text-danger"></i><h5>Diskusi</h5></div></div>
      <div class="col-6 col-md-3"><div class="card p-3"><i class="bi bi-bicycle fs-1 text-danger"></i><h5>Olahraga</h5></div></div>
      <div class="col-6 col-md-3"><div class="card p-3"><i class="bi bi-film fs-1 text-danger"></i><h5>Menonton</h5></div></div>
      <div class="col-6 col-md-3"><div class="card p-3"><i class="bi bi-bag fs-1 text-danger"></i><h5>Belanja</h5></div></div>
    </div>
  </div>
</section>

<!-- ===== ABOUT ME ===== -->
<section class="py-5" id="about">
  <div class="container text-center">
    <h2 class="fw-bold mb-4">About Me</h2>

    <div class="card mx-auto shadow-sm p-4" style="max-width:600px;">
      <div class="row align-items-center">

        <!-- FOTO PROFIL -->
        <div class="col-md-4 text-center mb-3 mb-md-0">
          <div class="mx-auto" style="width:150px;height:150px;border-radius:50%;overflow:hidden;border:3px solid #dc3545;">
            <img src="profil.jpeg" alt="Foto Profil" style="width:100%;height:100%;object-fit:cover;">
          </div>
        </div>

        <!-- DESKRIPSI -->
        <div class="col-md-8 text-start">
          <p class="mb-2"><strong>Nama:</strong> Nalendra Yogatama</p>
          <p class="mb-2"><strong>NIM:</strong> A11.2024.15569</p>
          <p class="mb-2"><strong>Program Studi:</strong> Teknik Informatika</p>
          <p class="mb-2"><strong>Kelas:</strong> 4316</p>
          <p class="mt-3 text-muted">
            Mahasiswa Teknik Informatika yang tertarik pada pengembangan web dan teknologi informasi.
          </p>
        </div>

      </div>
    </div>
  </div>
</section>



<footer class="text-center py-3">
  <p class="mb-0">&copy; 2025 Nalendra Yogatama</p>
</footer>

<!-- ===== SCRIPT JAM + THEME + SMOOTH SCROLL ===== -->
<script>
const body=document.body;

// THEME
if(localStorage.getItem("theme")==="light") body.classList.add("light");
function toggleTheme(){
  body.classList.toggle("light");
  localStorage.setItem("theme",
    body.classList.contains("light")?"light":"dark");
}

// JAM
function updateDateTime(){
  const now = new Date();
  const opt = {
    weekday:"long", year:"numeric", month:"long", day:"numeric",
    hour:"2-digit", minute:"2-digit", second:"2-digit"
  };
  document.getElementById("datetime").textContent =
    now.toLocaleDateString("id-ID", opt);
}
setInterval(updateDateTime,1000);
updateDateTime();

// SMOOTH SCROLL & ACTIVE MENU
document.querySelectorAll('.nav-menu a').forEach(link => {
  link.addEventListener('click', function(e) {
    e.preventDefault();
    
    // Remove active class from all links
    document.querySelectorAll('.nav-menu a').forEach(a => a.classList.remove('active'));
    
    // Add active class to clicked link
    this.classList.add('active');
    
    // Smooth scroll to section
    const targetId = this.getAttribute('href');
    const targetSection = document.querySelector(targetId);
    if(targetSection) {
      const navHeight = document.querySelector('.navbar').offsetHeight;
      const targetPosition = targetSection.offsetTop - navHeight - 20;
      window.scrollTo({
        top: targetPosition,
        behavior: 'smooth'
      });
    }
  });
});

// Update active menu on scroll
window.addEventListener('scroll', function() {
  let current = '';
  const sections = document.querySelectorAll('section[id]');
  const navHeight = document.querySelector('.navbar').offsetHeight;
  
  sections.forEach(section => {
    const sectionTop = section.offsetTop - navHeight - 100;
    const sectionHeight = section.clientHeight;
    if(pageYOffset >= sectionTop && pageYOffset < sectionTop + sectionHeight) {
      current = section.getAttribute('id');
    }
  });
  
  document.querySelectorAll('.nav-menu a').forEach(link => {
    link.classList.remove('active');
    if(link.getAttribute('href') === '#' + current) {
      link.classList.add('active');
    }
  });
});
</script>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>