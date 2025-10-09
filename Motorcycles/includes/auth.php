<?php
// Controle de sessão

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

/**
 * Quando o login estiver pronto:
 * $_SESSION['user'] = [
 *   'id'     => 123,
 *   'login'  => 'abc123',
 *   'nome'   => 'Fulano da Silva',
 *   'perfil' => 'admin' | 'cliente'
 * ];
 */

function currentUser(): ?array {
    return $_SESSION['user'] ?? null;
}

function isLoggedIn(): bool {
    // O usuário está logado se a sessão 'user' existe E a 2FA foi verificada
    return isset($_SESSION['user']) && isset($_SESSION['2fa_verified']) && $_SESSION['2fa_verified'] === true;
}

function basePath(): string {
    $host = $_SERVER['HTTP_HOST'] ?? 'localhost';
    $path = '/Motorcycles'; // pasta do projeto
    return "http://{$host}{$path}";
}
