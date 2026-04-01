<section class="page-hero">
    <div class="container">
        <span class="badge badge-blue" style="margin-bottom:14px;">Get in Touch</span>
        <h1>Contact <span class="text-gold">Us</span></h1>
        <p>Have questions? Our friendly team is here to help you every step of the way.</p>
    </div>
</section>

<section class="section">
    <div class="container" style="max-width:900px;">
        <?php if (!empty($flash)): ?>
        <div class="flash flash-<?= $flash['type'] ?>"><?= htmlspecialchars($flash['message']) ?></div>
        <?php endif; ?>

        <div style="display:grid;grid-template-columns:1fr 1.5fr;gap:48px;align-items:start;">
            <div>
                <h2 style="margin-bottom:24px;">Let's Talk</h2>
                <div style="display:flex;flex-direction:column;gap:20px;">
                    <div class="card" style="padding:20px;display:flex;align-items:flex-start;gap:14px;">
                        <span style="font-size:1.5rem;flex-shrink:0;">📞</span>
                        <div>
                            <h4 style="margin-bottom:4px;">Phone</h4>
                            <p style="color:var(--text-secondary);font-size:0.9rem;">+91 XXXXX XXXXX</p>
                            <p style="color:var(--text-muted);font-size:0.8rem;">Mon–Sat, 9AM–6PM IST</p>
                        </div>
                    </div>
                    <div class="card" style="padding:20px;display:flex;align-items:flex-start;gap:14px;">
                        <span style="font-size:1.5rem;flex-shrink:0;">✉️</span>
                        <div>
                            <h4 style="margin-bottom:4px;">Email</h4>
                            <p style="color:var(--text-secondary);font-size:0.9rem;">info@mesfutureacademy.com</p>
                            <p style="color:var(--text-muted);font-size:0.8rem;">We reply within 24 hours</p>
                        </div>
                    </div>
                    <div class="card" style="padding:20px;display:flex;align-items:flex-start;gap:14px;">
                        <span style="font-size:1.5rem;flex-shrink:0;">💬</span>
                        <div>
                            <h4 style="margin-bottom:4px;">WhatsApp</h4>
                            <p style="color:var(--text-secondary);font-size:0.9rem;">+91 XXXXX XXXXX</p>
                            <p style="color:var(--text-muted);font-size:0.8rem;">Quick responses on WhatsApp</p>
                        </div>
                    </div>
                </div>
            </div>

            <div class="admin-form-card">
                <h3 style="margin-bottom:20px;">Send us a Message</h3>
                <form method="POST" action="<?= APP_URL ?>/contact">
                    <input type="hidden" name="csrf_token" value="<?= htmlspecialchars($csrf) ?>">
                    <div class="form-grid-2">
                        <div class="form-group">
                            <label class="form-label">Your Name *</label>
                            <input type="text" name="name" class="form-control" required placeholder="Full name">
                        </div>
                        <div class="form-group">
                            <label class="form-label">Email *</label>
                            <input type="email" name="email" class="form-control" required placeholder="your@email.com">
                        </div>
                    </div>
                    <div class="form-group">
                        <label class="form-label">Subject</label>
                        <input type="text" name="subject" class="form-control" placeholder="How can we help?">
                    </div>
                    <div class="form-group">
                        <label class="form-label">Message *</label>
                        <textarea name="message" class="form-control" rows="5" required placeholder="Tell us more..."></textarea>
                    </div>
                    <button type="submit" class="btn btn-primary" style="width:100%;justify-content:center;">
                        Send Message →
                    </button>
                </form>
            </div>
        </div>
    </div>
</section>
