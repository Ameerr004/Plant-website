<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Harbor Plants</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-T3c6CoIi6uLrA9TneNEoa7RxnatzjcDSCmG1MXxSR1GAsXEV/Dwwykc2MPK8M2HN" crossorigin="anonymous">
    <link rel="stylesheet" href="../Css/landing_page.css">
</head>
<body>
    <?php include("navbar.php"); ?>

    <section class="hero-section">
        <div class="container text-white">
            <div class="hero-content">
                <div class="hero-text">
                    <h1 class="hero-title">Life in Love with Plants</h1>
                    <p class="hero-description">Plants are mainly multicellular organisms, predominantly photosynthetic eukaryotes of the kingdom Plantae. Historically, plants were treated as one of two kingdoms including all living things that were not animals.</p>
                    <div class="stats">
                        <div class="stat-item">
                            <h3>280+</h3>
                            <p>Shops around all over the world</p>
                        </div>
                        <div class="stat-item">
                            <h3>325+</h3>
                            <p>Unique plants including signature items</p>
                        </div>
                    </div>
                </div>
                <div class="hero-image">
                    <img src="Landing-page-removebg-preview.png" alt="Featured Plant" class="plant-image">
                    <a href="Home.php" class="btn btn-success">Show the Shop</a>
                </div>
            </div>
        </div>
    </section>

    
    <section class="featured-section">
        <div class="container">
            <div class="featured-content">
                <div class="featured-image">
                    <img src="Landing-page-removebg-preview.png" alt="Featured Plant" class="img-fluid rounded">
                </div>
                <div class="featured-text">
                    <h2>Decorate Your Home with Natural Beauty</h2>
                    <p>Green plants obtain most of their energy from sunlight via photosynthesis by primary chloroplasts that are derived from endosymbiosis with cyanobacteria.</p>
                    <a href="About.php" class="btn btn-success">Read More</a>
                </div>
            </div>
        </div>
    </section>

    
    <section class="additional-plants">
        <div class="container">
            <div class="plants">
                <div class="plant-card">
                    <img src="photo landing 1.avif" alt="Plant 2" class="plant-image">
                    <h4>Bring Nature to Your Space</h4>
                </div>
                <div class="plant-card">
                    <img src="photo landing 1.avif" alt="Plant 3" class="plant-image">
                    <h4>Create a Vibrant Green Ambiance</h4>
                </div>
                <div class="plant-card">
                    <img src="photo landing 1.avif" alt="Plant 4" class="plant-image">
                    <h4>Explore Signature Plants</h4>
                </div>
            </div>
        </div>
    </section>

    <?php include("footer.php"); ?>
    
    <script src="scroll-to-top.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js" integrity="sha384-C6RzsynM9kWDrMNeT87bh95OGNyZPhcTNXj1NW7RuBCsyN/o0jlpcV8Qyq46cDfL" crossorigin="anonymous"></script>
</body>
</html>
