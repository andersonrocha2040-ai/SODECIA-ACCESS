# Docker
1. Copie `.env.example` para `.env` e altere as duas palavras-passe.
2. Na pasta `deploy/docker`, execute `docker compose up -d --build`.
3. Aceda a `http://localhost:8080` e crie o primeiro Administrador.
4. Em Windows Server, use uma VM Linux com Docker Engine/Compose. Em Windows 10/11, Docker Desktop com WSL2.
5. Não exponha a porta diretamente à Internet; coloque proxy HTTPS e backups persistentes.
