
document.addEventListener('DOMContentLoaded', () => {

    const modal = document.getElementById('imgSliderModal');
    const activeImg = document.getElementById('imgSliderActiveImg');
    const caption = document.getElementById('imgSliderCaption');
    const counter = document.getElementById('imgSliderCounter');

    // Dynamic Popup Text Elements
    const popupTitle = document.getElementById('imgSliderTitle');
    const popupDescription = document.getElementById('imgSliderDescription');

    let items = [], index = 0;

    // Update Popup Content
    const update = () => {

        const item = items[index];

        activeImg.src = item.src;
        activeImg.alt = item.title;

        caption.textContent = item.title;
        counter.textContent = `${index + 1} / ${items.length}`;

        // Dynamic Heading and Description
        if (popupTitle) {
            popupTitle.textContent = item.popupTitle || '';
        }

        if (popupDescription) {
            popupDescription.textContent = item.description || '';
        }
    };

    // Open Popup
    const open = (list, i) => {

        if (!list.length || i < 0 || i >= list.length) return;

        items = list;
        index = i;

        update();

        modal.classList.add('active');
        document.body.style.overflow = 'hidden';
    };

    // Close Popup
    const close = () => {

        modal.classList.remove('active');
        document.body.style.overflow = '';

    };

    // Next / Previous Image
    const move = step => {

        if (!items.length) return;

        index = (index + step + items.length) % items.length;

        update();
    };


    // =====================================
    // IMAGE CLICK EVENTS
    // =====================================

    document.addEventListener('click', e => {


        // =====================================
        // SECTION 1: SERVICES
        // =====================================

        const service = e.target.closest('#solutionsGrid3 .service_single2');

        if (service) {

            const cards = [...document.querySelectorAll('#solutionsGrid3 .service_single2')];

            const list = cards.map(card => {

                const img = card.querySelector('img');

                return {
                    src: img?.src,
                    title: card.querySelector('.service_title')?.textContent.trim() || '',

                    popupTitle: card.dataset.popupTitle || '',
                    description: card.dataset.popupDescription || ''
                };

            }).filter(item => item.src);

            const index = cards.indexOf(service);

            if (index !== -1) {

                const validIndex = list.findIndex(item =>
                    item.src === service.querySelector('img')?.src
                );

                open(list, validIndex);
            }
        }


        // =====================================
        // SECTION 2: GALLERY
        // =====================================

        const trigger = e.target.closest('#gallery .img-popup-trigger');

        if (trigger) {

            const cards = [...document.querySelectorAll('#gallery .gallery-item')]
                .filter(card => card.style.display !== 'none');

            const currentCard = trigger.closest('.gallery-item');

            const list = cards.map(card => {

                const img = card.querySelector('.img-popup-target');

                return {
                    src: img?.src,
                    title: card.querySelector('.img-popup-title')?.textContent.trim() || '',

                    popupTitle: card.dataset.popupTitle || '',
                    description: card.dataset.popupDescription || ''
                };

            }).filter(item => item.src);

            const index = cards.indexOf(currentCard);

            if (index !== -1) {

                const validIndex = list.findIndex(item =>
                    item.src === currentCard.querySelector('.img-popup-target')?.src
                );

                open(list, validIndex);
            }
        }


        // =====================================
        // SECTION 3: LIVE PRODUCTION FEED
        // =====================================

        const feedTrigger = e.target.closest('.feed-popup-trigger');

        if (feedTrigger) {

            const cards = [...document.querySelectorAll('.order-feed-item')]
                .filter(card => card.querySelector('.feed-popup-trigger'));

            const currentCard = feedTrigger.closest('.order-feed-item');

            const list = cards.map(card => {

                const img = card.querySelector('.feed-popup-trigger');

                return {
                    src: img?.src,
                    title: img?.alt || '',

                    popupTitle: card.dataset.popupTitle || '',
                    description: card.dataset.popupDescription || ''
                };

            }).filter(item => item.src);

            const index = cards.indexOf(currentCard);

            if (index !== -1) {
                open(list, index);
            }
        }


        // =====================================
        // COMMON MODAL CONTROLS
        // =====================================

        if (e.target.closest('#imgSliderClose')) close();

        if (e.target.closest('#imgSliderNext')) move(1);

        if (e.target.closest('#imgSliderPrev')) move(-1);

        if (e.target === modal) close();

    });


    // =====================================
    // KEYBOARD CONTROLS
    // =====================================

    document.addEventListener('keydown', e => {

        if (!modal.classList.contains('active')) return;

        if (e.key === 'Escape') close();

        if (e.key === 'ArrowRight') move(1);

        if (e.key === 'ArrowLeft') move(-1);

    });

});
