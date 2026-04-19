<?php
include 'config.php';
$page_title = "Admin Login";

$error = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
  $username = mysqli_real_escape_string($conn, $_POST['username']);
  $password = MD5($_POST['password']);

  $sql = "SELECT * FROM admin_users WHERE username='$username' AND password='$password'";
  $result = mysqli_query($conn, $sql);

  if (mysqli_num_rows($result) == 1) {
    $_SESSION['admin_logged_in'] = true;
    $_SESSION['admin_username'] = $username;
    header("Location: admin.php");
    exit();
  } else {
    $error = "Invalid username or password.";
  }
}

include 'header.php';
?>

<div class="section"
  style="background:#f8f9fa; min-height:70vh; display:flex; align-items:center; justify-content:center;">
  <div class="form-wrapper" style="width:100%; max-width:420px;">
    <div style="text-align:center; margin-bottom:25px;">
      <div style="font-size:50px;">&#128274;</div>
      <h2 style="color:#1a1a2e; margin-top:10px;">Admin Login</h2>
      <p style="color:#999; font-size:14px;">Login to view customer orders</p>
    </div>

    <?php if ($error): ?>
      <div class="alert-error">&#10006;
        <?= $error ?>
      </div>
    <?php endif; ?>

    <form method="POST" action="">
      <div class="form-group">
        <label>Username</label>
        <input type="text" name="username" placeholder="Enter username" required>
      </div>
      <div class="form-group">
        <label>Password</label>
        <input type="password" name="password" placeholder="Enter password" required>
      </div>
      <button type="submit" class="btn-submit">&#128274; Login</button>
    </form>

    <p style="margin-top:15px; font-size:12px; color:#999; text-align:center;">
      Default: username = <strong>admin</strong> / password = <strong>admin123</strong>
    </p>
  </div>
</div>

<?php include 'footer.php'; ?>