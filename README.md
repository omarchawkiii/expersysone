# ExpersysOne website

Laravel 13 + Blade + Tailwind 4 + MySQL 8, with a Filament back office. Replaces the former WordPress site.

The `expersys` database belongs to the old WordPress site: this app uses `expersysone`.

## Install

```sh
composer install
cp .env.example .env && php artisan key:generate
mysql -uroot -e "CREATE DATABASE expersysone CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci"   # set DB_* in .env
php artisan migrate
php artisan db:seed        # prints the admin password (or set ADMIN_EMAIL / ADMIN_PASSWORD first)
php artisan storage:link
npm install && npm run build
php artisan serve
```

## Contact e-mails

Set the SMTP account in `.env`, then run `php artisan config:clear`:

```ini
MAIL_MAILER=smtp
MAIL_HOST=
MAIL_PORT=587
MAIL_USERNAME=
MAIL_PASSWORD=
MAIL_FROM_ADDRESS=
MAIL_FROM_NAME="ExpersysOne"
```

With `MAIL_MAILER=log` nothing is sent. Recipients per request type are set in the back office.

## Back office: `/admin`

| Menu | What it changes |
| --- | --- |
| Pages | Every page, block by block (text, images, videos, order). `*word*` in a title colours it. |
| Articles d'aide | Help center guides |
| Messages | Contact form requests |
| Coordonnées & pied de page | Logo, address, phone, hours, map |
| Administrateurs | Add, edit or delete back office accounts |

The navigation menu and footer links are in `resources/views/components/layouts/site.blade.php`.

Seeding only adds what is missing: it never overwrites edits made in the back office.

## Deploying with Git (Hostinger)

`public/build` is committed because the server has no Node. After any CSS or JS change,
run `npm run build` and commit the result.

On the server, after `git pull`:

```sh
composer install --no-dev --optimize-autoloader
php artisan migrate --force
php artisan filament:assets
php artisan optimize
```

`storage:link` needs `exec`, which is disabled there: create the link once with
`ln -s "$(pwd)/storage/app/public" public/storage`.

## SEO

- Page titles and descriptions: admin > Pages ("Titre pour Google", "Description pour Google").
- `/sitemap.xml` and `/robots.txt` are generated. Submit the sitemap in Google Search Console after going live.
- Redirects from the former WordPress site: `config/seo.php`.
- On a test copy, set `SEO_NOINDEX=true` in `.env`. Set it back to `false` for the real site.
- The sharing image is `public/og-image.jpg`.
