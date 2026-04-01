/* ======================================================
   MES Future Academy — Main JavaScript
   ====================================================== */

'use strict';

// ── Mobile Navigation ──────────────────────────────────
const hamburger  = document.querySelector('.hamburger');
const mobileMenu = document.querySelector('.mobile-menu');

if (hamburger && mobileMenu) {
    hamburger.addEventListener('click', () => {
        hamburger.classList.toggle('open');
        mobileMenu.classList.toggle('open');
    });

    // Close on link click
    mobileMenu.querySelectorAll('a').forEach(link => {
        link.addEventListener('click', () => {
            hamburger.classList.remove('open');
            mobileMenu.classList.remove('open');
        });
    });
}

// ── Active nav link ───────────────────────────────────
document.querySelectorAll('.navbar-nav a, .mobile-menu a').forEach(link => {
    if (link.getAttribute('href') === window.location.pathname) {
        link.classList.add('active');
    }
});

// ── Scroll to top ─────────────────────────────────────
const scrollBtn = document.querySelector('.scroll-top');
if (scrollBtn) {
    window.addEventListener('scroll', () => {
        scrollBtn.classList.toggle('visible', window.scrollY > 400);
    });
    scrollBtn.addEventListener('click', () => window.scrollTo({ top: 0, behavior: 'smooth' }));
}

// ── Animated counter ──────────────────────────────────
function animateCounter(el) {
    const target = parseInt(el.dataset.target || el.textContent, 10);
    if (isNaN(target)) return;
    const duration = 2000;
    const start    = performance.now();

    function step(now) {
        const elapsed  = now - start;
        const progress = Math.min(elapsed / duration, 1);
        const eased    = 1 - Math.pow(1 - progress, 3);
        el.textContent = Math.round(eased * target).toLocaleString() + (el.dataset.suffix || '');
        if (progress < 1) requestAnimationFrame(step);
    }
    requestAnimationFrame(step);
}

// Intersection observer for stat counters
const statNums = document.querySelectorAll('.stat-num[data-target], .hero-stat-num[data-target]');
if (statNums.length) {
    const observer = new IntersectionObserver(entries => {
        entries.forEach(entry => {
            if (entry.isIntersecting) {
                animateCounter(entry.target);
                observer.unobserve(entry.target);
            }
        });
    }, { threshold: 0.5 });

    statNums.forEach(el => observer.observe(el));
}

// ── Flash message auto-dismiss ─────────────────────────
const flashMessages = document.querySelectorAll('.flash');
flashMessages.forEach(flash => {
    setTimeout(() => {
        flash.style.transition = 'opacity 0.5s';
        flash.style.opacity    = '0';
        setTimeout(() => flash.remove(), 500);
    }, 5000);
});

// ── Admin: Gemini AI Blog Generator ───────────────────
const generateBtn  = document.getElementById('generate-btn');
const aiLoading    = document.getElementById('ai-loading');

if (generateBtn) {
    generateBtn.addEventListener('click', async () => {
        const topic    = document.getElementById('ai-topic')?.value.trim();
        const keywords = document.getElementById('ai-keywords')?.value.trim();
        const tone     = document.getElementById('ai-tone')?.value;
        const length   = document.getElementById('ai-length')?.value;

        if (!topic) {
            showAlert('Please enter a topic for the blog post.', 'error');
            return;
        }

        generateBtn.disabled  = true;
        generateBtn.textContent = '✨ Generating...';
        if (aiLoading) aiLoading.style.display = 'block';

        try {
            const response = await fetch('/admin/generate-blog', {
                method: 'POST',
                headers: { 'Content-Type': 'application/json' },
                body: JSON.stringify({ topic, keywords, tone, length }),
            });

            const data = await response.json();

            if (data.error) {
                showAlert('Error: ' + data.error, 'error');
                return;
            }

            // Populate form fields
            const titleField   = document.getElementById('title');
            const excerptField = document.getElementById('excerpt');
            const contentField = document.getElementById('content');

            if (titleField && data.title)     titleField.value   = data.title;
            if (excerptField && data.excerpt)  excerptField.value = data.excerpt;
            if (contentField && data.content)  contentField.value = data.content;

            // Mark as AI generated
            const aiGeneratedField = document.getElementById('ai_generated');
            if (aiGeneratedField) aiGeneratedField.checked = true;

            showAlert('✅ Blog post generated! Review and edit before publishing.', 'success');

            // Scroll to form
            titleField?.scrollIntoView({ behavior: 'smooth', block: 'center' });

        } catch (err) {
            showAlert('Failed to connect to AI service. Please try again.', 'error');
        } finally {
            generateBtn.disabled    = false;
            generateBtn.textContent = '✨ Generate with AI';
            if (aiLoading) aiLoading.style.display = 'none';
        }
    });
}

// ── Delete confirmation ────────────────────────────────
document.querySelectorAll('.delete-form').forEach(form => {
    form.addEventListener('submit', e => {
        if (!confirm('Are you sure you want to delete this? This cannot be undone.')) {
            e.preventDefault();
        }
    });
});

// ── Status update ──────────────────────────────────────
document.querySelectorAll('.status-select').forEach(select => {
    select.addEventListener('change', function () {
        this.closest('form').submit();
    });
});

// ── Toast notification helper ─────────────────────────
function showAlert(message, type = 'info') {
    const existing = document.querySelector('.toast-alert');
    if (existing) existing.remove();

    const toast = document.createElement('div');
    toast.className = `flash flash-${type} toast-alert`;
    toast.style.cssText = `
        position: fixed; top: 20px; right: 20px; z-index: 9999;
        max-width: 380px; animation: slideIn 0.3s ease;
    `;
    toast.textContent = message;
    document.body.appendChild(toast);

    setTimeout(() => {
        toast.style.opacity = '0';
        toast.style.transition = 'opacity 0.4s';
        setTimeout(() => toast.remove(), 400);
    }, 5000);
}

// Add slide-in animation
const style = document.createElement('style');
style.textContent = `
    @keyframes slideIn {
        from { opacity: 0; transform: translateX(30px); }
        to   { opacity: 1; transform: translateX(0); }
    }
`;
document.head.appendChild(style);

// ── Form validation helpers ───────────────────────────
document.querySelectorAll('input[required], textarea[required]').forEach(field => {
    field.addEventListener('blur', () => {
        if (!field.value.trim()) {
            field.style.borderColor = '#ef4444';
        } else {
            field.style.borderColor = '';
        }
    });
    field.addEventListener('input', () => {
        if (field.value.trim()) field.style.borderColor = '';
    });
});

// ── Smooth reveal on scroll ───────────────────────────
const revealEls = document.querySelectorAll('.card, .feature-card, .course-card, .blog-card, .testimonial-card');
if (revealEls.length && 'IntersectionObserver' in window) {
    const revealObserver = new IntersectionObserver(entries => {
        entries.forEach(entry => {
            if (entry.isIntersecting) {
                entry.target.style.opacity    = '1';
                entry.target.style.transform  = 'translateY(0)';
                revealObserver.unobserve(entry.target);
            }
        });
    }, { threshold: 0.08 });

    revealEls.forEach(el => {
        el.style.opacity   = '0';
        el.style.transform = 'translateY(20px)';
        el.style.transition = 'opacity 0.5s ease, transform 0.5s ease';
        revealObserver.observe(el);
    });
}
