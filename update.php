<?php
session_start();
include("db.php");
if (!isset($_SESSION['id'])) {
    header("Location: login.php");
    exit();
}
if (!isset($_GET['id'])) {
    header("Location: display.php");
    exit();
}
$id = $_GET['id'];
$stmt = $con->prepare("SELECT * FROM users WHERE id = ?");
$stmt->execute([$id]);
$user = $stmt->fetch(PDO::FETCH_ASSOC);
if (!$user) {
    header("Location: display.php");
    exit();
}
if (isset($_POST['update'])) {
    $name = trim($_POST['name']);
    $email = trim($_POST['email']);
    $password = trim($_POST['password']);
    if (empty($name)) {
        echo "<script>alert('Name is required');</script>";
    } elseif (empty($email)) {
        echo "<script>alert('Email is required');</script>";
    } else {
         $hashpass = password_hash($password, PASSWORD_DEFAULT);
        $update = $con->prepare("UPDATE users SET name=?, email=?, password=? WHERE id=?");
        if ($update->execute([$name, $email,$hashpass, $id])) {
            header("Location: display.php");
            exit();
        }
        else{
            echo "<script>alert('Failed');</script>";
        }
    }
}

?>





<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.7/dist/css/bootstrap.min.css" rel="stylesheet">
    <title>Bootstrap</title>
</head>

<body class="vh-100" style="background-color: #F1F5F9;">
    <div class="container d-flex align-items-center justify-content-center vh-100">
        <div class="row">
            <div class="col-md-4">
                <div class="card shadow-lg p-2" style="width:400px; background-color:white">
                    <h5 class="text-center mt-2">Update Records</h5>
                    <div class="card-body d-flex align-items-center justify-content-center mt-2">
                        <form class="w-100" method="POST">
                            <div class="mb-4">
                                <input class="form-control" type="text" name="name" value="<?php echo htmlspecialchars($user['name']); ?>" placeholder="Enter Name">
                            </div>
                            <div class="mb-4">
                                <input class="form-control" type="email" name="email" value="<?php echo htmlspecialchars($user['email']); ?>" placeholder="Enter Email">
                            </div>
                            <div class="mb-4">
                                <input class="form-control" type="password" name="password"  placeholder="Enter New Password (Optional)">
                            </div>
                            <div>
                                <button type="submit" name="update" class="btn btn-primary w-100">Update</button>
                            </div>
                            <div class="mt-2">
                                <p>Already have an account?<a href="login.php">Login here</a></p>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.7/dist/js/bootstrap.bundle.min.js"></script>
</body>

</html>