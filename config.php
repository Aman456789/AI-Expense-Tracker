<?php
header('X-Content-Type-Options: nosniff');
header('X-Frame-Options: DENY');
header('Referrer-Policy: strict-origin-when-cross-origin');
header('Permissions-Policy: geolocation=(), microphone=(), camera=()');

ini_set('session.cookie_httponly', '1');
ini_set('session.cookie_samesite', 'Lax');
ini_set('session.use_strict_mode', '1');
ini_set('session.use_only_cookies', '1');
ini_set('session.gc_maxlifetime', '3600');

if (!empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off') {
    ini_set('session.cookie_secure', '1');
}

session_start();

define('DB_HOST', getenv('DB_HOST') ?: 'localhost:3306');
define('DB_USER', getenv('DB_USER') ?: 'root');
define('DB_PASS', getenv('DB_PASS') ?: '');
define('DB_NAME', getenv('DB_NAME') ?: 'expensetracker');


$conn = new mysqli(DB_HOST, DB_USER, DB_PASS, DB_NAME);

if ($conn->connect_error) {
    error_log('DB connection error: ' . $conn->connect_error);
    http_response_code(503);
    exit('Service temporarily unavailable. Please try again later.');
}

$conn->set_charset('utf8mb4');

// Normalises input for storage. SQL injection is handled at the query layer via prepared statements;
// HTML encoding is deferred to output via htmlspecialchars() to avoid double-encoding stored data.
function clean_input(string $data): string {
    return trim(stripslashes($data));
}

function is_logged_in(): bool {
    return !empty($_SESSION['user_id']) && is_int($_SESSION['user_id']);
}

function require_login(): void {
    if (!is_logged_in()) {
        header('Location: login.php');
        exit();
    }
}

function format_currency(float $amount): string {
    return '₹' . number_format($amount, 2);
}

function csrf_token(): string {
    if (empty($_SESSION['csrf_token'])) {
        $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
    }
    return $_SESSION['csrf_token'];
}

function csrf_field(): string {
    return '<input type="hidden" name="csrf_token" value="' . htmlspecialchars(csrf_token(), ENT_QUOTES, 'UTF-8') . '">';
}

function verify_csrf(): bool {
    $submitted = $_POST['csrf_token'] ?? '';
    return !empty($submitted)
        && !empty($_SESSION['csrf_token'])
        && hash_equals($_SESSION['csrf_token'], $submitted);
}

// APCu-backed rate limiter per key. Falls back to permissive (returns false) when APCu is unavailable.
function is_rate_limited(string $key, int $max_attempts, int $window_seconds): bool {
    if (!function_exists('apcu_fetch')) return false;
    $count = apcu_fetch($key, $found);
    if (!$found) {
        apcu_store($key, 1, $window_seconds);
        return false;
    }
    if ((int)$count >= $max_attempts) return true;
    apcu_inc($key);
    return false;
}

date_default_timezone_set('Asia/Kolkata');

define('GEMINI_API_KEY', 'AAPKI_GEMINI_API_KEY_YAHAN_DAALO');

function get_ai_insight($income, $expense) {
    // Agar session mein pehle se tip hai, toh wahi return karo (Fast Load)
    if (!empty($_SESSION['ai_daily_tip'])) {
        return $_SESSION['ai_daily_tip'];
    }

    $api_key = GEMINI_API_KEY;
    $url = "https://generativelanguage.googleapis.com/v1beta/models/gemini-1.5-flash:generateContent?key=" . $api_key;
    
    // Prompt for the AI
    $prompt = "Act as a financial advisor. My total income this month is ₹{$income} and my expenses are ₹{$expense}. Give me a short, highly encouraging 2-sentence financial tip or warning. Do not use bolding or special formatting, keep it plain text.";

    $data = [
        "contents" => [
            ["parts" => [["text" => $prompt]]]
        ]
    ];

    $ch = curl_init($url);
    curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
    curl_setopt($ch, CURLOPT_POST, true);
    curl_setopt($ch, CURLOPT_HTTPHEADER, ['Content-Type: application/json']);
    curl_setopt($ch, CURLOPT_POSTFIELDS, json_encode($data));
    // Localhost par SSL error se bachne ke liye
    curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, false); 

    $response = curl_exec($ch);
    curl_close($ch);

    $result = json_decode($response, true);
    
    $ai_text = "Keep tracking your expenses to stay financially healthy!"; // Fallback
    if (isset($result['candidates'][0]['content']['parts'][0]['text'])) {
        $ai_text = $result['candidates'][0]['content']['parts'][0]['text'];
    }

    // Response ko session mein save karo taaki page refresh par dobara API call na ho
    $_SESSION['ai_daily_tip'] = trim($ai_text);
    
    return $_SESSION['ai_daily_tip'];
}