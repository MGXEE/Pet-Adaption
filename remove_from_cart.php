<?php
session_start();
require_once 'db_con.php';

if (!isset($_SESSION['user'])) {
    header("Location: login.php");
    exit;
}

$user_id = $_SESSION['user']['id'];

if (isset($_GET['animal_id'])) {
    $animal_id = intval($_GET['animal_id']);

    $sql = "DELETE FROM pet_adoption WHERE user_id = $user_id AND animal_id = $animal_id";
    mysqli_query(con(), $sql);
}

header("Location: adoption_cart.php");
exit;
