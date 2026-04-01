<?php if (!empty($flash)): ?>
<div style="position:fixed;top:80px;right:20px;z-index:9999;max-width:360px;">
    <div class="flash flash-<?= $flash['type'] ?>"><?= htmlspecialchars($flash['message']) ?></div>
</div>
<?php endif; ?>

<!-- Hero -->
<section class="hero">
    <div class="hero-grid"></div>
    <div class="container hero-content">
        <div class="hero-text">
            <div class="hero-eyebrow">🎓 CBSE Curriculum · Nursery to Class 12</div>
            <h1 class="hero-title">
                Strong Foundation Today,<br>
                <span class="highlight">Better Future Tomorrow</span>
            </h1>
            <p class="hero-subtitle">
                MES Future Academy brings world-class online education to your home. Small curated batches, expert educators, and personalised attention for every student.
            </p>
            <div class="hero-actions">
                <a href="<?= APP_URL ?>/admission" class="btn btn-gold btn-lg">🚀 Apply Now</a>
                <a href="<?= APP_URL ?>/courses" class="btn btn-outline btn-lg">Explore Courses</a>
            </div>
            <div class="hero-stats">
                <div>
                    <span class="hero-stat-num" data-target="500" data-suffix="+">500+</span>
                    <span class="hero-stat-label">Students Enrolled</span>
                </div>
                <div>
                    <span class="hero-stat-num" data-target="50" data-suffix="+">50+</span>
                    <span class="hero-stat-label">Expert Educators</span>
                </div>
                <div>
                    <span class="hero-stat-num" data-target="98" data-suffix="%">98%</span>
                    <span class="hero-stat-label">Parent Satisfaction</span>
                </div>
            </div>
        </div>

        <div class="hero-visual">
            <div class="hero-card-main">
                <div class="hero-badge-row">
                    <span class="badge badge-blue">Online School</span>
                    <span class="live-indicator"><span class="live-dot"></span>Classes Live Now</span>
                </div>
                <div class="hero-class-list">
                    <div class="hero-class-item">
                        <div class="hero-class-icon" style="background:rgba(30,127,255,0.15);">🌱</div>
                        <div>
                            <strong>Nursery &amp; KG</strong>
                            <div style="font-size:0.8rem;color:var(--text-secondary);">Play-based early learning</div>
                        </div>
                        <span class="badge badge-green" style="margin-left:auto;">Open</span>
                    </div>
                    <div class="hero-class-item">
                        <div class="hero-class-icon" style="background:rgba(245,200,66,0.15);">📚</div>
                        <div>
                            <strong>Class 1 – 5</strong>
                            <div style="font-size:0.8rem;color:var(--text-secondary);">CBSE Foundation</div>
                        </div>
                        <span class="badge badge-green" style="margin-left:auto;">Open</span>
                    </div>
                    <div class="hero-class-item">
                        <div class="hero-class-icon" style="background:rgba(124,58,237,0.15);">🔬</div>
                        <div>
                            <strong>Class 6 – 10</strong>
                            <div style="font-size:0.8rem;color:var(--text-secondary);">CBSE Middle &amp; Secondary</div>
                        </div>
                        <span class="badge badge-blue" style="margin-left:auto;">Limited</span>
                    </div>
                    <div class="hero-class-item">
                        <div class="hero-class-icon" style="background:rgba(30,127,255,0.15);">🏆</div>
                        <div>
                            <strong>Class 11 – 12</strong>
                            <div style="font-size:0.8rem;color:var(--text-secondary);">Science, Commerce, Arts</div>
                        </div>
                        <span class="badge badge-blue" style="margin-left:auto;">Limited</span>
                    </div>
                </div>
                <a href="<?= APP_URL ?>/admission#demo" class="btn btn-primary" style="width:100%;justify-content:center;">
                    🎯 Book Free Demo Session
                </a>
            </div>
        </div>
    </div>
</section>

<!-- Why Choose Us -->
<section class="section" style="background:var(--bg-secondary);border-top:1px solid var(--border);">
    <div class="container">
        <div class="section-header">
            <span class="badge badge-blue" style="margin-bottom:14px;">Why MES Future Academy</span>
            <h2>Everything Your Child Needs to <span class="text-gold">Excel</span></h2>
            <p>We combine technology, expertise, and care to deliver a learning experience that truly makes a difference.</p>
        </div>
        <div class="features-grid">
            <div class="card feature-card">
                <div class="feature-icon" style="background:rgba(30,127,255,0.12);">👥</div>
                <h3>Small, Curated Batches</h3>
                <p>Maximum 12 students per batch ensures every child gets noticed and nurtured individually.</p>
            </div>
            <div class="card feature-card">
                <div class="feature-icon" style="background:rgba(245,200,66,0.12);">🎯</div>
                <h3>Personal Attention</h3>
                <p>Dedicated mentors track each student's progress and tailor teaching to their learning style.</p>
            </div>
            <div class="card feature-card">
                <div class="feature-icon" style="background:rgba(34,197,94,0.12);">🏅</div>
                <h3>Expert Educators</h3>
                <p>Experienced CBSE-certified teachers with a passion for making learning engaging and effective.</p>
            </div>
            <div class="card feature-card">
                <div class="feature-icon" style="background:rgba(124,58,237,0.12);">📊</div>
                <h3>Structured Progress</h3>
                <p>Regular assessments, detailed reports, and parent-teacher meetings to track every milestone.</p>
            </div>
            <div class="card feature-card">
                <div class="feature-icon" style="background:rgba(0,212,255,0.1);">💻</div>
                <h3>Interactive Technology</h3>
                <p>Live HD classes, interactive whiteboards, digital resources, and recorded lectures on demand.</p>
            </div>
            <div class="card feature-card">
                <div class="feature-icon" style="background:rgba(239,68,68,0.1);">🆓</div>
                <h3>Free Demo Session</h3>
                <p>Try before you commit. Book a complimentary demo session and experience the MES difference.</p>
            </div>
        </div>
    </div>
</section>

<!-- Stats -->
<section class="stats-section section-sm">
    <div class="container">
        <div class="stats-grid">
            <div class="stat-item">
                <span class="stat-num" data-target="500" data-suffix="+">500+</span>
                <div class="stat-label">Students Enrolled</div>
            </div>
            <div class="stat-item">
                <span class="stat-num" data-target="14" data-suffix="">14</span>
                <div class="stat-label">Years of Experience</div>
            </div>
            <div class="stat-item">
                <span class="stat-num" data-target="50" data-suffix="+">50+</span>
                <div class="stat-label">Expert Teachers</div>
            </div>
            <div class="stat-item">
                <span class="stat-num" data-target="98" data-suffix="%">98%</span>
                <div class="stat-label">Pass Rate</div>
            </div>
        </div>
    </div>
</section>

<!-- Courses Preview -->
<section class="section">
    <div class="container">
        <div class="section-header">
            <span class="badge badge-gold" style="margin-bottom:14px;">Our Programs</span>
            <h2>CBSE Curriculum from <span class="text-blue">Nursery to Class 12</span></h2>
            <p>Comprehensive, age-appropriate education programs designed to build strong academic foundations.</p>
        </div>
        <div class="courses-grid">
            <div class="card course-card">
                <div class="course-card-header" style="background:linear-gradient(135deg,rgba(34,197,94,0.1),rgba(30,127,255,0.05));">
                    <div class="course-level">Early Childhood</div>
                    <div class="course-title">Nursery, LKG &amp; UKG</div>
                    <span class="badge badge-green">Admissions Open</span>
                </div>
                <div class="course-card-body">
                    <p class="course-desc">Play-based learning that develops motor skills, language, and curiosity in a safe online environment.</p>
                    <ul class="course-features">
                        <li class="course-feature">Activity-based live sessions</li>
                        <li class="course-feature">Phonics &amp; early numeracy</li>
                        <li class="course-feature">Creative arts &amp; storytelling</li>
                        <li class="course-feature">Progress reports for parents</li>
                    </ul>
                    <a href="<?= APP_URL ?>/admission" class="btn btn-outline" style="width:100%;justify-content:center;">Enquire Now</a>
                </div>
            </div>

            <div class="card course-card">
                <div class="course-card-header" style="background:linear-gradient(135deg,rgba(245,200,66,0.1),rgba(30,127,255,0.05));">
                    <div class="course-level">Primary School</div>
                    <div class="course-title">Class 1 – 5</div>
                    <span class="badge badge-gold">Most Popular</span>
                </div>
                <div class="course-card-body">
                    <p class="course-desc">Comprehensive CBSE foundation covering Maths, Science, English, Hindi, and EVS with interactive teaching.</p>
                    <ul class="course-features">
                        <li class="course-feature">CBSE-mapped curriculum</li>
                        <li class="course-feature">Live interactive classes</li>
                        <li class="course-feature">Weekly tests &amp; homework</li>
                        <li class="course-feature">Recorded revision videos</li>
                    </ul>
                    <a href="<?= APP_URL ?>/admission" class="btn btn-gold" style="width:100%;justify-content:center;">Enquire Now</a>
                </div>
            </div>

            <div class="card course-card">
                <div class="course-card-header" style="background:linear-gradient(135deg,rgba(124,58,237,0.1),rgba(30,127,255,0.05));">
                    <div class="course-level">Middle &amp; Senior School</div>
                    <div class="course-title">Class 6 – 12</div>
                    <span class="badge badge-blue">Limited Seats</span>
                </div>
                <div class="course-card-body">
                    <p class="course-desc">In-depth subject expertise with board exam preparation, doubt sessions, and personalised guidance.</p>
                    <ul class="course-features">
                        <li class="course-feature">All CBSE subjects covered</li>
                        <li class="course-feature">Board exam preparation</li>
                        <li class="course-feature">One-on-one doubt sessions</li>
                        <li class="course-feature">Mock tests &amp; analysis</li>
                    </ul>
                    <a href="<?= APP_URL ?>/admission" class="btn btn-outline" style="width:100%;justify-content:center;">Enquire Now</a>
                </div>
            </div>
        </div>
        <div style="text-align:center;margin-top:36px;">
            <a href="<?= APP_URL ?>/courses" class="btn btn-ghost">View All Programs →</a>
        </div>
    </div>
</section>

<!-- Testimonials -->
<section class="section" style="background:var(--bg-secondary);border-top:1px solid var(--border);">
    <div class="container">
        <div class="section-header">
            <span class="badge badge-blue" style="margin-bottom:14px;">Parent Reviews</span>
            <h2>What Parents &amp; Students <span class="text-gold">Say</span></h2>
        </div>
        <div class="testimonials-grid">
            <div class="card testimonial-card">
                <div class="testimonial-stars">★★★★★</div>
                <p class="testimonial-text">"My daughter used to struggle with Maths. After joining MES Future Academy, she has not only improved but actually enjoys the subject now. The teachers are incredibly patient."</p>
                <div class="testimonial-author">
                    <div class="testimonial-avatar">P</div>
                    <div><div class="testimonial-name">Priya Mehta</div><div class="testimonial-role">Parent · Class 4 Student</div></div>
                </div>
            </div>
            <div class="card testimonial-card">
                <div class="testimonial-stars">★★★★★</div>
                <p class="testimonial-text">"The small batch size makes all the difference. My son gets personalised attention that he never got in a regular school. His confidence has grown tremendously."</p>
                <div class="testimonial-author">
                    <div class="testimonial-avatar">R</div>
                    <div><div class="testimonial-name">Rahul Nair</div><div class="testimonial-role">Parent · Class 7 Student</div></div>
                </div>
            </div>
            <div class="card testimonial-card">
                <div class="testimonial-stars">★★★★★</div>
                <p class="testimonial-text">"Excellent teaching quality and very responsive faculty. The recorded sessions help my child revise any time. Best investment in my child's education."</p>
                <div class="testimonial-author">
                    <div class="testimonial-avatar">S</div>
                    <div><div class="testimonial-name">Sunita Krishnan</div><div class="testimonial-role">Parent · Class 10 Student</div></div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Blog preview -->
<?php if (!empty($recentBlogs)): ?>
<section class="section">
    <div class="container">
        <div class="section-header">
            <span class="badge badge-blue" style="margin-bottom:14px;">Latest Articles</span>
            <h2>From Our <span class="text-gold">Blog</span></h2>
            <p>Educational insights, parenting tips, and learning strategies from our expert educators.</p>
        </div>
        <div class="blog-grid">
            <?php foreach ($recentBlogs as $blog): ?>
            <div class="card blog-card">
                <div class="blog-card-img">
                    <?php if (!empty($blog['featured_image'])): ?>
                        <img src="<?= htmlspecialchars($blog['featured_image']) ?>" alt="<?= htmlspecialchars($blog['title']) ?>">
                    <?php else: ?>
                        <div class="blog-card-img-placeholder">📝</div>
                    <?php endif; ?>
                </div>
                <div class="blog-card-body">
                    <div class="blog-card-meta">
                        <span class="badge badge-blue">Education</span>
                        <span class="blog-card-date"><?= date('M j, Y', strtotime($blog['published_at'] ?? $blog['created_at'])) ?></span>
                    </div>
                    <h3 class="blog-card-title"><a href="<?= APP_URL ?>/blog/<?= htmlspecialchars($blog['slug']) ?>"><?= htmlspecialchars($blog['title']) ?></a></h3>
                    <p class="blog-card-excerpt"><?= htmlspecialchars(substr($blog['excerpt'] ?? '', 0, 120)) ?>...</p>
                    <div class="blog-card-footer">
                        <div class="blog-card-author">
                            <span style="font-size:1.1rem;">👤</span>
                            <span><?= htmlspecialchars($blog['author_name'] ?? 'MES Team') ?></span>
                        </div>
                        <a href="<?= APP_URL ?>/blog/<?= htmlspecialchars($blog['slug']) ?>" class="btn btn-ghost btn-sm">Read →</a>
                    </div>
                </div>
            </div>
            <?php endforeach; ?>
        </div>
        <div style="text-align:center;margin-top:36px;">
            <a href="<?= APP_URL ?>/blog" class="btn btn-outline">View All Articles →</a>
        </div>
    </div>
</section>
<?php endif; ?>

<!-- CTA -->
<section class="section-sm">
    <div class="container">
        <div class="cta-section">
            <span class="badge badge-gold" style="margin-bottom:20px;">Limited Seats Available</span>
            <h2 style="font-size:clamp(1.8rem,4vw,2.8rem);margin-bottom:16px;">Ready to Start Your Child's <span class="text-blue">Learning Journey?</span></h2>
            <p style="color:var(--text-secondary);margin-bottom:32px;max-width:520px;margin-left:auto;margin-right:auto;">
                Book a complimentary demo session today and experience what makes MES Future Academy different. No commitment required.
            </p>
            <div style="display:flex;gap:14px;justify-content:center;flex-wrap:wrap;">
                <a href="<?= APP_URL ?>/admission" class="btn btn-gold btn-lg">🎯 Book Free Demo</a>
                <a href="<?= APP_URL ?>/contact" class="btn btn-outline btn-lg">📞 Contact Us</a>
            </div>
        </div>
    </div>
</section>
