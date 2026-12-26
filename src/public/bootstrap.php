<?php
declare(strict_types=1);
ini_set('session.use_strict_mode','1');
session_set_cookie_params(['httponly'=>true,'samesite'=>'Lax','secure'=>!empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off']);
session_start();
function db(): PDO {
    static $pdo;
    if (!$pdo) {
        foreach (['DB_HOST','DB_NAME','DB_USER','DB_PASSWORD'] as $key) {
            if (getenv($key) === false) throw new RuntimeException('Database configuration missing');
        }
        $pdo = new PDO('mysql:host='.getenv('DB_HOST').';dbname='.getenv('DB_NAME').';charset=utf8mb4',getenv('DB_USER'),getenv('DB_PASSWORD'),[PDO::ATTR_ERRMODE=>PDO::ERRMODE_EXCEPTION,PDO::ATTR_DEFAULT_FETCH_MODE=>PDO::FETCH_ASSOC,PDO::ATTR_EMULATE_PREPARES=>false]);
    }
    return $pdo;
}
function e(string $s): string { return htmlspecialchars($s,ENT_QUOTES,'UTF-8'); }
function csrf(): string { return $_SESSION['csrf'] ??= bin2hex(random_bytes(32)); }
function verify_post(): void {
    if ($_SERVER['REQUEST_METHOD'] !== 'POST' || !hash_equals(csrf(),(string)($_POST['csrf']??''))) { http_response_code(403); exit('Invalid request'); }
}
function field(string $name): string { return is_string($_POST[$name]??null)?$_POST[$name]:''; }
function current_user(): ?array {
    if (empty($_SESSION['user_id'])) return null;
    $q=db()->prepare('SELECT u.*,r.role_name FROM users u JOIN roles r USING(role_id) WHERE user_id=? AND status=\'active\'');
    $q->execute([$_SESSION['user_id']]); return $q->fetch()?:null;
}
function require_user(): array { $u=current_user(); if (!$u) { header('Location: login.php'); exit; } return $u; }
function require_admin(): array { $u=require_user(); if ($u['role_name']!=='admin') {http_response_code(403);exit('Forbidden');} return $u; }
function redirect(string $path): never { header('Location: '.$path, true,303); exit; }
function page(string $title): void { echo '<!doctype html><html lang="en"><meta charset="utf-8"><meta name="viewport" content="width=device-width"><title>'.e($title).'</title><link rel="stylesheet" href="style.css"><main><h1>'.e($title).'</h1>'; }
function token(): void { echo '<input type="hidden" name="csrf" value="'.e(csrf()).'">'; }
