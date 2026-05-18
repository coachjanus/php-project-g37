
export default class Home {

    productItemTemplate = (product) => `
    <div class="card card-badge badge-${product.badge}">
        <div class="card-figure">
            <div class="icons" data-product-id="${product.id}">
                <a href="#!" class="fa-solid fa-cart-shopping add-to-cart" title="Add to cart"></i>
                <a href="#!" class="fas fa-heart" title="Like this"></a>
                <a href="#!" class="fas fa-eye" title="View details"></a>
            </div>
            <picture class="picture">
                <img src="${product.cover}" alt="${product.name}">
            </picture>
        </div>
        <div class="card-body">
            <div class="card-title">${product.name}</div>
                <span class="card-price">${product.price.toFixed(2)}</span>
            </div>
    </div>`;

    populateProductList(products) {
        
        let content = "";
        for (const item of products) {
            // console.log(item);
            content += this.productItemTemplate(item);
        }
        return content;
    }
}