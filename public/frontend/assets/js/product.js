document.addEventListener('DOMContentLoaded', function () {
    const filterButtons = document.querySelectorAll('.productgaller_filter_btn');
    const items = Array.from(document.querySelectorAll('.productgaller_item'));
    const loadMoreBtn = document.getElementById('productgaller_load_more');
    const countText = document.getElementById('productgaller_count_text');

    const itemsPerBatch = 10; // Change to 20 if you want 4 rows of 5 initially
    let activeFilter = 'all';
    let visibleLimit = itemsPerBatch;

    function updateGallery() {
        const matchedItems = items.filter(item => {
            return activeFilter === 'all' || item.dataset.category === activeFilter;
        });

        items.forEach(item => item.classList.add('d-none'));

        matchedItems.forEach((item, index) => {
            if (index < visibleLimit) {
                item.classList.remove('d-none');
            }
        });

        const shownCount = Math.min(visibleLimit, matchedItems.length);
        countText.textContent = `Showing ${shownCount} of ${matchedItems.length} products`;

        if (matchedItems.length > visibleLimit) {
            loadMoreBtn.classList.remove('d-none');
        } else {
            loadMoreBtn.classList.add('d-none');
        }
    }

    // Category filter click
    filterButtons.forEach(btn => {
        btn.addEventListener('click', function () {
            filterButtons.forEach(b => b.classList.remove('active'));
            this.classList.add('active');

            activeFilter = this.dataset.filter;
            visibleLimit = itemsPerBatch;
            updateGallery();
        });
    });

    // Load more click
    if (loadMoreBtn) {
        loadMoreBtn.addEventListener('click', function () {
            visibleLimit += itemsPerBatch;
            updateGallery();
        });
    }

    // Dynamic Bootstrap 5 Modal population
    const modalEl = document.getElementById('productgallerModal');
    if (modalEl) {
        modalEl.addEventListener('show.bs.modal', function (event) {
            const trigger = event.relatedTarget;
            if (!trigger) return;

            document.getElementById('productgaller_modal_title').textContent = trigger.dataset.title || '';
            document.getElementById('productgaller_modal_category').textContent = trigger.dataset.categoryLabel || '';
            document.getElementById('productgaller_modal_desc').textContent = trigger.dataset.description || '';

            const modalImg = document.getElementById('productgaller_modal_img');
            modalImg.src = trigger.dataset.image || '';
            modalImg.alt = trigger.dataset.title || 'Product image';
        });
    }

    // Initial render
    updateGallery();
});