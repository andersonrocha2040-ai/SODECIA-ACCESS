# SODECIA ACCESS 2.0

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

## Requisitos

- PHP 8.2 ou superior.
- Apache com suporte a PHP.
- MariaDB ou MySQL.
- XAMPP para um ambiente local simples, ou Docker se a configuração do projeto estiver preparada para esse modo.
- Git para obter o código-fonte.

## Instalação local

1. Clonar o repositório:

   ```bash
   git clone https://github.com/andersonrocha2040-ai/SODECIA-ACCESS.git
   ```

2. Colocar a pasta do projeto no diretório web do Apache (por exemplo, `C:\xampp\htdocs\`).

3. Criar a base de dados `sodecia_access` no MariaDB/MySQL.

4. Importar o ficheiro `schema.sql`, caso esteja presente na versão obtida.

5. Configurar as credenciais da base de dados através do mecanismo de configuração utilizado pelo projeto. Não guardar passwords ou segredos no repositório.

6. Iniciar Apache e MariaDB.

7. Abrir a aplicação no navegador, utilizando o endereço local correspondente à pasta do projeto.

> Os passos acima são um guia inicial. Os nomes dos ficheiros de configuração, o ponto de entrada e o esquema da base de dados devem ser confirmados na versão atual do código.

## Segurança e validação

O projeto considera medidas como:

- Consultas parametrizadas para reduzir o risco de SQL Injection.
- Validação e codificação de dados para reduzir riscos de XSS.
- Proteção CSRF em operações que alteram dados.
- Gestão segura de sessões.
- Armazenamento de palavras-passe com funções de hashing apropriadas.
- Verificação de permissões no servidor.
- Registo de operações relevantes sem guardar segredos.

**Importante:** estas medidas precisam de implementação e testes. A presença desta lista não significa que a aplicação esteja auditada ou pronta para produção.

## Estado e próximos passos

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
