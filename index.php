<?php
require __DIR__ . '/connect.php';

$festival = $pdo->query("SELECT * FROM festival ORDER BY festival")->fetchAll(PDO::FETCH_ASSOC);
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
  <input type="number" name="price" placeholder="Price" min="0" step="0.01" required>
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
  <?php foreach ($festival as $festival): ?>
  <tr>
    <td><?= htmlspecialchars($festival['festival_ID']) ?></td>
    <td><?= htmlspecialchars($festival['festival_NAME']) ?></td>
    <td><?= htmlspecialchars($festival['festival']) ?></td>
    <td>
      <a href="edit.php?id=<?= urlencode($festival['festival_ID']) ?>">Edit</a>
      <form method="post" action="delete.php" style="display:inline"
            onsubmit="return confirm('Delete this festival?')">
        <input type="hidden" name="id" value="<?= htmlspecialchars($festival['festival_ID']) ?>">
        <input type="submit" value="Delete">
      </form>
    </td>
  </tr>
  <?php endforeach; ?>
</table>

</body>
</html>
