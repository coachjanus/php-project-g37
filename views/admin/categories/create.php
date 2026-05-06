<h1><?=$title?></h1>

<form method="POST" action="store">
    <div class="mb-3">
        <label for="name" class="form-label">Category name</label>
        <input type="text"  name="name" class="form-control" id="name" placeholder="Category name">
    </div>
    <div class="mb-3">
        <label for="description" class="form-label">Category description</label>
        <textarea class="form-control" name="description" id="description" rows="3"></textarea>
    </div>
    <div class="mb-3">
        <button type="submit" class="btn btn-primary">Create category</button>
    </div>
</form>