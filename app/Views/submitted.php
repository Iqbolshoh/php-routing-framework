<div class="alert alert-success text-center mx-auto" style="max-width: 32rem">
    <h1 class="h4 mb-2">Form Submitted ✅</h1>
    <?php if ($name !== ''): ?>
        <p class="mb-0">Thanks, <strong><?= \App\Core\View::e($name) ?></strong>.</p>
    <?php endif; ?>
</div>
<div class="text-center"><a href="/" class="btn btn-primary">Go Home</a></div>
