<div class="container">
    <header>
        <div class="d-flex justify-content-between flex-wrap flex-md-nowrap align-items-center pt-3 pb-2 mb-3 border-bottom">
            <h2><?= $title ?></h2>
            
            <div class="btn-group me-2"> 
                <a href="/admin/badges/create" type="button" class="btn btn-sm btn-outline-primary">Create new badge</a>
                </a>         
            </div> 

        </div>
    </header>
    <article>
        <?php if (!empty($badges)): ?>   
 
            <table class="table">
                <thead>
                    <tr>
                    <th scope="col">#</th>
                    <th scope="col">Name</th>
                    <th scope="col">Actions</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($badges as $badge): ?>
                    <tr>
                    <th scope="row"><?= htmlspecialchars($badge['id']) ?></th>
                    <td><?= htmlspecialchars($badge['title']) ?></td>
                    <td>
                    <a href="/admin/badges/show/<?= htmlspecialchars($badge['id']) ?>" class="btn btn-info">View</a>
                    <a href="/admin/badges/edit/<?= htmlspecialchars($badge['id']) ?>" class="btn btn-success">Edit</a>
                    <form action="/admin/badges/destroy/<?= htmlspecialchars($badge['id']) ?>" method="POST" style="display:inline;">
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
            <p>No badges yet.</p>
        <?php endif; ?>
    </article>
</div>