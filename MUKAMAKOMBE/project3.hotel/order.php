<?php
include 'config.php';
$page_title = "Order Food";

$success = "";
$error = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $full_name = mysqli_real_escape_string($conn, $_POST['full_name']);
    $email = mysqli_real_escape_string($conn, $_POST['email']);
    $phone = mysqli_real_escape_string($conn, $_POST['phone']);
    $menu_item = mysqli_real_escape_string($conn, $_POST['menu_item']);
    $address = mysqli_real_escape_string($conn, $_POST['address']);
    $order_date = mysqli_real_escape_string($conn, $_POST['order_date']);

    if (empty($full_name) || empty($email) || empty($phone) || empty($menu_item) || empty($address) || empty($order_date)) {
        $error = "Please fill in all required fields.";
    } else {
        $sql = "INSERT INTO orders (full_name, email, phone, menu_item, address, order_date)
                VALUES ('$full_name','$email','$phone','$menu_item','$address','$order_date')";
        if (mysqli_query($conn, $sql)) {
            $success = "Your order has been placed successfully! We will contact you shortly.";
        } else {
            $error = "Error: " . mysqli_error($conn);
        }
    }
}

$menu_items = [
    "Fish Dishes" => ["Grilled Tilapia - 5,000 RWF", "Fried Nile Perch - 4,500 RWF", "Fish Stew - 3,500 RWF", "Smoked Sambaza - 2,000 RWF", "Fish & Chips - 4,000 RWF"],
    "Drinks" => ["Primus Beer - 1,000 RWF", "Mutzig Beer - 1,200 RWF", "Coca-Cola - 600 RWF", "Mineral Water - 400 RWF", "Iced Tea - 800 RWF"],
    "Fresh Juices" => ["Passion Fruit Juice - 1,000 RWF", "Mango Juice - 1,000 RWF", "Pineapple Juice - 1,000 RWF", "Avocado Smoothie - 1,500 RWF", "Mixed Fruit - 1,200 RWF"],
    "Main Dishes" => ["Brochette (Beef) - 3,000 RWF", "Grilled Chicken - 6,000 RWF", "Ugali & Beans - 1,500 RWF", "Mixed Fries - 2,000 RWF", "Vegetable Rice - 2,500 RWF"],
];

include 'header.php';
?>

<div class="section" style="background:#f8f9fa;">
    <div class="section-title">
        <h2>&#127869; Order Food Online</h2>
        <div class="underline"></div>
        <p style="margin-top:10px; color:#666;">Fill in your details and we'll deliver to your door</p>
    </div>

    <div class="form-wrapper">
        <?php if ($success): ?>
            <div class="alert-success">&#10004; <?= $success ?></div>
        <?php endif; ?>
        <?php if ($error): ?>
            <div class="alert-error">&#10006; <?= $error ?></div>
        <?php endif; ?>

        <form method="POST" action="">

            <div class="form-group">
                <label>Full Name *</label>
                <input type="text" name="full_name" placeholder="e.g. Jean Claude HABIMANA" required>
            </div>

            <div class="form-group">
                <label>Email Address *</label>
                <input type="email" name="email" placeholder="your@email.com" required>
            </div>

            <div class="form-group">
                <label>Phone Number *</label>
                <input type="tel" name="phone" placeholder="07X XXX XXXX" required>
            </div>

            <div class="form-group">
                <label>Select Menu Item *</label>
                <select name="menu_item" required>
                    <option value="">-- Choose your dish --</option>
                    <?php foreach ($menu_items as $category => $items): ?>
                        <optgroup label="<?= $category ?>">
                            <?php foreach ($items as $item): ?>
                                <option value="<?= htmlspecialchars($item) ?>"><?= htmlspecialchars($item) ?></option>
                            <?php endforeach; ?>
                        </optgroup>
                    <?php endforeach; ?>
                </select>
            </div>

            <div class="form-group">
                <label>Delivery Address *</label>
                <input type="text" name="address" placeholder="Street, Sector, District" required>
            </div>

            <div class="form-group">
                <label>Delivery Date *</label>
                <input type="date" name="order_date" min="<?= date('Y-m-d') ?>" required>
            </div>

            <button type="submit" class="btn-submit">&#128666; Place Order</button>
        </form>
    </div>
</div>

<?php include 'footer.php'; ?>