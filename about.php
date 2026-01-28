<?php
session_start();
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
    background-image: url('img/img-about-us.jpg');
    background-repeat: no-repeat;
    background-size: cover;
    background-position: center;
    position: relative;
        }
        
        .team-member {
            text-align: center;
            margin-bottom: 30px;
        }
        .team-member img {
            width: 250px;
            height: 250px;
            object-fit: cover;
            border-radius: 50%;
        }
        .team-member h5 {
            margin-top: 15px;
        }
        .team-member p {
            color: grey;
        }
        .social-icon a {
            color: #333;
            margin: 0 10px;
        }
        .social-icon a:hover {
            color: #007bff;
        }

        .accordion-item{
            margin-bottom: 2rem;
        }

         /* Mengubah warna tombol saat accordion dibuka */
         .accordion-button:not(.collapsed) {
            background-color: #198754;
            color: white;
        }
        
        /* Mengubah border menjadi hijau saat dibuka */
        .accordion-button:focus {
            box-shadow: none;
            border-color: #198754;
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
                <h1 class="text-white">Kami Membantu Orang</h1>
                <h1 class="text-white">Membangun Bisnis</h1>
                <p class="text-white">Industri percetakan dan penataan huruf. </p>
            </div>
        </div> 
    </div>

    <div class="container">
        <div class="row justify-content-center">
            <div class="col-12 col-md-8 col-lg-6 text-center mt-5">
                <h5>About Company</h5>
                <h2>Sekarang mari kita kembangkan milikmu</h2>
                <p>Kami memberdayakan orang-orang di seluruh dunia untuk mewujudkan impian pekerjaan mereka dengan membangun bisnis dari bawah ke atas dan menjadi mandiri secara finansial dan profesional.</p>
            </div>
        </div>
    </div>

    <section class="container my-5">
        <h2 class="text-center">Mari kita lihat lebih dekat</h2>
        <p class="text-center">Inilah tim kami, banyak orang yang tersenyum dan bahagia <br> yang bekerja keras untuk memberdayakan tim Anda.</p>
        
        <div class="row justify-content-center mt-5">
            <!-- Team Member 1 -->
            <div class="col-md-3 col-sm-6 team-member">
                <img src="img/freelnce-1.jpg" alt="Alexander Hipp">
                <h5>Alexander Hipp</h5>
                <p>Pendiri Bersama</p>
                <div class="social-icon">
                    <a href="#"><i class="fab fa-facebook"></i></a>
                    <a href="#"><i class="fab fa-twitter"></i></a>
                    <a href="#"><i class="fab fa-instagram"></i></a>
                    <a href="#"><i class="fab fa-youtube"></i></a>
                </div>
            </div>

            <!-- Team Member 2 -->
            <div class="col-md-3 col-sm-6 team-member">
                <img src="img/freelnce-2.jpg" alt="Selena Gomez">
                <h5>Selena Gomez</h5>
                <p>Direktur Utama</p>
                <div class="social-icon">
                    <a href="#"><i class="fab fa-facebook"></i></a>
                    <a href="#"><i class="fab fa-twitter"></i></a>
                    <a href="#"><i class="fab fa-instagram"></i></a>
                    <a href="#"><i class="fab fa-youtube"></i></a>
                </div>
            </div>

            <!-- Team Member 3 -->
            <div class="col-md-3 col-sm-6 team-member">
                <img src="img/freelnce-3.jpg" alt="Navigasi Trans">
                <h5>Navigasi Trans</h5>
                <p>Desainer UX/UI</p>
                <div class="social-icon">
                    <a href="#"><i class="fab fa-facebook"></i></a>
                    <a href="#"><i class="fab fa-twitter"></i></a>
                    <a href="#"><i class="fab fa-instagram"></i></a>
                    <a href="#"><i class="fab fa-youtube"></i></a>
                </div>
            </div>

            <!-- Team Member 4 -->
            <div class="col-md-3 col-sm-6 team-member">
                <img src="img/freelnce-5.jpg" alt="Anna James">
                <h5>Anna James</h5>
                <p>Pendiri Bersama</p>
                <div class="social-icon">
                    <a href="#"><i class="fab fa-facebook"></i></a>
                    <a href="#"><i class="fab fa-twitter"></i></a>
                    <a href="#"><i class="fab fa-instagram"></i></a>
                    <a href="#"><i class="fab fa-youtube"></i></a>
                </div>
            </div>
        </div>
    </section>

    <div class="container py-5">
    <div class="row justify-content-center">
        <div class="col-12 col-md-10 col-lg-8">
            <h2 class="text-center pb-2">Kami Disini Untuk Membantu</h2>
            <p class="text-center">Pertanyaan yang sering diajukan</p>
            <div class="accordion accordion-flush" id="accordionFlushExample">
                <div class="accordion-item">
                    <h2 class="accordion-header" id="flush-headingOne">
                        <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#flush-collapseOne" aria-expanded="false" aria-controls="flush-collapseOne">
                            <h6>Bagaimana dan Kapan Freelancer Dimulai?</h6>
                        </button>
                    </h2>
                    <div id="flush-collapseOne" class="accordion-collapse collapse" aria-labelledby="flush-headingOne" data-bs-parent="#accordionFlushExample">
                        <div class="accordion-body">Freelancer dibuat pada saat saya (Khairul Anam) mendapatkan tugas membuat website pada mata kuliah Pengembangan Web.</div>
                    </div>
                </div>
                <div class="accordion-item">
                    <h2 class="accordion-header" id="flush-headingTwo">
                        <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#flush-collapseTwo" aria-expanded="false" aria-controls="flush-collapseTwo">
                            <h6>Apa yang membedakan Freelancer dengan yang lain?</h6>
                        </button>
                    </h2>
                    <div id="flush-collapseTwo" class="accordion-collapse collapse" aria-labelledby="flush-headingTwo" data-bs-parent="#accordionFlushExample">
                        <div class="accordion-body">Lorem ipsum dolor sit amet consectetur adipisicing elit. Necessitatibus quia voluptates rerum cupiditate ad iste magnam reiciendis! Labore eaque reprehenderit necessitatibus quis repellendus, blanditiis vel cumque et saepe, nam nemo!</div>
                    </div>
                </div>
                <div class="accordion-item">
                    <h2 class="accordion-header" id="flush-headingThree">
                        <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#flush-collapseThree" aria-expanded="false" aria-controls="flush-collapseThree">
                            <h6>Jenis Pekerjaan Apa saja yang ada Disini?</h6>
                        </button>
                    </h2>
                    <div id="flush-collapseThree" class="accordion-collapse collapse" aria-labelledby="flush-headingThree" data-bs-parent="#accordionFlushExample">
                        <div class="accordion-body">Lorem, ipsum dolor sit amet consectetur adipisicing elit. Fugiat repudiandae reprehenderit autem tenetur blanditiis ea animi facilis assumenda? Voluptatum, id necessitatibus similique repellendus quaerat aliquam ex architecto nulla fugit nam?</div>
                    </div>
                </div>
            </div>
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
