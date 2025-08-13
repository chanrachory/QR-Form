<?php
session_start();

$secretCode = "1234";
$error = "";

// ប្រតិបត្តិការផ្ទៀងផ្ទាត់ form
if (isset($_POST['code'])) {
    if ($_POST['code'] === $secretCode) {
        $_SESSION['authenticated'] = true;
        header("Location: view.php");
        exit();
    } else {
        $error = "លេខកូដមិនត្រឹមត្រូវ!";
    }
}

// បង្ហាញ form login
?>
<!DOCTYPE html>
<html lang="km">
<head>
<meta charset="UTF-8">
<title>Login</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="d-flex justify-content-center align-items-center" style="height:100vh;">
<div class="card p-4 shadow" style="max-width:400px;width:100%">
    <h3 class="text-center mb-3">បញ្ចូលលេខកូដ</h3>
    <?php if($error): ?>
        <div class="alert alert-danger"><?= htmlspecialchars($error) ?></div>
    <?php endif; ?>
    <form method="POST">
        <input type="password" name="code" class="form-control mb-3" placeholder="លេខកូដ" required>
        <button class="btn btn-primary w-100">ចូល</button>
    </form>
    <div class="text-center mt-2">
        <a href="thankyou.php" class="btn btn-secondary btn-sm">ត្រឡប់ក្រោយ</a>
    </div>
</div>
</body>
</html>
