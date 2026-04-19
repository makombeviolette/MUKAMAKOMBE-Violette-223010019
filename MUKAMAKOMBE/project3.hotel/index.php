<?php
include 'config.php';
$page_title = "Home";
include 'header.php';
?>

<!-- HERO SECTION -->
<div class="hero">
    <h1>Welcome to Lake View Hotel</h1>
    <p>Experience the finest cuisine, breathtaking views, and unforgettable hospitality in the heart of Huye, Rwanda.
    </p>
    <a href="order.php" class="btn-gold">&#127869; Order Now</a>
</div>

<!-- FEATURES -->
<div class="features">
    <div class="feature-card">
        <div class="icon">&#127869;</div>
        <h3>Fine Dining</h3>
        <p>Enjoy authentic Rwandan and international dishes prepared by expert chefs.</p>
    </div>
    <div class="feature-card">
        <div class="icon">&#127815;</div>
        <h3>Fresh Juices</h3>
        <p>Refreshing tropical juices made fresh daily from local fruits.</p>
    </div>
    <div class="feature-card">
        <div class="icon">&#128693;</div>
        <h3>Free Delivery</h3>
        <p>We deliver your orders right to your door within Huye district.</p>
    </div>
    <div class="feature-card">
        <div class="icon">&#11088;</div>
        <h3>5-Star Service</h3>
        <p>Our team ensures a warm and professional experience every visit.</p>
    </div>
</div>

<!-- ABOUT SNIPPET -->
<div class="section" style="background:#1a1a2e; color:white; text-align:center;">
    <div class="section-title">
        <h2 style="color:#e8b74a;">Why Choose Us?</h2>
        <div class="underline"></div>
    </div>
    <p style="max-width:700px; margin:0 auto; font-size:16px; line-height:1.8; opacity:0.85;">
        Lake View Hotel has been serving the Huye community since 2010. We take pride in
        sourcing fresh, local ingredients and delivering an exceptional dining experience.
        Whether you dine in or order online, we guarantee satisfaction every time.
    </p>
    <br>
    <a href="about.php" class="btn-gold" style="margin-top:20px;">Learn More About Us</a>
</div>

<!-- SPECIAL OFFER -->
<div class="section" style="text-align:center; background:#fff3cd;">
    <div class="section-title">
        <h2>&#127881; Today's Special Offer</h2>
        <div class="underline"></div>
    </div>
    <p style="font-size:18px; margin-bottom:20px;">Order any Fish Dish today and get a <strong>Free Fresh
            Juice!</strong></p>
    <a href="menu.php" class="btn-gold">View Menu</a>
</div>

<?php include 'footer.php'; ?>