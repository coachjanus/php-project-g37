<article>
    <header>
        <h1>Welcome to the <?= $title ?>!</h1>
    </header>
    <main>
        <?php if (!empty($categories)): ?>   
            <h2>Categories:</h2>
<a href="/admin/categories/create" type="button" class="btn btn-primary">Create</a>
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
    </main>
</article>