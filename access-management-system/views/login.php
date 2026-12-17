<h1>Iniciar sessão</h1><p>Aceda à plataforma de gestão interna.</p><?php if(!empty($error)):?><div class="error"><?=h($error)?></div><?php endif;?>
<form method="post"><input type="hidden" name="csrf" value="<?=h(csrf_token())?>"><label>Email</label><input name="email" type="email" required><label>Palavra-passe</label><input name="password" type="password" required><button>Entrar</button></form>
