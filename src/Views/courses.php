<section class="page-hero">
    <div class="container">
        <span class="badge badge-blue" style="margin-bottom:14px;">CBSE Curriculum</span>
        <h1>Our <span class="text-gold">Programs</span></h1>
        <p>Comprehensive online education from Nursery to Class 12, designed to build strong academic foundations.</p>
    </div>
</section>

<section class="section">
    <div class="container">
        <div class="courses-grid">
            <?php
            $programs = [
                ['icon'=>'🌱','level'=>'Early Childhood','title'=>'Nursery, LKG & UKG','badge'=>'badge-green','badge_text'=>'Open','color'=>'34,197,94','desc'=>'Play-based learning that develops curiosity, motor skills, language, and social skills in a safe and fun online environment.','features'=>['Activity-based live sessions','Phonics & early literacy','Number recognition & numeracy','Creative arts & storytelling','Weekly parent-teacher update']],
                ['icon'=>'📚','level'=>'Primary School','title'=>'Class 1 – 5','badge'=>'badge-gold','badge_text'=>'Most Popular','color'=>'245,200,66','desc'=>'Comprehensive CBSE foundation covering all core subjects with interactive teaching methods and regular assessments.','features'=>['Full CBSE curriculum','Maths, Science, English, Hindi, EVS','Live interactive sessions (5 days/week)','Weekly tests & chapter-wise worksheets','Recorded lectures for revision','Monthly parent-teacher meetings']],
                ['icon'=>'🔬','level'=>'Middle School','title'=>'Class 6 – 8','badge'=>'badge-blue','badge_text'=>'Enrolling','color'=>'30,127,255','desc'=>'Building deeper subject knowledge with emphasis on conceptual understanding, critical thinking, and exam skills.','features'=>['All CBSE subjects','Science, Maths, Social Science, Languages','Daily live classes','Fortnightly tests & detailed analysis','Doubt-clearing sessions','Project guidance']],
                ['icon'=>'📐','level'=>'Secondary School','title'=>'Class 9 – 10','badge'=>'badge-blue','badge_text'=>'Limited Seats','color'=>'30,127,255','desc'=>'Board exam preparation with expert faculty, extensive practice, and personalised guidance for Class 10 CBSE boards.','features'=>['Complete CBSE board preparation','All subjects including optional','Daily practice questions','Mock board exams with analysis','One-on-one mentoring','Previous year paper solutions']],
                ['icon'=>'🏆','level'=>'Senior Secondary','title'=>'Class 11 – 12 Science','badge'=>'badge-purple','badge_text'=>'Limited','color'=>'124,58,237','desc'=>'Physics, Chemistry, Biology, and Mathematics taught by IIT/NIT alumni and experienced CBSE faculty.','features'=>['PCM / PCB streams','Competitive exam orientation (JEE/NEET)','Concept-based teaching','Chapter tests & grand tests','Lab practicals guidance','Revision bootcamps']],
                ['icon'=>'💼','level'=>'Senior Secondary','title'=>'Class 11 – 12 Commerce','badge'=>'badge-purple','badge_text'=>'Limited','color'=>'124,58,237','desc'=>'Accountancy, Business Studies, Economics, and Mathematics with CA/MBA faculty and industry insights.','features'=>['Commerce stream subjects','Practical accounting on software','Case study-based learning','Board exam strategy sessions','Career guidance','Mock exams & analysis']],
            ];
            foreach ($programs as $p): ?>
            <div class="card course-card">
                <div class="course-card-header" style="background:linear-gradient(135deg,rgba(<?=$p['color']?>,0.1),rgba(30,127,255,0.05));">
                    <div style="font-size:2rem;margin-bottom:12px;"><?= $p['icon'] ?></div>
                    <div class="course-level"><?= $p['level'] ?></div>
                    <div class="course-title"><?= $p['title'] ?></div>
                    <span class="badge <?= $p['badge'] ?>"><?= $p['badge_text'] ?></span>
                </div>
                <div class="course-card-body">
                    <p class="course-desc"><?= $p['desc'] ?></p>
                    <ul class="course-features">
                        <?php foreach ($p['features'] as $f): ?>
                        <li class="course-feature"><?= $f ?></li>
                        <?php endforeach; ?>
                    </ul>
                    <a href="<?= APP_URL ?>/admission" class="btn btn-outline" style="width:100%;justify-content:center;margin-top:auto;">Enquire Now</a>
                </div>
            </div>
            <?php endforeach; ?>
        </div>
    </div>
</section>

<section class="section-sm" style="background:var(--bg-secondary);border-top:1px solid var(--border);">
    <div class="container" style="text-align:center;max-width:680px;">
        <h2 style="margin-bottom:14px;">Not Sure Which Program? <span class="text-gold">Let's Help!</span></h2>
        <p style="color:var(--text-secondary);margin-bottom:28px;">Book a free 30-minute counselling session with our academic advisors and find the right program for your child.</p>
        <div style="display:flex;gap:14px;justify-content:center;flex-wrap:wrap;">
            <a href="<?= APP_URL ?>/admission" class="btn btn-gold btn-lg">📅 Book Free Counselling</a>
            <a href="<?= APP_URL ?>/contact" class="btn btn-outline btn-lg">📞 Call Us</a>
        </div>
    </div>
</section>
