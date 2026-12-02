-- Bo SQL hop nhat cho MySQL, gom cau_truc hien tai va 19 bang tu QuanLiKho.sql.
-- Khong co lenh xoa bang hay xoa du lieu.
-- Du lieu mau dung ID tu SQL cu; sao luu va thu tren database ban sao truoc khi import.
-- Khong import lap lai vao database da co du lieu mau neu chua doi chieu xung dot ID/ma.
CREATE DATABASE IF NOT EXISTS quanlykho
CHARACTER SET utf8mb4
COLLATE utf8mb4_unicode_ci;

USE quanlykho;
SET NAMES utf8mb4;

CREATE TABLE IF NOT EXISTS tai_khoan (
    id INT UNSIGNED NOT NULL AUTO_INCREMENT,
    ten_dang_nhap VARCHAR(50) NOT NULL,
    mat_khau VARCHAR(255) NOT NULL,
    ho_ten VARCHAR(100) NOT NULL,
    vai_tro ENUM('admin', 'nhan_vien') NOT NULL,
    trang_thai ENUM('kich_hoat', 'bi_khoa') NOT NULL DEFAULT 'kich_hoat',
    PRIMARY KEY (id),
    UNIQUE KEY ten_dang_nhap (ten_dang_nhap)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

INSERT IGNORE INTO tai_khoan
    (ten_dang_nhap, mat_khau, ho_ten, vai_tro, trang_thai)
VALUES
    ('admin', '$2y$12$syLZ6guY9qm9Qv1iH06X2O3ECLh22BTziYyInl.9s14Tc7YfxOKKK', 'Quản trị viên', 'admin', 'kich_hoat'),
    ('nhanvien', '$2y$12$4weEclI42USlcz3bZ4zQGuTTymikgrtUyRPJZEl2zB6lpZg5WK6/e', 'Nhân viên kho', 'nhan_vien', 'kich_hoat');

CREATE TABLE IF NOT EXISTS danh_muc (
    id_danh_muc INT NOT NULL AUTO_INCREMENT,
    ten_danh_muc VARCHAR(100) NOT NULL,
    PRIMARY KEY (id_danh_muc),
    UNIQUE KEY uq_danh_muc_ten (ten_danh_muc)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS san_pham (
    id_san_pham INT NOT NULL AUTO_INCREMENT,
    ma_san_pham VARCHAR(50) NOT NULL,
    ten_san_pham VARCHAR(200) NOT NULL,
    id_danh_muc INT NULL,
    PRIMARY KEY (id_san_pham),
    UNIQUE KEY uq_san_pham_ma (ma_san_pham),
    CONSTRAINT fk_san_pham_danh_muc
        FOREIGN KEY (id_danh_muc)
        REFERENCES danh_muc (id_danh_muc)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS vai_tro (
    id_vai_tro INT NOT NULL AUTO_INCREMENT,
    ten_vai_tro VARCHAR(50) NOT NULL,
    PRIMARY KEY (id_vai_tro),
    UNIQUE KEY uq_vai_tro_ten (ten_vai_tro)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS nguoi_dung (
    id_nguoi_dung INT NOT NULL AUTO_INCREMENT,
    ten_nguoi_dung VARCHAR(80) NOT NULL,
    id_vai_tro INT NOT NULL,
    PRIMARY KEY (id_nguoi_dung),
    CONSTRAINT fk_nguoi_dung_vai_tro
        FOREIGN KEY (id_vai_tro)
        REFERENCES vai_tro (id_vai_tro)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS ke_kho (
    id_ke INT NOT NULL AUTO_INCREMENT,
    ma_ke VARCHAR(30) NOT NULL,
    ten_ke VARCHAR(100) NULL,
    PRIMARY KEY (id_ke),
    UNIQUE KEY uq_ke_kho_ma (ma_ke)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS vi_tri (
    id_vi_tri INT NOT NULL AUTO_INCREMENT,
    ma_vi_tri VARCHAR(30) NOT NULL,
    id_ke INT NOT NULL,
    PRIMARY KEY (id_vi_tri),
    UNIQUE KEY uq_vi_tri_ma (ma_vi_tri),
    CONSTRAINT fk_vi_tri_ke_kho
        FOREIGN KEY (id_ke)
        REFERENCES ke_kho (id_ke)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS cong_viec (
    id_cong_viec INT NOT NULL AUTO_INCREMENT,
    ma_cong_viec VARCHAR(30) NOT NULL,
    loai_cong_viec VARCHAR(30) NOT NULL,
    tieu_de VARCHAR(200) NOT NULL,
    trang_thai VARCHAR(30) NOT NULL DEFAULT 'Chờ nhận',
    id_nguoi_tao INT NOT NULL,
    thoi_gian_tao DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
    thoi_gian_hoan_thanh DATETIME NULL,
    PRIMARY KEY (id_cong_viec),
    UNIQUE KEY uq_cong_viec_ma (ma_cong_viec),
    CONSTRAINT fk_cong_viec_nguoi_tao
        FOREIGN KEY (id_nguoi_tao)
        REFERENCES nguoi_dung (id_nguoi_dung)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS phieu_chuyen_ke (
    id_phieu_chuyen INT NOT NULL AUTO_INCREMENT,
    ma_phieu_chuyen VARCHAR(30) NOT NULL,
    id_cong_viec INT NULL,
    id_nguoi_tao INT NOT NULL,
    ngay_chuyen DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
    ghi_chu VARCHAR(500) NULL,
    PRIMARY KEY (id_phieu_chuyen),
    UNIQUE KEY uq_phieu_chuyen_ke_ma (ma_phieu_chuyen),
    CONSTRAINT fk_phieu_chuyen_ke_cong_viec
        FOREIGN KEY (id_cong_viec)
        REFERENCES cong_viec (id_cong_viec),
    CONSTRAINT fk_phieu_chuyen_ke_nguoi_tao
        FOREIGN KEY (id_nguoi_tao)
        REFERENCES nguoi_dung (id_nguoi_dung)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS phieu_nhap_kho (
    id_phieu_nhap INT NOT NULL AUTO_INCREMENT,
    ma_phieu_nhap VARCHAR(30) NOT NULL,
    id_cong_viec INT NULL,
    loai_nhap VARCHAR(30) NOT NULL,
    ten_ben_tra VARCHAR(255) NULL,
    so_dien_thoai_ben_tra VARCHAR(20) NULL,
    dia_chi_ben_tra VARCHAR(500) NULL,
    id_nguoi_tao INT NOT NULL,
    ngay_nhap DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
    ghi_chu VARCHAR(500) NULL,
    PRIMARY KEY (id_phieu_nhap),
    UNIQUE KEY uq_phieu_nhap_kho_ma (ma_phieu_nhap),
    CONSTRAINT fk_phieu_nhap_kho_cong_viec
        FOREIGN KEY (id_cong_viec)
        REFERENCES cong_viec (id_cong_viec),
    CONSTRAINT fk_phieu_nhap_kho_nguoi_tao
        FOREIGN KEY (id_nguoi_tao)
        REFERENCES nguoi_dung (id_nguoi_dung)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS phieu_xuat_kho (
    id_phieu_xuat INT NOT NULL AUTO_INCREMENT,
    ma_phieu_xuat VARCHAR(30) NOT NULL,
    id_cong_viec INT NULL,
    id_nguoi_tao INT NOT NULL,
    ngay_xuat DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
    nguoi_nhan_hang VARCHAR(255) NULL,
    ghi_chu VARCHAR(500) NULL,
    PRIMARY KEY (id_phieu_xuat),
    UNIQUE KEY uq_phieu_xuat_kho_ma (ma_phieu_xuat),
    CONSTRAINT fk_phieu_xuat_kho_cong_viec
        FOREIGN KEY (id_cong_viec)
        REFERENCES cong_viec (id_cong_viec),
    CONSTRAINT fk_phieu_xuat_kho_nguoi_tao
        FOREIGN KEY (id_nguoi_tao)
        REFERENCES nguoi_dung (id_nguoi_dung)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS chi_tiet_chuyen_ke (
    id_chi_tiet_chuyen INT NOT NULL AUTO_INCREMENT,
    id_phieu_chuyen INT NOT NULL,
    id_san_pham INT NOT NULL,
    size VARCHAR(20) NULL,
    id_vi_tri_nguon INT NOT NULL,
    id_vi_tri_dich INT NOT NULL,
    so_luong INT NOT NULL,
    PRIMARY KEY (id_chi_tiet_chuyen),
    CONSTRAINT fk_chi_tiet_chuyen_ke_phieu
        FOREIGN KEY (id_phieu_chuyen)
        REFERENCES phieu_chuyen_ke (id_phieu_chuyen),
    CONSTRAINT fk_chi_tiet_chuyen_ke_san_pham
        FOREIGN KEY (id_san_pham)
        REFERENCES san_pham (id_san_pham),
    CONSTRAINT fk_chi_tiet_chuyen_ke_vi_tri_dich
        FOREIGN KEY (id_vi_tri_dich)
        REFERENCES vi_tri (id_vi_tri),
    CONSTRAINT fk_chi_tiet_chuyen_ke_vi_tri_nguon
        FOREIGN KEY (id_vi_tri_nguon)
        REFERENCES vi_tri (id_vi_tri)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS chi_tiet_cong_viec (
    id_chi_tiet_cong_viec INT NOT NULL AUTO_INCREMENT,
    id_cong_viec INT NOT NULL,
    id_san_pham INT NOT NULL,
    size VARCHAR(20) NULL,
    so_luong_yeu_cau INT NOT NULL,
    id_vi_tri_nguon INT NULL,
    id_vi_tri_dich INT NULL,
    ghi_chu VARCHAR(500) NULL,
    PRIMARY KEY (id_chi_tiet_cong_viec),
    CONSTRAINT fk_chi_tiet_cong_viec_cong_viec
        FOREIGN KEY (id_cong_viec)
        REFERENCES cong_viec (id_cong_viec),
    CONSTRAINT fk_chi_tiet_cong_viec_san_pham
        FOREIGN KEY (id_san_pham)
        REFERENCES san_pham (id_san_pham),
    CONSTRAINT fk_chi_tiet_cong_viec_vi_tri_dich
        FOREIGN KEY (id_vi_tri_dich)
        REFERENCES vi_tri (id_vi_tri),
    CONSTRAINT fk_chi_tiet_cong_viec_vi_tri_nguon
        FOREIGN KEY (id_vi_tri_nguon)
        REFERENCES vi_tri (id_vi_tri)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS chi_tiet_nhap_kho (
    id_chi_tiet_nhap INT NOT NULL AUTO_INCREMENT,
    id_phieu_nhap INT NOT NULL,
    id_san_pham INT NOT NULL,
    size VARCHAR(20) NULL,
    id_vi_tri INT NOT NULL,
    so_luong INT NOT NULL,
    PRIMARY KEY (id_chi_tiet_nhap),
    CONSTRAINT fk_chi_tiet_nhap_kho_phieu
        FOREIGN KEY (id_phieu_nhap)
        REFERENCES phieu_nhap_kho (id_phieu_nhap),
    CONSTRAINT fk_chi_tiet_nhap_kho_san_pham
        FOREIGN KEY (id_san_pham)
        REFERENCES san_pham (id_san_pham),
    CONSTRAINT fk_chi_tiet_nhap_kho_vi_tri
        FOREIGN KEY (id_vi_tri)
        REFERENCES vi_tri (id_vi_tri)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS chi_tiet_xuat_kho (
    id_chi_tiet_xuat INT NOT NULL AUTO_INCREMENT,
    id_phieu_xuat INT NOT NULL,
    id_san_pham INT NOT NULL,
    size VARCHAR(20) NULL,
    id_vi_tri INT NOT NULL,
    so_luong_yeu_cau INT NOT NULL,
    so_luong_thuc_nhan INT NULL,
    PRIMARY KEY (id_chi_tiet_xuat),
    CONSTRAINT fk_chi_tiet_xuat_kho_phieu
        FOREIGN KEY (id_phieu_xuat)
        REFERENCES phieu_xuat_kho (id_phieu_xuat),
    CONSTRAINT fk_chi_tiet_xuat_kho_san_pham
        FOREIGN KEY (id_san_pham)
        REFERENCES san_pham (id_san_pham),
    CONSTRAINT fk_chi_tiet_xuat_kho_vi_tri
        FOREIGN KEY (id_vi_tri)
        REFERENCES vi_tri (id_vi_tri)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS dieu_chinh_ton_kho (
    id_dieu_chinh INT NOT NULL AUTO_INCREMENT,
    ma_dieu_chinh VARCHAR(30) NOT NULL,
    id_san_pham INT NOT NULL,
    size VARCHAR(20) NULL,
    id_vi_tri INT NOT NULL,
    so_luong_he_thong INT NOT NULL,
    so_luong_thuc_te INT NOT NULL,
    chenh_lech INT GENERATED ALWAYS AS (so_luong_thuc_te - so_luong_he_thong) STORED,
    ly_do VARCHAR(500) NOT NULL,
    id_nguoi_thuc_hien INT NOT NULL,
    thoi_gian_dieu_chinh DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
    PRIMARY KEY (id_dieu_chinh),
    UNIQUE KEY uq_dieu_chinh_ton_kho_ma (ma_dieu_chinh),
    CONSTRAINT fk_dieu_chinh_ton_kho_san_pham
        FOREIGN KEY (id_san_pham)
        REFERENCES san_pham (id_san_pham),
    CONSTRAINT fk_dieu_chinh_ton_kho_vi_tri
        FOREIGN KEY (id_vi_tri)
        REFERENCES vi_tri (id_vi_tri),
    CONSTRAINT fk_dieu_chinh_ton_kho_nguoi_dung
        FOREIGN KEY (id_nguoi_thuc_hien)
        REFERENCES nguoi_dung (id_nguoi_dung)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS lich_su_cong_viec (
    id_lich_su_cong_viec INT NOT NULL AUTO_INCREMENT,
    id_cong_viec INT NOT NULL,
    id_nguoi_dung INT NOT NULL,
    hanh_dong VARCHAR(100) NOT NULL,
    trang_thai_cu VARCHAR(30) NULL,
    trang_thai_moi VARCHAR(30) NULL,
    ghi_chu VARCHAR(500) NULL,
    thoi_gian DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
    PRIMARY KEY (id_lich_su_cong_viec),
    CONSTRAINT fk_lich_su_cong_viec_cong_viec
        FOREIGN KEY (id_cong_viec)
        REFERENCES cong_viec (id_cong_viec),
    CONSTRAINT fk_lich_su_cong_viec_nguoi_dung
        FOREIGN KEY (id_nguoi_dung)
        REFERENCES nguoi_dung (id_nguoi_dung)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS lich_su_ton_kho (
    id_lich_su_ton_kho INT NOT NULL AUTO_INCREMENT,
    id_san_pham INT NOT NULL,
    size VARCHAR(20) NULL,
    id_vi_tri INT NOT NULL,
    loai_giao_dich VARCHAR(30) NOT NULL,
    so_luong_thay_doi INT NOT NULL,
    loai_tham_chieu VARCHAR(30) NOT NULL,
    ma_tham_chieu INT NOT NULL,
    id_nguoi_thuc_hien INT NOT NULL,
    thoi_gian DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
    ghi_chu VARCHAR(500) NULL,
    PRIMARY KEY (id_lich_su_ton_kho),
    CONSTRAINT fk_lich_su_ton_kho_san_pham
        FOREIGN KEY (id_san_pham)
        REFERENCES san_pham (id_san_pham),
    CONSTRAINT fk_lich_su_ton_kho_vi_tri
        FOREIGN KEY (id_vi_tri)
        REFERENCES vi_tri (id_vi_tri),
    CONSTRAINT fk_lich_su_ton_kho_nguoi_dung
        FOREIGN KEY (id_nguoi_thuc_hien)
        REFERENCES nguoi_dung (id_nguoi_dung)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS phan_cong_cong_viec (
    id_phan_cong INT NOT NULL AUTO_INCREMENT,
    id_cong_viec INT NOT NULL,
    id_nguoi_dung INT NOT NULL,
    thoi_gian_nhan DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
    trang_thai_phan_cong VARCHAR(30) NOT NULL DEFAULT 'Đang thực hiện',
    PRIMARY KEY (id_phan_cong),
    UNIQUE KEY uq_phan_cong_cong_viec_cong_viec (id_cong_viec),
    CONSTRAINT fk_phan_cong_cong_viec_cong_viec
        FOREIGN KEY (id_cong_viec)
        REFERENCES cong_viec (id_cong_viec),
    CONSTRAINT fk_phan_cong_cong_viec_nguoi_dung
        FOREIGN KEY (id_nguoi_dung)
        REFERENCES nguoi_dung (id_nguoi_dung)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS ton_kho (
    id_ton_kho INT NOT NULL AUTO_INCREMENT,
    id_san_pham INT NOT NULL,
    size VARCHAR(20) NULL,
    id_vi_tri INT NOT NULL,
    so_luong INT NOT NULL DEFAULT 0,
    size_la_null TINYINT GENERATED ALWAYS AS (size IS NULL) STORED,
    size_so_sanh VARCHAR(20) GENERATED ALWAYS AS (COALESCE(size, '')) STORED,
    PRIMARY KEY (id_ton_kho),
    UNIQUE KEY uq_ton_kho_san_pham_size_vi_tri
        (id_san_pham, size_la_null, size_so_sanh, id_vi_tri),
    CONSTRAINT fk_ton_kho_san_pham
        FOREIGN KEY (id_san_pham)
        REFERENCES san_pham (id_san_pham),
    CONSTRAINT fk_ton_kho_vi_tri
        FOREIGN KEY (id_vi_tri)
        REFERENCES vi_tri (id_vi_tri)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Nạp dữ liệu mẫu theo thứ tự bảng cha trước, bảng con sau.
INSERT INTO danh_muc (id_danh_muc, ten_danh_muc) VALUES
    (1, 'Ví'),
    (2, 'Dép'),
    (3, 'Giày');

INSERT INTO vai_tro (id_vai_tro, ten_vai_tro) VALUES
    (1, 'Manager'),
    (2, 'Nhân viên');

INSERT INTO ke_kho (id_ke, ma_ke, ten_ke) VALUES
    (1, 'A-01', 'Kệ A-01'),
    (2, 'A-02', 'Kệ A-02'),
    (3, 'A-03', 'Kệ A-03'),
    (4, 'B-01', 'Kệ B-01'),
    (5, 'B-02', 'Kệ B-02'),
    (6, 'B-03', 'Kệ B-03'),
    (7, 'C-01', 'Kệ C-01'),
    (8, 'C-02', 'Kệ C-02'),
    (9, 'C-03', 'Kệ C-03');

INSERT INTO san_pham (id_san_pham, ma_san_pham, ten_san_pham, id_danh_muc) VALUES
    (1, 'MNMCRX', 'Ví mini mecury xanh', 1),
    (2, 'MCRX', 'Ví mecury xanh', 1),
    (3, 'MNMCRD', 'Ví mini mecury đen', 1),
    (4, 'MCRD', 'Ví mecury đen', 1),
    (5, 'MULE39D', 'Dép Mule đen', 2),
    (6, 'MULE40D', 'Dép Mule đen', 2),
    (7, 'MULE41D', 'Dép Mule đen', 2),
    (8, 'MULE39DT', 'Dép Mule đen trắng', 2),
    (9, 'MULE40DT', 'Dép Mule đen trắng', 2),
    (10, 'MULE41DT', 'Dép Mule đen trắng', 2),
    (11, 'RON39D', 'Giày Ron đen', 3),
    (12, 'RON41D', 'Giày Ron đen', 3),
    (13, 'RON40D', 'Giày Ron đen', 3),
    (14, 'RON39DT', 'Giày Ron đen trắng', 3),
    (15, 'RON41DT', 'Giày Ron đen trắng', 3),
    (16, 'RON40DT', 'Giày Ron đen trắng', 3);

INSERT INTO nguoi_dung (id_nguoi_dung, ten_nguoi_dung, id_vai_tro) VALUES
    (1, 'Đạt', 1),
    (2, 'Đăng', 2),
    (3, 'Nhân viên 01', 2);

INSERT INTO vi_tri (id_vi_tri, ma_vi_tri, id_ke) VALUES
    (1, 'A-01-01', 1),
    (2, 'A-01-02', 1),
    (3, 'A-01-03', 1),
    (4, 'A-02-01', 2),
    (5, 'A-02-02', 2),
    (6, 'A-02-03', 2),
    (7, 'A-03-01', 3),
    (8, 'A-03-02', 3),
    (9, 'A-03-03', 3),
    (10, 'B-01-01', 4),
    (11, 'B-01-02', 4),
    (12, 'B-01-03', 4),
    (13, 'B-02-01', 5),
    (14, 'B-02-02', 5),
    (15, 'B-02-03', 5),
    (16, 'B-03-01', 6),
    (17, 'B-03-02', 6),
    (18, 'B-03-03', 6),
    (19, 'C-01-01', 7),
    (20, 'C-01-02', 7),
    (21, 'C-01-03', 7),
    (22, 'C-02-01', 8),
    (23, 'C-02-02', 8),
    (24, 'C-02-03', 8),
    (25, 'C-03-01', 9),
    (26, 'C-03-02', 9),
    (27, 'C-03-03', 9);

INSERT INTO cong_viec
    (id_cong_viec, ma_cong_viec, loai_cong_viec, tieu_de, trang_thai,
     id_nguoi_tao, thoi_gian_tao, thoi_gian_hoan_thanh)
VALUES
    (1, 'CK-DEMO-001', 'Chuyển kệ',
     'Chuyển dép Mule đen từ A-01-01 sang A-03-02', 'Hoàn thành', 1,
     '2026-11-05 09:47:46', '2026-11-05 09:47:56');

INSERT INTO phieu_chuyen_ke
    (id_phieu_chuyen, ma_phieu_chuyen, id_cong_viec, id_nguoi_tao, ngay_chuyen, ghi_chu)
VALUES
    (1, 'PCK-DEMO-001', 1, 2, '2026-11-05 09:47:56',
     'Chuyển 5 đôi MULE39D size 39');

INSERT INTO chi_tiet_chuyen_ke
    (id_chi_tiet_chuyen, id_phieu_chuyen, id_san_pham, size,
     id_vi_tri_nguon, id_vi_tri_dich, so_luong)
VALUES
    (1, 1, 5, '39', 1, 8, 5);

INSERT INTO chi_tiet_cong_viec
    (id_chi_tiet_cong_viec, id_cong_viec, id_san_pham, size,
     so_luong_yeu_cau, id_vi_tri_nguon, id_vi_tri_dich, ghi_chu)
VALUES
    (1, 1, 5, '39', 5, 1, 8, NULL);

INSERT INTO phan_cong_cong_viec
    (id_phan_cong, id_cong_viec, id_nguoi_dung, thoi_gian_nhan, trang_thai_phan_cong)
VALUES
    (1, 1, 2, '2026-11-05 09:47:56', 'Hoàn thành');

INSERT INTO lich_su_cong_viec
    (id_lich_su_cong_viec, id_cong_viec, id_nguoi_dung, hanh_dong,
     trang_thai_cu, trang_thai_moi, ghi_chu, thoi_gian)
VALUES
    (1, 1, 1, 'Tạo công việc', NULL, 'Chờ nhận',
     'Yêu cầu chuyển 5 đôi MULE39D', '2026-11-05 09:47:46'),
    (2, 1, 2, 'Nhận công việc', 'Chờ nhận', 'Đang thực hiện',
     'Đăng nhận công việc chuyển kệ', '2026-11-05 09:47:56'),
    (3, 1, 2, 'Hoàn thành chuyển kệ', 'Đang thực hiện', 'Hoàn thành',
     'Đã chuyển 5 đôi MULE39D size 39', '2026-11-05 09:47:56');

INSERT INTO ton_kho
    (id_ton_kho, id_san_pham, size, id_vi_tri, so_luong)
VALUES
    (1, 1, NULL, 19, 40),
    (2, 2, NULL, 20, 25),
    (3, 3, NULL, 19, 50),
    (4, 4, NULL, 20, 10),
    (5, 5, '39', 1, 15),
    (6, 5, '39', 7, 19),
    (7, 6, '40', 2, 50),
    (8, 7, '41', 3, 30),
    (9, 8, '39', 4, 50),
    (10, 9, '40', 5, 20),
    (11, 10, '41', 6, 30),
    (12, 10, '41', 9, 23),
    (13, 11, '39', 10, 20),
    (14, 12, '41', 11, 45),
    (15, 12, '41', 13, 12),
    (16, 13, '40', 12, 60),
    (17, 14, '39', 13, 20),
    (18, 15, '41', 14, 45),
    (19, 16, '40', 15, 60),
    (20, 5, '39', 8, 5);

INSERT INTO lich_su_ton_kho
    (id_lich_su_ton_kho, id_san_pham, size, id_vi_tri, loai_giao_dich,
     so_luong_thay_doi, loai_tham_chieu, ma_tham_chieu,
     id_nguoi_thuc_hien, thoi_gian, ghi_chu)
VALUES
    (1, 5, '39', 1, 'Chuyển kệ', -5, 'Phiếu chuyển kệ', 1, 2,
     '2026-11-05 09:47:56', 'Chuyển hàng đi từ A-01-01'),
    (2, 5, '39', 8, 'Chuyển kệ', 5, 'Phiếu chuyển kệ', 1, 2,
     '2026-11-05 09:47:56', 'Nhận hàng chuyển đến A-03-02');
