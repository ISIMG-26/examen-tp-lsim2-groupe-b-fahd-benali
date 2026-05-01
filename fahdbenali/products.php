<?php
session_start();
$isLoggedIn = isset($_SESSION['user_id']);
$username   = htmlspecialchars($_SESSION['username'] ?? '');
$isAdmin    = ($_SESSION['role'] ?? '') === 'admin';

$preCategory = htmlspecialchars($_GET['category'] ?? 'all');
$showAdmin   = $isAdmin && isset($_GET['admin']);
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <meta name="description" content="Browse NexCore's full catalog of GPUs, CPUs, RAM, and more.">
  <title>NexCore | Products</title>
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
      <li><a href="index.php"    class="nav__link">Home</a></li>
      <li><a href="products.php" class="nav__link active">Products</a></li>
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
        <span id="cart-badge" style="display:none;position:absolute;top:-6px;right:-6px;
              background:var(--clr-accent3);color:#fff;font-size:.6rem;font-weight:700;
              width:18px;height:18px;border-radius:50%;align-items:center;justify-content:center;
              font-family:var(--font-mono);">0</span>
      </button>
    </div>
  </nav>
</header>

<main>
  <section class="page-hero" aria-label="Products header">
    <div class="container">
      <p class="page-hero__breadcrumb">Home / <strong>Products</strong></p>
      <h1 class="page-hero__title">
        All <span>Components</span>
      </h1>
    </div>
  </section>

  <?php if ($showAdmin): ?>
  <section aria-label="Admin panel">
    <div class="container" style="margin-top:var(--space-lg);">
      <div class="admin-panel">
        <p class="admin-panel__title">⚙ Admin — Add Product</p>
        <form id="admin-add-form" style="display:grid;grid-template-columns:repeat(auto-fit,minmax(200px,1fr));gap:var(--space-sm);">
          <div class="field-group">
            <label class="field-label" for="a-name">Product Name</label>
            <input class="field-input" id="a-name" name="name" placeholder="RTX 5090" required>
          </div>
          <div class="field-group">
            <label class="field-label" for="a-brand">Brand</label>
            <input class="field-input" id="a-brand" name="brand" placeholder="NVIDIA" required>
          </div>
          <div class="field-group">
            <label class="field-label" for="a-price">Price (USD)</label>
            <input class="field-input" id="a-price" name="price" type="number" step="0.01" placeholder="999.99" required>
          </div>
          <div class="field-group">
            <label class="field-label" for="a-stock">Stock</label>
            <input class="field-input" id="a-stock" name="stock" type="number" placeholder="10" required>
          </div>
          <div class="field-group">
            <label class="field-label" for="a-cat">Category ID</label>
            <input class="field-input" id="a-cat" name="category_id" type="number" placeholder="1=GPU 2=CPU 3=RAM" required>
          </div>
          <div class="field-group" style="grid-column:1/-1;">
            <label class="field-label" for="a-desc">Description</label>
            <input class="field-input" id="a-desc" name="description" placeholder="Short product description…">
          </div>
          <div style="grid-column:1/-1;display:flex;gap:var(--space-sm);">
            <button type="submit" class="btn btn--primary">+ Add Product</button>
            <div class="alert alert--success" id="admin-msg" style="flex:1;margin:0;"></div>
          </div>
        </form>
      </div>
    </div>
  </section>
  <?php endif; ?>

  <section class="products-section" aria-label="Product catalog">
    <div class="container">

      <div class="toolbar" role="search">
        <div class="search-wrapper">
          <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" aria-hidden="true">
            <circle cx="11" cy="11" r="8"/><line x1="21" y1="21" x2="16.65" y2="16.65"/>
          </svg>
          <input
            type="search"
            id="search-input"
            class="search-input"
            placeholder="Search components… (GPU, RTX, Intel…)"
            aria-label="Search products"
            autocomplete="off"
          >
        </div>

        <select id="cat-filter" class="filter-select" aria-label="Filter by category">
          <option value="all"         <?= $preCategory === 'all'         ? 'selected' : '' ?>>All Categories</option>
          <option value="gpu"         <?= $preCategory === 'gpu'         ? 'selected' : '' ?>>🎮 GPUs</option>
          <option value="cpu"         <?= $preCategory === 'cpu'         ? 'selected' : '' ?>>⚡ CPUs</option>
          <option value="ram"         <?= $preCategory === 'ram'         ? 'selected' : '' ?>>💾 RAM</option>
          <option value="storage"     <?= $preCategory === 'storage'     ? 'selected' : '' ?>>💿 Storage</option>
          <option value="motherboard" <?= $preCategory === 'motherboard' ? 'selected' : '' ?>>🔧 Motherboards</option>
        </select>

        <select id="sort-filter" class="filter-select" aria-label="Sort products">
          <option value="name_asc">Name A→Z</option>
          <option value="name_desc">Name Z→A</option>
          <option value="price_asc">Price ↑</option>
          <option value="price_desc">Price ↓</option>
          <option value="newest">Newest First</option>
        </select>
      </div>

      <p class="results-count" id="results-count" aria-live="polite" style="margin-bottom:var(--space-md);"></p>

      <div id="products-grid" role="list" aria-label="Product listing">
        <div class="skeleton" aria-hidden="true"></div>
        <div class="skeleton" aria-hidden="true"></div>
        <div class="skeleton" aria-hidden="true"></div>
        <div class="skeleton" aria-hidden="true"></div>
        <div class="skeleton" aria-hidden="true"></div>
        <div class="skeleton" aria-hidden="true"></div>
      </div>
    </div>
  </section>
</main>

<!-- ══════════════════════════════════════════════════════════
     FOOTER
══════════════════════════════════════════════════════════ -->
<footer class="site-footer" role="contentinfo">
  <div class="container">
    <div class="footer-grid">
      <div>
        <div class="nav__logo" style="margin-bottom:var(--space-sm);">⚡ Nex<span>Core</span></div>
        <p class="footer-brand-desc">Premium PC components. Expert advice. Fast delivery.</p>
      </div>
      <div>
        <p class="footer-heading">Shop</p>
        <ul class="footer-links">
          <li><a href="products.php?category=gpu">GPUs</a></li>
          <li><a href="products.php?category=cpu">CPUs</a></li>
          <li><a href="products.php?category=ram">RAM</a></li>
        </ul>
      </div>
      <div>
        <p class="footer-heading">Account</p>
        <ul class="footer-links">
          <li><a href="auth.php">Login / Register</a></li>
          <li><a href="index.php">Home</a></li>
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

<?php if ($showAdmin): ?>
<script>
document.getElementById('admin-add-form')?.addEventListener('submit', async e => {
  e.preventDefault();
  const form   = e.target;
  const btn    = form.querySelector('[type=submit]');
  const msgEl  = document.getElementById('admin-msg');

  btn.disabled    = true;
  btn.textContent = 'Saving…';

  const body = new FormData(form);
  try {
    const res  = await fetch('back/products_api.php?action=create', { method: 'POST', body });
    const data = await res.json();

    msgEl.textContent = data.message;
    msgEl.className   = `alert alert--${data.ok ? 'success' : 'error'} visible`;

    if (data.ok) {
      form.reset();
      document.getElementById('sort-filter').dispatchEvent(new Event('change'));
    }
  } catch(err) {
    msgEl.textContent = 'Network error.';
    msgEl.className   = 'alert alert--error visible';
  } finally {
    btn.disabled    = false;
    btn.textContent = '+ Add Product';
  }
});
</script>
<?php endif; ?>

<script>
const precat = '<?= $preCategory ?>';
if (precat && precat !== 'all') {
  const sel = document.getElementById('cat-filter');
  if (sel) sel.value = precat;
}
</script>
</body>
</html>
