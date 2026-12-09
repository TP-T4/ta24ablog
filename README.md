# TA-24A Blog

A blog built with Laravel 13, Breeze, Tailwind CSS 4 and daisyUI. The database is MariaDB, which runs in Docker.

This guide takes you from an empty computer to the blog running in your browser. The commands are for Windows (PowerShell or the VS Code terminal).

## 1. Install the programs

Install these first. After installing each one, **close and reopen the terminal** so it finds the new program.

| Program | What it is for | Download |
| --- | --- | --- |
| VS Code | Code editor | https://code.visualstudio.com |
| Git | Downloading (cloning) the project | https://git-scm.com/downloads |
| PHP 8.4 or newer | Runs Laravel | https://windows.php.net/download (VS17 x64 **Thread Safe** zip) |
| Composer | Installs the PHP packages | https://getcomposer.org/Composer-Setup.exe |
| Bun | Installs the JavaScript packages and builds the CSS | https://bun.sh |
| Docker Desktop | Runs the MariaDB database | https://www.docker.com/products/docker-desktop |

VS Code, Git and Docker Desktop are normal installers: click "Next" until done.

### PHP

1. Download the **VS17 x64 Thread Safe** zip of PHP 8.4 (or newer).
2. Unzip it to `C:\php`, so that `C:\php\php.exe` exists.
3. Add `C:\php` to PATH: Start menu → "Edit the system environment variables" → **Environment Variables** → under "User variables" select `Path` → **Edit** → **New** → type `C:\php` → OK on every window.
4. Open a new terminal and check:

```bash
php -v
```

### Composer

Run `Composer-Setup.exe`. When it asks for the PHP path, choose `C:\php\php.exe`. Check it in a new terminal:

```bash
composer -V
```

### Bun

Run this in PowerShell:

```bash
powershell -c "irm bun.sh/install.ps1 | iex"
```

Check it in a new terminal:

```bash
bun -v
```

## 2. Turn on the PHP extensions (php.ini)

PHP comes without a `php.ini` file. Make one from the development template:

```bash
copy C:\php\php.ini-development C:\php\php.ini
```

Open `C:\php\php.ini` in VS Code:

```bash
code C:\php\php.ini
```

Find each line below and **remove the `;` at the start** so it is turned on:

```ini
extension_dir = "ext"
extension=curl
extension=fileinfo
extension=intl
extension=mbstring
extension=openssl
extension=pdo_mysql
extension=zip
```

Save the file, open a new terminal and check that they are loaded:

```bash
php -m
```

The list must contain `curl`, `fileinfo`, `intl`, `mbstring`, `openssl`, `pdo_mysql` and `zip`.

## 3. Clone the project

Go to the folder where you keep your projects (for example `C:\git`) and clone the repository:

```bash
cd C:\git
```

```bash
git clone https://github.com/TP-T4/ta24ablog.git
```

```bash
cd ta24ablog
```

Open the project in VS Code:

```bash
code .
```

Run all the next commands in this folder (VS Code: **Terminal → New Terminal**).

## 4. Install the dependencies

PHP packages (creates the `vendor` folder):

```bash
composer install
```

JavaScript packages (creates the `node_modules` folder):

```bash
bun install
```

## 5. Create the .env file

The `.env` file holds the settings for your computer. It is not in Git, so make it from the example:

```bash
copy .env.example .env
```

Generate the application key (fills in `APP_KEY` in `.env`):

```bash
php artisan key:generate
```

The database settings in `.env.example` already match the Docker database, so you do not need to change them:

```ini
DB_CONNECTION=mariadb
DB_HOST=127.0.0.1
DB_PORT=33062
DB_DATABASE=blog
DB_USERNAME=root
DB_PASSWORD=example
```

## 6. Create the database

Start **Docker Desktop** and wait until it says it is running. Then start the database (the first time it downloads MariaDB, which takes a minute):

```bash
docker compose up -d
```

Create the tables:

```bash
php artisan migrate
```

If you get "Connection refused", the database is still starting. Wait 10 seconds and run `php artisan migrate` again.

Fill the database with example posts (1000 random posts), so the home page has something to show:

```bash
php artisan db:seed
```

## 7. Start the project

```bash
composer run dev
```

This starts the Laravel server, the queue worker and Vite (which builds the CSS and JavaScript) together. Keep this terminal open while you work. Stop it with `Ctrl + C`.

Open the blog in the browser:

**http://localhost:8000**

## Using the blog

| Page | Address | Who can see it |
| --- | --- | --- |
| Home page: posts as cards, newest first, 20 per page | http://localhost:8000 | Everyone |
| One post ("Loe edasi" on a card) | http://localhost:8000/posts/1 | Everyone |
| Post admin: list, add, edit and delete posts | http://localhost:8000/admin/posts | Logged-in users |

To use the admin, create an account first: click **Registreeru** in the menu (or open http://localhost:8000/register). After logging in, the menu shows **Haldus → Postitused** and **Uus postitus**.

To see all routes and their names:

```bash
php artisan route:list
```

## Every next time

When everything is installed, starting the project again only needs:

1. Start Docker Desktop.
2. In the project folder:

```bash
docker compose up -d
```

```bash
composer run dev
```

3. Open http://localhost:8000

After pulling new changes from Git, also run:

```bash
composer install
```

```bash
bun install
```

```bash
php artisan migrate
```

## Common problems

| Problem | Fix |
| --- | --- |
| `php`, `composer` or `bun` is "not recognized" | Close and reopen the terminal (or VS Code). If it still fails, check that the program's folder is in PATH. |
| `composer install` complains about a missing extension (`ext-...`) | Turn that extension on in `C:\php\php.ini` (step 2) and open a new terminal. |
| `could not find driver` | `extension=pdo_mysql` is not turned on in `php.ini`. |
| `No application encryption key has been specified` | Run `php artisan key:generate`. |
| `SQLSTATE[HY000] [2002]` / connection refused | Docker Desktop is not running, or the database is still starting. Run `docker compose up -d` and wait a few seconds. |
| `Vite manifest not found` | `composer run dev` is not running. Start it, or run `bun run build` once. |
