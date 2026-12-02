<?php
$ho_ten_hien_thi = isset($_SESSION["ho_ten"]) ? $_SESSION["ho_ten"] : "Người dùng";
$vai_tro_hien_thi = isset($_SESSION["vai_tro"]) ? $_SESSION["vai_tro"] : "";
$duong_dan_goc = isset($duong_dan_goc) ? $duong_dan_goc : "";
$ten_trang = isset($ten_trang) ? $ten_trang : "Trang chủ";
?>
<aside class="thanh_ben">
    <div class="logo_kho">
        <strong>QUẢN LÝ KHO</strong>
    </div>

    <nav class="menu_chinh" aria-label="Menu chính">
        <?php if ($vai_tro_hien_thi === "admin"): ?>
            <a href="<?php echo $duong_dan_goc; ?>admin/trang_chu.php">Trang chủ</a>
            <a href="<?php echo $duong_dan_goc; ?>admin/trang_chu.php?chuc_nang=quan_ly_san_pham">Quản lý sản phẩm</a>
            <a href="<?php echo $duong_dan_goc; ?>admin/trang_chu.php?chuc_nang=so_do_kho">Sơ đồ kho</a>
            <a href="<?php echo $duong_dan_goc; ?>admin/trang_chu.php?chuc_nang=nhap_kho">Nhập kho</a>
            <a href="<?php echo $duong_dan_goc; ?>admin/trang_chu.php?chuc_nang=xuat_kho">Xuất kho</a>
        <?php elseif ($vai_tro_hien_thi === "nhan_vien"): ?>
            <a href="<?php echo $duong_dan_goc; ?>nhan_vien/trang_chu.php">Trang chủ</a>
            <a href="<?php echo $duong_dan_goc; ?>nhan_vien/trang_chu.php?chuc_nang=tasks">Tasks</a>
            <a href="<?php echo $duong_dan_goc; ?>nhan_vien/trang_chu.php?chuc_nang=nhap_kho">Nhập kho</a>
            <a href="<?php echo $duong_dan_goc; ?>nhan_vien/trang_chu.php?chuc_nang=xuat_kho">Xuất kho</a>
            <a href="<?php echo $duong_dan_goc; ?>nhan_vien/trang_chu.php?chuc_nang=chuyen_ke">Chuyển kệ</a>
        <?php endif; ?>

        <a href="<?php echo $duong_dan_goc; ?>dang_xuat.php" class="dang_xuat">Đăng xuất</a>
    </nav>
</aside>

<div class="noi_dung">
    <header class="dau_trang">
        <h1><?php echo htmlspecialchars($ten_trang, ENT_QUOTES, "UTF-8"); ?></h1>
        <div class="nguoi_dung">
            Xin chào, <strong><?php echo htmlspecialchars($ho_ten_hien_thi, ENT_QUOTES, "UTF-8"); ?></strong>
        </div>
    </header>
    <main class="noi_dung_chinh">