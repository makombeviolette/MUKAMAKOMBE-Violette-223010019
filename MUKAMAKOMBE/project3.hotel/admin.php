<?php
include 'config.php';
$page_title = "Admin Panel";

// Protect this page - must be logged in
if (!isset($_SESSION['admin_logged_in'])) {
    header("Location: login.php");
    exit();
}

// Fetch all orders
$orders = mysqli_query($conn, "SELECT * FROM orders ORDER BY ordered_at DESC");
$messages = mysqli_query($conn, "SELECT * FROM messages ORDER BY sent_at DESC");

include 'header.php';
?>

<div class="section">
    <div class="section-title">
        <h2>&#128274; Admin Panel</h2>
        <div class="underline"></div>
        <p style="margin-top:10px; color:#666;">Welcome,
            <strong><?= htmlspecialchars($_SESSION['admin_username']) ?></strong> &nbsp;|&nbsp; <a href="logout.php"
                style="color:#e74c3c;">Logout</a></p>
    </div>

    <!-- TAB BUTTONS -->
    <div style="display:flex; gap:10px; margin-bottom:25px;">
        <button onclick="showTab('orders')" id="btn-orders"
            style="padding:10px 25px; background:#1a1a2e; color:#e8b74a; border:none; border-radius:6px; cursor:pointer; font-size:15px;">&#128666;
            Customer Orders (<?= mysqli_num_rows($orders) ?>)</button>
        <button onclick="showTab('messages')" id="btn-messages"
            style="padding:10px 25px; background:#ddd; color:#333; border:none; border-radius:6px; cursor:pointer; font-size:15px;">&#128140;
            Contact Messages (<?= mysqli_num_rows($messages) ?>)</button>
    </div>

    <!-- ORDERS TABLE -->
    <div id="tab-orders">
        <h3 style="margin-bottom:15px; color:#1a1a2e;">Customer Food Orders</h3>
        <div style="overflow-x:auto;">
            <table class="admin-table">
                <thead>
                    <tr>
                        <th>#</th>
                        <th>Full Name</th>
                        <th>Email</th>
                        <th>Phone</th>
                        <th>Menu Item</th>
                        <th>Address</th>
                        <th>Order Date</th>
                        <th>Ordered At</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if (mysqli_num_rows($orders) == 0): ?>
                        <tr>
                            <td colspan="8" style="text-align:center; padding:25px; color:#999;">No orders yet.</td>
                        </tr>
                    <?php else: ?>
                        <?php while ($row = mysqli_fetch_assoc($orders)): ?>
                            <tr>
                                <td><?= $row['id'] ?></td>
                                <td><?= htmlspecialchars($row['full_name']) ?></td>
                                <td><?= htmlspecialchars($row['email']) ?></td>
                                <td><?= htmlspecialchars($row['phone']) ?></td>
                                <td><?= htmlspecialchars($row['menu_item']) ?></td>
                                <td><?= htmlspecialchars($row['address']) ?></td>
                                <td><?= $row['order_date'] ?></td>
                                <td><?= $row['ordered_at'] ?></td>
                            </tr>
                        <?php endwhile; ?>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>

    <!-- MESSAGES TABLE -->
    <div id="tab-messages" style="display:none;">
        <h3 style="margin-bottom:15px; color:#1a1a2e;">Contact Messages</h3>
        <div style="overflow-x:auto;">
            <table class="admin-table">
                <thead>
                    <tr>
                        <th>#</th>
                        <th>Full Name</th>
                        <th>Email</th>
                        <th>Phone</th>
                        <th>Location</th>
                        <th>Message</th>
                        <th>Sent At</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if (mysqli_num_rows($messages) == 0): ?>
                        <tr>
                            <td colspan="7" style="text-align:center; padding:25px; color:#999;">No messages yet.</td>
                        </tr>
                    <?php else: ?>
                        <?php while ($row = mysqli_fetch_assoc($messages)): ?>
                            <tr>
                                <td><?= $row['id'] ?></td>
                                <td><?= htmlspecialchars($row['full_name']) ?></td>
                                <td><?= htmlspecialchars($row['email']) ?></td>
                                <td><?= htmlspecialchars($row['phone']) ?></td>
                                <td><?= htmlspecialchars($row['location']) ?></td>
                                <td style="max-width:300px;"><?= htmlspecialchars($row['message']) ?></td>
                                <td><?= $row['sent_at'] ?></td>
                            </tr>
                        <?php endwhile; ?>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

<script>
    function showTab(tab) {
        document.getElementById('tab-orders').style.display = (tab === 'orders') ? 'block' : 'none';
        document.getElementById('tab-messages').style.display = (tab === 'messages') ? 'block' : 'none';
        document.getElementById('btn-orders').style.background = (tab === 'orders') ? '#1a1a2e' : '#ddd';
        document.getElementById('btn-orders').style.color = (tab === 'orders') ? '#e8b74a' : '#333';
        document.getElementById('btn-messages').style.background = (tab === 'messages') ? '#1a1a2e' : '#ddd';
        document.getElementById('btn-messages').style.color = (tab === 'messages') ? '#e8b74a' : '#333';
    }
</script>

<?php include 'footer.php'; ?>