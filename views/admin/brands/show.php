<div class="container">
    <header>
        <div class="d-flex justify-content-between flex-wrap flex-md-nowrap align-items-center pt-3 pb-2 mb-3 border-bottom">
            <h2><?= $title ?></h2>
            <div class="btn-group me-2"> 
                <a href="/admin/brands" type="button" class="btn btn-sm btn-outline-primary">All brands</a>
                </a>         
            </div> 
        </div>
    </header>
    <article>
        <?php if (!empty($brand)): ?>
            <h2>Brand name: <?= htmlspecialchars($brand['name']) ?></h2>
            <p>Description: <?= htmlspecialchars($brand['description']) ?></p>
            <a href="/admin/brands/edit/<?= htmlspecialchars($brand['id']) ?>" class="btn btn-secondary">Edit brand</a>
            
        <?php else: ?>
            <p>Brand not found.</p>
            <a href="/admin/brands" class="btn btn-secondary">Back to brands</a>
        <?php endif; ?>
    </article>
</div