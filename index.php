<?php
// session_start();
// // $_SESSION['registrasi'] = true;  // Simpan status login
// // $_SESSION['username'] = 'nama_pengguna';  // Contoh data user yang disimpan
// require 'function.php';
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
            scroll-behavior: smooth;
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
    background-image: url('img/become-a-seller-1.webp');
    background-repeat: no-repeat;
    background-size: cover;
    background-position: center;
    position: relative;
        }
        .service-card {
            border-radius: 10px;
            box-shadow: 0 4px 8px rgba(0, 0, 0, 0.1);
            transition: transform 0.3s ease;
        }

        .service-card:hover {
            transform: scale(1.05);
        }

        .icon {
            font-size: 2.5em;
            margin-bottom: 10px;
        }

        .navigation-arrows button {
            font-size: 1.5em;
            background-color: white;
            border: 1px solid #ccc;
            border-radius: 50%;
            padding: 10px;
        }

        .navigation-arrows button:hover {
            background-color: #ccc;
        }
        ul{
            list-style-type: none;
        }
        .ul-item{
            margin-bottom: 15px;
        }
        .ul-item::before{
            content: "\f00c"; /* Unicode untuk ikon centang dari Font Awesome */
            font-family: "Font Awesome 5 Free";
            font-weight: 900; /* Untuk menyesuaikan berat ikon */
            color: green; /* Warna ikon centang */
            margin-right: 10px;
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
                    <a class="nav-link text-white" href="#">Home</a>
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
                <h1 class="text-white">Tempatnya Para Freelancer Profesional Berkumpul</h1>
                <div class="container" style="margin-top: 2rem;">
                    <form class="d-flex justify-content-center">
                        <input class="form-control me-2 col-4" type="search" placeholder="Search" aria-label="Search">
                        <button class="btn btn-outline-light" type="submit">Search</button>
                    </form>
                </div>
            </div>
        </div> 
    </div>

<!-- Popular Services Section -->
<section class="popular-services py-5 bg-light">
        <div class="container text-center">
            <h2 class="mb-3">Popular Services</h2>
            <p class="mb-5">Explore the most popular service categories</p>

            <div class="row row-cols-1 row-cols-md-3 g-4 justify-content-center">
                <!-- Service Card 1 -->
                <div class="col">
                    <div class="card service-card p-3">
                        <div class="icon"><img src="img/2.svg" alt=""></div>
                        <h3 class="h5">Graphic & Design</h3>
                        <p>3 services</p>
                    </div>
                </div>
                <!-- Service Card 2 -->
                <div class="col">
                    <div class="card service-card p-3">
                        <div class="icon"><img src="img/3.svg" alt=""></div>
                        <h3 class="h5">Programming</h3>
                        <p>4 services</p>
                    </div>
                </div>
                <!-- Service Card 3 -->
                <div class="col">
                    <div class="card service-card p-3">
                        <div class="icon"><img src="img/4.svg" alt=""></div>
                        <h3 class="h5">Marketing & Sales</h3>
                        <p>4 services</p>
                    </div>
                </div>
                <!-- Service Card 4 -->
                <div class="col">
                    <div class="card service-card p-3">
                        <div class="icon"><img src="img/Group-1.svg" alt=""></div>
                        <h3 class="h5">Photography & Editor</h3>
                        <p>5 services</p>
                    </div>
                </div>
                <!-- Service Card 5 -->
                <div class="col">
                    <div class="card service-card p-3">
                        <div class="icon"><img src="img/Group-2.svg" alt=""></div>
                        <h3 class="h5">Video & Animation</h3>
                        <p>4 services</p>
                    </div>
                </div>
                <!-- Service Card 6 -->
                <div class="col">
                    <div class="card service-card p-3">
                        <div class="icon"><img src="img/Group-3.svg" alt=""></div>
                        <h3 class="h5">Writing & Translation</h3>
                        <p>4 services</p>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <div class="container mb-5">
        <div class="row">
            <div class="col-md-6">   

                <img src="img/ilustrasi.svg" alt="Ilustrasi bekerja" class="img-fluid">
            </div>
            <div class="col-md-6" style="margin-top: 3rem;">
                <h1>Bekerja Sesuai Cara Anda</h1>
                <p>Anda punya keterampilan. Kami akan mempermudah Anda untuk mendapatkan penghasilan.</p>
                <ul>
                    <li class="ul-item">Hemat anggaran Anda</li>
                    <li class="ul-item">Pekerjaan selesai dengan cepat</li>
                    <li class="ul-item">Aman dan terjamin</li>
                    <li class="ul-item">Dukungan 24/7</li>
                </ul>
                <button class="btn btn-primary">Menjadi Penjual</button>
            </div>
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

</body>
</html>
