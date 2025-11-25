# Laravel + Docker + MySQL — Guia em Português (CRUD de Categorias)

Este repositório contém um template para rodar uma aplicação Laravel em Docker com MySQL,
incluindo um exemplo de CRUD completo para a entidade `Categoria`.

Resumo dos arquivos principais

- `docker-compose.yml` — serviços: `app` (PHP-FPM), `nginx`, `db` (MySQL).
- `Dockerfile` — imagem PHP com Composer e extensões necessárias.
- `entrypoint.sh` — script para ajustar permissões no startup do container.
- `stubs/` — migração, model, controller, views, factory e seeders prontos para copiar ao projeto.

Porta padrão: `http://localhost:8080`

Passo a passo (detalhado)

1) Subir containers Docker (build + up)

```powershell
docker-compose up -d --build
```

2) Criar projeto Laravel (se ainda não existir)

- Opção A — Composer no host (recomendado):

```powershell
# rode este comando na raiz do repositório
composer create-project laravel/laravel .
```

- Opção B — Composer dentro do container (sem Composer local):

```powershell
docker exec -it laravel_app composer create-project laravel/laravel . --prefer-dist --no-interaction
```

3) Preparar `.env` e gerar `APP_KEY`

```powershell
copy .env.example .env
docker exec -it laravel_app php artisan key:generate
```

Certifique-se de que as configurações do banco estão assim no `.env`:

```
DB_CONNECTION=mysql
DB_HOST=db
DB_PORT=3306
DB_DATABASE=laravel
DB_USERNAME=laravel
DB_PASSWORD=secret
SESSION_DRIVER=file
```

4) Copiar os stubs para o projeto Laravel

Os arquivos em `stubs/` são trechos prontos. Exemplos de comandos PowerShell:

```powershell
New-Item -ItemType Directory -Force -Path database\migrations, database\factories, database\seeders, app\Models, app\Http\Controllers, resources\views\categories, resources\views\layouts
Copy-Item stubs\database\migrations\2025_11_25_000000_create_categories_table.php -Destination database\migrations\
Copy-Item stubs\app\Models\Category.php -Destination app\Models\
Copy-Item stubs\app\Http\Controllers\CategoryController.php -Destination app\Http\Controllers\
Copy-Item stubs\routes\web.php -Destination routes\web.php -Force
Copy-Item stubs\resources\views\layouts\app.blade.php -Destination resources\views\layouts\app.blade.php -Force
Copy-Item stubs\resources\views\categories\* -Destination resources\views\categories\
Copy-Item stubs\database\factories\CategoryFactory.php -Destination database\factories\
Copy-Item stubs\database\seeders\CategorySeeder.php -Destination database\seeders\
Copy-Item stubs\database\seeders\DatabaseSeeder.php -Destination database\seeders\
```

5) Instalar dependências (se necessário)

```powershell
docker exec -it laravel_app composer install
# ou, se tiver composer no host:
composer install
```

6) Rodar migrations e popular com seeders

```powershell
docker exec -it laravel_app php artisan migrate --force
docker exec -it laravel_app php artisan db:seed --class=Database\\Seeders\\CategorySeeder --force
```

7) Abrir a aplicação

Abra: `http://localhost:8080` → redireciona para `/categories`.

8) Testes

```powershell
docker exec -it laravel_app php artisan test
docker exec -it laravel_app ./vendor/bin/phpunit --filter CategoryCrudTest
```

Resolução de problemas comuns

- Erro: `Failed to open stream: Permission denied` ao gravar views/arquivos de cache

  ```powershell
  docker exec -it laravel_app bash -lc "chown -R www-data:www-data /var/www/html/storage /var/www/html/bootstrap/cache || true; chmod -R 0777 /var/www/html/storage /var/www/html/bootstrap/cache || true"
  ```

  - Observação: montar o projeto em pastas sincronizadas (OneDrive/Dropbox) pode causar problemas de permissão. Prefira um diretório local ou WSL2.

- Erro: `attempt to write a readonly database` (SQLite)

  - Solução: mude `DB_CONNECTION` para `mysql` no `.env` ou crie `database/database.sqlite` e ajuste permissões.

Alterações que já apliquei neste repositório

- Port: `8080` para Nginx (acesso em `http://localhost:8080`).
- `entrypoint.sh` e atualização do `Dockerfile` para forçar permissões no startup.
- Stubs (migration, model, controller, views, factory, seeders) e testes de feature.

Comandos úteis (resumo)

```powershell
docker-compose up -d --build
docker exec -it laravel_app bash
docker exec -it laravel_app php artisan migrate --force
docker exec -it laravel_app php artisan db:seed --class=Database\\Seeders\\CategorySeeder --force
docker exec -it laravel_app php artisan test
```

Se quiser, eu posso commitar as mudanças finais e adicionar scripts (`Makefile` ou `composer.json` scripts) para facilitar o fluxo.

---

Qualquer dúvida: me diga qual passo quer que eu execute a seguir (por exemplo: commitar, criar Makefile, ajustar configurações adicionais, etc.).
<p align="center"><a href="https://laravel.com" target="_blank"><img src="https://raw.githubusercontent.com/laravel/art/master/logo-lockup/5%20SVG/2%20CMYK/1%20Full%20Color/laravel-logolockup-cmyk-red.svg" width="400" alt="Laravel Logo"></a></p>

<p align="center">
<a href="https://github.com/laravel/framework/actions"><img src="https://github.com/laravel/framework/workflows/tests/badge.svg" alt="Build Status"></a>
<a href="https://packagist.org/packages/laravel/framework"><img src="https://img.shields.io/packagist/dt/laravel/framework" alt="Total Downloads"></a>
<a href="https://packagist.org/packages/laravel/framework"><img src="https://img.shields.io/packagist/v/laravel/framework" alt="Latest Stable Version"></a>
<a href="https://packagist.org/packages/laravel/framework"><img src="https://img.shields.io/packagist/l/laravel/framework" alt="License"></a>
</p>

## About Laravel

Laravel is a web application framework with expressive, elegant syntax. We believe development must be an enjoyable and creative experience to be truly fulfilling. Laravel takes the pain out of development by easing common tasks used in many web projects, such as:

- [Simple, fast routing engine](https://laravel.com/docs/routing).
- [Powerful dependency injection container](https://laravel.com/docs/container).
- Multiple back-ends for [session](https://laravel.com/docs/session) and [cache](https://laravel.com/docs/cache) storage.
- Expressive, intuitive [database ORM](https://laravel.com/docs/eloquent).
- Database agnostic [schema migrations](https://laravel.com/docs/migrations).
- [Robust background job processing](https://laravel.com/docs/queues).
- [Real-time event broadcasting](https://laravel.com/docs/broadcasting).

Laravel is accessible, powerful, and provides tools required for large, robust applications.

## Learning Laravel

Laravel has the most extensive and thorough [documentation](https://laravel.com/docs) and video tutorial library of all modern web application frameworks, making it a breeze to get started with the framework. You can also check out [Laravel Learn](https://laravel.com/learn), where you will be guided through building a modern Laravel application.

If you don't feel like reading, [Laracasts](https://laracasts.com) can help. Laracasts contains thousands of video tutorials on a range of topics including Laravel, modern PHP, unit testing, and JavaScript. Boost your skills by digging into our comprehensive video library.

## Laravel Sponsors

We would like to extend our thanks to the following sponsors for funding Laravel development. If you are interested in becoming a sponsor, please visit the [Laravel Partners program](https://partners.laravel.com).

### Premium Partners

- **[Vehikl](https://vehikl.com)**
- **[Tighten Co.](https://tighten.co)**
- **[Kirschbaum Development Group](https://kirschbaumdevelopment.com)**
- **[64 Robots](https://64robots.com)**
- **[Curotec](https://www.curotec.com/services/technologies/laravel)**
- **[DevSquad](https://devsquad.com/hire-laravel-developers)**
- **[Redberry](https://redberry.international/laravel-development)**
- **[Active Logic](https://activelogic.com)**

## Contributing

Thank you for considering contributing to the Laravel framework! The contribution guide can be found in the [Laravel documentation](https://laravel.com/docs/contributions).

## Code of Conduct

In order to ensure that the Laravel community is welcoming to all, please review and abide by the [Code of Conduct](https://laravel.com/docs/contributions#code-of-conduct).

## Security Vulnerabilities

If you discover a security vulnerability within Laravel, please send an e-mail to Taylor Otwell via [taylor@laravel.com](mailto:taylor@laravel.com). All security vulnerabilities will be promptly addressed.

## License

---

## Projeto: Template Docker + Laravel + MySQL (CRUD de Categorias)

Status das ações automáticas realizadas aqui:

- Containers iniciados e rebuild efetuado com Nginx em `http://localhost:8080`.
- Projeto Laravel criado dentro do container e dependências instaladas via Composer.
- `.env` atualizado para apontar para o serviço `db` do Docker e `APP_URL=http://localhost:8080`.
- Stubs (migração, model, controller, rotas, views, testes) copiados para o projeto.
- Migrations executadas com sucesso (tabela `categories` criada).
- Testes de Feature `CategoryCrudTest` executados: **OK (4 tests, 12 assertions)**.

Comandos que rodei (resumo):

```powershell
docker-compose up -d --build
docker exec -it laravel_app bash -lc "composer create-project laravel/laravel temp-laravel --prefer-dist"
docker exec -it laravel_app bash -lc "composer install"
docker exec -it laravel_app bash -lc "php artisan key:generate"
# Copiar stubs (já copiadas automaticamente)
docker exec -it laravel_app bash -lc "php artisan migrate --force"
docker exec -it laravel_app bash -lc "./vendor/bin/phpunit --filter CategoryCrudTest"
```

Abrir no navegador: `http://localhost:8080/categories`


## Troubleshooting — Permissões (erro: Failed to open stream: Permission denied)

Sintoma: ao abrir `http://localhost:8080` você pode ver um erro parecido com:

```
file_put_contents(/var/www/html/storage/framework/views/....php): Failed to open stream: Permission denied
```

Causa: o processo PHP-FPM (dentro do container) não possui permissão de escrita nas pastas `storage` e `bootstrap/cache`. Isso ocorre frequentemente quando o projeto está em uma pasta do Windows (ex.: OneDrive) e o mapeamento de volume não preserva permissões/owner.

Correção rápida (executar localmente no PowerShell):

```powershell
docker exec -it laravel_app bash -lc "chown -R www-data:www-data /var/www/html/storage /var/www/html/bootstrap/cache || true; chmod -R 0777 /var/www/html/storage /var/www/html/bootstrap/cache || true"
```

Explicação: o comando tenta ajustar owner para `www-data` e, caso não seja possível (em mounts do Windows), aplica `chmod -R 0777` para garantir escrita durante desenvolvimento.

Alternativa persistente (opcional):
- Evite colocar o projeto em pastas do OneDrive/Dropbox; prefira um diretório local ou trabalhar via WSL2 (`/home/<user>/...`) onde `chown` funciona corretamente.
- Adicione ao `Dockerfile` (ou crie um `entrypoint.sh`) um comando que garanta permissões no startup do container, por exemplo:

```dockerfile
# no final do Dockerfile (exemplo)
RUN mkdir -p /var/www/html/storage /var/www/html/bootstrap/cache \
 && chown -R www-data:www-data /var/www/html/storage /var/www/html/bootstrap/cache

# ou entrypoint.sh com: chown/chmod e depois exec php-fpm
```

Se depois de executar o comando acima ainda houver erro, envie o log (mensagens do erro) ou diga para eu executar o comando aqui e eu aplico para você.

## Ajuste automático aplicado (sessões/DB)

Durante os testes a aplicação estava configurada para usar `sqlite` como `DB_CONNECTION` e `SESSION_DRIVER=database`, o que fazia o Laravel tentar gravar sessões em um arquivo SQLite dentro do container montado via OneDrive — resultando em "attempt to write a readonly database".

Para resolver rapidamente em desenvolvimento eu atualizei o `.env` do projeto dentro do container para usar o MySQL do `docker-compose` e para usar `SESSION_DRIVER=file`:

- `DB_CONNECTION=mysql`
- `DB_HOST=db`
- `DB_PORT=3306`
- `DB_DATABASE=laravel`
- `DB_USERNAME=laravel`
- `DB_PASSWORD=secret`
- `SESSION_DRIVER=file`

Também executei:

```powershell
docker exec -it laravel_app bash -lc "php artisan config:clear && php artisan cache:clear && php artisan route:clear"
docker-compose restart app nginx
```

Esses passos garantiram que o Laravel passe a usar o MySQL já em execução no container e evite tentar escrever numa DB SQLite somente-leitura.

Se preferir que a aplicação use SQLite, diga e eu crio um arquivo `database/database.sqlite` com permissões adequadas e ajusto o `.env` para apontar para ele.

The Laravel framework is open-sourced software licensed under the [MIT license](https://opensource.org/licenses/MIT).
