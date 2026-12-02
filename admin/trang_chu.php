<?php
session_start();

if (!isset($_SESSION["da_dang_nhap"]) || $_SESSION["da_dang_nhap"] !== true) {
    header("Location: ../dang_nhap.php");
    exit;
}

if (!isset($_SESSION["vai_tro"]) || $_SESSION["vai_tro"] !== "admin") {
    http_response_code(403);
    die("Bạn không có quyền truy cập trang quản trị.");
}

if (($_GET["chuc_nang"] ?? "") === "quan_ly_san_pham") {
    header("Location: san_pham.php");
    exit;
}

$ten_trang = "Trang chủ Admin";
$duong_dan_goc = "../";
require_once __DIR__ . "/../dung_chung/dau_trang.php";
require_once __DIR__ . "/../dung_chung/thanh_ben.php";

$chuc_nang = $_GET["chuc_nang"] ?? "";
$mang_ten_chuc_nang = [
    "so_do_kho" => "Sơ đồ kho",
    "nhap_kho" => "Nhập kho",
    "xuat_kho" => "Xuất kho"
];
?>

<?php if ($chuc_nang === "so_do_kho"): ?>

    <?php require_once __DIR__ . "/so_do_kho_noi_dung.php"; ?>

<?php elseif ($chuc_nang !== "" && isset($mang_ten_chuc_nang[$chuc_nang])): ?>

    <section class="the_noi_dung">
        <h2>
            <?php echo htmlspecialchars(
                $mang_ten_chuc_nang[$chuc_nang],
                ENT_QUOTES,
                "UTF-8"
            ); ?>
        </h2>
        <p>Chức năng đang được phát triển.</p>
    </section>

<?php else: ?>

    <section class="the_noi_dung">
        <h2>Chào mừng đến trang quản trị kho</h2>
        <p>Chọn một mục trong thanh bên để xem nội dung tương ứng.</p>
    </section>

<?php endif; ?>
<?php require_once __DIR__ . "/../dung_chung/chan_trang.php"; ?>