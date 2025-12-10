<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
?>

<nav class="navbar navbar-expand-sm navbar-dark bg-dark px-3 sticky-top">

    <!-- Brand -->
    <a class="navbar-brand" href="index.php">RN</a>

    <!-- Toggler (mobile) -->
    <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navMenu">
        <span class="navbar-toggler-icon"></span>
    </button>

    <!-- Menu -->
    <div class="collapse navbar-collapse" id="navMenu">

        <!-- Kiri -->
        <ul class="navbar-nav me-auto">

            <li class="nav-item">
                <a class="nav-link" href="index.php">Home</a>
            </li>

            <!-- Dropdown kategori -->
            <li class="nav-item dropdown">
                <a class="nav-link dropdown-toggle" href="#" id="kategoriDropdown" 
                   data-bs-toggle="dropdown">
                    Kategori
                </a>

                <ul class="dropdown-menu">
                    <li><a class="dropdown-item" href="makanan.php">Makanan</a></li>
                    <li><a class="dropdown-item" href="minuman.php">Minuman</a></li>
                    <li><a class="dropdown-item" href="cemilan.php">Cemilan</a></li>
                    <li><a class="dropdown-item" href="sambal.php">Sambal</a></li>
                </ul>
            </li>
        </ul>

        <!-- Form pencarian -->
        <form class="d-flex me-3" method="GET" action="index.php">
            <input class="form-control me-2" type="text" name="keyword" placeholder="Cari resep..." 
                   value="<?php if(isset($_GET['keyword'])) echo $_GET['keyword']; ?>" required>
            <button class="btn btn-outline-light" type="submit">Cari</button>
            <a href="index.php" class="btn btn-secondary ms-2">Reset</a>
        </form>

        <!-- Kanan -->
        <ul class="navbar-nav">
            <?php if (!isset($_SESSION['id_user'])): ?>

                <li class="nav-item">
                    <a class="nav-link" href="login.php">Login</a>
                </li>

                <li class="nav-item">
                    <a class="nav-link" href="register.php">Register</a>
                </li>

            <?php else: ?>

                <li class="nav-item dropdown">
                    <a class="nav-link dropdown-toggle" href="#" id="userDropdown"
                       data-bs-toggle="dropdown">
                        <?= $_SESSION['username']; ?>
                    </a>

                    <ul class="dropdown-menu dropdown-menu-end">
                        <li><a class="dropdown-item" href="profil.php">Profil</a></li>
                        <li><a class="dropdown-item" href="add_request.php">Request</a></li>
                        <li><a class="dropdown-item" href="add_recipe.php">Tambah Resep</a></li>
                        <li><a class="dropdown-item text-danger" href="logout.php">Logout</a></li>
                    </ul>
                </li>

            <?php endif; ?>
        </ul>

    </div>
</nav>
