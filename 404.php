<?php
session_start();
http_response_code(404);
header('Cache-Control: no-store');
header('X-Robots-Tag: noindex, nofollow');

$basePath = rtrim(str_replace('\\', '/', dirname($_SERVER['SCRIPT_NAME'])), '/') . '/';
$isLoggedIn = isset($_SESSION['status_login']) && $_SESSION['status_login'] === true;
$returnUrl = $basePath . ($isLoggedIn ? 'data-akses' : 'login');
$returnLabel = $isLoggedIn ? 'Kembali ke Dashboard' : 'Kembali ke Login';

function escapeErrorPage(string $value): string
{
    return htmlspecialchars($value, ENT_QUOTES, 'UTF-8');
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>404 - Halaman Tidak Ditemukan | SparepartME</title>
    <link rel="icon" type="image/png" href="<?= escapeErrorPage($basePath) ?>img/logo.png">
    <link rel="stylesheet" href="<?= escapeErrorPage($basePath) ?>css/error.css">
</head>
<body>
    <header class="error-header">
        <a class="error-brand" href="<?= escapeErrorPage($returnUrl) ?>">
            <img src="<?= escapeErrorPage($basePath) ?>img/logo.png" alt="" width="32" height="32">
            <span>Maintenance Site 2</span>
        </a>
    </header>

    <main class="error-main">
        <section class="error-content" aria-labelledby="error-title">
            <img class="error-illustration"
                src="<?= escapeErrorPage($basePath) ?>assets/img/error-404-monochrome.svg"
                alt="" width="280" height="286">
            <div class="error-message">
                <p class="error-code">404</p>
                <h1 id="error-title">Halaman tidak ditemukan</h1>
                <p class="error-description">
                    Maaf, halaman yang Anda cari tidak ditemukan atau sudah tidak tersedia.
                </p>
                <div class="error-actions">
                    <a class="error-button" href="<?= escapeErrorPage($returnUrl) ?>">
                        <?= escapeErrorPage($returnLabel) ?>
                    </a>
                </div>
            </div>
        </section>
    </main>

    <footer class="error-footer">
        <span>Sparepart Maintenance</span>
        <span>Inti Everspring Indonesia &middot; Site 2</span>
    </footer>
</body>
</html>
