<div class="container">
    <header>
        <div class="d-flex justify-content-between flex-wrap flex-md-nowrap align-items-center pt-3 pb-2 mb-3 border-bottom">
            <h2><?= $title ?></h2>
            
            <div class="btn-group me-2"> 
                <a href="/admin/categories/create" type="button" class="btn btn-sm btn-outline-primary">Create new category</a>
                </a>         
            </div> 

        </div>
    </header>
    <article>
        <?php if (!empty($categories)): ?>   
            <table class="table">
                <thead>
                    <tr>
                    <th scope="col">#</th>
                    <th scope="col">Name</th>
                    <th scope="col">Actions</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($categories as $category): ?>
                    <tr>
                    <th scope="row"><?= htmlspecialchars($category['id']) ?></th>
                    <td><?= htmlspecialchars($category['name']) ?></td>

                    <td>
                    <a href="/admin/categories/show/<?= htmlspecialchars($category['id']) ?>" class="btn btn-info">View</a>
                    <a href="/admin/categories/edit/<?= htmlspecialchars($category['id']) ?>" class="btn btn-success">Edit</a>
                    <form action="/admin/categories/destroy/<?= htmlspecialchars($category['id']) ?>" method="POST" style="display:inline;">
                        <input type="hidden" name="_method" value="DELETE">
                        <button type="submit" class="btn btn-danger">Delete</button>
                    </form>
                    <!-- http://localhost:8000/admin/categories/destroy/2 -->
                    </td>
                    </tr>
                    <?php endforeach; ?>
                    
                </tbody>
            </table>

        <?php else: ?>
            <p>No categories yet.</p>
        <?php endif; ?>
    </article>
</div>