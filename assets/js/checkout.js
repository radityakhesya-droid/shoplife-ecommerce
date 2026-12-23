(() => {
  const CART_KEY = 'shoplife_cart_v1';
  const VOUCHER_KEY = 'shoplife_voucher_v1';
  const fmt = (n) => 'Rp' + Number(n || 0).toLocaleString('id-ID');

  const cart = JSON.parse(localStorage.getItem(CART_KEY) || '[]');
  const activeVoucher = JSON.parse(localStorage.getItem(VOUCHER_KEY) || 'null');

  const itemsEl = document.getElementById('checkoutItems');
  const coSubtotal = document.getElementById('coSubtotal');
  const coDiscount = document.getElementById('coDiscount');
  const coShipping = document.getElementById('coShipping');
  const coTotal = document.getElementById('coTotal');

  let shippingCost = 15000;

  const updateSummary = () => {
    const subtotal = cart.reduce((s, i) => s + Number(i.price || 0) * Number(i.qty || 1), 0);
    let discount = 0;
    let finalShipping = subtotal === 0 ? 0 : shippingCost;

    if (activeVoucher && subtotal >= activeVoucher.min_spend) {
      if (activeVoucher.type === 'percent') {
        discount = Math.round(subtotal * (activeVoucher.value / 100));
        if (activeVoucher.code === 'STYLE25') discount = Math.min(discount, 100000);
      } else if (activeVoucher.type === 'shipping') {
        finalShipping = 0;
      }
    }

    const total = Math.max(0, subtotal - discount + finalShipping);
    coSubtotal.textContent = fmt(subtotal);
    coDiscount.textContent = '-' + fmt(discount);
    coShipping.textContent = finalShipping === 0 && subtotal > 0 ? 'GRATIS' : fmt(finalShipping);
    coTotal.textContent = fmt(total);
    return { subtotal, discount, finalShipping, total };
  };

  if (cart.length === 0) {
    itemsEl.innerHTML = `
      <div style="padding:20px;text-align:center;background:var(--bg);border-radius:12px;font-size:0.86rem;color:var(--text-secondary);">
        Keranjang kosong. <a href="index.php" style="color:var(--primary);font-weight:600;">Tambahkan produk dulu</a>.
      </div>`;
  } else {
    itemsEl.innerHTML = cart.map((item) => `
      <div style="display:flex;gap:12px;align-items:center;padding:10px 0;border-bottom:1px solid var(--border);">
        <img src="${item.image}" alt="${item.name}" style="width:52px;height:56px;border-radius:10px;object-fit:cover;">
        <div style="flex:1;">
          <div style="font-weight:600;font-size:0.86rem;color:var(--secondary);">${item.name}</div>
          <div style="font-size:0.76rem;color:var(--text-secondary);">${item.qty}x &bull; SKU ${item.sku}</div>
        </div>
        <strong style="font-size:0.86rem;color:var(--secondary);">${fmt(item.price * item.qty)}</strong>
      </div>
    `).join('');
  }

  document.querySelectorAll('#shippingOptions input[type="radio"]').forEach((radio) => {
    radio.addEventListener('change', () => {
      document.querySelectorAll('#shippingOptions .option-card').forEach((c) => c.classList.remove('selected'));
      radio.closest('.option-card').classList.add('selected');
      shippingCost = Number(radio.dataset.cost || 15000);
      updateSummary();
    });
  });

  document.querySelectorAll('#paymentOptions input[type="radio"]').forEach((radio) => {
    radio.addEventListener('change', () => {
      document.querySelectorAll('#paymentOptions .option-card').forEach((c) => c.classList.remove('selected'));
      radio.closest('.option-card').classList.add('selected');
    });
  });

  updateSummary();

  document.getElementById('checkoutForm')?.addEventListener('submit', async (e) => {
    e.preventDefault();
    if (cart.length === 0) {
      alert('Keranjang masih kosong. Tambahkan produk terlebih dahulu.');
      return;
    }

    const name = document.getElementById('coName').value.trim();
    const phone = document.getElementById('coPhone').value.trim();
    const address = document.getElementById('coAddress').value.trim();
    const city = document.getElementById('coCity').value.trim();
    const district = document.getElementById('coDistrict').value.trim();
    const postal = document.getElementById('coPostal').value.trim();
    const note = document.getElementById('coNote').value.trim();

    if (!name || !phone || !address || !city || !district || !postal) {
      alert('Mohon lengkapi seluruh kolom alamat penerima yang bertanda *.');
      return;
    }

    const shippingMethod = document.querySelector('input[name="shipping"]:checked')?.value || 'Reguler';
    const paymentMethod = document.querySelector('input[name="payment"]:checked')?.value || 'Virtual Account';
    const { subtotal, discount, finalShipping, total } = updateSummary();

    const submitBtn = e.target.querySelector('button[type="submit"]');
    const origHtml = submitBtn ? submitBtn.innerHTML : '';
    if (submitBtn) {
      submitBtn.disabled = true;
      submitBtn.textContent = 'Memproses Pesanan...';
    }

    try {
      const res = await fetch('api/checkout.php', {
        method: 'POST',
        headers: { 'Content-Type': 'application/json' },
        body: JSON.stringify({
          customer_name: name,
          customer_phone: phone,
          shipping_address: address,
          district,
          city,
          postal_code: postal,
          order_note: note,
          shipping_method: shippingMethod,
          payment_method: paymentMethod,
          voucher_code: activeVoucher?.code || '',
          subtotal,
          discount_amount: discount,
          shipping_cost: finalShipping,
          total_amount: total,
          items: cart,
        }),
      });

      const data = await res.json();
      if (!res.ok || !data.ok) {
        alert(data.error || 'Gagal membuat pesanan. Silakan coba lagi.');
        return;
      }

      localStorage.setItem(CART_KEY, '[]');
      localStorage.removeItem(VOUCHER_KEY);

      document.getElementById('modalOrderId').textContent = '#' + data.order_code;
      document.getElementById('modalOrderTotal').textContent = fmt(data.total);

      const modal = document.getElementById('orderSuccessModal');
      const badge = modal?.querySelector('.status-badge');
      if (badge) {
        badge.textContent = data.sync_status || 'Menunggu Sinkronisasi';
        badge.className = 'status-badge ' + (
          data.sync_status === 'Tersinkronisasi'
            ? 'status-done'
            : (data.sync_status === 'Gagal Sinkronisasi' ? 'status-cancel' : 'status-waiting')
        );
      }

      modal?.classList.add('open');
    } catch (err) {
      alert('Terjadi kesalahan jaringan: ' + err.message);
    } finally {
      if (submitBtn) {
        submitBtn.disabled = false;
        submitBtn.innerHTML = origHtml;
      }
    }
  });
})();