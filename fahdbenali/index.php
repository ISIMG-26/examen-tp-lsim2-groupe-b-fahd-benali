<?php
session_start();
$isLoggedIn = isset($_SESSION['user_id']);
$username   = htmlspecialchars($_SESSION['username'] ?? '');
$isAdmin    = ($_SESSION['role'] ?? '') === 'admin';
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <meta name="description" content="NexCore — Premium PC components. GPUs, CPUs, RAM and more.">
  <title>NexCore</title>
  <link rel="stylesheet" href="css/style.css">
  <link rel="icon" href="data:image/svg+xml,<svg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 100 100'><text y='.9em' font-size='90'>⚡</text></svg>">
</head>
<body>

<header class="site-header" role="banner">
  <nav class="nav container" aria-label="Main navigation">

    <a href="index.php" class="nav__logo">
      <svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" aria-hidden="true">
        <polygon points="13 2 3 14 12 14 11 22 21 10 12 10 13 2"/>
      </svg>
      Nex<span>Core</span>
    </a>

    <button class="nav__toggle" id="nav-toggle" aria-label="Toggle navigation" aria-expanded="false">
      <span></span><span></span><span></span>
    </button>

    <ul class="nav__links" id="nav-links" role="list">
      <li><a href="index.php" class="nav__link active">Home</a></li>
      <li><a href="products.php" class="nav__link">Products</a></li>
      <li><a href="products.php?category=gpu" class="nav__link">GPUs</a></li>
      <li><a href="products.php?category=cpu" class="nav__link">CPUs</a></li>
      <li><a href="products.php?category=ram" class="nav__link">RAM</a></li>
    </ul>

    <div class="nav__actions">
      <?php if ($isLoggedIn): ?>
        <span class="nav__user">👤 <strong><?= $username ?></strong></span>
        <?php if ($isAdmin): ?>
          <a href="products.php?admin=1" class="btn btn--ghost btn--sm">⚙ Admin</a>
        <?php endif; ?>
        <form method="post" action="back/auth_handler.php" style="display:inline">
          <input type="hidden" name="action" value="logout">
          <button type="submit" class="btn btn--ghost btn--sm">Logout</button>
        </form>
      <?php else: ?>
        <a href="auth.php" class="btn btn--ghost btn--sm">Login</a>
        <a href="auth.php#register" class="btn btn--primary btn--sm">Sign Up</a>
      <?php endif; ?>

      <button class="btn btn--ghost btn--sm" onclick="showToast('Cart — coming soon!','info')" style="position:relative">
        🛒
        <span id="cart-badge" style="display:none; position:absolute; top:-6px; right:-6px;
              background:var(--clr-accent3); color:#fff; font-size:.6rem; font-weight:700;
              width:18px; height:18px; border-radius:50%; align-items:center; justify-content:center;
              font-family:var(--font-mono);">0</span>
      </button>
    </div>
  </nav>
</header>
<main>
  <section class="hero" aria-label="Hero banner">
    <div class="container">
      <div class="hero__content">
        <p class="hero__eyebrow">Next-Generation Components</p>

        <h1 class="hero__title">
          Build Your<br>
          <em>Dream PC</em><br>
          with NexCore
        </h1>

        <p class="hero__desc">
          Handpicked GPUs, CPUs, RAM and more — sourced from the world's leading
          silicon manufacturers. Fast delivery. Expert support. Zero compromises.
        </p>

        <div class="hero__cta">
          <a href="products.php" class="btn btn--primary btn--lg">
            Explore Components →
          </a>
          <a href="auth.php" class="btn btn--ghost btn--lg">
            <?= $isLoggedIn ? 'My Account' : 'Create Account' ?>
          </a>
        </div>

        <div class="hero__stats">
          <div>
            <span class="hero__stat-value" data-count="500" data-suffix="+">0</span>
            <span class="hero__stat-label">Products</span>
          </div>
          <div>
            <span class="hero__stat-value" data-count="12000" data-suffix="+">0</span>
            <span class="hero__stat-label">Happy Builders</span>
          </div>
          <div>
            <span class="hero__stat-value" data-count="99" data-suffix="%">0</span>
            <span class="hero__stat-label">Satisfaction</span>
          </div>
        </div>
      </div>
    </div>

    <svg class="hero__lines" viewBox="0 0 480 480" fill="none" xmlns="http://www.w3.org/2000/svg" aria-hidden="true">
      <circle cx="240" cy="240" r="200" stroke="#00e5ff" stroke-width="1"/>
      <circle cx="240" cy="240" r="160" stroke="#00e5ff" stroke-width="0.5"/>
      <circle cx="240" cy="240" r="120" stroke="#7c4dff" stroke-width="1"/>
      <line x1="40"  y1="240" x2="440" y2="240" stroke="#00e5ff" stroke-width="0.5"/>
      <line x1="240" y1="40"  x2="240" y2="440" stroke="#00e5ff" stroke-width="0.5"/>
      <line x1="97"  y1="97"  x2="383" y2="383" stroke="#7c4dff" stroke-width="0.5"/>
      <line x1="383" y1="97"  x2="97"  y2="383" stroke="#7c4dff" stroke-width="0.5"/>
    </svg>
  </section>

  <section class="features-strip" aria-label="Why NexCore">
    <div class="container">
      <div class="features-grid">
        <div class="feature-item">
          <span class="feature-icon">⚡</span>
          <div>
            <p class="feature-title">Same-Day Dispatch</p>
            <p class="feature-desc">Orders before 3 PM ship the same business day.</p>
          </div>
        </div>
        <div class="feature-item">
          <span class="feature-icon">🛡️</span>
          <div>
            <p class="feature-title">3-Year Warranty</p>
            <p class="feature-desc">All products covered. No questions asked returns.</p>
          </div>
        </div>
        <div class="feature-item">
          <span class="feature-icon">🔧</span>
          <div>
            <p class="feature-title">Expert Support</p>
            <p class="feature-desc">Our engineers help you pick the right parts.</p>
          </div>
        </div>
        <div class="feature-item">
          <span class="feature-icon">💳</span>
          <div>
            <p class="feature-title">Secure Checkout</p>
            <p class="feature-desc">256-bit SSL encryption on every transaction.</p>
          </div>
        </div>
      </div>
    </div>
  </section>

  <section class="products-section" aria-label="Featured products">
    <div class="container">
      <div class="section-header">
        <h2 class="section-title">Latest <span>Arrivals</span></h2>
        <a href="products.php" class="btn btn--ghost btn--sm">View all →</a>
      </div>

      <div id="featured-grid" style="display:grid; grid-template-columns: repeat(auto-fill, minmax(280px,1fr)); gap:var(--space-lg);">
        <div class="skeleton"></div>
        <div class="skeleton"></div>
        <div class="skeleton"></div>
      </div>
    </div>
  </section>

  <section class="products-section" style="padding-top:0" aria-label="Shop by category">
    <div class="container">
      <h2 class="section-title" style="margin-bottom:var(--space-lg)">
        Shop by <span>Category</span>
      </h2>
      <div style="display:grid; grid-template-columns:repeat(auto-fit, minmax(180px,1fr)); gap:var(--space-md);">
        <?php
        $cats = [
          ['slug'=>'gpu',         'icon'=>'🎮', 'label'=>'GPUs'],
          ['slug'=>'cpu',         'icon'=>'⚡', 'label'=>'CPUs'],
          ['slug'=>'ram',         'icon'=>'💾', 'label'=>'RAM'],
          ['slug'=>'storage',     'icon'=>'💿', 'label'=>'Storage'],
          ['slug'=>'motherboard', 'icon'=>'🔧', 'label'=>'Motherboards'],
        ];
        foreach ($cats as $cat): ?>
          <a href="products.php?category=<?= $cat['slug'] ?>"
             style="background:var(--clr-surface);border:1px solid var(--clr-border);
                    border-radius:var(--radius-md);padding:var(--space-lg);
                    display:flex;flex-direction:column;align-items:center;gap:10px;
                    text-align:center;transition:all var(--transition);color:var(--clr-text);"
             onmouseover="this.style.borderColor='var(--clr-accent)';this.style.transform='translateY(-4px)';"
             onmouseout="this.style.borderColor='var(--clr-border)';this.style.transform='';">
            <span style="font-size:2.5rem;"><?= $cat['icon'] ?></span>
            <span style="font-family:var(--font-display);font-size:.8rem;font-weight:700;
                         text-transform:uppercase;letter-spacing:.08em;color:var(--clr-white);">
              <?= $cat['label'] ?>
            </span>
          </a>
        <?php endforeach; ?>
      </div>
    </div>
  </section>
</main>


<footer class="site-footer" role="contentinfo">
  <div class="container">
    <div class="footer-grid">
      <div>
        <div class="nav__logo" style="margin-bottom:var(--space-sm);">
          ⚡ Nex<span>Core</span>
        </div>
        <p class="footer-brand-desc">
          Your trusted source for premium PC components.<br>
          Building excellence, one rig at a time.
        </p>
      </div>
      <div>
        <p class="footer-heading">Shop</p>
        <ul class="footer-links">
          <li><a href="products.php?category=gpu">GPUs</a></li>
          <li><a href="products.php?category=cpu">CPUs</a></li>
          <li><a href="products.php?category=ram">RAM</a></li>
          <li><a href="products.php?category=storage">Storage</a></li>
        </ul>
      </div>
      <div>
        <p class="footer-heading">Account</p>
        <ul class="footer-links">
          <li><a href="auth.php">Login / Register</a></li>
          <li><a href="products.php">Browse All</a></li>
        </ul>
      </div>
    </div>
    <div class="footer-bottom">
      <p>&copy; <?= date('Y') ?> <strong>NexCore</strong>. Université Project — TP Web.</p>
      <p class="text-mono" style="font-size:.72rem;">Native PHP · Native JS · MySQL</p>
    </div>
  </div>
</footer>
<div id="toast"></div>
<script src="js/script.js"></script>
</body>
</html>
