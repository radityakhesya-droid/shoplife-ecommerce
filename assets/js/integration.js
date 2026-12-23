(() => {
  const API = 'api/integration_data.php';
  const fmt = (n) => 'Rp' + Number(n || 0).toLocaleString('id-ID');
  const esc = (v) => String(v ?? '')
    .replace(/&/g, '&amp;')
    .replace(/</g, '&lt;')
    .replace(/>/g, '&gt;')
    .replace(/"/g, '&quot;')
    .replace(/'/g, '&#39;');

  const notify = (msg, type = 'info') => {
    if (typeof window.showToast === 'function') {
      window.showToast(msg, type);
      return;
    }
    const toast = document.getElementById('toast') || document.querySelector('.toast');
    if (toast) {
      toast.textContent = msg;
      toast.classList.add('show');
      clearTimeout(window.__intToastTimer);
      window.__intToastTimer = setTimeout(() => toast.classList.remove('show'), 3500);
    } else {
      console.log(`[${type}] ${msg}`);
    }
  };

  let state = {
    connected: false,
    warehouse_reachable: false,
    warehouse_error: null,
    products: (window.SHOPLIFE_PRODUCTS || []).map((p) => ({ ...p, in_warehouse: null, last_sync: '—' })),
    orders: [],
    logs: [],
    stats: {
      total_sku: (window.SHOPLIFE_PRODUCTS || []).length,
      mapped_count: 0,
      synced_count: 0,
      mismatch_count: 0,
      storefront_only_count: 0,
      warehouse_only_skus: [],
      sync_rate: 0,
    },
    settings: null,
  };
  let busy = false;

  const syncBadge = (status) => {
    const map = {
      'Sinkron': 'status-done',
      'Tersinkronisasi': 'status-done',
      'Berhasil': 'status-done',
      'Perlu Sinkronisasi': 'status-waiting',
      'Menunggu Sinkronisasi': 'status-waiting',
      'Peringatan': 'status-waiting',
      'Pesanan Baru': 'status-process',
      'Hanya Storefront': 'status-process',
      'Konflik Data': 'status-cancel',
      'Gagal Sinkronisasi': 'status-cancel',
      'Gagal': 'status-cancel',
    };
    return `<span class="status-badge ${map[status] || 'status-process'}">${esc(status)}</span>`;
  };

  const setBusy = (flag, label = null) => {
    busy = flag;
    const syncAllBtn = document.getElementById('syncAllBtn');
    const mismatchBtn = document.getElementById('syncMismatchStockBtn');
    const refreshBtn = document.getElementById('refreshStatusBtn');
    if (syncAllBtn) {
      syncAllBtn.disabled = flag;
      if (flag && label) {
        syncAllBtn.dataset.origHtml = syncAllBtn.dataset.origHtml || syncAllBtn.innerHTML;
        syncAllBtn.textContent = label;
      } else if (!flag && syncAllBtn.dataset.origHtml) {
        syncAllBtn.innerHTML = syncAllBtn.dataset.origHtml;
      }
    }
    if (mismatchBtn) mismatchBtn.disabled = flag;
    if (refreshBtn) refreshBtn.disabled = flag;
  };

  const updateKPIs = () => {
    const badge = document.getElementById('connStatusBadge');
    const connSub = document.getElementById('connStatusSub');
    if (badge) {
      if (state.connected) {
        badge.className = 'status-badge status-done';
        badge.innerHTML = '<span class="status-dot"></span> Terhubung';
      } else {
        badge.className = 'status-badge status-cancel';
        badge.innerHTML = '<span class="status-dot"></span> Terputus';
      }
    }
    if (connSub) {
      connSub.textContent = state.connected
        ? (state.settings?.system_name || 'InventaPro Warehouse OS')
        : (state.warehouse_error || 'Server inventory-app port 3000 belum merespons');
    }

    const st = state.stats || {};
    document.getElementById('kpiTotalSku').textContent = `${st.total_sku ?? 0} SKU`;
    const mappedSub = document.getElementById('kpiMappedSub');
    if (mappedSub) {
      const whOnly = Array.isArray(st.warehouse_only_skus) ? st.warehouse_only_skus.length : 0;
      mappedSub.textContent = state.warehouse_reachable
        ? `${st.mapped_count} terpetakan • ${st.storefront_only_count} lokal${whOnly > 0 ? ` • ${whOnly} khusus gudang` : ''}`
        : 'Menampilkan data stok terakhir dari Supabase';
    }

    document.getElementById('kpiSyncedRate').textContent = `${st.sync_rate ?? 0}%`;
    document.getElementById('kpiMismatchNote').textContent = (st.mismatch_count ?? 0) === 0
      ? `Seluruh ${st.mapped_count ?? 0} SKU terpetakan sinkron`
      : `${st.mismatch_count} SKU perlu sinkronisasi`;

    document.getElementById('kpiLastSync').textContent = state.settings?.last_sync_label || 'Belum pernah';
    const freqSub = document.getElementById('kpiFreqSub');
    if (freqSub && state.settings?.frequency_label) {
      freqSub.textContent = state.settings.frequency_label;
    }

    const banner = document.getElementById('stockAlertBanner');
    if (banner) banner.style.display = (st.mismatch_count ?? 0) > 0 ? 'flex' : 'none';
  };

  const syncSettingsInputs = () => {
    const s = state.settings;
    if (!s) return;
    const setVal = (id, val) => { const el = document.getElementById(id); if (el && val !== undefined) el.value = val; };
    const setChk = (id, val) => { const el = document.getElementById(id); if (el && val !== undefined) el.checked = Boolean(val); };
    setVal('apiUrlInput', s.api_url);
    setVal('apiKeyInput', s.api_key_masked);
    setVal('storeIdInput', s.store_id);
    setVal('syncFrequencySelect', s.frequency);
    setChk('optSyncProducts', s.sync_products);
    setChk('optSyncStock', s.sync_stock);
    setChk('optSyncOrders', s.sync_orders);
    setChk('optSyncPrice', s.sync_price);
  };

  const renderProductSync = () => {
    const tbody = document.getElementById('productSyncBody');
    if (!state.products.length) {
      tbody.innerHTML = '<tr><td colspan="7" style="text-align:center;padding:28px;color:var(--text-secondary);">Belum ada data produk di Supabase.</td></tr>';
      return;
    }

    tbody.innerHTML = state.products.map((p) => {
      const isStorefrontOnly = p.in_warehouse === false;
      const isMatch = !isStorefrontOnly && Number(p.stock) === Number(p.inventory_stock);
      const status = isStorefrontOnly ? 'Hanya Storefront' : (isMatch ? 'Sinkron' : 'Perlu Sinkronisasi');
      return `
      <tr>
        <td>
          <div class="table-prod">
            ${p.image ? `<img src="${esc(p.image)}" alt="${esc(p.name)}">` : ''}
            <div>
              <strong style="display:block;color:var(--secondary);">${esc(p.name)}</strong>
              <span style="font-size:0.75rem;color:var(--text-secondary);">${esc(p.category)}</span>
            </div>
          </div>
        </td>
        <td><strong>${esc(p.sku)}</strong></td>
        <td>${esc(p.stock)}</td>
        <td>${isStorefrontOnly ? '<span style="color:var(--text-secondary);">—</span>' : `<strong style="color:${isMatch ? 'var(--secondary)' : 'var(--primary)'};">${esc(p.inventory_stock)}</strong>`}</td>
        <td>${syncBadge(status)}</td>
        <td style="color:var(--text-secondary);font-size:0.8rem;">${esc(p.last_sync || '—')}</td>
        <td>
          ${isStorefrontOnly
            ? '<span style="font-size:0.78rem;color:var(--text-secondary);">Lokal</span>'
            : `<button type="button" class="btn ${isMatch ? 'btn-soft' : 'btn-primary'}" data-sync-sku="${esc(p.sku)}" style="padding:7px 14px;font-size:0.78rem;">${isMatch ? 'Cek Ulang' : 'Sinkronkan'}</button>`}
        </td>
      </tr>`;
    }).join('');
  };

  const renderStockSync = () => {
    const grid = document.getElementById('stockCompareGrid');
    const mapped = state.products.filter((p) => p.in_warehouse !== false);
    const sorted = [...mapped].sort((a, b) => (Number(a.stock) === Number(a.inventory_stock)) - (Number(b.stock) === Number(b.inventory_stock)));

    if (!sorted.length) {
      grid.innerHTML = '<div class="surface-card" style="grid-column:1/-1;text-align:center;padding:32px;color:var(--text-secondary);">Belum ada SKU yang terpetakan dengan InventaPro.</div>';
      return;
    }

    grid.innerHTML = sorted.map((p) => {
      const isMatch = Number(p.stock) === Number(p.inventory_stock);
      return `
      <div class="stock-compare-card ${isMatch ? '' : 'mismatch'}">
        <div style="display:flex;justify-content:space-between;align-items:flex-start;gap:10px;">
          <div>
            <strong style="display:block;color:var(--secondary);">${esc(p.name)}</strong>
            <span style="font-size:0.78rem;color:var(--text-secondary);">SKU: ${esc(p.sku)}</span>
          </div>
          ${syncBadge(isMatch ? 'Sinkron' : 'Perlu Sinkronisasi')}
        </div>
        <div class="stock-nums">
          <div class="stock-num-box">
            <span>Stok Inventory (Master)</span>
            <strong>${esc(p.inventory_stock)}</strong>
          </div>
          <div class="stock-num-box">
            <span>Stok E-Commerce</span>
            <strong style="color:${isMatch ? 'var(--secondary)' : 'var(--primary)'};">${esc(p.stock)}</strong>
          </div>
        </div>
        ${!isMatch
          ? `<p style="font-size:0.8rem;color:#8A6108;margin-bottom:12px;">Stok berbeda dengan sistem inventory.</p>
             <button type="button" class="btn btn-primary" data-sync-sku="${esc(p.sku)}" style="width:100%;padding:9px;font-size:0.82rem;">Sinkronkan Stok</button>`
          : `<p style="font-size:0.8rem;color:var(--success);">Stok sudah sesuai dengan gudang.</p>`}
      </div>`;
    }).join('');
  };

  const renderOrderSync = () => {
    const tbody = document.getElementById('orderSyncBody');
    if (!state.orders.length) {
      tbody.innerHTML = '<tr><td colspan="8" style="text-align:center;padding:28px;color:var(--text-secondary);">Belum ada pesanan di Supabase E-Commerce.</td></tr>';
      return;
    }

    tbody.innerHTML = state.orders.map((o) => `
      <tr>
        <td><strong>#${esc(o.id)}</strong></td>
        <td>${esc(o.date)}</td>
        <td>${esc(o.customer)}</td>
        <td>${esc(o.sku)}</td>
        <td>${esc(o.qty)}</td>
        <td><strong>${fmt(o.total)}</strong></td>
        <td>${syncBadge(o.sync_status)}</td>
        <td>
          ${o.sync_status !== 'Tersinkronisasi'
            ? `<button type="button" class="btn btn-primary" data-push-order="${esc(o.id)}" style="padding:7px 14px;font-size:0.78rem;">Kirim ke Inventory</button>`
            : `<button type="button" class="btn btn-soft" data-check-order="${esc(o.id)}" style="padding:7px 14px;font-size:0.78rem;">Cek Status</button>`}
        </td>
      </tr>
    `).join('');
  };

  const renderLogs = () => {
    const tbody = document.getElementById('activityLogBody');
    if (!state.logs.length) {
      tbody.innerHTML = '<tr><td colspan="4" style="text-align:center;padding:28px;color:var(--text-secondary);">Belum ada log aktivitas. Klik "Refresh Status" atau "Sinkronkan Semua" untuk mulai mencatat.</td></tr>';
      return;
    }

    tbody.innerHTML = state.logs.map((l) => `
      <tr>
        <td style="font-family:monospace;color:var(--text-secondary);">${esc(l.time)}</td>
        <td><strong>${esc(l.activity)}</strong></td>
        <td style="color:var(--text-secondary);">${esc(l.detail)}</td>
        <td>${syncBadge(l.status)}</td>
      </tr>
    `).join('');
  };

  const renderAll = () => {
    updateKPIs();
    syncSettingsInputs();
    renderProductSync();
    renderStockSync();
    renderOrderSync();
    renderLogs();
    if (window.lucide) lucide.createIcons();
  };

  const fetchOverview = async (logCheck = false) => {
    try {
      const res = await fetch(`${API}?action=overview${logCheck ? '&log=1' : ''}`, { cache: 'no-store' });
      const data = await res.json();
      if (!res.ok) throw new Error(data.error || 'Gagal memuat data integrasi');
      state = data;
      renderAll();
      if (logCheck) {
        notify(state.connected ? 'Koneksi InventaPro aktif.' : 'Koneksi ke InventaPro terputus.', state.connected ? 'success' : 'error');
      }
    } catch (err) {
      state.connected = false;
      state.warehouse_error = err.message;
      renderAll();
      notify(`Gagal memuat overview: ${err.message}`, 'error');
    }
  };

  const postAction = async (action, payload, busyText, triggerBtn = null) => {
    if (busy) return;
    setBusy(true, busyText);
    const origText = triggerBtn ? triggerBtn.textContent : '';
    if (triggerBtn) {
      triggerBtn.disabled = true;
      triggerBtn.textContent = 'Memproses...';
    }
    try {
      const res = await fetch(`${API}?action=${encodeURIComponent(action)}`, {
        method: 'POST',
        headers: { 'Content-Type': 'application/json' },
        body: JSON.stringify(payload || {}),
      });
      const data = await res.json();
      if (data.overview) {
        state = data.overview;
        renderAll();
      }
      if (!res.ok || data.ok === false) {
        notify(data.error || 'Aksi gagal dijalankan.', 'error');
      } else {
        notify(data.message || 'Berhasil.', 'success');
      }
    } catch (err) {
      notify(`Error jaringan: ${err.message}`, 'error');
    } finally {
      if (triggerBtn) {
        triggerBtn.disabled = false;
        triggerBtn.textContent = origText;
      }
      setBusy(false);
    }
  };

  document.addEventListener('click', (e) => {
    const skuBtn = e.target.closest('[data-sync-sku]');
    if (skuBtn) {
      postAction('sync_single', { sku: skuBtn.dataset.syncSku }, 'Menyinkronkan...', skuBtn);
      return;
    }

    const pushBtn = e.target.closest('[data-push-order]');
    if (pushBtn) {
      postAction('push_order', { order_code: pushBtn.dataset.pushOrder }, 'Mengirim order...', pushBtn);
      return;
    }

    const checkBtn = e.target.closest('[data-check-order]');
    if (checkBtn) {
      postAction('pull_order_status', { order_code: checkBtn.dataset.checkOrder }, 'Mengecek...', checkBtn);
    }
  });

  const triggerSyncAll = () => {
    postAction('sync_all', {
      sync_stock: document.getElementById('optSyncStock')?.checked ?? true,
      sync_price: document.getElementById('optSyncPrice')?.checked ?? false,
    }, 'Sinkronisasi...');
  };

  document.getElementById('syncAllBtn')?.addEventListener('click', triggerSyncAll);
  document.getElementById('syncMismatchStockBtn')?.addEventListener('click', triggerSyncAll);
  document.getElementById('refreshStatusBtn')?.addEventListener('click', () => fetchOverview(true));

  document.querySelectorAll('.int-tab-btn').forEach((btn) => {
    btn.addEventListener('click', () => {
      document.querySelectorAll('.int-tab-btn').forEach((b) => b.classList.remove('active'));
      btn.classList.add('active');
      document.querySelectorAll('.int-panel').forEach((p) => p.classList.remove('active'));
      document.getElementById('int-' + btn.dataset.intTab)?.classList.add('active');
    });
  });

  document.getElementById('intSettingsForm')?.addEventListener('submit', (e) => {
    e.preventDefault();
    postAction('save_settings', {
      store_id: document.getElementById('storeIdInput')?.value?.trim() || 'STR-SHOPLIFE-ID01',
      frequency: document.getElementById('syncFrequencySelect')?.value || '15m',
      sync_products: document.getElementById('optSyncProducts')?.checked ?? true,
      sync_stock: document.getElementById('optSyncStock')?.checked ?? true,
      sync_orders: document.getElementById('optSyncOrders')?.checked ?? true,
      sync_price: document.getElementById('optSyncPrice')?.checked ?? false,
    }, 'Menyimpan...', document.getElementById('saveSettingsBtn'));
  });

  renderAll();
  fetchOverview(false);
})();