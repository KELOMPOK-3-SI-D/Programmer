<?php
// Mulai session untuk login
session_start();

// Koneksi ke database
$conn = new mysqli("localhost", "root", "", "resep_db");
if ($conn->connect_error) {
    die("Koneksi gagal: " . $conn->connect_error);
}

// Ambil data kategori
$sql_categories = "SELECT DISTINCT category FROM recipes";
$result_categories = $conn->query($sql_categories);

// ================== FITUR PENCARIAN ==================
if (isset($_GET['keyword']) && isset($_GET['keyword'])) {
    $keyword = "%" . $_GET['keyword'] . "%";

    $stmt = $conn->prepare("SELECT * FROM recipes
                            WHERE title LIKE ?
                            OR description LIKE ?
                            OR category LIKE ?
                            OR bahan LIKE ?
                            OR langkah LIKE ?");
    $stmt->bind_param("sssss", $keyword, $keyword, $keyword, $keyword, $keyword);
    $stmt->execute();
    $result = $stmt->get_result();
}



?>



<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>ResepNusantara</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@4.6.2/dist/css/bootstrap.min.css">
    <script src="https://cdn.jsdelivr.net/npm/jquery@3.7.1/dist/jquery.slim.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/popper.js@1.16.1/dist/umd/popper.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@4.6.2/dist/js/bootstrap.bundle.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>


  <style>
      .nav-link {
    font-size: 16px;
    margin-right: 10px;}

  </style>

</head>
<body style="font-family: Courier New, monospace; text-align: center;">

<?php include "navbar.php"; ?>

                    <!-- Banner -->
    <div class="container mt-4" style="background-image: url('bgheader.jpeg');  ; border-radius: 5px;">
        <div class="row">
            <div class="col-md-12" >
                <div class="p-5 text-white text-center rounded shadow-sm">
                    <h1>Selamat Datang di Resep Nusantara</h1>
                    <p>Temukan resep favorit Anda!</p>
                </div>
            </div>
        </div>
    </div>

    <!-- HASIL PENCARIAN -->
<div class="container mt-5">

<?php if (isset($_GET['keyword'])) { ?>

    <h3 class="mb-3">Hasil Pencarian: <?= htmlspecialchars($_GET['keyword']) ?></h3>

    <table border="1" cellpadding="8" cellspacing="0" class="table table-dark table-bordered">
        <tr>
            <th>No</th>
            <th>Judul</th>
            <th>Deskripsi</th>
            <th>Kategori</th>
        </tr>

        <?php
        $no = 1;

        if (isset($result) && $result->num_rows > 0) {
            while ($row = $result->fetch_assoc()) {
                echo "<tr>
        <td>".$no++."</td>
        <td>
            <a href='recipe_detail.php?id=".$row['id_recipe']."' style='color:white;'>
                ".$row['title']."
            </a>
        </td>
        <td>".$row['description']."</td>
        <td>".$row['category']."</td>
      </tr>";

            }
        } else {
            echo "<tr>
                    <td colspan='4' align='center'>Data tidak ditemukan</td>
                  </tr>";
        }
        ?>
    </table>
<?php } ?>

</div>


    <!-- Kategori -->
<div class="container mt-5">
        <h2 class="mb-4">Kategori Resep</h2>
        <div class="row">
            <div class="col-md-6 col-lg-3 mb-4">
                <div class="card shadow-sm">
                    <img src="food.jpeg" class="card-img-top" alt="Kategori Makanan">
                    <div class="card-body">
                        <h5 class="card-title">Makanan</h5>
                        <a href="makanan.php" class="btn btn-primary bg-dark btn-dark">Lihat</a>
                    </div>
                </div>
            </div>
            <div class="col-md-6 col-lg-3 mb-4">
                <div class="card shadow-sm">
                    <img src="drink.jpeg" class="card-img-top" alt="Kategori Minuman">
                    <div class="card-body">
                        <h5 class="card-title">Minuman</h5>
                        <a href="minuman.php" class="btn btn-primary bg-dark btn-dark">Lihat</a>
                    </div>
                </div>
            </div>
            <div class="col-md-6 col-lg-3 mb-4">
                <div class="card shadow-sm">
                    <img src="donut.jpeg" class="card-img-top" alt="Kategori Minuman">
                    <div class="card-body">
                        <h5 class="card-title">Cemilan</h5>
                        <a href="cemilan.php" class="btn btn-primary bg-dark btn-dark">Lihat</a>
                    </div>
                </div>
            </div>
            <div class="col-md-6 col-lg-3 mb-4">
                <div class="card shadow-sm">
                    <img src="Sambal Matah.jpg" class="card-img-top" alt="Kategori Minuman">
                    <div class="card-body">
                        <h5 class="card-title">Sambal</h5>
                        <a href="sambal.php" class="btn btn-primary bg-dark btn-dark">Lihat</a>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Footer -->
    <footer class="bg-light text-center py-4 mt-5">
        <p>&copy; 2024 ResepNusantara. Semua Hak Dilindungi.</p>
    </footer>
</body>
</html>

<?php
$conn->close();
?>