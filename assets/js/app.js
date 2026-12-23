(() => {
  const PRODUCTS = window.SHOPLIFE_PRODUCTS || [];
  const CART_KEY = 'shoplife_cart_v1';
  const WISHLIST_KEY = 'shoplife_wishlist_v1';

  const formatRupiah = (n) => 'Rp' + Number(n || 0).toLocaleString('id-ID');

  const getCart = () => JSON.parse(localStorage.getItem(CART_KEY) || '[]');
  const saveCart = (cart) => localStorage.setItem(CART_KEY, JSON.stringify(cart));

  const getWishlist = () => JSON.parse(localStorage.getItem(WISHLIST_KEY) || '[]').map(Number);
  const saveWishlist = (list) => localStorage.setItem(WISHLIST_KEY, JSON.stringify(list));

  // Toast Notification
  const showToast = (message, type = 'success') => {
    const container = document.getElementById('toastContainer');
    if (!container) return;
    const toast = document.createElement('div');
    toast.className = `toast ${type}`;
    const iconName = type === 'success' ? 'check-circle-2' : 'info';
    toast.innerHTML = `<span class="toast-icon"><i data-lucide="${iconName}" width="18" height="18"></i></span><span>${message}</span>`;
    container.appendChild(toast);
    if (window.lucide) lucide.createIcons({ nodes: [toast] });
    setTimeout(() => {
      toast.style.opacity = '0';
      toast.style.transform = 'translateY(8px)';
      toast.style.transition = 'all 0.25s ease';
      setTimeout(() => toast.remove(), 260);
    }, 2600);
  };

  // Update Badges & Wishlist States
  const syncUIState = () => {
    const cart = getCart();
    const wishlist = getWishlist();
    const totalQty = cart.reduce((sum, item) => sum + item.qty, 0);

    const cartBadge = document.getElementById('cartCount');
    const wishBadge = document.getElementById('wishlistCount');
    if (cartBadge) cartBadge.textContent = totalQty;
    if (wishBadge) {
      wishBadge.textContent = wishlist.length;
      wishBadge.style.display = wishlist.length > 0 ? 'flex' : 'none';
    }

    document.querySelectorAll('[data-wishlist-id]').forEach((btn) => {
      const id = String(btn.dataset.wishlistId);
      btn.classList.toggle('active', wishlist.some((wishlistId) => String(wishlistId) === id));
    });

    renderCartDrawer();
  };

  // Cart Operations
  const addToCart = (productId) => {
    const product = PRODUCTS.find((p) => p.id === Number(productId));
    if (!product) return;

    const cart = getCart();
    const existing = cart.find((item) => item.id === product.id);
    if (existing) {
      if (existing.qty < product.stock) {
        existing.qty += 1;
      } else {
        showToast(`Stok maksimum (${product.stock}) tercapai`, 'info');
        return;
      }
    } else {
      cart.push({
        id: product.id,
        sku: product.sku,
        name: product.name,
        price: product.price,
        image: product.image,
        qty: 1
      });
    }

    saveCart(cart);
    syncUIState();

    const cartBtn = document.getElementById('openCartBtn');
    if (cartBtn) {
      cartBtn.classList.remove('cart-bounce');
      void cartBtn.offsetWidth;
      cartBtn.classList.add('cart-bounce');
    }
    showToast(`${product.name} ditambahkan ke keranjang`);
  };

  const updateCartQty = (productId, delta) => {
    let cart = getCart();
    const item = cart.find((i) => i.id === Number(productId));
    if (!item) return;
    item.qty += delta;
    if (item.qty <= 0) {
      cart = cart.filter((i) => i.id !== Number(productId));
    }
    saveCart(cart);
    syncUIState();
  };

  const renderCartDrawer = () => {
    const container = document.getElementById('cartItemsContainer');
    const subtotalEl = document.getElementById('cartSubtotal');
    const subtitleEl = document.getElementById('cartSubtitle');
    if (!container) return;

    const cart = getCart();
    const totalQty = cart.reduce((s, i) => s + i.qty, 0);
    const subtotal = cart.reduce((s, i) => s + i.price * i.qty, 0);

    if (subtitleEl) subtitleEl.textContent = `${totalQty} item dipilih`;
    if (subtotalEl) subtotalEl.textContent = formatRupiah(subtotal);

    if (cart.length === 0) {
      container.innerHTML = `
        <div class="cart-empty">
          <i data-lucide="shopping-bag" width="42" height="42" style="margin:0 auto 12px;opacity:0.35;"></i>
          <p style="font-weight:600;color:var(--secondary);margin-bottom:6px;">Keranjang masih kosong</p>
          <p style="font-size:0.84rem;">Yuk tambahkan koleksi fashion favoritmu sekarang.</p>
        </div>`;
      if (window.lucide) lucide.createIcons({ nodes: [container] });
      return;
    }

    container.innerHTML = cart.map((item) => `
      <div class="cart-item">
        <img src="${item.image}" alt="${item.name}">
        <div class="cart-item-details">
          <div class="cart-item-title">${item.name}</div>
          <div class="cart-item-sku">SKU: ${item.sku}</div>
          <div class="cart-qty-row">
            <strong style="color:var(--primary);font-size:0.9rem;">${formatRupiah(item.price * item.qty)}</strong>
            <div class="qty-control">
              <button type="button" data-cart-dec="${item.id}">-</button>
              <span>${item.qty}</span>
              <button type="button" data-cart-inc="${item.id}">+</button>
            </div>
          </div>
        </div>
      </div>
    `).join('');
  };

  // Toggle Wishlist
  const toggleWishlist = (productId) => {
    const id = Number(productId);
    const product = PRODUCTS.find((p) => p.id === id);
    let wishlist = getWishlist();

    if (wishlist.includes(id)) {
      wishlist = wishlist.filter((w) => w !== id);
      showToast(`${product ? product.name : 'Produk'} dihapus dari wishlist`, 'info');
    } else {
      wishlist.push(id);
      showToast(`${product ? product.name : 'Produk'} disimpan ke wishlist`);
    }
    saveWishlist(wishlist);
    syncUIState();
  };

  // Global Delegated Click Events
  document.addEventListener('click', (e) => {
    const addBtn = e.target.closest('[data-add-cart]');
    if (addBtn) {
      addToCart(addBtn.dataset.addCart);
      return;
    }

    const wishBtn = e.target.closest('[data-wishlist-id]');
    if (wishBtn) {
      toggleWishlist(wishBtn.dataset.wishlistId);
      return;
    }

    const decBtn = e.target.closest('[data-cart-dec]');
    if (decBtn) {
      updateCartQty(decBtn.dataset.cartDec, -1);
      return;
    }

    const incBtn = e.target.closest('[data-cart-inc]');
    if (incBtn) {
      updateCartQty(incBtn.dataset.cartInc, 1);
      return;
    }
  });

  // Cart Drawer Open / Close
  const cartDrawer = document.getElementById('cartDrawer');
  const cartOverlay = document.getElementById('cartOverlay');
  const toggleCart = (open) => {
    cartDrawer?.classList.toggle('open', open);
    cartOverlay?.classList.toggle('open', open);
  };
  document.getElementById('openCartBtn')?.addEventListener('click', () => toggleCart(true));
  document.getElementById('closeCartBtn')?.addEventListener('click', () => toggleCart(false));
  cartOverlay?.addEventListener('click', () => toggleCart(false));

  // Mobile Menu Drawer
  const mobileDrawer = document.getElementById('mobileMenuDrawer');
  const mobileOverlay = document.getElementById('mobileMenuOverlay');
  const toggleMobileMenu = (open) => {
    mobileDrawer?.classList.toggle('open', open);
    mobileOverlay?.classList.toggle('open', open);
  };
  document.getElementById('openMobileMenu')?.addEventListener('click', () => toggleMobileMenu(true));
  document.getElementById('closeMobileMenu')?.addEventListener('click', () => toggleMobileMenu(false));
  mobileOverlay?.addEventListener('click', () => toggleMobileMenu(false));

  // Announcement Close
  document.getElementById('closeAnnouncement')?.addEventListener('click', () => {
    const bar = document.getElementById('announcementBar');
    if (bar) bar.style.display = 'none';
  });

  // Sticky Navbar Shadow
  const navbar = document.getElementById('mainNavbar');
  window.addEventListener('scroll', () => {
    if (navbar) navbar.classList.toggle('scrolled', window.scrollY > 12);
  }, { passive: true });

  // Live Search Autocomplete (Nama, Kategori, SKU)
  const searchInput = document.getElementById('globalSearchInput');
  const searchDropdown = document.getElementById('searchDropdown');
  if (searchInput && searchDropdown) {
    searchInput.addEventListener('input', (e) => {
      const q = e.target.value.trim().toLowerCase();
      if (!q) {
        searchDropdown.classList.remove('open');
        return;
      }

      const matches = PRODUCTS.filter((p) =>
        p.name.toLowerCase().includes(q) ||
        p.sku.toLowerCase().includes(q) ||
        p.category.toLowerCase().includes(q)
      ).slice(0, 6);

      if (matches.length === 0) {
        searchDropdown.innerHTML = `<div style="padding:14px;text-align:center;font-size:0.84rem;color:var(--text-secondary);">Produk "${q}" tidak ditemukan.</div>`;
      } else {
        searchDropdown.innerHTML = matches.map((p) => `
          <a href="product-detail.php?id=${p.id}" class="search-item">
            <img src="${p.image}" alt="${p.name}">
            <div class="search-item-info">
              <strong>${p.name}</strong>
              <span>${p.category} &bull; SKU: ${p.sku}</span>
            </div>
            <span class="search-item-price">${formatRupiah(p.price)}</span>
          </a>
        `).join('');
      }
      searchDropdown.classList.add('open');
    });

    document.addEventListener('click', (e) => {
      if (!e.target.closest('.nav-search')) {
        searchDropdown.classList.remove('open');
      }
    });
  }

  // Recommendation Tabs & Category Filter on Homepage
  const recGrid = document.getElementById('recommendationGrid');
  let activeCategory = 'all';
  let activeTab = 'all';

  const renderRecommendationGrid = () => {
    if (!recGrid) return;
    let filtered = [...PRODUCTS];

    if (activeCategory !== 'all') {
      filtered = filtered.filter((p) => p.category_id === activeCategory);
    }

    if (activeTab === 'bestseller') {
      filtered.sort((a, b) => b.sold - a.sold);
    } else if (activeTab === 'newest') {
      filtered = filtered.filter((p) => p.is_new).concat(filtered.filter((p) => !p.is_new));
    } else if (activeTab === 'lowest') {
      filtered.sort((a, b) => a.price - b.price);
    } else if (activeTab === 'discount') {
      filtered.sort((a, b) => b.discount - a.discount);
    }

    const wishlist = getWishlist();

    if (filtered.length === 0) {
      recGrid.innerHTML = `<p style="grid-column:1/-1;text-align:center;padding:36px;color:var(--text-secondary);">Belum ada produk di kategori ini.</p>`;
      return;
    }

    recGrid.innerHTML = filtered.slice(0, 8).map((p) => {
      const isWished = wishlist.includes(p.id) ? 'active' : '';
      const stockClass = p.stock <= 15 ? 'stock-low' : '';
      return `
      <article class="product-card" data-product-id="${p.id}">
        <div class="product-thumb">
          <div class="product-badges">
            <span class="badge-discount">-${p.discount}%</span>
          </div>
          <button class="wishlist-btn ${isWished}" type="button" data-wishlist-id="${p.id}" aria-label="Wishlist">
            <i data-lucide="heart" width="17" height="17"></i>
          </button>
          <a href="product-detail.php?id=${p.id}">
            <img src="${p.image}" alt="${p.name}" loading="lazy">
          </a>
        </div>
        <div class="product-body">
          <div class="product-meta-top">
            <span class="product-cat">${p.category}</span>
            <span class="product-rating"><i data-lucide="star" width="13" height="13"></i> ${p.rating.toFixed(1)}</span>
          </div>
          <a href="product-detail.php?id=${p.id}" class="product-name">${p.name}</a>
          <div class="product-price-row">
            <span class="price-current">${formatRupiah(p.price)}</span>
            <span class="price-original">${formatRupiah(p.original_price)}</span>
          </div>
          <div class="product-stock-info">
            <span class="${stockClass}">${p.stock} tersisa</span>
            <span>${p.sold} terjual</span>
          </div>
          <button class="add-cart-btn" type="button" data-add-cart="${p.id}" data-sku="${p.sku}">
            <i data-lucide="shopping-bag" width="16" height="16"></i>
            <span>Tambah ke Keranjang</span>
          </button>
        </div>
      </article>`;
    }).join('');

    if (window.lucide) lucide.createIcons({ nodes: [recGrid] });
  };

  document.querySelectorAll('.filter-tab').forEach((tab) => {
    tab.addEventListener('click', () => {
      document.querySelectorAll('.filter-tab').forEach((t) => t.classList.remove('active'));
      tab.classList.add('active');
      activeTab = tab.dataset.tab;
      renderRecommendationGrid();
    });
  });

  document.querySelectorAll('.category-card').forEach((card) => {
    card.addEventListener('click', () => {
      document.querySelectorAll('.category-card').forEach((c) => c.classList.remove('active'));
      card.classList.add('active');
      activeCategory = card.dataset.category;
      renderRecommendationGrid();
      document.getElementById('rekomendasi')?.scrollIntoView({ behavior: 'smooth', block: 'start' });
    });
  });

  // Countdown Timer (Flash Sale & Announcement)
  let remainingSeconds = (3 * 3600) + (45 * 60) + 18;
  const updateCountdowns = () => {
    if (remainingSeconds <= 0) remainingSeconds = 4 * 3600;
    const h = String(Math.floor(remainingSeconds / 3600)).padStart(2, '0');
    const m = String(Math.floor((remainingSeconds % 3600) / 60)).padStart(2, '0');
    const s = String(remainingSeconds % 60).padStart(2, '0');

    const hEl = document.getElementById('fsHours');
    const mEl = document.getElementById('fsMinutes');
    const sEl = document.getElementById('fsSeconds');
    const annEl = document.getElementById('announcementTimer');

    if (hEl) hEl.textContent = h;
    if (mEl) mEl.textContent = m;
    if (sEl) sEl.textContent = s;
    if (annEl) annEl.textContent = `${h}:${m}:${s}`;
    remainingSeconds--;
  };
  updateCountdowns();
  setInterval(updateCountdowns, 1000);

  // Init
  syncUIState();
  if (window.lucide) lucide.createIcons();
})();