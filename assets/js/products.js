/**
 * Product Filtering, Sorting & Detail Interactions
 */
document.addEventListener('DOMContentLoaded', () => {
    const productGrid = document.getElementById('products-grid');
    const searchInput = document.getElementById('product-search');
    const categorySelect = document.getElementById('filter-category');
    const sortSelect = document.getElementById('sort-products');
    const countLabel = document.getElementById('products-count');

    function filterAndSortProducts() {
        if (!productGrid) return;

        const cards = Array.from(productGrid.querySelectorAll('[data-product-card]'));
        const keyword = searchInput ? searchInput.value.toLowerCase().trim() : '';
        const selectedCategory = categorySelect ? categorySelect.value.toLowerCase() : 'all';
        const sortBy = sortSelect ? sortSelect.value : 'default';

        let visibleCount = 0;

        cards.forEach(card => {
            const name = (card.dataset.name || '').toLowerCase();
            const category = (card.dataset.category || '').toLowerCase();

            const matchSearch = !keyword || name.includes(keyword);
            const matchCategory = selectedCategory === 'all' || category === selectedCategory;

            if (matchSearch && matchCategory) {
                card.style.display = '';
                visibleCount++;
            } else {
                card.style.display = 'none';
            }
        });

        // Sorting
        cards.sort((a, b) => {
            const priceA = parseFloat(a.dataset.price || 0);
            const priceB = parseFloat(b.dataset.price || 0);
            const nameA = (a.dataset.name || '').toLowerCase();
            const nameB = (b.dataset.name || '').toLowerCase();

            switch (sortBy) {
                case 'price-asc': return priceA - priceB;
                case 'price-desc': return priceB - priceA;
                case 'name-asc': return nameA.localeCompare(nameB);
                default: return 0;
            }
        });

        cards.forEach(card => productGrid.appendChild(card));

        if (countLabel) {
            countLabel.textContent = `Menampilkan ${visibleCount} produk`;
        }
    }

    if (searchInput) searchInput.addEventListener('input', filterAndSortProducts);
    if (categorySelect) categorySelect.addEventListener('change', filterAndSortProducts);
    if (sortSelect) sortSelect.addEventListener('change', filterAndSortProducts);

    // Product Detail: Quantity Selector
    const qtyInput = document.getElementById('detail-qty');
    const qtyMinus = document.getElementById('qty-minus');
    const qtyPlus = document.getElementById('qty-plus');

    if (qtyInput && qtyMinus && qtyPlus) {
        qtyMinus.addEventListener('click', () => {
            const val = parseInt(qtyInput.value, 10) || 1;
            if (val > 1) qtyInput.value = val - 1;
        });

        qtyPlus.addEventListener('click', () => {
            const val = parseInt(qtyInput.value, 10) || 1;
            const max = parseInt(qtyInput.max, 10) || 99;
            if (val < max) qtyInput.value = val + 1;
        });
    }

    // Product Detail: Thumbnail Gallery Switcher
    const mainImage = document.getElementById('main-product-image');
    document.querySelectorAll('.product-thumb').forEach(thumb => {
        thumb.addEventListener('click', () => {
            if (mainImage && thumb.dataset.src) {
                mainImage.src = thumb.dataset.src;
                document.querySelectorAll('.product-thumb').forEach(t => t.classList.remove('active'));
                thumb.classList.add('active');
            }
        });
    });
});