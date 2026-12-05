# securewatch

Operations desk for a security company. Guards are hired by the company and posted to client sites. Attendance is clocked at that post, and a weapon stays with the guard until it is handed back to the armoury.

## Demo sign-in

Company admin:

- Email: `companyadmin@email.com`
- Password: `admin123$`

## Setup

```bash
composer install
npm install
npm run build
cp .env.example .env
php artisan key:generate
php artisan migrate --seed
php artisan serve
```
