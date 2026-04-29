<?php
$rollNumbers = array(101, 102, 103, 104, 105);
$result = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
  $roll = (int)($_POST['roll'] ?? 0);
  $result = in_array($roll, $rollNumbers) ? 'Roll number found.' : 'Roll number not found.';
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Array Search</title>
  <style>
    body {
      font-family: Arial, sans-serif;
      background: #f5f7fa;
      padding: 18px;
      margin: 0;
      color: #1f2937;
    }
    .box {
      max-width: 520px;
      margin: 0 auto;
      background: white;
      padding: 22px;
      border: 1px solid #dbe3ea;
    }
    h1 {
      color: #234e70;
      margin-top: 0;
    }
    label {
      display: block;
      margin-top: 10px;
      font-weight: 600;
    }
    input {
      width: 100%;
      padding: 9px;
      margin-top: 6px;
      border: 1px solid #cbd5e1;
    }
    button {
      margin-top: 12px;
      padding: 10px 16px;
      border: 1px solid #334155;
      background: #e2e8f0;
      cursor: pointer;
    }
    .result {
      margin-top: 12px;
      background: #fbfcfe;
      padding: 10px;
      border: 1px solid #dbe3ea;
    }
  </style>
</head>
<body>
  <div class="box">
    <h1>Search Roll Number</h1>
    <form method="post">
      <label for="roll">Enter Roll Number</label>
      <input type="number" id="roll" name="roll">
      <button type="submit">Search</button>
    </form>
    <?php if ($result !== ''): ?>
      <div class="result"><?php echo $result; ?></div>
    <?php endif; ?>
  </div>
</body>
</html>