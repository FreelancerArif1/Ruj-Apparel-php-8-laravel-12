
document.addEventListener('DOMContentLoaded', () => {

    const modal = document.getElementById('imgSliderModal');
    const activeImg = document.getElementById('imgSliderActiveImg');
    const caption = document.getElementById('imgSliderCaption');
    const counter = document.getElementById('imgSliderCounter');
    let items = [], index = 0;
    const update = () => {
        const item = items[index];
        activeImg.src = item.src;
        activeImg.alt = item.title;
        caption.textContent = item.title;
        counter.textContent = `${index + 1} / ${items.length}`;
    };
    const open = (list, i) => {
        items = list;
        index = i;
        update();
        modal.classList.add('active');
        document.body.style.overflow = 'hidden';
    };
    const close = () => {
        modal.classList.remove('active');
        document.body.style.overflow = '';
    };
    const move = step => {
        if (!items.length) return;
        index = (index + step + items.length) % items.length;
        update();
    };

    // Image Click Events
    document.addEventListener('click', e => {
        // Services
        const service = e.target.closest('#solutionsGrid3 .service_single2');
        if (service) {
            const cards = [...document.querySelectorAll('#solutionsGrid3 .service_single2')];

            open(cards.map(card => ({
                src: card.querySelector('img')?.src,
                title: card.querySelector('.service_title')?.textContent.trim() || ''
            })).filter(item => item.src), cards.indexOf(service));
        }

        // Gallery
        const trigger = e.target.closest('#gallery .img-popup-trigger');
        if (trigger) {
            const cards = [...document.querySelectorAll('#gallery .gallery-item')]
                .filter(card => card.style.display !== 'none');

            const index = cards.indexOf(trigger.closest('.gallery-item'));

            const list = cards.map(card => ({
                src: card.querySelector('.img-popup-target')?.src,
                title: card.querySelector('.img-popup-title')?.textContent.trim() || ''
            })).filter(item => item.src);

            if (index !== -1 && list.length) open(list, index);
        }

        // Live Production Feed
        const feedTrigger = e.target.closest('.feed-popup-trigger');

        if (feedTrigger) {
            const cards = [...document.querySelectorAll('.order-feed-item')]
                .filter(card => card.querySelector('.feed-popup-trigger'));

            const currentCard = feedTrigger.closest('.order-feed-item');
            const currentIndex = cards.indexOf(currentCard);

            const list = cards.map(card => {
                const img = card.querySelector('.feed-popup-trigger');

                return {
                    src: img?.src,
                    title: img?.alt || ''
                };
            }).filter(item => item.src);

            if (currentIndex !== -1 && list.length) {
                open(list, currentIndex);
            }
        }

        // Modal Controls
        if (e.target.closest('#imgSliderClose')) close();
        if (e.target.closest('#imgSliderNext')) move(1);
        if (e.target.closest('#imgSliderPrev')) move(-1);

        if (e.target === modal) close();

    });
    // Keyboard Controls
    document.addEventListener('keydown', e => {
        if (!modal.classList.contains('active')) return;
        if (e.key === 'Escape') close();
        if (e.key === 'ArrowRight') move(1);
        if (e.key === 'ArrowLeft') move(-1);

    });

});



