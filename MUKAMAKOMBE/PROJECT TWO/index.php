<?php
include 'config.php';

$success = "";
$error   = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $first_name  = mysqli_real_escape_string($conn, $_POST['first_name']);
    $last_name   = mysqli_real_escape_string($conn, $_POST['last_name']);
    $dob_day     = intval($_POST['dob_day']);
    $dob_month   = mysqli_real_escape_string($conn, $_POST['dob_month']);
    $dob_year    = intval($_POST['dob_year']);
    $email       = mysqli_real_escape_string($conn, $_POST['email']);
    $mobile      = mysqli_real_escape_string($conn, $_POST['mobile']);
    $gender      = mysqli_real_escape_string($conn, $_POST['gender'] ?? '');
    $address     = mysqli_real_escape_string($conn, $_POST['address']);
    $city        = mysqli_real_escape_string($conn, $_POST['city']);
    $pin_code    = mysqli_real_escape_string($conn, $_POST['pin_code']);
    $state       = mysqli_real_escape_string($conn, $_POST['state']);
    $country     = mysqli_real_escape_string($conn, $_POST['country']);

    // Hobbies checkboxes
    $hobbies_arr = $_POST['hobbies'] ?? [];
    $hobbies     = mysqli_real_escape_string($conn, implode(', ', $hobbies_arr));
    $hobbies_other = mysqli_real_escape_string($conn, $_POST['hobbies_other'] ?? '');

    // Qualification
    $qxb  = mysqli_real_escape_string($conn, $_POST['qxb']);
    $qxp  = mysqli_real_escape_string($conn, $_POST['qxp']);
    $qxy  = mysqli_real_escape_string($conn, $_POST['qxy']);
    $qxiib = mysqli_real_escape_string($conn, $_POST['qxiib']);
    $qxiip = mysqli_real_escape_string($conn, $_POST['qxiip']);
    $qxiiy = mysqli_real_escape_string($conn, $_POST['qxiiy']);
    $qgb  = mysqli_real_escape_string($conn, $_POST['qgb']);
    $qgp  = mysqli_real_escape_string($conn, $_POST['qgp']);
    $qgy  = mysqli_real_escape_string($conn, $_POST['qgy']);
    $qmb  = mysqli_real_escape_string($conn, $_POST['qmb']);
    $qmp  = mysqli_real_escape_string($conn, $_POST['qmp']);
    $qmy  = mysqli_real_escape_string($conn, $_POST['qmy']);

    $course = mysqli_real_escape_string($conn, $_POST['course'] ?? '');

    $sql = "INSERT INTO registrations (
        first_name, last_name, dob_day, dob_month, dob_year,
        email, mobile, gender, address, city, pin_code, state, country,
        hobbies, hobbies_other,
        qual_classx_board, qual_classx_percent, qual_classx_year,
        qual_classxii_board, qual_classxii_percent, qual_classxii_year,
        qual_grad_board, qual_grad_percent, qual_grad_year,
        qual_masters_board, qual_masters_percent, qual_masters_year,
        course_applied
    ) VALUES (
        '$first_name','$last_name',$dob_day,'$dob_month',$dob_year,
        '$email','$mobile','$gender','$address','$city','$pin_code','$state','$country',
        '$hobbies','$hobbies_other',
        '$qxb','$qxp','$qxy',
        '$qxiib','$qxiip','$qxiiy',
        '$qgb','$qgp','$qgy',
        '$qmb','$qmp','$qmy',
        '$course'
    )";

    if (mysqli_query($conn, $sql)) {
        $success = "Registration submitted successfully!";
    } else {
        $error = "Error: " . mysqli_error($conn);
    }
}

$months = ["January","February","March","April","May","June",
           "July","August","September","October","November","December"];

$countries = ["Afghanistan","Albania","Algeria","Angola","Argentina","Australia","Austria",
              "Bangladesh","Belgium","Bolivia","Brazil","Burundi","Cambodia","Cameroon","Canada",
              "Chile","China","Colombia","Congo","Croatia","Cuba","Czech Republic","Denmark",
              "DRC","Ecuador","Egypt","Ethiopia","Finland","France","Germany","Ghana","Greece",
              "Guatemala","Hungary","India","Indonesia","Iran","Iraq","Ireland","Israel",
              "Italy","Japan","Jordan","Kenya","Malaysia","Mexico","Morocco","Mozambique",
              "Netherlands","New Zealand","Nigeria","Norway","Pakistan","Peru","Philippines",
              "Poland","Portugal","Romania","Russia","Rwanda","Saudi Arabia","Senegal",
              "South Africa","South Korea","Spain","Sri Lanka","Sudan","Sweden","Switzerland",
              "Tanzania","Thailand","Tunisia","Turkey","Uganda","Ukraine","United Kingdom",
              "United States","Uruguay","Venezuela","Vietnam","Zimbabwe"];

$currentYear = date("Y");
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Student Registration Form</title>
  <style>
    body {
      font-family: "Times New Roman", Times, serif;
      background: #fff;
      color: #000;
      margin: 30px 60px;
      font-size: 15px;
    }

    h2 {
      text-align: center;
      font-size: 20px;
      font-weight: bold;
      text-decoration: underline;
      margin-bottom: 30px;
      letter-spacing: 1px;
    }

    table.main-table {
      width: 100%;
      border-collapse: collapse;
    }

    table.main-table td {
      padding: 7px 10px;
      vertical-align: middle;
    }

    td.label-col {
      width: 200px;
      font-weight: bold;
      vertical-align: top;
      padding-top: 10px;
    }

    input[type="text"],
    input[type="email"],
    input[type="tel"],
    input[type="number"] {
      border: 1px solid #000;
      padding: 3px 5px;
      font-family: inherit;
      font-size: 14px;
      width: 200px;
    }

    textarea {
      border: 1px solid #000;
      padding: 5px;
      font-family: inherit;
      font-size: 14px;
      width: 280px;
      height: 80px;
      resize: none;
    }

    select {
      border: 1px solid #000;
      padding: 2px 4px;
      font-family: inherit;
      font-size: 14px;
      background: #fff;
    }

    /* Qualification table */
    table.qual-table {
      border-collapse: collapse;
      font-size: 14px;
    }

    table.qual-table th {
      font-weight: bold;
      text-align: left;
      padding: 4px 8px;
      border-bottom: 1px solid #000;
    }

    table.qual-table td {
      padding: 4px 6px;
      vertical-align: middle;
    }

    table.qual-table input[type="text"] {
      width: 110px;
      font-size: 13px;
    }

    .qual-note {
      font-size: 12px;
      color: #333;
      text-align: center;
      padding-top: 2px;
    }

    .submit-row {
      text-align: center;
      margin-top: 25px;
    }

    input[type="submit"],
    input[type="reset"] {
      padding: 5px 18px;
      font-size: 14px;
      font-family: inherit;
      margin: 0 5px;
      cursor: pointer;
      border: 1px solid #777;
      background: #e0e0e0;
    }

    .success {
      background: #d4edda;
      color: #155724;
      padding: 10px 15px;
      border: 1px solid #c3e6cb;
      margin-bottom: 20px;
      font-size: 15px;
      text-align: center;
    }

    .error {
      background: #f8d7da;
      color: #721c24;
      padding: 10px 15px;
      border: 1px solid #f5c6cb;
      margin-bottom: 20px;
      font-size: 15px;
      text-align: center;
    }

    .view-link {
      text-align: center;
      margin-top: 15px;
      font-size: 14px;
    }

    .view-link a { color: #000; }
  </style>
</head>
<body>

  <h2>STUDENT REGISTRATION FORM</h2>

  <?php if ($success): ?>
    <div class="success">&#10004; <?= $success ?></div>
  <?php endif; ?>
  <?php if ($error): ?>
    <div class="error">&#10006; <?= $error ?></div>
  <?php endif; ?>

  <form method="POST" action="">
  <table class="main-table">

    <!-- FIRST NAME -->
    <tr>
      <td class="label-col">FIRST NAME</td>
      <td><input type="text" name="first_name" required></td>
    </tr>

    <!-- LAST NAME -->
    <tr>
      <td class="label-col">LAST NAME</td>
      <td><input type="text" name="last_name" required></td>
    </tr>

    <!-- DATE OF BIRTH -->
    <tr>
      <td class="label-col">DATE OF BIRTH</td>
      <td>
        <!-- Day dropdown -->
        <select name="dob_day">
          <option value="">Day &#9660;</option>
          <?php for ($d = 1; $d <= 31; $d++): ?>
            <option value="<?= $d ?>"><?= $d ?></option>
          <?php endfor; ?>
        </select>

        <!-- Month dropdown -->
        <select name="dob_month">
          <option value="">Month &#9660;</option>
          <?php foreach ($months as $m): ?>
            <option value="<?= $m ?>"><?= $m ?></option>
          <?php endforeach; ?>
        </select>

        <!-- Year dropdown -->
        <select name="dob_year">
          <option value="">Year &#9660;</option>
          <?php for ($y = $currentYear - 5; $y >= 1950; $y--): ?>
            <option value="<?= $y ?>"><?= $y ?></option>
          <?php endfor; ?>
        </select>
      </td>
    </tr>

    <!-- EMAIL ID -->
    <tr>
      <td class="label-col">EMAIL ID</td>
      <td><input type="email" name="email" required></td>
    </tr>

    <!-- MOBILE NUMBER -->
    <tr>
      <td class="label-col">MOBILE NUMBER</td>
      <td><input type="tel" name="mobile"></td>
    </tr>

    <!-- GENDER -->
    <tr>
      <td class="label-col">GENDER</td>
      <td>
        Male <input type="radio" name="gender" value="Male">
        &nbsp;&nbsp;
        Female <input type="radio" name="gender" value="Female">
      </td>
    </tr>

    <!-- ADDRESS -->
    <tr>
      <td class="label-col">ADDRESS</td>
      <td><textarea name="address"></textarea></td>
    </tr>

    <!-- CITY -->
    <tr>
      <td class="label-col">CITY</td>
      <td><input type="text" name="city"></td>
    </tr>

    <!-- PIN CODE -->
    <tr>
      <td class="label-col">PIN CODE</td>
      <td><input type="text" name="pin_code"></td>
    </tr>

    <!-- STATE -->
    <tr>
      <td class="label-col">STATE</td>
      <td><input type="text" name="state"></td>
    </tr>

    <!-- COUNTRY -->
    <tr>
      <td class="label-col">COUNTRY</td>
      <td>
        <select name="country" style="width:208px;">
          <option value="India">India</option>
          <?php foreach ($countries as $c): ?>
            <?php if ($c !== 'India'): ?>
              <option value="<?= $c ?>"><?= $c ?></option>
            <?php endif; ?>
          <?php endforeach; ?>
        </select>
      </td>
    </tr>

    <!-- HOBBIES -->
    <tr>
      <td class="label-col">HOBBIES</td>
      <td>
        Drawing <input type="checkbox" name="hobbies[]" value="Drawing">
        &nbsp;
        Singing <input type="checkbox" name="hobbies[]" value="Singing">
        &nbsp;
        Dancing <input type="checkbox" name="hobbies[]" value="Dancing">
        &nbsp;
        Sketching <input type="checkbox" name="hobbies[]" value="Sketching">
        <br>
        Others <input type="checkbox" name="hobbies[]" value="Others">
        <input type="text" name="hobbies_other" style="width:170px;">
      </td>
    </tr>

    <!-- QUALIFICATION -->
    <tr>
      <td class="label-col" style="vertical-align:top; padding-top:12px;">QUALIFICATION</td>
      <td>
        <table class="qual-table">
          <thead>
            <tr>
              <th>Sl.No.</th>
              <th>Examination</th>
              <th>Board</th>
              <th>Percentage</th>
              <th>Year of Passing</th>
            </tr>
          </thead>
          <tbody>
            <tr>
              <td>1</td>
              <td>Class X</td>
              <td><input type="text" name="qxb" maxlength="10"></td>
              <td><input type="text" name="qxp" maxlength="6"></td>
              <td><input type="text" name="qxy" maxlength="4"></td>
            </tr>
            <tr>
              <td>2</td>
              <td>Class XII</td>
              <td><input type="text" name="qxiib" maxlength="10"></td>
              <td><input type="text" name="qxiip" maxlength="6"></td>
              <td><input type="text" name="qxiiy" maxlength="4"></td>
            </tr>
            <tr>
              <td>3</td>
              <td>Graduation</td>
              <td><input type="text" name="qgb" maxlength="10"></td>
              <td><input type="text" name="qgp" maxlength="6"></td>
              <td><input type="text" name="qgy" maxlength="4"></td>
            </tr>
            <tr>
              <td>4</td>
              <td>Masters</td>
              <td><input type="text" name="qmb" maxlength="10"></td>
              <td><input type="text" name="qmp" maxlength="6"></td>
              <td><input type="text" name="qmy" maxlength="4"></td>
            </tr>
            <tr>
              <td colspan="2"></td>
              <td class="qual-note">(10 char max)</td>
              <td class="qual-note">(upto 2 decimal)</td>
              <td></td>
            </tr>
          </tbody>
        </table>
      </td>
    </tr>

    <!-- COURSES APPLIED FOR -->
    <tr>
      <td class="label-col">COURSES<br>APPLIED FOR</td>
      <td>
        BCA <input type="radio" name="course" value="BCA">
        &nbsp;
        B.Com <input type="radio" name="course" value="B.Com">
        &nbsp;
        B.Sc <input type="radio" name="course" value="B.Sc">
        &nbsp;
        B.A <input type="radio" name="course" value="B.A">
      </td>
    </tr>

  </table>

  <!-- SUBMIT / RESET -->
  <div class="submit-row">
    <input type="submit" value="Submit">
    <input type="reset"  value="Reset">
  </div>

  </form>

  <div class="view-link">
    <a href="view_registrations.php">View All Registrations</a>
  </div>

</body>
</html>
