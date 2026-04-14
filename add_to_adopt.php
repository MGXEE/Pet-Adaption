<?php
session_start();

require_once 'db_con.php';

if (!isset($_SESSION['user'])) {
    header("Location: login.php");
    exit;
}

$user_id = $_SESSION['user']['id'] ?? null;

$animal_id = $_GET['id'];

$sql = "INSERT INTO `pet_adoption`(`user_id`, `animal_id`) VALUES ($user_id, $animal_id)";

if (mysqli_query(con(), $sql)) {

    $message = "Adoption successful!";
    header("Location: index.php");
}
