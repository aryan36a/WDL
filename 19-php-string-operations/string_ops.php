<?php
$str = '000056.8';
$upper = 'welcome to php';
$lower = 'WELCOME TO PHP';
$first = 'student';
$words = 'php string operations';
$trimmed = ltrim($str, '0');
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>String Operations</title>
  <style>
    body {
      font-family: Arial, sans-serif;
      background: #f5f7fa;
      padding: 18px;
      margin: 0;
      color: #1f2937;
    }
    .box {
      max-width: 720px;
      margin: 0 auto;
      background: white;
      padding: 22px;
      border: 1px solid #dbe3ea;
    }
    h1 {
      color: #234e70;
      margin-top: 0;
    }
    .item {
      margin-top: 10px;
      padding: 10px;
      background: #fbfcfe;
      border: 1px solid #dbe3ea;
    }
  </style>
</head>
<body>
  <div class="box">
    <h1>PHP String Operations</h1>
    <div class="item">Uppercase: <?php echo strtoupper($upper); ?></div>
    <div class="item">Lowercase: <?php echo strtolower($lower); ?></div>
    <div class="item">First Character Uppercase: <?php echo ucfirst($first); ?></div>
    <div class="item">First Letter of Every Word: <?php echo ucwords($words); ?></div>
    <div class="item">Remove Leading Zeroes: <?php echo $trimmed; ?></div>
    <div class="item">Reverse: <?php echo strrev($first); ?></div>
    <div class="item">Length: <?php echo strlen($first); ?></div>
    <div class="item">Substring: <?php echo substr($first, 0, 4); ?></div>
  </div>
</body>
</html>