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
        <form method="POST" action="store">
            <div class="mb-3">
                <label for="name" class="form-label">Section name</label>
                <input type="text"  name="name" class="form-control" id="name" placeholder="Section name">
            </div>
            
            <div class="mb-3">
                <button type="submit" class="btn btn-primary">Create category</button>
            </div>
        </form>
    </article>
</div>
        