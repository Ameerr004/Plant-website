<?php
session_start();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>About Us</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-T3c6CoIi6uLrA9TneNEoa7RxnatzjcDSCmG1MXxSR1GAsXEV/Dwwykc2MPK8M2HN" crossorigin="anonymous">
    <link rel="stylesheet" href="../Css/about us.css">
    
</head>

<body>
    <?php include("navbar.php"); 
    

    ?>
    
    <header class="hero">
        <h1>About Us</h1>
        <p>Learn more about who we are and what we stand for.</p>
    </header>

    <main class="about-container">
        <section class="about-section">
            <h2>Welcome to [Harbor Plants]</h2>
            <p>
                We are a passionate team dedicated to promoting the beauty and benefits of plants through our e-commerce platform.
                Our mission is to bring nature into people's lives and foster a deeper connection with the environment.
            </p>
            <p>
                Our journey began with the commitment to provide a seamless online experience for plant enthusiasts, offering a diverse
                selection of high-quality plants and related products. At the core of our values is a commitment to sustainability and
                environmental responsibility.
            </p>
        </section>

        <section class="vision-section">
            <h2>Our Vision</h2>
            <p>
                By promoting responsible gardening and plant care, we aim to contribute to a healthier planet and encourage our customers
                to adopt sustainable living practices. Whether you're a seasoned gardener or a novice plant parent, our platform is
                designed to cater to all levels of expertise.
            </p>
        </section>

        <section class="community-section">
            <h2>Join Our Community</h2>
            <p>
                We believe in the transformative power of plants to enhance well-being and create a positive impact on the spaces we inhabit.
                Explore our resources, tips, and guides to help you cultivate thriving and vibrant green spaces.
            </p>
        </section>
    </main>

    <?php include("footer.php"); ?>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js" integrity="sha384-C6RzsynM9kWDrMNeT87bh95OGNyZPhcTNXj1NW7RuBCsyN/o0jlpcV8Qyq46cDfL" crossorigin="anonymous"></script>
</body>
</html>
