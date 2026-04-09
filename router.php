<?php
// router.php
$uri = parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH);

if ($uri !== '/' && file_exists(__DIR__ . $uri)) {
    return false; // biarkan file statis (CSS, JS, gambar) diproses
} else {
    include __DIR__ . '/index.php'; // fallback ke index.php
}
?>
