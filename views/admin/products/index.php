<div class="container">
    <header>
        <div class="d-flex justify-content-between flex-wrap flex-md-nowrap align-items-center pt-3 pb-2 mb-3 border-bottom">
            <h2><?= $title ?></h2>
            
            <div class="btn-group me-2"> 
                <a href="/admin/products/create" type="button" class="btn btn-sm btn-outline-primary">Create new product</a>
                </a>         
            </div> 

        </div>
    </header>
    <article>
        <?php if (!empty($products)): ?>   
 
            <table class="table">
                <thead>
                    <tr>
                    <th scope="col">#</th>
                    <th scope="col">Name</th>
                    <th scope="col">Price</th>
                    <th scope="col">Actions</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($products as $product): ?>
                    <tr>
                    <th scope="row"><?= htmlspecialchars($product['id']) ?></th>
                    <td><?= htmlspecialchars($product['name']) ?></td>
                    <td><?= htmlspecialchars($product['price']) ?></td>
                    <td>
                    <a href="/admin/products/show/<?= htmlspecialchars($product['id']) ?>" class="btn btn-info">View</a>
                    <a href="/admin/products/edit/<?= htmlspecialchars($product['id']) ?>" class="btn btn-success">Edit</a>
                    <form action="/admin/products/destroy/<?= htmlspecialchars($product['id']) ?>" method="POST" style="display:inline;">
                        <input type="hidden" name="_method" value="DELETE">
                        <button type="submit" class="btn btn-danger">Delete</button>
                    
                    </td>
                    </tr>
                    <?php endforeach; ?>
                    
                </tbody>
            </table>

        <?php else: ?>
            <p>No products yet.</p>
            <a href="/admin/products/create" class="btn btn-secondary">Create new product</a>
        <?php endif; ?>
    </article>
</div>