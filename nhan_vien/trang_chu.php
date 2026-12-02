<?php
session_start();

if (!isset($_SESSION["da_dang_nhap"]) || $_SESSION["da_dang_nhap"] !== true) {
    header("Location: ../dang_nhap.php");
    exit;
}

if (!isset($_SESSION["vai_tro"]) || $_SESSION["vai_tro"] !== "nhan_vien") {
    http_response_code(403);
    die("Bạn không có quyền truy cập trang nhân viên.");
}

$ten_trang = "Trang chủ Nhân viên";
$duong_dan_goc = "../";
require_once __DIR__ . "/../dung_chung/dau_trang.php";
require_once __DIR__ . "/../dung_chung/thanh_ben.php";

$chuc_nang = $_GET["chuc_nang"] ?? "";
$mang_ten_chuc_nang = [
    "tasks" => "Tasks",
    "nhap_kho" => "Nhập kho",
    "xuat_kho" => "Xuất kho",
    "chuyen_ke" => "Chuyển kệ"
];
?>
<?php if ($chuc_nang !== "" && isset($mang_ten_chuc_nang[$chuc_nang])): ?>
    <section class="the_noi_dung">
        <h2><?php echo htmlspecialchars($mang_ten_chuc_nang[$chuc_nang], ENT_QUOTES, "UTF-8"); ?></h2>
        <p>Chức năng đang được phát triển.</p>
    </section>
<?php else: ?>
    <section class="the_noi_dung">
        <h2>Chào mừng đến trang nhân viên kho</h2>
        <p>Chọn một mục trong thanh bên để xem nội dung tương ứng.</p>
    </section>
<?php endif; ?>
<?php require_once __DIR__ . "/../dung_chung/chan_trang.php"; ?>