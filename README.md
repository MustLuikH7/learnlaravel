# Blog

A Laravel 13 blog application with a MariaDB database and Vite-powered frontend.

## Requirements

- PHP 8.3 or newer, with `pdo_mysql` enabled
- Composer
- Node.js and npm, or Bun
- Docker with the Compose plugin (for the included MariaDB service)
- Git

## Install prerequisites

On Ubuntu or Debian, install Git, Composer, and Docker with Compose:

```sh
sudo apt update
sudo apt install -y git curl unzip composer docker.io docker-compose-v2
```

Install PHP 8.3 or newer with the official PHP installer:

```sh
/bin/bash -c "$(curl -fsSL https://php.new/install/linux)"
```

Close and reopen the terminal after installation. Check that PHP has the MariaDB/MySQL PDO driver:

```sh
php -v
composer -V
php -m | grep -i pdo_mysql
docker compose version
```

If `pdo_mysql` is not listed, enable/install that extension for your PHP installation before continuing. Install Bun (optional; use npm instead if preferred):

```sh
curl -fsSL https://bun.com/install | bash
```

For macOS and Windows, install PHP and Laravel tools with the matching command from [php.new](https://php.new/), and install Docker Desktop for MariaDB. Bun's official install commands are documented at [bun.sh](https://bun.sh/docs/installation).

## Local setup

Run these commands from the project directory after cloning the repository:

```sh
composer install
cp .env.example .env
```

Start MariaDB using the included Compose file. It publishes the database on port `33062`:

```sh
docker compose up -d db
```

The example environment is already configured for this database (`blog`, user `root`, password `example`). Generate the application key and create the database tables and starter post:

```sh
php artisan key:generate
php artisan migrate --seed
```

Install frontend dependencies and compile the assets. Use one package manager:

```sh
npm install
npm run build
```

Or, with Bun:

```sh
bun install
bun run build
```

## Run the application

Open two terminals in the project directory. Start Laravel in the first:

```sh
php artisan serve
```

Start Vite in the second so frontend changes are rebuilt during development:

```sh
npm run dev
```

With Bun, use `bun run dev` instead. Visit <http://localhost:8000>.

To stop the database when you are done:

```sh
docker compose down
```

## Useful commands

```sh
php artisan migrate          # Apply new migrations
php artisan migrate:fresh --seed  # Recreate tables and seed sample data (deletes existing data)
php artisan test             # Run the test suite
```
