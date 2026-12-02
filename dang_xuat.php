<?php
session_start();

$_SESSION = [];

if (ini_get("session.use_cookies")) {
    $tham_so = session_get_cookie_params();
    setcookie(
        session_name(),
        "",
        time() - 42000,
        $tham_so["path"],
        $tham_so["domain"],
        $tham_so["secure"],
        $tham_so["httponly"]
    );
}

session_destroy();
header("Location: dang_nhap.php");
exit;