<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

$duong_dan_goc = isset($duong_dan_goc) ? $duong_dan_goc : "";
$ten_trang = isset($ten_trang) ? $ten_trang : "Quản lý kho";
?>
<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo htmlspecialchars($ten_trang, ENT_QUOTES, "UTF-8"); ?></title>
    <link rel="stylesheet" href="<?php echo htmlspecialchars($duong_dan_goc, ENT_QUOTES, "UTF-8"); ?>tai_nguyen/css/style.css">
</head>
<body>
<div class="bo_cuc">