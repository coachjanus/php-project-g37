<div class="container">
    <header>
        <div class="d-flex justify-content-between flex-wrap flex-md-nowrap align-items-center pt-3 pb-2 mb-3 border-bottom">
            <h2><?= $title ?></h2>
            <div class="btn-group me-2"> 
                <a href="/admin/products" type="button" class="btn btn-sm btn-outline-primary">All products</a>
                </a>         
            </div> 
        </div>
    </header>
    <article>
        <?php if (!empty($categories)): ?>
        <form method="POST" action="store" enctype="multipart/form-data">
            <div class="mb-3">
                <label for="name" class="form-label">Product name</label>
                <input type="text"  name="name" class="form-control" id="name" placeholder="Product name">
            </div>
            <div class="mb-3">
                <label for="price" class="form-label">Price</label>
                <input type="number"  name="price" class="form-control" id="price" placeholder="Product price">
            </div>
            <div class="mb-3">
                <label for="description" class="form-label">Description</label>
                <textarea class="form-control" name="description" id="description" placeholder="Product description"></textarea>
            </div>
            <div class="mb-3">
                <label for="category_id" class="form-label">Category</label>
                <select class="form-select" name="category_id" id="category_id">
                    <option selected>Select category</option>
                    <?php foreach ($categories as $category): ?>
                        <option value="<?= htmlspecialchars($category['id']) ?>"><?= htmlspecialchars($category['name']) ?></option>
                    <?php endforeach; ?>
                </select>
            </div>
            <div class="mb-3">
                <label for="brand_id" class="form-label">Brand</label>
                <select class="form-select" name="brand_id" id="brand_id">
                    <option selected>Select brand</option>
                    <?php foreach ($brands as $brand): ?>
                        <option value="<?= htmlspecialchars($brand['id']) ?>"><?= htmlspecialchars($brand['name']) ?></option>
                    <?php endforeach; ?>
                </select>
            </div>
            <div class="mb-3">
                <label for="badge_id" class="form-label">Badge</label>
                <select class="form-select" name="badge_id" id="badge_id">
                    <option selected>Select badge</option>
                    <?php foreach ($badges as $badge): ?>
                        <option value="<?= htmlspecialchars($badge['id']) ?>"><?= htmlspecialchars($badge['title']) ?></option>
                    <?php endforeach; ?>
                </select>
            </div>
            <div class="mb-3">
                <label for="formFile" class="form-label">Choose file for upload</label>
                <input class="form-control" type="file" id="formFile" name="cover">
            </div>
            <div class="mb-3">
                <button type="submit" class="btn btn-primary">Create product</button>
            </div>
        </form>
        <?php else: ?>
            <p>Category not found.</p>
            <a href="/admin/categories/create" class="btn btn-secondary">Create new categories</a>
        <?php endif; ?>
    </article>
</div>