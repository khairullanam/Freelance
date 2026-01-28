<?php
session_start();
require '../../../function.php'; // Memastikan koneksi ke database sudah ada

$id_user = $_SESSION['id_user'];
$query = query("SELECT * FROM service WHERE id_user = $id_user");
$sql = query("SELECT 
            project.id_project,
            user.username,
            service.judul AS service_judul,
            project.judul_pesanan,
            project.deskripsi_pesanan,
            user.email
            
        FROM 
            project
        JOIN 
            user ON project.id_user = user.id_user
        JOIN 
            service ON project.id_service = service.id_service
            where service.id_user = $id_user ;"
) ;

?>
<!doctype html>
<html lang="en">

<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Freelancer</title>
  <link rel="shortcut icon" type="image/png" href="../assets/images/logos/favicon.png" />
  <link rel="stylesheet" href="../assets/css/styles.min.css" />
  <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css" rel="stylesheet">

  <style>
    .card img {
            height: 200px;
            object-fit: cover;
        }
  </style>
</head>

<body>
  <!--  Body Wrapper -->
  <div class="page-wrapper" id="main-wrapper" data-layout="vertical" data-navbarbg="skin6" data-sidebartype="full"
    data-sidebar-position="fixed" data-header-position="fixed">
    <!-- Sidebar Start -->
    <aside class="left-sidebar">
      <!-- Sidebar scroll-->
      <div>
        <div class="brand-logo d-flex align-items-center justify-content-center">
          <a href="index.html" class="navbar-brand">
            <h2 class="text-center fw-bolder">Freelancer</h2>
          </a>
          <div class="close-btn d-xl-none d-block sidebartoggler cursor-pointer" id="sidebarCollapse">
            <i class="ti ti-x fs-8"></i>
          </div>
        </div>
        <!-- Sidebar navigation-->
        <nav class="sidebar-nav scroll-sidebar" data-simplebar="">
          <ul id="sidebarnav">
            <li class="nav-small-cap">
              <i class="ti ti-dots nav-small-cap-icon fs-4"></i>
              <span class="hide-menu">Home</span>
            </li>
            <li class="sidebar-item">
              <a class="sidebar-link" href="index.php" aria-expanded="false">
                <span>
                  <i class="ti ti-layout-dashboard"></i>
                </span>
                <span class="hide-menu">Dashboard</span>
              </a>
            </li>
            <li class="sidebar-item">
              <a class="sidebar-link" href="profil.php" aria-expanded="false">
                <span>
                  <i class="ti ti-user-circle"></i>
                </span>
                <span class="hide-menu">Profile</span>
              </a>
            </li>
            
            <li class="sidebar-item">
              <a class="sidebar-link" href="service-a.php" aria-expanded="false">
                <span>
                  <i class="ti ti-article"></i>
                </span>
                <span class="hide-menu">Service</span>
              </a>
            </li>
            <li class="sidebar-item">
              <a class="sidebar-link" href="project.php" aria-expanded="false">
                <span>
                  <i class="ti ti-alert-circle"></i>
                </span>
                <span class="hide-menu">Project</span>
              </a>
            </li>
            <li class="sidebar-item">
              <a class="sidebar-link" href="logout.php" aria-expanded="false">
                <span>
                  <i class="ti ti-login"></i>
                </span>
                <span class="hide-menu">Logout</span>
              </a>
            </li>
            
          </ul>
          
        </nav>
        <!-- End Sidebar navigation -->
      </div>
      <!-- End Sidebar scroll-->
    </aside>
    <!--  Sidebar End -->
    <!--  Main wrapper -->
    <div class="body-wrapper">
      <!--  Header Start -->
      <header class="app-header">
        <nav class="navbar navbar-expand-lg navbar-light">
          <ul class="navbar-nav">
            <li class="nav-item d-block d-xl-none">
              <a class="nav-link sidebartoggler nav-icon-hover" id="headerCollapse" href="javascript:void(0)">
                <i class="ti ti-menu-2"></i>
              </a>
            </li>
            <li class="nav-item">
              <a class="nav-link nav-icon-hover" href="javascript:void(0)">
                <i class="ti ti-bell-ringing"></i>
                <div class="notification bg-primary rounded-circle"></div>
              </a>
            </li>
          </ul>
          <?php if (isset($_SESSION['user_logged_in']) && $_SESSION['user_logged_in'] == true): ?>
            <!-- Menampilkan icon profil -->
             <div class="navbar-collapse justify-content-end px-0" id="navbarNav">
            <a href="profil/src/html/index.php" class="btn d-flex align-items-center justify-content-between">
            <i class="fas fa-user-circle fa-2x" style="color: black;"></i> <!-- Icon Profile dari FontAwesome -->
            </a>
            <span class=""><?= $_SESSION["username"]; ?></span>
            
        </div>
        <?php endif; ?>
        </nav>
      </header>
      <!--  Header End -->
            
      <div class="container-fluid" style="background-color: #eee;">

<!-- Page Heading -->
<h1 class="h3 mb-2 text-gray-800">Data Project </h1>
<p class="mb-4"></p>
<div class="card shadow mb-4">

    
    <div class="card-body">
        <div class="table-responsive">
            <table class="table table-bordered" id="dataTable" width="100%" cellspacing="0">
                <thead>
                    <tr>
                    <th>NO</th>
                        <th>Nama Pemesan</th>
                        <th>Service</th>
                        <th>Judul Pesanan</th>
                        <th>deskripsi Pesanan</th>
                        <th>Email</th>
                        <th>Status</th>
                    </tr>
                </thead>
                
                <tbody>
                <?php $no = 1; ?>
                <?php foreach ($sql as $row):?>
                        <tr>
                            <td><?= $no; ?></td> 
                            <td><?= $row['username']; ?></td>
                            <td><?= $row['service_judul']; ?></td>
                            <td><?= $row['judul_pesanan']; ?></td>
                            <td><?= $row['deskripsi_pesanan']; ?></td>
                            <td><?= $row['email']; ?></td>
                            <td>Selesai</td>
                        </tr>
                <?php $no++; ?>
                <?php endforeach; ?>
                </tbody>
                
            </table>
        </div>
    </div>
</div>
</div>
  </div>
  <script src="../assets/libs/jquery/dist/jquery.min.js"></script>
  <script src="../assets/libs/bootstrap/dist/js/bootstrap.bundle.min.js"></script>
  <script src="../assets/js/sidebarmenu.js"></script>
  <script src="../assets/js/app.min.js"></script>
  <script src="../assets/libs/apexcharts/dist/apexcharts.min.js"></script>
  <script src="../assets/libs/simplebar/dist/simplebar.js"></script>
  <script src="../assets/js/dashboard.js"></script>
</body>

</html>