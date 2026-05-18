
export default class Blog {
    constructor(template, container) {
        this.template = template;
        this.blogPostContainer = container;
    }

    populateBlogPosts(posts) {

        posts.forEach(post => {
            const clone = this.template.content.cloneNode(true);
            clone.querySelector('.post-title').textContent = post.title;
            clone.querySelector('.post-content').textContent = post.content;
            clone.querySelector('.post-figure img').setAttribute('src', post.image);
            clone.querySelector('.author').textContent = post.author;
            clone.querySelector('.date').textContent = post.date;
            this.blogPostContainer.appendChild(clone);
        });
    }

}
