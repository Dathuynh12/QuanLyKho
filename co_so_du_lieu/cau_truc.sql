CREATE DATABASE IF NOT EXISTS quanlykho
CHARACTER SET utf8mb4
COLLATE utf8mb4_unicode_ci;

USE quanlykho;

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

INSERT INTO tai_khoan
    (ten_dang_nhap, mat_khau, ho_ten, vai_tro, trang_thai)
VALUES
    ('admin', '$2y$12$syLZ6guY9qm9Qv1iH06X2O3ECLh22BTziYyInl.9s14Tc7YfxOKKK', 'Quản trị viên', 'admin', 'kich_hoat'),
    ('nhanvien', '$2y$12$4weEclI42USlcz3bZ4zQGuTTymikgrtUyRPJZEl2zB6lpZg5WK6/e', 'Nhân viên kho', 'nhan_vien', 'kich_hoat')
ON DUPLICATE KEY UPDATE
    mat_khau = VALUES(mat_khau),
    ho_ten = VALUES(ho_ten),
    vai_tro = VALUES(vai_tro),
    trang_thai = VALUES(trang_thai);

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
