<?php
session_start();
include 'function.php';

if (isset($_POST['submit'])) {
    // Proses registrasi
    if (registrasi($_POST) > 0) {
        // Ambil data pengguna setelah registrasi berhasil
        $username = $_POST['username']; // Berdasarkan data yang di-input
        $userData = getUserData($username); // Fungsi untuk mengambil data user berdasarkan username

        // Simpan data ke session
        $_SESSION['user_logged_in'] = true;
        $_SESSION['username'] = $userData['username']; // Simpan username
        $_SESSION['id_user'] = $userData['id_user']; // Simpan user ID

        // Redirect ke halaman lain (misal dashboard)
        echo "<script>
                alert('Registrasi berhasil, Anda sekarang login');
                window.location.href = 'index.php'; // Arahkan ke halaman lain
              </script>";
        exit;
    } else {
        echo mysqli_error($conn); // Jika registrasi gagal
    }
}

// Fungsi untuk mengambil data user dari database
function getUserData($username) {
    global $conn;
    $query = "SELECT * FROM user WHERE username = '$username'";
    $result = mysqli_query($conn, $query);
    return mysqli_fetch_assoc($result); // Ambil data user
}


?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Sign Up - Freelance Marketplace</title>
    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha1/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">
</head>
<body>

<div class="container mt-5">
    <div class="row">
        <!-- Left Side Image -->
        <div class="col-md-6 d-none d-md-block">
            <img src="img/sign.jpg" alt="Person working" class="img-fluid rounded-start">
        </div>

        <!-- Right Side Form -->
        <div class="col-md-6">
            <div class="p-5">
                <h1 class="mb-3">Sign up</h1>
                <p>or already have an account? <a href="sign-in.php">Sign in</a></p>

                <!-- Toggle Buttons -->
                <div class="btn-group w-100 mb-4" role="group">
                    <input type="radio" class="btn-check" name="role" id="freelancer" autocomplete="off" checked>
                    <label class="btn btn-outline-primary w-50" for="freelancer">Freelancer</label>

                    <input type="radio" class="btn-check" name="role" id="employer" autocomplete="off">
                    <label class="btn btn-outline-primary w-50" for="employer">Employer</label>
                </div>

                <!-- Form -->
                <form action="" method="post">
                    <div class="mb-3">
                        <label for="first-name" class="form-label">Name</label>
                        <input type="text" class="form-control" id="nama" name="nama" required>
                    </div>
                    <div class="mb-3">
                        <label for="username" class="form-label">Username</label>
                        <input type="text" class="form-control" id="username" name="username" required>
                    </div>
                    <div class="mb-3">
                        <label for="email" class="form-label">Email</label>
                        <input type="email" class="form-control" id="email" name="email" required>
                    </div>
                    <div class="mb-3">
                        <label for="password" class="form-label">Password</label>
                        <input type="password" class="form-control" id="password" name="password" required>
                    </div>
                    <div class="form-check mb-3">
                        <input type="checkbox" class="form-check-input" id="terms" required>
                        <label class="form-check-label" for="terms">
                            Accept the <a href="#">Terms and Privacy Policy</a>
                        </label>
                    </div>
                    <button type="submit" class="btn btn-primary w-100" name="submit">Sign up</button>
                </form>
            </div>
        </div>
    </div>
</div>

<!-- Bootstrap JS and Popper.js -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha1/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
