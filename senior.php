<?php
session_start();
require_once 'db_con.php';

$user = null;
if (isset($_SESSION['user'])) {
    $conn = con();
    $userId = $_SESSION['user']['id'];
    $result = mysqli_query($conn, "SELECT * FROM user WHERE id = $userId");
    $_SESSION['user'] = mysqli_fetch_assoc($result);
    $user = $_SESSION['user'];
}

$sql = "SELECT * FROM animal WHERE age > 8";
$rows = mysqli_query(con(), $sql);

$layout = "";

if (mysqli_num_rows($rows) > 0) {
    foreach ($rows as $row) {
        $layout .= "<div class='col'>
                        <div class='card m-2' style='width: 18rem;'>
                            <img src='{$row['pic']}' class='card-img-top' alt='...'>
                            <div class='card-body'>
                                <h5 class='card-title'>Species: {$row['species']}</h5>
                                <p class='card-text'>Name: {$row['name']}</p>
                                <p class='card-text'>Size: {$row['size']}</p>
                                <p class='card-text'>Age: {$row['age']}</p>
                                <p class='card-text'>Adopted: {$row['adopted']}</p>
                                <a href='details.php?id={$row['id']}' class='btn btn-primary'>Show Details</a>
                            </div>
                        </div>
                    </div>";
    }
} else {
    $layout = "<p>No senior animals found.</p>";
}
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <title>Senior Animals</title>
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
        <h2>Senior Animals (Older than 8 years)</h2>
        <div class="mt-3 row row-cols-3">
            <?= $layout ?? '' ?>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.7/dist/js/bootstrap.bundle.min.js" crossorigin="anonymous"></script>
</body>

</html>