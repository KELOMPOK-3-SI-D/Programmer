<?php
session_start();

// Periksa apakah admin sudah login
if (!isset($_SESSION['id_admin'])) {
    header("Location: admin_login.php");
    exit;
}

// Koneksi ke database
$conn = new mysqli("localhost", "root", "", "resep_db");
if ($conn->connect_error) {
    die("Koneksi gagal: " . $conn->connect_error);
}


// Ambil semua request dari tabel requests
$sql = "SELECT r.id_request, r.title, r.region, u.username AS requested_by, r.created_at 
        FROM requests r 
        JOIN users u ON r.created_by = u.id_user 
        ORDER BY r.created_at DESC";
$result = $conn->query($sql);
?>

<!DOCTYPE html>
<html lang="en">  
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Beranda Admin - Request Resep</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Roboto:wght@400;700&display=swap" rel="stylesheet">
    <script src="https://cdn.jsdelivr.net/npm/jquery@3.7.1/dist/jquery.slim.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/popper.js@1.16.1/dist/umd/popper.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@4.6.2/dist/js/bootstrap.bundle.min.js"></script>
    <style>
        body {
            font-family: 'Roboto', sans-serif;
            background-color: #f8f9fa;
        }
        .header {
            background-color: #669900;
            color: white;
            padding: 20px;
            text-align: center;
            border-radius: 8px;
        }
        .header h2 {
            font-size: 2rem;
        }
        .table-container {
            background-color: #fff;
            padding: 20px;
            border-radius: 8px;
            box-shadow: 0 4px 8px rgba(0, 0, 0, 0.1);
        }
        .table th, .table td {
            text-align: center;
        }
        .table th {
            background-color: #99e600;
        }
        .table-striped tbody tr:nth-child(odd) {
            background-color: #f9f9f9;
        }

        .btn {
            border: 
        }
        .btn-add-recipe {
            display: block;
            margin: 20px auto;
            padding: 10px 20px;
            background-color: #669900;
            color: white;
            font-size: 1.25rem;
            border-radius: 5px;
            text-decoration: none;
            text-align: center;
        }
        .btn-add-recipe:hover {
            background-color: #99cc00;
            transition: background-color 0.3s ease;
        }
        .alert-info {
            background-color: #d1ecf1;
            border-color: #bee5eb;
        }
        .nav-link {
            font-size: 16px;
            margin-right: 10px;
        }
    </style>
</head>

<body>
    <nav class="navbar navbar-expand-sm bg-dark navbar-dark">
      <!-- Brand -->
      <a class="navbar-brand" href="">Admin RN</a>

      <!-- Links -->
      <ul class="navbar-nav">
        <li class="nav-item">
          <a class="nav-link" href="index.php">beranda</a>
        </li>

        <!-- Dropdown -->
        <li class="nav-item dropdown">
          <a class="nav-link dropdown-toggle" href="#" id="navbardrop" data-toggle="dropdown">
            kategori
          </a>
          <div class="dropdown-menu">
            <a class="dropdown-item" href="makanan.php">makanan</a>
            <a class="dropdown-item" href="minuman.php">minuman</a>
            <a class="dropdown-item" href="cemilan.php">cemilan</a>
            <a class="dropdown-item" href="sambal.php">sambal</a>
          </div>
        </li>
      </ul>

      <ul class="navbar-nav ms-auto">
        <li class="nav-item">
          <a class="nav-link" href="admin_logout.php">Logout</a>
        </li>
    </ul>
    </nav>
<br>
    <div class="container mt-5">
        <div class="header">
            <h2>Request Resep dari Pengguna</h2>
        </div>

        <div class="table-container mt-4">
            <?php if ($result && $result->num_rows > 0): ?>
                <table class="table table-bordered table-striped">
                    <thead>
                        <tr>
                            <th>Judul Resep</th>
                            <th>Asal Daerah</th>
                            <th>Requested By</th>
                            <th>Tanggal Request</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php
                        while ($row = $result->fetch_assoc()): ?>
                            <tr>
                                <td><?= htmlspecialchars($row['title']); ?></td>
                                <td><?= htmlspecialchars($row['region']); ?></td>
                                <td><?= htmlspecialchars($row['requested_by']); ?></td>
                                <td><?= htmlspecialchars($row['created_at']); ?></td>
                               
                            </tr>
                        <?php endwhile; ?>
                    </tbody>
                </table>
            <?php else: ?>
                <div class="alert alert-info">Belum ada request resep yang masuk.</div>
            <?php endif; ?>
        </div>

        <a href="add_recipe.php" class="btn-add-recipe">Tambah Resep</a>
    </div>

 
            </div>
        </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>

</body>
</html>


<?php
$conn->close();
?>