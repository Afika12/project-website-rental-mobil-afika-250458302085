// core version + navigation, pagination modules:
import Swiper from 'swiper';
import { Autoplay, Navigation, Pagination } from 'swiper/modules';
import 'swiper/css';

function makeSwiper(selector, options) {
    document.querySelectorAll(selector).forEach((el) => {
        // Hancurkan instance lama kalau ada
        if (el._swiper) {
            el._swiper.destroy(true, true);
            el._swiper = null;
        }

        const defaultOptions = {
            modules: [Navigation, Pagination, Autoplay],
            grabCursor: true,
            loop: false,
            keyboard: { enabled: true, onlyInViewport: true },
            mousewheel: { invert: false },
            pagination: {
                el: el.querySelector('.swiper-pagination') || '.swiper-pagination',
                clickable: true,
            },
            navigation: {
                nextEl: el.querySelector('.swiper-button-next') || '.swiper-button-next',
                prevEl: el.querySelector('.swiper-button-prev') || '.swiper-button-prev',
            },
        };

        const swiper = new Swiper(el, { ...defaultOptions, ...options });

        el._swiper = swiper;

        // Auto aktifkan loop/autoplay kalau slide cukup
        if (options.autoLoop) {
            toggleLoopAndAutoplay(swiper);
            swiper.on('resize', () => toggleLoopAndAutoplay(swiper));
        }
    });
}

function toggleLoopAndAutoplay(sw) {
    const getSpv = () => {
        const bp = sw.currentBreakpoint && sw.params.breakpoints
            ? sw.params.breakpoints[sw.currentBreakpoint]
            : null;
        return (bp && bp.slidesPerView) || sw.params.slidesPerView || 1;
    };

    const spv = typeof getSpv() === 'number' ? getSpv() : 1;
    const realSlides = sw.slides.filter(s => !s.classList.contains('swiper-slide-duplicate')).length;

    if (realSlides <= spv) {
        sw.autoplay?.stop();
        if (sw.params.loop) {
            sw.loopDestroy();
            sw.params.loop = false;
        }
    } else {
        if (!sw.params.loop) {
            sw.params.loop = true;
            sw.loopCreate();
        }
        sw.autoplay?.start();
    }
    sw.update();
}

function initAllSwipers() {
    makeSwiper('.swiper-cars', {
        direction: 'horizontal',
        slidesPerView: 1,
        loop: true,
        spaceBetween: 10,
        autoplay: { delay: 5000, disableOnInteraction: false },
    });

    makeSwiper('.swiper-authors', {
        direction: 'horizontal',
        slidesPerView: 1,
        spaceBetween: 12,
        speed: 600,
        autoplay: { delay: 4000, disableOnInteraction: false },
        breakpoints: {
            768: { slidesPerView: 2 },
            1024: { slidesPerView: 3 },
            1280: { slidesPerView: 4 },
            1536: { slidesPerView: 5 },
        },
        autoLoop: true,
    });

}

// Init saat halaman pertama dimuat
document.addEventListener('DOMContentLoaded', initAllSwipers);

// Livewire hook untuk re-init
document.addEventListener('livewire:load', () => {
    Livewire.hook('message.processed', initAllSwipers);
});
document.addEventListener('livewire:navigated', initAllSwipers);




