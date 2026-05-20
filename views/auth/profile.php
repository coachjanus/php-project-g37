<h1><?= $title ?></h1>

<?php
// var_dump($user);
?>
<div class="card" style="width: 18rem;">
    <div class="card-body">
        <h2 class="card-title">User Name: <?= $user->getUserName() ?></h2>
        <h3 class="card-subtitle mb-2 text-muted">Email: <?= $user->getUserEmail() ?></h3>
        
        <p class="card-text">Roles: <?= implode(", ", $user->getRoles()) ?></p>
        <a href="/auth/logout" class="card-link">Logout</a>
    </div>
</div>