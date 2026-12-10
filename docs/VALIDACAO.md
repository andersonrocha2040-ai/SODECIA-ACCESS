# Plano de validação — SODECIA ACCESS

## Estado da análise

O README descreve uma aplicação PHP com MariaDB/MySQL, mas os caminhos convencionais consultados para o ponto de entrada, configuração e esquema SQL não foram localizados. É necessário identificar a estrutura real do repositório antes de definir comandos de instalação definitivos.

## Preparação técnica

- [ ] Identificar o ponto de entrada PHP e a versão mínima necessária.
- [ ] Identificar o ficheiro de configuração e garantir que segredos ficam fora do Git.
- [ ] Localizar o esquema/migrações da base de dados e documentar a ordem de instalação.
- [ ] Confirmar dependências e extensões PHP necessárias.
- [ ] Fazer uma instalação limpa num ambiente isolado.

## Testes funcionais prioritários

Quando os módulos estiverem disponíveis, validar:
- autenticação, encerramento de sessão e recuperação de acesso;
- criação, edição e desativação de utilizadores;
- permissões aplicadas no servidor para cada perfil;
- validação dos formulários e mensagens de erro;
- relatórios e notificações;
- registo de atividade sem expor palavras-passe, tokens ou outros segredos.

## Verificações de segurança

- [ ] Consultas parametrizadas e validação no servidor.
- [ ] Codificação de saída para reduzir XSS.
- [ ] Proteção CSRF nas operações de escrita.
- [ ] Hash seguro de palavras-passe e configuração adequada de sessões.
- [ ] Controlo de acesso no servidor, incluindo tentativas de acesso direto a rotas restritas.

## Evidências e resultados

Guardar capturas reais em `docs/screenshots/` usando exclusivamente dados fictícios. Registar para cada teste o ambiente, os passos, o resultado esperado, o resultado observado e a data.

Não foram executados nem certificados testes funcionais ou de segurança nesta revisão. Este documento é um plano de trabalho, não uma declaração de conformidade ou prontidão para produção.
