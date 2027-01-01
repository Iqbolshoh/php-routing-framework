<div class="card shadow-sm mx-auto" style="max-width: 28rem">
    <div class="card-body text-center">
        <h1 class="h3">User Profile</h1>
        <h4><?= \App\Core\View::e($name) ?></h4>
        <p class="text-muted"><?= \App\Core\View::e($role) ?></p>
        <a href="/user/profile/edit" class="btn btn-outline-primary">Edit Profile</a>
    </div>
</div>
