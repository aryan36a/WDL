<?php
$text = 'Hello World';
$reverse = strrev($text);
$length = strlen($text);
$substring = substr($text, 0, 5);
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>String Manipulation</title>
  <style>
    body {
      font-family: Arial, sans-serif;
      background: #f5f7fa;
      padding: 18px;
      margin: 0;
      color: #1f2937;
    }
    .box {
      max-width: 560px;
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
    <h1>PHP String Manipulation</h1>
    <div class="item"><b>Original:</b> <?php echo $text; ?></div>
    <div class="item"><b>Reverse:</b> <?php echo $reverse; ?></div>
    <div class="item"><b>Length:</b> <?php echo $length; ?></div>
    <div class="item"><b>Substring:</b> <?php echo $substring; ?></div>
  </div>
</body>
</html>