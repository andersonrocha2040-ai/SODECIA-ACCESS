# Preparação IIS (Windows Server)
1. Instale IIS com CGI e PHP 8.2 x64 via FastCGI.
2. Instale MariaDB e crie a base de dados importando `database/schema.sql`.
3. Configure `config/database.php` com credenciais de aplicação de privilégio mínimo.
4. Crie um site IIS cujo Physical Path seja a pasta `public`; configure PHP FastCGI.
5. Dê permissões de leitura à aplicação e mantenha `config`, `src`, `views` e `database` fora do webroot.
6. Configure HTTPS com certificado válido antes de disponibilizar na LAN.
7. Teste login, permissões e restauro de backup antes de produção.
