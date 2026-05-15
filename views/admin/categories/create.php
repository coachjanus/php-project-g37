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
        <?php if (!empty($sections)): ?>
        <form method="POST" action="store" enctype="multipart/form-data">
            <div class="mb-3">
                <label for="name" class="form-label">Category name</label>
                <input type="text"  name="name" class="form-control" id="name" placeholder="Category name">
            </div>
            
            <div class="mb-3">
                <label for="section_id" class="form-label">Section</label>
                <select class="form-select" name="section_id" id="section_id">
                    <option selected>Select section</option>
                    <?php foreach ($sections as $section): ?>
                        <option value="<?= htmlspecialchars($section['id']) ?>"><?= htmlspecialchars($section['name']) ?></option>
                    <?php endforeach; ?>
                </select>
            </div>
            <div class="mb-3">
                <label for="formFile" class="form-label">Choose file for upload</label>
                <input class="form-control" type="file" id="formFile" name="cover">
            </div>
            <div class="mb-3">
                <button type="submit" class="btn btn-primary">Create category</button>
            </div>
        </form>
        <?php else: ?>
            <p>Section not found.</p>
            <a href="/admin/sections/create" class="btn btn-secondary">Create new sections</a>
        <?php endif; ?>
    </article>
</div>