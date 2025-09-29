# Clientes API (PHP + Apache + MySQL + Docker)

API simples para cadastro e consulta de clientes, empacotada com Docker.

## Requisitos

- Docker e Docker Compose Plugin instalados
- Porta `8081` (HTTP) e `3306` (MySQL) livres na máquina

## Subindo o projeto

```bash
# Build e sobe os serviços em segundo plano
docker compose up -d --build

# Ver status
docker compose ps

# Ver logs (Ctrl+C para sair)
docker compose logs -f
```

- Serviço Web: http://localhost:8081
- Banco MySQL: `localhost:3306` (internamente o host é `db`)
- Credenciais do MySQL (definidas em `docker-compose.yml`):
  - DB: `clientesdb`
  - USER: `user`
  - PASSWORD: `password`

A tabela é criada automaticamente no primeiro start via `sql/init.sql`.

## Rotas da API

Observação: use `index.php` na URL (URLs “bonitas” sem `index.php` exigem .htaccess + AllowOverride).

- Criar cliente: `POST /index.php/cliente`
- Buscar cliente por ID: `GET /index.php/cliente/{id}`
- Atualizar cliente: `PUT /index.php/cliente/{id}`
- Remover cliente: `DELETE /index.php/cliente/{id}`
- Consultar por final da placa: `GET /index.php/consulta-final-placa/{digito}`

Campos do cliente:
- `nome` (string)
- `telefone` (string)
- `cpf` (string, único, 14 chars no formato 000.000.000-00)
- `placa_carro` (string)

## Exemplos com curl

Criar cliente:
```bash
curl -i -X POST http://localhost:8081/index.php/cliente \
  -H "Content-Type: application/json" \
  -d '{
    "nome": "Maria da Silva",
    "telefone": "11 99999-0000",
    "cpf": "123.456.789-00",
    "placa_carro": "ABC1D23"
  }'
```

Buscar por ID (ex.: 1):
```bash
curl -i http://localhost:8081/index.php/cliente/1
```

Atualizar cliente (ex.: 1):
```bash
curl -i -X PUT http://localhost:8081/index.php/cliente/1 \
  -H "Content-Type: application/json" \
  -d '{
    "nome": "Maria S. (atualizado)",
    "telefone": "11 98888-7777",
    "cpf": "123.456.789-00",
    "placa_carro": "ABC1D23"
  }'
```

Remover cliente (ex.: 1):
```bash
curl -i -X DELETE http://localhost:8081/index.php/cliente/1
```

Consultar por final da placa (ex.: dígito 3):
```bash
curl -i http://localhost:8081/index.php/consulta-final-placa/3
```

## Desenvolvimento

- O código fonte é montado como volume (`./src -> /var/www/html`). Mudanças em `src/` refletem no container sem rebuild.
- Dockerfile instala `pdo` e `pdo_mysql` e habilita `mod_rewrite`.

## Dicas de uso do MySQL

Acessar o banco dentro do container:
```bash
docker exec -it mysql_db mysql -uuser -ppassword clientesdb -e "SHOW TABLES;"
```

Resetar o banco (apaga dados):
```bash
docker compose down -v
docker compose up -d --build
```

## URLs “bonitas” (opcional)

Se quiser acessar sem `index.php` (ex.: `/cliente/1`), adicione um `.htaccess` em `src/` com:
```apache
RewriteEngine On
RewriteCond %{REQUEST_FILENAME} !-f
RewriteCond %{REQUEST_FILENAME} !-d
RewriteRule ^ index.php [L,QSA]
```
E garanta que o Apache permita overrides (AllowOverride All) no VirtualHost. Como alternativa, continue usando `/index.php/...`.

## Comandos úteis

```bash
# Subir
docker compose up -d --build

# Parar
docker compose down

# Status
docker compose ps

# Logs
docker compose logs -f app
docker compose logs -f db
```

## Problemas comuns

- 404 sem `index.php`: use `/index.php/...` ou configure o rewrite (.htaccess + AllowOverride).
- Porta ocupada: altere as portas em `docker-compose.yml` (ex.: `8081:80`).
- MySQL não conecta: aguarde a inicialização (veja logs do `db`) e confirme credenciais em `src/config.php`.

---

Qualquer dúvida ou melhoria que queira, abra uma issue ou peça ajustes.
