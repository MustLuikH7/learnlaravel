# Blog

Follow these 11 steps to run the Laravel blog on your computer.

## 1. Install VS Code and Git

Download and run the installers for your operating system. Then open PowerShell on Windows or Terminal on macOS or Linux. [VS Code](https://code.visualstudio.com/download) · [Git](https://git-scm.com/install/)

## 2. Clone the project

```sh
git clone https://github.com/MustLuikH7/learnlaravel.git blog
cd blog
```

Open the `blog` folder in VS Code. Use **Terminal → New Terminal** to run the rest of the commands from that folder.

## 3. Install PHP and Composer

Choose your operating system in the Laravel installation guide and run its PHP 8.5 installer. It installs Composer too. Reopen your terminal and check both versions. [Laravel installation guide](https://laravel.com/docs/13.x/installation#installing-php)

```sh
php -v
composer -V
```

## 4. Enable PHP extensions

Find your active `php.ini` file and list the enabled extensions.

```sh
php --ini
php -m
```

Check for `pdo_mysql` (MariaDB), `curl`, `fileinfo`, `mbstring` and `openssl`. If one is missing, open the **Loaded Configuration File** from the first command and remove the leading `;` from its extension line. For example:

```ini
extension=pdo_mysql
```

If you installed PHP through a Linux package manager, install the matching extension package. Run these checks again after saving. Look for `mysql` under **PDO drivers**. Composer checks the remaining project requirements.

```sh
php --ri PDO
composer check-platform-reqs --lock
```

## 5. Install Node.js and Bun

Install Node.js 24 LTS for Vite. Then follow the Bun installation instructions for your operating system. [Node.js download](https://nodejs.org/en/download) · [Bun installation](https://bun.com/docs/installation)

## 6. Install Docker

Install and start Docker Desktop. It includes Docker Compose, which runs the blog's MariaDB database. [Docker installation](https://docs.docker.com/compose/install/)

## 7. Install dependencies

```sh
composer install
bun install
```

## 8. Create the settings file and app key

Copy the example settings to `.env`. These commands work in PowerShell, macOS Terminal and Linux shells.

```sh
cp .env.example .env
php artisan key:generate
```

## 9. Start the database

Docker creates the `blog` database on its first start. The settings in `.env` already match.

```sh
docker compose up -d db
```

## 10. Create the tables

```sh
php artisan migrate
```

If the connection is refused on the first run, give MariaDB a few seconds to start and retry. To see posts and try pagination, load the sample data once.

```sh
php artisan db:seed
```

## 11. Run the blog

```sh
composer run dev
```

Open the [blog at localhost:8000](http://localhost:8000). Keep the terminal open while using the blog. Press **Ctrl+C** to stop it.
