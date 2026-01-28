<?php
require '../../../function.php'; // Memastikan koneksi ke database sudah ada
session_start(); // Memulai session



  // cek tombol submit sudah ditekan/belum
  if (isset($_POST["submit"])){
        
    // cek apakah data berhasil ditambahkan
    if (tambah($_POST) > 0 ){
        echo"
            <script>
                alert('data berhasil ditambhakan');
                document.location.href = 'service-a.php'
            </script>
        ";
    }else{
        echo"
            <script>
                alert('data gagal ditambhakan');
                document.location.href = 'service-a.php'
            </script>
        ";
    }

    

}

?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Sign In - Freelance Marketplace</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha1/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>

<div class="container mt-5">
    <div class="row">
    
        <div class="">  
            <div class="">
                <form action="" method="post" class="container" enctype="multipart/form-data">
                    <div class="mb-3">
                        <label for="judul" class="form-label">Judul</label>
                        <input type="text" class="form-control" id="judul" name="judul" required>
                    </div>
                    <div class="mb-3">
                        <label for="gambar" class="form-label">Gambar</label>
                        <input type="file" class="form-control" id="gambar" name="gambar">
                    </div>
                    <div class="mb-3">
                        <label for="deskripsi" class="form-label">Deskripsi</label>
                        <textarea name="deskripsi" id="deskripsi" class="form-control"></textarea>
                    </div>
                    <div class="mb-5">
                        <label for="biaya" class="form-label">Biaya</label>
                        <input type="number" class="form-control" id="biaya" min="0" name="biaya" required>
                    </div>
                    <div class="input-group mb-3">
                    <label class="input-group-text" for="inputGroupSelect01">Kategori</label>
                    <select class="form-select" id="inputGroupSelect01" name ="kategori">
                        <option value=""></option>
                        <option value="Graphic & Design">Graphic & Design</option>
                        <option value="Programming">Programming</option>
                        <option value="Marketing & Sales">Marketing & Sales</option>
                        <option value="Photography & Editor">Photography & Editor</option>
                        <option value="Video & Animation">Video & Animation</option>
                    </select>
                    </div>
                    <button type="submit" class="btn btn-primary w-100" name="submit">Sign in</button>
                </form>
            </div>
        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha1/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
