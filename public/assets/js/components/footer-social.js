const template = document.createElement('template');

template.innerHTML = `
<style>
@import url('https://cdnjs.cloudflare.com/ajax/libs/font-awesome/7.0.1/css/all.min.css');

.row {
    display: flex;
    justify-content: center;
    gap: 20px;
    margin-bottom: 10px;
}   

.row a {
    color: beige;
    font-size: 1.5em;
    transition: color 0.3s ease;
}   
.row a:hover {
    color: #ddd;
}   

</style>
<div class="row">
        <a href="#"><i class="fa-brands fa-facebook-f text-shadow"></i></a>
        <a href="#"><i class="fab fa-instagram text-shadow"></i></a>
        <a href="#"><i class="fa-brands fa-square-youtube text-shadow"></i></a>
        <a href="#"><i class="fa-brands fa-x-twitter text-shadow"></i></a>
</div>`;
       
export default class FooterSocial extends HTMLElement {

    constructor() {
        super();
    }

    connectedCallback() {
        const shadow = this.attachShadow({mode: 'closed'});
        shadow.appendChild(template.content);
    }
}