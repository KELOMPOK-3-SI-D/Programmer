<?php
session_start();
include "koneksi.php";


if (isset($_GET['id'])) {
    $recipe_id = $_GET['id'];
    $user_id = $_SESSION['id_user'];

    // Cek dulu apakah udah pernah di-favorit
    $check = mysqli_query($conn, "SELECT * FROM favorites WHERE user_id='$user_id' AND recipe_id='$recipe_id'");
    
    if (mysqli_num_rows($check) == 0) {
        mysqli_query($conn, "INSERT INTO favorites (user_id, recipe_id) VALUES ('$user_id','$recipe_id')");
    }

    header("Location: " . $_SERVER['HTTP_REFERER']);
}
?>
