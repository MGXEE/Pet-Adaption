<?php
session_start();
require_once 'db_con.php';

if (isset($_GET['id'])) {
    $animal_id = $_GET['id'];

    $sql = "SELECT * FROM animal WHERE id = $animal_id";
    $result = mysqli_query(con(), $sql);

    if (mysqli_num_rows($result) > 0) {
        $animal = mysqli_fetch_assoc($result);
    } else {
        $error = "Animal not found.";
    }
} else {
    $error = "No animal ID provided.";
}

$user = null;
if (isset($_SESSION['user'])) {
    $conn = con();
    $userId = $_SESSION['user']['id'];
    $result = mysqli_query($conn, "SELECT * FROM user WHERE id = $userId");
    $_SESSION['user'] = mysqli_fetch_assoc($result);
    $user = $_SESSION['user'];
}
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <title>Animal Details</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.7/dist/css/bootstrap.min.css" rel="stylesheet">
</head>

<body>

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
                        <li class="nav-item">
                            <a class="nav-link" href="index.php">Home</a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link" href="senior.php">Senior</a>
                        </li>
                        <?php if (isset($_SESSION['user'])): ?>
                            <li class="nav-item d-flex align-items-center">
                                <?php
                                $user = $_SESSION['user'];
                                $profilePic = (!empty($user['picture']) && file_exists($user['picture']))
                                    ? htmlspecialchars($user['picture'])
                                    : 'pics/default.png';
                                ?>
                                <img src="<?= $profilePic ?>" alt="Profile" width="32" height="32" class="rounded-circle me-2">
                                <a class="nav-link" href="profile.php"><?= htmlspecialchars($user['first_name']) ?></a>
                            </li>
                            <li class="nav-item">
                                <a class="nav-link btn btn-outline-info text-white ms-2" href="adoption_cart.php">
                                    🐾 Cart
                                </a>
                            </li>
                            <li class="nav-item">
                                <a class="nav-link btn btn-danger text-white ms-2" href="logout.php">Logout</a>
                            </li>
                        <?php else: ?>
                            <li class="nav-item">
                                <a class="nav-link" href="login.php">Login</a>
                            </li>
                            <li class="nav-item">
                                <a class="nav-link btn btn-success text-white ms-2" href="register.php">Register</a>
                            </li>
                        <?php endif; ?>
                    </ul>
                </div>
            </div>
        </nav>
    </header>

    <div class="container mt-5">
        <?php if (isset($error)): ?>
            <div class="alert alert-danger"><?= $error ?></div>
        <?php else: ?>
            <h2>Animal Details</h2>

            <div class="card mb-3">
                <img src="<?= htmlspecialchars($animal['pic']) ?>" class="card-img-top" alt="Animal Image">
                <div class="card-body">
                    <h5 class="card-title">Species: <?= htmlspecialchars($animal['species']) ?></h5>
                    <p class="card-text">Name: <?= htmlspecialchars($animal['name']) ?></p>
                    <p class="card-text">Size: <?= htmlspecialchars($animal['size']) ?></p>
                    <p class="card-text">Age: <?= htmlspecialchars($animal['age']) ?> years old</p>
                    <p class="card-text">Adopted: <?= htmlspecialchars($animal['adopted']) ?></p>
                    <p class="card-text">Location: <?= htmlspecialchars($animal['location']) ?></p>
                    <p class="card-text">Description: <?= htmlspecialchars($animal['description']) ?></p>
                    <p class="card-text">Vaccinated: <?= htmlspecialchars($animal['vaccinated']) == 1 ? 'Yes' : 'No' ?></p>
                </div>
            </div>

            <a href="index.php" class="btn btn-secondary mt-3">Back to Home</a>
        <?php endif; ?>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.7/dist/js/bootstrap.bundle.min.js" crossorigin="anonymous"></script>
</body>

</html>