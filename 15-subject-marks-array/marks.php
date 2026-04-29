<?php
$marks = array('Maths' => 78, 'Science' => 88, 'English' => 82, 'Computer' => 91);
$max = max($marks);
$total = array_sum($marks);
$percentage = $total / (count($marks) * 100) * 100;
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Subject Marks</title>
  <style>
    body {
      font-family: Arial, sans-serif;
      background: #f5f7fa;
      padding: 18px;
      margin: 0;
      color: #1f2937;
    }
    .box {
      max-width: 600px;
      margin: 0 auto;
      background: white;
      padding: 22px;
      border: 1px solid #dbe3ea;
    }
    h1 {
      color: #234e70;
      margin-top: 0;
    }
    table {
      width: 100%;
      border-collapse: collapse;
      margin-top: 12px;
    }
    th,
    td {
      border: 1px solid #dbe3ea;
      padding: 10px;
      text-align: left;
    }
    th {
      background: #edf4fb;
    }
  </style>
</head>
<body>
  <div class="box">
    <h1>Marks in Array</h1>
    <table>
      <tr>
        <th>Subject</th>
        <th>Marks</th>
      </tr>
      <?php foreach ($marks as $subject => $mark): ?>
        <tr>
          <td><?php echo $subject; ?></td>
          <td><?php echo $mark; ?></td>
        </tr>
      <?php endforeach; ?>
    </table>
    <p><b>Maximum Marks:</b> <?php echo $max; ?></p>
    <p><b>Student Percentage:</b> <?php echo number_format($percentage, 2); ?>%</p>
  </div>
</body>
</html>