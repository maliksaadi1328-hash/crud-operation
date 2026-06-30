<?php
session_start();
include("db.php");
if (isset($_POST['login'])) {
    $email = trim($_POST['email']);
    $password = trim($_POST['password']);
    if (empty($email)) {
        echo "<script>alert('Email is required');</script>";
    } elseif (empty($password)) {
        echo "<script>alert('Password is required');</script>";
    } 
    else{
        $sql = $con->prepare("SELECT * from users WHERE email = ?");
        $sql->execute([$email]);
        if ($sql->rowCount() > 0) {
            $user = $sql->fetch(PDO::FETCH_ASSOC);
            if (password_verify($password, $user['password'])) {
                $_SESSION['id'] = $user['id'];
                $_SESSION['name'] = $user['name'];
                $_SESSION['email'] = $user['email'];
               header("Location: display.php");
                exit();
            } else {
                echo "<script>alert('Incorrect Password');</script>";
            }
        }
        else{
            echo "<script>alert('Email not found');</script>";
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
    <title>Login</title>
</head>

<body class="vh-100" style="background-color: #F1F5F9;">
    <div class="container d-flex align-items-center justify-content-center vh-100">
        <div class="row">
            <div class="col-md-4">
                <div class="card shadow-lg p-2" style="width:400px; background-color:white">
                    <h3 class="text-center mt-2">User Login </h3>
                    <div class="card-body d-flex align-items-center justify-content-center mt-2">
                        <form class="w-100" method="POST">
                            <div class="mb-4">
                                <input class="form-control" type="email" name="email" placeholder="Enter Email">
                            </div>
                            <div class="mb-4">
                                <input class="form-control" type="password" name="password" placeholder="Enter Password">
                            </div>
                            <div>
                                <button type="submit" name="login" class="btn btn-primary w-100">Login</button>
                            </div>
                            <div class="mt-2">
                                <p class="text-center">Don't have account? <a href="register.php">Signup here</a></p>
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