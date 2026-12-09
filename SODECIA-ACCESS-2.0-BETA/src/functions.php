<?php
function admin_exists(PDO $pdo): bool { return (int)$pdo->query("SELECT COUNT(*) FROM users WHERE role='admin'")->fetchColumn()>0; }
function current_user(): array { return $_SESSION['user'] ?? []; }
function require_login(): void { if (empty($_SESSION['user'])) { header('Location: index.php?page=login'); exit; } }
function csrf_token(): string { if(empty($_SESSION['csrf'])) $_SESSION['csrf']=bin2hex(random_bytes(32)); return $_SESSION['csrf']; }
function csrf_check(): void { if(!hash_equals($_SESSION['csrf']??'',$_POST['csrf']??'')){http_response_code(419);exit('Pedido inválido. Atualize a página e tente novamente.');} }
function h($v): string { return htmlspecialchars((string)$v,ENT_QUOTES|ENT_SUBSTITUTE,'UTF-8'); }
function audit(PDO $pdo, ?int $uid, string $action, string $details): void { $q=$pdo->prepare('INSERT INTO activity_log(user_id,action,details,ip_address) VALUES(?,?,?,?)'); $q->execute([$uid,$action,$details,$_SERVER['REMOTE_ADDR']??'']); }
function flash(?string $message=null): ?string { if($message!==null){$_SESSION['flash']=$message;return null;} $m=$_SESSION['flash']??null;unset($_SESSION['flash']);return $m; }
function render(string $page,array $data=[]): void { extract($data); $flash=flash(); require __DIR__.'/../views/layout.php'; }
