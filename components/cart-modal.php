<div class="drawer-overlay" id="cartOverlay"></div>
<aside class="cart-drawer" id="cartDrawer" aria-label="Keranjang Belanja">
  <div class="cart-drawer-header">
    <div>
      <h3 style="font-size:1.12rem;">Keranjang Belanja</h3>
      <span style="font-size:0.78rem;color:var(--text-secondary);" id="cartSubtitle">0 item dipilih</span>
    </div>
    <button class="icon-btn" id="closeCartBtn" aria-label="Tutup keranjang">
      <i data-lucide="x" width="20" height="20"></i>
    </button>
  </div>

  <div class="cart-drawer-body" id="cartItemsContainer"></div>

  <div class="cart-drawer-footer">
    <div class="cart-total-row">
      <span style="font-weight:600;color:var(--text-secondary);">Estimasi Subtotal</span>
      <strong id="cartSubtotal">Rp0</strong>
    </div>
    <div style="display:grid;grid-template-columns:1fr 1fr;gap:10px;">
      <a href="cart.php" class="btn btn-soft">Lihat Keranjang</a>
      <a href="checkout.php" class="btn btn-primary">Checkout</a>
    </div>
  </div>
</aside>