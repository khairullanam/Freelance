<?php
session_start();
require 'function.php';
$id = $_GET['id'];
$query = query("SELECT * FROM service WHERE id_service = $id")[0];

if (isset($_POST['submit_projek'])) {
    // Ambil data dari form
    $user_id = $_POST['id_user']; // dari session
    $service_id = $_POST['id_service']; // dari hidden input
    $judul = $_POST['judul'];
    $deskripsi = $_POST['deskripsi'];

    // Query untuk menyimpan data ke tabel projek
    $sql = "INSERT INTO project (id_project, id_user, id_service, judul_pesanan, deskripsi_pesanan)
            VALUES ('', '$user_id', '$service_id', '$judul', '$deskripsi')";

    // Eksekusi query
    if (mysqli_query($conn, $sql)) {
        echo "Projek berhasil ditambahkan!";
        // Redirect atau tampilkan pesan sukses
    } else {
        echo "Error: " . $sql . "<br>" . mysqli_error($conn);
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
    <link rel="stylesheet" href="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/css/bootstrap.min.css">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha1/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css" rel="stylesheet">
    
</head>
<body>
<nav class="navbar navbar-expand-lg navbar-light">
    <div class="container ">
        <!-- Logo atau Brand di kiri -->
        <a class="navbar-brand text-dark" href="#"><H2>Freelancer</H2></a>

        <!-- Tombol Toggle untuk mobile view -->
        <button class="navbar-toggler" type="button" data-toggle="collapse" data-target="#navbarNav" aria-controls="navbarNav" aria-expanded="false" aria-label="Toggle navigation">
            <span class="navbar-toggler-icon"></span>
        </button>

        <!-- Konten Navbar -->
        <div class="collapse navbar-collapse justify-content-center" id="navbarNav">
            <ul class="navbar-nav ">
                <li class="nav-item">
                    <a class="nav-link text-dark" href="index.php">Home</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link text-dark" href="about.php">About</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link text-dark" href="service.php">Services</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link text-dark" href="#">Contact</a>
                </li>
            </ul>
        </div>
        <?php if (isset($_SESSION['user_logged_in']) && $_SESSION['user_logged_in'] == true): ?>
            <!-- Menampilkan icon profil -->
            <a href="profil/src/html/index.php" class="btn d-flex align-items-center justify-content-between">
            <i class="fas fa-user-circle fa-2x" style="color: dark;"></i> <!-- Icon Profile dari FontAwesome -->
            </a>
            <span class="text-dark"><?= $_SESSION["username"]; ?></span>
            <?php else: ?>
         <!-- Tombol Login di Kanan -->
         <div class="ml-auto">
            <a href="sign-up.php" class="btn btn-success">Login</a>
        </div>
        <?php endif; ?>
    </div>
    </div>
</nav>

<div class="container my-5">
    <div class="row">
        <!-- Left section: Image and description -->
        <div class="col-lg-8">
            <!-- Service title -->
            <h2><?= $query["judul"]; ?></h2>
            <p<span class="text-warning">★ 4.0 (1)</span> | English, Korean | July 2, 2024 | 88 views</p>
            
            <!-- Image -->
            <img src="profil/src/html/img/<?= $query['gambar'] ?>" alt="Service Image" class="img-fluid mb-4">

            <h3 style="color: black;">Deskripsi</h3>
            <p style="color: black;"> <?= $query['deskripsi'];?> </p>
        </div>

        <!-- Right section: Package details -->
        <div class="col-lg-4">

            <!-- Package details -->
            <div class="card p-3 mt-3">
            <form action="" method="post">
    <!-- Kirimkan user_id dan service_id melalui hidden input -->
    <input type="hidden" name="id_user" value="<?= $_SESSION["id_user"]; ?>">
    <input type="hidden" name="id_service" value="<?= $id; ?>">
    
    <!-- Input judul dan deskripsi yang akan dipesan -->
    <h4>Rp. <?= $query["biaya"];?></h4>
    <p><strong> <?= $query["kategori"] ?></strong></p>
    <p>Input judul yang akan kamu pesan</p>
    <input type="text" class="mb-4" name="judul" required>
    <p>Deskripsikan pesanan kamu</p>
    <input type="text" class="mb-4 p-4" name="deskripsi" required>
    
    <!-- Submit button -->
    <button type="submit" name="submit_projek" class="btn btn-primary" onclick="showPaymentSuccessModal()">Continue Rp. <?= $query["biaya"];?></button>
</form>
<div class="modal fade" id="paymentSuccessModal" tabindex="-1" aria-labelledby="paymentSuccessLabel" aria-hidden="true">
    <div class="modal-dialog">
      <div class="modal-content">
        <div class="modal-header">
          <h5 class="modal-title" id="paymentSuccessLabel">Payment Successful</h5>
          <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
        </div>
        <div class="modal-body">
          Pesanan Berhasil Dibuat
        </div>
        <div class="modal-footer">
          <button type="button" class="btn btn-primary" data-bs-dismiss="modal">OK</button>
        </div>
      </div>
    </div>
  </div>

            </div>
        </div>
    </div>
</div>
<script src="https://cdn.jsdelivr.net/npm/@popperjs/core@2.11.7/dist/umd/popper.min.js"></script>
  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha3/dist/js/bootstrap.min.js"></script>

<script>
    function showPaymentSuccessModal() {
      var paymentSuccessModal = new bootstrap.Modal(document.getElementById('paymentSuccessModal'));
      paymentSuccessModal.show();
    }
</script>
</body>
</html>