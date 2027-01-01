# 🔀 PHP Routing Framework

A tiny, dependency-free PHP router with a front controller, views, a shared layout, JSON API routes and a 404 page. It is small enough to read in ten minutes and a clean starting point for your own PHP projects.

![PHP](https://img.shields.io/badge/PHP-7.4%2B-777BB4?style=for-the-badge&logo=php&logoColor=white)
![Bootstrap](https://img.shields.io/badge/Bootstrap-5.3-7952B3?style=for-the-badge&logo=bootstrap&logoColor=white)
![PHPUnit](https://img.shields.io/badge/PHPUnit-9.6-3C9CD7?style=for-the-badge)
![License](https://img.shields.io/badge/License-MIT-green?style=for-the-badge)

## 📑 Table of Contents

- [Features](#-features)
- [Screenshots](#-screenshots)
- [Project Structure](#-project-structure)
- [Getting Started](#-getting-started)
- [Usage](#-usage)
- [Testing](#-testing)
- [Limitations](#-limitations)
- [License](#-license)
- [Connect with Me](#-connect-with-me)

## ✨ Features

- 🧭 **Static routes per HTTP method** — `Router::get()`, `post()`, `put()` and `delete()` map an exact path to a callback; `HEAD` requests are answered by the matching `GET` route.
- ✂️ **Clean paths** — the query string and a trailing slash are ignored, so `/user/profile/?tab=1` hits `/user/profile`.
- 🖼️ **Views with data** — `View::render('profile', ['name' => ...])` includes `app/Views/profile.php` with the array as variables; `View::e()` escapes output.
- 🧱 **One layout** — every web route is rendered inside `app/Views/layouts/app.php` (Bootstrap 5 navbar + footer); a route sets its page title with `View::title('About')`.
- 🔌 **JSON API routes** — paths under `/api` skip the layout; `Response::json()` sends the body with `Content-Type: application/json`.
- 🚫 **404 page** — unknown web paths render `errors/404` with status 404, unknown API paths answer `{"error":"Not Found"}`; `Router::setNotFound()` replaces the handler.
- 🛡️ **Safe view names** — `View::render()` only accepts `[A-Za-z0-9_-]` path segments, so `../` cannot reach files outside `app/Views`.
- 🧪 **Unit tests** — PHPUnit tests for routing, methods, HEAD, 404 handling, escaping and view-name checks.

## 📸 Screenshots

### 🖥️ Desktop

| Home (route list + POST form) | POST /submit |
| :---: | :---: |
| ![Home](./screenshots/desktop-home.webp) | ![Form submitted](./screenshots/desktop-submitted.webp) |
| **User profile (view with data)** | **Nested route /user/profile/edit** |
| ![Profile](./screenshots/desktop-profile.webp) | ![Edit profile](./screenshots/desktop-profile-edit.webp) |
| **About** | **404 page** |
| ![About](./screenshots/desktop-about.webp) | ![404](./screenshots/desktop-404.webp) |

**GET /api/users** (bare JSON, no layout)

![API users](./screenshots/desktop-api-users.webp)

### 📱 Mobile

| Home | Menu | Profile | 404 |
| :---: | :---: | :---: | :---: |
| <img src="./screenshots/mobile-home.webp" alt="Mobile home" width="200"> | <img src="./screenshots/mobile-menu.webp" alt="Mobile menu" width="200"> | <img src="./screenshots/mobile-profile.webp" alt="Mobile profile" width="200"> | <img src="./screenshots/mobile-404.webp" alt="Mobile 404" width="200"> |

## 📂 Project Structure

```
php-routing-framework/
├── app/
│   ├── Core/
│   │   ├── Request.php       # path, method, isApi(), input()
│   │   ├── Response.php      # status code, json(), redirect()
│   │   ├── Router.php        # route table and dispatch
│   │   └── View.php          # render(), title(), e()
│   └── Views/
│       ├── layouts/app.php   # shared HTML layout
│       ├── errors/404.php
│       ├── home.php, about.php, profile.php, profile-edit.php, submitted.php
├── public/
│   └── index.php             # front controller
├── routes/
│   ├── web.php               # pages (rendered in the layout)
│   └── api.php               # /api routes (JSON)
├── tests/
│   ├── RouterTest.php
│   └── ViewTest.php
├── .env.example              # sample settings (not read by the router)
├── .htaccess                 # Apache: send every request to public/index.php
├── composer.json
└── phpunit.xml
```

## 🚀 Getting Started

**Requirements:** PHP 7.4 or newer and Composer.

```bash
git clone https://github.com/Iqbolshoh/php-routing-framework.git
cd php-routing-framework
composer install
composer serve        # php -S localhost:8000 -t public public/index.php
```

Open <http://localhost:8000>.

**Apache:** point the virtual host (or the folder) at the project root with `mod_rewrite` enabled; the root `.htaccess` forwards requests to `public/index.php`. Better still, make `public/` the document root.

## 🛠️ Usage

### Web routes — `routes/web.php`

```php
use App\Core\Request;
use App\Core\Router;
use App\Core\View;

Router::get('/about', function () {
    View::title('About');
    View::render('about');
});

Router::post('/submit', function (Request $request) {
    View::title('Form Submitted');
    View::render('submitted', [
        'name' => trim((string) $request->input('name', '')),
    ]);
});
```

Every callback receives the `Request`. Output is captured and placed inside the layout.

### Views — `app/Views/*.php`

```php
<h4><?= \App\Core\View::e($name) ?></h4>
```

### API routes — `routes/api.php`

```php
use App\Core\Response;
use App\Core\Router;

Router::get('/api/users', function () {
    Response::json(['users' => []]);
});
```

### Custom 404

```php
Router::setNotFound(function () {
    App\Core\View::render('errors/404');
});
```

## 🧪 Testing

```bash
composer test
```

The suite has 11 tests (`tests/RouterTest.php`, `tests/ViewTest.php`).

## ⚠️ Limitations

- Routes are exact static paths: there are no `{id}` parameters, route groups or middleware yet.
- There is no CSRF protection; add it before using forms in production.
- `.env.example` is only a template: nothing in the router reads `.env`.

## 📜 License

Released under the [MIT License](./LICENSE).

## 📬 Connect with Me

💬 I love meeting new people and talking about tech, business and creative ideas. You can reach me on any of these platforms:

<div align="center">

[![Website](https://img.shields.io/badge/Website-4285F4?style=for-the-badge&logo=googlechrome&logoColor=white)](https://iqbolshoh.uz)
[![Gmail](https://img.shields.io/badge/Gmail-EA4335?style=for-the-badge&logo=gmail&logoColor=white)](mailto:iilhomjonov777@gmail.com)
[![GitHub](https://img.shields.io/badge/GitHub-181717?style=for-the-badge&logo=github&logoColor=white)](https://github.com/iqbolshoh)
[![LinkedIn](https://img.shields.io/badge/LinkedIn-0A66C2?style=for-the-badge&logo=linkedin&logoColor=white)](https://linkedin.com/in/iqbolshoh)
[![Telegram](https://img.shields.io/badge/Telegram-26A5E4?style=for-the-badge&logo=telegram&logoColor=white)](https://t.me/+998997799333)
[![WhatsApp](https://img.shields.io/badge/WhatsApp-25D366?style=for-the-badge&logo=whatsapp&logoColor=white)](https://wa.me/998997799333)
[![Instagram](https://img.shields.io/badge/Instagram-E4405F?style=for-the-badge&logo=instagram&logoColor=white)](https://instagram.com/iqbolshoh.dev)
[![X](https://img.shields.io/badge/X-000000?style=for-the-badge&logo=x&logoColor=white)](https://x.com/iqbolshoh_dev)
[![YouTube](https://img.shields.io/badge/YouTube-FF0000?style=for-the-badge&logo=youtube&logoColor=white)](https://www.youtube.com/@iqbolshoh_dev)

</div>
