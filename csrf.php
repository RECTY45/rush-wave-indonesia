<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Tambah Data User (CSRF Test)</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light py-5">

<div class="container">
  <div class="card shadow-lg border-0 rounded-4">
    <div class="card-header bg-primary text-white rounded-top-4">
      <h4 class="mb-0"><i class="bi bi-shield-lock"></i> Tambah Data User (CSRF Test)</h4>
    </div>

    <div class="card-body p-4">
      <form method="POST" action="https://app.med.unhas.ac.id/obgin/residen/include/user/aksi_user.php?act=tambah">

        <div class="mb-3">
          <label for="nama" class="form-label">Nama Lengkap</label>
          <input type="text" class="form-control" id="nama" name="nama" required>
        </div>

        <div class="mb-3">
          <label for="telp" class="form-label">Nomor Telepon</label>
          <input type="text" class="form-control" id="telp" name="telp" required>
        </div>

        <div class="mb-3">
          <label for="email" class="form-label">Email</label>
          <input type="email" class="form-control" id="email" name="email" required>
        </div>

        <div class="mb-3">
          <label for="uname" class="form-label">Username</label>
          <input type="text" class="form-control" id="uname" name="uname" required>
        </div>

        <div class="mb-3">
          <label for="upass" class="form-label">Password</label>
          <input type="password" class="form-control" id="upass" name="upass" required>
        </div>

        <div class="d-flex justify-content-end gap-2">
          <button type="submit" class="btn btn-success px-4"><i class="bi bi-save"></i> Simpan</button>
          <button type="reset" class="btn btn-secondary px-4"><i class="bi bi-x-circle"></i> Reset</button>
        </div>

      </form>
    </div>
  </div>
</div>

<link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" rel="stylesheet">
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
