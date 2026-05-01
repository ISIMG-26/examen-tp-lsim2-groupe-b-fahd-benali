const $  = (sel, ctx = document) => ctx.querySelector(sel);
const $$ = (sel, ctx = document) => [...ctx.querySelectorAll(sel)];

/**
 * @param {string} message
 * @param {'success'|'error'|'info'} type
 * @param {number} duration  ms
 */
function showToast(message, type = 'info', duration = 3500) {
  let container = $('#toast');
  if (!container) {
    container = document.createElement('div');
    container.id = 'toast';
    document.body.appendChild(container);
  }
  const icons = { success: '✅', error: '❌', info: 'ℹ️' };
  const item  = document.createElement('div');
  item.className = `toast-item toast-item--${type}`;
  item.innerHTML = `<span>${icons[type]}</span> ${message}`;
  container.appendChild(item);

  setTimeout(() => {
    item.style.opacity = '0';
    item.style.transition = 'opacity .3s ease';
    setTimeout(() => item.remove(), 320);
  }, duration);
}

function formatPrice(price) {
  return '$' + parseFloat(price).toLocaleString('en-US', {
    minimumFractionDigits: 2,
    maximumFractionDigits: 2
  });
}

function stockBadge(qty) {
  const n = parseInt(qty, 10);
  if (n === 0) return `<span class="product-card__stock stock--out">⛔ Out of stock</span>`;
  if (n <= 5)  return `<span class="product-card__stock stock--low">⚠️ Only ${n} left</span>`;
  return `<span class="product-card__stock stock--ok">✅ ${n} in stock</span>`;
}

function catClass(slug) {
  return ['gpu','cpu','ram','storage','motherboard'].includes(slug) ? slug : 'gpu';
}

(function initNav() {
  const toggle = $('#nav-toggle');
  const links  = $('#nav-links');
  if (!toggle || !links) return;

  toggle.addEventListener('click', () => {
    links.classList.toggle('open');
    toggle.setAttribute('aria-expanded', links.classList.contains('open'));
  });

  $$('.nav__link', links).forEach(link => {
    link.addEventListener('click', () => links.classList.remove('open'));
  });
})();


(function initProducts() {
  const grid      = $('#products-grid');
  const searchEl  = $('#search-input');
  const catEl     = $('#cat-filter');
  const sortEl    = $('#sort-filter');
  const countEl   = $('#results-count');

  if (!grid) return;

  let debounceTimer = null;


  function showSkeletons(n = 6) {
    grid.innerHTML = Array(n).fill('<div class="skeleton" aria-hidden="true"></div>').join('');
  }

  function renderCard(p) {
    const slug = (p.category_slug || 'gpu').toLowerCase();
    const card = document.createElement('article');
    card.className = 'product-card';
    card.dataset.id = p.id;
    
    const imgContent = `<div class="product-card__placeholder">${p.category_icon || '🖥️'}</div>`;

    card.innerHTML = `
      <div class="product-card__img-wrap">
        ${imgContent}
        <div class="product-card__badge">
          <span class="tag tag--${catClass(slug)}">${p.category_icon || ''} ${p.category_name || ''}</span>
        </div>
      </div>
      <div class="product-card__body">
        <span class="product-card__brand">${p.brand}</span>
        <h3 class="product-card__name">${p.name}</h3>
        <span class="product-card__price">${formatPrice(p.price)}</span>
        ${stockBadge(p.stock)}
      </div>
      <div class="product-card__footer">
        <button class="btn btn--primary btn--sm js-add-cart" data-id="${p.id}" data-name="${p.name}" data-price="${p.price}" ${parseInt(p.stock) === 0 ? 'disabled' : ''}>
          🛒 Add to Cart
        </button>
        <button class="btn btn--ghost btn--sm js-details" data-id="${p.id}">
          Details
        </button>
      </div>
    `;

    return card;
  }

  async function fetchProducts() {
    const search   = searchEl  ? searchEl.value.trim()  : '';
    const category = catEl     ? catEl.value            : 'all';
    const sort     = sortEl    ? sortEl.value            : 'name_asc';

    const params = new URLSearchParams({ search, category, sort });

    showSkeletons(6);
    if (countEl) countEl.innerHTML = '';

    try {
      const res  = await fetch(`back/products_api.php?${params.toString()}`);
      if (!res.ok) throw new Error(`HTTP ${res.status}`);
      const data = await res.json();

      if (!data.ok) {
        grid.innerHTML = `
          <div class="state-msg">
            <div class="state-msg__icon">⚠️</div>
            <p class="state-msg__title">Could not load products</p>
            <p class="state-msg__text">${data.message}</p>
          </div>`;
        return;
      }

      if (data.products.length === 0) {
        grid.innerHTML = `
          <div class="state-msg">
            <div class="state-msg__icon">🔍</div>
            <p class="state-msg__title">No results found</p>
            <p class="state-msg__text">Try adjusting your search or filters.</p>
          </div>`;
        if (countEl) countEl.innerHTML = '<strong>0</strong> products';
        return;
      }

      grid.innerHTML = '';
      data.products.forEach((p, i) => {
        const card = renderCard(p);
        card.style.animationDelay = `${i * 0.05}s`;
        grid.appendChild(card);
      });

      if (countEl) {
        countEl.innerHTML = `<strong>${data.count}</strong> product${data.count !== 1 ? 's' : ''} found`;
      }

      attachCardListeners();

    } catch (err) {
      console.error('Fetch error:', err);
      grid.innerHTML = `
        <div class="state-msg">
          <div class="state-msg__icon">❌</div>
          <p class="state-msg__title">Connection error</p>
          <p class="state-msg__text">Could not reach the server. Please check your connection.</p>
        </div>`;
    }
  }

  function attachCardListeners() {
    $$('.js-add-cart', grid).forEach(btn => {
      btn.addEventListener('click', () => {
        const { name, price } = btn.dataset;
        addToCart(btn.dataset.id, name, parseFloat(price));
        showToast(`${name} added to cart!`, 'success');
      });
    });

    $$('.js-details', grid).forEach(btn => {
      btn.addEventListener('click', () => {
        showToast('Product detail page — coming soon!', 'info');
      });
    });
  }

  if (searchEl) {
    searchEl.addEventListener('input', () => {
      clearTimeout(debounceTimer);
      debounceTimer = setTimeout(fetchProducts, 350);
    });
  }


  [catEl, sortEl].forEach(el => {
    if (el) el.addEventListener('change', fetchProducts);
  });


  fetchProducts();
})();


const Cart = (() => {
  let items = [];

  function add(id, name, price) {
    const existing = items.find(i => i.id === id);
    if (existing) { existing.qty++; }
    else { items.push({ id, name, price, qty: 1 }); }
    updateBadge();
  }

  function total() { return items.reduce((s, i) => s + i.price * i.qty, 0); }
  function count() { return items.reduce((s, i) => s + i.qty, 0); }

  function updateBadge() {
    const badge = $('#cart-badge');
    if (!badge) return;
    const n = count();
    badge.textContent = n;
    badge.style.display = n > 0 ? 'inline-flex' : 'none';
  }

  return { add, total, count, updateBadge, items: () => items };
})();

function addToCart(id, name, price) { Cart.add(id, name, price); }


(function initAuth() {
  const loginTab    = $('#tab-login');
  const registerTab = $('#tab-register');
  const loginForm   = $('#form-login');
  const regForm     = $('#form-register');

  if (!loginTab) return;  // Not on auth page

  function showTab(which) {
    const isLogin = which === 'login';
    loginTab.classList.toggle('active', isLogin);
    registerTab.classList.toggle('active', !isLogin);
    loginForm.style.display    = isLogin ? 'flex' : 'none';
    regForm.style.display      = isLogin ? 'none' : 'flex';
    clearAlerts();
  }

  loginTab.addEventListener('click',    () => showTab('login'));
  registerTab.addEventListener('click', () => showTab('register'));
  showTab('login');


  function clearAlerts() {
    $$('.alert').forEach(a => a.classList.remove('visible'));
    $$('.field-input').forEach(i => i.classList.remove('error', 'success'));
    $$('.field-error').forEach(e => e.classList.remove('visible'));
  }

  function showAlert(formEl, message, type = 'error') {
    const alert = $(`.alert--${type}`, formEl);
    if (!alert) return;
    alert.textContent = message;
    alert.classList.add('visible');
  }

  function setFieldState(input, isValid, msg = '') {
    input.classList.toggle('error',   !isValid);
    input.classList.toggle('success',  isValid);
    const errEl = input.closest('.field-group')?.querySelector('.field-error');
    if (errEl) {
      errEl.textContent = msg;
      errEl.classList.toggle('visible', !isValid && !!msg);
    }
  }

  function validateEmail(v) { return /^[^\s@]+@[^\s@]+\.[^\s@]+$/.test(v); }
  function validatePwd(v)   { return v.length >= 8; }

  const pwdInput    = $('#reg-password');
  const pwdStrength = $('#pwd-strength');

  if (pwdInput && pwdStrength) {
    pwdInput.addEventListener('input', () => {
      const v = pwdInput.value;
      let score = 0;
      if (v.length >= 8)          score++;
      if (/[A-Z]/.test(v))        score++;
      if (/[0-9]/.test(v))        score++;
      if (/[^A-Za-z0-9]/.test(v)) score++;
      pwdStrength.className = `pwd-strength pwd-strength--${score}`;
    });
  }

  const regEmail   = $('#reg-email');
  const regPwd     = $('#reg-password');
  const regConfirm = $('#reg-confirm');
  const regUser    = $('#reg-username');

  if (regEmail)   regEmail.addEventListener('blur',  () => setFieldState(regEmail, validateEmail(regEmail.value), 'Enter a valid e-mail address.'));
  if (regPwd)     regPwd.addEventListener('input',   () => setFieldState(regPwd, validatePwd(regPwd.value), 'Password must be at least 8 characters.'));
  if (regConfirm) regConfirm.addEventListener('blur', () => setFieldState(regConfirm, regConfirm.value === regPwd?.value, 'Passwords do not match.'));
  if (regUser)    regUser.addEventListener('blur',   () => setFieldState(regUser, regUser.value.trim().length >= 3, 'Username must be at least 3 characters.'));


  async function handleFormSubmit(form, action) {
    clearAlerts();
    const submitBtn = $('button[type=submit]', form);
    const originalText = submitBtn.textContent;
    submitBtn.disabled = true;
    submitBtn.textContent = 'Processing…';

    const formData = new FormData(form);
    formData.append('action', action);

    try {
      const res  = await fetch('back/auth_handler.php', { method: 'POST', body: formData });
      const data = await res.json();

      if (data.ok) {
        showAlert(form, data.message, 'success');
        if (data.redirect) {
          setTimeout(() => { window.location.href = data.redirect; }, 1200);
        }
      } else {
        showAlert(form, data.message, 'error');
      }
    } catch (err) {
      showAlert(form, 'Network error. Please try again.', 'error');
    } finally {
      submitBtn.disabled    = false;
      submitBtn.textContent = originalText;
    }
  }

  if (loginForm) {
    loginForm.addEventListener('submit', async e => {
      e.preventDefault();
      const email = $('#login-email', loginForm);
      const pwd   = $('#login-password', loginForm);
      let valid   = true;

      if (!validateEmail(email?.value)) {
        setFieldState(email, false, 'Enter a valid e-mail address.'); valid = false;
      } else { setFieldState(email, true); }

      if (!pwd?.value) {
        setFieldState(pwd, false, 'Password is required.'); valid = false;
      } else { setFieldState(pwd, true); }

      if (!valid) return;
      await handleFormSubmit(loginForm, 'login');
    });
  }

  if (regForm) {
    regForm.addEventListener('submit', async e => {
      e.preventDefault();
      let valid = true;

      const username = $('#reg-username', regForm);
      const email    = $('#reg-email', regForm);
      const pwd      = $('#reg-password', regForm);
      const confirm  = $('#reg-confirm', regForm);

      if (!username?.value?.trim() || username.value.trim().length < 3) {
        setFieldState(username, false, 'Username must be at least 3 characters.'); valid = false;
      } else { setFieldState(username, true); }

      if (!validateEmail(email?.value)) {
        setFieldState(email, false, 'Enter a valid e-mail address.'); valid = false;
      } else { setFieldState(email, true); }

      if (!validatePwd(pwd?.value)) {
        setFieldState(pwd, false, 'Password must be at least 8 characters.'); valid = false;
      } else { setFieldState(pwd, true); }

      if (confirm?.value !== pwd?.value) {
        setFieldState(confirm, false, 'Passwords do not match.'); valid = false;
      } else if (confirm) { setFieldState(confirm, true); }

      if (!valid) return;
      await handleFormSubmit(regForm, 'register');
    });
  }
})();


(function initHomeFeatured() {
  const featuredGrid = $('#featured-grid');
  if (!featuredGrid) return;

  (async () => {
    try {
      const res  = await fetch('back/products_api.php?sort=newest');
      const data = await res.json();
      if (!data.ok || !data.products.length) return;

      featuredGrid.innerHTML = '';
      data.products.slice(0, 3).forEach((p, i) => {
        const card = document.createElement('article');
        card.className = 'product-card';
        card.style.animationDelay = `${i * 0.1}s`;

        const slug = (p.category_slug || 'gpu').toLowerCase();

        card.innerHTML = `
          <div class="product-card__img-wrap">
            <div class="product-card__placeholder">${p.category_icon || '🖥️'}</div>
            <div class="product-card__badge">
              <span class="tag tag--${catClass(slug)}">${p.category_icon} ${p.category_name}</span>
            </div>
          </div>
          <div class="product-card__body">
            <span class="product-card__brand">${p.brand}</span>
            <h3 class="product-card__name">${p.name}</h3>
            <span class="product-card__price">${formatPrice(p.price)}</span>
            ${stockBadge(p.stock)}
          </div>
          <div class="product-card__footer">
            <a href="products.php" class="btn btn--primary btn--sm">🛒 Shop Now</a>
          </div>
        `;
        featuredGrid.appendChild(card);
      });
    } catch (e) {
      console.warn('Could not load featured products:', e);
    }
  })();
})();

(function initCounters() {
  $$('[data-count]').forEach(el => {
    const target   = parseInt(el.dataset.count, 10);
    const duration = 1800;
    const start    = performance.now();

    function step(now) {
      const elapsed  = now - start;
      const progress = Math.min(elapsed / duration, 1);
      const eased    = 1 - Math.pow(1 - progress, 3);
      el.textContent = Math.floor(eased * target).toLocaleString() + (el.dataset.suffix || '');
      if (progress < 1) requestAnimationFrame(step);
    }

    const observer = new IntersectionObserver(entries => {
      if (entries[0].isIntersecting) {
        requestAnimationFrame(step);
        observer.disconnect();
      }
    });
    observer.observe(el);
  });
})();
