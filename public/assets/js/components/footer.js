const template = document.createElement('template');

template.innerHTML = `
<style>

footer {
    background-color: #4CAF50;
    color: beige;
    text-align: start;
    padding: 10px 0;
    width: 100%;
    bottom: 0;
}

.footer{
    width: 100%;
    margin: 0 auto;
    text-align: center;
}

</style>

`;

export default class Footer extends HTMLElement {

    constructor() {
        super();
    }

    connectedCallback() {
        this.innerHTML = `
        <footer id="footer">
            <div class="footer">
                <footer-social></footer-social>
                <footer-menu></footer-menu>
            </div>
        </footer>`;
    } 
}