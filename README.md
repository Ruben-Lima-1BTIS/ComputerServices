# Verity computer services

A one-page Laravel site for computer repairs, upgrades, network setup and data services. It uses Blade, Tailwind CSS 4 through Vite, and has no authentication, contact form or database dependency.

## Create and run a fresh project

Create a current Laravel application. At the installer prompts, choose no starter kit, then add the icon packages used by the views:

```bash
laravel new computer-services
cd computer-services
composer require blade-ui-kit/blade-icons codeat3/blade-phosphor-icons
```

Copy this project's application files into the new Laravel project, then install and run it:

```bash
composer install
cp .env.example .env
php artisan key:generate
npm install
```

Run the app and Vite in separate terminals:

```bash
php artisan serve
npm run dev
```

For a production asset build, run `npm run build`. No database migrations are required. The provided environment example uses file sessions, file cache and a synchronous queue.

## Site settings and languages

Change the business name in `config/site.php` (`name`), and replace the example telephone and email there before publishing. The browser language is selected on first visit, with Romanian as the fallback. Visitors can change language from the navigation; their choice is stored in a cookie while the page remains at `/`.

Romanian and English are required. German is included. To add another language, add its translation directory under `lang/` with a `site.php` file and add its locale-to-translation-key entry to `config/site.php`.

Services are listed in `config/site.php`; each item selects its translated text from the matching `lang/*/site.php` file. Phosphor icons are rendered through Blade Icons components.

The static sitemap and robots file use `https://example.com` as a placeholder. Replace that host in `public/sitemap.xml` and `public/robots.txt` with the production domain.

## Debian, Nginx and PHP-FPM

Install Nginx, PHP 8.3 or newer with the Laravel-required extensions, Composer and Node.js. Copy the application to `/var/www/computer-services`, configure `.env` with the production URL, key, business phone and email, and keep `APP_DEBUG=false` and `SESSION_DRIVER=file`. Build and optimize:

```bash
composer install --no-dev --optimize-autoloader
npm ci
npm run build
php artisan optimize
```

No database or migrations are needed. Give the PHP-FPM user write access to `storage/` and `bootstrap/cache/`. Configure an Nginx server block with `root /var/www/computer-services/public;`, `index index.php`, and:

```nginx
location / {
    try_files $uri $uri/ /index.php?$query_string;
}

location ~ \.php$ {
    include snippets/fastcgi-php.conf;
    fastcgi_pass unix:/run/php/php8.3-fpm.sock;
}
```

Use the PHP-FPM socket installed on the server, enable the site, and configure HTTPS. Update the sitemap and robots files to the production hostname before deployment.
