<?php

session_start();
// Koneksi ke database
$conn = new mysqli("localhost", "root", "", "resep_db");

if ($conn->connect_error) {
    die("Koneksi gagal: " . $conn->connect_error);
}

// Ambil ID resep dari URL
$id = isset($_GET['id']) ? (int) $_GET['id'] : 0;

// Query untuk mengambil detail resep berdasarkan ID
$stmt = $conn->prepare("SELECT title, description, category, bahan, langkah, gambar, created_by, created_at FROM recipes WHERE id_recipe = ?");
$stmt->bind_param("i", $id);
$stmt->execute();
$stmt->bind_result($title, $description, $category, $bahan, $langkah, $gambar, $created_by, $created_at);
$stmt->fetch();
$stmt->close();

// Tutup koneksi jika ID tidak ditemukan
if (empty($title)) {
    die("Resep tidak ditemukan.");
}

$id_recipe = $_GET['id'];
$id_user = $_SESSION['id_user'];

$favCheck = $conn->query("SELECT * FROM favorites WHERE id_user='$id_user' AND id_recipe='$id_recipe'");
$is_favorite = $favCheck->num_rows > 0;


$conn->close();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo htmlspecialchars($title); ?></title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@4.6.2/dist/css/bootstrap.min.css">
    <script src="https://cdn.jsdelivr.net/npm/jquery@3.7.1/dist/jquery.slim.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/popper.js@1.16.1/dist/umd/popper.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@4.6.2/dist/js/bootstrap.bundle.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>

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
        .detail-container {
            display: flex;
            flex-wrap: wrap;
            align-items: flex-start;
            gap: 20px;
        }
        .detail-container img {
            max-width: 100%;
            height: 400px;
            border-radius: 10px;
            box-shadow: 0 4px 8px rgba(0, 0, 0, 0.2);
        }
        .details {
            flex: 1;
            overflow-y: auto; /* Aktifkan scroll pada teks */
            max-height: 60vh; /* Sesuaikan tinggi agar scroll bekerja */
            padding-right: 10px;}
        .details h3 {
            font-size: 1.25rem;
            margin-top: 1rem;
        }
        .details p {
            font-size: 1rem;
            line-height: 1.6;
        }
    </style>
</head>
<body style="padding: 0px;" >
     <?php include "navbar.php"; ?>

    <div class="container mt-5">
        <div class="d-flex align-items-center mb-4">
    <a href="javascript:history.back()" 
       class="me-3"
       style="font-size: 24px; text-decoration:none; color:black;">
       ⬅
    </a>
    <h1 class="flex-grow-1 text-center m-0"><?php echo htmlspecialchars($title); ?></h1>

<?php 
$isFav = isset($isFav) ? $isFav : false; 
?>

<button 
    class="btn btn-sm fav-btn-<?php echo $id_recipe; ?>" 
    onclick="toggleFavorite(<?php echo $id_recipe; ?>)"
    style="border:1px solid red; background:white;"
>
    <?php echo $is_favorite ? "💔" : "❤️"; ?>
</button>


</div>

        <div class="detail-container">
            <!-- Gambar di sebelah kiri -->
            <?php if (!empty($gambar)): ?>
                <div class="image">
                    <img src="uploads/<?php echo htmlspecialchars($gambar); ?>" alt="<?php echo htmlspecialchars($title); ?>" class="img-fluid">
                </div>
            <?php endif; ?>

            <!-- Rincian di sebelah kanan -->
            <div class="details">
                <h3>Kategori:</h3>
                <p><?php echo htmlspecialchars($category); ?></p>
                <h3>Deskripsi:</h3>
                <p><?php echo htmlspecialchars($description); ?></p>
                <h3>Bahan-bahan:</h3>
                <p><?php echo htmlspecialchars($bahan); ?></p>
                <h3>Langkah:</h3>
                <p><?php echo nl2br(htmlspecialchars($langkah)); ?></p>
                <!-- <h3>Dari:</h3>
                <p><?php echo htmlspecialchars($created_by); ?></p> -->
                <h3>Dibuat Sejak:</h3>
                <p><?php echo htmlspecialchars($created_at); ?></p>
            </div>
        </div>
        <div class="text-center mt-4">
            <a href="index.php" class="btn btn-primary bg-dark btn-dark">Kembali ke Beranda</a>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>