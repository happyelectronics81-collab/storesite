<?php
require_once __DIR__ . '/includes/bootstrap.php';

$pageTitle = pageTitle('Home');
$currentPage = 'home';

$featured = $pdo->query("SELECT p.*, c.name as category_name FROM products p 
    LEFT JOIN categories c ON p.category_id = c.id 
    WHERE p.status = 'active' ORDER BY p.popularity DESC, p.created_at DESC LIMIT 8")->fetchAll();

$testimonials = $pdo->query("SELECT * FROM testimonials WHERE is_active = 1 ORDER BY sort_order LIMIT 6")->fetchAll();
$faqs = $pdo->query("SELECT * FROM faqs WHERE is_active = 1 ORDER BY sort_order LIMIT 5")->fetchAll();
$productCount = (int)$pdo->query("SELECT COUNT(*) FROM products WHERE status='active'")->fetchColumn();

require __DIR__ . '/includes/header.php';
?>

<section class="hero-section">
  <div class="hero-mesh"></div>
  <div class="hero-grid"></div>
  <div class="container hero-content">
    <div class="row align-items-center g-5">
      <div class="col-lg-6 fade-in-up">
        <div class="hero-badge">
          <span class="dot"></span>
          <span>Digital marketplace · Instant delivery</span>
        </div>
        <h1 class="hero-title">
          <?= e(setting('site_tagline', 'Premium Digital Products')) ?>
          <span class="text-gradient"> reimagined.</span>
        </h1>
        <p class="lead mb-4" style="color: var(--ohy-muted); max-width: 480px;">
          Templates, plugins, graphics & courses — curated for creators. Secure checkout, one-click downloads.
        </p>
        <div class="d-flex flex-wrap gap-3 mb-4">
          <a href="<?= APP_URL ?>/products.php" class="btn btn-ohy-primary btn-lg btn-touch">
            <i class="fas fa-wand-magic-sparkles me-2"></i>Explore Products
          </a>
          <a href="<?= APP_URL ?>/register.php" class="btn btn-ohy-ghost btn-lg btn-touch">Create free account</a>
        </div>
        <div class="trust-strip">
          <span><i class="fas fa-shield-halved"></i> Secure payments</span>
          <span><i class="fas fa-bolt"></i> Instant access</span>
          <span><i class="fas fa-headset"></i> 24/7 support</span>
        </div>
        <div class="hero-stats d-none d-md-flex">
          <div class="hero-stat"><strong><?= max($productCount, 4) ?>+</strong><span>Digital products</span></div>
          <div class="hero-stat"><strong>10k+</strong><span>Happy customers</span></div>
          <div class="hero-stat"><strong>4.9</strong><span>Average rating</span></div>
        </div>
      </div>
      <div class="col-lg-6 d-none d-lg-block fade-in-up-delay">
        <div class="hero-visual ps-lg-4">
          <div class="hero-card-float">
            <div class="d-flex align-items-center gap-3 mb-4">
              <div class="brand-icon" style="width:48px;height:48px;border-radius:14px"><i class="fas fa-download"></i></div>
              <div>
                <div class="fw-bold">Your download is ready</div>
                <small class="text-muted">Delivered instantly after purchase</small>
              </div>
            </div>
            <div class="glass-card p-3 mb-3" style="background: var(--ohy-gradient-soft)">
              <div class="d-flex justify-content-between align-items-center">
                <span class="fw-semibold">UI Kit Pro</span>
                <span class="badge rounded-pill" style="background:var(--ohy-gradient);color:#fff">Paid</span>
              </div>
            </div>
            <div class="d-flex gap-2">
              <div class="flex-grow-1 rounded-3" style="height:8px;background:var(--ohy-gradient);opacity:0.8"></div>
              <div class="flex-grow-1 rounded-3" style="height:8px;background:var(--ohy-border)"></div>
              <div class="flex-grow-1 rounded-3" style="height:8px;background:var(--ohy-border)"></div>
            </div>
          </div>
        </div>
      </div>
    </div>
  </div>
</section>

<div class="container page-content-mobile py-5">
  <section class="mb-5 reveal">
    <div class="d-flex flex-wrap justify-content-between align-items-end gap-3 mb-4">
      <div>
        <p class="section-label mb-1">Curated for you</p>
        <h2 class="section-title mb-0">Featured Products</h2>
      </div>
      <a href="<?= APP_URL ?>/products.php" class="btn btn-ohy-ghost d-none d-lg-inline-flex">View all <i class="fas fa-arrow-right ms-2"></i></a>
    </div>

    <?php if (empty($featured)): ?>
    <div class="glass-card p-4 text-center text-muted">No products yet. Admin can add products from the dashboard.</div>
    <?php else: ?>
    <div class="row g-4 d-none d-lg-flex">
      <?php foreach ($featured as $p): ?>
      <div class="col-md-6 col-lg-3">
        <?php include __DIR__ . '/includes/partials/product-card.php'; ?>
      </div>
      <?php endforeach; ?>
    </div>
    <div class="products-scroll-mobile d-lg-none">
      <?php foreach ($featured as $p): ?>
      <?php $mobileCard = true; include __DIR__ . '/includes/partials/product-card.php'; ?>
      <?php endforeach; ?>
    </div>
    <div class="text-center mt-4 d-lg-none">
      <a href="<?= APP_URL ?>/products.php" class="btn btn-ohy-primary btn-touch w-100">View All Products</a>
    </div>
    <?php endif; ?>
  </section>

  <?php if ($testimonials): ?>
  <section class="mb-5 reveal" id="testimonials">
    <div class="text-center mb-5">
      <p class="section-label">Testimonials</p>
      <h2 class="section-title">Loved by creators worldwide</h2>
    </div>
    <div class="row g-4">
      <?php foreach ($testimonials as $t): ?>
      <div class="col-md-4">
        <div class="testimonial-card">
          <div class="testimonial-avatar"><?= strtoupper(substr($t['name'], 0, 1)) ?></div>
          <div class="stars-ohy mb-3">
            <?php for ($i = 0; $i < ($t['rating'] ?? 5); $i++): ?><i class="fas fa-star"></i><?php endfor; ?>
          </div>
          <p class="mb-4" style="font-size:1.05rem;line-height:1.6">"<?= e($t['content']) ?>"</p>
          <div>
            <strong><?= e($t['name']) ?></strong>
            <?php if ($t['role']): ?><div class="small text-muted"><?= e($t['role']) ?></div><?php endif; ?>
          </div>
        </div>
      </div>
      <?php endforeach; ?>
    </div>
  </section>
  <?php endif; ?>

  <?php if ($faqs): ?>
  <section class="mb-5 reveal" id="faq">
    <div class="text-center mb-5">
      <p class="section-label">FAQ</p>
      <h2 class="section-title">Questions? We've got answers</h2>
    </div>
    <div class="row justify-content-center">
      <div class="col-lg-8">
        <div class="accordion accordion-flush" id="faqAccordion">
          <?php foreach ($faqs as $i => $f): ?>
          <div class="accordion-item">
            <h2 class="accordion-header">
              <button class="accordion-button <?= $i > 0 ? 'collapsed' : '' ?>" type="button" data-mdb-collapse-init
                data-mdb-target="#faq<?= $i ?>">
                <?= e($f['question']) ?>
              </button>
            </h2>
            <div id="faq<?= $i ?>" class="accordion-collapse collapse <?= $i === 0 ? 'show' : '' ?>" data-mdb-parent="#faqAccordion">
              <div class="accordion-body text-muted"><?= nl2br(e($f['answer'])) ?></div>
            </div>
          </div>
          <?php endforeach; ?>
        </div>
        <div class="text-center mt-4">
          <a href="<?= APP_URL ?>/faq.php" class="btn btn-ohy-ghost">View all FAQs</a>
        </div>
      </div>
    </div>
  </section>
  <?php endif; ?>
</div>

<?php require __DIR__ . '/includes/footer.php'; ?>
