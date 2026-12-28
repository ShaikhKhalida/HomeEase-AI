<?php
// 1) Update database settings if your XAMPP configuration differs.
define('DB_HOST', 'localhost');
define('DB_NAME', 'homeease_ai');
define('DB_USER', 'root');
define('DB_PASS', '');

// 2) Add your WhatsApp number with country code, digits only.
// Example India: 919876543210 (do not include + or spaces).
define('WHATSAPP_NUMBER', '91XXXXXXXXXX');

// 3) Optional AI setup: add a Gemini API key from Google AI Studio.
// Keep this key on the server; never put it in JavaScript or public HTML.
define('GEMINI_API_KEY', 'PASTE_YOUR_GEMINI_API_KEY_HERE');
define('GEMINI_MODEL', 'gemini-2.5-flash');

// 4) Gmail SMTP is configured in mailer.php after installing PHPMailer.
// Use a Google App Password, not your normal Gmail password.

if (session_status() === PHP_SESSION_NONE) session_start();

function db(): PDO {
    static $pdo = null;
    if ($pdo === null) {
        $dsn = 'mysql:host=' . DB_HOST . ';dbname=' . DB_NAME . ';charset=utf8mb4';
        $pdo = new PDO($dsn, DB_USER, DB_PASS, [
            PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
            PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
        ]);
    }
    return $pdo;
}
function e($value): string { return htmlspecialchars((string)$value, ENT_QUOTES, 'UTF-8'); }
function require_login(): void {
    if (empty($_SESSION['user_id'])) { header('Location: index.php'); exit; }
}
function csrf_token(): string {
    if (empty($_SESSION['csrf'])) $_SESSION['csrf'] = bin2hex(random_bytes(32));
    return $_SESSION['csrf'];
}
function verify_csrf(): void {
    if ($_SERVER['REQUEST_METHOD'] === 'POST' &&
        !hash_equals($_SESSION['csrf'] ?? '', $_POST['csrf'] ?? '')) {
        http_response_code(419); exit('Session expired. Refresh and try again.');
    }
}
