/**
 * Wishlist Management (localStorage) - SHOPLIFE
 * Mendukung penyimpanan ID maupun objek produk dan sinkronisasi otomatis ke halaman wishlist.php
 */
const Wishlist = {
    STORAGE_KEY: 'shoplife_wishlist_v1',

    // Ambil daftar ID sebagai array string bersih: ["1", "2", ...]
    getIds() {
        try {
            const raw = localStorage.getItem(this.STORAGE_KEY);
            if (!raw) return [];
            const parsed = JSON.parse(raw);
            if (!Array.isArray(parsed)) return [];
            return parsed
                .map(item => (typeof item === 'object' && item !== null ? item.id : item))
                .filter(id => id !== undefined && id !== null && id !== '')
                .map(String);
        } catch (e) {
            return [];
        }
    },

    getItems() {
        return this.getIds();
    },

    saveIds(ids) {
        const unique = [...new Set(ids.map(String))];
        localStorage.setItem(this.STORAGE_KEY, JSON.stringify(unique));
        this.updateBadges();
        this.syncButtons();
        // Trigger custom event agar halaman wishlist.php bisa langsung update
        window.dispatchEvent(new CustomEvent('wishlist:updated', { detail: { ids: unique } }));
    },

    has(productId) {
        return this.getIds().includes(String(productId));
    },

    toggle(productId) {
        if (!productId) return false;
        const id = String(productId);
        let ids = this.getIds();
        let added = false;

        if (ids.includes(id)) {
            ids = ids.filter(item => item !== id);
        } else {
            ids.push(id);
            added = true;
        }

        this.saveIds(ids);
        this.showNotification(added ? 'Ditambahkan ke wishlist' : 'Dihapus dari wishlist');
        return added;
    },

    remove(productId) {
        const id = String(productId);
        const ids = this.getIds().filter(item => item !== id);
        this.saveIds(ids);
        this.showNotification('Dihapus dari wishlist');
    },

    updateBadges() {
        const count = this.getIds().length;
        document.querySelectorAll('.wishlist-count, #wishlist-count, #wishlistCount, .badge-wishlist').forEach(badge => {
            badge.textContent = count;
            badge.style.display = count > 0 ? 'inline-flex' : 'none';
        });
    },

    syncButtons() {
        const ids = this.getIds();
        document.querySelectorAll('[data-wishlist-btn], .wishlist-btn, .btn-wishlist').forEach(btn => {
            const id = this.extractProductId(btn);
            if (!id) return;

            const isActive = ids.includes(String(id));
            btn.classList.toggle('active', isActive);
            btn.setAttribute('aria-pressed', isActive);

            const icon = btn.querySelector('i');
            if (icon) {
                icon.classList.toggle('fas', isActive);
                icon.classList.toggle('far', !isActive);
            }
        });
    },

    extractProductId(btn) {
        return (
            btn.getAttribute('data-wishlist-btn') ||
            btn.getAttribute('data-product-id') ||
            btn.getAttribute('data-id') ||
            btn.closest('[data-product-id]')?.getAttribute('data-product-id') ||
            btn.closest('[data-id]')?.getAttribute('data-id') ||
            null
        );
    },

    showNotification(message) {
        const toast = document.getElementById('toast');
        if (toast) {
            toast.textContent = message;
            toast.classList.add('show');
            setTimeout(() => toast.classList.remove('show'), 2500);
        }
    }
};

// Jadikan global agar bisa dipanggil dari onclick / script lain
window.Wishlist = Wishlist;

document.addEventListener('DOMContentLoaded', () => {
    Wishlist.updateBadges();
    Wishlist.syncButtons();

    document.addEventListener('click', (e) => {
        const btn = e.target.closest('[data-wishlist-btn], .btn-wishlist');
        if (!btn) return;

        const productId = Wishlist.extractProductId(btn);
        if (!productId) return;

        e.preventDefault();
        Wishlist.toggle(productId);
    });
});