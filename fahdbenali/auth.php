<?php
session_start();

if (isset($_SESSION['user_id'])) {
    header('Location: index.php');
    exit;
}

$startTab = isset($_GET['tab']) && $_GET['tab'] === 'register' ? 'register' : 'login';
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>NexCore | Login &amp; Register</title>
  <link rel="stylesheet" href="css/style.css">
  <link rel="icon" href="data:image/svg+xml,<svg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 100 100'><text y='.9em' font-size='90'>⚡</text></svg>">
  <style>
    body { background: var(--clr-bg); background-image: none; }
    .auth-form { display: flex; }
  </style>
</head>
<body>

<div class="auth-page">


  <aside class="auth-visual" aria-hidden="true">
    <div class="auth-visual__icon">⚡</div>
    <div class="auth-visual__logo">Nex<span>Core</span></div>
    <p class="auth-visual__tagline">
      The builder's choice<br>for premium PC components
    </p>

    <svg style="position:absolute;inset:0;width:100%;height:100%;opacity:.06;pointer-events:none;" viewBox="0 0 600 700" fill="none">
      <circle cx="300" cy="350" r="280" stroke="#00e5ff" stroke-width="1"/>
      <circle cx="300" cy="350" r="220" stroke="#7c4dff" stroke-width="1"/>
      <circle cx="300" cy="350" r="160" stroke="#00e5ff" stroke-width="0.5"/>
    </svg>
  </aside>


  <section class="auth-form-side">
    <div class="auth-box">

      <a href="index.php" style="font-family:var(--font-mono);font-size:.75rem;color:var(--clr-muted);
                                  display:inline-flex;align-items:center;gap:6px;margin-bottom:var(--space-lg);">
        ← Back to Store
      </a>

      <h1 class="auth-box__title">Welcome to NexCore</h1>
      <p class="auth-box__sub">Your gateway to premium PC hardware.</p>
      <div class="auth-tabs" role="tablist">
        <button class="auth-tab" id="tab-login" role="tab" aria-selected="true"  aria-controls="form-login">    Login</button>
        <button class="auth-tab" id="tab-register" role="tab" aria-selected="false" aria-controls="form-register">Register</button>
      </div>
      <form class="auth-form" id="form-login" novalidate aria-label="Login form">
        <div class="alert alert--error"   role="alert"></div>
        <div class="alert alert--success" role="status"></div>

        <div class="field-group">
          <label class="field-label" for="login-email">E-mail Address</label>
          <input class="field-input" type="email" id="login-email" name="email"
                 placeholder="you@example.com" autocomplete="email" required>
          <span class="field-error" role="alert"></span>
        </div>

        <div class="field-group">
          <label class="field-label" for="login-password">Password</label>
          <input class="field-input" type="password" id="login-password" name="password"
                 placeholder="••••••••" autocomplete="current-password" required>
          <span class="field-error" role="alert"></span>
        </div>

        <button type="submit" class="btn btn--primary" style="margin-top:var(--space-xs);">
          Login →
        </button>

        <p style="font-size:.82rem;color:var(--clr-muted);text-align:center;margin-top:var(--space-sm);">
          No account? <button type="button" class="auth-tab-link" onclick="document.getElementById('tab-register').click()"
            style="background:none;border:none;color:var(--clr-accent);cursor:pointer;font-size:.82rem;">Register here</button>
        </p>
      </form>

      <form class="auth-form" id="form-register" novalidate aria-label="Registration form" style="display:none;">
        <div class="alert alert--error"   role="alert"></div>
        <div class="alert alert--success" role="status"></div>

        <div class="field-group">
          <label class="field-label" for="reg-username">Username</label>
          <input class="field-input" type="text" id="reg-username" name="username"
                 placeholder="cool_builder_99" autocomplete="username" required minlength="3">
          <span class="field-error" role="alert"></span>
        </div>

        <div class="field-group">
          <label class="field-label" for="reg-email">E-mail Address</label>
          <input class="field-input" type="email" id="reg-email" name="email"
                 placeholder="you@example.com" autocomplete="email" required>
          <span class="field-error" role="alert"></span>
        </div>

        <div class="field-group">
          <label class="field-label" for="reg-password">Password</label>
          <input class="field-input" type="password" id="reg-password" name="password"
                 placeholder="Minimum 8 characters" autocomplete="new-password" required minlength="8">
          <span class="field-error" role="alert"></span>
          <div class="pwd-strength" id="pwd-strength" aria-hidden="true">
            <div class="pwd-strength__bar"></div>
          </div>
        </div>

        <div class="field-group">
          <label class="field-label" for="reg-confirm">Confirm Password</label>
          <input class="field-input" type="password" id="reg-confirm" name="confirm"
                 placeholder="Repeat password" autocomplete="new-password" required>
          <span class="field-error" role="alert"></span>
        </div>

        <button type="submit" class="btn btn--primary" style="margin-top:var(--space-xs);">
          Create Account →
        </button>

        <p style="font-size:.82rem;color:var(--clr-muted);text-align:center;margin-top:var(--space-sm);">
          Already a member? <button type="button" onclick="document.getElementById('tab-login').click()"
            style="background:none;border:none;color:var(--clr-accent);cursor:pointer;font-size:.82rem;">Login here</button>
        </p>
      </form>

    </div>
  </section>
</div>

<div id="toast"></div>
<script src="js/script.js"></script>
<script>
  if (window.location.hash === '#register' || '<?= $startTab ?>' === 'register') {
    document.addEventListener('DOMContentLoaded', () => {
      document.getElementById('tab-register')?.click();
    });
  }
</script>
</body>
</html>
