# Access Management System 2.0 — Management Edition

**Estado: BETA inicial — código fornecido para instalação e validação. Não certificado para produção.**

## Âmbito
Plataforma interna de gestão. Não inclui portaria, visitantes, prestadores nem controlo físico de entradas.

## Perfis e acessos
- Administrador: todos os módulos.
- Direção: Dashboard, Relatórios e Notificações.
- RH: Dashboard, Configuração, Relatórios e Notificações.
- Utilizadores, Atividade e Monitorização: apenas Administrador.
- Configuração: Administrador e RH.

As permissões são verificadas no controlador PHP, além da ocultação dos menus.

## Requisitos
PHP 8.2+, extensões PDO e pdo_mysql, MariaDB 10.6+ ou MySQL 8+, Apache/IIS ou Docker.

## Instalação comum
1. Criar a base de dados importando `database/schema.sql`.
2. Copiar `config/database.example.php` para `config/database.php` e preencher credenciais locais.
3. Publicar apenas a pasta `public` como raiz web.
4. Abrir a aplicação. O assistente cria o primeiro Administrador e bloqueia-se após a criação.

## Segurança implementada nesta BETA
- Password hashing com `password_hash` / `password_verify`.
- Consultas PDO preparadas.
- Token CSRF nas operações POST.
- Regeneração do identificador de sessão após login.
- Escape HTML na apresentação de dados.
- Controlo de acesso por perfil no servidor.
- Assistente inicial bloqueado após criação do primeiro Administrador.

## Limitações conhecidas — não ocultar
- A interface está maioritariamente em Português; a seleção de idioma é guardada, mas a tradução integral PT/EN ainda não está concluída.
- Relatórios ainda sem exportação CSV/PDF.
- Notificações são avisos internos globais; não há confirmação de leitura nem segmentação por destinatário.
- Monitorização apresenta apenas indicadores básicos da aplicação, não métricas do servidor.
- Não existe ainda fluxo de recuperação de palavra-passe, edição completa de utilizadores, política de expiração, MFA ou gestão de sessões.
- A imagem Docker e a ligação por variáveis de ambiente foram preparadas, mas a construção e execução do contentor ainda não foram testadas neste ambiente.
- Não foram executados testes de penetração, teste multiutilizador, validação em Windows Server/IIS nem teste de backup/restauro neste pacote.

## Antes de produção
Configurar HTTPS, segredos fortes, utilizador SQL com privilégios mínimos, backups testados, restrição de rede, logs protegidos e testes de aceitação. Rever também as permissões de ficheiros e remover qualquer acesso web a `src`, `config`, `database` e `views`.

## Instalações
- XAMPP: `deploy/xampp/README.md`
- IIS: `deploy/iis/README.md`
- Docker: `deploy/docker/README.md`
