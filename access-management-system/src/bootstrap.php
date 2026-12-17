<?php
declare(strict_types=1);
$configFile=__DIR__.'/../config/database.php';
if (file_exists($configFile)) {
    $db=require $configFile;
} else {
    $db=[
      'host'=>getenv('DB_HOST') ?: '127.0.0.1',
      'port'=>getenv('DB_PORT') ?: '3306',
      'database'=>getenv('DB_NAME') ?: 'sodecia_access',
      'username'=>getenv('DB_USER') ?: 'sodecia_app',
      'password'=>getenv('DB_PASSWORD') ?: ''
    ];
}
$dsn=sprintf('mysql:host=%s;port=%s;dbname=%s;charset=utf8mb4',$db['host'],$db['port'],$db['database']);
try { $pdo=new PDO($dsn,$db['username'],$db['password'],[PDO::ATTR_ERRMODE=>PDO::ERRMODE_EXCEPTION,PDO::ATTR_DEFAULT_FETCH_MODE=>PDO::FETCH_ASSOC,PDO::ATTR_EMULATE_PREPARES=>false]); }
catch(Throwable $e) { http_response_code(500); exit('Não foi possível ligar à base de dados. Verifique a configuração da base de dados.'); }
require_once __DIR__.'/functions.php';
