<article>
    <header>
        <h1>Welcome to the Contact Page!</h1>
    </header>
    <main>
        <p>This is the <?= $title ?> page content.</p>
    
        <?php if (!empty($messages)): ?>   
            <h2>Feedbacks:</h2>
            <ul>
                <?php foreach ($messages as $message): ?>
                    <li>
                        <strong><?= htmlspecialchars($message['first_name'] . ' ' . $message['last_name']) ?>:</strong> text this message 
                        <?= htmlspecialchars($message['message']) ?> (<?= htmlspecialchars($message['email']) ?> at <?= htmlspecialchars($message['created_at']) ?>)
                    </li>
                <?php endforeach; ?>
            </ul>
        <?php else: ?>
            <p>No feedbacks yet.</p>
        <?php endif; ?>
    <p>Drop us some message:</p>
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
    </main>
</article>