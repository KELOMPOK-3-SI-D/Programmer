<?php
session_start();
include "koneksi.php";

if (!isset($_SESSION['id_user'])) {
    header("Location: login.php");
    exit;
}

$user_id = $_SESSION['id_user'];

// ================== AMBIL DATA USER ==================
$userQuery = mysqli_query($conn, "SELECT * FROM users WHERE id_user='$user_id'");
$user = mysqli_fetch_assoc($userQuery);

// ================== WAKTU UNTUK UCAPAN ==================
date_default_timezone_set("Asia/Makassar");
$hour = date("H");
if ($hour >= 4 && $hour < 11) $greet = "Selamat Pagi";
else if ($hour >= 11 && $hour < 15) $greet = "Selamat Siang";
else if ($hour >= 15 && $hour < 18) $greet = "Selamat Sore";
else $greet = "Selamat Malam";

$id_user = $_SESSION['id_user'];

$favQuery = $conn->query("
    SELECT recipes.* 
    FROM favorites 
    JOIN recipes ON favorites.id_recipe = recipes.id_recipe
    WHERE favorites.id_user = '$id_user'
");


?>
<!DOCTYPE html>
<html>
<head>
    <title>Profil Saya</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css">
    <style>
        body { background:#f5f5f5; }
        .card { border-radius:10px; }
        .recipe-item:hover { background:#f1f1f1; transition:0.2s; }
    </style>
</head>
<body>

<div class="container mt-4">

    <!-- UCAPAN -->
    <div class="alert alert-dark p-4">
        <h3><?= $greet ?>, <b><?= htmlspecialchars($user['username']); ?></b> 👋</h3>
        <p>Selamat datang di halaman profilmu.</p>
    </div>

<div class="card shadow-sm border-0 mb-4" style="border-radius: 12px;">
    <div class="card-body">

        <div class="d-flex justify-content-between align-items-center">
            <div>
                <h5 class="fw-bold mb-1">
                    <span style="color:#ff4d6d;">❤️</span> Bagikan Resepmu
                </h5>
                <small class="text-muted">
                    Kamu punya resep enak? Yuk bagikan ke orang lain!
                </small>
            </div>

            <a href="add_recipe.php" class="btn btn-primary">
                Tambah Resep
            </a>
        </div>

    </div>
</div>




<!-- RESEP FAVORIT -->
<div class="card p-3 mb-4">
    <h4 class="mb-3">❤️ Resep Favorit</h4>

    <div class="row g-3">
    <?php while ($fav = $favQuery->fetch_assoc()): ?>

        <div class="col-md-4">
            <a href="re_detail.php?id=<?= $fav['id_recipe']; ?>" 
               class="text-decoration-none text-dark">

                <div class="card recipe-item shadow-sm" style="border-radius:10px;">
                    <img src="uploads/<?= $fav['gambar']; ?>" 
                         class="card-img-top" 
                         style="height:120px; object-fit:cover; border-radius:10px 10px 0 0;">
                    
                    <div class="card-body p-2">
                        <h6 class="card-title mb-1">
                            <?= htmlspecialchars($fav['title']); ?>
                        </h6>
                        <p class="text-muted small m-0">
                            <?= htmlspecialchars($fav['category']); ?>
                        </p>
                    </div>
                </div>

            </a>
        </div>

    <?php endwhile; ?>
    </div>

</div>


</div>

</body>
</html>
