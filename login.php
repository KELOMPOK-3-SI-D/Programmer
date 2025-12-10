<?php
// Mulai session untuk login
session_start();

// Koneksi ke database
$conn = new mysqli("localhost", "root", "", "resep_db");
if ($conn->connect_error) {
    die("Koneksi gagal: " . $conn->connect_error);
}

// Variabel untuk pesan error
$error_message = "";

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = $_POST['username'];
    $password = $_POST['password'];

    // Validasi input
    if (!empty($username) && !empty($password)) {
        // Ambil data user berdasarkan username
        $sql = "SELECT * FROM users WHERE username = ?";
        $stmt = $conn->prepare($sql);
        $stmt->bind_param("s", $username);
        $stmt->execute();
        $result = $stmt->get_result();

        if ($result->num_rows > 0) {
            $user = $result->fetch_assoc();
            // Verifikasi password
            if (password_verify($password, $user['password'])) {
                // Set session
                $_SESSION['id_user'] = $user['id_user'];
                $_SESSION['username'] = $user['username'];

                // Redirect ke beranda
                header("Location: index.php");
                exit();
            } else {
                $error_message = "Password salah.";
            }
        } else {
            $error_message = "Username tidak ditemukan.";
        }
    } else {
        $error_message = "Semua kolom harus diisi.";
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">

    <style>
        body {
            background-image: url('cat.jpeg');
            background-size: cover;
            background-position: center;
            background-repeat: no-repeat;

        }

.custom-layout {
    display: flex;
    gap: 20px;
    align-items: center;
}
.login-form {
    flex: 1;
    background-color: rgba(255, 255, 255, 0.0);
}
.image-section img {
    max-height: 300px;
    width: auto;
    border-radius: 10px;
}
    </style>
</head>
<body style="background-image: url('bgmknn.jpeg');">
    <div class="container d-flex justify-content-center align-items-center vh-100">
<div class="container d-flex justify-content-center align-items-center vh-100">
    <div class="card shadow-sm p-4" style="width: 100%; max-width: 400px; background-color: rgba(102, 51, 0, 0.8); color: white;">
        <!-- Layout Flexbox di dalam Card -->
        <div class="d-flex flex-column flex-md-row align-items-center">
            <!-- Form -->
            <div class="flex-fill me-md-3">
                <h3 class="text-center mb-4">Login</h3>
                <?php if (!empty($error_message)): ?>
                    <div class="alert alert-danger" role="alert">
                        <?php echo $error_message; ?>
                    </div>
                <?php endif; ?>
                <form method="POST" action="">
                    <div class="mb-3">
                        <label for="username" class="form-label">Username</label>
                        <input type="text" class="form-control" id="username" name="username" placeholder="Masukkan username" required>
                    </div>
                    <div class="mb-3">
                        <label for="password" class="form-label">Password</label>
                        <input type="password" class="form-control" id="password" name="password" placeholder="Masukkan password" required>
                    </div>
                    <button type="submit" class="btn btn-primary w-100" style="background-color: #669900; border: 2px solid black;">Login</button>
                </form>
                <div class="text-center mt-3">
                    <p>Belum punya akun? <a href="register.php" style="color: #ffb566;">Daftar di sini</a></p>
                </div>
            </div>

            <!-- Gambar -->
<!--             <div class="flex-shrink-0">
                <img src="cat.jpeg" alt="Kategori Minuman" class="img-fluid rounded" style="max-width: 200px;">
            </div> -->
        </div>
    </div>
</div>

            
    </div>

    

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>