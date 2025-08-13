<?php
// ដំណើរការ POST request
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $name = trim($_POST['name']);
    $age = intval($_POST['age']);
    $gender = $_POST['gender'];

    $entry = [
        "name" => $name,
        "age" => $age,
        "gender" => $gender
    ];

    $file = 'data.json';

    if (!file_exists($file)) {
        file_put_contents($file, json_encode([$entry], JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE));
    } else {
        $data = json_decode(file_get_contents($file), true);
        if (!is_array($data)) {
            $data = [];
        }
        $data[] = $entry;
        file_put_contents($file, json_encode($data, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE));
    }

    header("Location: thankyou.php");
    exit();
}
?>

<!DOCTYPE html>
<html lang="km">
<head>
  <meta charset="UTF-8" />
  <title>សូមស្វាគមន៍</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet" />
</head>
<body class="bg-light">

<div class="container mt-5">
  <div class="card shadow-lg p-4">
    <h2 class="text-center mb-4">សូមស្វាគមន៍</h2>
    <form action="" method="POST">
      <div class="mb-3">
        <label for="name" class="form-label">ឈ្មោះ</label>
        <input type="text" id="name" name="name" class="form-control" required />
      </div>
      <div class="mb-3">
        <label for="age" class="form-label">អាយុ</label>
        <input type="number" id="age" name="age" class="form-control" min="0" required />
      </div>
      <div class="mb-3">
        <label for="gender" class="form-label">ភេទ</label>
        <select id="gender" name="gender" class="form-select" required>
          <option value="" disabled selected>ជ្រើសរើសភេទ</option>
          <option value="ប្រុស">ប្រុស</option>
          <option value="ស្រី">ស្រី</option>
        </select>
      </div>
      <button type="submit" class="btn btn-success w-100">បញ្ជូន</button>
    </form>
  </div>
</div>

</body>
</html>
