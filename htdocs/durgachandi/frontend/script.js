
// Swiper Sliders
new Swiper('.hero-slider', {
    pagination: {
        el: '.swiper-pagination',
        clickable: true
    },
    loop: true,
    autoplay: {
        delay: 3000
    }
});
new Swiper('.member-slider', {
    slidesPerView: 3,
    spaceBetween: 20,
    pagination: {
        el: '.member-slider .swiper-pagination',
        clickable: true
    },
    breakpoints: {
        320: { slidesPerView: 1 },
        768: { slidesPerView: 2 },
        1024: { slidesPerView: 3 }
    }
});
new Swiper('.review-slider', {
    slidesPerView: 2,
    spaceBetween: 20,
    pagination: {
        el: '.review-slider .swiper-pagination',
        clickable: true
    },
    breakpoints: {
        320: { slidesPerView: 1 },
        768: { slidesPerView: 2 }
    }
});

// Mobile Menu Toggle
const menuToggle = document.getElementById('menuToggle');
const nav = menuToggle.parentElement;
menuToggle.addEventListener('click', () => nav.classList.toggle('active'));
// Notice Modal

const noticeItems = document.querySelectorAll('.notice-item');
const modal = document.getElementById('noticeModal');
const modalTitle = document.getElementById('modalTitle');
const modalMessage = document.getElementById('modalMessage');
const closeBtn = document.querySelector('.close-btn');

noticeItems.forEach(item => {
    item.addEventListener('click', () => {
        const title = item.querySelector('.date').textContent;
        const message = item.querySelector('p').textContent;
        modalTitle.textContent = title;
        modalMessage.textContent = message;
        modal.classList.add('active');
    });
});

closeBtn.addEventListener('click', () => modal.classList.remove('active'));

// Close modal when clicking the backdrop
modal.addEventListener('click', e => {
    if (e.target === modal) modal.classList.remove('active');
});

// ✅ FIXED: Close modal on Escape key press (Accessibility improvement)
document.addEventListener('keydown', e => {
    if (e.key === 'Escape' && modal.classList.contains('active')) {
        modal.classList.remove('active');
    }
});
