<?php
include("db.php");

$message = "";
$icon = "";
$redirect = "";

if (isset($_POST['submit'])) {

    $name = trim($_POST['name']);
    $email = trim($_POST['email']);
    $password = trim($_POST['password']);

    if (empty($name)) {
        $message = "Name is required.";
        $icon = "warning";
    } elseif (empty($email)) {
        $message = "Email is required.";
        $icon = "warning";
    } elseif (empty($password)) {
        $message = "Password is required.";
        $icon = "warning";
    } else {

        $check = $con->prepare("SELECT id FROM users WHERE email = ?");
        $check->execute([$email]);

        if ($check->rowCount() > 0) {
            $message = "Email already exists.";
            $icon = "error";
        } else {

            $hashpass = password_hash($password, PASSWORD_DEFAULT);

            $sql = $con->prepare("INSERT INTO users(name, email, password) VALUES(?, ?, ?)");

            if ($sql->execute([$name, $email, $hashpass])) {
                $message = "User has been registered successfully.";
                $icon = "success";
                $redirect = "login.php";
            } else {
                $message = "Registration failed.";
                $icon = "error";
            }
        }
    }
}
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Registration Form</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.7/dist/css/bootstrap.min.css" rel="stylesheet">

    <!-- SweetAlert2 -->
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
</head>

<body class="vh-100" style="background-color:#F1F5F9;">

    <div class="container d-flex justify-content-center align-items-center vh-100">
        <div class="row">
            <div class="col-md-12">
                <div class="card shadow-lg p-3" style="width:400px;">
                    <h3 class="text-center mb-4">Registration Form</h3>

                    <form method="POST">

                        <div class="mb-3">
                            <input
                                type="text"
                                name="name"
                                class="form-control"
                                placeholder="Enter Name"
                                value="<?php echo isset($name) ? htmlspecialchars($name) : ''; ?>">
                        </div>

                        <div class="mb-3">
                            <input
                                type="email"
                                name="email"
                                class="form-control"
                                placeholder="Enter Email"
                                value="<?php echo isset($email) ? htmlspecialchars($email) : ''; ?>">
                        </div>

                        <div class="mb-3">
                            <input
                                type="password"
                                name="password"
                                class="form-control"
                                placeholder="Enter Password">
                        </div>

                        <button type="submit" name="submit" class="btn btn-primary w-100">
                            Register
                        </button>

                        <div class="text-center mt-3">
                            Already have an account?
                            <a href="login.php">Login Here</a>
                        </div>

                    </form>
                </div>
            </div>
        </div>
    </div>

    <?php if (!empty($message)) : ?>
        <script>
            Swal.fire({
                icon: "<?php echo $icon; ?>",
                title: "<?php echo ucfirst($icon); ?>",
                text: "<?php echo $message; ?>",
                confirmButtonColor: "#0d6efd"
            }).then((result) => {

                <?php if (!empty($redirect)) : ?>
                    if (result.isConfirmed) {
                        window.location.href = "<?php echo $redirect; ?>";
                    }
                <?php endif; ?>

            });
        </script>
    <?php endif; ?>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.7/dist/js/bootstrap.bundle.min.js"></script>

</body>

</html>