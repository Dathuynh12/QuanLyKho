<?php
session_start();

require_once __DIR__ . "/cau_hinh/ket_noi.php";

$thong_bao_loi = "";

if (isset($_SESSION["da_dang_nhap"]) && $_SESSION["da_dang_nhap"] === true) {
    if ($_SESSION["vai_tro"] === "admin") {
        header("Location: admin/trang_chu.php");
        exit;
    }
    if ($_SESSION["vai_tro"] === "nhan_vien") {
        header("Location: nhan_vien/trang_chu.php");
        exit;
    }
}

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $ten_dang_nhap = trim($_POST["ten_dang_nhap"] ?? "");
    $mat_khau = $_POST["mat_khau"] ?? "";

    if ($ten_dang_nhap === "" || $mat_khau === "") {
        $thong_bao_loi = "Vui lòng nhập đầy đủ tên đăng nhập và mật khẩu.";
    } else {
        $sql = "SELECT id, ten_dang_nhap, mat_khau, ho_ten, vai_tro, trang_thai
                FROM tai_khoan
                WHERE ten_dang_nhap = ?
                LIMIT 1";
        $lenh = mysqli_prepare($ket_noi, $sql);
        mysqli_stmt_bind_param($lenh, "s", $ten_dang_nhap);
        mysqli_stmt_execute($lenh);
        $ket_qua = mysqli_stmt_get_result($lenh);
        $tai_khoan = mysqli_fetch_assoc($ket_qua);
        mysqli_stmt_close($lenh);

        if ($tai_khoan && password_verify($mat_khau, $tai_khoan["mat_khau"])) {
            if ($tai_khoan["trang_thai"] !== "kich_hoat") {
                $thong_bao_loi = "Tài khoản của bạn đã bị khóa.";
            } elseif (!in_array($tai_khoan["vai_tro"], ["admin", "nhan_vien"], true)) {
                $thong_bao_loi = "Vai trò tài khoản không hợp lệ.";
            } else {
                session_regenerate_id(true);
                $_SESSION["da_dang_nhap"] = true;
                $_SESSION["tai_khoan_id"] = (int) $tai_khoan["id"];
                $_SESSION["ten_dang_nhap"] = $tai_khoan["ten_dang_nhap"];
                $_SESSION["ho_ten"] = $tai_khoan["ho_ten"];
                $_SESSION["vai_tro"] = $tai_khoan["vai_tro"];

                if ($tai_khoan["vai_tro"] === "admin") {
                    header("Location: admin/trang_chu.php");
                    exit;
                }

                header("Location: nhan_vien/trang_chu.php");
                exit;
            }
        } else {
            $thong_bao_loi = "Tên đăng nhập hoặc mật khẩu không đúng.";
        }
    }
}

?>
<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Đăng nhập</title>
    <link rel="stylesheet" href="tai_nguyen/css/style.css">
</head>
<body>
<div class="khung_dang_nhap">
    <form class="form_dang_nhap" method="post" action="dang_nhap.php">
        <h1>Đăng nhập hệ thống</h1>
        <p class="mo_ta">Quản lý kho hàng</p>

        <?php if ($thong_bao_loi !== ""): ?>
            <div class="thong_bao_loi">
                <?php echo htmlspecialchars($thong_bao_loi, ENT_QUOTES, "UTF-8"); ?>
            </div>
        <?php endif; ?>

        <label for="ten_dang_nhap">Tên đăng nhập</label>
        <input type="text" id="ten_dang_nhap" name="ten_dang_nhap"
               value="<?php echo htmlspecialchars($ten_dang_nhap ?? "", ENT_QUOTES, "UTF-8"); ?>"
               autocomplete="username" required>

        <label for="mat_khau">Mật khẩu</label>
        <input type="password" id="mat_khau" name="mat_khau"
               autocomplete="current-password" required>

        <button type="submit" class="nut_dang_nhap">Đăng nhập</button>
    </form>
</div>
</body>
</html>