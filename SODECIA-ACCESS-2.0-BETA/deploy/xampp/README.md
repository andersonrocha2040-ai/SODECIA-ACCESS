# Instalação XAMPP
1. Instale XAMPP com PHP 8.2+ e MariaDB/MySQL.
2. Copie a pasta do projeto para `C:\\xampp\\htdocs\\sodecia-access`.
3. Inicie Apache e MySQL no painel XAMPP.
4. Importe `database/schema.sql` no phpMyAdmin.
5. Copie `config/database.example.php` para `config/database.php` e configure credenciais.
6. Aponte o DocumentRoot para a pasta `public` (recomendado). Para teste local, aceda a `http://localhost/sodecia-access/public/`.
7. Crie o primeiro Administrador no assistente inicial.
