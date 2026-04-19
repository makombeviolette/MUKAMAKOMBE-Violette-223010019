<?php
include 'config.php';
$page_title = "Gallery";
include 'header.php';
?>

<div class="section">
    <div class="section-title">
        <h2>&#128247; Our Food Gallery</h2>
        <div class="underline"></div>
        <p style="margin-top:10px; color:#666;">Click on any image to order that dish!</p>
    </div>

    <div class="gallery-grid">

        <!-- Image 1 -->
        <a href="order.php" class="gallery-item" style="background:#2d5a27;" title="Click to order Grilled Tilapia">
            <span>&#127995;</span>
            <div class="overlay">&#127869; Grilled Tilapia<br><small>Click to Order</small></div>
        </a>

        <!-- Image 2 -->
        <a href="order.php" class="gallery-item" style="background:#7b3f00;" title="Click to order Brochette">
            <span>&#128293;</span>
            <div class="overlay">&#128293; Beef Brochette<br><small>Click to Order</small></div>
        </a>

        <!-- Image 3 -->
        <a href="order.php" class="gallery-item" style="background:#ff8c00;" title="Click to order Fresh Juice">
            <span>&#127815;</span>
            <div class="overlay">&#127815; Fresh Mango Juice<br><small>Click to Order</small></div>
        </a>

        <!-- Image 4 -->
        <a href="order.php" class="gallery-item" style="background:#8b0000;" title="Click to order Grilled Chicken">
            <span>&#127831;</span>
            <div class="overlay">&#127831; Grilled Chicken<br><small>Click to Order</small></div>
        </a>

        <!-- Image 5 -->
        <a href="order.php" class="gallery-item" style="background:#1a5276;" title="Click to order Fish &amp; Chips">
            <span>&#127869;</span>
            <div class="overlay">&#127869; Fish &amp; Chips<br><small>Click to Order</small></div>
        </a>

        <!-- Image 6 -->
        <a href="order.php" class="gallery-item" style="background:#117a65;" title="Click to order Avocado Smoothie">
            <span>&#129361;</span>
            <div class="overlay">&#129361; Avocado Smoothie<br><small>Click to Order</small></div>
        </a>

        <!-- Image 7 -->
        <a href="order.php" class="gallery-item" style="background:#6c3483;" title="Click to order Passion Fruit Juice">
            <span>&#128159;</span>
            <div class="overlay">&#128159; Passion Fruit Juice<br><small>Click to Order</small></div>
        </a>

        <!-- Image 8 -->
        <a href="order.php" class="gallery-item" style="background:#1e8449;" title="Click to order Vegetable Rice">
            <span>&#127809;</span>
            <div class="overlay">&#127809; Vegetable Rice<br><small>Click to Order</small></div>
        </a>

    </div>

    <div style="text-align:center; margin-top:35px;">
        <a href="menu.php" class="btn-gold">&#128203; View Full Menu</a>
    </div>
</div>

<?php include 'footer.php'; ?>  