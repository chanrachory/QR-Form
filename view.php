<?php
session_start();

// ពិនិត្យ authentication
if (!isset($_SESSION['authenticated'])) {
  header("Location: login.php");
  exit();
}

$dataFile = 'data.json';
$data = [];

if (file_exists($dataFile)) {
  $data = json_decode(file_get_contents($dataFile), true) ?: [];
}
?>
<!DOCTYPE html>
<html lang="km">

<head>
  <meta charset="UTF-8">
  <title>មើលទិន្នន័យ</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css">
</head>

<body class="bg-light p-4">
  <div class="container">
    <h2 class="text-center mb-4">ទិន្នន័យដែលបានបញ្ចូល</h2>

    <?php if (count($data) > 0): ?>
      <table class="table table-bordered table-striped table-hover">
        <thead class="table-success">
          <tr>
            <th>ឈ្មោះ</th>
            <th>អាយុ</th>
            <th>ភេទ</th>
          </tr>
        </thead>
        <tbody>
          <?php foreach ($data as $index => $entry): ?>
            <tr>
              <td><?= htmlspecialchars($entry['name']) ?></td>
              <td><?= htmlspecialchars($entry['age']) ?></td>
              <td class="d-flex justify-content-between align-items-center">
                <?= htmlspecialchars($entry['gender']) ?>
                <a href="delete.php?index=<?= $index ?>" class="text-danger ms-2"
                  onclick="return confirm('តើអ្នកចង់លុបទិន្នន័យនេះ?')">
                  <i class="bi bi-trash"></i>
                </a>
              </td>
            </tr>
          <?php endforeach; ?>
        </tbody>

      </table>
    <?php else: ?>
      <p class="text-center">មិនមានទិន្នន័យនៅឡើយទេ។</p>
    <?php endif; ?>

    <div class="text-center mt-3">
      <a href="index.php" class="btn btn-primary">ត្រឡប់ក្រោយ</a>
    </div>
  </div>
</body>

</html>