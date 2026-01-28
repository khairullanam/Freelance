<?php
require 'function.php'; // Memastikan koneksi ke database sudah ada
session_start(); // Memulai session

if (isset($_POST["login"])) {
    $username = trim($_POST["username"]);
    $password = trim($_POST["password"]);

    // Query untuk mengambil user berdasarkan username
    $result = mysqli_query($conn, "SELECT * FROM user WHERE username = '$username'");

    if (!$result) {
        die("Query Error: " . mysqli_error($conn)); // Cek kesalahan query
    }

    // Cek username
    if (mysqli_num_rows($result) === 1) {
        // Cek password
        $row = mysqli_fetch_assoc($result);
        if (password_verify($password, $row["password"])) {
            // Simpan data ke session jika login berhasil
            $_SESSION['user_logged_in'] = true;
            $_SESSION['username'] = $row['username'];
            $_SESSION['id_user'] = $row['id_user'];
            header("Location: index.php");
            exit;
        } else {
            $error = "Password salah"; // Tambahkan pesan error
        }
    } else {
        $error = "Username tidak ditemukan"; // Tambahkan pesan error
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
        <div class="col-md-6 d-none d-md-block">
            <img src="img/sign.jpg" alt="Person working" class="img-fluid rounded-start">
        </div>
        <div class="col-md-6">
            <div class="p-5">
                <h1 class="mb-3">Sign in</h1>
                <p>or don’t have an account? <a href="#">Sign up</a></p>
                
                <?php if (isset($error)): ?>
                    <div class="alert alert-danger"><?php echo $error; ?></div>
                <?php endif; ?>

                <form action="" method="post">
                    <div class="mb-3">
                        <label for="username" class="form-label">Username</label>
                        <input type="text" class="form-control" id="username" name="username" required>
                    </div>
                    <div class="mb-3">
                        <label for="password" class="form-label">Password</label>
                        <input type="password" class="form-control" id="password" name="password" required>
                    </div>
                    <button type="submit" class="btn btn-primary w-100" name="login">Sign in</button>
                </form>
            </div>
        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha1/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
