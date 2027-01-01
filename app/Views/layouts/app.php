<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= $title ? \App\Core\View::e($title) . ' | ' : '' ?><?= \App\Core\View::e($appName) ?></title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="icon" href="https://iqbolshoh.uz/favicon.ico" type="image/x-icon">
</head>

<body class="bg-light d-flex flex-column min-vh-100">
    <nav class="navbar navbar-expand-md navbar-dark bg-dark">
        <div class="container">
            <a class="navbar-brand fw-semibold" href="/" style="font-size: clamp(1rem, 4vw, 1.25rem)">🔀 <?= \App\Core\View::e($appName) ?></a>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#mainNav"
                aria-controls="mainNav" aria-expanded="false" aria-label="Toggle navigation">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse" id="mainNav">
                <ul class="navbar-nav ms-auto">
                    <?php foreach (['/' => 'Home', '/about' => 'About', '/user/profile' => 'Profile', '/api/users' => 'API'] as $href => $label): ?>
                        <li class="nav-item">
                            <a class="nav-link<?= $path === $href ? ' active' : '' ?>" href="<?= $href ?>"><?= $label ?></a>
                        </li>
                    <?php endforeach; ?>
                </ul>
            </div>
        </div>
    </nav>

    <main class="container py-5 flex-grow-1">
        <?= $content ?>
    </main>

    <footer class="py-3 text-center text-muted small border-top bg-white">
        <?= \App\Core\View::e($appName) ?> · MIT License
    </footer>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>

</html>
