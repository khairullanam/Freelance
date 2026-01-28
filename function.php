<?php

$conn = mysqli_connect("localhost", "root", "", "freelance");

function query($query){
    global $conn;
    $result = mysqli_query($conn,$query);
    $rows = [];
    while( $row = mysqli_fetch_assoc($result)) {
        $rows[] = $row;
    }
    return $rows;
}

function registrasi($data){
    global $conn;

    $nama = htmlspecialchars($data["nama"]);
    $username = strtolower(stripslashes($data["username"]));
    $email = htmlspecialchars($data["email"]);
    $password = mysqli_real_escape_string($conn, $data["password"]);

    // cek username sudah ada atau belum
    $result = mysqli_query($conn, "SELECT username FROM user WHERE username = '$username'");

    if(mysqli_fetch_assoc($result)){
        echo "<script>
                alert('username sudah terdaftar');
             </script>";
        return false;
    }
   
    // enkripsi password
    $password = password_hash($password, PASSWORD_DEFAULT);

    // Tambahkan user baru ke database
    mysqli_query($conn, "INSERT INTO user VALUES ('', '$nama','$username', '$email', '$password')");

    return mysqli_affected_rows($conn);
}

function tambah($data) {
    global $conn;

    if (!isset($_SESSION['id_user'])) {
        echo "User tidak terautentikasi.";
        return false;
    }

    $id_user = $_SESSION['id_user'];
    $judul = htmlspecialchars($data["judul"]);
    $deskripsi = htmlspecialchars($data["deskripsi"]);
    $biaya = htmlspecialchars($data["biaya"]);
    $kategori = html_entity_decode(htmlspecialchars($data["kategori"]));

    // Upload gambar
    $gambar = upload();
    if (!$gambar) {
        return false;
    }

    $stmt = $conn->prepare("INSERT INTO service (id_user, judul, gambar, deskripsi, biaya, kategori) VALUES (?, ?, ?, ?, ?, ?)");
    $stmt->bind_param("isssis", $id_user, $judul, $gambar, $deskripsi, $biaya, $kategori);

    if (!$stmt->execute()) {
        echo "Error: " . $stmt->error;
        return false;
    }

    $stmt->close();
    return true;
}


function upload() {
    error_reporting(E_ALL);
    ini_set('display_errors', 1);

    $namafile = $_FILES['gambar']['name'];
    $ukuranfile = $_FILES['gambar']['size'];
    $error = $_FILES['gambar']['error'];
    $tmpname = $_FILES['gambar']['tmp_name'];

    // Debugging untuk melihat informasi file yang diupload
    var_dump($_FILES); 

    if ($error === 4) {
        echo "<script>alert('Pilih gambar terlebih dahulu');</script>";
        return false;
    }

    $ekstensiGambarValid = ['jpg', 'jpeg', 'png'];
    $ekstensiGambar = strtolower(pathinfo($namafile, PATHINFO_EXTENSION));

    // Cek apakah ekstensi gambar valid
    if (!in_array($ekstensiGambar, $ekstensiGambarValid)) {
        echo "<script>alert('Yang Anda upload bukan gambar');</script>";
        return false;
    }

    // Cek ukuran gambar
    if ($ukuranfile > 10000000) {
        echo "<script>alert('Ukuran gambar terlalu besar');</script>";
        return false;
    }

    $targetDirectory = 'img/';
    
    // Cek apakah direktori img ada, jika tidak buat direktori
    if (!is_dir($targetDirectory)) {
        mkdir($targetDirectory, 0777, true);
    }

    $namafilebaru = uniqid() . '.' . $ekstensiGambar;

    // Debugging untuk memeriksa path file
    var_dump($tmpname, $targetDirectory . $namafilebaru);

    // Pindahkan file ke direktori tujuan
    if (move_uploaded_file($tmpname, $targetDirectory . $namafilebaru)) {
        echo "File berhasil dipindahkan.";
        return $namafilebaru;
    } else {
        // Tangkap error jika gagal memindahkan file
        $error = error_get_last();
        echo "<script>alert('Gagal memindahkan file: " . $error['message'] . "');</script>";
        return false;
    }
}

 function nambah($data) {
    global $conn;

    if (!isset($_SESSION['id_user'])) {
        echo "User tidak terautentikasi.";
        return false;
    }
    $id_user = $_SESSION['id_user'];
    $judul = htmlspecialchars($data["judul"]);
    $deskripsi = htmlspecialchars($data["deskripsi"]);
    $biaya = htmlspecialchars($data["biaya"]);
    $kategori = html_entity_decode(htmlspecialchars($data["kategori"]));

}
?>
