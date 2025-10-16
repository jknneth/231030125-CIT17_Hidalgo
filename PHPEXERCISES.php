<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>PHP Exercises</title>
<style>
  body {
    font-family: "Segoe UI", Helvetica, sans-serif;
    background: <?= isset($_POST['bgcolor']) ? $_POST['bgcolor'] : '#cfe2f3' ?>;
    margin: 0;
    padding: 30px;
    transition: background 0.3s ease;
  }
  .container {
    display: flex;
    flex-wrap: wrap;
    justify-content: center;
  }
  .card {
    background: <?= isset($_POST['cardcolor']) ? $_POST['cardcolor'] : '#fff6d5' ?>;
    border-radius: 18px;
    box-shadow: 0 6px 15px rgba(0,0,0,0.15);
    padding: 18px;
    width: 320px;
    margin: 15px;
    transition: transform 0.2s, background 0.3s ease;
  }
  .card:hover { transform: scale(1.03); }
  input[type="text"], input[type="number"], input[type="color"] {
    width: 90%;
    padding: 6px;
    margin-top: 5px;
    border-radius: 6px;
    border: 1px solid #bbb;
  }
  input[type="submit"] {
    margin-top: 10px;
    background: #6fa8dc;
    color: white;
    border: none;
    border-radius: 6px;
    padding: 6px 12px;
    cursor: pointer;
  }
  h1, h2 { text-align:center; color:#333; }
  .back {
    text-align:center;
    margin-bottom:20px;
  }
  .back a {
    text-decoration:none;
    background:#6fa8dc;
    color:white;
    padding:8px 14px;
    border-radius:6px;
  }
</style>
</head>
<body>

<?php
$exercise = $_GET['exercise'] ?? 'all';
?>

<div class="back">
  <a href="index.php">← Back to Dashboard</a>
</div>

<h1>PHP Exercise <?= ($exercise != 'all') ? "#$exercise" : "List" ?></h1>

<div class="container">

<!-- 1. Introduce Yourself -->
<?php if ($exercise == '1' || $exercise == 'all') { ?>
<div class="card">
<h2>1. Introduce Yourself</h2>
<form method="post">
  Name: <input type="text" name="name"><br>
  Age: <input type="number" name="age"><br>
  Hobby: <input type="text" name="hobby"><br>
  Favorite Color: <input type="color" name="favcolor" value="#ff0000"><br>
  <input type="submit" name="intro_submit" value="Show">
</form>
<?php
if(isset($_POST['intro_submit'])){
  $name = $_POST['name'] ?: 'Anonymous';
  $age = $_POST['age'] ?: 'unknown';
  $hobby = $_POST['hobby'] ?: 'many things';
  $favcolor = $_POST['favcolor'] ?: '#000000';
  echo "<p>Hello, I'm <strong>$name</strong>, $age years old. I like <strong>$hobby</strong>.</p>";
  echo "<p>My favorite color is <span style='color:$favcolor; font-weight:bold;'>this color!</span></p>";
}
?>
</div>
<?php } ?>

<!-- 2. Simple Math -->
<?php if ($exercise == '2' || $exercise == 'all') { ?>
<div class="card">
<h2>2. Simple Math</h2>
<form method="post">
  Number A: <input type="number" step="any" name="a"><br>
  Number B: <input type="number" step="any" name="b"><br>
  <input type="submit" name="math_submit" value="Calculate">
</form>
<?php
if(isset($_POST['math_submit'])){
  $a = floatval($_POST['a']);
  $b = floatval($_POST['b']);
  echo "<p><strong>Results:</strong></p>";
  echo "<p>Addition: " . ($a + $b) . "</p>";
  echo "<p>Subtraction: " . ($a - $b) . "</p>";
  echo "<p>Multiplication: " . ($a * $b) . "</p>";
  echo "<p>Division: " . ($b != 0 ? $a / $b : '❌ Cannot divide by zero') . "</p>";
}
?>
</div>
<?php } ?>

<!-- 3. BMI Calculator -->
<?php if ($exercise == '3' || $exercise == 'all') { ?>
<div class="card">
<h2>3. BMI Calculator</h2>
<form method="post">
  Weight (kg): <input type="number" step="0.1" name="w"><br>
  Height (m): <input type="number" step="0.01" name="h"><br>
  <input type="submit" name="bmi_submit" value="Compute">
</form>
<?php
if(isset($_POST['bmi_submit'])){
  $w=$_POST['w']; $h=$_POST['h'];
  if($h>0){
    $bmi=$w/($h*$h);
    if($bmi < 18.5) $status = "Underweight";
    elseif($bmi < 25) $status = "Normal";
    elseif($bmi < 30) $status = "Overweight";
    else $status = "Obese";
    echo "<p>Your BMI: <strong>" . number_format($bmi,2) . "</strong></p>";
    echo "<p>Status: <strong>$status</strong></p>";
  }
}
?>
</div>
<?php } ?>

<!-- 6. Grade Calculator -->
<?php if ($exercise == '6' || $exercise == 'all') { ?>
<div class="card">
<h2>6. Grade Calculator</h2>
<form method="post">
  Subject 1: <input type="number" name="s1" min="0" max="100"><br>
  Subject 2: <input type="number" name="s2" min="0" max="100"><br>
  Subject 3: <input type="number" name="s3" min="0" max="100"><br>
  Subject 4: <input type="number" name="s4" min="0" max="100"><br>
  Subject 5: <input type="number" name="s5" min="0" max="100"><br>
  <input type="submit" name="grade_submit" value="Compute">
</form>
<?php
if(isset($_POST['grade_submit'])){
  $scores = [$_POST['s1'], $_POST['s2'], $_POST['s3'], $_POST['s4'], $_POST['s5']];
  $valid_scores = array_filter($scores, fn($v) => $v !== "" && $v !== null);
  if(count($valid_scores) > 0){
    $avg = array_sum($valid_scores)/count($valid_scores);
    if($avg>=90) $grade='A';
    elseif($avg>=80) $grade='B';
    elseif($avg>=70) $grade='C';
    elseif($avg>=60) $grade='D';
    else $grade='F';
    echo "<p>Average: <strong>" . number_format($avg,2) . "</strong></p>";
    echo "<p>Final Grade: <strong>$grade</strong></p>";
  } else {
    echo "<p>Please enter valid grades.</p>";
  }
}
?>
</div>
<?php } ?>

<!-- 12. Bank Account Simulation -->
<?php if ($exercise == '12' || $exercise == 'all') { ?>
<div class="card">
<h2>12. Bank Account Simulation</h2>
<form method="post">
  Starting Balance: <input type="number" step="0.01" name="balance"><br>
  Deposit: <input type="number" step="0.01" name="deposit"><br>
  Withdraw: <input type="number" step="0.01" name="withdraw"><br>
  <input type="submit" name="bank_submit" value="Process">
</form>
<?php
if(isset($_POST['bank_submit'])){
  $balance = floatval($_POST['balance']);
  $deposit = floatval($_POST['deposit']);
  $withdraw = floatval($_POST['withdraw']);

  $balance += $deposit;
  if($withdraw > $balance){
    echo "<p style='color:red;'>❌ Withdrawal failed — insufficient balance.</p>";
  } else {
    $balance -= $withdraw;
    echo "<p>Withdrawal successful.</p>";
  }

  echo "<p><strong>Current Balance:</strong> ₱" . number_format($balance, 2) . "</p>";
}
?>
</div>
<?php } ?>

</div>
</body>
</html>
