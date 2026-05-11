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
        <form method="POST" action="/admin/categories/update">
        <input type="hidden" name="id" class="form-control" value="<?=$category['id']?>">
            <div class="mb-3">
                <label for="name" class="form-label">Category name</label>
                <input type="text"  name="name" class="form-control" id="name" value="<?=$category['name']?>">
            </div>
            <div class="mb-3">
                <label for="description" class="form-label">Category description</label>
                <textarea class="form-control" name="description" id="description" rows="3"><?=$category['description']?></textarea>
            </div>
            <div class="mb-3">
                <button type="submit" class="btn btn-primary">Update category</button>
            </div>
        </form>
    </article>
</div>