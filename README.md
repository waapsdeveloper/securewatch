# securewatch

Operations desk for a security company. Guards are hired by the company and posted to client sites. Attendance is clocked at that post, and a weapon stays with the guard until it is handed back to the armoury.

## Demo sign-in

Company admin:

- Email: `companyadmin@email.com`
- Password: `admin123$`

## Local setup

```bash
composer install
npm install
npm run build
cp .env.example .env
php artisan key:generate
php artisan migrate --seed
php artisan serve
```

## Hostinger

The clone sits next to the site web root:

```
securewatch.guardwatch.pro/
├── public_html/
└── securewatch/
```

Create the MySQL database in hPanel, then from the clone:

```bash
chmod +x scripts/setup.sh scripts/deploy-to-public-html.sh
./scripts/setup.sh
```

The first run writes `.env` when it is missing. Set `DB_DATABASE`, `DB_USERNAME`, and `DB_PASSWORD`, then run `./scripts/setup.sh` again. It migrates, seeds the company admin, and publishes `public/` into `public_html`, including the committed `public/build` folder, with `index.php` pointed at `../securewatch`. Frontend assets are built locally and committed, so the server does not need Node.

Later deploys:

```bash
./scripts/deploy-to-public-html.sh
```

That pulls, migrates, and publishes `public_html` again. It does not seed.
