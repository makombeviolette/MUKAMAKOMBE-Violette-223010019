<?php
include 'config.php';
$page_title = "Contact Us";

$success = "";
$error = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $full_name = mysqli_real_escape_string($conn, $_POST['full_name']);
    $email = mysqli_real_escape_string($conn, $_POST['email']);
    $phone = mysqli_real_escape_string($conn, $_POST['phone']);
    $location = mysqli_real_escape_string($conn, $_POST['location']);
    $message = mysqli_real_escape_string($conn, $_POST['message']);

    if (empty($full_name) || empty($email) || empty($message)) {
        $error = "Please fill in all required fields.";
    } else {
        $sql = "INSERT INTO messages (full_name, email, phone, location, message)
                VALUES ('$full_name','$email','$phone','$location','$message')";
        if (mysqli_query($conn, $sql)) {
            $success = "Your message has been sent! We will get back to you soon.";
        } else {
            $error = "Error: " . mysqli_error($conn);
        }
    }
}

include 'header.php';
?>

<div class="section" style="background:#f8f9fa;">
    <div class="section-title">
        <h2>&#128222; Contact Us</h2>
        <div class="underline"></div>
        <p style="margin-top:10px; color:#666;">We'd love to hear from you</p>
    </div>

    <!-- CONTACT INFO CARDS -->
    <div class="features" style="background:transparent; padding:0 0 40px 0;">
        <div class="feature-card">
            <div class="icon">&#128205;</div>
            <h3>Address</h3>
            <p>KN 5 Ave, Huye District<br>Southern Province, Rwanda</p>
        </div>
        <div class="feature-card">
            <div class="icon">&#128222;</div>
            <h3>Phone</h3>
            <p>+250 788 000 000<br>+250 722 000 000</p>
        </div>
        <div class="feature-card">
            <div class="icon">&#128231;</div>
            <h3>Email</h3>
            <p>info@lakeviewhotel.rw<br>orders@lakeviewhotel.rw</p>
        </div>
        <div class="feature-card">
            <div class="icon">&#128336;</div>
            <h3>Working Hours</h3>
            <p>Mon–Sun<br>7:00 AM – 10:00 PM</p>
        </div>
    </div>

    <!-- CONTACT FORM -->
    <div class="form-wrapper">
        <h3 style="margin-bottom:20px; color:#1a1a2e;">Send us a Message</h3>

            <?php if ($success): ?>
            <div class="alert-success">&#10004;
                <?= $success ?>
            </div>
            <?php endif; ?>
            <?php if ($error): ?>
            <div class="alert-error">&#10006;
                <?= $error ?>
            </div>
            <?php endif; ?>

        <form method="POST" action="">
            <div class="form-group">
                <label>Full Name *</label>
                <input type="text" name="full_name" placeholder="Your full name" required>
            </div>

            <div class="form-group">
                <label>Email Address *</label>
                <input type="email" name="email" placeholder="your@email.com" required>
            </div>

            <div class="form-group">
                <label>Phone Number</label>
                <input type="tel" name="phone" placeholder="07X XXX XXXX">
            </div>

            <div class="form-group">
                <label>Your Location</label>
                <input type="text" name="location" placeholder="e.g. Huye, Butare">
            </div>

            <div class="form-group">
                <label>Message *</label>
                <textarea name="message" rows="5" placeholder="Write your message here..." required></textarea>
            </div>

            <button type="submit" class="btn-submit">&#128140; Send Message</button>
        </form>
    </div>
</div>

<?php include 'footer.php'; ?>