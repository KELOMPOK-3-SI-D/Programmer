<?php
// Mulai session
session_start();

// Koneksi ke database
$conn = new mysqli("localhost", "root", "", "resep_db");

// Cek koneksi
if ($conn->connect_error) {
    die("Koneksi gagal: " . $conn->connect_error);
}

// Ambil data resep dengan kategori "cemilan"
$sql = "SELECT id_recipe, title, description, gambar FROM recipes WHERE category = 'cemilan'";
$result = $conn->query($sql);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Resep cemilan</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">

    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@4.6.2/dist/css/bootstrap.min.css">
  <script src="https://cdn.jsdelivr.net/npm/jquery@3.7.1/dist/jquery.slim.min.js"></script>
  <script src="https://cdn.jsdelivr.net/npm/popper.js@1.16.1/dist/umd/popper.min.js"></script>
  <script src="https://cdn.jsdelivr.net/npm/bootstrap@4.6.2/dist/js/bootstrap.bundle.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
  <script>
function toggleFavorite(id_recipe) {
    let btn = document.querySelector(".fav-btn-" + id_recipe);

    fetch("favorite_action.php?id=" + id_recipe, {
        method: "POST"
    })
    .then(response => response.text())
    .then(result => {
        if (result === "ADDED") {
            btn.innerHTML = "💔";
            btn.classList.add("active");
        } 
        else if (result === "REMOVED") {
            btn.innerHTML = "❤️";
            btn.classList.remove("active");
        }
        else if (result === "NOT_LOGGED_IN") {
            alert("Silakan login dulu!");
            window.location.href = "login.php";
        }
    });
}
</script>


    <style>
        .card-img-top {
    width: 100%;
    height: 350px;
    object-fit: cover; /* Potong gambar agar pas tanpa distorsi */
}
    .card-body{
        height: 150px;
    }
    </style>
</head>



<body style="font-family: Courier New, monospace;">

<?php include "navbar.php"; ?>


    <!-- Header -->
    <div class="container mt-4">
        <h1 class="text-center" style="font-family: copperplate, fantasy;">Resep cemilan</h1>
        <p class="text-center">Kumpulan resep cemilan yang menarik!</p>
    </div>

    <!-- Daftar Resep cemilan -->
    <div class="container mt-5">
        <div class="row">
            <?php if ($result->num_rows > 0): ?>
                <?php while ($row = $result->fetch_assoc()): ?>
                    <div class="col-md-4 mb-4">
                        <div class="card shadow-sm">
                            <img src="uploads/<?php echo $row['gambar']; ?>" class="card-img-top" alt="Gambar Resep">
                            <div class="card-body">
                                <h5 class="card-title"><?php echo htmlspecialchars($row['title']); ?></h5>
                                <p class="card-text"><?php echo htmlspecialchars($row['description']); ?></p>
                                <a href="recipe_detail.php?id=<?php echo $row['id_recipe']; ?>" class="btn btn-primary bg-dark btn-dark">Lihat Detail</a>
                                <?php
// Cek apakah sudah favorit
$id_user = $_SESSION['id_user'] ?? 0;
$id_recipe = $row['id_recipe'];

$isFav = false;
if ($id_user) {
    $cekFav = $conn->query("SELECT * FROM favorites WHERE id_user='$id_user' AND id_recipe='$id_recipe'");
    $isFav = $cekFav->num_rows > 0;
}
?>

<?php 
$isFav = isset($isFav) ? $isFav : false; 
?>

<button 
    class="btn btn-sm fav-btn-<?php echo $row['id_recipe']; ?>" 
    onclick="toggleFavorite(<?php echo $row['id_recipe']; ?>)"
    style="border:1px solid red; background:white;"
>
    <?php echo $isFav ? "💔" : "❤️"; ?>
</button>
                            </div>
                        </div>
                    </div>
                <?php endwhile; ?>
            <?php else: ?>
                <p class="text-center">Belum ada resep cemilan yang tersedia.</p>
            <?php endif; ?>
        </div>
    </div>

    <!-- Footer -->
    <footer class="bg-light text-center py-4 mt-5">
        <p>&copy; 2024 ResepNusantara. Semua Hak Dilindungi.</p>
    </footer>

    <!-- Bootstrap JS -->
    <!-- <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script> -->
</body>
</html>

<?php
$conn->close();
?>