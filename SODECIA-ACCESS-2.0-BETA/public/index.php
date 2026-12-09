<?php
declare(strict_types=1);
session_start();
require_once __DIR__ . '/../src/bootstrap.php';

$page = $_GET['page'] ?? 'dashboard';
$method = $_SERVER['REQUEST_METHOD'] ?? 'GET';

if ($page === 'setup') {
    if (admin_exists($pdo)) { http_response_code(403); exit('Instalação já concluída.'); }
    if ($method === 'POST') {
        csrf_check();
        $name = trim($_POST['name'] ?? '');
        $email = strtolower(trim($_POST['email'] ?? ''));
        $password = $_POST['password'] ?? '';
        if ($name === '' || !filter_var($email, FILTER_VALIDATE_EMAIL) || strlen($password) < 12) {
            $error = 'Preencha os campos. A palavra-passe deve ter pelo menos 12 caracteres.';
        } else {
            $stmt = $pdo->prepare("INSERT INTO users(name,email,password_hash,role,is_active) VALUES(?,?,?,'admin',1)");
            $stmt->execute([$name,$email,password_hash($password, PASSWORD_DEFAULT)]);
            audit($pdo, (int)$pdo->lastInsertId(), 'setup', 'Primeiro administrador criado');
            header('Location: index.php?page=login'); exit;
        }
    }
    render('setup', ['error'=>$error ?? null]); exit;
}

if ($page === 'login' && $method === 'POST') {
    csrf_check();
    $stmt = $pdo->prepare('SELECT * FROM users WHERE email=? AND is_active=1');
    $stmt->execute([strtolower(trim($_POST['email'] ?? ''))]);
    $u = $stmt->fetch();
    if ($u && password_verify($_POST['password'] ?? '', $u['password_hash'])) {
        session_regenerate_id(true);
        $_SESSION['user'] = ['id'=>(int)$u['id'],'name'=>$u['name'],'email'=>$u['email'],'role'=>$u['role']];
        audit($pdo, (int)$u['id'], 'login', 'Início de sessão');
        header('Location: index.php'); exit;
    }
    $error = 'Credenciais inválidas ou conta inativa.';
}
if ($page === 'logout') {
    if (!empty($_SESSION['user'])) audit($pdo, $_SESSION['user']['id'], 'logout', 'Fim de sessão');
    $_SESSION = [];
    session_destroy();
    header('Location: index.php?page=login'); exit;
}
if ($page === 'login') { render('login', ['error'=>$error ?? null]); exit; }

if (!admin_exists($pdo)) { header('Location: index.php?page=setup'); exit; }
require_login();
$user = current_user();
$allowed = [
 'dashboard'=>['admin','direction','hr'], 'users'=>['admin'], 'activity'=>['admin'],
 'monitoring'=>['admin'], 'configuration'=>['admin','hr'], 'reports'=>['admin','direction','hr'],
 'notifications'=>['admin','direction','hr']
];
if (!isset($allowed[$page]) || !in_array($user['role'], $allowed[$page], true)) {
    http_response_code(403); render('error',['message'=>'Não tem permissões para aceder a esta área.']); exit;
}
if ($method === 'POST') {
    csrf_check();
    if ($page === 'users' && isset($_POST['create_user'])) {
        $name=trim($_POST['name']??''); $email=strtolower(trim($_POST['email']??''));
        $role=$_POST['role']??'hr'; $pass=$_POST['password']??'';
        if ($name && filter_var($email,FILTER_VALIDATE_EMAIL) && strlen($pass)>=12 && in_array($role,['admin','direction','hr'],true)) {
            $q=$pdo->prepare('INSERT INTO users(name,email,password_hash,role,is_active) VALUES(?,?,?,?,1)');
            $q->execute([$name,$email,password_hash($pass,PASSWORD_DEFAULT),$role]);
            audit($pdo,$user['id'],'user.create','Criou utilizador '.$email);
            flash('Utilizador criado com sucesso.');
        } else flash('Dados inválidos. A palavra-passe deve ter pelo menos 12 caracteres.');
        header('Location: index.php?page=users'); exit;
    }
    if ($page === 'users' && isset($_POST['toggle_user'])) {
        $id=(int)$_POST['user_id'];
        if ($id !== $user['id']) {
            $q=$pdo->prepare('UPDATE users SET is_active=IF(is_active=1,0,1) WHERE id=?'); $q->execute([$id]);
            audit($pdo,$user['id'],'user.toggle','Alterou estado do utilizador #'.$id);
        }
        header('Location: index.php?page=users'); exit;
    }
    if ($page === 'notifications' && isset($_POST['create_notice'])) {
        $title=trim($_POST['title']??''); $body=trim($_POST['body']??'');
        if ($title && $body) {
            $q=$pdo->prepare('INSERT INTO notifications(title,body,created_by) VALUES(?,?,?)');
            $q->execute([$title,$body,$user['id']]);
            audit($pdo,$user['id'],'notification.create','Criou notificação');
            flash('Notificação publicada.');
        }
        header('Location: index.php?page=notifications'); exit;
    }
    if ($page === 'configuration' && isset($_POST['save_config'])) {
        foreach (['company_label','default_language'] as $k) {
            $v=trim($_POST[$k]??'');
            $q=$pdo->prepare('INSERT INTO settings(setting_key,setting_value) VALUES(?,?) ON DUPLICATE KEY UPDATE setting_value=VALUES(setting_value)');
            $q->execute([$k,$v]);
        }
        audit($pdo,$user['id'],'configuration.update','Atualizou configuração');
        flash('Configuração guardada.');
        header('Location: index.php?page=configuration'); exit;
    }
}
$data = [];
if ($page==='dashboard') {
    $data['counts']=[
      'users'=>(int)$pdo->query('SELECT COUNT(*) FROM users')->fetchColumn(),
      'active'=>(int)$pdo->query('SELECT COUNT(*) FROM users WHERE is_active=1')->fetchColumn(),
      'notices'=>(int)$pdo->query('SELECT COUNT(*) FROM notifications')->fetchColumn()
    ];
    $data['recent']=$pdo->query('SELECT action,details,created_at FROM activity_log ORDER BY id DESC LIMIT 8')->fetchAll();
}
if ($page==='users') $data['users']=$pdo->query('SELECT id,name,email,role,is_active,created_at FROM users ORDER BY id DESC')->fetchAll();
if ($page==='activity') $data['logs']=$pdo->query('SELECT a.*,u.name FROM activity_log a LEFT JOIN users u ON u.id=a.user_id ORDER BY a.id DESC LIMIT 200')->fetchAll();
if ($page==='monitoring') $data['monitor']=['php'=>PHP_VERSION,'database'=>$pdo->query('SELECT VERSION()')->fetchColumn(),'users'=>(int)$pdo->query('SELECT COUNT(*) FROM users')->fetchColumn()];
if ($page==='notifications') $data['notices']=$pdo->query('SELECT n.*,u.name AS author FROM notifications n LEFT JOIN users u ON u.id=n.created_by ORDER BY n.id DESC')->fetchAll();
if ($page==='configuration') {
    $data['settings']=[];
    foreach($pdo->query('SELECT setting_key,setting_value FROM settings')->fetchAll() as $r) $data['settings'][$r['setting_key']]=$r['setting_value'];
}
if ($page==='reports') {
    $data['report']=$pdo->query('SELECT role,COUNT(*) AS total FROM users GROUP BY role')->fetchAll();
}
render($page,$data);
