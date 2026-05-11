<div class="container">
    <header>
        <div class="d-flex justify-content-between flex-wrap flex-md-nowrap align-items-center pt-3 pb-2 mb-3 border-bottom">
            <h2><?= $title ?></h2>
            
            <div class="btn-group me-2"> 
                <a href="/admin/sections/create" type="button" class="btn btn-sm btn-outline-primary">Create new section</a>
                </a>         
            </div> 

        </div>
    </header>
    <article>
        <?php if (!empty($sections)): ?>   
            <table class="table">
                <thead>
                    <tr>
                    <th scope="col">#</th>
                    <th scope="col">Name</th>
                    <th scope="col">Actions</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($sections as $section): ?>
                    <tr>
                    <th scope="row"><?= htmlspecialchars($section['id']) ?></th>
                    <td><?= htmlspecialchars($section['name']) ?></td>

                    <td>
                    <a href="/admin/sections/show/<?= htmlspecialchars($section['id']) ?>" class="btn btn-info">View</a>
                    <a href="/admin/sections/edit/<?= htmlspecialchars($section['id']) ?>" class="btn btn-success">Edit</a>
                    <form action="/admin/sections/destroy/<?= htmlspecialchars($section['id']) ?>" method="POST" style="display:inline;">
                        <input type="hidden" name="_method" value="DELETE">
                        <button type="submit" class="btn btn-danger">Delete</button>
                    </form>
                    <!-- http://localhost:8000/admin/sections/destroy/2 -->
                    </td>
                    </tr>
                    <?php endforeach; ?>
                    
                </tbody>
            </table>

        <?php else: ?>
            <p>No sections yet.</p>
        <?php endif; ?>
    </article>
</div>