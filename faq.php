<?php
require_once __DIR__ . '/includes/bootstrap.php';

$pageTitle = pageTitle('FAQ');
$currentPage = 'home';
$faqs = $pdo->query('SELECT * FROM faqs WHERE is_active = 1 ORDER BY sort_order')->fetchAll();

require __DIR__ . '/includes/header.php';
?>

<div class="container page-content-mobile py-4 py-lg-5">
  <h1 class="h3 fw-bold text-center mb-5">Frequently Asked Questions</h1>
  <div class="row justify-content-center">
    <div class="col-lg-8">
      <div class="accordion" id="faqPage">
        <?php foreach ($faqs as $i => $f): ?>
        <div class="accordion-item">
          <h2 class="accordion-header">
            <button class="accordion-button <?= $i > 0 ? 'collapsed' : '' ?>" type="button" data-mdb-collapse-init data-mdb-target="#faqP<?= $i ?>">
              <?= e($f['question']) ?>
            </button>
          </h2>
          <div id="faqP<?= $i ?>" class="accordion-collapse collapse <?= $i === 0 ? 'show' : '' ?>">
            <div class="accordion-body"><?= nl2br(e($f['answer'])) ?></div>
          </div>
        </div>
        <?php endforeach; ?>
      </div>
    </div>
  </div>
</div>

<?php require __DIR__ . '/includes/footer.php'; ?>
