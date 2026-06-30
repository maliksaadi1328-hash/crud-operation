<?php
session_start();
include("db.php");

if (!isset($_SESSION['id'])) {
    header("Location: login.php");
    exit();
}

$sql = $con->prepare("SELECT * FROM users");
$sql->execute();
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.7/dist/css/bootstrap.min.css" rel="stylesheet">
    <title>Display Records</title>
</head>

<body class="bg-light">

<div class="container py-4">

    <div class="text-center mb-4">
        <h2>Welcome, <?php echo $_SESSION['name']; ?></h2>
    </div>

    <div class="d-flex justify-content-between align-items-center mb-4">
        <h2>User Records</h2>

        <a href="logout.php" class="btn btn-danger">
            Logout
        </a>
    </div>

    <div class="table-responsive shadow">

        <table class="table table-bordered table-hover text-center align-middle">

            <thead class="table-primary">

                <tr>
                    <th>ID</th>
                    <th>Name</th>
                    <th>Email</th>
                    <th>Update</th>
                    <th>Delete</th>
                </tr>

            </thead>

            <tbody>

            <?php while($row = $sql->fetch(PDO::FETCH_ASSOC)){ ?>

                <tr>

                    <td><?php echo $row['id']; ?></td>

                    <td><?php echo $row['name']; ?></td>

                    <td><?php echo $row['email']; ?></td>

                    <td>
                        <a href="update.php?id=<?php echo $row['id']; ?>" class="btn btn-success">
                            Update
                        </a>
                    </td>

                    <td>
                        <a href="delete.php?id=<?php echo $row['id']; ?>" class="btn btn-danger delete-btn">
                            Delete
                        </a>
                    </td>

                </tr>

            <?php } ?>

            </tbody>

        </table>

    </div>

</div>

<!-- SweetAlert2 -->
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
<?php if(isset($_SESSION['success'])) { ?>
<script>
Swal.fire({
    icon: 'success',
    title: 'Deleted!',
    text: '<?php echo $_SESSION['success']; ?>',
    confirmButtonColor: '#3085d6'
});
</script>
<?php unset($_SESSION['success']); } ?>

<?php if(isset($_SESSION['error'])) { ?>
<script>
Swal.fire({
    icon: 'error',
    title: 'Error!',
    text: '<?php echo $_SESSION['error']; ?>',
    confirmButtonColor: '#d33'
});
</script>
<?php unset($_SESSION['error']); } ?>

<?php
if(isset($_SESSION['success']))
{
?>
<script>
Swal.fire({
    icon: 'success',
    title: 'Deleted!',
    text: '<?php echo $_SESSION['success']; ?>',
    confirmButtonColor: '#3085d6'
});
</script>
<?php
unset($_SESSION['success']);
}
?>

<script>

document.querySelectorAll('.delete-btn').forEach(function(button){

    button.addEventListener('click',function(e){

        e.preventDefault();

        let url = this.getAttribute('href');

        Swal.fire({

            title: 'Are you sure?',
            text: "You won't be able to recover this record!",
            icon: 'warning',
            showCancelButton: true,
            confirmButtonColor: '#d33',
            cancelButtonColor: '#3085d6',
            confirmButtonText: 'Yes, Delete it!',
            cancelButtonText: 'Cancel'

        }).then((result)=>{

            if(result.isConfirmed)
            {
                window.location.href = url;
            }

        });

    });

});

</script>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.7/dist/js/bootstrap.bundle.min.js"></script>

</body>
</html>