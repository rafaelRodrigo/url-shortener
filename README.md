# Encurtador de URL

API e interface web para encurtar URLs, com autenticação via JWT e contagem de cliques por link.

Construído com [Laravel](https://laravel.com), PHP, [php-open-source-saver/jwt-auth](https://github.com/PHP-Open-Source-Saver/jwt-auth) e Tailwind CSS.

## Funcionalidades

- Autenticação por JWT (`login`, `logout`, `me`)
- CRUD de URLs encurtadas (autenticado), com busca e paginação
- Geração automática de código curto único para cada URL
- Redirecionamento público (`/{short_code}`) com contagem de cliques
- Soft delete das URLs
- Tela web de login e de listagem/gerenciamento das URLs (Blade + Tailwind)

## Stack

- PHP 8.3+ / Laravel 13
- JWT Auth (`php-open-source-saver/jwt-auth`)
- SQLite (padrão em `.env.example`, mas qualquer driver suportado pelo Laravel funciona)
- Vite + Tailwind CSS para os assets

## Pré-requisitos

- PHP >= 8.3 com Composer
- Node.js + npm
- Extensão `sqlite3` do PHP habilitada (ou outro banco configurado)

## Instalação

```bash
git clone <url-do-repositorio>
cd encurtador-url

composer install
npm install

cp .env.example .env
php artisan key:generate
php artisan jwt:secret

# se for usar SQLite (padrão)
touch database/database.sqlite

php artisan migrate
```

Crie um usuário para autenticar na API/tela de login (via tinker ou um seeder):

```bash
php artisan tinker
>>> App\Models\User::create(['name' => 'Admin', 'email' => 'admin@example.com', 'password' => bcrypt('senha123')]);
```

## Rodando o projeto

```bash
php artisan serve
npm run dev   # ou `npm run build` para produção
```

A aplicação fica disponível em `http://localhost:8000` (ou na porta exibida pelo `artisan serve`).

- Tela de login: `/login`
- Listagem de URLs: `/shortenerList`

## Endpoints da API

Base: `/api`

| Método | Rota           | Auth | Descrição                                |
|--------|----------------|------|-------------------------------------------|
| POST   | `/login`       | Não  | Autentica e retorna o token JWT           |
| POST   | `/logout`      | Sim  | Invalida o token atual                    |
| GET    | `/me`          | Sim  | Retorna o usuário autenticado              |
| GET    | `/urls`        | Sim  | Lista URLs (paginado, aceita `?search=`)  |
| POST   | `/urls`        | Sim  | Cria uma nova URL encurtada                |
| GET    | `/urls/{id}`   | Sim  | Exibe uma URL específica                   |
| PUT    | `/urls/{id}`   | Sim  | Atualiza a URL original                    |
| DELETE | `/urls/{id}`   | Sim  | Remove (soft delete) a URL                 |

Rotas autenticadas exigem o header `Authorization: Bearer <token>` obtido no login.

### Redirecionamento

| Método | Rota             | Descrição                                              |
|--------|------------------|----------------------------------------------------------|
| GET    | `/{short_code}`  | Redireciona para a URL original e incrementa `clicks`   |

## Testes

```bash
php artisan test
```

## Estrutura relevante

```
app/Http/Controllers/Api/   # AuthController, UrlController, RedirectController
app/Models/Url.php          # geração do short_code e soft deletes
resources/views/            # telas de login e listagem (Blade + Tailwind)
routes/api.php               # rotas da API
routes/web.php               # rotas web (login, listagem, redirecionamento)
```
