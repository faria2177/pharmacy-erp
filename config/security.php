<?php
function generate_csrf_token() {
    if (empty($_SESSION['csrf_token'])) {
        $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
    }
    return $_SESSION['csrf_token'];
}

function verify_csrf_token($token) {
    if (!hash_equals($_SESSION['csrf_token'] ?? '', $token)) {
        die('CSRF Token Validation Failed!');
    }
}

function sanitize_output($data) {
    return htmlspecialchars($data, ENT_QUOTES, 'UTF-8');
}

function sanitize_input($data) {
    if (is_array($data)) return array_map('sanitize_input', $data);
    return htmlspecialchars(strip_tags(trim($data)), ENT_QUOTES, 'UTF-8');
}

function hash_password($password) { return password_hash($password, PASSWORD_BCRYPT); }
function verify_password($password, $hash) { return password_verify($password, $hash); }