
<?php
// Sử dụng cấu hình kết nối chung.
// Máy cá nhân sẽ tự ưu tiên cấu hình MAMP trong ket_noi.php.
require_once __DIR__ . "/../cau_hinh/ket_noi.php";

// Hàm bảo vệ dữ liệu khi hiển thị HTML.
$esc = static function ($gia_tri) {
    return htmlspecialchars(
        (string) ($gia_tri ?? ""),
        ENT_QUOTES,
        "UTF-8"
    );
};

// Truy vấn vị trí và hàng hóa trong kho.
$sql = "
    SELECT
        v.id_vi_tri,
        v.ma_vi_tri,
        k.ma_ke,
        t.id_ton_kho,
        sp.ma_san_pham,
        sp.ten_san_pham,
        t.size,
        t.so_luong,
        t.size_la_null
    FROM vi_tri v
    LEFT JOIN ke_kho k
        ON v.id_ke = k.id_ke
    LEFT JOIN ton_kho t
        ON v.id_vi_tri = t.id_vi_tri
    LEFT JOIN san_pham sp
        ON t.id_san_pham = sp.id_san_pham
    ORDER BY
        v.ma_vi_tri,
        sp.ma_san_pham,
        t.size
";

$ket_qua = mysqli_query($ket_noi, $sql);

if (!$ket_qua) {
    echo '<div class="thong_bao_loi">';
    echo 'Không thể tải dữ liệu sơ đồ kho. Vui lòng thử lại sau.';
    echo '</div>';
    return;
}

// Gom dữ liệu theo từng vị trí.
$danh_sach_vi_tri = [];

while ($dong = mysqli_fetch_assoc($ket_qua)) {
    $id = $dong["id_vi_tri"];

    if (!isset($danh_sach_vi_tri[$id])) {
        $danh_sach_vi_tri[$id] = [
            "ma_vi_tri" => $dong["ma_vi_tri"],
            "ma_ke" => $dong["ma_ke"],
            "san_pham" => [],
            "tong_so_luong" => 0
        ];
    }

    if ($dong["id_ton_kho"] !== null) {
        $so_luong = (int) $dong["so_luong"];

        $danh_sach_vi_tri[$id]["san_pham"][] = [
            "ma_san_pham" => $dong["ma_san_pham"],
            "ten_san_pham" => $dong["ten_san_pham"],
            "size" => $dong["size"],
            "size_la_null" => $dong["size_la_null"],
            "so_luong" => $so_luong
        ];

        $danh_sach_vi_tri[$id]["tong_so_luong"] += $so_luong;
    }
}

// Thống kê tổng quan.
$tong_vi_tri = count($danh_sach_vi_tri);
$vi_tri_co_hang = 0;
$tong_so_luong = 0;

foreach ($danh_sach_vi_tri as $vi_tri) {
    if ($vi_tri["tong_so_luong"] > 0) {
        $vi_tri_co_hang++;
        $tong_so_luong += $vi_tri["tong_so_luong"];
    }
}

$vi_tri_trong = $tong_vi_tri - $vi_tri_co_hang;

// Chuẩn bị dữ liệu để JavaScript hiển thị Modal.
$du_lieu_vi_tri = json_encode(
    $danh_sach_vi_tri,
    JSON_HEX_TAG | JSON_HEX_APOS | JSON_HEX_AMP | JSON_HEX_QUOT
);
?>

<section class="the_noi_dung so_do_kho">

    <h2>Sơ đồ kho hàng</h2>
    <p>Theo dõi vị trí và tình trạng hàng hóa trong kho.</p>

    <!-- Thống kê tổng quan -->
    <div class="thong_ke_so_do">

        <div class="o_thong_ke">
            <span>Tổng vị trí</span>
            <strong><?php echo $tong_vi_tri; ?></strong>
        </div>

        <div class="o_thong_ke">
            <span>Vị trí có hàng</span>
            <strong><?php echo $vi_tri_co_hang; ?></strong>
        </div>

        <div class="o_thong_ke">
            <span>Vị trí trống</span>
            <strong><?php echo $vi_tri_trong; ?></strong>
        </div>

        <div class="o_thong_ke">
            <span>Tổng đơn vị tồn</span>
            <strong><?php echo number_format($tong_so_luong); ?></strong>
        </div>

    </div>

    <!-- Chú thích -->
    <div class="chu_thich_so_do">
        <span>
            <i class="mau_co_hang"></i>
            Có hàng
        </span>

        <span>
            <i class="mau_trong"></i>
            Vị trí trống
        </span>
    </div>

    <!-- Sơ đồ các khu kho -->
    <?php foreach (["A", "B", "C"] as $khu): ?>

        <div class="khu_so_do">

            <h3>Khu <?php echo $khu; ?></h3>

            <div class="luoi_ke_kho">

                <?php for ($so_ke = 1; $so_ke <= 3; $so_ke++): ?>

                    <?php
                    $ma_ke = $khu . "-" .
                        str_pad($so_ke, 2, "0", STR_PAD_LEFT);
                    ?>

                    <div class="the_ke_kho">

                        <h4>Kệ <?php echo $esc($ma_ke); ?></h4>

                        <div class="luoi_vi_tri">

                            <?php foreach ($danh_sach_vi_tri as $id => $vi_tri): ?>

                                <?php
                                if ($vi_tri["ma_ke"] !== $ma_ke) {
                                    continue;
                                }

                                $co_hang = $vi_tri["tong_so_luong"] > 0;
                                ?>

                                <button
                                    type="button"
                                    class="o_vi_tri <?php
                                        echo $co_hang
                                            ? "co_hang"
                                            : "vi_tri_trong";
                                    ?>"
                                    data-vi-tri="<?php echo (int) $id; ?>"
                                    aria-label="Xem chi tiết vị trí <?php
                                        echo $esc($vi_tri["ma_vi_tri"]);
                                    ?>"
                                >

                                    <strong>
                                        <?php echo $esc($vi_tri["ma_vi_tri"]); ?>
                                    </strong>

                                    <span>
                                        <?php
                                        echo $co_hang
                                            ? number_format($vi_tri["tong_so_luong"]) . " đơn vị"
                                            : "Trống";
                                        ?>
                                    </span>

                                </button>

                            <?php endforeach; ?>

                        </div>

                    </div>

                <?php endfor; ?>

            </div>

        </div>

    <?php endforeach; ?>

</section>

<!-- Cửa sổ chi tiết vị trí -->
<div
    class="lop_phu_modal"
    id="lopPhuModal"
    aria-hidden="true"
>

    <div
        class="noi_dung_modal"
        role="dialog"
        aria-modal="true"
        aria-labelledby="modalMaViTri"
    >

        <!-- Đầu cửa sổ -->
        <div class="modal_dau">

            <div class="modal_tieu_de">

                <span class="modal_icon">
                    <i class="fa-solid fa-location-dot"></i>
                </span>

                <div>
                    <h2 id="modalMaViTri">Mã vị trí</h2>
                    <p id="modalThongTin">Thông tin tồn kho</p>
                </div>

            </div>

            <button
                type="button"
                class="nut_dong_modal"
                id="nutDongModal"
                aria-label="Đóng cửa sổ"
            >
                &times;
            </button>

        </div>

       <!-- Dung tích vị trí -->
<div class="modal_dung_tich">

    <div class="modal_hang_tieu_de">
        <strong>DUNG TÍCH</strong>
        <span id="modalDungTichText">0 / 100 sản phẩm (0%)</span>
    </div>

    <div class="thanh_dung_tich">
        <div
            class="thanh_dung_tich_day"
            id="thanhDungTichDay"
        ></div>
    </div>

    <p id="modalDungTichMoTa">
        Sức chứa tối đa của vị trí là 100 sản phẩm.
    </p>

</div>

        <!-- Công tắc minh họa -->
        <div class="modal_pick_uu_tien">

            <div>
                <strong>Kệ Pick Ưu Tiên</strong>
                <p>Luôn gợi ý lấy hàng từ kệ này trước khi áp dụng FIFO</p>
            </div>

            <label class="cong_tac_pick">
                <input
                    type="checkbox"
                    id="congTacPick"
                    aria-label="Bật hoặc tắt Pick Ưu Tiên"
                >
                <span class="nut_truot_pick"></span>
            </label>

        </div>

        <!-- Danh sách tồn kho -->
        <div class="modal_ton_kho">

            <h3>TỒN KHO TẠI KỆ</h3>

            <div id="danhSachTonKho"></div>

        </div>

    </div>

</div>

<script>
(function () {
    const duLieuViTri = <?php
        echo $du_lieu_vi_tri ?: "{}";
    ?>;

    const lopPhu = document.getElementById("lopPhuModal");
    const nutDong = document.getElementById("nutDongModal");
    const modalMaViTri = document.getElementById("modalMaViTri");
    const modalThongTin = document.getElementById("modalThongTin");
    const danhSachTonKho = document.getElementById("danhSachTonKho");
    const congTacPick = document.getElementById("congTacPick");
    const modalDungTichText = document.getElementById("modalDungTichText");
    const thanhDungTichDay = document.getElementById("thanhDungTichDay");
    const modalDungTichMoTa = document.getElementById("modalDungTichMoTa");

    const sucChuaToiDa = 100;

    // Tạo một phần tử HTML an toàn để hiển thị dữ liệu.
    function taoPhanTu(tag, className, noiDung) {
        const phanTu = document.createElement(tag);
        phanTu.className = className;
        phanTu.textContent = noiDung;
        return phanTu;
    }

    // Mở Modal và hiển thị thông tin vị trí.
    function moModal(id) {
        const viTri = duLieuViTri[id];

        if (!viTri) {
            return;
        }

        const sanPham = viTri.san_pham || [];
        const tongSoLuong = Number(viTri.tong_so_luong) || 0;

        modalMaViTri.textContent = viTri.ma_vi_tri;

        modalThongTin.textContent =
            sanPham.length + " SKU · " +
            tongSoLuong.toLocaleString("vi-VN") +
            " sản phẩm";
        // Tính dung tích vị trí kho.
const phanTram = Math.round(
    (tongSoLuong / sucChuaToiDa) * 100
);

const phanTramHienThi = Math.min(phanTram, 100);

modalDungTichText.textContent =
    tongSoLuong + " / " + sucChuaToiDa +
    " sản phẩm (" + phanTram + "%)";

thanhDungTichDay.style.width = phanTramHienThi + "%";

modalDungTichMoTa.textContent =
    phanTram > 100
        ? "Vị trí đã vượt sức chứa " + (phanTram - 100) + "%."
        : "Vị trí còn trống " +
          (sucChuaToiDa - tongSoLuong) +
          " sản phẩm.";                       
        // Mỗi lần mở vị trí, công tắc minh họa trở về trạng thái tắt.
        congTacPick.checked = false;

        danhSachTonKho.replaceChildren();

        if (sanPham.length === 0) {
            const thongBao = taoPhanTu(
                "p",
                "modal_vi_tri_trong",
                "Vị trí này hiện chưa có hàng."
            );

            danhSachTonKho.appendChild(thongBao);

        } else {
            sanPham.forEach(function (sp) {
                const dong = document.createElement("div");
                dong.className = "modal_dong_san_pham";

                const thongTin = document.createElement("div");
                thongTin.className = "modal_thong_tin_san_pham";

                const maSanPham = taoPhanTu(
                    "strong",
                    "modal_ma_san_pham",
                    sp.ma_san_pham || "Chưa có mã"
                );

                const tenSanPham = taoPhanTu(
                    "p",
                    "modal_ten_san_pham",
                    sp.ten_san_pham || ""
                );

                const size = Number(sp.size_la_null) === 1
                    ? "Không áp dụng"
                    : (sp.size || "Chưa xác định");

                const thongTinSize = taoPhanTu(
                    "span",
                    "modal_size_san_pham",
                    "Size: " + size
                );

                const soLuong = taoPhanTu(
                    "strong",
                    "modal_so_luong_san_pham",
                    Number(sp.so_luong).toLocaleString("vi-VN")
                );

                thongTin.appendChild(maSanPham);
                thongTin.appendChild(tenSanPham);
                thongTin.appendChild(thongTinSize);

                dong.appendChild(thongTin);
                dong.appendChild(soLuong);

                danhSachTonKho.appendChild(dong);
            });
        }

        lopPhu.classList.add("dang_mo");
        lopPhu.setAttribute("aria-hidden", "false");
        document.body.classList.add("modal_dang_mo");

        nutDong.focus();
    }

    // Đóng Modal.
    function dongModal() {
        lopPhu.classList.remove("dang_mo");
        lopPhu.setAttribute("aria-hidden", "true");
        document.body.classList.remove("modal_dang_mo");
    }

    // Bắt sự kiện nhấn vào từng vị trí.
    document.querySelectorAll(".so_do_kho .o_vi_tri").forEach(function (nut) {
        nut.addEventListener("click", function () {
            moModal(this.dataset.viTri);
        });
    });

    // Nút X.
    nutDong.addEventListener("click", dongModal);

    // Nhấn ra ngoài cửa sổ để đóng.
    lopPhu.addEventListener("click", function (event) {
        if (event.target === lopPhu) {
            dongModal();
        }
    });

    // Nhấn phím Escape để đóng.
    document.addEventListener("keydown", function (event) {
        if (
            event.key === "Escape" &&
            lopPhu.classList.contains("dang_mo")
        ) {
            dongModal();
        }
    });

})();
</script>

<?php
mysqli_free_result($ket_qua);
?>
