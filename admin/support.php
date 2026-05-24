<?php
require_once __DIR__ . '/../includes/bootstrap.php';
$adminPage = 'support';
$tab = $_GET['tab'] ?? 'messages';

if ($_SERVER['REQUEST_METHOD'] === 'POST' && verifyCsrf($_POST['csrf_token'] ?? '')) {
    if (isset($_POST['ticket_id'], $_POST['admin_reply'])) {
        $pdo->prepare("UPDATE support_tickets SET admin_reply = ?, status = 'closed' WHERE id = ?")
            ->execute([trim($_POST['admin_reply']), (int)$_POST['ticket_id']]);
        flash('success', 'Ticket replied.');
    }
    if (isset($_POST['faq_question'])) {
        $pdo->prepare('INSERT INTO faqs (question, answer, sort_order) VALUES (?, ?, ?)')
            ->execute([$_POST['faq_question'], $_POST['faq_answer'], (int)($_POST['sort_order'] ?? 0)]);
        flash('success', 'FAQ added.');
    }
    if (isset($_POST['delete_faq'])) {
        $pdo->prepare('DELETE FROM faqs WHERE id = ?')->execute([(int)$_POST['delete_faq']]);
    }
    redirect(APP_URL . '/admin/support.php?tab=' . $tab);
}

$messages = $pdo->query('SELECT * FROM contact_messages ORDER BY created_at DESC LIMIT 50')->fetchAll();
$tickets = $pdo->query("SELECT t.*, u.name, u.email FROM support_tickets t JOIN users u ON t.user_id = u.id ORDER BY t.created_at DESC")->fetchAll();
$faqs = $pdo->query('SELECT * FROM faqs ORDER BY sort_order')->fetchAll();

require __DIR__ . '/includes/header.php';
$adminTitle = 'Support';
?>

<h1 class="h3 mb-4">Support Management</h1>
<ul class="nav nav-tabs mb-4">
  <li class="nav-item"><a class="nav-link <?= $tab === 'messages' ? 'active' : '' ?>" href="?tab=messages">Messages</a></li>
  <li class="nav-item"><a class="nav-link <?= $tab === 'tickets' ? 'active' : '' ?>" href="?tab=tickets">Tickets</a></li>
  <li class="nav-item"><a class="nav-link <?= $tab === 'faq' ? 'active' : '' ?>" href="?tab=faq">FAQ</a></li>
</ul>

<?php if ($tab === 'messages'): ?>
<?php foreach ($messages as $m): ?>
<div class="card shadow-sm mb-3">
  <div class="card-body">
    <div class="d-flex justify-content-between"><strong><?= e($m['subject']) ?></strong><span class="badge bg-<?= $m['status'] === 'new' ? 'primary' : 'secondary' ?>"><?= e($m['status']) ?></span></div>
    <p class="mb-1"><?= e($m['name']) ?> &lt;<?= e($m['email']) ?>&gt;</p>
    <p><?= nl2br(e($m['message'])) ?></p>
    <small class="text-muted"><?= date('M j, Y g:i A', strtotime($m['created_at'])) ?></small>
  </div>
</div>
<?php endforeach; ?>

<?php elseif ($tab === 'tickets'): ?>
<?php foreach ($tickets as $t): ?>
<div class="card shadow-sm mb-3">
  <div class="card-body">
    <strong><?= e($t['subject']) ?></strong> — <?= e($t['name']) ?> (<?= e($t['status']) ?>)
    <p class="mt-2"><?= nl2br(e($t['message'])) ?></p>
    <?php if ($t['admin_reply']): ?><div class="alert alert-info"><?= nl2br(e($t['admin_reply'])) ?></div><?php endif; ?>
    <?php if ($t['status'] !== 'closed'): ?>
    <form method="post" class="mt-2">
      <?= csrfField() ?>
      <input type="hidden" name="ticket_id" value="<?= (int)$t['id'] ?>">
      <textarea name="admin_reply" class="form-control mb-2" rows="3" placeholder="Reply..." required></textarea>
      <button class="btn btn-primary btn-sm">Reply & Close</button>
    </form>
    <?php endif; ?>
  </div>
</div>
<?php endforeach; ?>

<?php else: ?>
<div class="row g-4">
  <div class="col-lg-4">
    <div class="card shadow-sm"><div class="card-body">
      <h5>Add FAQ</h5>
      <form method="post">
        <?= csrfField() ?>
        <input type="text" name="faq_question" class="form-control mb-2" placeholder="Question" required>
        <textarea name="faq_answer" class="form-control mb-2" rows="3" placeholder="Answer" required></textarea>
        <input type="number" name="sort_order" class="form-control mb-2" placeholder="Sort order" value="0">
        <button class="btn btn-primary w-100">Add FAQ</button>
      </form>
    </div></div>
  </div>
  <div class="col-lg-8">
    <?php foreach ($faqs as $f): ?>
    <div class="card shadow-sm mb-2">
      <div class="card-body d-flex justify-content-between">
        <div><strong><?= e($f['question']) ?></strong><p class="mb-0 small"><?= e(mb_substr($f['answer'], 0, 120)) ?>...</p></div>
        <form method="post"><input type="hidden" name="delete_faq" value="<?= (int)$f['id'] ?>"><?= csrfField() ?><button class="btn btn-sm btn-outline-danger">Delete</button></form>
      </div>
    </div>
    <?php endforeach; ?>
  </div>
</div>
<?php endif; ?>

<?php require __DIR__ . '/includes/footer.php'; ?>
