const template = document.createElement('template');

template.innerHTML = `
<style>

ul {
    list-style: none;
    padding: 0;
    margin: 0;
}
ul li {
    display: inline;
    margin: 0 10px;
}
ul li a {
    color: beige;
    font-size: 0.9em;
    transition: color 0.3s ease;
}
ul li a:hover {
    color: #ddd;
}   
</style>
            <ul>
                <li><a href="/privacy.html">Privacy Policy</a></li>
                <li><a href="/terms.html">Terms of Service</a></li>
                <li><a href="/contact.html">Contact Us</a></li>
            </ul>
            <hr>
            <p>&copy; 2026 My Website. All rights reserved.</p>`;
       
export default class FooterMenu extends HTMLElement {

    constructor() {
        super();
    }

    connectedCallback() {
        const shadow = this.attachShadow({mode: 'closed'});
        shadow.appendChild(template.content);
    }
}