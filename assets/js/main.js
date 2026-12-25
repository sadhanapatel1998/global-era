/**
 * Global Era - Main Frontend Script (ES6+)
 */
document.addEventListener('DOMContentLoaded', () => {
    const prefersReducedMotion = window.matchMedia('(prefers-reduced-motion: reduce)').matches;

    // 1. Sticky Header Scroll State & Back-to-Top Visibility
    const header = document.getElementById('geMainHeader');
    const backToTopBtn = document.getElementById('geBackToTop');

    const handleScroll = () => {
        const y = window.scrollY || window.pageYOffset;
        if (header) {
            header.classList.toggle('ge-scrolled', y > 24);
        }
        if (backToTopBtn) {
            backToTopBtn.classList.toggle('ge-visible', y > 350);
        }
    };
    window.addEventListener('scroll', handleScroll, { passive: true });
    handleScroll();

    if (backToTopBtn) {
        backToTopBtn.addEventListener('click', () => {
            window.scrollTo({ top: 0, behavior: prefersReducedMotion ? 'auto' : 'smooth' });
        });
    }

    // 1.5 Topbar Tagline Ticker (rotates 3 lines smoothly)
    const tickerItems = document.querySelectorAll('.ge-topbar-ticker .ge-ticker-item');
    if (tickerItems.length > 1 && !prefersReducedMotion) {
        let currentTicker = 0;
        setInterval(() => {
            const prev = tickerItems[currentTicker];
            currentTicker = (currentTicker + 1) % tickerItems.length;
            const next = tickerItems[currentTicker];

            prev.classList.remove('active');
            prev.classList.add('exiting');
            next.classList.remove('exiting');
            next.classList.add('active');

            setTimeout(() => {
                prev.classList.remove('exiting');
            }, 500);
        }, 3200);
    }

    // 1.6 Hero Title Typewriter (Type & Erase Loop)
    const heroTypeEl = document.getElementById('geHeroTypewriter');
    if (heroTypeEl && !prefersReducedMotion) {
        let words = ['No Borders.', 'Global Horizons.', 'Endless Opportunities.'];
        try {
            const parsed = JSON.parse(heroTypeEl.getAttribute('data-words') || '[]');
            if (Array.isArray(parsed) && parsed.length) words = parsed;
        } catch (err) { /* fallback to default */ }

        let wordIndex = 0;
        let charIndex = words[0].length;
        let isDeleting = true;

        const runTypewriter = () => {
            const currentWord = words[wordIndex];
            if (isDeleting) {
                charIndex--;
                heroTypeEl.textContent = currentWord.slice(0, charIndex);
                if (charIndex === 0) {
                    isDeleting = false;
                    wordIndex = (wordIndex + 1) % words.length;
                    setTimeout(runTypewriter, 350);
                    return;
                }
                setTimeout(runTypewriter, 50);
            } else {
                charIndex++;
                heroTypeEl.textContent = currentWord.slice(0, charIndex);
                if (charIndex === currentWord.length) {
                    isDeleting = true;
                    setTimeout(runTypewriter, 2000);
                    return;
                }
                setTimeout(runTypewriter, 85);
            }
        };

        setTimeout(runTypewriter, 1600);
    }

    // 2. Bootstrap Tooltips
    if (typeof bootstrap !== 'undefined') {
        document.querySelectorAll('[data-bs-toggle="tooltip"]').forEach((el) => {
            new bootstrap.Tooltip(el);
        });
    }

    // 3. Desktop Dropdown Hover Support (keeps click accessible too)
    if (window.innerWidth >= 1200) {
        document.querySelectorAll('.ge-dropdown').forEach((dropdown) => {
            dropdown.addEventListener('mouseenter', () => {
                const toggle = dropdown.querySelector('.dropdown-toggle');
                const menu = dropdown.querySelector('.dropdown-menu');
                if (toggle && menu) {
                    toggle.classList.add('show');
                    toggle.setAttribute('aria-expanded', 'true');
                    menu.classList.add('show');
                }
            });
            dropdown.addEventListener('mouseleave', () => {
                const toggle = dropdown.querySelector('.dropdown-toggle');
                const menu = dropdown.querySelector('.dropdown-menu');
                if (toggle && menu) {
                    toggle.classList.remove('show');
                    toggle.setAttribute('aria-expanded', 'false');
                    menu.classList.remove('show');
                }
            });
        });
    }

    // 4. Swiper Sliders
    if (typeof Swiper !== 'undefined') {
        if (document.querySelector('.ge-hero-swiper')) {
            new Swiper('.ge-hero-swiper', {
                loop: true,
                speed: 850,
                effect: 'fade',
                fadeEffect: { crossFade: true },
                autoplay: prefersReducedMotion ? false : {
                    delay: 5500,
                    disableOnInteraction: false
                },
                pagination: {
                    el: '.ge-hero-swiper .swiper-pagination',
                    clickable: true
                },
                navigation: {
                    nextEl: '.ge-hero-swiper .swiper-button-next',
                    prevEl: '.ge-hero-swiper .swiper-button-prev'
                }
            });
        }

        if (document.querySelector('.ge-country-swiper')) {
            new Swiper('.ge-country-swiper', {
                slidesPerView: 1.15,
                spaceBetween: 18,
                loop: true,
                autoplay: prefersReducedMotion ? false : {
                    delay: 4200,
                    disableOnInteraction: false
                },
                pagination: {
                    el: '.ge-country-swiper .swiper-pagination',
                    clickable: true
                },
                breakpoints: {
                    576: { slidesPerView: 2, spaceBetween: 20 },
                    992: { slidesPerView: 3, spaceBetween: 24 },
                    1200: { slidesPerView: 4, spaceBetween: 24 }
                }
            });
        }

        if (document.querySelector('.ge-uni-swiper')) {
            new Swiper('.ge-uni-swiper', {
                slidesPerView: 1.4,
                spaceBetween: 16,
                loop: true,
                autoplay: prefersReducedMotion ? false : {
                    delay: 3000,
                    disableOnInteraction: false
                },
                breakpoints: {
                    576: { slidesPerView: 2.5, spaceBetween: 18 },
                    768: { slidesPerView: 3, spaceBetween: 20 },
                    1200: { slidesPerView: 5, spaceBetween: 20 }
                }
            });
        }

        if (document.querySelector('.ge-testimonial-swiper')) {
            new Swiper('.ge-testimonial-swiper', {
                slidesPerView: 1,
                spaceBetween: 24,
                loop: true,
                autoplay: prefersReducedMotion ? false : {
                    delay: 5000,
                    disableOnInteraction: false
                },
                pagination: {
                    el: '.ge-testimonial-swiper .swiper-pagination',
                    clickable: true
                },
                breakpoints: {
                    768: { slidesPerView: 2 },
                    1200: { slidesPerView: 3 }
                }
            });
        }
    }

    // 5. AOS Init
    if (typeof AOS !== 'undefined' && !prefersReducedMotion) {
        AOS.init({
            duration: 650,
            easing: 'ease-out-cubic',
            once: true,
            offset: 60
        });
    }

    // 6. Subtle GSAP ScrollTrigger Animations
    if (typeof gsap !== 'undefined' && typeof ScrollTrigger !== 'undefined' && !prefersReducedMotion) {
        gsap.registerPlugin(ScrollTrigger);
        gsap.from('.ge-quick-strip-item', {
            y: 16,
            opacity: 0,
            duration: 0.5,
            stagger: 0.08,
            ease: 'power2.out',
            clearProps: 'all',
            scrollTrigger: {
                trigger: '.ge-quick-categories',
                start: 'top 90%',
                once: true
            }
        });
    }

    // 7. GLightbox Init
    if (typeof GLightbox !== 'undefined' && document.querySelector('.glightbox')) {
        GLightbox({
            selector: '.glightbox',
            touchNavigation: true,
            loop: true
        });
    }

    // 8. Single Reusable Enquiry Modal - Auto-select Service from data-service
    const enquiryModal = document.getElementById('globalEraEnquiryModal');
    if (enquiryModal) {
        enquiryModal.addEventListener('show.bs.modal', (event) => {
            const trigger = event.relatedTarget;
            const serviceSelect = document.getElementById('ge_modal_service');
            if (!trigger || !serviceSelect) return;

            const requestedService = trigger.getAttribute('data-service') || '';
            if (!requestedService) return;

            const match = Array.from(serviceSelect.options).find(
                (opt) => opt.value.toLowerCase() === requestedService.toLowerCase()
            );
            if (match) {
                serviceSelect.value = match.value;
            }
        });
    }

    // 9. AJAX Form Submission with Client-Side Validation & Loading State
    document.querySelectorAll('.ge-ajax-form').forEach((form) => {
        form.addEventListener('submit', async (e) => {
            e.preventDefault();

            if (!form.checkValidity()) {
                e.stopPropagation();
                form.classList.add('was-validated');
                return;
            }

            const submitBtn = form.querySelector('button[type="submit"]');
            const btnText = submitBtn ? submitBtn.querySelector('.ge-btn-text') : null;
            const spinner = submitBtn ? submitBtn.querySelector('.ge-btn-spinner') : null;

            if (submitBtn) submitBtn.disabled = true;
            if (spinner) spinner.classList.remove('d-none');
            if (btnText) btnText.dataset.original = btnText.textContent;
            if (btnText) btnText.textContent = 'Submitting...';

            try {
                const formData = new FormData(form);
                const response = await fetch(form.getAttribute('action') || 'ajax/submit-enquiry.php', {
                    method: 'POST',
                    body: formData,
                    headers: { 'X-Requested-With': 'XMLHttpRequest' }
                });

                const result = await response.json();

                if (result.status === 'success') {
                    form.reset();
                    form.classList.remove('was-validated');

                    const modalInstance = enquiryModal && typeof bootstrap !== 'undefined'
                        ? bootstrap.Modal.getInstance(enquiryModal)
                        : null;
                    if (modalInstance) modalInstance.hide();

                    if (typeof Swal !== 'undefined') {
                        Swal.fire({
                            icon: 'success',
                            title: 'Enquiry Submitted',
                            text: result.message || 'Thank you. Our team will contact you shortly.',
                            confirmButtonColor: '#06183F'
                        });
                    } else {
                        alert(result.message || 'Enquiry submitted.');
                    }
                } else {
                    if (typeof Swal !== 'undefined') {
                        Swal.fire({
                            icon: result.status === 'unconfigured' ? 'info' : 'error',
                            title: result.status === 'unconfigured' ? 'Submission Not Configured' : 'Unable to Submit',
                            text: result.message || 'Please check your details and try again.',
                            confirmButtonColor: '#E60023'
                        });
                    } else {
                        alert(result.message || 'Unable to submit enquiry.');
                    }
                }
            } catch (err) {
                if (typeof Swal !== 'undefined') {
                    Swal.fire({
                        icon: 'error',
                        title: 'Network Error',
                        text: 'Could not reach the server. Please try again or call us directly.',
                        confirmButtonColor: '#E60023'
                    });
                } else {
                    alert('Network error. Please try again.');
                }
            } finally {
                if (submitBtn) submitBtn.disabled = false;
                if (spinner) spinner.classList.add('d-none');
                if (btnText && btnText.dataset.original) {
                    btnText.textContent = btnText.dataset.original;
                }
            }
        });
    });
});
