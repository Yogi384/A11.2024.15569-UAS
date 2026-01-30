<?php
session_start();
if (!isset($_SESSION['username'])) {
    header("Location: login.php");
    exit;
}
include "koneksi.php";

// CRUD Operations
$message = '';

// CREATE
if (isset($_POST['create'])) {
    $judul = $_POST['judul'];
    $deskripsi = $_POST['deskripsi'];
    $tanggal = $_POST['tanggal'];
    
    // Upload gambar
    $gambar = $_FILES['gambar']['name'];
    $tmp = $_FILES['gambar']['tmp_name'];
    $path = "uploads/" . time() . "_" . $gambar;
    
    if (!file_exists('uploads')) {
        mkdir('uploads', 0777, true);
    }
    
    if (move_uploaded_file($tmp, $path)) {
        $query = mysqli_query($conn, "INSERT INTO gallery (judul, deskripsi, gambar, tanggal) VALUES ('$judul', '$deskripsi', '$path', '$tanggal')");
        if ($query) {
            $message = "Data berhasil ditambahkan!";
        } else {
            $message = "Gagal menambahkan data: " . mysqli_error($conn);
        }
    } else {
        $message = "Gagal upload gambar!";
    }
}

// UPDATE
if (isset($_POST['update'])) {
    $id = $_POST['id'];
    $judul = $_POST['judul'];
    $deskripsi = $_POST['deskripsi'];
    $tanggal = $_POST['tanggal'];
    
    if ($_FILES['gambar']['name'] != '') {
        $gambar = $_FILES['gambar']['name'];
        $tmp = $_FILES['gambar']['tmp_name'];
        $path = "uploads/" . time() . "_" . $gambar;
        
        // Hapus gambar lama
        $old = mysqli_query($conn, "SELECT gambar FROM gallery WHERE id='$id'");
        $old_data = mysqli_fetch_assoc($old);
        if (file_exists($old_data['gambar'])) {
            unlink($old_data['gambar']);
        }
        
        move_uploaded_file($tmp, $path);
        $query = mysqli_query($conn, "UPDATE gallery SET judul='$judul', deskripsi='$deskripsi', gambar='$path', tanggal='$tanggal' WHERE id='$id'");
    } else {
        $query = mysqli_query($conn, "UPDATE gallery SET judul='$judul', deskripsi='$deskripsi', tanggal='$tanggal' WHERE id='$id'");
    }
    
    if ($query) {
        $message = "Data berhasil diupdate!";
    } else {
        $message = "Gagal update data: " . mysqli_error($conn);
    }
}

// Hapus 
if (isset($_GET['delete'])) {
    $id = $_GET['delete'];
    
    // Hapus gambar
    $query_img = mysqli_query($conn, "SELECT gambar FROM gallery WHERE id='$id'");
    $data = mysqli_fetch_assoc($query_img);
    if (file_exists($data['gambar'])) {
        unlink($data['gambar']);
    }
    
    $query = mysqli_query($conn, "DELETE FROM gallery WHERE id='$id'");
    if ($query) {
        $message = "Data berhasil dihapus!";
    } else {
        $message = "Gagal menghapus data: " . mysqli_error($conn);
    }
}

// READ with SEARCH
$search = isset($_GET['search']) ? $_GET['search'] : '';
if ($search != '') {
    $query = mysqli_query($conn, "SELECT * FROM gallery WHERE judul LIKE '%$search%' OR deskripsi LIKE '%$search%' ORDER BY id DESC");
} else {
    $query = mysqli_query($conn, "SELECT * FROM gallery ORDER BY id DESC");
}

// GET data for edit
$edit_data = null;
if (isset($_GET['edit'])) {
    $edit_id = $_GET['edit'];
    $edit_query = mysqli_query($conn, "SELECT * FROM gallery WHERE id='$edit_id'");
    $edit_data = mysqli_fetch_array($edit_query);
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<title>Manajemen Gallery</title>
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
body{background:var(--bg);color:var(--text);transition:.3s;min-height:100vh;padding-top:80px;}
.navbar,.card,footer{background:var(--card)!important;border:1px solid var(--accent)}
.theme-toggle{border:1px solid var(--accent);background:transparent;color:var(--accent);padding:6px 10px}
#datetime{color:var(--accent);font-size:13px}

body:not(.light) {color: #ffffff;}
body:not(.light) p, body:not(.light) li, body:not(.light) span, body:not(.light) label, body:not(.light) h1, body:not(.light) h2 {color: #ffffff !important;}
body:not(.light) strong {color: #ff003c;}

body:not(.light) .form-control, body:not(.light) .form-select {
  background: #0f0f0f !important;
  color: #ffffff !important;
  border-color: #ff003c !important;
}
body:not(.light) .form-control::placeholder {color: #999999 !important;}
body:not(.light) .input-group-text {background: #ff003c !important;border-color: #ff003c !important;}

.table{color:var(--text) !important;background:transparent !important;}
.table thead{background:var(--accent) !important;color:#fff !important;}
.table tbody{background:var(--card) !important;}
.table tbody tr{background:var(--card) !important;border-bottom:1px solid var(--accent);}
.table tbody tr:hover{background:rgba(255,0,60,0.1) !important;}
.table td, .table th{color:var(--text) !important;border-color:var(--accent) !important;background:transparent !important;}

body:not(.light) .table {background: #0a0a0a !important;}
body:not(.light) .table tbody {background: #0a0a0a !important;}
body:not(.light) .table tbody tr {background: #0a0a0a !important;}
body:not(.light) .table td, body:not(.light) .table th {color: #ffffff !important;background: transparent !important;}
body:not(.light) .table thead th {background: #ff003c !important;color: #ffffff !important;}
body:not(.light) .btn-info, body:not(.light) .btn-warning, body:not(.light) .btn-danger {color: #ffffff !important;}

.btn-cyber{
  background:linear-gradient(135deg,var(--accent),#800020);
  border:none;color:#fff;
  box-shadow:0 0 10px var(--accent);
}
.btn-cyber:hover{box-shadow:0 0 20px var(--accent);color:#fff;}

.gallery-img{
  width:80px;
  height:80px;
  object-fit:cover;
  border-radius:5px;
  border:2px solid var(--accent);
}

.modal-content{
  background:var(--card);
  color:var(--text);
  border:2px solid var(--accent);
}
.modal-header, .modal-footer{
  border-color:var(--accent);
}

/* Fix untuk tema terang - Button Dashboard */
body.light .btn-outline-light {
  color: #111 !important;
  border-color: #111 !important;
}

body.light .btn-outline-light:hover {
  background: #111 !important;
  color: #fff !important;
}

/* Fix untuk badge */
body.light .badge {
  color: #fff !important;
}

/* Fix untuk navbar brand */
.navbar-brand {
  color: var(--accent) !important;
}

/* Fix untuk modal close button di tema terang */
body.light .btn-close {
  filter: invert(1);
}

body:not(.light) .btn-close {
  filter: invert(1);
}
</style>
</head>

<body>

<nav class="navbar fixed-top">
  <div class="container">
    <span class="navbar-brand fw-bold text-danger">MANAJEMEN GALLERY</span>
    <span id="datetime" class="ms-3 fw-bold"></span>
    <span class="badge bg-danger ms-3">👤 <?php echo $_SESSION['username']; ?></span>
    <div class="ms-auto d-flex gap-2">
      <a href="admin.php" class="btn btn-outline-light btn-sm">🏠 Dashboard</a>
      <button class="theme-toggle" onclick="toggleTheme()">🌙 Tema</button>
      <a href="logout.php" class="btn btn-danger btn-sm">Logout</a>
    </div>
  </div>
</nav>

<div class="container mt-4">
  <?php if ($message): ?>
  <div class="alert alert-info alert-dismissible fade show">
    <?php echo $message; ?>
    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
  </div>
  <?php endif; ?>

  <div class="card p-4">
    <div class="d-flex justify-content-between align-items-center mb-4">
      <h2 class="fw-bold mb-0">🖼️ Daftar Gallery</h2>
      <button class="btn btn-cyber" data-bs-toggle="modal" data-bs-target="#modalForm" onclick="resetForm()">
        <i class="bi bi-plus-circle"></i> Tambah Gallery
      </button>
    </div>

    <!-- SEARCH -->
    <form method="GET" class="mb-4">
      <div class="input-group">
        <span class="input-group-text" style="background:var(--accent);border:1px solid var(--accent)">
          <i class="bi bi-search text-white"></i>
        </span>
        <input type="text" name="search" class="form-control" placeholder="Cari gallery..." value="<?php echo $search; ?>">
        <button type="submit" class="btn btn-cyber">Cari</button>
        <?php if ($search): ?>
        <a href="gallery.php" class="btn btn-secondary">Reset</a>
        <?php endif; ?>
      </div>
    </form>

    <!-- TABLE -->
    <div class="table-responsive">
      <table class="table table-bordered table-hover">
        <thead>
          <tr>
            <th>No</th>
            <th>Gambar</th>
            <th>Judul</th>
            <th>Deskripsi</th>
            <th>Tanggal</th>
            <th>Aksi</th>
          </tr>
        </thead>
        <tbody>
          <?php
          $no = 1;
          if (mysqli_num_rows($query) > 0) {
            while ($data = mysqli_fetch_array($query)) {
          ?>
          <tr>
            <td><?php echo $no++; ?></td>
            <td>
              <?php if (file_exists($data['gambar'])): ?>
              <img src="<?php echo $data['gambar']; ?>" class="gallery-img">
              <?php else: ?>
              <span class="text-danger">Gambar tidak ada</span>
              <?php endif; ?>
            </td>
            <td><?php echo $data['judul']; ?></td>
            <td><?php echo $data['deskripsi'] ?: '-'; ?></td>
            <td><?php echo date('d M Y', strtotime($data['tanggal'])); ?></td>
            <td>
              <button class="btn btn-warning btn-sm" onclick="editGallery(<?php echo $data['id']; ?>)" data-bs-toggle="modal" data-bs-target="#modalForm">
                <i class="bi bi-pencil"></i>
              </button>
              <a href="?delete=<?php echo $data['id']; ?>" class="btn btn-danger btn-sm" onclick="return confirm('Yakin ingin menghapus?')">
                <i class="bi bi-trash"></i>
              </a>
            </td>
          </tr>
          <?php 
            }
          } else {
          ?>
          <tr>
            <td colspan="6" class="text-center py-4">
              <i class="bi bi-inbox fs-1 d-block mb-2" style="color:var(--accent)"></i>
              <strong>Data tidak ditemukan</strong>
            </td>
          </tr>
          <?php } ?>
        </tbody>
      </table>
    </div>
  </div>
</div>

<!-- MODAL FORM -->
<div class="modal fade" id="modalForm" tabindex="-1">
  <div class="modal-dialog">
    <div class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title" id="modalTitle">Tambah Gallery</h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
      </div>
      <form method="POST" enctype="multipart/form-data" id="galleryForm">
        <div class="modal-body">
          <input type="hidden" name="id" id="edit_id">
          
          <div class="mb-3">
            <label class="form-label" style="color:var(--accent)">Judul *</label>
            <input type="text" name="judul" id="judul" class="form-control" required>
          </div>

          <div class="mb-3">
            <label class="form-label" style="color:var(--accent)">Deskripsi</label>
            <textarea name="deskripsi" id="deskripsi" class="form-control" rows="3"></textarea>
          </div>

          <div class="mb-3">
            <label class="form-label" style="color:var(--accent)">Gambar *</label>
            <input type="file" name="gambar" id="gambar" class="form-control" accept="image/*">
            <small class="text-muted">Format: JPG, PNG, GIF. Maksimal 2MB</small>
            <div id="preview_img" class="mt-2"></div>
          </div>

          <div class="mb-3">
            <label class="form-label" style="color:var(--accent)">Tanggal *</label>
            <input type="date" name="tanggal" id="tanggal" class="form-control" required>
          </div>
        </div>
        <div class="modal-footer">
          <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
          <button type="submit" name="create" id="btnSubmit" class="btn btn-cyber">Simpan</button>
        </div>
      </form>
    </div>
  </div>
</div>

<footer class="text-center py-3 mt-5">
  <p class="mb-0">&copy; 2025 Nalendra Yogatama</p>
</footer>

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

// Data untuk edit
const galleryData = <?php echo json_encode(mysqli_fetch_all(mysqli_query($conn, "SELECT * FROM gallery"), MYSQLI_ASSOC)); ?>;

function editGallery(id) {
  const data = galleryData.find(item => item.id == id);
  if (data) {
    document.getElementById('modalTitle').textContent = 'Edit Gallery';
    document.getElementById('edit_id').value = data.id;
    document.getElementById('judul').value = data.judul;
    document.getElementById('deskripsi').value = data.deskripsi;
    document.getElementById('tanggal').value = data.tanggal;
    document.getElementById('gambar').removeAttribute('required');
    document.getElementById('preview_img').innerHTML = '<img src="' + data.gambar + '" class="gallery-img">';
    document.getElementById('btnSubmit').name = 'update';
    document.getElementById('btnSubmit').textContent = 'Update';
  }
}

function resetForm() {
  document.getElementById('modalTitle').textContent = 'Tambah Gallery';
  document.getElementById('galleryForm').reset();
  document.getElementById('edit_id').value = '';
  document.getElementById('gambar').setAttribute('required', 'required');
  document.getElementById('preview_img').innerHTML = '';
  document.getElementById('btnSubmit').name = 'create';
  document.getElementById('btnSubmit').textContent = 'Simpan';
}

// Auto dismiss alert
setTimeout(function() {
  const alert = document.querySelector('.alert');
  if (alert) {
    alert.classList.remove('show');
  }
}, 3000);
</script>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>