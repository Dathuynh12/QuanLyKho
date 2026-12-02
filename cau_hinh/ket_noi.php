<?php

$may_chu = "localhost";
$ten_dang_nhap_mysql = "root";
$mat_khau_mysql = "";
$ten_database = "quanlykho";

$ket_noi = mysqli_connect(
    $may_chu,
    $ten_dang_nhap_mysql,
    $mat_khau_mysql,
    $ten_database
);

if (!$ket_noi) {
    die("Không thể kết nối MySQL: " . mysqli_connect_error());
}

mysqli_set_charset($ket_noi, "utf8mb4");