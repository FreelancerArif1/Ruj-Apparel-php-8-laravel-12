
document.addEventListener('DOMContentLoaded', function () {

    const filterButtons = Array.from(
        document.querySelectorAll('.productgaller_filter_btn')
    );

    const grid = document.getElementById('productgaller_grid');
    const items = grid
        ? Array.from(grid.querySelectorAll('.productgaller_item'))
        : [];

    const loadMoreBtn = document.getElementById('productgaller_load_more');
    const countText = document.getElementById('productgaller_count_text');
    const activePathEl = document.getElementById('productgaller_active_path');

    const itemsPerBatch = 10;

    let activeFilter = 'all';
    let visibleLimit = itemsPerBatch;

    // Normalize category slugs
    const normalizeSlug = slug => (slug || '').trim().toLowerCase();

    // Get selected category from URL
    const urlParams = new URLSearchParams(window.location.search);
    const selectedCategory = normalizeSlug(urlParams.get('category'));

    // Update category selection and parent hierarchy
    function setActiveHierarchy(clickedBtn) {

        filterButtons.forEach(btn => {
            btn.classList.remove('active', 'is-active-path');
        });

        clickedBtn.classList.add('active', 'is-active-path');

        const parentSlug = normalizeSlug(clickedBtn.dataset.parentFilter);
        const rootSlug = normalizeSlug(clickedBtn.dataset.rootFilter);

        [parentSlug, rootSlug].filter(Boolean).forEach(slug => {

            const parentBtn = filterButtons.find(btn =>
                normalizeSlug(btn.dataset.filter) === slug
            );

            if (parentBtn) {
                parentBtn.classList.add('is-active-path');
            }

        });

        if (activePathEl) {
            activePathEl.textContent = clickedBtn.dataset.path || 'All';
        }
    }

    // Filter products
    function updateGallery() {

        const matchedItems = items.filter(item => {

            if (activeFilter === 'all') return true;

            const slugList = (
                item.dataset.categories ||
                item.dataset.category ||
                ''
            ).split(/\s+/).map(normalizeSlug);

            return slugList.includes(activeFilter);
        });

        items.forEach(item => item.classList.add('d-none'));

        matchedItems.forEach((item, index) => {

            if (index < visibleLimit) {
                item.classList.remove('d-none');
            }

        });

        const shownCount = Math.min(visibleLimit, matchedItems.length);

        if (countText) {
            countText.textContent =
                `Showing ${shownCount} of ${matchedItems.length} products`;
        }

        if (loadMoreBtn) {
            loadMoreBtn.classList.toggle(
                'd-none',
                matchedItems.length <= visibleLimit
            );
        }
    }

    // Category button click
    filterButtons.forEach(btn => {

        btn.addEventListener('click', function () {

            setActiveHierarchy(this);

            activeFilter = normalizeSlug(this.dataset.filter) || 'all';

            visibleLimit = itemsPerBatch;

            updateGallery();

        });

    });

    // AUTO SELECT CATEGORY FROM URL
    if (selectedCategory) {

        const selectedBtn = filterButtons.find(btn =>
            normalizeSlug(btn.dataset.filter) === selectedCategory
        );

        if (selectedBtn) {

            setActiveHierarchy(selectedBtn);

            activeFilter = selectedCategory;

            console.log('Selected category:', selectedCategory);

        } else {

            console.warn(
                'Category not found in category tree:',
                selectedCategory
            );

        }

    }

    // Load More
    if (loadMoreBtn) {

        loadMoreBtn.addEventListener('click', function () {

            visibleLimit += itemsPerBatch;

            updateGallery();

        });

    }

    // INITIAL GALLERY LOAD
    updateGallery();


    // KEEP YOUR EXISTING MODAL JAVASCRIPT BELOW THIS LINE

});
