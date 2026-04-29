<?php
$name = $email = $project = $dept = '';
$submitted = false;
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
  $name = htmlspecialchars(trim($_POST['name'] ?? ''));
  $email = htmlspecialchars(trim($_POST['email'] ?? ''));
  $project = htmlspecialchars(trim($_POST['project'] ?? ''));
  $dept = htmlspecialchars(trim($_POST['dept'] ?? ''));
  $submitted = true;
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Project Competition Registration</title>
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
    select {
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
    <h1>Project Competition Registration</h1>
    <form method="post">
      <label for="name">Name</label>
      <input type="text" id="name" name="name" value="<?php echo $name; ?>">
      <label for="email">Email</label>
      <input type="email" id="email" name="email" value="<?php echo $email; ?>">
      <label for="project">Project Title</label>
      <input type="text" id="project" name="project" value="<?php echo $project; ?>">
      <label for="dept">Department</label>
      <select id="dept" name="dept">
        <option value="CS">CS</option>
        <option value="IT">IT</option>
        <option value="ENTC">ENTC</option>
      </select>
      <button type="submit">Submit</button>
    </form>
    <?php if ($submitted): ?>
      <div class="result">
        <h3>Submitted Details</h3>
        <p><b>Name:</b> <?php echo $name; ?></p>
        <p><b>Email:</b> <?php echo $email; ?></p>
        <p><b>Project:</b> <?php echo $project; ?></p>
        <p><b>Department:</b> <?php echo $dept; ?></p>
      </div>
    <?php endif; ?>
  </div>
</body>
</html>