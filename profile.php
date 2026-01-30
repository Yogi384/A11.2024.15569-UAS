<?php
session_start();
if (!isset($_SESSION['username'])) {
    header("Location: login.php");
    exit;
}
include "koneksi.php";

// Ambil data user yang login
$username = $_SESSION['username'];
$query = mysqli_query($conn, "SELECT * FROM user WHERE username='$username'");
$user = mysqli_fetch_array($query);

// Proses update profile
if (isset($_POST['update'])) {
    $password_baru = $_POST['password'];
    $foto_lama = $user['foto'];
    
    // Cek apakah ada upload foto baru
    if (isset($_FILES['foto']) && $_FILES['foto']['name'] != '') {
        $foto = $_FILES['foto']['name'];
        $tmp = $_FILES['foto']['tmp_name'];
        $path = "uploads/profile/" . time() . "_" . $foto;
        
        // Buat folder jika belum ada
        if (!file_exists('uploads/profile')) {
            mkdir('uploads/profile', 0777, true);
        }
        
        // Upload foto baru
        if (move_uploaded_file($tmp, $path)) {
            // Hapus foto lama jika bukan default
            if ($foto_lama != 'default-avatar.png' && file_exists($foto_lama)) {
                unlink($foto_lama);
            }
            
            // Update dengan password dan foto baru
            if ($password_baru != '') {
                $query_update = mysqli_query($conn, 
                    "UPDATE user SET password='$password_baru', foto='$path' WHERE username='$username'"
                );
            } else {
                $query_update = mysqli_query($conn, 
                    "UPDATE user SET foto='$path' WHERE username='$username'"
                );
            }
        }
    } else {
        // Update password saja jika tidak ada foto baru
        if ($password_baru != '') {
            $query_update = mysqli_query($conn, 
                "UPDATE user SET password='$password_baru' WHERE username='$username'"
            );
        }
    }
    
    if (isset($query_update) && $query_update) {
        echo "<script>
                alert('Profile berhasil diupdate!');
                window.location.href='profile.php';
              </script>";
    } else if (isset($query_update)) {
        echo "<script>alert('Gagal update profile: " . mysqli_error($conn) . "');</script>";
    } else {
        echo "<script>alert('Tidak ada perubahan data');</script>";
    }
    
    // Refresh data user
    $query = mysqli_query($conn, "SELECT * FROM user WHERE username='$username'");
    $user = mysqli_fetch_array($query);
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<title>Profile User</title>
<meta name="viewport" content="width=device-width, initial-scale=1">

<link href="https://fonts.googleapis.com/css2?family=Orbitron:wght@400;600&display=swap" rel="stylesheet">
<link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css" rel="stylesheet">
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

<style>
*{font-family:'Orbitron',sans-serif}
body{
  --bg:#050505;--card:#0a0a0a;--text:#fff;--accent:#ff003c;--input:#0f0f0f;
}
body.light{
  --bg:#f4f4f4;--card:#fff;--text:#111;--accent:#c7002f;--input:#f1f1f1;
}
body{background:var(--bg);color:var(--text);transition:.3s;min-height:100vh}
.navbar,.card,footer{background:var(--card)!important;border:1px solid var(--accent)}
.theme-toggle{border:1px solid var(--accent);background:transparent;color:var(--accent);padding:6px 10px}
#datetime{color:var(--accent);font-size:13px}

body:not(.light) {color: #ffffff !important;}
body:not(.light) p, body:not(.light) label, body:not(.light) h1, body:not(.light) h2, body:not(.light) h3, body:not(.light) h4, body:not(.light) h5 {color: #ffffff !important;}
body:not(.light) strong {color: #ff003c !important;}
body:not(.light) .btn {color: #ffffff !important;}

.form-label{font-size:14px;font-weight:600;color:var(--accent)}
.form-control, .form-select{
  background:var(--input);
  border:1px solid var(--accent);
  color:var(--text);
  padding:12px;
}
.form-control:focus, .form-select:focus{
  background:var(--input);
  border-color:var(--accent);
  color:var(--text);
  box-shadow:0 0 10px var(--accent);
}
.form-control:disabled, .form-control:read-only{
  opacity:0.6;
  cursor:not-allowed;
}

.btn-cyber{
  background:linear-gradient(135deg,var(--accent),#800020);
  border:none;color:#fff;padding:12px 30px;
  box-shadow:0 0 10px var(--accent);
}
.btn-cyber:hover{box-shadow:0 0 20px var(--accent);color:#fff}

.profile-img-preview{
  width:150px;
  height:150px;
  border-radius:50%;
  object-fit:cover;
  border:3px solid var(--accent);
  margin:0 auto;
  display:block;
}

/* Fix untuk tema terang */
body.light .btn-outline-light {
  color: #111 !important;
  border-color: #111 !important;
}

body.light .btn-outline-light:hover {
  background: #111 !important;
  color: #fff !important;
}

body.light .badge {
  color: #fff !important;
}

.navbar-brand {
  color: var(--accent) !important;
}

/* Fix untuk small text di tema terang */
body.light .text-muted {
  color: #666 !important;
}

/* Fix untuk readonly input di tema terang */
body.light .form-control:read-only {
  background: #e9ecef !important;
  color: #495057 !important;
}
</style>
</head>

<body>

<!-- NAVBAR -->
<nav class="navbar fixed-top">
  <div class="container">
    <span class="navbar-brand fw-bold text-danger">PROFILE USER</span>
    <span id="datetime" class="ms-3 fw-bold"></span>
    <span class="badge bg-danger ms-3">👤 <?php echo $_SESSION['username']; ?></span>
    <div class="ms-auto d-flex gap-2">
      <a href="admin.php" class="btn btn-outline-light btn-sm">🏠 Dashboard</a>
      <button class="theme-toggle" onclick="toggleTheme()">🌙 Tema</button>
      <a href="logout.php" class="btn btn-danger btn-sm">Logout</a>
    </div>
  </div>
</nav>

<!-- FORM PROFILE -->
<div class="container mt-5 pt-5">
  <div class="card p-4 mt-4" style="max-width:600px;margin:0 auto">
    <h2 class="fw-bold mb-4 text-center">👤 Manajemen Profile</h2>

    <div class="text-center mb-4">
      <img src="<?php echo $user['foto']; ?>" class="profile-img-preview" id="previewFoto" alt="Foto Profile">
    </div>

    <form method="POST" action="" enctype="multipart/form-data">
      
      <div class="mb-3">
        <label class="form-label">Username</label>
        <input type="text" name="username_display" class="form-control" value="<?php echo $user['username']; ?>" readonly>
        <small class="text-muted">Username tidak dapat diubah</small>
      </div>

      <div class="mb-3">
        <label class="form-label">Password Baru</label>
        <input type="password" name="password" class="form-control" placeholder="Kosongkan jika tidak ingin mengubah password">
        <small class="text-muted">Isi hanya jika ingin mengganti password</small>
      </div>

      <div class="mb-3">
        <label class="form-label">Foto Profile</label>
        <input type="file" name="foto" class="form-control" accept="image/*" onchange="previewImage(this)">
        <small class="text-muted">Format: JPG, PNG, GIF. Maksimal 2MB</small>
      </div>

      <div class="d-grid gap-2 mt-4">
        <button type="submit" name="update" class="btn btn-cyber">
          <i class="bi bi-check-circle"></i> UPDATE PROFILE
        </button>
        <a href="admin.php" class="btn btn-outline-secondary">
          <i class="bi bi-arrow-left"></i> KEMBALI
        </a>
      </div>
    </form>
  </div>
</div>

<!-- SCRIPT -->
<script>
const body=document.body;
if(localStorage.getItem("theme")==="light") body.classList.add("light");
function toggleTheme(){
  body.classList.toggle("light");
  localStorage.setItem("theme", body.classList.contains("light")?"light":"dark");
}

function updateDateTime(){
  const now = new Date();
  const opt = {
    weekday:"long", year:"numeric", month:"long", day:"numeric",
    hour:"2-digit", minute:"2-digit", second:"2-digit"
  };
  document.getElementById("datetime").textContent = now.toLocaleDateString("id-ID", opt);
}
setInterval(updateDateTime,1000);
updateDateTime();

// Preview image before upload
function previewImage(input) {
  if (input.files && input.files[0]) {
    var reader = new FileReader();
    reader.onload = function(e) {
      document.getElementById('previewFoto').src = e.target.result;
    }
    reader.readAsDataURL(input.files[0]);
  }
}
</script>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>