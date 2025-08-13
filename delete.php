<?php
session_start();
if (!isset($_SESSION['authenticated'])) {
    header("Location: login.php");
    exit();
}

$dataFile = 'data.json';

if (isset($_GET['index'])) {
    $indexToDelete = intval($_GET['index']);
    if (file_exists($dataFile)) {
        $data = json_decode(file_get_contents($dataFile), true) ?: [];
        if (isset($data[$indexToDelete])) {
            unset($data[$indexToDelete]);
            $data = array_values($data); // Reindex
            file_put_contents($dataFile, json_encode($data, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE));
        }
    }
}

header("Location: view.php");
exit();
?>
