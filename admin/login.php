<?php
require_once __DIR__ . '/../includes/auth.php';
require_once __DIR__ . '/../includes/functions.php';

if (current_admin()) redirect('/admin/dashboard.php');

$errors = [];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!csrf_verify()) {
        $errors[] = 'Session expired, please try again.';
    } else {
        $username = trim($_POST['username'] ?? '');
        $password = $_POST['password'] ?? '';

        $stmt = get_db()->prepare('SELECT * FROM admins WHERE username = ?');
        $stmt->execute([$username]);
        $admin = $stmt->fetch();

        if (!$admin || !password_verify($password, $admin['password_hash'])) {
            $errors[] = 'Invalid credentials.';
        } else {
            login_admin((int)$admin['id']);
            redirect('/admin/dashboard.php');
        }
    }
}

$pageTitle = 'Admin Login';
$navContext = 'guest';
$bodyClass = 'auth-page-body';
require __DIR__ . '/../includes/header.php';
?>
<main class="auth-shell auth-login">
  <section class="auth-brand auth-visual" aria-labelledby="admin-visual-title">
    <img class="auth-visual-image" src="/assets/images/nexora-institutional.jpg" alt="">
    <div class="auth-visual-shade"></div>
    <div class="auth-visual-top">
      <a class="brand-mark nx-logo nx-logo-lg" href="/" aria-label="NexoraCopy home"><svg class="nx-ico" viewBox="0 0 40 40" aria-hidden="true"><defs><linearGradient id="nxg" x1="0" y1="0" x2="1" y2="1"><stop offset="0" stop-color="#f3dca6"/><stop offset=".55" stop-color="#d4af6a"/><stop offset="1" stop-color="#a77f3c"/></linearGradient></defs><rect x="1" y="1" width="38" height="38" rx="11" fill="#0e1729" stroke="url(#nxg)" stroke-opacity=".55"/><path d="M12 29V11l16 18V11" fill="none" stroke="url(#nxg)" stroke-width="3.4" stroke-linecap="round" stroke-linejoin="round"/></svg><span class="nx-word">NexoraCopy</span></a>
      <span class="auth-overline">ADMIN CONSOLE</span>
    </div>
    <div class="auth-visual-copy">
      <span class="auth-kicker"><i></i> OPERATIONS DESK</span>
      <h1 id="admin-visual-title">Full control.<br><em>Built for precision.</em></h1>
      <p>Manage client accounts, deposits, KYC reviews, expert traders, AI bots, and live support from one secure console.</p>
      <div class="auth-proof-row" aria-label="Console capabilities">
        <div><strong>01</strong><span>Account &amp; KYC oversight</span></div>
        <div><strong>02</strong><span>Deposits &amp; settlements</span></div>
        <div><strong>03</strong><span>Live desk &amp; audit log</span></div>
      </div>
    </div>
    <div class="auth-visual-footer"><span>INTERNAL OPERATIONS</span><span>NEXORACOPY.NET</span></div>
  </section>

  <section class="auth-form-side" aria-labelledby="admin-form-title">
    <div class="auth-card">
      <div class="auth-card-meta"><span>ADMIN ACCESS</span><span>CONSOLE</span></div>
      <h2 id="admin-form-title">Admin login<span class="auth-period">.</span></h2>
      <p class="subtitle">Sign in with your administrator credentials.</p>

      <?php foreach ($errors as $err): ?>
        <div class="alert error"><?= e($err) ?></div>
      <?php endforeach; ?>

      <form method="post" novalidate>
        <?= csrf_field() ?>
        <div class="form-group">
          <label for="admin-username">Username</label>
          <input id="admin-username" type="text" name="username" autocomplete="username" autocapitalize="none" spellcheck="false" required>
        </div>
        <div class="form-group">
          <label for="admin-password">Password</label>
          <input id="admin-password" type="password" name="password" autocomplete="current-password" required>
        </div>
        <button class="btn block auth-submit" type="submit">Log in <span aria-hidden="true">&rarr;</span></button>
      </form>
      <div class="auth-footnote"><span class="auth-footnote-dot"></span> Restricted to authorized NexoraCopy administrators.</div>
    </div>
  </section>
</main>
<?php require __DIR__ . '/../includes/footer.php'; ?>