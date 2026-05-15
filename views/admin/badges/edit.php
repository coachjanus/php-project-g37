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
        <form method="POST" action="/admin/badges/update">
        <input type="hidden" name="id" class="form-control" value="<?=$badge['id']?>">
            <div class="mb-3">
                <label for="name" class="form-label">Badge name</label>
                <input type="text"  name="name" class="form-control" id="name" value="<?=$badge['name']?>">
            </div>
            <div class="mb-3">
                <label for="description" class="form-label">Badge description</label>
                <textarea class="form-control" name="description" id="description" rows="3"><?=$badge['description']?></textarea>
            </div>
            <div class="mb-3">
                <button type="submit" class="btn btn-primary">Update brand</button>
            </div>
        </form>
    </article>
</div>