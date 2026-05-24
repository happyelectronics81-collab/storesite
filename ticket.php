<?php
require_once __DIR__ . '/includes/bootstrap.php';
requireLogin();

$pageTitle = pageTitle('Support Ticket');
$currentPage = 'profile';

if ($_SERVER['REQUEST_METHOD'] === 'POST' && verifyCsrf($_POST['csrf_token'] ?? '')) {
    $subject = trim($_POST['subject'] ?? '');
    $message = trim($_POST['message'] ?? '');
    if ($subject && $message) {
        $pdo->prepare('INSERT INTO support_tickets (user_id, subject, message) VALUES (?, ?, ?)')
            ->execute([currentUserId(), $subject, $message]);
        flash('success', 'Ticket submitted successfully.');
        redirect(APP_URL . '/ticket.php');
    }
}

$tickets = $pdo->prepare('SELECT * FROM support_tickets WHERE user_id = ? ORDER BY created_at DESC');
$tickets->execute([currentUserId()]);
$tickets = $tickets->fetchAll();

require __DIR__ . '/includes/header.php';
?>

<div class="container page-content-mobile py-4">
  <h1 class="h3 fw-bold mb-4">Support Tickets</h1>
  <div class="row g-4">
    <div class="col-lg-5">
      <div class="card shadow-sm">
        <div class="card-body">
          <h5>New Ticket</h5>
          <form method="post">
            <?= csrfField() ?>
            <div class="form-outline mb-3">
              <input type="text" name="subject" class="form-control" required>
              <label class="form-label">Subject</label>
            </div>
            <textarea name="message" class="form-control mb-3" rows="4" required></textarea>
            <button type="submit" class="btn btn-primary btn-touch w-100">Submit</button>
          </form>
        </div>
      </div>
    </div>
    <div class="col-lg-7">
      <?php foreach ($tickets as $t): ?>
      <div class="card shadow-sm mb-3">
        <div class="card-body">
          <div class="d-flex justify-content-between">
            <strong><?= e($t['subject']) ?></strong>
            <span class="badge bg-<?= $t['status'] === 'closed' ? 'secondary' : 'primary' ?>"><?= e($t['status']) ?></span>
          </div>
          <p class="mt-2 mb-1"><?= nl2br(e($t['message'])) ?></p>
          <?php if ($t['admin_reply']): ?>
          <div class="alert alert-info mt-2 mb-0"><strong>Reply:</strong> <?= nl2br(e($t['admin_reply'])) ?></div>
          <?php endif; ?>
          <small class="text-muted"><?= date('M j, Y', strtotime($t['created_at'])) ?></small>
        </div>
      </div>
      <?php endforeach; ?>
      <?php if (empty($tickets)): ?>
      <p class="text-muted">No tickets yet.</p>
      <?php endif; ?>
    </div>
  </div>
</div>

<?php require __DIR__ . '/includes/footer.php'; ?>
