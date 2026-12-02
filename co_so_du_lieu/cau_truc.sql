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
    ('nhanvien', 'nhanvien', 'Nhân viên kho', 'nhan_vien', 'kich_hoat')
ON DUPLICATE KEY UPDATE
    mat_khau = VALUES(mat_khau),
    ho_ten = VALUES(ho_ten),
    vai_tro = VALUES(vai_tro),
    trang_thai = VALUES(trang_thai);
