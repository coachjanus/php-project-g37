<div class="container">
    <header>
        <div class="d-flex justify-content-between flex-wrap flex-md-nowrap align-items-center pt-3 pb-2 mb-3 border-bottom">
            <h2><?= $title ?></h2>
            
            <div class="btn-group me-2"> 
                <a href="/admin/brands/create" type="button" class="btn btn-sm btn-outline-primary">Create new brand</a>
                </a>         
            </div> 

        </div>
    </header>
    <article>
        <?php if (!empty($brands)): ?>   
 
            <table class="table">
                <thead>
                    <tr>
                    <th scope="col">#</th>
                    <th scope="col">Name</th>
                    <th scope="col">Actions</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($brands as $brand): ?>
                    <tr>
                    <th scope="row"><?= htmlspecialchars($brand['id']) ?></th>
                    <td><?= htmlspecialchars($brand['name']) ?></td>
                    <td>
                    <a href="/admin/brands/show/<?= htmlspecialchars($brand['id']) ?>" class="btn btn-info">View</a>
                    <a href="/admin/brands/edit/<?= htmlspecialchars($brand['id']) ?>" class="btn btn-success">Edit</a>
                    <form action="/admin/brands/destroy/<?= htmlspecialchars($brand['id']) ?>" method="POST" style="display:inline;">
                        <input type="hidden" name="_method" value="DELETE">
                        <button type="submit" class="btn btn-danger">Delete</button>
                    </form
                    <!-- http://localhost:8000/admin/brands/destroy/2 -->
                    </td>
                    </tr>
                    <?php endforeach; ?>
                    
                </tbody>
            </table>

        <?php else: ?>
            <p>No brands yet.</p>
        <?php endif; ?>
    </article>
</div>