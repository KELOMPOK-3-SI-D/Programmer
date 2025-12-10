 <?php
session_start();

// Periksa apakah pengguna sudah login
if (!isset($_SESSION['id_user'])) {
    header("Location: login.php");
    exit;
}

// Koneksi ke database
$conn = new mysqli("localhost", "root", "", "resep_db");
if ($conn->connect_error) {
    die("Koneksi gagal: " . $conn->connect_error);
}

// Proses saat form 
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $title = $_POST['title'];
    $region = $_POST['region'];
    $created_by = $_SESSION['id_user'];

    // Masukkan data ke tabel requests
    $stmt = $conn->prepare("INSERT INTO requests (title, region, created_by) VALUES (?, ?, ?)") ;
    $stmt->bind_param("ssi", $title, $region, $created_by);

    if ($stmt->execute()) {
        $_SESSION['success_message'] = "Request berhasil ditambahkan!"; 
    } else {
        $_SESSION['error_message'] = "Terjadi kesalahan: " . $stmt->error;
    }

    $stmt->close();
    $conn->close();
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tambah Request Resep</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
    body {
            background-image: url('cat.jpeg');
            background-size: cover;
            background-position: center;
            background-repeat: no-repeat;
        }

    </style>
</head>
<body style="background-image: url('bgmknn.jpeg');">
    <div class="container d-flex justify-content-center align-items-center vh-100">
<div class="container d-flex justify-content-center align-items-center vh-100">
    <div class="card shadow-sm p-4" style="width: 100%; max-width: 400px; background-color: rgba(102, 51, 0, 0.8); color: white;">
        <!-- Layout Flexbox di dalam Card -->
        <div class="d-flex flex-column flex-md-row align-items-center">
    <div class="container mt-1" style="text-align: center;">
        <h2>Request Resep</h2>
        <?php 
        if (isset($_SESSION['success_message'])) { 
            echo '<div class="alert alert-success">' . $_SESSION['success_message'] . '</div>'; 
            unset($_SESSION['success_message']); } 

        if (isset($_SESSION['error_message'])) { 
            echo '<div class="alert alert-danger">' . $_SESSION['error_message'] . '</div>'; 
            unset($_SESSION['error_message']); } 
        ?>
        <form method="POST">
            <div class="mb-3">
                <label for="title" class="form-label">Nama Resep</label>
                <input type="text" class="form-control" id="title" name="title" placeholder="Masukkan Nama Resep" required >
            </div>
            <div class="mb-3">
                <label for="region" class="form-label">Asal Daerah</label>
                <input type="text" class="form-control" id="region" name="region" placeholder="Masukkan Asal Daerah" required >
            </div>

            <button type="submit" class="btn btn-primary" style="background-color: #669900 ; border: 2px solid black;">Tambah Request</button>
        </form>
    </div>
            </div>
        </div>
    </div>
</div>
</body>
</html>