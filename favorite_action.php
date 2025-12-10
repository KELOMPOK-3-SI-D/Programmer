<?php
session_start();
$conn = new mysqli("localhost", "root", "", "resep_db");

if (!isset($_SESSION['id_user'])) {
    echo "NOT_LOGGED_IN";
    exit;
}

$id_user = $_SESSION['id_user'];
$id_recipe = $_GET['id'] ?? 0;

// Cek apakah sudah favorit
$cek = $conn->query("SELECT * FROM favorites WHERE id_user='$id_user' AND id_recipe='$id_recipe'");

if ($cek->num_rows > 0) {
    $conn->query("DELETE FROM favorites WHERE id_user='$id_user' AND id_recipe='$id_recipe'");
    echo "REMOVED";
} else {
    $conn->query("INSERT INTO favorites (id_user, id_recipe) VALUES ('$id_user', '$id_recipe')");
    echo "ADDED";
}
?>
