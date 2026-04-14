<?php
session_start();
require_once 'db_con.php';

if (!isset($_SESSION['user'])) {
    header("Location: login.php");
    exit;
}

$user = $_SESSION['user'];
$conn = con();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $firstName = $_POST['first_name'];
    $email = $_POST['email'];
    $newPassword = $_POST['password'];
    $newPicture = $user['picture'];

    if (!empty($_FILES['picture']['name'])) {
        $uploadDir = 'pics/';
        $newFileName = uniqid() . "_" . basename($_FILES['picture']['name']);
        $newPicturePath = $uploadDir . $newFileName;

        if (!empty($user['picture']) && file_exists($user['picture']) && $user['picture'] !== 'pics/default.png') {
            unlink($user['picture']);
        }

        if (move_uploaded_file($_FILES['picture']['tmp_name'], $newPicturePath)) {
            $newPicture = $newPicturePath;
        } else {
            $error = "File upload failed.";
        }
    }

    if (!empty($newPassword)) {
        $hashedPassword = password_hash($newPassword, PASSWORD_DEFAULT);
        $sql = "UPDATE user SET first_name='$firstName', email='$email', password='$hashedPassword', picture='$newPicture' WHERE id={$user['id']}";
    } else {
        $sql = "UPDATE user SET first_name='$firstName', email='$email', picture='$newPicture' WHERE id={$user['id']}";
    }

    if (mysqli_query($conn, $sql)) {
        $result = mysqli_query($conn, "SELECT * FROM user WHERE id = {$user['id']}");
        $_SESSION['user'] = mysqli_fetch_assoc($result);
        header("Location: index.php");
        exit;
    } else {
        $error = "Update failed.";
    }
}

$user = $_SESSION['user'];
?>


<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <title>Your Profile</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.7/dist/css/bootstrap.min.css" rel="stylesheet">
</head>

<header>
    <nav class="navbar navbar-expand-lg navbar-dark bg-dark">
        <div class="container-fluid">
            <a class="navbar-brand" href="#">MyAnimals</a>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav"
                aria-controls="navbarNav" aria-expanded="false" aria-label="Toggle navigation">
                <span class="navbar-toggler-icon"></span>
            </button>

            <div class="collapse navbar-collapse" id="navbarNav">
                <ul class="navbar-nav ms-auto">
                    <li class="nav-item"><a class="nav-link" href="index.php">Home</a></li>
                    <li class="nav-item"><a class="nav-link" href="senior.php">Senior</a></li>
                    <?php if (isset($_SESSION['user'])): ?>
                        <li class="nav-item d-flex align-items-center">
                            <?php
                            $profilePic = (!empty($user['picture']) && file_exists($user['picture']))
                                ? htmlspecialchars($user['picture'])
                                : 'pics/default.png';
                            ?>
                            <img src="<?= $profilePic ?>" alt="Profile" width="32" height="32" class="rounded-circle me-2">
                            <a class="nav-link" href="profile.php"><?= htmlspecialchars($user['first_name']) ?></a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link btn btn-outline-info text-white ms-2" href="adoption_cart.php">🐾 Cart</a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link btn btn-danger text-white ms-2" href="logout.php">Logout</a>
                        </li>
                    <?php else: ?>
                        <li class="nav-item"><a class="nav-link" href="login.php">Login</a></li>
                        <li class="nav-item"><a class="nav-link btn btn-success text-white ms-2" href="register.php">Register</a></li>
                    <?php endif; ?>
                </ul>
            </div>
        </div>
    </nav>
</header>

<body>
    <div class="container mt-5">
        <h2>Your Profile</h2>
        <?php if (isset($error)) : ?>
            <div class="alert alert-danger"><?= $error ?></div>
        <?php endif; ?>
        <form method="POST" enctype="multipart/form-data">
            <div class="mb-3">
                <img src="<?= !empty($user['picture']) ? htmlspecialchars($user['picture']) : 'pics/default.png' ?>" class="rounded-circle" width="100" height="100" alt="Profile Picture">
                <input type="file" name="picture" class="form-control mt-2" accept="image/*">
            </div>
            <div class="mb-3">
                <label class="form-label">First Name</label>
                <input name="first_name" type="text" class="form-control" value="<?= htmlspecialchars($user['first_name']) ?>" required>
            </div>
            <div class="mb-3">
                <label class="form-label">Email</label>
                <input name="email" type="email" class="form-control" value="<?= htmlspecialchars($user['email']) ?>" required>
            </div>
            <div class="mb-3">
                <label class="form-label">New Password (leave blank to keep current)</label>
                <input name="password" type="password" class="form-control">
            </div>
            <button class="btn btn-primary" type="submit">Save Changes</button>
            <a href="logout.php" class="btn btn-danger ms-2">Logout</a>
        </form>
    </div>
</body>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.7/dist/js/bootstrap.bundle.min.js" crossorigin="anonymous"></script>

</html>