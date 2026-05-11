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
        <form method="POST" action="/admin/sections/update">
        <input type="hidden" name="id" class="form-control" value="<?=$section['id']?>">
            <div class="mb-3">
                <label for="name" class="form-label">Section name</label>
                <input type="text"  name="name" class="form-control" id="name" value="<?=$section['name']?>">
            </div>
            
            <div class="mb-3">
                <button type="submit" class="btn btn-primary">Update section</button>
            </div>
        </form>
    </article>
</div>