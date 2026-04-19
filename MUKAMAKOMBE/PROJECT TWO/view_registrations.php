<?php
include 'config.php';
$result = mysqli_query($conn, "SELECT * FROM registrations ORDER BY registered_at DESC");
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>View Registrations</title>
  <style>
    body { font-family: Arial, sans-serif; background: #f4f4f4; padding: 25px; font-size: 13px; }
    h2 { color: #2c3e50; margin-bottom: 15px; }
    .back { display: inline-block; margin-bottom: 15px; color: #3498db; text-decoration: none; font-size: 14px; }
    .count { color: #666; margin-bottom: 15px; }
    .wrap { overflow-x: auto; }
    table { width: 100%; border-collapse: collapse; background: white; box-shadow: 0 2px 8px rgba(0,0,0,0.1); }
    th { background: #2c3e50; color: white; padding: 10px 12px; text-align: left; white-space: nowrap; font-size: 12px; }
    td { padding: 8px 12px; border-bottom: 1px solid #ecf0f1; white-space: nowrap; font-size: 12px; }
    tr:hover td { background: #f9f9f9; }
    .section-header td { background: #ecf0f1; font-weight: bold; color: #2c3e50; font-size: 11px; text-transform: uppercase; letter-spacing: 1px; }
  </style>
</head>
<body>
  <a class="back" href="index.php">&#8592; Back to Registration Form</a>
  <h2>Student Registrations</h2>
  <p class="count">Total records: <?= mysqli_num_rows($result) ?></p>
  <div class="wrap">
  <table>
    <thead>
      <tr>
        <th>#</th>
        <th>First Name</th>
        <th>Last Name</th>
        <th>Date of Birth</th>
        <th>Email</th>
        <th>Mobile</th>
        <th>Gender</th>
        <th>Address</th>
        <th>City</th>
        <th>Pin Code</th>
        <th>State</th>
        <th>Country</th>
        <th>Hobbies</th>
        <th>Hobbies Other</th>
        <th>Class X Board</th>
        <th>Class X %</th>
        <th>Class X Year</th>
        <th>Class XII Board</th>
        <th>Class XII %</th>
        <th>Class XII Year</th>
        <th>Graduation Board</th>
        <th>Graduation %</th>
        <th>Graduation Year</th>
        <th>Masters Board</th>
        <th>Masters %</th>
        <th>Masters Year</th>
        <th>Course Applied</th>
        <th>Registered At</th>
      </tr>
    </thead>
    <tbody>
      <?php if (mysqli_num_rows($result) == 0): ?>
        <tr><td colspan="28" style="text-align:center;padding:20px;color:#999;">No registrations yet.</td></tr>
      <?php else: ?>
        <?php while ($r = mysqli_fetch_assoc($result)): ?>
          <tr>
            <td><?= $r['id'] ?></td>
            <td><?= htmlspecialchars($r['first_name']) ?></td>
            <td><?= htmlspecialchars($r['last_name']) ?></td>
            <td><?= $r['dob_day'] . ' ' . $r['dob_month'] . ' ' . $r['dob_year'] ?></td>
            <td><?= htmlspecialchars($r['email']) ?></td>
            <td><?= htmlspecialchars($r['mobile']) ?></td>
            <td><?= htmlspecialchars($r['gender']) ?></td>
            <td><?= htmlspecialchars($r['address']) ?></td>
            <td><?= htmlspecialchars($r['city']) ?></td>
            <td><?= htmlspecialchars($r['pin_code']) ?></td>
            <td><?= htmlspecialchars($r['state']) ?></td>
            <td><?= htmlspecialchars($r['country']) ?></td>
            <td><?= htmlspecialchars($r['hobbies']) ?></td>
            <td><?= htmlspecialchars($r['hobbies_other']) ?></td>
            <td><?= htmlspecialchars($r['qual_classx_board']) ?></td>
            <td><?= htmlspecialchars($r['qual_classx_percent']) ?></td>
            <td><?= htmlspecialchars($r['qual_classx_year']) ?></td>
            <td><?= htmlspecialchars($r['qual_classxii_board']) ?></td>
            <td><?= htmlspecialchars($r['qual_classxii_percent']) ?></td>
            <td><?= htmlspecialchars($r['qual_classxii_year']) ?></td>
            <td><?= htmlspecialchars($r['qual_grad_board']) ?></td>
            <td><?= htmlspecialchars($r['qual_grad_percent']) ?></td>
            <td><?= htmlspecialchars($r['qual_grad_year']) ?></td>
            <td><?= htmlspecialchars($r['qual_masters_board']) ?></td>
            <td><?= htmlspecialchars($r['qual_masters_percent']) ?></td>
            <td><?= htmlspecialchars($r['qual_masters_year']) ?></td>
            <td><?= htmlspecialchars($r['course_applied']) ?></td>
            <td><?= $r['registered_at'] ?></td>
          </tr>
        <?php endwhile; ?>
      <?php endif; ?>
    </tbody>
  </table>
  </div>
</body>
</html>
