<?php
require_once __DIR__ . '/../config/bootstrap.php';

$pdo = get_db_connection();

$siteName = get_setting('site_name', 'GreenLife Hospital');
$logo = get_setting('logo_path', '');
$primaryColor = get_setting('primary_color', '#1a7f4d');
$heroTitle = get_setting('hero_title', 'Compassionate Care, Advanced Medicine');
$heroSubtitle = get_setting('hero_subtitle', 'Experience world-class healthcare in a calming, patient-centered environment.');
$heroCta = get_setting('hero_cta', 'Book an Appointment');
$heroCtaLink = get_setting('hero_cta_link', '#contact');

$about = $pdo->prepare('SELECT title, content FROM pages WHERE slug = :slug');
$about->execute(['slug' => 'about']);
$aboutPage = $about->fetch() ?: ['title' => 'About GreenLife Hospital', 'content' => ''];

$contact = $pdo->prepare('SELECT title, content FROM pages WHERE slug = :slug');
$contact->execute(['slug' => 'contact']);
$contactPage = $contact->fetch() ?: ['title' => 'Contact Us', 'content' => ''];

$doctors = $pdo->query('SELECT name, speciality, bio, photo_path, email, phone FROM doctors ORDER BY name')->fetchAll();
$news = $pdo->query('SELECT title, body, image_path, created_at FROM news ORDER BY created_at DESC LIMIT 4')->fetchAll();

$messageSent = isset($_GET['sent']);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= e($siteName); ?></title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css">
    <link rel="stylesheet" href="/assets/css/style.css">
    <style>
        :root { --primary-color: <?= e($primaryColor); ?>; }
        .navbar { background-color: rgba(10, 83, 48, 0.95); }
        .btn-primary, .bg-primary { background-color: var(--primary-color) !important; border-color: var(--primary-color) !important; }
        .text-primary { color: var(--primary-color) !important; }
        .hero-section { background: linear-gradient(135deg, var(--primary-color), #0d4f2e); color: #fff; }
        .doctor-card { transition: transform .2s, box-shadow .2s; }
        .doctor-card:hover { transform: translateY(-4px); box-shadow: 0 1.25rem 3rem rgba(0,0,0,.15); }
        footer { background-color: #062e1b; color: rgba(255,255,255,.8); }
    </style>
</head>
<body>
<nav class="navbar navbar-expand-lg navbar-dark sticky-top">
    <div class="container">
        <a class="navbar-brand d-flex align-items-center gap-2" href="#top">
            <?php if ($logo): ?>
                <img src="<?= e($logo); ?>" alt="<?= e($siteName); ?>" style="height: 40px;">
            <?php endif; ?>
            <span class="fw-semibold"><?= e($siteName); ?></span>
        </a>
        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#mainNav">
            <span class="navbar-toggler-icon"></span>
        </button>
        <div class="collapse navbar-collapse" id="mainNav">
            <ul class="navbar-nav ms-auto mb-2 mb-lg-0">
                <li class="nav-item"><a class="nav-link" href="#news">News</a></li>
                <li class="nav-item"><a class="nav-link" href="#about">About</a></li>
                <li class="nav-item"><a class="nav-link" href="#doctors">Doctors</a></li>
                <li class="nav-item"><a class="nav-link" href="#contact">Contact</a></li>
                <li class="nav-item"><a class="nav-link" href="/login.php">Staff Login</a></li>
            </ul>
        </div>
    </div>
</nav>
<section class="hero-section py-5" id="top">
    <div class="container py-5">
        <div class="row align-items-center g-4">
            <div class="col-lg-7">
                <h1 class="display-4 fw-bold mb-3"><?= e($heroTitle); ?></h1>
                <p class="lead mb-4"><?= e($heroSubtitle); ?></p>
                <a class="btn btn-light btn-lg text-success fw-semibold" href="<?= e($heroCtaLink); ?>"><?= e($heroCta); ?></a>
            </div>
            <div class="col-lg-5 text-center">
                <div class="bg-white text-success rounded-4 p-4 shadow-lg">
                    <h2 class="h4 fw-bold">24/7 Emergency Care</h2>
                    <p class="mb-0">Call <?= e(get_setting('contact_phone', '+00 000 0000')); ?> for immediate assistance.</p>
                </div>
            </div>
        </div>
    </div>
</section>
<section class="py-5" id="news">
    <div class="container">
        <div class="d-flex justify-content-between align-items-center mb-4">
            <h2 class="h3 text-success fw-bold">Hospital News</h2>
            <a class="btn btn-outline-success" href="/login.php">Manage</a>
        </div>
        <div class="row g-4">
            <?php if (!$news): ?>
                <div class="col-12">
                    <div class="alert alert-success-subtle border-success-subtle">
                        Stay tuned for updates from our hospital community.
                    </div>
                </div>
            <?php endif; ?>
            <?php foreach ($news as $item): ?>
                <div class="col-md-6 col-lg-3">
                    <div class="card h-100 shadow-sm border-0">
                        <?php if ($item['image_path']): ?>
                            <img src="<?= e($item['image_path']); ?>" class="card-img-top" alt="<?= e($item['title']); ?>">
                        <?php endif; ?>
                        <div class="card-body">
                            <h3 class="h5"><?= e($item['title']); ?></h3>
                            <p class="text-muted small mb-2"><?= date('M j, Y', strtotime($item['created_at'])); ?></p>
                            <p class="mb-0"><?= nl2br(e(mb_strimwidth($item['body'], 0, 120, '...'))); ?></p>
                        </div>
                    </div>
                </div>
            <?php endforeach; ?>
        </div>
    </div>
</section>
<section class="py-5 bg-light" id="about">
    <div class="container">
        <div class="row align-items-center g-5">
            <div class="col-lg-6">
                <h2 class="h3 text-success fw-bold mb-3"><?= e($aboutPage['title']); ?></h2>
                <p class="lead"><?= nl2br(e($aboutPage['content'] ?: 'We provide patient-first healthcare with a focus on technology, compassion, and community well-being.')); ?></p>
            </div>
            <div class="col-lg-6">
                <div class="ratio ratio-16x9 rounded-4 overflow-hidden shadow">
                    <iframe src="https://www.youtube.com/embed/tQ-CHhX2fpg" title="Hospital Overview" allowfullscreen></iframe>
                </div>
            </div>
        </div>
    </div>
</section>
<section class="py-5" id="doctors">
    <div class="container">
        <div class="text-center mb-5">
            <h2 class="h3 text-success fw-bold">Meet Our Specialists</h2>
            <p class="text-muted">A multidisciplinary team dedicated to your health.</p>
        </div>
        <div class="row g-4">
            <?php if (!$doctors): ?>
                <div class="col-12">
                    <div class="alert alert-success-subtle border-success-subtle text-center">
                        Our care team will be introduced soon.
                    </div>
                </div>
            <?php endif; ?>
            <?php foreach ($doctors as $doctor): ?>
                <div class="col-md-6 col-lg-3">
                    <div class="card doctor-card border-0 shadow-sm h-100">
                        <?php if ($doctor['photo_path']): ?>
                            <img src="<?= e($doctor['photo_path']); ?>" class="card-img-top" alt="<?= e($doctor['name']); ?>">
                        <?php endif; ?>
                        <div class="card-body">
                            <h3 class="h5 mb-1"><?= e($doctor['name']); ?></h3>
                            <p class="text-success fw-semibold mb-2"><?= e($doctor['speciality']); ?></p>
                            <p class="small text-muted"><?= nl2br(e(mb_strimwidth($doctor['bio'], 0, 120, '...'))); ?></p>
                        </div>
                        <div class="card-footer bg-white border-0">
                            <small class="d-block text-muted">Email: <?= e($doctor['email']); ?></small>
                            <small class="d-block text-muted">Phone: <?= e($doctor['phone']); ?></small>
                        </div>
                    </div>
                </div>
            <?php endforeach; ?>
        </div>
    </div>
</section>
<section class="py-5 bg-light" id="contact">
    <div class="container">
        <div class="row g-5">
            <div class="col-lg-5">
                <h2 class="h3 text-success fw-bold mb-3"><?= e($contactPage['title']); ?></h2>
                <p><?= nl2br(e($contactPage['content'] ?: 'Call, email, or visit us to discuss appointments, admissions, and support services.')); ?></p>
                <ul class="list-unstyled text-muted">
                    <li><strong>Phone:</strong> <?= e(get_setting('contact_phone', '+00 000 0000')); ?></li>
                    <li><strong>Email:</strong> <?= e(get_setting('contact_email', 'info@example.com')); ?></li>
                    <li><strong>Address:</strong> <?= e(get_setting('contact_address', '123 Healing Way, Wellness City')); ?></li>
                </ul>
            </div>
            <div class="col-lg-7">
                <?php if ($messageSent): ?>
                    <div class="alert alert-success">Thank you! Your message has been received.</div>
                <?php endif; ?>
                <div class="card shadow-sm border-0">
                    <div class="card-body">
                        <form method="post" action="/contact_submit.php">
                            <div class="row g-3">
                                <div class="col-md-6">
                                    <label class="form-label">Full Name</label>
                                    <input type="text" name="name" class="form-control" required>
                                </div>
                                <div class="col-md-6">
                                    <label class="form-label">Email</label>
                                    <input type="email" name="email" class="form-control" required>
                                </div>
                                <div class="col-12">
                                    <label class="form-label">Subject</label>
                                    <input type="text" name="subject" class="form-control" required>
                                </div>
                                <div class="col-12">
                                    <label class="form-label">Message</label>
                                    <textarea name="message" rows="4" class="form-control" required></textarea>
                                </div>
                                <div class="col-12">
                                    <button type="submit" class="btn btn-success">Send Message</button>
                                </div>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>
<footer class="py-4">
    <div class="container d-flex flex-column flex-md-row justify-content-between align-items-center gap-3">
        <p class="mb-0">&copy; <?= date('Y'); ?> <?= e($siteName); ?>. All rights reserved.</p>
        <div class="d-flex gap-3">
            <a class="text-white text-decoration-none" href="#news">News</a>
            <a class="text-white text-decoration-none" href="#about">About</a>
            <a class="text-white text-decoration-none" href="#doctors">Doctors</a>
            <a class="text-white text-decoration-none" href="#contact">Contact</a>
        </div>
    </div>
</footer>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
