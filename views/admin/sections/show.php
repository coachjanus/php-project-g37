<div class="container">
    <header>
        <div class="d-flex justify-content-between flex-wrap flex-md-nowrap align-items-center pt-3 pb-2 mb-3 border-bottom">
            <h2><?= $title ?></h2>
            <div class="btn-group me-2"> 
                <a href="/admin/sections" type="button" class="btn btn-sm btn-outline-primary">All sections</a>
                </a>         
            </div> 
        </div>
    </header>
    <article>
        <?php if (!empty($section)): ?>
            <h2>Section name: <?= htmlspecialchars($section['name']) ?></h2>
            
            <a href="/admin/sections/edit/<?= htmlspecialchars($section['id']) ?>" class="btn btn-secondary">Edit section</a>
        <?php else: ?>
            <p>Section not found.</p>
            <a href="/admin/sections" class="btn btn-secondary">Back to sections</a>
        <?php endif; ?>
    </article>
</div>
