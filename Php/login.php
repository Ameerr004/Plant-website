<?php

include("connect.php");

session_start();

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $username = $_POST['username'];
    $password = $_POST['password'];
 
    // Check if the user is registered
    $check_sql = "SELECT * FROM users WHERE username='$username' AND password='$password'";
    $check_result = mysqli_query($con, $check_sql);

    if ($check_result && mysqli_num_rows($check_result) > 0) {
        // User is registered, set session and redirect to home page
        $_SESSION['currentuser'] = $username;
        header("Location: Home.php");
        exit();
    } else {
        $msg = "Invalid username or password 🙁";
        echo "<script>alert('$msg');</script>";
    }
}

?>


<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-T3c6CoIi6uLrA9TneNEoa7RxnatzjcDSCmG1MXxSR1GAsXEV/Dwwykc2MPK8M2HN" crossorigin="anonymous">

    <link rel="stylesheet" href="../Css/login.css">
</head>
<body>
    
<?php include("navbar.php"); ?>


<div class="container" id="loginForm">
    <h2>Login</h2>
    <form method="post">
        <label for="username">Enter Username:</label>
        <input type="text" id="username" name="username" placeholder="Username" required>

        <label for="password">Enter Password:</label>
        <input type="password" id="password" name="password" placeholder="Password" required>

        <button type="submit" name="login">Login</button>
    </form>

    <div class="switch-page">
        Don't have an account? <a href="signup.php">Sign up</a>
    </div>
</div>

<?php include("footer.php"); ?>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js" integrity="sha384-C6RzsynM9kWDrMNeT87bh95OGNyZPhcTNXj1NW7RuBCsyN/o0jlpcV8Qyq46cDfL" crossorigin="anonymous"></script>
</body>
</html>

