# Access Management System 2.0

**Management Edition — aplicação de gestão interna (projeto em desenvolvimento)**

Projeto de aplicação web orientado para a centralização de tarefas administrativas, gestão de utilizadores, permissões, relatórios e notificações.

> **Estado:** em desenvolvimento e validação técnica. A documentação descreve o âmbito previsto; não representa uma certificação de segurança nem garante que todas as funcionalidades estejam concluídas.
>
> **Nota de utilização:** projeto apresentado para fins de portefólio e aprendizagem. Não utilizar dados reais, credenciais, informação pessoal ou materiais internos de qualquer organização sem autorização expressa.

## Objetivo

Aplicar conhecimentos de desenvolvimento web, bases de dados e segurança aplicacional na construção de uma solução modular de gestão interna.

## Âmbito funcional previsto

- Dashboard administrativo.
- Gestão de utilizadores.
- Perfis e permissões de acesso.
- Configurações da aplicação.
- Relatórios.
- Notificações internas.
- Registo de atividade.
- Monitorização.

## Perfis de acesso previstos

| Perfil | Áreas previstas |
|---|---|
| Administrador | Acesso global aos módulos |
| Direção | Dashboard, relatórios e notificações |
| Recursos Humanos | Dashboard, configurações, relatórios e notificações |

Os perfis e as permissões devem ser aplicados e verificados no servidor, não apenas ocultados na interface.

## Tecnologias e ferramentas

- PHP 8.2+
- MariaDB / MySQL
- HTML5 e CSS3
- JavaScript
- Apache / XAMPP
- Docker
- Git e GitHub

## Instalação local

1. Clonar o repositório:

   ```bash
   git clone https://github.com/andersonrocha2040-ai/SODECIA-ACCESS.git
   ```

2. Entrar na pasta `access-management-system` e copiar `config/database.example.php` para `config/database.php`.
3. Criar a base de dados `access_management` e importar `database/schema.sql`.
4. Configurar as credenciais localmente em `config/database.php`. Não publicar credenciais.
5. Publicar apenas a pasta `public` como raiz web e iniciar Apache e MariaDB.

> Os passos acima descrevem a versão PHP legada que está na branch `main`. Confirma os ficheiros e requisitos da branch antes de executar a instalação.

## Segurança e validação

O projeto considera consultas parametrizadas, proteção CSRF, gestão de sessões, hashing de palavras-passe e verificação de permissões no servidor. Estas medidas precisam de testes; a presença desta lista não significa que a aplicação esteja auditada ou pronta para produção.

## Próximos passos

- [ ] Confirmar instalação limpa num ambiente local.
- [ ] Validar criação, edição e desativação de utilizadores.
- [ ] Testar permissões de cada perfil.
- [ ] Verificar validação de formulários e tratamento de erros.
- [ ] Executar testes de segurança.
- [ ] Adicionar capturas de ecrã sem dados reais.
- [ ] Documentar as configurações necessárias para executar o projeto.

## Autor

**Anderson Mateus**  
[GitHub](https://github.com/andersonrocha2040-ai) · [Portefólio](https://andersonrocha2040-ai.github.io/andersonrocha/) · [LinkedIn](https://www.linkedin.com/in/anderson-mateus-48337a450)
