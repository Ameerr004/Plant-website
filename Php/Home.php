<?php

include("connect.php");

session_start();
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    if (isset($_SESSION['currentuser'])) {
        $name = $_POST['product_name'];
        $image = $_POST['product_image'];
        $price = $_POST['product_price'];
        $quantity = $_POST['product_quantity'];
        $user = $_SESSION['currentuser'];
        $sql = "INSERT INTO cart(product_name,product_price,product_quantity,username) VALUES('$name','$price','$quantity','$user')";
        $result = mysqli_query($con, $sql);

        echo "<script>alert('Added $quantity of $name to cart.');</script>";
    } else {
        
        echo '<script>alert("Please login first")</script>';
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <script src="scroll-to-top.js"></script>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-T3c6CoIi6uLrA9TneNEoa7RxnatzjcDSCmG1MXxSR1GAsXEV/Dwwykc2MPK8M2HN" crossorigin="anonymous">

    <title>Home</title>
    <link rel="stylesheet" href="../Css/Css home.css">
</head>
<body>
    <?php include("navbar.php"); ?>

    <div class="container">
        <div class="cards-wrapper">
            <?php
            $sql = "SELECT * FROM products;";
            $result = mysqli_query($con, $sql);
            while ($row = mysqli_fetch_array($result)) {
                $id = $row['product_id'];
                $name = $row['product_name'];
                $image = $row['product_image'];
                $price = $row['product_price'];
                $desc = $row['product_desc'];
// i want to make a fetch to get the data not just the number of the columns 

// first thing to do to make a database

//make a new project in vs code 
//make connection

                echo '<div class="card">
                        <img src="' . $image . '" alt="' . $name . '">
                        <h3>' . $name . '</h3>
                        <p class="price">$' . $price . '</p>
                        <p class="description">' . $desc . '</p>
                        <form method="post">
                            <input type="hidden" name="product_name" value="' . $name . '">
                            <input type="hidden" name="product_image" value="' . $image . '">
                            <input type="hidden" name="product_price" value="' . $price . '">
                            <input type="number" name="product_quantity" value="1" min="1" required>
                            <button type="submit" name="add_to_cart" class="btn">Add to Cart</button>
                        </form>
                    </div>';
            }
            ?>
        </div>
    </div>

    <?php include("footer.php"); ?>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js" integrity="sha384-C6RzsynM9kWDrMNeT87bh95OGNyZPhcTNXj1NW7RuBCsyN/o0jlpcV8Qyq46cDfL" crossorigin="anonymous"></script>

</body>
</html>
