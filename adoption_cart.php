<?php
session_start();
require_once 'db_con.php';

if (!isset($_SESSION['user'])) {
    header("Location: login.php");
    exit;
}

$user_id = $_SESSION['user']['id'] ?? null;

$sql = "SELECT animal.* FROM animal 
        JOIN pet_adoption ON animal.id = pet_adoption.animal_id 
        WHERE pet_adoption.user_id = $user_id;";

$result = mysqli_query(con(), $sql);

$layout = '';

if (mysqli_num_rows($result) == 0) {
    $layout = '<div class="alert alert-warning text-center mt-5">Your adoption cart is empty.</div>';
} else {
    $rows = mysqli_fetch_all($result, MYSQLI_ASSOC);
    foreach ($rows as $row) {
        $layout .= '
    <div class="col-md-4 mb-4">
        <div class="card h-100 shadow-sm">
            <img src="' . htmlspecialchars($row['pic']) . '" class="card-img-top" alt="' . htmlspecialchars($row['name']) . '">
            <div class="card-body">
                <h5 class="card-title">' . htmlspecialchars($row['name']) . '</h5>
                <p class="card-text">
                    <strong>Breed:</strong> ' . htmlspecialchars($row['species']) . '<br>
                    <strong>Age:</strong> ' . htmlspecialchars($row['age']) . ' years<br>
                    <strong>Size:</strong> ' . htmlspecialchars($row['size']) . '<br>
                    <strong>Status:</strong> ' . ($row['adopted'] === 'yes' ? '<span class="text-success">Adopted</span>' : '<span class="text-warning">Pending</span>') . '
                </p>
                <div class="d-flex justify-content-between">
                    <a href="remove_from_cart.php?animal_id=' . $row['id'] . '" class="btn btn-outline-danger btn-sm">Remove</a>' .
            ($row['adopted'] === 'no' ? '<a href="adopt.php?animal_id=' . $row['id'] . '" class="btn btn-success btn-sm">Adopt</a>' : '') .
            '</div>
            </div>
        </div>
    </div>';
    }

    $layout = '<div class="row">' . $layout . '</div>';
}
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <title>My Adoption Cart</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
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

<body>
    <div class="container mt-5">
        <h2 class="mb-4 text-center">My Adopted Animals</h2>
        <?= $layout ?>
    </div>
</body>

</html>