import './bootstrap';
import Alpine from 'alpinejs';
import intersect from '@alpinejs/intersect';
import persist from '@alpinejs/persist';
import Swiper from 'swiper';
import { Navigation, Pagination, Autoplay, EffectFade } from 'swiper/modules';
import GLightbox from 'glightbox';
import flatpickr from 'flatpickr';

// ── Alpine.js Plugins ──────────────────────────────
Alpine.plugin(intersect);
Alpine.plugin(persist);

window.Alpine = Alpine;
Alpine.start();

// ── Document Ready ─────────────────────────────────
document.addEventListener('DOMContentLoaded', () => {

    // Scroll Reveal
    initScrollReveal();

    // Swipers
    initSwipers();

    // Lightbox
    initLightbox();

    // Date pickers
    initDatePickers();

    // Sticky nav active class
    highlightActiveNav();

    // Smooth scroll for anchor links
    initSmoothScroll();
});

// ─────────────────────────────────────────────────────
// Scroll Reveal
// ─────────────────────────────────────────────────────
function initScrollReveal() {
    const els = document.querySelectorAll('.reveal, .reveal-left, .reveal-right');
    if (!els.length) return;

    const observer = new IntersectionObserver((entries) => {
        entries.forEach(entry => {
            if (entry.isIntersecting) {
                entry.target.classList.add('visible');
                observer.unobserve(entry.target);
            }
        });
    }, { threshold: 0.12, rootMargin: '0px 0px -50px 0px' });

    els.forEach(el => observer.observe(el));
}

// ─────────────────────────────────────────────────────
// Swiper Carousels
// ─────────────────────────────────────────────────────
function initSwipers() {
    // Testimonials
    if (document.querySelector('.testimonials-swiper')) {
        new Swiper('.testimonials-swiper', {
            modules: [Navigation, Pagination, Autoplay],
            slidesPerView: 1,
            spaceBetween: 24,
            autoplay: { delay: 5000, disableOnInteraction: false },
            pagination: { el: '.swiper-pagination', clickable: true },
            navigation: { nextEl: '.swiper-button-next', prevEl: '.swiper-button-prev' },
            breakpoints: {
                640:  { slidesPerView: 2 },
                1024: { slidesPerView: 3 },
            },
        });
    }

    // Menu items
    if (document.querySelector('.menu-swiper')) {
        new Swiper('.menu-swiper', {
            modules: [Navigation, Pagination, Autoplay],
            slidesPerView: 1.2,
            spaceBetween: 16,
            autoplay: { delay: 4000, disableOnInteraction: false },
            pagination: { el: '.menu-swiper-pagination', clickable: true },
            breakpoints: {
                480:  { slidesPerView: 2.2 },
                768:  { slidesPerView: 3.2 },
                1024: { slidesPerView: 4.2 },
            },
        });
    }

    // Gallery
    if (document.querySelector('.gallery-swiper')) {
        new Swiper('.gallery-swiper', {
            modules: [Navigation, Autoplay, EffectFade],
            effect: 'fade',
            autoplay: { delay: 3500 },
            loop: true,
            navigation: { nextEl: '.gallery-next', prevEl: '.gallery-prev' },
        });
    }
}

// ─────────────────────────────────────────────────────
// Lightbox
// ─────────────────────────────────────────────────────
function initLightbox() {
    if (document.querySelector('[data-lightbox]')) {
        GLightbox({
            selector: '[data-lightbox]',
            touchNavigation: true,
            loop: true,
            autoplayVideos: true,
        });
    }
}

// ─────────────────────────────────────────────────────
// Flatpickr date pickers
// ─────────────────────────────────────────────────────
function initDatePickers() {
    document.querySelectorAll('[data-datepicker]').forEach(el => {
        flatpickr(el, {
            minDate: 'today',
            dateFormat: 'Y-m-d',
            disableMobile: true,
            theme: 'material_green',
        });
    });
}

// ─────────────────────────────────────────────────────
// Highlight active nav link
// ─────────────────────────────────────────────────────
function highlightActiveNav() {
    const path = window.location.pathname;
    document.querySelectorAll('nav a[href]').forEach(link => {
        const linkPath = new URL(link.href).pathname;
        if (path === linkPath || (linkPath !== '/' && path.startsWith(linkPath))) {
            link.classList.add('active');
        }
    });
}

// ─────────────────────────────────────────────────────
// Smooth scroll for anchor links
// ─────────────────────────────────────────────────────
function initSmoothScroll() {
    document.querySelectorAll('a[href^="#"]').forEach(anchor => {
        anchor.addEventListener('click', e => {
            const target = document.querySelector(anchor.getAttribute('href'));
            if (target) {
                e.preventDefault();
                target.scrollIntoView({ behavior: 'smooth', block: 'start' });
            }
        });
    });
}

// ─────────────────────────────────────────────────────
// Utility: debounce
// ─────────────────────────────────────────────────────
export function debounce(fn, delay = 300) {
    let timer;
    return (...args) => {
        clearTimeout(timer);
        timer = setTimeout(() => fn(...args), delay);
    };
}

// ─────────────────────────────────────────────────────
// CSRF helper for fetch
// ─────────────────────────────────────────────────────
export function csrfFetch(url, options = {}) {
    return fetch(url, {
        ...options,
        headers: {
            'Content-Type': 'application/json',
            'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]')?.content ?? '',
            ...options.headers,
        },
    });
}

window.csrfFetch = csrfFetch;
