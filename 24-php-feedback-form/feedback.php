<?php
$submitted = false;
$name = $feedback = '';
$dateTime = date('d-m-Y h:i:s A');
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
  $name = htmlspecialchars(trim($_POST['name'] ?? ''));
  $feedback = htmlspecialchars(trim($_POST['feedback'] ?? ''));
  $submitted = true;
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Feedback Form</title>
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
    input,
    textarea {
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
    <h1>Feedback Form</h1>
    <p>Current Date & Time: <?php echo $dateTime; ?></p>
    <form method="post">
      <label for="name">Name</label>
      <input type="text" id="name" name="name" value="<?php echo $name; ?>">
      <label for="feedback">Feedback</label>
      <textarea id="feedback" name="feedback" rows="4"><?php echo $feedback; ?></textarea>
      <button type="submit">Submit</button>
    </form>
    <?php if ($submitted): ?>
      <div class="result">
        <p><b>Name:</b> <?php echo $name; ?></p>
        <p><b>Feedback:</b> <?php echo $feedback; ?></p>
      </div>
    <?php endif; ?>
  </div>
</body>
</html>