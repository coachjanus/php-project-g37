<div class="container">
    <header>
        <div class="d-flex justify-content-between flex-wrap flex-md-nowrap align-items-center pt-3 pb-2 mb-3 border-bottom">
            <h2><?= $title ?></h2>
            <div class="btn-group me-2"> 
                <a href="/admin/categories" type="button" class="btn btn-sm btn-outline-primary">All categories</a>
                </a>         
            </div> 
        </div>
    </header>
    <article>
        <?php if (!empty($category)): ?>
            <h2>Category name: <?= htmlspecialchars($category['name']) ?></h2>
            <!-- <p>Cover: <?= htmlspecialchars($category['cover']) ?></p>"  -->
            <p>Cover: <img src="<?= htmlspecialchars($category['cover']) ?>" alt="<?= htmlspecialchars($category['name']) ?>" class="img-fluid"></p>
            <a href="/admin/categories/edit/<?= htmlspecialchars($category['id']) ?>" class="btn btn-secondary">Edit category</a>
            
        <?php else: ?>
            <p>Category not found.</p>
            <a href="/admin/categories" class="btn btn-secondary">Back to categories</a>
        <?php endif; ?>
    </article>
</div