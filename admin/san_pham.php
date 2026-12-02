<?php
session_start();

if (!isset($_SESSION["da_dang_nhap"]) || $_SESSION["da_dang_nhap"] !== true) {
    header("Location: ../dang_nhap.php");
    exit;
}

if (!isset($_SESSION["vai_tro"]) || $_SESSION["vai_tro"] !== "admin") {
    http_response_code(403);
    die("Bạn không có quyền truy cập trang quản lý sản phẩm.");
}

mysqli_report(MYSQLI_REPORT_ERROR | MYSQLI_REPORT_STRICT);
require_once __DIR__ . "/../cau_hinh/ket_noi.php";

$ten_trang = "Quản lý sản phẩm";
$duong_dan_goc = "../";
$ten_csrf = "ma_csrf_san_pham";

if (!isset($_SESSION[$ten_csrf])) {
    $_SESSION[$ten_csrf] = bin2hex(random_bytes(32));
}

$ma_csrf = $_SESSION[$ten_csrf];
$tu_khoa_nhap = $_GET["tu_khoa"] ?? "";
$tu_khoa = is_string($tu_khoa_nhap) ? trim($tu_khoa_nhap) : "";
$thong_bao = "";
$loi = "";
$id_san_pham_sua = null;
$dang_sua = false;
$du_lieu_form = [
    "ma_san_pham" => "",
    "ten_san_pham" => "",
    "id_danh_muc" => ""
];

$mang_thong_bao = [
    "them_thanh_cong" => "Thêm sản phẩm thành công.",
    "sua_thanh_cong" => "Cập nhật sản phẩm thành công.",
    "xoa_thanh_cong" => "Xóa sản phẩm thành công."
];

$ma_thong_bao = $_GET["thong_bao"] ?? "";
if (is_string($ma_thong_bao) && isset($mang_thong_bao[$ma_thong_bao])) {
    $thong_bao = $mang_thong_bao[$ma_thong_bao];
}

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $hanh_dong_nhap = $_POST["hanh_dong"] ?? "";
    $hanh_dong = is_string($hanh_dong_nhap) ? $hanh_dong_nhap : "";
    $tu_khoa_nhap = $_POST["tu_khoa"] ?? $tu_khoa;
    $tu_khoa = is_string($tu_khoa_nhap) ? trim($tu_khoa_nhap) : "";
    $ma_csrf_nhap = $_POST["ma_csrf"] ?? "";
    $ma_csrf_nhap = is_string($ma_csrf_nhap) ? $ma_csrf_nhap : "";

    if (!hash_equals($ma_csrf, $ma_csrf_nhap)) {
        $loi = "Phiên làm việc không hợp lệ. Vui lòng tải lại trang và thử lại.";
    } elseif ($hanh_dong === "xoa") {
        $id_can_xoa_nhap = $_POST["id_san_pham"] ?? "";
        $id_can_xoa = filter_var(
            is_string($id_can_xoa_nhap) ? $id_can_xoa_nhap : "",
            FILTER_VALIDATE_INT,
            ["options" => ["min_range" => 1]]
        );

        if ($id_can_xoa === false) {
            $loi = "Mã sản phẩm cần xóa không hợp lệ.";
        } else {
            try {
                $lenh = mysqli_prepare(
                    $ket_noi,
                    "DELETE FROM san_pham WHERE id_san_pham = ?"
                );
                mysqli_stmt_bind_param($lenh, "i", $id_can_xoa);
                mysqli_stmt_execute($lenh);
                $so_dong_anh_huong = mysqli_stmt_affected_rows($lenh);
                mysqli_stmt_close($lenh);

                if ($so_dong_anh_huong > 0) {
                    $tham_so_tim_kiem = $tu_khoa !== ""
                        ? "&tu_khoa=" . rawurlencode($tu_khoa)
                        : "";
                    header("Location: san_pham.php?thong_bao=xoa_thanh_cong" . $tham_so_tim_kiem);
                    exit;
                }

                $loi = "Không tìm thấy sản phẩm cần xóa.";
            } catch (mysqli_sql_exception $loi_co_so_du_lieu) {
                if ((int) $loi_co_so_du_lieu->getCode() === 1451) {
                    $loi = "Không thể xóa sản phẩm vì sản phẩm đang được dữ liệu kho hoặc giao dịch khác tham chiếu.";
                } else {
                    error_log($loi_co_so_du_lieu->getMessage());
                    $loi = "Không thể xóa sản phẩm do lỗi cơ sở dữ liệu. Vui lòng thử lại.";
                }
            }
        }
    } elseif ($hanh_dong === "them" || $hanh_dong === "sua") {
        $ma_san_pham_nhap = $_POST["ma_san_pham"] ?? "";
        $ten_san_pham_nhap = $_POST["ten_san_pham"] ?? "";
        $id_danh_muc_nhap_raw = $_POST["id_danh_muc"] ?? "";
        $du_lieu_form["ma_san_pham"] = is_string($ma_san_pham_nhap)
            ? trim($ma_san_pham_nhap)
            : "";
        $du_lieu_form["ten_san_pham"] = is_string($ten_san_pham_nhap)
            ? trim($ten_san_pham_nhap)
            : "";
        $id_danh_muc_nhap = is_string($id_danh_muc_nhap_raw)
            ? trim($id_danh_muc_nhap_raw)
            : "-1";
        $du_lieu_form["id_danh_muc"] = $id_danh_muc_nhap;

        if ($hanh_dong === "sua") {
            $dang_sua = true;
            $id_san_pham_nhap = $_POST["id_san_pham"] ?? "";
            $id_san_pham_sua = filter_var(
                is_string($id_san_pham_nhap) ? $id_san_pham_nhap : "",
                FILTER_VALIDATE_INT,
                ["options" => ["min_range" => 1]]
            );
        }

        $mang_loi = [];
        $id_danh_muc = null;

        if ($hanh_dong === "sua" && $id_san_pham_sua === false) {
            $mang_loi[] = "Mã sản phẩm cần sửa không hợp lệ.";
        }
        if ($du_lieu_form["ma_san_pham"] === "") {
            $mang_loi[] = "Vui lòng nhập mã sản phẩm.";
        }
        if ($du_lieu_form["ten_san_pham"] === "") {
            $mang_loi[] = "Vui lòng nhập tên sản phẩm.";
        }

        if ($id_danh_muc_nhap !== "") {
            $id_danh_muc_hop_le = filter_var(
                $id_danh_muc_nhap,
                FILTER_VALIDATE_INT,
                ["options" => ["min_range" => 1]]
            );

            if ($id_danh_muc_hop_le === false) {
                $mang_loi[] = "Danh mục được chọn không hợp lệ.";
            } else {
                $id_danh_muc = (int) $id_danh_muc_hop_le;
            }
        }

        if (count($mang_loi) === 0 && $id_danh_muc !== null) {
            $lenh = mysqli_prepare(
                $ket_noi,
                "SELECT id_danh_muc FROM danh_muc WHERE id_danh_muc = ?"
            );
            mysqli_stmt_bind_param($lenh, "i", $id_danh_muc);
            mysqli_stmt_execute($lenh);
            $ket_qua_danh_muc = mysqli_stmt_get_result($lenh);
            $danh_muc_ton_tai = mysqli_fetch_assoc($ket_qua_danh_muc);
            mysqli_stmt_close($lenh);

            if (!$danh_muc_ton_tai) {
                $mang_loi[] = "Danh mục đã chọn không còn tồn tại.";
            }
        }

        if (count($mang_loi) === 0) {
            if ($hanh_dong === "them") {
                $sql_kiem_tra_ma = "SELECT id_san_pham FROM san_pham WHERE ma_san_pham = ?";
                $lenh = mysqli_prepare($ket_noi, $sql_kiem_tra_ma);
                mysqli_stmt_bind_param($lenh, "s", $du_lieu_form["ma_san_pham"]);
            } else {
                $sql_kiem_tra_ma = "SELECT id_san_pham
                                    FROM san_pham
                                    WHERE ma_san_pham = ? AND id_san_pham <> ?";
                $lenh = mysqli_prepare($ket_noi, $sql_kiem_tra_ma);
                mysqli_stmt_bind_param(
                    $lenh,
                    "si",
                    $du_lieu_form["ma_san_pham"],
                    $id_san_pham_sua
                );
            }

            mysqli_stmt_execute($lenh);
            $ket_qua_ma = mysqli_stmt_get_result($lenh);
            $ma_da_ton_tai = mysqli_fetch_assoc($ket_qua_ma);
            mysqli_stmt_close($lenh);

            if ($ma_da_ton_tai) {
                $mang_loi[] = "Mã sản phẩm đã được sử dụng. Vui lòng nhập mã khác.";
            }
        }

        if (count($mang_loi) > 0) {
            $loi = implode(" ", $mang_loi);
        } else {
            try {
                if ($hanh_dong === "them") {
                    $lenh = mysqli_prepare(
                        $ket_noi,
                        "INSERT INTO san_pham (ma_san_pham, ten_san_pham, id_danh_muc)
                         VALUES (?, ?, ?)"
                    );
                    mysqli_stmt_bind_param(
                        $lenh,
                        "ssi",
                        $du_lieu_form["ma_san_pham"],
                        $du_lieu_form["ten_san_pham"],
                        $id_danh_muc
                    );
                    mysqli_stmt_execute($lenh);
                    mysqli_stmt_close($lenh);
                    $ma_thong_bao_sau_khi_luu = "them_thanh_cong";
                } else {
                    $lenh = mysqli_prepare(
                        $ket_noi,
                        "UPDATE san_pham
                         SET ma_san_pham = ?, ten_san_pham = ?, id_danh_muc = ?
                         WHERE id_san_pham = ?"
                    );
                    mysqli_stmt_bind_param(
                        $lenh,
                        "ssii",
                        $du_lieu_form["ma_san_pham"],
                        $du_lieu_form["ten_san_pham"],
                        $id_danh_muc,
                        $id_san_pham_sua
                    );
                    mysqli_stmt_execute($lenh);
                    $so_dong_anh_huong = mysqli_stmt_affected_rows($lenh);
                    mysqli_stmt_close($lenh);

                    if ($so_dong_anh_huong === 0) {
                        $lenh = mysqli_prepare(
                            $ket_noi,
                            "SELECT id_san_pham FROM san_pham WHERE id_san_pham = ?"
                        );
                        mysqli_stmt_bind_param($lenh, "i", $id_san_pham_sua);
                        mysqli_stmt_execute($lenh);
                        $ket_qua_san_pham = mysqli_stmt_get_result($lenh);
                        $san_pham_ton_tai = mysqli_fetch_assoc($ket_qua_san_pham);
                        mysqli_stmt_close($lenh);

                        if (!$san_pham_ton_tai) {
                            $loi = "Không tìm thấy sản phẩm cần cập nhật.";
                        }
                    }

                    $ma_thong_bao_sau_khi_luu = "sua_thanh_cong";
                }

                if ($loi === "") {
                    $tham_so_tim_kiem = $tu_khoa !== ""
                        ? "&tu_khoa=" . rawurlencode($tu_khoa)
                        : "";
                    header(
                        "Location: san_pham.php?thong_bao="
                        . $ma_thong_bao_sau_khi_luu
                        . $tham_so_tim_kiem
                    );
                    exit;
                }
            } catch (mysqli_sql_exception $loi_co_so_du_lieu) {
                if ((int) $loi_co_so_du_lieu->getCode() === 1062) {
                    $loi = "Mã sản phẩm đã được sử dụng. Vui lòng nhập mã khác.";
                } else {
                    error_log($loi_co_so_du_lieu->getMessage());
                    $loi = "Không thể lưu sản phẩm do lỗi cơ sở dữ liệu. Vui lòng thử lại.";
                }
            }
        }
    } else {
        $loi = "Thao tác không hợp lệ.";
    }
} elseif (isset($_GET["sua"])) {
    $id_san_pham_nhap = $_GET["sua"];
    $id_san_pham_sua = filter_var(
        is_string($id_san_pham_nhap) ? $id_san_pham_nhap : "",
        FILTER_VALIDATE_INT,
        ["options" => ["min_range" => 1]]
    );

    if ($id_san_pham_sua === false) {
        $loi = "Mã sản phẩm cần sửa không hợp lệ.";
        $id_san_pham_sua = null;
    } else {
        $lenh = mysqli_prepare(
            $ket_noi,
            "SELECT ma_san_pham, ten_san_pham, id_danh_muc
             FROM san_pham
             WHERE id_san_pham = ?"
        );
        mysqli_stmt_bind_param($lenh, "i", $id_san_pham_sua);
        mysqli_stmt_execute($lenh);
        $ket_qua_san_pham = mysqli_stmt_get_result($lenh);
        $san_pham_sua = mysqli_fetch_assoc($ket_qua_san_pham);
        mysqli_stmt_close($lenh);

        if ($san_pham_sua) {
            $dang_sua = true;
            $du_lieu_form["ma_san_pham"] = $san_pham_sua["ma_san_pham"];
            $du_lieu_form["ten_san_pham"] = $san_pham_sua["ten_san_pham"];
            $du_lieu_form["id_danh_muc"] = $san_pham_sua["id_danh_muc"] === null
                ? ""
                : (string) $san_pham_sua["id_danh_muc"];
        } else {
            $loi = "Không tìm thấy sản phẩm cần sửa.";
            $id_san_pham_sua = null;
        }
    }
}

$danh_sach_danh_muc = [];
$danh_sach_san_pham = [];

$lenh_danh_muc = mysqli_prepare(
    $ket_noi,
    "SELECT id_danh_muc, ten_danh_muc
     FROM danh_muc
     ORDER BY ten_danh_muc"
);
mysqli_stmt_execute($lenh_danh_muc);
$ket_qua_danh_muc = mysqli_stmt_get_result($lenh_danh_muc);
while ($danh_muc = mysqli_fetch_assoc($ket_qua_danh_muc)) {
    $danh_sach_danh_muc[] = $danh_muc;
}
mysqli_stmt_close($lenh_danh_muc);

if ($tu_khoa === "") {
    $lenh_san_pham = mysqli_prepare(
        $ket_noi,
        "SELECT sp.id_san_pham, sp.ma_san_pham, sp.ten_san_pham,
                dm.ten_danh_muc
         FROM san_pham AS sp
         LEFT JOIN danh_muc AS dm ON sp.id_danh_muc = dm.id_danh_muc
         ORDER BY sp.id_san_pham DESC"
    );
} else {
    $tu_khoa_tim_kiem = "%" . $tu_khoa . "%";
    $lenh_san_pham = mysqli_prepare(
        $ket_noi,
        "SELECT sp.id_san_pham, sp.ma_san_pham, sp.ten_san_pham,
                dm.ten_danh_muc
         FROM san_pham AS sp
         LEFT JOIN danh_muc AS dm ON sp.id_danh_muc = dm.id_danh_muc
         WHERE sp.ma_san_pham LIKE ? OR sp.ten_san_pham LIKE ?
         ORDER BY sp.id_san_pham DESC"
    );
    mysqli_stmt_bind_param(
        $lenh_san_pham,
        "ss",
        $tu_khoa_tim_kiem,
        $tu_khoa_tim_kiem
    );
}

mysqli_stmt_execute($lenh_san_pham);
$ket_qua_san_pham = mysqli_stmt_get_result($lenh_san_pham);
while ($san_pham = mysqli_fetch_assoc($ket_qua_san_pham)) {
    $danh_sach_san_pham[] = $san_pham;
}
mysqli_stmt_close($lenh_san_pham);

$duong_dan_form = "san_pham.php";
if ($tu_khoa !== "") {
    $duong_dan_form .= "?tu_khoa=" . rawurlencode($tu_khoa);
}

require_once __DIR__ . "/../dung_chung/dau_trang.php";
require_once __DIR__ . "/../dung_chung/thanh_ben.php";
?>
<section class="khu_vuc_san_pham">
    <div class="the_noi_dung">
        <h2><?php echo $dang_sua ? "Sửa sản phẩm" : "Thêm sản phẩm"; ?></h2>

        <?php if ($thong_bao !== ""): ?>
            <div class="thong_bao_thanh_cong">
                <?php echo htmlspecialchars($thong_bao, ENT_QUOTES, "UTF-8"); ?>
            </div>
        <?php endif; ?>

        <?php if ($loi !== ""): ?>
            <div class="thong_bao_loi">
                <?php echo htmlspecialchars($loi, ENT_QUOTES, "UTF-8"); ?>
            </div>
        <?php endif; ?>

        <form class="form_san_pham" method="post"
              action="<?php echo htmlspecialchars($duong_dan_form, ENT_QUOTES, "UTF-8"); ?>">
            <input type="hidden" name="ma_csrf"
                   value="<?php echo htmlspecialchars($ma_csrf, ENT_QUOTES, "UTF-8"); ?>">
            <input type="hidden" name="tu_khoa"
                   value="<?php echo htmlspecialchars($tu_khoa, ENT_QUOTES, "UTF-8"); ?>">
            <input type="hidden" name="hanh_dong"
                   value="<?php echo $dang_sua ? "sua" : "them"; ?>">

            <?php if ($dang_sua && $id_san_pham_sua !== false && $id_san_pham_sua !== null): ?>
                <input type="hidden" name="id_san_pham" value="<?php echo (int) $id_san_pham_sua; ?>">
            <?php endif; ?>

            <div class="nhom_truong_san_pham">
                <label for="ma_san_pham">Mã sản phẩm</label>
                <input type="text" id="ma_san_pham" name="ma_san_pham"
                       maxlength="50" required
                       value="<?php echo htmlspecialchars($du_lieu_form["ma_san_pham"], ENT_QUOTES, "UTF-8"); ?>">
            </div>

            <div class="nhom_truong_san_pham">
                <label for="ten_san_pham">Tên sản phẩm</label>
                <input type="text" id="ten_san_pham" name="ten_san_pham"
                       maxlength="200" required
                       value="<?php echo htmlspecialchars($du_lieu_form["ten_san_pham"], ENT_QUOTES, "UTF-8"); ?>">
            </div>

            <div class="nhom_truong_san_pham">
                <label for="id_danh_muc">Danh mục</label>
                <select id="id_danh_muc" name="id_danh_muc">
                    <option value="">Không chọn danh mục</option>
                    <?php foreach ($danh_sach_danh_muc as $danh_muc): ?>
                        <option value="<?php echo (int) $danh_muc["id_danh_muc"]; ?>"
                            <?php echo (string) $danh_muc["id_danh_muc"] === $du_lieu_form["id_danh_muc"] ? "selected" : ""; ?>>
                            <?php echo htmlspecialchars($danh_muc["ten_danh_muc"], ENT_QUOTES, "UTF-8"); ?>
                        </option>
                    <?php endforeach; ?>
                </select>
            </div>

            <div class="nut_hanh_dong_san_pham">
                <button type="submit" class="nut_san_pham nut_luu_san_pham">
                    <?php echo $dang_sua ? "Lưu thay đổi" : "Thêm sản phẩm"; ?>
                </button>
                <?php if ($dang_sua): ?>
                    <a class="nut_san_pham nut_huy_san_pham" href="san_pham.php">Hủy sửa</a>
                <?php endif; ?>
            </div>
        </form>
    </div>

    <div class="the_noi_dung">
        <div class="dau_danh_sach_san_pham">
            <div>
                <h2>Danh sách sản phẩm</h2>
                <p><?php echo count($danh_sach_san_pham); ?> sản phẩm</p>
            </div>
            <form class="form_tim_kiem_san_pham" method="get" action="san_pham.php">
                <label class="an_nhan" for="tu_khoa">Tìm theo mã hoặc tên sản phẩm</label>
                <input type="search" id="tu_khoa" name="tu_khoa"
                       placeholder="Nhập mã hoặc tên sản phẩm"
                       value="<?php echo htmlspecialchars($tu_khoa, ENT_QUOTES, "UTF-8"); ?>">
                <button type="submit" class="nut_san_pham nut_luu_san_pham">Tìm kiếm</button>
                <?php if ($tu_khoa !== ""): ?>
                    <a class="nut_san_pham nut_huy_san_pham" href="san_pham.php">Xóa tìm kiếm</a>
                <?php endif; ?>
            </form>
        </div>

        <div class="bang_san_pham_bao">
            <table class="bang_san_pham">
                <thead>
                    <tr>
                        <th>Mã sản phẩm</th>
                        <th>Tên sản phẩm</th>
                        <th>Danh mục</th>
                        <th>Thao tác</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if (count($danh_sach_san_pham) === 0): ?>
                        <tr>
                            <td colspan="4" class="khong_co_san_pham">
                                Không tìm thấy sản phẩm phù hợp.
                            </td>
                        </tr>
                    <?php else: ?>
                        <?php foreach ($danh_sach_san_pham as $san_pham): ?>
                            <?php
                            $duong_dan_sua = "san_pham.php?" . http_build_query([
                                "sua" => (int) $san_pham["id_san_pham"],
                                "tu_khoa" => $tu_khoa
                            ]);
                            ?>
                            <tr>
                                <td><?php echo htmlspecialchars($san_pham["ma_san_pham"], ENT_QUOTES, "UTF-8"); ?></td>
                                <td><?php echo htmlspecialchars($san_pham["ten_san_pham"], ENT_QUOTES, "UTF-8"); ?></td>
                                <td>
                                    <?php
                                    echo htmlspecialchars(
                                        $san_pham["ten_danh_muc"] ?? "Chưa phân loại",
                                        ENT_QUOTES,
                                        "UTF-8"
                                    );
                                    ?>
                                </td>
                                <td class="cac_nut_san_pham">
                                    <a class="nut_san_pham nut_sua_san_pham"
                                       href="<?php echo htmlspecialchars($duong_dan_sua, ENT_QUOTES, "UTF-8"); ?>">
                                        Sửa
                                    </a>
                                    <form method="post" action="san_pham.php"
                                          onsubmit="return confirm('Bạn có chắc muốn xóa sản phẩm này không?');">
                                        <input type="hidden" name="ma_csrf"
                                               value="<?php echo htmlspecialchars($ma_csrf, ENT_QUOTES, "UTF-8"); ?>">
                                        <input type="hidden" name="hanh_dong" value="xoa">
                                        <input type="hidden" name="id_san_pham"
                                               value="<?php echo (int) $san_pham["id_san_pham"]; ?>">
                                        <input type="hidden" name="tu_khoa"
                                               value="<?php echo htmlspecialchars($tu_khoa, ENT_QUOTES, "UTF-8"); ?>">
                                        <button type="submit" class="nut_san_pham nut_xoa_san_pham">Xóa</button>
                                    </form>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>
</section>
<?php require_once __DIR__ . "/../dung_chung/chan_trang.php"; ?>
