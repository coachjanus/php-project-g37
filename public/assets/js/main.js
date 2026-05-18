"use strict";

// import { populateProductList } from "./modules/catalog.js";
import Cart from "./modules/cart.js";
import Home from "./modules/home.js";
import Catalog from './modules/catalog.js';
import Blog from "./modules/blog.js";

import NavIcon from './components/nav-icon.js';
customElements.define('nav-icons', NavIcon);

import Navigation from './components/nav.js';
customElements.define('nav-component', Navigation);

// import Carousel from './components/carousel.js';
// customElements.define('carousel-component', Carousel);

import Footer from './components/footer.js';
customElements.define('footer-component', Footer);
import FooterSocial from './components/footer-social.js';
customElements.define('footer-social', FooterSocial);
import FooterMenu from './components/footer-menu.js';
customElements.define('footer-menu', FooterMenu);

import { fetchData } from './modules/api.js';
const main = function main() {
    let shoppingCart = new Cart();
    
    const renderButton = container => {
        const buttons = container.querySelectorAll('.add-to-cart');
        shoppingCart.addProductToCartButton(buttons, 1);
    }

    const homePage = document.getElementById("home-page");
    const cartPage = document.getElementById("cart-page");

    const url = 'http://localhost:8000/api';

    if(homePage) {
           
        const home = new Home();
        const productContainer = document.querySelector('.product-container');

        fetchData(`${url}/products`)
        .then(products => {
            // console.log(products['data']);
            productContainer.innerHTML = home.populateProductList(products['data']);

            // renderButton(productContainer)
            const addToCartButtons = productContainer.querySelectorAll('.add-to-cart');
            shoppingCart.addProductToCartButton(addToCartButtons, 1);
        })
        .catch(error => console.error('Error fetching products:', error));
        }

    if(cartPage) {
        const shoppingCartItems = document.querySelector(".shopping-cart-items");
        fetchData(`${url}/products`)
        .then(products => {

        shoppingCartItems.innerHTML = shoppingCart.populateShoppingCart(products);
        shoppingCart.renderCart(shoppingCartItems);
        })
        .catch(error => console.error('Error fetching products:', error));

    }
// 
    const catalogPage = document.getElementById('catalog-page');

    if (catalogPage) {
        const catalog = new Catalog();

        const productContainer = document.querySelector('.product-container');

        fetchData(`${url}/products`)
        .then(products => {
        productContainer.innerHTML = catalog.populateProductList(products);

        // renderButton(productContainer)

        const categoryContainer = document.getElementById('category-container');
        fetchData(`${url}/categories`)
        .then(categories => {
            catalog.populateCategories(categoryContainer, categories);

            let categoryItems = categoryContainer.querySelectorAll('.categories li a');

            categoryItems.forEach(item => item.addEventListener('click' , e => {
                e.preventDefault();
                if (e.target.classList.contains('category-item')) {
                    let category = e.target.dataset.id;
                    const categoryFilter = items => items.filter(item => item.category == category);
                    productContainer.innerHTML = catalog.populateProductList(categoryFilter(products));
                } else {
                    productContainer.innerHTML = catalog.populateProductList(products);
                }
                renderButton(productContainer);
            }));
            })
            .catch(error => console.error('Error fetching categories:', error));


        const showOnly = document.getElementById('show-only');
        showOnly.innerHTML = catalog.populateBadges(products);

        let checkBoxes = showOnly.querySelectorAll('input[name="badge"]');
        let values = [];

        checkBoxes.forEach(item => {
            item.addEventListener("change", e => {
                if (e.target.checked) {
                    values.push(item.value)
                }else{
                    if(values.length != 0) {
                        values.pop(item.value)
                    }
                }
                productContainer.innerHTML = values.map(value => catalog.rerenderList(products, value)).join("");
                if(values.length == 0) {
                    productContainer.innerHTML = catalog.populateProductList(products);
                }
                renderButton(productContainer);
            })
        });

        const selectPicker = document.querySelector('.select-picker');
        selectPicker.innerHTML = catalog.sortingOptions();

        selectPicker.addEventListener('change', function() {
            switch(this.value) {
                case 'low-high':
                    productContainer.innerHTML = catalog.populateProductList(products.sort(catalog.compare('price', 'asc')));
                    break;
                case 'high-low':
                    productContainer.innerHTML = catalog.populateProductList(products.sort(catalog.compare('price', 'desc')));
                    break;

                case 'popularity':
                    productContainer.innerHTML = catalog.populateProductList(products.sort(catalog.compare('stars', 'asc')));
                    break;  
                case 'high-popularity':
                    productContainer.innerHTML = catalog.populateProductList(products.sort(catalog.compare('stars', 'desc')));
                    break; 
                default:
                    productContainer.innerHTML = catalog.populateProductList(products.sort(catalog.compare('id', 'asc')));
            }
            renderButton(productContainer);
        })
        })
        .catch(error => console.error('Error fetching products:', error));
    } 

    const blogPage = document.getElementById('blog-page');

    if (blogPage) {
        fetchData(`${url}/blogPosts`)
        .then(blogPosts => {

        const template = document.getElementById("blog-post-template");
        const container = document.querySelector(".blog-main");
        const blog = new Blog(template, container);

        blog.populateBlogPosts(blogPosts);

        })
        .catch(error => console.error('Error fetching blog posts:', error));
    }
}
if (document.readyState === "loading") {
    document.addEventListener("DOMContentLoaded", main);
} else {
    main();
}


