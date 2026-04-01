<?php
/**
 * Initialize SQLite database for MES Future Academy
 * Run: php database/init_sqlite.php
 */

$dbPath = __DIR__ . '/mes.db';

if (file_exists($dbPath)) {
    echo "Database already exists at: $dbPath\n";
    echo "Delete it and re-run to reset.\n";
    exit(0);
}

try {
    $pdo = new PDO('sqlite:' . $dbPath);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    $pdo->exec('PRAGMA journal_mode=WAL; PRAGMA foreign_keys=ON;');

    $pdo->exec("
        CREATE TABLE IF NOT EXISTS users (
            id          INTEGER PRIMARY KEY AUTOINCREMENT,
            google_id   TEXT NOT NULL UNIQUE,
            email       TEXT NOT NULL UNIQUE,
            name        TEXT NOT NULL,
            picture     TEXT,
            is_admin    INTEGER NOT NULL DEFAULT 0,
            last_login  DATETIME,
            created_at  DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
            updated_at  DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP
        )
    ");

    $pdo->exec("
        CREATE TABLE IF NOT EXISTS blogs (
            id              INTEGER PRIMARY KEY AUTOINCREMENT,
            title           TEXT NOT NULL,
            slug            TEXT NOT NULL UNIQUE,
            excerpt         TEXT,
            content         TEXT NOT NULL,
            featured_image  TEXT,
            author_id       INTEGER,
            ai_generated    INTEGER NOT NULL DEFAULT 0,
            status          TEXT NOT NULL DEFAULT 'draft' CHECK(status IN ('draft','published')),
            published_at    DATETIME,
            created_at      DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
            updated_at      DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
            FOREIGN KEY (author_id) REFERENCES users(id) ON DELETE SET NULL
        )
    ");

    $pdo->exec("
        CREATE TABLE IF NOT EXISTS admissions (
            id              INTEGER PRIMARY KEY AUTOINCREMENT,
            student_name    TEXT NOT NULL,
            parent_name     TEXT NOT NULL,
            email           TEXT NOT NULL,
            phone           TEXT NOT NULL,
            class_applying  TEXT NOT NULL,
            message         TEXT,
            status          TEXT NOT NULL DEFAULT 'new' CHECK(status IN ('new','contacted','enrolled','rejected')),
            created_at      DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
            updated_at      DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP
        )
    ");

    $pdo->exec("
        CREATE TABLE IF NOT EXISTS demo_sessions (
            id              INTEGER PRIMARY KEY AUTOINCREMENT,
            name            TEXT NOT NULL,
            email           TEXT NOT NULL,
            phone           TEXT NOT NULL,
            class_grade     TEXT NOT NULL,
            preferred_date  DATE,
            status          TEXT NOT NULL DEFAULT 'pending',
            created_at      DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP
        )
    ");

    $pdo->exec("
        CREATE TABLE IF NOT EXISTS contact_messages (
            id         INTEGER PRIMARY KEY AUTOINCREMENT,
            name       TEXT NOT NULL,
            email      TEXT NOT NULL,
            subject    TEXT,
            message    TEXT NOT NULL,
            created_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP
        )
    ");

    $pdo->exec("
        CREATE TABLE IF NOT EXISTS settings (
            id          INTEGER PRIMARY KEY AUTOINCREMENT,
            key         TEXT NOT NULL UNIQUE,
            value       TEXT,
            updated_at  DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP
        )
    ");

    // Seed default settings
    $settings = [
        ['site_name',    'MES Future Academy'],
        ['site_tagline', 'Strong foundation today, better future tomorrow.'],
        ['contact_phone','+91 XXXXX XXXXX'],
        ['contact_email','info@mesfutureacademy.com'],
        ['admission_open','1'],
    ];
    $stmt = $pdo->prepare("INSERT OR IGNORE INTO settings (key, value) VALUES (?, ?)");
    foreach ($settings as [$key, $val]) {
        $stmt->execute([$key, $val]);
    }

    // Seed a sample blog post
    $pdo->exec("
        INSERT INTO blogs (title, slug, excerpt, content, status, published_at)
        VALUES (
            'Welcome to MES Future Academy Online School',
            'welcome-to-mes-future-academy',
            'Discover how MES Future Academy is transforming online education with CBSE curriculum, small batches, and expert educators for students from Nursery to Class 12.',
            '<h2>A New Era of Online Learning</h2>
<p>We are thrilled to welcome you to <strong>MES Future Academy</strong> — an online school dedicated to providing high-quality CBSE education from Nursery to Class 12.</p>
<h2>What Makes Us Different?</h2>
<p>At MES Future Academy, we believe that every child deserves personalised attention and world-class teaching, regardless of where they live. Here is what sets us apart:</p>
<ul>
<li><strong>Small, curated batches</strong> — maximum 12 students per class</li>
<li><strong>Expert educators</strong> — experienced, certified CBSE teachers</li>
<li><strong>Personal attention</strong> — every student''s progress is tracked individually</li>
<li><strong>Structured progress</strong> — regular assessments and parent updates</li>
</ul>
<h2>Our Programs</h2>
<p>We offer comprehensive programs from <em>Nursery through Class 12</em>, all mapped to the CBSE curriculum. Whether your child is just starting their educational journey or preparing for board exams, we have the right program for them.</p>
<h2>Get Started Today</h2>
<p>Book your <strong>complimentary demo session</strong> and experience the MES Future Academy difference. Our admissions team is ready to guide you every step of the way.</p>',
            'published',
            CURRENT_TIMESTAMP
        )
    ");

    echo "✅ Database initialized successfully!\n";
    echo "   Path: $dbPath\n";
    echo "   Tables: users, blogs, admissions, demo_sessions, settings\n";
    echo "   Sample blog post seeded.\n";

} catch (Exception $e) {
    echo "❌ Error: " . $e->getMessage() . "\n";
    exit(1);
}
