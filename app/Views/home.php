<div class="text-center mb-5">
    <h1 class="display-4">Hello, this is Home Page!</h1>
    <p class="lead text-muted">Every page here is a route in <code>routes/web.php</code> or <code>routes/api.php</code>.</p>
</div>

<div class="row g-4">
    <div class="col-md-7">
        <div class="card shadow-sm h-100">
            <div class="card-header fw-semibold">Registered routes</div>
            <ul class="list-group list-group-flush">
                <?php foreach ($routes as [$method, $uri, $note]): ?>
                    <li class="list-group-item d-flex align-items-center gap-2">
                        <span class="badge <?= $method === 'GET' ? 'text-bg-success' : 'text-bg-warning' ?>" style="width: 3.5rem"><?= $method ?></span>
                        <?php if ($method === 'GET'): ?>
                            <a href="<?= \App\Core\View::e($uri) ?>"><code><?= \App\Core\View::e($uri) ?></code></a>
                        <?php else: ?>
                            <code><?= \App\Core\View::e($uri) ?></code>
                        <?php endif; ?>
                        <span class="text-muted small ms-auto"><?= \App\Core\View::e($note) ?></span>
                    </li>
                <?php endforeach; ?>
            </ul>
        </div>
    </div>
    <div class="col-md-5">
        <div class="card shadow-sm h-100">
            <div class="card-header fw-semibold">Try a POST route</div>
            <div class="card-body">
                <form method="post" action="/submit">
                    <label for="name" class="form-label">Your name</label>
                    <input type="text" class="form-control mb-3" id="name" name="name" maxlength="100" required>
                    <button type="submit" class="btn btn-primary w-100">Send to POST /submit</button>
                </form>
            </div>
        </div>
    </div>
</div>
