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
        <form method="POST" action="/admin/categories/update" enctype="multipart/form-data">
        <input type="hidden" name="id" class="form-control" value="<?=$category['id']?>">
            <div class="mb-3">
                <label for="name" class="form-label">Category name</label>
                <input type="text"  name="name" class="form-control" id="name" value="<?=$category['name']?>">
            </div>
            
            <div class="mb-3">
                <label for="section_id" class="form-label">Section</label>
                <select class="form-select" name="section_id" id="section_id">
                    <option selected>Select section</option>
                    <?php foreach ($sections as $section): ?>
                        <option value="<?= htmlspecialchars($section['id']) ?>" <?= $section['id'] == $category['section_id'] ? 'selected' : '' ?>><?= htmlspecialchars($section['name']) ?></option>
                    <?php endforeach; ?>
                </select>
            </div>
            <div class="mb-3">
                <label for="cover" class="form-label">Cover image</label>
                <input type="file" name="cover" class="form-control" id="cover">
                <?php if (!empty($category['cover'])): ?>
                    <p>Current cover: <img src="<?= htmlspecialchars($category['cover']) ?>" alt="<?= htmlspecialchars($category['name']) ?>" class="img-fluid"></p>
                <?php endif; ?>
            </div>
            <div class="mb-3">
                <button type="submit" class="btn btn-primary">Update category</button>
            </div>
        </form>
    </article>
</div>