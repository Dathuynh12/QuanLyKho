<?php
session_start();

if (!isset($_SESSION["da_dang_nhap"]) || $_SESSION["da_dang_nhap"] !== true) {
    header("Location: dang_nhap.php");
    exit;
}

if ($_SESSION["vai_tro"] === "admin") {
    header("Location: admin/trang_chu.php");
    exit;
}

if ($_SESSION["vai_tro"] === "nhan_vien") {
    header("Location: nhan_vien/trang_chu.php");
    exit;
}

header("Location: dang_nhap.php");
exit;