import { fetchData } from '/js/modules/api.js';
const template = document.createElement('template');
template.innerHTML = `
<style>
.carousel {
    display: flex;
    align-items: center;
    justify-content: center;
    background-color: white;
}

.slider {
    height: 100px;
    margin: auto;
    width: 900px;
    position: relative;
    overflow: hidden;
    box-shadow: 0 10px 20px -5px hsl(0, 0%, 90%);
}

.slide img {
    display: block;
    height: 100px;
    min-width: 250px;

    object-fit: cover;
}

.slide-track {
    display: flex;
    width: calc(250px * 7);
    animation: carousel 40s infinite linear;
}

@keyframes carousel {

    0% {
        transform: translateX(0);
    }

    100% {
        transform: translateX(calc(-250px * 7));
    }
    
}

.category-item {
    display: block;
    position: relative;
}

.category-item-title {
    display: inline-block;
    background-color: white;
    font-size: 1em;
    text-transform: uppercase;
    position: absolute;
    top: 50%;
    left: 50%;
    padding: .5em 1em;
    transform: translate(-50%, -50%);,
}

.slider::before, .slider::after {
    content: '';
    height: 100%;
    width: 200px;
    position: absolute;
    z-index: 2;
    background: linear-gradient(to right, white 0%, rgb(255 255 255 / 0) 100%);
} 

.slider::before {
    left: 0;
    top: 0;
}

.slider::after {
    top: 0;
    right: 0;
    transform: rotateZ(180deg);
}

.slide:hover img {
    filter: contrast(200%);;
}

.slide:hover .category-item {
    transform: scale(1.5);
}
</style>

    <div class="carousel">
        <div class="slider">
            <div class="slide-track">
            
            </div>
        </div>
    </div>`;
export default class Carousel extends HTMLElement {

    constructor() {
        super();
        this.shadow = this.attachShadow({mode: 'open'});
        this.shadow.appendChild(template.content);
    }

    // get site_url() {
    //     return this.getAttribute('site_url');
    // }

    get url() {
        return this.getAttribute('url');
    }


    makeSlideItem = item => `
    <div class="slide carousel-item">
        <a class="category-item" href="#!" data-category="${item.id}">
            <img src="${item.image}" alt="${item.name}" height="100" with="250">
            <strong class="category-item category-item-title" data-category="${item.id}">${item.name}</strong>
        </a>
    </div>`;

    connectedCallback() {
        (() => {
        const container = this.shadow.querySelector('.slide-track')
        
        fetchData(`${this.url}/categories`)
            .then(categories => {
                
                    let sliced_categories = categories.slice(0, 7);
                    let concat_categories = sliced_categories.concat(categories.slice(0, 7));
                   
                    let res = concat_categories.map(item => this.makeSlideItem(item)).join('');
                    
                    container.innerHTML = res;
            })
            .catch(error => console.error('Error fetching products:', error));
            }
        )();
    }
}