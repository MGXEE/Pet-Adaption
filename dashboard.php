<?php
session_start();
require_once 'db_con.php';

if (!isset($_SESSION['user']) || $_SESSION['user']['type'] !== 'admin') {
    header("Location: index.php");
    exit;
}

$conn = con();
$message = "";

if (isset($_POST['create'])) {
    $name = $_POST['name'];
    $species = $_POST['species'];
    $age = $_POST['age'];
    $size = $_POST['size'];
    $adopted = $_POST['adopted'];
    $pic = $_POST['pic'];

    $sql = "INSERT INTO animal (name, species, age, size, adopted, pic) 
            VALUES ('$name', '$species', '$age', '$size', '$adopted', '$pic')";
    if (mysqli_query($conn, $sql)) {
        $message = "Animal created successfully!";
    } else {
        $message = "Failed to create animal.";
    }
}

if (isset($_GET['delete'])) {
    $id = $_GET['delete'];
    mysqli_query($conn, "DELETE FROM animal WHERE id = $id");
    header("Location: dashboard.php");
    exit;
}

if (isset($_POST['update'])) {
    $id = $_POST['id'];
    $name = $_POST['name'];
    $species = $_POST['species'];
    $age = $_POST['age'];
    $size = $_POST['size'];
    $adopted = $_POST['adopted'];
    $pic = $_POST['pic'];

    $sql = "UPDATE animal SET 
            name='$name', species='$species', age='$age', size='$size', 
            adopted='$adopted', pic='$pic' 
            WHERE id=$id";

    if (mysqli_query($conn, $sql)) {
        $message = "Animal updated successfully!";
    } else {
        $message = "Failed to update animal.";
    }
}

$animals = mysqli_query($conn, "SELECT * FROM animal");

$edit = null;
if (isset($_GET['edit'])) {
    $editId = $_GET['edit'];
    $edit = mysqli_fetch_assoc(mysqli_query($conn, "SELECT * FROM animal WHERE id = $editId"));
}
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <title>Admin Dashboard - Animal Management</title>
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
    <div class="container mt-4">
        <h2>Admin Dashboard - Animal Management</h2>
        <p>Welcome, <?= htmlspecialchars($_SESSION['user']['first_name']) ?> (Admin)</p>

        <?php if ($message): ?>
            <div class="alert alert-info"><?= $message ?></div>
        <?php endif; ?>

        <h4><?= $edit ? 'Edit Animal' : 'Add New Animal' ?></h4>
        <form method="POST" class="row g-3">
            <?php if ($edit): ?>
                <input type="hidden" name="id" value="<?= $edit['id'] ?>">
            <?php endif; ?>
            <div class="col-md-4">
                <input type="text" name="name" class="form-control" placeholder="Name" required value="<?= $edit['name'] ?? '' ?>">
            </div>
            <div class="col-md-4">
                <input type="text" name="species" class="form-control" placeholder="Species" required value="<?= $edit['species'] ?? '' ?>">
            </div>
            <div class="col-md-2">
                <input type="number" name="age" class="form-control" placeholder="Age" required value="<?= $edit['age'] ?? '' ?>">
            </div>
            <div class="col-md-2">
                <input type="text" name="size" class="form-control" placeholder="Size" required value="<?= $edit['size'] ?? '' ?>">
            </div>
            <div class="col-md-2">
                <select name="adopted" class="form-select">
                    <option value="no" <?= isset($edit['adopted']) && $edit['adopted'] == 'no' ? 'selected' : '' ?>>No</option>
                    <option value="yes" <?= isset($edit['adopted']) && $edit['adopted'] == 'yes' ? 'selected' : '' ?>>Yes</option>
                </select>
            </div>
            <div class="col-md-6">
                <input type="text" name="pic" class="form-control" placeholder="Image path (e.g., pics/dog1.jpg)" value="<?= $edit['pic'] ?? '' ?>">
            </div>
            <div class="col-md-12">
                <button type="submit" name="<?= $edit ? 'update' : 'create' ?>" class="btn btn-primary">
                    <?= $edit ? 'Update' : 'Create' ?>
                </button>
                <?php if ($edit): ?>
                    <a href="dashboard.php" class="btn btn-secondary">Cancel</a>
                <?php endif; ?>
            </div>
        </form>

        <hr>
        <h4>All Animals</h4>
        <table class="table table-bordered table-hover">
            <thead class="table-dark">
                <tr>
                    <th>ID</th>
                    <th>Picture</th>
                    <th>Name</th>
                    <th>Species</th>
                    <th>Age</th>
                    <th>Size</th>
                    <th>Adopted</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
                <?php while ($row = mysqli_fetch_assoc($animals)): ?>
                    <tr>
                        <td><?= $row['id'] ?></td>
                        <td><img src="<?= htmlspecialchars($row['pic']) ?>" alt="" width="60"></td>
                        <td><?= htmlspecialchars($row['name']) ?></td>
                        <td><?= htmlspecialchars($row['species']) ?></td>
                        <td><?= $row['age'] ?></td>
                        <td><?= htmlspecialchars($row['size']) ?></td>
                        <td><?= htmlspecialchars($row['adopted']) ?></td>
                        <td>
                            <a href="dashboard.php?edit=<?= $row['id'] ?>" class="btn btn-warning btn-sm">Edit</a>
                            <a href="dashboard.php?delete=<?= $row['id'] ?>" class="btn btn-danger btn-sm"
                                onclick="return confirm('Are you sure you want to delete this animal?')">Delete</a>
                        </td>
                    </tr>
                <?php endwhile; ?>
            </tbody>
        </table>

        <a href="index.php" class="btn btn-secondary mt-2">Back to Home</a>
    </div>
</body>

</html>