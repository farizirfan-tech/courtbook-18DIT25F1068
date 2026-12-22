<?php
/*
Full Name: [Nama Penuh]
Student Reg. Number: [No. Pendaftaran]
Class: [Kelas]
Track & Group: [Track & Group]
Course: DFP40443 - Full Stack Web Development
Assessment: Practical Work 1
Academic Session: Session II : 2026/2027
*/

const TIMEOUT_SECONDS = 600; 

session_set_cookie_params([
    'httponly' => true,
    'samesite' => 'Lax',
    'secure' => !empty($_SERVER['HTTPS']),
]);
session_start();

function endSession(): void
{
    $_SESSION = [];
    if (ini_get('session.use_cookies')) {
        $params = session_get_cookie_params();
        setcookie(session_name(), '', time() - 3600, $params['path'], $params['domain'], $params['secure'], $params['httponly']);
    }
    session_destroy();
}

function requireLogin(): void
{
    if (($_SESSION['authenticated'] ?? false) !== true) {
        header('Location: login.php?status=login');
        exit;
    }
    if (time() - (int) ($_SESSION['lastActivity'] ?? 0) > TIMEOUT_SECONDS) {
        endSession();
        header('Location: login.php?status=timeout');
        exit;
    }
    $_SESSION['lastActivity'] = time();
}