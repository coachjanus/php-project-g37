<h1><?=$title?></h1>
<?php if (!empty($brand)): ?>
    <h2>Brand name: <?= htmlspecialchars($brand['name']) ?></h2>
    <p>Description: <?= htmlspecialchars($brand['description']) ?></p>
    <a href="/admin/brands" class="btn btn-secondary">Back to brands</a>
<?php else: ?>
    <p>Brand not found.</p>
    <a href="/admin/brands" class="btn btn-secondary">Back to brands</a>
<?php endif; ?>