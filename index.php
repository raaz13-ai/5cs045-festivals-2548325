<?php
require __DIR__ . '/connect.php';

?>
<!DOCTYPE html>
<html>
<head>
<meta charset="utf-8">
<title>festival</title>
<link rel="stylesheet" href="style.css">
</head>
<body>

<h1 id="title">festival</h1>

<form id="form" method="post" action="add.php">
  <input type="text" name="festival_name" placeholder="text input" required>
   <input type="number" name="days" placeholder="number input" required>
      <input type="number" name="city_id" placeholder="number input" required>
  <input type="number" name="festival_id" placeholder="number" min="0" step="0.01" required>
  <input type="submit" value="festival">
</form>
<br>

<table id="table">
  <tr>
    <th>festival_id</th>
    <th>festivalName</th>
    <th>days</th>
    <th>city_id</th>
  </tr>
</body>
</html>
