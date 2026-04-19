<!DOCTYPE html>
<html lang="en">

<head>
  <meta charset="UTF-8">
  <title>My Web Site</title>
  <style>
    * {
      margin: 0;
      padding: 0;
      box-sizing: border-box;
    }

    body {
      font-family: Times New Roman, serif;
      font-size: 14px;
      background: #fff;
    }

    /* ---- TOP BLUE BAR ---- */
    .top-bar {
      background: #0000cc;
      padding: 5px 8px;
      display: flex;
      align-items: center;
    }

    .top-bar input[type="text"] {
      width: 120px;
      padding: 2px 4px;
      font-size: 13px;
      border: 1px solid #999;
      margin-right: 4px;
    }

    .top-bar input[type="submit"] {
      padding: 2px 8px;
      font-size: 12px;
      cursor: pointer;
      border: 1px solid #999;
      background: #e0e0e0;
    }

    /* ---- MAIN LAYOUT ---- */
    .layout {
      display: flex;
      min-height: calc(100vh - 32px);
    }

    /* ---- LEFT YELLOW SIDEBAR ---- */
    .sidebar {
      background: #ffff00;
      width: 160px;
      min-width: 160px;
      padding: 15px 10px;
    }

    .sidebar ul {
      list-style: disc;
      padding-left: 18px;
    }

    .sidebar ul li {
      margin-bottom: 6px;
    }

    .sidebar ul li a {
      color: #0000cc;
      text-decoration: underline;
      font-size: 14px;
      font-family: Arial, sans-serif;
    }

    .sidebar ul li a:hover {
      text-decoration: none;
    }

    /* ---- MAIN CONTENT ---- */
    .content {
      flex: 1;
      padding: 15px 20px;
      border-left: 1px solid #ccc;
    }

    .content h1 {
      text-align: center;
      font-size: 20px;
      font-weight: bold;
      margin-bottom: 15px;
      font-family: Arial, sans-serif;
    }

    .content img {
      display: block;
      width: 200px;
      margin: 0 0 15px 10px;
      float: left;
    }

    .content p {
      font-size: 14px;
      line-height: 1.6;
      text-align: justify;
      color: #000;
      overflow: hidden;
    }
  </style>
</head>

<body>

  <!-- TOP BLUE BAR -->
  <div class="top-bar">
    <input type="text" name="search" placeholder="">
    <input type="submit" value="Search...">
  </div>

  <!-- MAIN LAYOUT -->
  <div class="layout">

    <!-- LEFT YELLOW SIDEBAR -->
    <div class="sidebar">
      <ul>
        <li><a href="#">Home</a></li>
        <li><a href="#">About us</a></li>
        <li><a href="#">Contact us</a></li>
        <li><a href="#">Doc</a></li>
      </ul>
    </div>

    <!-- MAIN CONTENT -->
    <div class="content">
      <h1>My Web site</h1>

      <!-- placeholder image using a colored block to represent the product image -->
      <img src="OK.jpg" alt="Product Image" width="200" height="160"><br><br><br><br><br><br><br><br> <br><br><br>

      <p>
        As the software industry moves into the second decade of the 21st century, software quality is
        increasingly becoming essential to all businesses and knowledge of software testing is becoming
        necessary for all software engineers. The course focus on the theoretical concepts of Software
        Testing with high emphasis on inclusion of the practical context which is equally needed to
        prepare the learner for the demands of this field in the workplace.
      </p>
    </div>

  </div>

</body>

</html>