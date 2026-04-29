<?php
$name = '';
$marks = array();
$total = 0;
$average = 0;
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
  $name = ucwords(strtolower(trim($_POST['name'] ?? '')));
  $marks = array((int)($_POST['m1'] ?? 0), (int)($_POST['m2'] ?? 0), (int)($_POST['m3'] ?? 0));
  $total = array_sum($marks);
  $average = $total / count($marks);
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Student Marks Processing</title>
  <style>
    body {
      font-family: Arial, sans-serif;
      background: #f5f7fa;
      padding: 18px;
      margin: 0;
      color: #1f2937;
    }
    .box {
      max-width: 620px;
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
      margin-top: 14px;
      background: #fbfcfe;
      padding: 12px;
      border: 1px solid #dbe3ea;
    }
  </style>
</head>
<body>
  <div class="box">
    <h1>Student Marks Form</h1>
    <form method="post">
      <label for="name">Student Name</label>
      <input type="text" id="name" name="name">
      <label for="m1">Mark 1</label>
      <input type="number" id="m1" name="m1">
      <label for="m2">Mark 2</label>
      <input type="number" id="m2" name="m2">
      <label for="m3">Mark 3</label>
      <input type="number" id="m3" name="m3">
      <button type="submit">Process</button>
    </form>
    <?php if ($_SERVER['REQUEST_METHOD'] === 'POST'): ?>
      <div class="result">
        <p><b>Name:</b> <?php echo $name; ?></p>
        <p><b>Total:</b> <?php echo $total; ?></p>
        <p><b>Average:</b> <?php echo number_format($average, 2); ?></p>
      </div>
    <?php endif; ?>
  </div>
</body>
</html>