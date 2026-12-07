document.addEventListener('DOMContentLoaded', () => {
    const select = document.getElementById('options');
    const cacheCards = document.querySelectorAll('.cache');
    const grid = document.querySelector('[data-cache-image-selector]');
    const imageSelector = grid ? grid.dataset.cacheImageSelector : '.cache img';
    const images = document.querySelectorAll(imageSelector);

    if (select) {
        const defaultValue = select.dataset.cacheDefault || 'default';
        const updateVisibleCard = () => {
            const selectedValue = select.value;
            cacheCards.forEach((card) => {
                card.style.display = selectedValue === defaultValue || card.id === selectedValue ? 'block' : 'none';
            });
        };

        select.addEventListener('change', updateVisibleCard);
        updateVisibleCard();
    }

    images.forEach((image) => {
        image.addEventListener('mousemove', (event) => {
            const { width, height, left, top } = image.getBoundingClientRect();
            const x = (event.clientX - left - width / 2) / (width / 2);
            const y = (event.clientY - top - height / 2) / (height / 2);
            image.style.transform = `perspective(500px) rotateX(${y * -10}deg) rotateY(${x * 10}deg) scale(1.1)`;
        });

        image.addEventListener('mouseleave', () => {
            image.style.transform = 'perspective(500px) rotateX(0deg) rotateY(0deg) scale(1)';
        });
    });
});
