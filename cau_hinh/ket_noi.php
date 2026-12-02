
<?php

// Ưu tiên cấu hình MAMP riêng trên máy cá nhân.
$file_mamp = __DIR__ . "/ket_noi_mamp.php";

if (file_exists($file_mamp)) {
    require_once $file_mamp;

    // Đồng bộ tên biến để các trang hiện tại tiếp tục hoạt động.
    $ket_noi = $conn;

} else {
    // Cấu hình chung dành cho các thành viên trong nhóm.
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
}
