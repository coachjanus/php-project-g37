<article>
    <header>
        <h1>Welcome to the Contact Page!</h1>
    </header>
    <main>
        <p>This is the <?= $title ?> page content.</p>
    </main>

    <form class="custom-form form" id="contact-form" method="post" action="/contact">
        <div>
        <label class="form-label" for="name">Your firstname *</label>
        <input class="form-control" type="text" name="first-name" id="name" required="required">
            </div>
            <div>   
        <label class="form-label" for="surname">Your lastname *</label>
        <input class="form-control" type="text" name="last-name" id="surname" required="required">
            </div>
            <div
        <label class="form-label" for="email">Your email *</label>
        <input class="form-control" type="email" name="email" id="email" required="required">
            </div>
            <div>
        <label class="form-label" for="message">Your message *</label>
        <textarea class="form-control" name="message" id="message" required="required"></textarea>
         </div>
        <button class="form-control" type="submit">Send</button>
    </form>
</article>