document.addEventListener('DOMContentLoaded', function () {
    const filterButtons = Array.from(document.querySelectorAll('.productgaller_filter_btn'));
    const grid = document.getElementById('productgaller_grid');
    const items = grid ? Array.from(grid.querySelectorAll('.productgaller_item')) : [];
    const loadMoreBtn = document.getElementById('productgaller_load_more');
    const countText = document.getElementById('productgaller_count_text');
    const activePathEl = document.getElementById('productgaller_active_path');

    const itemsPerBatch = 10;
    let activeFilter = 'all';
    let visibleLimit = itemsPerBatch;

    function updateGallery() {
        const matchedItems = items.filter(item => {
            if (activeFilter === 'all') return true;
            // data-categories contains [lvl1, lvl2, lvl3] slugs, so:
            // - Main matches Main + L2 + L3 products
            // - L2 matches L2 + L3 products
            // - L3 matches L3 products
            const slugList = (item.dataset.categories || item.dataset.category || '')
                .split(/\s+/)
                .filter(Boolean);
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
            countText.textContent = `Showing ${shownCount} of ${matchedItems.length} products`;
        }

        if (loadMoreBtn) {
            loadMoreBtn.classList.toggle('d-none', matchedItems.length <= visibleLimit);
        }
    }

    function setActiveHierarchy(clickedBtn) {
        filterButtons.forEach(b => b.classList.remove('active', 'is-active-path'));
        clickedBtn.classList.add('active', 'is-active-path');

        const parentSlug = clickedBtn.dataset.parentFilter;
        const rootSlug   = clickedBtn.dataset.rootFilter;

        [parentSlug, rootSlug].filter(Boolean).forEach(slug => {
            filterButtons.forEach(b => {
                if (b.dataset.filter === slug) {
                    b.classList.add('is-active-path');
                }
            });
        });

        if (activePathEl) {
            activePathEl.textContent = clickedBtn.dataset.path || 'All';
        }
    }

    filterButtons.forEach(btn => {
        btn.addEventListener('click', function () {
            setActiveHierarchy(this);
            activeFilter = (this.dataset.filter || 'all').trim();
            visibleLimit = itemsPerBatch;
            updateGallery();
        });
    });

    if (loadMoreBtn) {
        loadMoreBtn.addEventListener('click', function () {
            visibleLimit += itemsPerBatch;
            updateGallery();
        });
    }

    // Safe modal opener (keeps previous vendor.js backdrop fix)
    const modalEl = document.getElementById('productgallerModal');
    let activeTrigger = null;

    function populateModal(trigger) {
        if (!trigger || !modalEl) return;

        const titleEl = document.getElementById('productgaller_modal_title');
        const catEl   = document.getElementById('productgaller_modal_category');
        const descEl  = document.getElementById('productgaller_modal_desc');
        const imgEl   = document.getElementById('productgaller_modal_img');

        if (titleEl) titleEl.textContent = trigger.dataset.title || '';
        if (catEl)   catEl.textContent   = trigger.dataset.categoryLabel || '';
        if (descEl)  descEl.textContent  = trigger.dataset.description || '';
        if (imgEl) {
            imgEl.src = trigger.dataset.image || '';
            imgEl.alt = trigger.dataset.title || 'Product image';
        }
    }

    function openSafeModal(trigger) {
        if (!modalEl) return;
        activeTrigger = trigger;
        populateModal(trigger);

        if (window.bootstrap && typeof window.bootstrap.Modal === 'function') {
            try {
                window.bootstrap.Modal.getOrCreateInstance(modalEl, { backdrop: true, keyboard: true }).show();
                return;
            } catch (err) {}
        }

        modalEl.classList.add('show', 'productgaller_modal_open');
        modalEl.style.display = 'block';
        modalEl.removeAttribute('aria-hidden');
        document.body.classList.add('modal-open', 'productgaller_modal_locked');

        if (!document.getElementById('productgaller_fallback_backdrop')) {
            const backdrop = document.createElement('div');
            backdrop.id = 'productgaller_fallback_backdrop';
            backdrop.className = 'modal-backdrop fade show productgaller_backdrop_fallback';
            document.body.appendChild(backdrop);
        }
    }

    function closeSafeModal() {
        if (!modalEl) return;
        modalEl.classList.remove('show', 'productgaller_modal_open');
        modalEl.style.display = 'none';
        modalEl.setAttribute('aria-hidden', 'true');
        document.body.classList.remove('modal-open', 'productgaller_modal_locked');

        const backdrop = document.getElementById('productgaller_fallback_backdrop');
        if (backdrop) backdrop.remove();
    }

    if (grid) {
        grid.addEventListener('click', function (e) {
            const trigger = e.target.closest('.productgaller_card');
            if (!trigger) return;
            e.preventDefault();
            e.stopPropagation();
            openSafeModal(trigger);
        });
    }

    if (modalEl) {
        modalEl.addEventListener('show.bs.modal', function (event) {
            populateModal(event.relatedTarget || activeTrigger);
        });

        modalEl.querySelectorAll('[data-bs-dismiss="modal"], .btn-close').forEach(btn => {
            btn.addEventListener('click', function () {
                if (window.bootstrap && typeof window.bootstrap.Modal === 'function') {
                    const inst = window.bootstrap.Modal.getInstance(modalEl);
                    if (inst) { inst.hide(); return; }
                }
                closeSafeModal();
            });
        });

        modalEl.addEventListener('click', function (e) {
            if (e.target === modalEl) closeSafeModal();
        });
    }

    document.addEventListener('click', function (e) {
        if (e.target && e.target.id === 'productgaller_fallback_backdrop') {
            closeSafeModal();
        }
    });

    updateGallery();
});