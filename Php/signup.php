
<?php
// Connection
include("connect.php");
session_start();


if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $username = $_POST['newUsername'];
    $password = $_POST['newPassword'];

    // Simple query without prepared statements
    $sql = "INSERT INTO users (username, password) VALUES ('$username', '$password')";

    if (mysqli_query($con, $sql)) {
        header("Location: login.php");
    } else {
        $msg = "Data insertion failure 🙁";
        echo "<script>alert('$msg');</script>";
        die(mysqli_error($con));
    }

    mysqli_close($con);
}


if( $_SERVER['REQUEST_METHOD']== "POST"){
    $username =$_POST['newUsername'];
    $password = $_POST['newPassword'];

    $sql="INSERT INTO user (username,password) VALUES ('$username , $password')";
}

?>

<?php
if (array_key_exists('currentuser', $_SESSION))
    if (isset($_SESSION['currentuser'])) {
        header("location:Home.php");
    }
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Sign Up</title>
  
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-T3c6CoIi6uLrA9TneNEoa7RxnatzjcDSCmG1MXxSR1GAsXEV/Dwwykc2MPK8M2HN" crossorigin="anonymous">
   
    <link rel="stylesheet" href="../Css/Signup.css">

</head>
<body>

   
    <?php include("navbar.php"); ?>

   
    <div class="container" id="signupForm">
        <h2>Sign Up</h2>
        <form method="POST" action="signup.php">
            <label for="newUsername">Enter Username:</label>
            <input type="text" id="newUsername" name="newUsername" placeholder="Username" required>

            <label for="newPassword">Enter Password:</label>
            <input type="password" id="newPassword" name="newPassword" placeholder="Password" required>

            <button type="submit">Sign Up</button>
        </form>

        <div class="switch-page">
            Already have an account? <a href="login.php">Login</a>
        </div>
    </div>

   
    <?php include("footer.php"); ?>

    
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js" integrity="sha384-C6RzsynM9kWDrMNeT87bh95OGNyZPhcTNXj1NW7RuBCsyN/o0jlpcV8Qyq46cDfL" crossorigin="anonymous"></script>
</body>
</html>