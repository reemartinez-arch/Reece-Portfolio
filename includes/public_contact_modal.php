<div class="modal contact-modal" id="contactModal" role="dialog" aria-modal="true" aria-labelledby="contactTitle" aria-describedby="contactIntro">
    <div class="modal-card contact-modal-card">
        <button class="modal-close" type="button" aria-label="Close contact form">×</button>
        <p class="section-kicker">A note to the developer</p>
        <h2 id="contactTitle">Let’s start a conversation.</h2>
        <p class="contact-intro" id="contactIntro">Share a little about what you have in mind. I’ll get back to you by email.</p>
        <form class="contact-form" id="contactForm" action="index.php?action=contact" method="post">
            <input type="hidden" name="csrf_token" value="<?= h($contactCsrfToken) ?>">
            <div class="contact-form-grid">
                <label class="contact-field"><span>Name</span><input type="text" name="sender_name" maxlength="100" autocomplete="name" required></label>
                <label class="contact-field"><span>Email</span><input type="email" name="sender_email" maxlength="100" autocomplete="email" required></label>
            </div>
            <label class="contact-field"><span>Subject</span><input type="text" name="subject" maxlength="150" required></label>
            <label class="contact-field"><span>Message</span><textarea name="message" rows="5" maxlength="5000" required></textarea></label>
            <p class="contact-feedback" id="contactFeedback" role="status" aria-live="polite"></p>
            <button class="button primary contact-submit" id="contactSubmit" type="submit">Send message <span aria-hidden="true">↗</span></button>
        </form>
    </div>
</div>
