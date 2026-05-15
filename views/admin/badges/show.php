<div class="container">
    <header>
        <div class="d-flex justify-content-between flex-wrap flex-md-nowrap align-items-center pt-3 pb-2 mb-3 border-bottom">
            <h2><?= $title ?></h2>
            <div class="btn-group me-2"> 
                <a href="/admin/badges" type="button" class="btn btn-sm btn-outline-primary">All badges</a>
                </a>         
            </div> 
        </div>
    </header>
    <article>
        <?php if (!empty($badge)): ?>
            <h2>Badge name: <?= htmlspecialchars($badge['name']) ?></h2>
            <p>Description: <?= htmlspecialchars($badge['description']) ?></p>
            <a href="/admin/badges/edit/<?= htmlspecialchars($badge['id']) ?>" class="btn btn-secondary">Edit badge</a>
            
        <?php else: ?>
            <p>Badge not found.</p>
            <a href="/admin/badges" class="btn btn-secondary">Back to badges</a>
        <?php endif; ?>
    </article>
</div