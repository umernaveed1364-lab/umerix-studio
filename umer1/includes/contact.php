<section class="section" id="contact">
    <div class="container">
        <div class="section-head reveal">
            <span class="section-tag">Get In Touch</span>
            <h2 class="section-title">Let's <span class="gradient-text">Connect</span></h2>
        </div>
        <div class="contact-grid">
            <div class="contact-info reveal">
                <div class="glass-card contact-card">
                    <i class="fas fa-envelope"></i>
                    <div><h4>Email</h4><a href="mailto:<?= EMAIL ?>"><?= EMAIL ?></a></div>
                </div>
                <div class="glass-card contact-card">
                    <i class="fab fa-whatsapp"></i>
                    <div><h4>WhatsApp</h4><a href="<?= WHATSAPP_LINK ?>"><?= WHATSAPP ?></a></div>
                </div>
                <div class="glass-card contact-card">
                    <i class="fas fa-location-dot"></i>
                    <div><h4>Location</h4><span><?= LOCATION ?></span></div>
                </div>
                <div class="social-icons contact-socials">
                    <a href="<?= SOCIALS['github'] ?>"><i class="fab fa-github"></i></a>
                    <a href="<?= SOCIALS['linkedin'] ?>"><i class="fab fa-linkedin-in"></i></a>
                    <a href="<?= SOCIALS['twitter'] ?>"><i class="fab fa-twitter"></i></a>
                    <a href="<?= SOCIALS['instagram'] ?>"><i class="fab fa-instagram"></i></a>
                </div>
            </div>
            <form class="glass-card contact-form reveal" onsubmit="return handleSubmit(event)">
                <div class="form-group"><input type="text" placeholder="Your Name" required></div>
                <div class="form-group"><input type="email" placeholder="Your Email" required></div>
                <div class="form-group"><input type="text" placeholder="Subject"></div>
                <div class="form-group"><textarea rows="5" placeholder="Your Message" required></textarea></div>
                <button type="submit" class="btn btn-primary btn-block">Send Message <i class="fas fa-paper-plane"></i></button>
            </form>
        </div>
    </div>
</section>