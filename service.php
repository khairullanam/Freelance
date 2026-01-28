<?php
session_start();
require 'function.php';
$desain = query("SELECT * FROM service WHERE kategori = 'Graphic & Design'");
$programming = query("SELECT * FROM service WHERE kategori = 'programming'");
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Navbar with Background Image</title>
    <!-- Bootstrap CSS CDN -->
    <link rel="stylesheet" href="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/css/bootstrap.min.css">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha1/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css" rel="stylesheet">
    
    <style>
        body{
            /* scroll-behavior: smooth; */
        }
        .navbar {
            z-index: 1000; /* Pastikan navbar berada di depan elemen lain */
            position: absolute;
            display: flex;
            justify-content: center;
            top: 0;
            left: 0;
            right: 0;
        }
        /* Menambahkan gaya untuk navbar */
        .branda {
            min-height: 85vh;
    display: flex;
    align-items: center;
    background-image: url('img/img-bg-compressed.jpg');
    background-repeat: no-repeat;
    background-size: cover;
    background-position: center;
    position: relative;
        }
        
        /* Card */
        .card img {
            height: 200px;
            object-fit: cover;
        }
        .card-title {
            font-size: 1.2rem;
            font-weight: bold;
        }
        .card-price {
            font-size: 1rem;
            color: #28a745;
            font-weight: bold;
        }
        .card-time {
            font-size: 0.9rem;
            color: #6c757d;
        }
        .featured {
            background-color: #ffc107;
            color: white;
            font-weight: bold;
            padding: 5px;
            position: absolute;
            top: 10px;
            left: 10px;
        }
        .favorite {
            position: absolute;
            top: 10px;
            right: 10px;
        }
        .card {
            transition: transform 0.3s ease, box-shadow 0.3s ease;
        }
        /* Efek Scale saat hover */
        .card:hover {
            transform: scale(1.05); /* Membesarkan sedikit kartu saat di hover */
            box-shadow: 0 10px 20px rgba(0, 0, 0, 0.2); /* Memberikan bayangan saat hover */
        }

       /* Custom styling for horizontal scrolling */
.scroll-container {
    overflow-x: hidden;  /* Menghilangkan scrollbar horizontal */
    white-space: nowrap;
    display: flex;       /* Menggunakan flexbox untuk menyusun kartu */
}
.overflow-auto {
    overflow-x: auto;
    white-space: nowrap;
}

.card {
    min-width: 250px; /* Minimum width of each card */
}
.card-text {
      white-space: nowrap; /* Mencegah teks membungkus ke baris berikutnya */
      overflow: hidden; /* Sembunyikan teks yang melebihi batas */
      text-overflow: ellipsis; /* Tambahkan ... di akhir teks yang terpotong */
    }
.featured {
    position: absolute;
    top: 10px;
    left: 10px;
    background-color: yellow;
    padding: 5px;
    font-size: 12px;
    font-weight: bold;
    color: black;
}

/* Style for scroll arrows */
.scroll-left, .scroll-right {
    position: absolute;
    top: 50%;
    transform: translateY(-50%);
    background-color: rgba(0, 0, 0, 0.5);
    color: white;
    padding: 10px;
    cursor: pointer;
    z-index: 100;
}

.scroll-left {
    left: 0;
}

.scroll-right {
    right: 0;
}

/* Hover effect for arrows */
.scroll-left:hover, .scroll-right:hover {
    background-color: rgba(0, 0, 0, 0.7);
}


       
        footer {
            background-color: #343a40; /* Warna background footer */
            color: white; /* Warna teks */
            padding: 40px 0;
        }
        .social-icons a {
            color: white; /* Warna ikon sosial media */
            font-size: 20px;
            margin: 0 10px;
        }
        .social-icons a:hover {
            color: #0d6efd; /* Warna saat ikon di-hover */
        }
    </style>
</head>
<body>

<nav class="navbar navbar-expand-lg navbar-light">
    <div class="container ">
        <!-- Logo atau Brand di kiri -->
        <a class="navbar-brand text-white" href="#"><H2>Freelancer</H2></a>

        <!-- Tombol Toggle untuk mobile view -->
        <button class="navbar-toggler" type="button" data-toggle="collapse" data-target="#navbarNav" aria-controls="navbarNav" aria-expanded="false" aria-label="Toggle navigation">
            <span class="navbar-toggler-icon"></span>
        </button>

        <!-- Konten Navbar -->
        <div class="collapse navbar-collapse justify-content-center" id="navbarNav">
            <ul class="navbar-nav ">
                <li class="nav-item">
                    <a class="nav-link text-white" href="index.php">Home</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link text-white" href="about.php">About</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link text-white" href="service.php">Services</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link text-white" href="#">Contact</a>
                </li>
            </ul>
        </div>
        <?php if (isset($_SESSION['user_logged_in']) && $_SESSION['user_logged_in'] == true): ?>
            <!-- Menampilkan icon profil -->
            <a href="profil/src/html/index.php" class="btn d-flex align-items-center justify-content-between">
            <i class="fas fa-user-circle fa-2x" style="color: white;"></i> <!-- Icon Profile dari FontAwesome -->
            </a>
            <span class="text-white"><?= $_SESSION["username"]; ?></span>
            <?php else: ?>
         <!-- Tombol Login di Kanan -->
         <div class="ml-auto">
            <a href="sign-up.php" class="btn btn-success">Login</a>
        </div>
        <?php endif; ?>
    </div>
    </div>
</nav>

<div class="branda d-flex justify-content-center align-items-center" >   
        <div class="row w-100">
            <div class="col-12 text-center">
                <h1 class="text-white">Temukan Layanan Terbaik Disini</h1>
                <div class="container" style="margin-top: 2rem;">
                    <form class="d-flex justify-content-center">
                        <input class="form-control me-2 col-4" type="search" placeholder="Search" aria-label="Search">
                        <button class="btn btn-outline-light" type="submit">Search</button>
                    </form>
                </div>
            </div>
        </div> 
    </div>

    <!-- Card -->
    <div class="container py-5 position-relative">
    <h3>Graphic & Design</h3>

    <!-- Left arrow -->
    <div class="scroll-left">
        <i class="fas fa-chevron-left"></i>
    </div>

    <!-- Right arrow -->
    <div class="scroll-right">
        <i class="fas fa-chevron-right"></i>
    </div>

    <!-- Container for horizontal scroll -->
    <div class="row flex-nowrap  scroll-container">
        <!-- Card 1 -->
        <?php foreach ($desain as $row): ?>
        <div class="col-md-4 mb-4">
            <div class="card position-relative">
                <a href="service-detail.php?id=<?= $row ['id_service']?>">
                <span class="featured">Featured</span>
                <img src="profil/src/html/img/<?= $row["gambar"] ?>" class="card-img-top" alt="">
                </a>
                <div class="card-body">
                <a href="service-detail.php?id=<?= $row ['id_service']?>" style="color: black;">
                <h5 class="card-title"><?= $row["judul"]; ?></h5>
                </a>
                <p class="card-text" ><?= $row["deskripsi"]; ?></p>   
                    <div class="d-flex justify-content-between">
                        <span class="text-warning"><i class="fas fa-star"></i> 4.3 (1)</span>
                        <span><?= $row["kategori"]; ?></span>
                    </div>
                    <div class="d-flex justify-content-between mt-2">
                        <span class="card-price">Rp<?=$row["biaya"] ?></span>
                        <span class="card-time"><i class="fas fa-clock"></i> 3 days</span>
                    </div>
                </div>
                <div class="favorite">
                    <i class="far fa-heart"></i>
                </div>
            </div>
        </div>

        <?php endforeach; ?>

        <!-- Tambahkan lebih banyak kartu di sini jika diperlukan -->
    </div>
</div>
    <div class="container py-5 position-relative">
    <h3>Programming</h3>

    <!-- Left arrow -->
    <div class="scroll-left">
        <i class="fas fa-chevron-left"></i>
    </div>

    <!-- Right arrow -->
    <div class="scroll-right">
        <i class="fas fa-chevron-right"></i>
    </div>

    <!-- Container for horizontal scroll -->
    <div class="row flex-nowrap  scroll-container">
        <!-- Card 1 -->
        <?php foreach ($programming as $row): ?>
        <div class="col-md-4 mb-4">
            <div class="card position-relative">
                <a href="service-detail.php?id=<?= $row ['id_service']?>">
                <span class="featured">Featured</span>
                <img src="profil/src/html/img/<?= $row["gambar"] ?>" class="card-img-top" alt="">
                </a>
                <div class="card-body">
                <a href="service-detail.php?id=<?= $row ['id_service']?>" style="color: black;">
                <h5 class="card-title"><?= $row["judul"]; ?></h5>
                </a>
                <p class="card-text" ><?= $row["deskripsi"]; ?></p>   
                    <div class="d-flex justify-content-between">
                        <span class="text-warning"><i class="fas fa-star"></i> 4.3 (1)</span>
                        <span><?= $row["kategori"]; ?></span>
                    </div>
                    <div class="d-flex justify-content-between mt-2">
                        <span class="card-price">Rp<?=$row["biaya"] ?></span>
                        <span class="card-time"><i class="fas fa-clock"></i> 3 days</span>
                    </div>
                </div>
                <div class="favorite">
                    <i class="far fa-heart"></i>
                </div>
            </div>
        </div>

        <?php endforeach; ?>

        <!-- Tambahkan lebih banyak kartu di sini jika diperlukan -->
    </div>
</div>

    
 <!-- Footer -->
 <footer class="bg-dark text-white py-4">
    <div class="container">
        <div class="row">
            <!-- Section 1: About -->
            <div class="col-12 col-md-4 mb-3">
                <h5>About Us</h5>
                <p>We are a team of designers and developers creating beautiful websites and apps for our clients.</p>
            </div>
            
            <!-- Section 2: Quick Links -->
            <div class="col-12 col-md-4 mb-3">
                <h5>Quick Links</h5>
                <ul class="list-unstyled">
                    <li><a href="#" class="text-white">Home</a></li>
                    <li><a href="#" class="text-white">Services</a></li>
                    <li><a href="#" class="text-white">Contact</a></li>
                    <li><a href="#" class="text-white">About Us</a></li>
                </ul>
            </div>

            <!-- Section 3: Social Media -->
            <div class="col-12 col-md-4 mb-3">
                <h5>Follow Us</h5>
                <div class="social-icons">
                    <a href="#"><i class="fab fa-facebook"></i></a>
                    <a href="#"><i class="fab fa-twitter"></i></a>
                    <a href="#"><i class="fab fa-instagram"></i></a>
                    <a href="#"><i class="fab fa-linkedin"></i></a>
                </div>
            </div>
        </div>

        <hr class="my-4">

        <div class="row">
            <div class="col text-center">
                <p class="mb-0">&copy; 2024 Your Company. All Rights Reserved.</p>
            </div>
        </div>
    </div>
</footer>
<!-- Font Awesome for social icons -->
<script src="https://kit.fontawesome.com/a076d05399.js" crossorigin="anonymous"></script>
    <!-- Bootstrap JS and dependencies -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha1/dist/js/bootstrap.bundle.min.js"></script>
    <!-- Bootstrap JS and dependencies (Popper.js and jQuery) -->
    <script src="https://code.jquery.com/jquery-3.5.1.slim.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/@popperjs/core@2.9.3/dist/umd/popper.min.js"></script>
    <script src="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/js/bootstrap.min.js"></script>
    <script>
        // JavaScript to handle scroll behavior
const scrollContainer = document.querySelector('.scroll-container');
const scrollLeft = document.querySelector('.scroll-left');
const scrollRight = document.querySelector('.scroll-right');

// Scroll to the left
scrollLeft.addEventListener('click', () => {
    scrollContainer.scrollBy({
        left: -300, // Adjust the value for scrolling distance
        behavior: 'smooth'
    });
});

// Scroll to the right
scrollRight.addEventListener('click', () => {
    scrollContainer.scrollBy({
        left: 300, // Adjust the value for scrolling distance
        behavior: 'smooth'
    });
});

    </script>

</body>
</html>
