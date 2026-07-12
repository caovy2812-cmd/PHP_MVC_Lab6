<?php
function e(?string $str): string {
    return htmlspecialchars((string)$str, ENT_QUOTES, 'UTF-8');
}

function redirect(string $url): void {
    
    header("Location: /lab6/public/index.php" . $url);
    exit;
}

function require_login(): void {
    if (empty($_SESSION['user_id'])) {
        $_SESSION['flash']['error'] = 'Vui lòng đăng nhập.';
        redirect('/login');
    }
    if (isset($_SESSION['last_activity']) && (time() - $_SESSION['last_activity']) > 900) {
        $_SESSION = [];
        session_destroy();
        redirect('/login');
    }
    $_SESSION['last_activity'] = time();
}
