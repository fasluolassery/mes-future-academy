<section class="page-hero">
    <div class="container">
        <span class="badge badge-gold" style="margin-bottom:14px;">Admissions Open</span>
        <h1>Join MES Future Academy</h1>
        <p>Take the first step towards quality online education. Fill in your details and our team will reach out to you shortly.</p>
    </div>
</section>

<section class="section">
    <div class="container" style="max-width:780px;">

        <?php if (!empty($flash)): ?>
        <div class="flash flash-<?= $flash['type'] ?>"><?= htmlspecialchars($flash['message']) ?></div>
        <?php endif; ?>

        <!-- Admission Enquiry Form -->
        <div class="admin-form-card" style="margin-bottom:40px;">
            <h2 style="margin-bottom:6px;">Admission Enquiry</h2>
            <p style="color:var(--text-secondary);margin-bottom:28px;font-size:0.92rem;">Fill in the form and our admissions team will contact you within 24 hours.</p>

            <form method="POST" action="<?= APP_URL ?>/admission">
                <input type="hidden" name="csrf_token" value="<?= htmlspecialchars($csrf) ?>">
                <div class="form-grid-2">
                    <div class="form-group">
                        <label class="form-label">Student's Name *</label>
                        <input type="text" name="student_name" class="form-control" placeholder="e.g. Arjun Kumar" required>
                    </div>
                    <div class="form-group">
                        <label class="form-label">Parent / Guardian Name *</label>
                        <input type="text" name="parent_name" class="form-control" placeholder="e.g. Raj Kumar" required>
                    </div>
                </div>
                <div class="form-grid-2">
                    <div class="form-group">
                        <label class="form-label">Email Address *</label>
                        <input type="email" name="email" class="form-control" placeholder="your@email.com" required>
                    </div>
                    <div class="form-group">
                        <label class="form-label">Phone Number *</label>
                        <input type="tel" name="phone" class="form-control" placeholder="+91 XXXXX XXXXX" required>
                    </div>
                </div>
                <div class="form-group">
                    <label class="form-label">Class Applying For *</label>
                    <select name="class_applying" class="form-control" required>
                        <option value="">Select Class</option>
                        <option>Nursery</option>
                        <option>LKG</option>
                        <option>UKG</option>
                        <?php for ($i = 1; $i <= 12; $i++): ?>
                        <option>Class <?= $i ?></option>
                        <?php endfor; ?>
                    </select>
                </div>
                <div class="form-group">
                    <label class="form-label">Message (Optional)</label>
                    <textarea name="message" class="form-control" placeholder="Any specific questions or requirements..."></textarea>
                </div>
                <button type="submit" class="btn btn-gold btn-lg" style="width:100%;justify-content:center;">
                    📩 Submit Enquiry
                </button>
            </form>
        </div>

        <!-- Demo Session Booking -->
        <div class="admin-form-card" id="demo">
            <h2 style="margin-bottom:6px;">📅 Book a Free Demo Session</h2>
            <p style="color:var(--text-secondary);margin-bottom:28px;font-size:0.92rem;">Experience a live class with our expert teachers. Completely free, no commitment required.</p>

            <form method="POST" action="<?= APP_URL ?>/demo">
                <input type="hidden" name="csrf_token" value="<?= htmlspecialchars($csrf) ?>">
                <div class="form-grid-2">
                    <div class="form-group">
                        <label class="form-label">Your Name *</label>
                        <input type="text" name="name" class="form-control" placeholder="Parent / Guardian name" required>
                    </div>
                    <div class="form-group">
                        <label class="form-label">Email Address *</label>
                        <input type="email" name="email" class="form-control" placeholder="your@email.com" required>
                    </div>
                </div>
                <div class="form-grid-2">
                    <div class="form-group">
                        <label class="form-label">Phone Number *</label>
                        <input type="tel" name="phone" class="form-control" placeholder="+91 XXXXX XXXXX" required>
                    </div>
                    <div class="form-group">
                        <label class="form-label">Student's Class</label>
                        <select name="class_grade" class="form-control">
                            <option value="">Select Class</option>
                            <option>Nursery</option>
                            <option>LKG</option>
                            <option>UKG</option>
                            <?php for ($i = 1; $i <= 12; $i++): ?>
                            <option>Class <?= $i ?></option>
                            <?php endfor; ?>
                        </select>
                    </div>
                </div>
                <div class="form-group">
                    <label class="form-label">Preferred Date</label>
                    <input type="date" name="preferred_date" class="form-control" min="<?= date('Y-m-d', strtotime('+1 day')) ?>">
                </div>
                <button type="submit" class="btn btn-primary btn-lg" style="width:100%;justify-content:center;">
                    🎯 Book Free Demo
                </button>
            </form>
        </div>

    </div>
</section>

<!-- Info cards -->
<section class="section-sm" style="background:var(--bg-secondary);border-top:1px solid var(--border);">
    <div class="container">
        <div class="features-grid" style="grid-template-columns:repeat(auto-fill,minmax(220px,1fr));">
            <div style="text-align:center;padding:24px;">
                <div style="font-size:2.5rem;margin-bottom:12px;">⚡</div>
                <h4>Quick Response</h4>
                <p style="color:var(--text-secondary);font-size:0.88rem;">We respond within 24 hours to all enquiries.</p>
            </div>
            <div style="text-align:center;padding:24px;">
                <div style="font-size:2.5rem;margin-bottom:12px;">🆓</div>
                <h4>Free Demo</h4>
                <p style="color:var(--text-secondary);font-size:0.88rem;">Try a full class before making any commitment.</p>
            </div>
            <div style="text-align:center;padding:24px;">
                <div style="font-size:2.5rem;margin-bottom:12px;">💬</div>
                <h4>Friendly Support</h4>
                <p style="color:var(--text-secondary);font-size:0.88rem;">Our team is always available to answer your questions.</p>
            </div>
            <div style="text-align:center;padding:24px;">
                <div style="font-size:2.5rem;margin-bottom:12px;">🔒</div>
                <h4>Safe Learning</h4>
                <p style="color:var(--text-secondary);font-size:0.88rem;">Secure, monitored online environment for all students.</p>
            </div>
        </div>
    </div>
</section>
