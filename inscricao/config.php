<?php
// Código por: github.com/mths1901

header('Access-Control-Allow-Origin: *');
date_default_timezone_set('America/Sao_Paulo');

// Configurações do banco de dados
define('DB_HOST', 'localhost');
define('DB_NAME', 'u683328808_series');
define('DB_USER', 'u683328808_seriesxtxwk');
define('DB_PASS', 'Kamaitachi3301');

// Configuração do Mercado Pago
define('ACESS_TOKEN', 'APP_USR-1859729389051105-081710-419fc03ef81bb96eccd2cd9988386f51-1976176579');

// URL de notificação (webhook) - ALTERE PARA SEU DOMÍNIO
define('NOTIFICATION_URL', 'https://seudominio.com/notification.php');

// Valores das inscrições
define('VALOR_SEM_VISITANTE', 120.00);
define('VALOR_COM_VISITANTE', 100.00);
define('VALOR_VISITANTE', 100.00);

// Cria diretórios necessários
$dirs = ['uploads', 'transactions'];
foreach ($dirs as $dir) {
    if (!is_dir($dir)) {
        mkdir($dir, 0755, true);
    }
}

// Função para conectar ao banco de dados
function getDBConnection() {
    try {
        $pdo = new PDO(
            "mysql:host=" . DB_HOST . ";dbname=" . DB_NAME . ";charset=utf8mb4",
            DB_USER,
            DB_PASS,
            [
                PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
                PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
                PDO::ATTR_EMULATE_PREPARES => false
            ]
        );
        return $pdo;
    } catch (PDOException $e) {
        die("Erro de conexão com o banco de dados: " . $e->getMessage());
    }
}

// Função para gerar UUID
function generateUUID() {
    return sprintf(
        '%04x%04x-%04x-%04x-%04x-%04x%04x%04x',
        mt_rand(0, 0xffff),
        mt_rand(0, 0xffff),
        mt_rand(0, 0xffff),
        mt_rand(0, 0x0fff) | 0x4000,
        mt_rand(0, 0x3fff) | 0x8000,
        mt_rand(0, 0xffff),
        mt_rand(0, 0xffff),
        mt_rand(0, 0xffff)
    );
}

// Função para gerar string aleatória
function geraString($length) {
    return substr(str_shuffle(str_repeat('0123456789ABCDEFGHIJKLMNOPQRSTUVWXYZ', $length)), 0, $length);
}