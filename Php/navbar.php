

<!DOCTYPE html>
<html lang="en">
<head>
<script src="scroll-to-top.js"></script>

    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css" integrity="sha512-DTOQO9RWCH3ppGqcWaEA1BIZOC6xxalwEsw9c2QQeAIftl+Vegovlnee1c9QX4TctnWMn13TZye+giMm8e2LwA==" crossorigin="anonymous" referrerpolicy="no-referrer" />
    <link rel="stylesheet" href="../Css/Nav.css">
</head>
<body>

<nav class="navbar navbar-expand-lg green navbar bg-deak">
    <div class="container-fluid">
        <a class="navbar-brand" href="landingpage.php">
            <img src="../photos/plants-high-resolution-logo-black-transparent.png" alt="Logo" class="logo" width="90" height="auto">
        </a>
        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarSupportedContent"
                aria-controls="navbarSupportedContent" aria-expanded="false" aria-label="Toggle navigation">
            <span class="navbar-toggler-icon"></span>
        </button>
        <div class="collapse navbar-collapse" id="navbarSupportedContent">
            <ul class="navbar-nav ms-auto mb-2 mb-lg-0">

                <?php
              
                if (isset($_SESSION['currentuser'])) {

                    // User is logged in
                    echo '
                        <li class="nav-item">
                            <a class="nav-link" href="logout.php">Logout</a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link" href="about.php">About Us</a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link" href="cart.php"><i class="fas fa-shopping-cart icons"></i> Cart</a>
                        </li>';
                } else {
                    // User is not logged in
                    echo '
                        <li class="nav-item">
                            <a class="nav-link" href="login.php">Login</a>
                        </li>
                     
                         <li class="nav-item">
                            <a class="nav-link" href="about.php">About Us</a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link" href="cart.php"><i class="fas fa-shopping-cart icons"></i> Cart</a>
                        </li>';

                        
                }
                ?>
            </ul>
        </div>
    </div>
</nav>

</body>
</html>
