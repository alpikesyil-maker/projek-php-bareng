<?php
  include 'index.php';

  if (isset($_POST['register'])) {
    $mail  = $_POST['email'];
    $nama  = $_POST['nama_lengkap'] ?? '';
    $pass  = $_POST['password'];
    // Ambil input konfirmasi password dari form
    $konfirmasi = $_POST['konfirmasi_password'] ?? ''; 

    if ($pass === $konfirmasi) {
        // Enkripsi password
        $hashed_pass = password_hash($pass, PASSWORD_DEFAULT);
        
        $query = "INSERT INTO dt_user (email, nama_lengkap, password) 
                  VALUES ('$mail', '$nama', '$hashed_pass')";
        
        if (mysqli_query($conn, $query)) {
            echo "<script>alert('Registrasi Berhasil!'); window.location='login.php';</script>";
        } else {
            echo "<script>alert('Registrasi gagal atau email sudah terdaftar!');</script>";
        }
    } else {
        echo "<script>alert('Konfirmasi password tidak sesuai!');</script>";
    }
  }
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Register Alfamart</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">

</head>
<body class="bg-light ">
    <div class="container mt-5">
        <div class="row justify-content-center">
            <div class="col-md-5">
                <div class="card shadow">
                    <div class="card-header bg-danger text-white text-center">
                        <h4>Registrasi</h4>
                    </div>
                    <div class="card-body">
                        <form method="POST">
                            <div class="mb-3">
                                <label>email</label>
                                <input type="text" name="nis" class="form-control" required>
                            </div>
                            <div class="mb-3">
                                <label>Nama lengkap</label>
                                <input type="text" name="nama-lengkap" class="form-control" required>
                            </div>
                            <div class="mb-3">
                                <label>password</label>
                                <input type="password" name="password" class="form-control" required>
                            </div>
                            <div class="mb-3"> 
                                <label>konfirmasi password </label>
                                <input type="passeord" name="konfirmasi_password" class="form-control" required>
                            </div><button type="submit" name="register" class="btn btn-danger w-100">Daftar sekarang</button>
                        </form>
                        <p class="text-center mt-3">sudah punya akun?<a href="login.php">login</a></p>
                    </div>
                </div>
            </div>
        </div>
    </div>
    
</body>
</html>