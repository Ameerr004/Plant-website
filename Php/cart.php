<?php
include 'connect.php';


session_start();

?>


<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="icon" type="image/x-icon" href="../Assets/favicon.ico">
    <link rel="stylesheet" href="../Css/cart.css">
    
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-T3c6CoIi6uLrA9TneNEoa7RxnatzjcDSCmG1MXxSR1GAsXEV/Dwwykc2MPK8M2HN" crossorigin="anonymous">

    <title>Cart</title>
</head>
<?php include("navbar.php"); ?>
<body>



        <?php
        
       
        if (!array_key_exists('currentuser', $_SESSION)) {
            header("location:login.php");
            
        }
        
        if (isset($_SESSION['currentuser'])) {
            $user = $_SESSION['currentuser'];
        } else {
            header("location:login.php");
        }
        ?>
   

    <div class="Title">
        <h3>My Cart</h3>
    </div>

    <div class="container">
        <table class="table">
            <thead>
                <tr>
                    <th scope="col">Name</th>
                    <th scope="col">Price</th>
                    <th scope="col">Quantity</th>
                    <th scope="col">Actions</th>
                </tr>
            </thead>
            <tbody>
            <?php
            $user = $_SESSION['currentuser'];
                $sql = "select * from cart where username='$user';";
                $result = mysqli_query($con, $sql);
                if ($result) {
                    $total = 0;
                    while ($row = mysqli_fetch_array($result)) {
                        $id = $row['id'];
                        $product_name = $row['product_name'];
                        $product_quantity = $row['product_quantity'];
                        $product_price = $row['product_price'] * $product_quantity;
                        $total += $product_price;

                        echo '
         
                        <tr>
                            <td>' . $product_name . '</td>
                            <td>' . $product_price . ' JD</td>
                            
                            <td>
                                <form action="updateitem.php">
                                <input type="number"  name="product_quantity" value= ' . $product_quantity . '>
                                <input type="hidden" name="product_id" value= ' . $id . '>
                                <button type="submit" class="btn btn-primary"> Update</button>
                                </form>
                            </td>
                           
                            <td>
                            <button class="btn btn-danger"><a class="text-light" href="deleteitem.php?id=' . $id . '">Delete</a></button>
                            </td>
                            </tr>';
                    }
                }
                ?>

            </tbody>
        </table>

        <?php
        echo "<p>Total: $total JD<p/>";
        ?>    </div>

    <?php include("footer.php"); ?>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js" integrity="sha384-C6RzsynM9kWDrMNeT87bh95OGNyZPhcTNXj1NW7RuBCsyN/o0jlpcV8Qyq46cDfL" crossorigin="anonymous"></script>
</body>

</html>
