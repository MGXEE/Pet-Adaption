<?php
session_start();
require_once 'db_con.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $firstName     = $_POST['first_name'];
    $lastName      = $_POST['last_name'];
    $email         = $_POST['email'];
    $phoneNumber   = $_POST['phone_number'];
    $address       = $_POST['address'];
    $password      = $_POST['password'];
    $type          = 'user'; 

    $hashedPassword = password_hash($password, PASSWORD_DEFAULT);

    $picturePath = 'pics/default.png';
    if (!empty($_FILES['picture']['name'])) {
        $uploadDir = 'pics/';
        $newFileName = uniqid() . "_" . basename($_FILES['picture']['name']);
        $picturePath = $uploadDir . $newFileName;

        move_uploaded_file($_FILES['picture']['tmp_name'], $picturePath);
    }

    $conn = con();

    $sql = "INSERT INTO user (first_name, last_name, email, phone_number, adress, password, picture, type)
            VALUES ('$firstName', '$lastName', '$email', '$phoneNumber', '$address', '$hashedPassword', '$picturePath', '$type')";

    if (mysqli_query($conn, $sql)) {
        header("Location: login.php");
        exit;
    } else {
        $error = "Registration failed: " . mysqli_error($conn);
    }
}
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <title>Register</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.7/dist/css/bootstrap.min.css" rel="stylesheet">
</head>

<body>
    <div class="container mt-5">
        <h2>Register</h2>
        <?php if (isset($error)) : ?>
            <div class="alert alert-danger"><?= $error ?></div>
        <?php endif; ?>
        <form method="POST" enctype="multipart/form-data">
            <div class="mb-3">
                <label class="form-label">First Name</label>
                <input name="first_name" type="text" class="form-control" required>
            </div>
            <div class="mb-3">
                <label class="form-label">Last Name</label>
                <input name="last_name" type="text" class="form-control" required>
            </div>
            <div class="mb-3">
                <label class="form-label">Email</label>
                <input name="email" type="email" class="form-control" required>
            </div>
            <div class="mb-3">
                <label class="form-label">Phone Number</label>
                <input name="phone_number" type="text" class="form-control" required>
            </div>
            <div class="mb-3">
                <label class="form-label">Address</label>
                <input name="address" type="text" class="form-control" required>
            </div>
            <div class="mb-3">
                <label class="form-label">Password</label>
                <input name="password" type="password" class="form-control" required>
            </div>
            <div class="mb-3">
                <label class="form-label">Profile Picture (optional)</label>
                <input type="file" name="picture" class="form-control" accept="image/*">
            </div>
            <button class="btn btn-success" type="submit">Register</button>
        </form>
        <p class="mt-3">Already have an account? <a href="login.php">Login here</a></p>
    </div>
</body>

</html>