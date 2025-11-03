<?php
$db = new PDO('sqlite:uploads.db');
$rows = $db->query("SELECT * FROM uploads ORDER BY uploaded_at DESC")->fetchAll(PDO::FETCH_ASSOC);
?>
<!DOCTYPE html>
<html>
<head>
  <meta charset="UTF-8">
  <title>Uploaded Files</title>
</head>
<body>
  <h2>📁 Uploaded Files</h2>
  <table border="1" cellpadding="8">
    <tr>
      <th>ID</th>
      <th>Original Name</th>
      <th>Stored Name</th>
      <th>URL</th>
      <th>Uploaded At</th>
    </tr>
    <?php foreach ($rows as $r): ?>
    <tr>
      <td><?= htmlspecialchars($r['id']) ?></td>
      <td><?= htmlspecialchars($r['original_name']) ?></td>
      <td><?= htmlspecialchars($r['stored_name']) ?></td>
      <td><a href="<?= htmlspecialchars($r['url']) ?>" target="_blank">View</a></td>
      <td><?= htmlspecialchars($r['uploaded_at']) ?></td>
    </tr>
    <?php endforeach; ?>
  </table>
</body>
</html>
