# Access Management System

Aplicação web de gestão interna desenvolvida como projeto de portefólio e aprendizagem, com foco na organização de utilizadores, perfis, permissões e tarefas administrativas.

> **Estado:** em desenvolvimento e validação técnica. A documentação descreve o âmbito do projeto e não constitui uma certificação de segurança nem uma garantia de que todas as funcionalidades estejam concluídas.
>
> **Privacidade:** não utilizar dados reais, credenciais, informação pessoal ou materiais internos de qualquer organização sem autorização expressa.

## Objetivos

- Aplicar conhecimentos de programação web e bases de dados.
- Organizar funcionalidades administrativas numa aplicação modular.
- Implementar controlo de acesso no servidor.
- Melhorar a manutenção através de documentação e validação progressiva.

## Âmbito funcional previsto

- Dashboard administrativo.
- Gestão de utilizadores.
- Perfis e permissões.
- Configurações da aplicação.
- Relatórios e notificações.
- Registo de atividade e monitorização.

## Perfis de acesso previstos

| Perfil | Áreas previstas |
|---|---|
| Administrador | Gestão global dos módulos |
| Direção | Dashboard, relatórios e notificações |
| Recursos Humanos | Dashboard, configurações, relatórios e notificações |

As permissões devem ser verificadas no servidor em cada operação protegida. Ocultar elementos na interface, por si só, não constitui controlo de acesso.

## Tecnologias

- PHP 8.2+
- MariaDB / MySQL
- HTML5, CSS3 e JavaScript
- Apache / XAMPP
- Docker
- Git e GitHub

## Instalação local

Os passos seguintes referem-se à versão PHP legada atualmente documentada na branch `main`. Confirma a estrutura e os requisitos dos ficheiros antes de executar:

1. Clonar o repositório:

   ```bash
   git clone https://github.com/andersonrocha2040-ai/SODECIA-ACCESS.git
   cd SODECIA-ACCESS
   ```

2. Entrar na pasta `access-management-system`.
3. Preparar a configuração local a partir do ficheiro de exemplo, se existir.
4. Criar a base de dados e importar o esquema SQL disponibilizado no projeto.
5. Configurar as credenciais apenas no ambiente local.
6. Configurar o servidor web para servir a pasta pública da aplicação.

Não publicar ficheiros de configuração com palavras-passe, tokens ou dados de ligação.

## Segurança e validação

A implementação deve ser revista quanto a:

- Consultas parametrizadas e validação de entradas.
- Proteção CSRF e gestão segura de sessões.
- Hashing adequado de palavras-passe.
- Verificação de permissões no servidor.
- Tratamento de erros sem exposição de informação sensível.
- Proteção de ficheiros de configuração e segredos.

A presença destes pontos nesta lista representa critérios de revisão, não uma afirmação de que foram todos implementados ou auditados.

## Lista de validação

- [ ] Confirmar instalação limpa num ambiente local.
- [ ] Testar criação, edição e desativação de utilizadores.
- [ ] Verificar permissões para cada perfil.
- [ ] Validar formulários e mensagens de erro.
- [ ] Executar testes funcionais e de segurança.
- [ ] Adicionar capturas de ecrã sem dados reais.
- [ ] Atualizar esta documentação quando a implementação mudar.

## Autor

**Anderson Mateus**  
[GitHub](https://github.com/andersonrocha2040-ai) · [Portefólio](https://andersonrocha2040-ai.github.io/andersonrocha/) · [LinkedIn](https://www.linkedin.com/in/anderson-mateus-48337a450)
