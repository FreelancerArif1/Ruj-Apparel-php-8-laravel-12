
document.addEventListener('DOMContentLoaded', function () {

    // =====================================
    // 1. CATEGORY FILTER ELEMENTS
    // =====================================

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

    const normalizeSlug = slug => (slug || '').trim().toLowerCase();

    const urlParams = new URLSearchParams(window.location.search);
    const selectedCategory = normalizeSlug(urlParams.get('category'));


    // =====================================
    // 2. CATEGORY HIERARCHY
    // =====================================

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


    // =====================================
    // 3. PRODUCT FILTER
    // =====================================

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


    // =====================================
    // 4. CATEGORY BUTTON CLICK
    // =====================================

    filterButtons.forEach(btn => {

        btn.addEventListener('click', function () {

            setActiveHierarchy(this);

            activeFilter = normalizeSlug(this.dataset.filter) || 'all';

            visibleLimit = itemsPerBatch;

            updateGallery();

        });

    });


    // =====================================
    // 5. AUTO SELECT CATEGORY FROM URL
    // =====================================

    if (selectedCategory) {

        const selectedBtn = filterButtons.find(btn =>
            normalizeSlug(btn.dataset.filter) === selectedCategory
        );

        if (selectedBtn) {

            setActiveHierarchy(selectedBtn);

            activeFilter = selectedCategory;

        } else {

            console.warn('Category not found:', selectedCategory);

        }
    }


    // =====================================
    // 6. LOAD MORE
    // =====================================

    if (loadMoreBtn) {

        loadMoreBtn.addEventListener('click', function () {

            visibleLimit += itemsPerBatch;

            updateGallery();

        });

    }


    // =====================================
    // 7. PRODUCT MODAL ELEMENTS
    // =====================================

    const modalEl = document.getElementById('productgallerModal');

    let activeTrigger = null;


    // Populate modal content
    function populateModal(trigger) {

        if (!trigger || !modalEl) return;

        const titleEl = document.getElementById('productgaller_modal_title');
        const catEl = document.getElementById('productgaller_modal_category');
        const descEl = document.getElementById('productgaller_modal_desc');
        const imgEl = document.getElementById('productgaller_modal_img');

        if (titleEl) {
            titleEl.textContent = trigger.dataset.title || '';
        }

        if (catEl) {
            catEl.textContent = trigger.dataset.categoryLabel || '';
        }

        if (descEl) {
            descEl.textContent = trigger.dataset.description || '';
        }

        if (imgEl) {
            imgEl.src = trigger.dataset.image || '';
            imgEl.alt = trigger.dataset.title || 'Product image';
        }
    }


    // =====================================
    // 8. OPEN MODAL
    // =====================================

    function openSafeModal(trigger) {

        if (!modalEl) return;

        activeTrigger = trigger;

        populateModal(trigger);

        if (window.bootstrap && typeof window.bootstrap.Modal === 'function') {

            try {

                window.bootstrap.Modal
                    .getOrCreateInstance(modalEl)
                    .show();

                return;

            } catch (error) {

                console.error('Bootstrap modal error:', error);

            }
        }

        // Fallback modal
        modalEl.classList.add('show', 'productgaller_modal_open');

        modalEl.style.display = 'block';

        modalEl.removeAttribute('aria-hidden');

        document.body.classList.add(
            'modal-open',
            'productgaller_modal_locked'
        );

        if (!document.getElementById('productgaller_fallback_backdrop')) {

            const backdrop = document.createElement('div');

            backdrop.id = 'productgaller_fallback_backdrop';

            backdrop.className =
                'modal-backdrop fade show productgaller_backdrop_fallback';

            document.body.appendChild(backdrop);
        }
    }


    // =====================================
    // 9. CLOSE MODAL
    // =====================================

    function closeSafeModal() {

        if (!modalEl) return;

        if (window.bootstrap && typeof window.bootstrap.Modal === 'function') {

            const instance = window.bootstrap.Modal.getInstance(modalEl);

            if (instance) {
                instance.hide();
                return;
            }
        }

        modalEl.classList.remove('show', 'productgaller_modal_open');

        modalEl.style.display = 'none';

        modalEl.setAttribute('aria-hidden', 'true');

        document.body.classList.remove(
            'modal-open',
            'productgaller_modal_locked'
        );

        const backdrop = document.getElementById(
            'productgaller_fallback_backdrop'
        );

        if (backdrop) {
            backdrop.remove();
        }
    }


    // =====================================
    // 10. PRODUCT CARD CLICK
    // =====================================

    if (grid) {

        grid.addEventListener('click', function (e) {

            const trigger = e.target.closest('.productgaller_card');

            if (!trigger) return;

            e.preventDefault();

            e.stopPropagation();

            openSafeModal(trigger);

        });

    }


    // =====================================
    // 11. MODAL CLOSE BUTTON
    // =====================================

    if (modalEl) {

        modalEl.addEventListener('show.bs.modal', function (event) {

            populateModal(event.relatedTarget || activeTrigger);

        });

        modalEl.querySelectorAll('[data-bs-dismiss="modal"], .btn-close')
            .forEach(btn => {

                btn.addEventListener('click', function (e) {

                    e.preventDefault();

                    closeSafeModal();

                });

            });

        modalEl.addEventListener('click', function (e) {

            if (e.target === modalEl) {
                closeSafeModal();
            }

        });

        modalEl.addEventListener('hidden.bs.modal', function () {

            activeTrigger = null;

        });
    }


    // =====================================
    // 12. FALLBACK BACKDROP CLICK
    // =====================================

    document.addEventListener('click', function (e) {

        if (e.target && e.target.id === 'productgaller_fallback_backdrop') {

            closeSafeModal();

        }

    });


    // =====================================
    // 13. INITIALIZE GALLERY
    // =====================================

    updateGallery();

});
