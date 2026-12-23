(() => {
  const CART_KEY = 'shoplife_cart_v1';
  const VOUCHER_KEY = 'shoplife_voucher_v1';
  const PROMOS = window.SHOPLIFE_PROMOTIONS || [];
  const fmt = (n) => 'Rp' + Number(n || 0).toLocaleString('id-ID');

  const getCart = () => JSON.parse(localStorage.getItem(CART_KEY) || '[]');
  const saveCart = (c) => localStorage.setItem(CART_KEY, JSON.stringify(c));

  const listEl = document.getElementById('cartPageList');
  const countEl = document.getElementById('cartPageCount');
  const sumSubtotal = document.getElementById('sumSubtotal');
  const sumDiscount = document.getElementById('sumDiscount');
  const sumShipping = document.getElementById('sumShipping');
  const sumTotal = document.getElementById('sumTotal');
  const voucherInput = document.getElementById('voucherInput');
  const voucherMsg = document.getElementById('voucherMsg');
  const checkoutBtn = document.getElementById('proceedCheckoutBtn');

  let activeVoucher = JSON.parse(localStorage.getItem(VOUCHER_KEY) || 'null');
  if (activeVoucher && voucherInput) voucherInput.value = activeVoucher.code;

  const calculateTotals = (cart) => {
    const subtotal = cart.reduce((s, i) => s + i.price * i.qty, 0);
    let shipping = subtotal === 0 ? 0 : (subtotal >= 250000 ? 0 : 20000);
    let discount = 0;

    if (activeVoucher && subtotal >= activeVoucher.min_spend) {
      if (activeVoucher.type === 'percent') {
        discount = Math.round(subtotal * (activeVoucher.value / 100));
        if (activeVoucher.code === 'STYLE25') discount = Math.min(discount, 100000);
      } else if (activeVoucher.type === 'shipping') {
        shipping = 0;
      }
    }

    const total = Math.max(0, subtotal - discount + shipping);
    return { subtotal, discount, shipping, total };
  };

  const renderCartPage = () => {
    const cart = getCart();
    const totalItems = cart.reduce((s, i) => s + i.qty, 0);
    if (countEl) countEl.textContent = totalItems;

    const badge = document.getElementById('cartCount');
    if (badge) badge.textContent = totalItems;

    if (cart.length === 0) {
      listEl.innerHTML = `
        <div style="text-align:center;padding:48px 16px;">
          <i data-lucide="shopping-cart" width="46" height="46" style="margin:0 auto 12px;color:var(--text-secondary);opacity:0.4;"></i>
          <h3 style="margin-bottom:6px;">Keranjang Belanjamu Kosong</h3>
          <p class="section-subtitle" style="margin-bottom:20px;">Temukan koleksi fashion dan lifestyle favoritmu sekarang.</p>
          <a href="index.php" class="btn btn-primary">Mulai Belanja</a>
        </div>`;
      if (checkoutBtn) checkoutBtn.style.pointerEvents = 'none';
      if (checkoutBtn) checkoutBtn.style.opacity = '0.5';
    } else {
      if (checkoutBtn) checkoutBtn.style.pointerEvents = 'auto';
      if (checkoutBtn) checkoutBtn.style.opacity = '1';

      listEl.innerHTML = cart.map((item) => `
        <div style="display:flex;gap:16px;padding:16px 0;border-bottom:1px solid var(--border);align-items:center;flex-wrap:wrap;">
          <img src="${item.image}" alt="${item.name}" style="width:84px;height:90px;border-radius:14px;object-fit:cover;background:var(--neutral-accent-light);">
          <div style="flex:1;min-width:180px;">
            <div style="font-family:var(--font-heading);font-weight:700;color:var(--secondary);margin-bottom:4px;">${item.name}</div>
            <div style="font-size:0.78rem;color:var(--text-secondary);margin-bottom:8px;">SKU: ${item.sku} &bull; Harga satuan: ${fmt(item.price)}</div>
            <strong style="color:var(--primary);font-size:1rem;">${fmt(item.price * item.qty)}</strong>
          </div>
          <div style="display:flex;align-items:center;gap:12px;">
            <div class="qty-control">
              <button type="button" data-page-dec="${item.id}">-</button>
              <span>${item.qty}</span>
              <button type="button" data-page-inc="${item.id}">+</button>
            </div>
            <button type="button" class="icon-btn" data-page-remove="${item.id}" aria-label="Hapus item" style="color:var(--danger);">
              <i data-lucide="trash-2" width="18" height="18"></i>
            </button>
          </div>
        </div>
      `).join('');
    }

    const { subtotal, discount, shipping, total } = calculateTotals(cart);
    sumSubtotal.textContent = fmt(subtotal);
    sumDiscount.textContent = '-' + fmt(discount);
    sumShipping.textContent = shipping === 0 && subtotal > 0 ? 'GRATIS' : fmt(shipping);
    sumTotal.textContent = fmt(total);

    if (window.lucide) lucide.createIcons({ nodes: [listEl] });
  };

  listEl?.addEventListener('click', (e) => {
    const dec = e.target.closest('[data-page-dec]');
    const inc = e.target.closest('[data-page-inc]');
    const rem = e.target.closest('[data-page-remove]');
    let cart = getCart();

    if (dec) {
      const item = cart.find((i) => i.id === Number(dec.dataset.pageDec));
      if (item) item.qty -= 1;
      cart = cart.filter((i) => i.qty > 0);
    } else if (inc) {
      const item = cart.find((i) => i.id === Number(inc.dataset.pageInc));
      if (item) item.qty += 1;
    } else if (rem) {
      cart = cart.filter((i) => i.id !== Number(rem.dataset.pageRemove));
    } else {
      return;
    }

    saveCart(cart);
    renderCartPage();
  });

  document.getElementById('clearCartBtn')?.addEventListener('click', () => {
    saveCart([]);
    localStorage.removeItem(VOUCHER_KEY);
    activeVoucher = null;
    renderCartPage();
  });

  const applyVoucherCode = (codeRaw) => {
    const code = codeRaw.trim().toUpperCase();
    const found = PROMOS.find((p) => p.code === code);
    const cart = getCart();
    const subtotal = cart.reduce((s, i) => s + i.price * i.qty, 0);

    voucherMsg.style.display = 'block';
    if (!found) {
      activeVoucher = null;
      localStorage.removeItem(VOUCHER_KEY);
      voucherMsg.style.color = 'var(--danger)';
      voucherMsg.textContent = 'Kode voucher tidak ditemukan.';
    } else if (subtotal < found.min_spend) {
      activeVoucher = null;
      voucherMsg.style.color = 'var(--warning)';
      voucherMsg.textContent = `Minimal belanja ${fmt(found.min_spend)} untuk kode ${found.code}.`;
    } else {
      activeVoucher = found;
      localStorage.setItem(VOUCHER_KEY, JSON.stringify(found));
      voucherMsg.style.color = 'var(--success)';
      voucherMsg.textContent = `Voucher ${found.code} berhasil diterapkan!`;
    }
    renderCartPage();
  };

  document.getElementById('applyVoucherBtn')?.addEventListener('click', () => {
    applyVoucherCode(voucherInput.value);
  });

  document.querySelectorAll('.voucher-chip').forEach((chip) => {
    chip.addEventListener('click', () => {
      voucherInput.value = chip.dataset.code;
      applyVoucherCode(chip.dataset.code);
    });
  });

  renderCartPage();
})();