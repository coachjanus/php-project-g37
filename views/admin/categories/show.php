<h1><?=$title?></h1>
<?php if (!empty($category)): ?>
    <h2>Category name: <?= htmlspecialchars($category['name']) ?></h2>
    <p>Description: <?= htmlspecialchars($category['description']) ?></p>
    <a href="/admin/categories" class="btn btn-secondary">Back to categories</a>
<?php else: ?>
    <p>Category not found.</p>
    <a href="/admin/categories" class="btn btn-secondary">Back to categories</a>
<?php endif; ?>