<!doctype html>
<html lang="pt"><head><meta charset="utf-8"><meta name="viewport" content="width=device-width,initial-scale=1">
<title>Access Management System 2.0</title><link rel="stylesheet" href="assets/style.css"></head><body>
<?php if(in_array($page,['login','setup','error'],true)): ?>
<main class="auth"><section class="panel"><div class="brand">ACCESS <span>MANAGEMENT</span></div><?php require __DIR__.'/'.$page.'.php'; ?></section></main>
<?php else: ?>
<div class="shell"><aside class="sidebar"><div class="brand">ACCESS <span>MANAGEMENT</span></div><small>MANAGEMENT EDITION</small>
<nav>
<a href="index.php">Dashboard</a>
<?php if($user['role']==='admin'): ?><a href="index.php?page=users">Utilizadores</a><?php endif; ?>
<?php if(in_array($user['role'],['admin','hr'],true)): ?><a href="index.php?page=configuration">Configuração</a><?php endif; ?>
<a href="index.php?page=reports">Relatórios</a><a href="index.php?page=notifications">Notificações</a>
<?php if($user['role']==='admin'): ?><a href="index.php?page=activity">Atividade</a><a href="index.php?page=monitoring">Monitorização</a><?php endif; ?>
</nav><div class="sidebottom"><?=h($user['name'])?><small><?=h(strtoupper($user['role']))?></small><a href="index.php?page=logout">Terminar sessão</a></div></aside>
<main class="content"><header><div><small>PLATAFORMA INTERNA</small><h1><?=h(ucfirst($page))?></h1></div><span class="userchip"><?=h($user['email'])?></span></header>
<?php if($flash): ?><div class="notice"><?=h($flash)?></div><?php endif; ?>
<?php require __DIR__.'/'.$page.'.php'; ?>
</main></div>
<?php endif; ?></body></html>
