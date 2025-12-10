<?php
// Mulai session
session_start();

// Koneksi ke database
$conn = new mysqli("localhost", "root", "", "resep_db");
if ($conn->connect_error) {
    die("Koneksi gagal: " . $conn->connect_error);
}

// Proses jika form dikirim
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $title = trim($_POST['title']);
    $category = trim($_POST['category']);
    $description = trim($_POST['description']);
    $bahan = trim($_POST['bahan']);
    $langkah = trim($_POST['langkah']);
    $gambar = $_FILES['gambar'];
    $created_by = $_SESSION['user_id'] ?? 1; // Ganti dengan ID pengguna dari session jika ada

    // Validasi input
    if (!empty($title) && !empty($category) && !empty($description) && !empty($bahan) && !empty($langkah)) {
        // Validasi file gambar
        if ($gambar['error'] === 0) {
            $file_name = $gambar['name'];
            $file_tmp = $gambar['tmp_name'];
            $file_ext = strtolower(pathinfo($file_name, PATHINFO_EXTENSION));
            $allowed_extensions = ['jpg', 'jpeg', 'png', 'gif'];
            
            if (in_array($file_ext, $allowed_extensions)) {
                // Buat nama unik untuk gambar
                $new_file_name = uniqid('img_', true) . '.' . $file_ext;
                $upload_dir = 'uploads/';
                $upload_path = $upload_dir . $new_file_name;

                // Pindahkan file gambar ke folder tujuan
                if (move_uploaded_file($file_tmp, $upload_path)) {
                    // Simpan data ke database
                    $sql = "INSERT INTO recipes (title, category, description, bahan, langkah, gambar, created_by, created_at) VALUES (?, ?, ?, ?, ?, ?, ?, NOW())";
                    $stmt = $conn->prepare($sql);
                    $stmt->bind_param("ssssssi", $title, $category, $description, $bahan, $langkah, $new_file_name, $created_by);

                    if ($stmt->execute()) {
    // Ambil ID resep yang baru ditambahkan
    $new_id = $conn->insert_id;

    // Arahkan langsung ke halaman detail resep
    header("Location: recipe_detail.php?id=" . $new_id);
    exit();
} else {
    $error_message = "Terjadi kesalahan saat menyimpan resep. Coba lagi.";
}

                } else {
                    $error_message = "Gagal mengunggah gambar.";
                }
            } else {
                $error_message = "Format gambar tidak valid. Hanya JPG, JPEG, PNG, dan GIF yang diizinkan.";
            }
        } else {
            $error_message = "Harap unggah gambar.";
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
    <title>Tambah Resep</title>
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
<body style="background-image: url('bg.jpeg');">
    <div class="container mt-5">
        <div class="row justify-content-center" >
            <div class="col-md-8">
                <div class="card shadow-sm p-4" style="width: 100%; background-color: rgba(102, 51, 0, 0.8); color: white;">
                    <h3 class="text-center mb-4">Tambah Resep Baru</h3>
                    <?php if (!empty($success_message)): ?>
                        <div class="alert alert-success" role="alert">
                            <?php echo $success_message; ?>
                        </div>
                    <?php endif; ?>
                    <?php if (!empty($error_message)): ?>
                        <div class="alert alert-danger" role="alert">
                            <?php echo $error_message; ?>
                        </div>
                    <?php endif; ?>
                    <form method="POST" action="" enctype="multipart/form-data">
                        <div class="mb-3">
                            <label for="title" class="form-label">Judul Resep</label>
                            <input type="text" class="form-control" id="title" name="title" placeholder="Masukkan judul resep" required>
                        </div>
                        <div class="mb-3">
                            <label for="category" class="form-label">Kategori</label>
                            <select class="form-select" id="category" name="category" required>
                                <option value="">Pilih kategori</option>
                                <option value="Makanan">Makanan</option>
                                <option value="Minuman">Minuman</option>
                                <option value="Cemilan">Cemilan</option>
                                <option value="Sambal">Sambal</option>
                            </select>
                        </div>
                        <div class="mb-3">
                            <label for="description" class="form-label">Deskripsi Resep</label>
                            <textarea class="form-control" id="description" name="description" rows="3" placeholder="Masukkan deskripsi singkat resep" required></textarea>
                        </div>
                        <div class="mb-3">
                            <label for="bahan" class="form-label">Bahan-Bahan</label>
                            <textarea class="form-control" id="bahan" name="bahan" rows="4" placeholder="Daftar bahan yang diperlukan" required></textarea>
                        </div>
                        <div class="mb-3">
                            <label for="langkah" class="form-label">Langkah-Langkah</label>
                            <textarea class="form-control" id="langkah" name="langkah" rows="5" placeholder="Langkah-langkah pembuatan" required></textarea>
                        </div>
                        <div class="mb-3">
                            <label for="gambar" class="form-label">Unggah Gambar</label>
                            <input type="file" class="form-control" id="gambar" name="gambar" accept="image/*" required>
                        </div>
                        <button type="submit" class="btn btn-primary w-100" style=" background-color: #669900; border: 2px solid black;">Tambah Resep</button>
                    </form>
                </div>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>