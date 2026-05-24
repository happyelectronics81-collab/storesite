<?php
require_once __DIR__ . '/includes/bootstrap.php';

$pageTitle = pageTitle('Contact');
$currentPage = 'home';

if ($_SERVER['REQUEST_METHOD'] === 'POST' && verifyCsrf($_POST['csrf_token'] ?? '')) {
    $name = trim($_POST['name'] ?? '');
    $email = trim($_POST['email'] ?? '');
    $subject = trim($_POST['subject'] ?? '');
    $message = trim($_POST['message'] ?? '');
    if ($name && filter_var($email, FILTER_VALIDATE_EMAIL) && $subject && $message) {
        $pdo->prepare('INSERT INTO contact_messages (user_id, name, email, subject, message) VALUES (?, ?, ?, ?, ?)')
            ->execute([currentUserId(), $name, $email, $subject, $message]);
        flash('success', 'Message sent! We will get back to you soon.');
        redirect(APP_URL . '/contact.php');
    }
    flash('danger', 'Please fill all fields correctly.');
}

$user = currentUser();
require __DIR__ . '/includes/header.php';
?>

<div class="container page-content-mobile py-4 py-lg-5">
  <h1 class="h3 fw-bold mb-4">Contact Us</h1>
  <div class="row g-4">
    <div class="col-lg-6">
      <div class="card shadow-sm">
        <div class="card-body p-4">
          <form method="post">
            <?= csrfField() ?>
            <div data-mdb-input-init class="form-outline mb-3">
              <input type="text" name="name" class="form-control" required value="<?= e($user['name'] ?? $_POST['name'] ?? '') ?>">
              <label class="form-label">Name</label>
            </div>
            <div data-mdb-input-init class="form-outline mb-3">
              <input type="email" name="email" class="form-control" required value="<?= e($user['email'] ?? $_POST['email'] ?? '') ?>">
              <label class="form-label">Email</label>
            </div>
            <div data-mdb-input-init class="form-outline mb-3">
              <input type="text" name="subject" class="form-control" required>
              <label class="form-label">Subject</label>
            </div>
            <div class="form-outline mb-3">
              <textarea name="message" class="form-control" rows="5" required></textarea>
              <label class="form-label">Message</label>
            </div>
            <button type="submit" class="btn btn-primary btn-touch w-100">Send Message</button>
          </form>
        </div>
      </div>
    </div>
    <div class="col-lg-6">
      <div class="card bg-primary text-white h-100">
        <div class="card-body p-4">
          <h5><i class="fas fa-headset me-2"></i>Support</h5>
          <p class="mb-0">Have questions about your order or downloads? We're here to help.</p>
          <?php if (currentUser()): ?>
          <hr class="border-light">
          <p>Logged in users can also open a support ticket from their dashboard.</p>
          <a href="<?= APP_URL ?>/ticket.php" class="btn btn-light btn-sm">Open Ticket</a>
          <?php endif; ?>
        </div>
      </div>
    </div>
  </div>
</div>

<?php require __DIR__ . '/includes/footer.php'; ?>
