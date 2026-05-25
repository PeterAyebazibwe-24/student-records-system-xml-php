<?php
session_start();

$error = "";

if(isset($_POST['login'])) {

    $username = $_POST['username'];
    $password = $_POST['password'];

    // SIMPLE ADMIN LOGIN (for school project)
    if($username == "admin" && $password == "1234") {

        $_SESSION['admin'] = $username;

        header("Location: index.php");
        exit();

    } else {
        $error = "Invalid username or password";
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Login</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>

<body class="bg-light">

<div class="container mt-5">

<div class="col-md-4 offset-md-4">

<h3 class="text-center">Admin Login</h3>

<?php if($error != "") { ?>
    <div class="alert alert-danger"><?php echo $error; ?></div>
<?php } ?>

<form method="POST">

    <input type="text" name="username" class="form-control mb-2" placeholder="Username" required>

    <input type="password" name="password" class="form-control mb-2" placeholder="Password" required>

    <button class="btn btn-primary w-100" name="login">Login</button>

</form>

</div>

</div>

</body>
</html>