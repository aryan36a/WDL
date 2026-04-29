<?php
$dateTime = date('d-m-Y h:i:s A');
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Dashboard Greeting</title>
  <style>
    body {
      font-family: Arial, sans-serif;
      background: #f5f7fa;
      padding: 18px;
      margin: 0;
      color: #1f2937;
    }
    .box {
      max-width: 700px;
      margin: 0 auto;
      background: white;
      padding: 22px;
      border: 1px solid #dbe3ea;
      text-align: center;
    }
    h1 {
      color: #234e70;
      margin-top: 0;
    }
    .time {
      font-size: 18px;
      color: #475569;
      font-weight: bold;
    }
  </style>
</head>
<body>
  <div class="box">
    <h1>Welcome to the Dashboard</h1>
    <p>Good day, student! This is a simple greeting page.</p>
    <p class="time">Current Date & Time: <?php echo $dateTime; ?></p>
  </div>
</body>
</html>