<?php
/**
 * Public landing page for Kaia Gowns.
 * Visitors may browse gowns without logging in. Authentication is only required
 * when they continue to rent, purchase, or book a fitting.
 */
declare(strict_types=1);

require_once __DIR__ . '/includes/config.php';
require_once __DIR__ . '/includes/db.php';
require_once __DIR__ . '/includes/functions.php';

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

$db = get_db();

$categories = $db->query(
    'SELECT c.id, c.name, COUNT(i.id) AS item_count
     FROM categories c
     LEFT JOIN items i ON i.category_id = c.id AND i.status != "retired"
     GROUP BY c.id, c.name
     ORDER BY c.name
     LIMIT 8'
)->fetchAll();

$featuredStmt = $db->query(
    'SELECT i.id, i.name, i.size, i.stock, i.rental_price, i.sale_price,
            i.status, i.image, i.description, c.name AS category
     FROM items i
     LEFT JOIN categories c ON c.id = i.category_id
     WHERE i.status != "retired"
     ORDER BY i.created_at DESC, i.name ASC
     LIMIT 8'
);
$featuredItems = $featuredStmt->fetchAll();

$isCustomerLoggedIn = !empty($_SESSION['user_id']) && ($_SESSION['role'] ?? '') === 'customer';
$customerActionUrl = $isCustomerLoggedIn
    ? APP_URL . '/customer/catalog/index.php'
    : APP_URL . '/login.php';
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= e(APP_NAME) ?> — Rental and Sales Management System</title>
    <link rel="stylesheet" href="<?= e(APP_URL) ?>/assets/css/base.css">
    <link rel="stylesheet" href="<?= e(APP_URL) ?>/assets/css/landing.css">
</head>
<body class="landing-page">
    <?php if (isset($_GET['logout']) && $_GET['logout'] === 'success'): ?>
        <script>
            alert('You have been logged out successfully.');
        </script>
    <?php endif; ?>
    <header class="site-header" id="top">
        <a class="brand" href="#top" aria-label="Kaia Gowns home">
            <span class="brand__mark">K</span>
            <span class="brand__text">KAIA GOWNS</span>
        </a>

        <button class="nav-toggle" type="button" aria-label="Open navigation" aria-expanded="false">
            <span></span><span></span><span></span>
        </button>

        <nav class="main-nav" aria-label="Main navigation">
            <a href="#borrow">Borrow</a>
            <a href="#purchase">Purchase</a>
            <a href="#how-it-works">How It Works</a>
            <a href="#faq">FAQ</a>
            <a href="#fitting">Book a Fitting</a>
            <a href="#our-story">Our Story</a>
        </nav>

        <div class="header-actions">
            <?php if ($isCustomerLoggedIn): ?>
                <a class="btn-link" href="<?= e(APP_URL) ?>/customer/index.php">My Dashboard</a>
            <?php else: ?>
                <a class="btn-link" href="<?= e(APP_URL) ?>/login.php">Login</a>
                <a class="btn btn--primary btn--small" href="<?= e(APP_URL) ?>/register.php">Register</a>
            <?php endif; ?>
        </div>
    </header>

    <main>
        <section class="hero" aria-labelledby="hero-title">
            <div class="hero__content">
                <p class="eyebrow">Flores de Mayo Collection</p>
                <h1 id="hero-title">Elegance for every celebration.</h1>
                <p class="hero__lead">
                    Browse Kaia Gowns online, check available pieces, and continue to rent,
                    purchase, or schedule a fitting when you are ready.
                </p>
                <div class="hero__actions">
                    <a class="btn btn--primary" href="#borrow">Browse Gowns</a>
                    <a class="btn btn--outline" href="#how-it-works">How it works</a>
                </div>
            </div>
            <div class="hero__visual" aria-hidden="true">
                <div class="hero-card hero-card--main">
                    <span class="hero-card__label">Rental • Sales • Fitting</span>
                    <strong>KAIA</strong>
                    <small>House of Gowns</small>
                </div>
                <div class="hero-card hero-card--accent">Maroon & Gold</div>
            </div>
        </section>

        <section class="section section--light" id="borrow">
            <div class="section-heading">
                <p class="eyebrow">Borrow</p>
                <h2>Gowns available for rent</h2>
                <p>Customers can browse first without creating an account. Login is required only when submitting a rental request.</p>
            </div>

            <div class="gown-grid">
                <?php foreach ($featuredItems as $item): ?>
                    <?php if ((float)$item['rental_price'] <= 0) continue; ?>
                    <article class="gown-card">
                        <div class="gown-card__image">
                            <img src="<?= $item['image'] ? e(UPLOAD_URL . 'items/' . $item['image']) : e(APP_URL . '/assets/images/no-image.svg') ?>" alt="<?= e($item['name']) ?>" loading="lazy">
                            <?php if ((int)$item['stock'] < 1): ?>
                                <span class="tag tag--muted">Out of stock</span>
                            <?php else: ?>
                                <span class="tag">Available</span>
                            <?php endif; ?>
                        </div>
                        <div class="gown-card__body">
                            <span class="gown-card__category"><?= e($item['category'] ?? 'Gown') ?></span>
                            <h3><?= e($item['name']) ?></h3>
                            <p><?= e($item['size'] ? 'Size: ' . $item['size'] : 'Size details available upon request') ?></p>
                            <strong><?= fmt_money($item['rental_price']) ?> <small>/ rental</small></strong>
                            <a class="card-action" href="<?= e($customerActionUrl) ?>">Rent this gown</a>
                        </div>
                    </article>
                <?php endforeach; ?>
            </div>
        </section>

        <section class="section" id="purchase">
            <div class="section-heading">
                <p class="eyebrow">Purchase</p>
                <h2>Buy selected gowns</h2>
                <p>Sold gowns are recorded as sales transactions and removed from available inventory after processing.</p>
            </div>

            <div class="gown-grid gown-grid--compact">
                <?php foreach ($featuredItems as $item): ?>
                    <?php if ((float)$item['sale_price'] <= 0) continue; ?>
                    <article class="mini-card">
                        <img src="<?= $item['image'] ? e(UPLOAD_URL . 'items/' . $item['image']) : e(APP_URL . '/assets/images/no-image.svg') ?>" alt="<?= e($item['name']) ?>" loading="lazy">
                        <div>
                            <span><?= e($item['category'] ?? 'Gown') ?></span>
                            <h3><?= e($item['name']) ?></h3>
                            <p><?= fmt_money($item['sale_price']) ?></p>
                            <a href="<?= e($customerActionUrl) ?>">Purchase</a>
                        </div>
                    </article>
                <?php endforeach; ?>
            </div>
        </section>

        <section class="section section--maroon" id="how-it-works">
            <div class="section-heading section-heading--center">
                <p class="eyebrow">How It Works</p>
                <h2>Simple customer flow</h2>
            </div>
            <div class="steps">
                <article><span>01</span><h3>Browse first</h3><p>Visitors can view collections and gowns on the landing page without logging in.</p></article>
                <article><span>02</span><h3>Login or register</h3><p>When the customer decides to rent, buy, or book fitting, the system asks for an account.</p></article>
                <article><span>03</span><h3>Submit request</h3><p>The customer submits rental dates, purchase request, or fitting schedule through the customer interface.</p></article>
                <article><span>04</span><h3>Staff process</h3><p>Staff verify and process requests while admin manages inventory, users, and reports.</p></article>
            </div>
        </section>

        <section class="section" id="faq">
            <div class="section-heading">
                <p class="eyebrow">FAQ</p>
                <h2>Frequently asked questions</h2>
            </div>
            <div class="faq-list">
                <details open>
                    <summary>Can I browse gowns without an account?</summary>
                    <p>Yes. Customers can browse the public catalog first. An account is only needed when renting, purchasing, or booking a fitting.</p>
                </details>
                <details>
                    <summary>Can I pay online?</summary>
                    <p>No. Based on the project scope, the system records transactions but does not include online payment integration.</p>
                </details>
                <details>
                    <summary>Who creates staff accounts?</summary>
                    <p>Staff accounts are created and managed by the admin. Staff and admin access are not shown on the public landing page.</p>
                </details>
            </div>
        </section>

        <section class="section section--split" id="fitting">
            <div>
                <p class="eyebrow">Book a Fitting</p>
                <h2>Schedule a fitting before your event</h2>
                <p>Customers may schedule a fitting after logging into their customer account. This helps Kaia Gowns organize fitting appointments and avoid manual scheduling conflicts.</p>
                <a class="btn btn--primary" href="<?= e($isCustomerLoggedIn ? APP_URL . '/customer/fittings/index.php' : APP_URL . '/login.php') ?>">Book a Fitting</a>
            </div>
            <div class="note-card">
                <strong>Reminder</strong>
                <p>Please prepare your preferred date, contact details, and chosen gown before sending a request.</p>
            </div>
        </section>

        <section class="section section--light" id="our-story">
            <div class="story-card">
                <p class="eyebrow">Our Story</p>
                <h2>Kaia House of Gowns</h2>
                <p>
                    Kaia Gowns is a boutique in Banilad, DCCO Village, Dumaguete City,
                    offering gown rentals and sales for weddings, graduations, formal events,
                    and special occasions. This web-based system helps centralize gown browsing,
                    rental requests, sales records, fitting schedules, and inventory tracking.
                </p>
            </div>
        </section>
    </main>

    <footer class="site-footer">
        <p>&copy; <?= date('Y') ?> <?= e(APP_NAME) ?>. Web-Based Rental and Sales Management System.</p>
        <a href="#top">Back to top</a>
    </footer>

    <script src="<?= e(APP_URL) ?>/assets/js/landing.js"></script>
</body>
</html>
